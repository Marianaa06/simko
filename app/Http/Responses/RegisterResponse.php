<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request)
    {
        auth()->guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Akun berhasil dibuat. Kami telah mengirim tautan verifikasi ke email Anda. Silakan verifikasi email terlebih dahulu, lalu login.');
    }
}
