<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse as FailedPasswordResetLinkRequestResponseContract;

class FailedPasswordResetLinkResponse implements FailedPasswordResetLinkRequestResponseContract
{
    public function __construct(protected string $status) {}

    public function toResponse($request)
    {
        // Pesan dibuat generik agar tidak bisa dipakai menebak email terdaftar.
        $message = $this->status === 'passwords.throttled'
            ? 'Terlalu banyak permintaan. Silakan coba lagi dalam 60 detik.'
            : 'Jika email terdaftar, tautan pengaturan ulang password telah dikirim.';

        if ($request->wantsJson()) {
            if ($this->status === 'passwords.throttled') {
                throw ValidationException::withMessages(['email' => [$message]]);
            }

            return new JsonResponse(['message' => $message], 200);
        }

        if ($this->status === 'passwords.throttled') {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }

        return back()->with('status', $message);
    }
}
