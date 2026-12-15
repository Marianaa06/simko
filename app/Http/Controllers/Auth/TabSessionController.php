<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TabSessionController extends Controller
{
    public function claim(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tab_token' => ['required', 'string', 'max:100'],
        ]);

        $request->session()->put('active_tab_token', $validated['tab_token']);

        return response()->json(['ok' => true]);
    }

    public function status(Request $request): JsonResponse
    {
        $token = (string) $request->query('tab_token', '');
        $active = $token !== '' && hash_equals((string) $request->session()->get('active_tab_token', ''), $token);

        return response()->json(['active' => $active]);
    }

    public function leave(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            app(AuditLogService::class)->record(
                action: 'SESSION_DUPLICATE_TAB',
                module: 'Keamanan',
                description: 'Sesi diakhiri karena sistem dibuka di tab/jendela baru.',
                userId: $user->id,
            );

            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'email' => 'Sesi berakhir karena sistem dibuka di tab/jendela baru. Silakan masuk kembali.',
        ]);
    }
}
