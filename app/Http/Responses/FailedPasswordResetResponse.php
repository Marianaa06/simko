<?php

namespace App\Http\Responses;

use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\FailedPasswordResetResponse as FailedPasswordResetResponseContract;

class FailedPasswordResetResponse implements FailedPasswordResetResponseContract
{
    public function __construct(protected string $status) {}

    public function toResponse($request)
    {
        $message = $this->status === 'passwords.throttled'
            ? 'Terlalu banyak permintaan. Silakan coba lagi dalam 60 detik.'
            : 'Tautan pengaturan ulang password tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.';

        if ($request->wantsJson()) {
            throw ValidationException::withMessages(['email' => [$message]]);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => $message]);
    }
}
