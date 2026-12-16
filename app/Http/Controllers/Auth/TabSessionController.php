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

    /**
     * Batalkan pencabutan HANYA jika permintaan datang dari tab yang melakukan
     * takeover dan tab itu ternyata sudah berpindah ke halaman/fitur lain.
     *
     * Tab lain (mis. tab ketiga yang sudah terbuka di fitur berbeda) tidak boleh
     * membatalkan pencabutan lewat polling status — jika tidak, tab lama bisa
     * aktif kembali dan tab pengambil alih ikut terlempar ke halaman login.
     */
    private function maybeUndoRevocation(Request $request, string $token, string $currentPath): void
    {
        if ($this->revokedTokens($request) === []) {
            return;
        }

        $revokedBy = (string) $request->session()->get('revoked_by_token', '');
        if ($revokedBy === '' || $token === '' || ! hash_equals($revokedBy, $token)) {
            return;
        }

        $revokedPath = $this->pathOf($request->session()->get('revoked_tab_path'));
        if ($revokedPath === '/' || $this->sameFeature($currentPath, $revokedPath)) {
            return;
        }

        // Kembalikan token/path yang sebelumnya aktif agar tab lama aktif lagi.
        $revokedToken = (string) $request->session()->get('revoked_tab_token', '');
        if ($revokedToken !== '') {
            $request->session()->put('active_tab_token', $revokedToken);
            $request->session()->put('active_tab_path', $revokedPath);
        }

        $request->session()->forget('revoked_tab_tokens');
        $request->session()->forget('revoked_tab_token');
        $request->session()->forget('revoked_by_token');
        $request->session()->forget('revoked_tab_path');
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
                // Token lama dicabut HANYA jika tab baru benar-benar tetap
                // membuka halaman yang sama. Jika pengguna langsung mengganti
                // URL di tab baru ke fitur lain, pencabutan dibatalkan pada
                // claim/status berikutnya supaya kedua tab tetap aktif.
                $this->revokeToken($request, $previousActiveToken);
                $request->session()->put('revoked_tab_token', $previousActiveToken);
                $request->session()->put('revoked_by_token', $token);
                $request->session()->put('revoked_tab_path', $activePath);
            }
            $this->activate($request, $token);
            $request->session()->put('active_tab_path', $path);
        }

        // Batalkan pencabutan jika tab pengambil alih ternyata berpindah ke
        // fitur lain sebelum tab lama dicek. Dijalankan untuk semua cabang,
        // termasuk saat token sudah dikenal tetapi pindah halaman.
        $this->maybeUndoRevocation($request, $token, $path);

        if ($isNewTab && ! $sameFeature) {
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
        // Jika tab pengambil alih sudah pindah ke halaman lain, pencabutan
        // dibatalkan di sini juga (bukan hanya saat claim) agar tab lama tetap
        // aktif meski claim tab baru sudah lebih dulu berjalan.
        $this->maybeUndoRevocation($request, $token, $currentPath);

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
     * Tampilkan halaman login pada tab yang sudah tidak aktif. Session tidak
     * di-logout agar tab lain (mis. tab baru yang mengambil alih) tetap aktif.
     */
    public function expired(Request $request): View
    {
        $request->session()->flash('status', 'Tab ini tidak aktif karena URL yang sama dibuka di tab lain. '
            .'Gunakan tab yang aktif, atau login ulang di tab ini jika perlu.');

        $view = view('pages::auth.login');
        $view->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
            'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT',
        ]);

        return $view;
    }
}
