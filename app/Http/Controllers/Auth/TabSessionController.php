<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class TabSessionController extends Controller
{
    /**
     * Daftar token tab yang pernah terdaftar pada session browser ini.
     * Token unik per tab berkat sessionStorage; dipakai untuk membedakan
     * tab baru dengan tab lama yang sudah tidak aktif.
     *
     * @return list<string>
     */
    private function knownTokens(Request $request): array
    {
        $tokens = $request->session()->get('known_tab_tokens', []);

        return is_array($tokens) ? array_values(array_filter($tokens, 'is_string')) : [];
    }

    private function isKnown(Request $request, string $token): bool
    {
        foreach ($this->knownTokens($request) as $known) {
            if (hash_equals($known, $token)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Token yang dicabut karena tab dengan URL/fitur sama dibuka di tab baru.
     *
     * @return list<string>
     */
    private function revokedTokens(Request $request): array
    {
        $tokens = $request->session()->get('revoked_tab_tokens', []);

        return is_array($tokens) ? array_values(array_filter($tokens, 'is_string')) : [];
    }

    private function isRevoked(Request $request, string $token): bool
    {
        foreach ($this->revokedTokens($request) as $revoked) {
            if (hash_equals($revoked, $token)) {
                return true;
            }
        }

        return false;
    }

    private function revokeToken(Request $request, string $token): void
    {
        if ($token === '') {
            return;
        }

        $revoked = $this->revokedTokens($request);
        if ($this->isRevoked($request, $token)) {
            return;
        }

        $revoked[] = $token;
        $request->session()->put('revoked_tab_tokens', $revoked);
    }

    private function unmarkRevoked(Request $request, string $token): void
    {
        $revoked = $this->revokedTokens($request);
        $filtered = array_values(array_filter($revoked, fn ($t) => ! hash_equals((string) $t, $token)));

        $request->session()->put('revoked_tab_tokens', $filtered);
    }

    private function activate(Request $request, string $token): void
    {
        $tokens = $this->knownTokens($request);

        if (! $this->isKnown($request, $token)) {
            $tokens[] = $token;
            $request->session()->put('known_tab_tokens', $tokens);
        }

        $this->unmarkRevoked($request, $token);
        $request->session()->put('active_tab_token', $token);
    }

    private function pathOf(mixed $path): string
    {
        $path = (string) $path;

        if ($path === '') {
            return '/';
        }

        return str_starts_with($path, '/') ? $path : '/'.$path;
    }

    private function sameFeature(string $a, string $b): bool
    {
        // Abaikan query string agar URL yang disalin dari tab yang sama
        // (mis. dengan filter) tetap dianggap fitur yang sama.
        return parse_url($a, PHP_URL_PATH) === parse_url($b, PHP_URL_PATH);
    }

    public function claim(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tab_token' => ['required', 'string', 'max:100'],
            'current_path' => ['nullable', 'string', 'max:2048'],
        ]);

        $token = $validated['tab_token'];
        $path = $this->pathOf($validated['current_path'] ?? null);

        // Jangan simpan path kosong. Tanpa pagu ini, dua tab baru yang claim
        // secara bersamaan bisa saling mengosongkan active_tab_path, membuat
        // status selalu "feature berbeda" dan tidak ada yang mengambil alih.
        $storedActivePath = $request->session()->get('active_tab_path');
        $activePath = $storedActivePath === null || $this->pathOf($storedActivePath) === '/'
            ? $path
            : $this->pathOf($storedActivePath);

        $isNewTab = ! $this->isKnown($request, $token);
        $sameFeature = $this->sameFeature($path, $activePath);

        if ($sameFeature) {
            // Fitur yang sama: token ini menjadi aktif. Tab baru mengambil alih
            // (tab lama jadi tidak aktif); token aktif yang berpindah within
            // fitur yang sama tetap aktif.
            $previousActiveToken = (string) $request->session()->get('active_tab_token', '');
            if ($previousActiveToken !== '' && ! hash_equals($previousActiveToken, $token)) {
                $this->revokeToken($request, $previousActiveToken);
            }
            $this->activate($request, $token);
            $request->session()->put('active_tab_path', $path);
        } elseif ($isNewTab) {
            // Tab baru pada fitur berbeda hanya didaftarkan, token aktif tidak diubah.
            $tokens = $this->knownTokens($request);
            $tokens[] = $token;
            $request->session()->put('known_tab_tokens', $tokens);
        }

        return $this->noStore(response()->json([
            'ok' => true,
            'active' => $this->isActive($request, $token, $path),
        ]));
    }

    private function isActive(Request $request, string $token, string $currentPath): bool
    {
        if ($token !== '' && $this->isRevoked($request, $token)) {
            return false;
        }

        $activePath = $this->pathOf($request->session()->get('active_tab_path'));
        $activeToken = (string) $request->session()->get('active_tab_token', '');
        $isActiveToken = $token !== '' && $activeToken !== '' && hash_equals($activeToken, $token);

        // Token aktif yang membuka fitur lain tetap aktif di path asalnya.
        return $isActiveToken
            || ($this->isKnown($request, $token) && ! $this->sameFeature($currentPath, $activePath));
    }

    /**
     * Cegah proxy/cache hosting menyimpan status tab. Status basi membuat tab
     * baru mengira dirinya tidak aktif dan langsung menampilkan halaman login.
     */
    private function noStore(Response $response): Response
    {
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }

    public function status(Request $request): JsonResponse
    {
        $token = (string) $request->query('tab_token', '');
        $currentPath = $this->pathOf($request->query('current_path'));
        $active = $token !== '' && $this->isActive($request, $token, $currentPath);

        /** @var JsonResponse $response */
        $response = $this->noStore(response()->json(['active' => $active]));

        return $response;
    }

    /**
     * Tampilkan halaman login pada tab yang sudah tidak aktif. Sengaja tidak
     * logout / invalidate session karena session dipakai bersama oleh tab lain
     * pada browser yang sama (mis. tab baru yang baru saja mengambil alih).
     */
    public function expired(Request $request): View
    {
        $request->session()->flash('status', 'Tab ini tidak aktif karena URL yang sama dibuka di tab lain. '
            .'Gunakan tab yang aktif, atau login ulang untuk melanjutkan di tab ini.');

        $view = view('pages::auth.login');
        $view->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT',
        ]);

        return $view;
    }
}
