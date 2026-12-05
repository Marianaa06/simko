<?php

namespace App\Services;

use App\Models\LoginApprovalChallenge;
use App\Models\OtpCode;
use App\Models\User;
use App\Notifications\Auth\LoginOtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class LoginOtpService
{
    /**
     * Terbitkan OTP baru dan kirim ke email pengguna.
     *
     * Setiap penerbitan baru otomatis menghanguskan kode aktif sebelumnya.
     * Kode plaintext hanya berada di memori saat pengiriman email; database
     * menyimpan hash bcrypt dari kode tersebut.
     */
    public function issue(User $user, Request $request, bool $resend = false): OtpCode
    {
        if ($resend) {
            $this->ensureCooldownElapsed($request);
        }

        $remember = $resend
            ? (bool) $request->session()->get('login.otp_remember', false)
            : $request->boolean('remember');

        return $this->create($user, $request, $remember, bindToSession: true);
    }

    /**
     * Terbitkan OTP segera setelah pemilik akun menyetujui percobaan login
     * dari email. OTP tidak ditautkan ke sesi tab email; tab login asal
     * mengadopsinya melalui otp_code_id saat polling, sehingga alur login
     * tidak berpindah ke tab baru yang dibuka dari tautan email.
     */
    public function issueForApproval(LoginApprovalChallenge $approval, Request $request, bool $bindToSession): OtpCode
    {
        $challenge = $this->create($approval->user, $request, $approval->remember, $bindToSession);

        $approval->forceFill(['otp_code_id' => $challenge->id])->save();

        return $challenge;
    }

    private function create(User $user, Request $request, bool $remember, bool $bindToSession): OtpCode
    {
        $this->invalidateActiveCodes($user);

        OtpCode::query()
            ->where('expires_at', '<', now()->subDay())
            ->delete();

        $plainCode = (string) random_int(100000, 999999);
        $token = Str::random(64);
        $expiresMinutes = max(1, (int) config('security.otp_expires_minutes', 5));

        $challenge = OtpCode::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $token),
            'otp_hash' => Hash::make($plainCode),
            'attempts' => 0,
            'max_attempts' => max(1, (int) config('security.otp_max_attempts', 5)),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'sent_at' => now(),
            'expires_at' => now()->addMinutes($expiresMinutes),
        ]);

        if ($bindToSession) {
            $request->session()->put('login.otp_id', $challenge->id);
            $request->session()->put('login.otp_token', $token);
            $request->session()->put('login.otp_remember', $remember);
        }

        try {
            $user->notify(new LoginOtpNotification($plainCode, $expiresMinutes));
        } catch (Throwable $exception) {
            $this->consume($challenge);

            if ($bindToSession) {
                $request->session()->forget([
                    'login.otp_id',
                    'login.otp_token',
                    'login.otp_remember',
                ]);
            }

            report($exception);

            throw ValidationException::withMessages([
                'email' => ['Kode OTP berhasil dibuat tetapi email gagal dikirim. Periksa konfigurasi SMTP atau coba lagi beberapa saat.'],
            ]);
        }

        return $challenge;
    }

    public function findActive(string $token): ?OtpCode
    {
        if ($token === '') {
            return null;
        }

        return OtpCode::with('user')
            ->where('token_hash', hash('sha256', $token))
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    public function findActiveById(int $id): ?OtpCode
    {
        if ($id <= 0) {
            return null;
        }

        return OtpCode::with('user')
            ->whereKey($id)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    /**
     * Verifikasi kode. Percobaan salah dihitung; setelah mencapai batas,
     * kode otomatis hangus dan pengguna harus meminta kode baru.
     */
    public function verify(OtpCode $challenge, string $code): bool
    {
        if ($challenge->isExpired() || $challenge->attempts >= $challenge->max_attempts) {
            return false;
        }

        if (! Hash::check($code, $challenge->otp_hash)) {
            $challenge->increment('attempts');

            if ($challenge->attempts >= $challenge->max_attempts) {
                $this->consume($challenge);
            }

            return false;
        }

        $this->consume($challenge);

        return true;
    }

    public function consume(OtpCode $challenge): void
    {
        if ($challenge->consumed_at === null) {
            $challenge->forceFill(['consumed_at' => now()])->save();
        }
    }

    public function invalidateActiveCodes(User $user): void
    {
        OtpCode::query()
            ->where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);
    }

    private function ensureCooldownElapsed(Request $request): void
    {
        $token = (string) $request->session()->get('login.otp_token', '');
        $current = $this->findActiveById((int) $request->session()->get('login.otp_id', 0))
            ?? $this->findActive($token);
        $cooldown = max(0, (int) config('security.otp_resend_cooldown_seconds', 60));

        if (! $current || $cooldown === 0) {
            return;
        }

        $elapsed = $current->sent_at->diffInSeconds(now());

        if ($elapsed < $cooldown) {
            throw ValidationException::withMessages([
                'code' => ["Tunggu {$cooldown} detik sebelum meminta kode baru."],
            ]);
        }
    }
}
