<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnforceSessionSecurity
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        if (method_exists($user, 'isBlocked') && $user->isBlocked()) {
            app(AuditLogService::class)->record(
                action: 'SESSION_BLOCKED_ACCOUNT',
                module: 'Keamanan',
                description: 'Sesi dihentikan karena akun diblokir.',
                userId: $user->id,
            );

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun diblokir. Hubungi Super Admin untuk membuka akses.',
            ]);
        }

        $timeout = (int) config('security.idle_timeout', 300);
        $lastActivity = (int) $request->session()->get('last_activity_at', now()->getTimestamp());

        if ($timeout > 0 && now()->getTimestamp() - $lastActivity > $timeout) {
            app(AuditLogService::class)->record(
                action: 'SESSION_IDLE_TIMEOUT',
                module: 'Keamanan',
                description: 'Sesi berakhir karena tidak ada aktivitas.',
                userId: $user->id,
            );

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with(
                'status',
                'Sesi berakhir karena tidak ada aktivitas selama '.intdiv($timeout, 60).' menit. Silakan login kembali.'
            );
        }

        $request->session()->put('last_activity_at', now()->getTimestamp());

        return $next($request);
    }
}
