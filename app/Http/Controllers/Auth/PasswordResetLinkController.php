<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController as BaseController;
use Laravel\Fortify\Http\Requests\SendPasswordResetLinkRequest;

class PasswordResetLinkController extends BaseController
{
    public function store(SendPasswordResetLinkRequest $request): Responsable
    {
        if (config('fortify.lowercase_usernames') && $request->has(Fortify::email())) {
            $request->merge([
                Fortify::email() => Str::lower($request->{Fortify::email()}),
            ]);
        }

        $user = User::where(
            Fortify::email(),
            (string) $request->input(Fortify::email())
        )->first();

        $status = $this->broker()->sendResetLink(
            $request->only(Fortify::email())
        );

        if ($status === Password::RESET_LINK_SENT && $user) {
            app(AuditLogService::class)->record(
                action: 'PASSWORD_RESET_REQUESTED',
                module: 'Keamanan',
                description: 'Meminta tautan pengaturan ulang password.',
                userId: $user->id,
            );
        }

        return $status == Password::RESET_LINK_SENT
            ? app(SuccessfulPasswordResetLinkRequestResponse::class, ['status' => $status])
            : app(FailedPasswordResetLinkRequestResponse::class, ['status' => $status]);
    }
}
