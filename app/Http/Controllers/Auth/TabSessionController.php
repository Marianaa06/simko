<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

    private function activate(Request $request, string $token): void
    {
        $tokens = $this->knownTokens($request);

        if (! $this->isKnown($request, $token)) {
            $tokens[] = $token;
            $request->session()->put('known_tab_tokens', $tokens);
        }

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
        $storedActivePath = $request->session()->get('active_tab_path');
        $activePath = $storedActivePath === null
            ? $path
            : $this->pathOf($storedActivePath);

        $isNewTab = ! $this->isKnown($request, $token);
        $sameFeature = $this->sameFeature($path, $activePath);

        if ($sameFeature) {
            // Fitur yang sama: token ini menjadi aktif. Tab baru mengambil alih
            // (tab lama jadi tidak aktif); token aktif yang berpindah within
            // fitur yang sama tetap aktif.
            $this->activate($request, $token);
            $request->session()->put('active_tab_path', $path);
        } elseif ($isNewTab) {
            // Tab baru pada fitur berbeda hanya didaftarkan, token aktif tidak diubah.
            $tokens = $this->knownTokens($request);
            $tokens[] = $token;
            $request->session()->put('known_tab_tokens', $tokens);
        }

        return response()->json(['ok' => true]);
    }

    public function status(Request $request): JsonResponse
    {
        $token = (string) $request->query('tab_token', '');
        $currentPath = $this->pathOf($request->query('current_path'));
        $activePath = $this->pathOf($request->session()->get('active_tab_path'));
        $activeToken = (string) $request->session()->get('active_tab_token', '');
        $isActiveToken = $token !== '' && hash_equals($activeToken, $token);

        // Token aktif yang membuka fitur lain tetap aktif di path asalnya.
        $active = $isActiveToken
            || ($this->isKnown($request, $token) && ! $this->sameFeature($currentPath, $activePath));

        return response()->json(['active' => $active]);
    }

    /**
     * Tampilkan halaman login pada tab yang sudah tidak aktif. Sengaja tidak
     * logout / invalidate session karena session dipakai bersama oleh tab lain
     * pada browser yang sama (mis. tab baru yang baru saja mengambil alih).
     */
    public function expired(Request $request): View
    {
        $request->session()->flash('status', 'Halaman ini sudah tidak aktif karena sistem dibuka di tab lain. '
            .'Silakan gunakan tab yang aktif atau masuk kembali.');

        return view('pages::auth.login');
    }
}
