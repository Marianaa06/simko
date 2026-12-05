<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ThrottleRegistration
{
    /**
     * Batasi pendaftaran akun menjadi 5 kali per menit per IP.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') && $request->is('register')) {
            $key = 'registration:'.$request->ip();

            if (RateLimiter::tooManyAttempts($key, 5)) {
                abort(429, 'Terlalu banyak percobaan pendaftaran. Silakan coba lagi dalam 60 detik.');
            }

            RateLimiter::hit($key, 60);
        }

        return $next($request);
    }
}
