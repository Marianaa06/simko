<?php

namespace App\Services;

use App\Models\LoginTotpChallenge;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;
use Laravel\Fortify\Fortify;

class LoginTotpService
{
    /**
     * Siapkan tantangan TOTP untuk pengguna.
     *
     * Super Admin dan Admin Sistem wajib memiliki 2FA, sehingga pengguna
     * tersebut selalu diarahkan ke tahap enrollment bila belum aktif.
     * Pengguna biasa hanya ditantang bila sudah mengaktifkan 2FA sendiri.
     * Nilai null berarti pengguna boleh langsung login tanpa TOTP.
     */
    public function start(User $user, Request $request): ?LoginTotpChallenge
    {
        $hasEnabledTwoFactor = $user->hasEnabledTwoFactorAuthentication()
            && $this->secret($user) !== null;

        if (! $hasEnabledTwoFactor && ! $user->isSystemAdmin()) {
            $request->session()->forget('login.totp_token');

            return null;
        }

        $stage = $hasEnabledTwoFactor ? 'challenge' : 'enroll';

        if ($stage === 'enroll') {
            app(EnableTwoFactorAuthentication::class)($user, true);
            $user->refresh();
        }

        LoginTotpChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        LoginTotpChallenge::query()
            ->where('expires_at', '<', now()->subDay())
            ->delete();

        $token = Str::random(64);

        $challenge = LoginTotpChallenge::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $token),
            'stage' => $stage,
            'attempts' => 0,
            'max_attempts' => max(1, (int) config('security.totp_max_attempts', 5)),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'expires_at' => now()->addMinutes(max(1, (int) config('security.totp_expires_minutes', 10))),
        ]);

        $request->session()->put('login.totp_token', $token);

        return $challenge;
    }

    public function findActive(string $token): ?LoginTotpChallenge
    {
        return LoginTotpChallenge::with('user')
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    public function secret(User $user): ?string
    {
        if (empty($user->two_factor_secret)) {
            return null;
        }

        try {
            return Fortify::currentEncrypter()->decrypt($user->two_factor_secret);
        } catch (DecryptException) {
            return null;
        }
    }

    public function verifyTotp(User $user, string $code): bool
    {
        $secret = $this->secret($user);

        if ($secret === null) {
            return false;
        }

        return app(TwoFactorAuthenticationProvider::class)->verify($secret, $code);
    }

    public function verifyRecoveryCode(User $user, string $code): bool
    {
        if (empty($user->two_factor_recovery_codes)) {
            return false;
        }

        try {
            $codes = $user->recoveryCodes();
        } catch (DecryptException) {
            return false;
        }

        return in_array($code, $codes, true);
    }

    public function registerFailedAttempt(LoginTotpChallenge $challenge): bool
    {
        $challenge->increment('attempts');
        $challenge->refresh();

        if ($challenge->attempts >= $challenge->max_attempts) {
            $this->consume($challenge);

            return true;
        }

        return false;
    }

    public function consume(LoginTotpChallenge $challenge): void
    {
        if (! $challenge->consumed_at) {
            $challenge->forceFill(['consumed_at' => now()])->save();
        }
    }
}
