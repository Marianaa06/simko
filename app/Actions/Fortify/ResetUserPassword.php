<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    /**
     * Validate and reset the user's forgotten password.
     *
     * @param  array<string, string>  $input
     */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        DB::transaction(function () use ($user, $input): void {
            $user->forceFill([
                'password' => $input['password'],
                'remember_token' => Str::random(60),
            ])->save();

            // Cabut seluruh sesi aktif pengguna agar perangkat lain ikut logout.
            $table = config('session.table', 'sessions');

            if (Schema::hasTable($table)) {
                DB::table($table)
                    ->where('user_id', $user->id)
                    ->delete();
            }
        });

        app(AuditLogService::class)->record(
            action: 'PASSWORD_RESET_SUCCESS',
            module: 'Keamanan',
            description: 'Mengatur ulang password akun.',
            userId: $user->id,
        );
    }
}
