<?php

namespace App\Services;

use App\Models\LoginApprovalChallenge;
use App\Models\User;
use App\Notifications\Auth\LoginApprovalNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class LoginApprovalService
{
    /**
     * Buat permintaan konfirmasi login sebelum OTP dikirim.
     * Token mentah hanya dikirim lewat email; DB menyimpan hash.
     */
    public function issue(User $user, Request $request): LoginApprovalChallenge
    {
        $this->invalidatePending($user);

        // Login baru tidak boleh mewarisi token OTP dari percobaan sebelumnya.
        $request->session()->forget([
            'login.otp_id',
            'login.otp_token',
            'login.otp_remember',
        ]);

        $token = Str::random(64);
        $approveToken = Str::random(64);
        $denyToken = Str::random(64);
        $expiresMinutes = max(1, (int) config('security.login_approval_expires_minutes', 10));

        $challenge = LoginApprovalChallenge::create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $token),
            'approve_token_hash' => hash('sha256', $approveToken),
            'deny_token_hash' => hash('sha256', $denyToken),
            'remember' => $request->boolean('remember'),
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'status' => 'pending',
            'expires_at' => now()->addMinutes($expiresMinutes),
        ]);

        $request->session()->put('login.approval_token', $token);

        try {
            $urls = [
                'approve' => URL::signedRoute(
                    'login.approval.respond',
                    ['token' => $approveToken, 'decision' => 'approve'],
                    now()->addMinutes($expiresMinutes),
                ),
                'deny' => URL::signedRoute(
                    'login.approval.respond',
                    ['token' => $denyToken, 'decision' => 'deny'],
                    now()->addMinutes($expiresMinutes),
                ),
            ];

            $user->notify(new LoginApprovalNotification($challenge, $urls, $expiresMinutes));
        } catch (Throwable $exception) {
            $challenge->forceFill(['status' => 'expired', 'responded_at' => now()])->save();
            $request->session()->forget('login.approval_token');
            report($exception);

            throw ValidationException::withMessages([
                'email' => ['Email konfirmasi login gagal dikirim. Periksa konfigurasi SMTP atau coba lagi beberapa saat.'],
            ]);
        }

        app(AuditLogService::class)->record(
            action: 'LOGIN_APPROVAL_REQUESTED',
            module: 'Keamanan',
            description: 'Permintaan konfirmasi login dikirim sebelum OTP.',
            newValues: ['challenge_id' => $challenge->id],
            userId: $user->id,
        );

        return $challenge;
    }

    public function findPendingBySession(Request $request): ?LoginApprovalChallenge
    {
        $token = (string) $request->session()->get('login.approval_token', '');

        if ($token === '') {
            return null;
        }

        return LoginApprovalChallenge::with('user')
            ->where('token_hash', hash('sha256', $token))
            ->whereIn('status', ['pending', 'approved'])
            ->first();
    }

    public function findByResponseToken(string $token, string $decision): ?LoginApprovalChallenge
    {
        $column = $decision === 'approve' ? 'approve_token_hash' : 'deny_token_hash';

        return LoginApprovalChallenge::with('user')
            ->where($column, hash('sha256', $token))
            ->first();
    }

    public function approve(LoginApprovalChallenge $challenge): void
    {
        if ($challenge->status === 'approved' || $challenge->status === 'consumed') {
            return;
        }

        if (! $challenge->isPending()) {
            throw ValidationException::withMessages([
                'decision' => ['Permintaan konfirmasi ini sudah diproses atau kedaluwarsa.'],
            ]);
        }

        $challenge->forceFill([
            'status' => 'approved',
            'responded_at' => now(),
        ])->save();

        app(AuditLogService::class)->record(
            action: 'LOGIN_APPROVAL_APPROVED',
            module: 'Keamanan',
            description: 'Pemilik akun menyetujui percobaan login dari email.',
            newValues: ['challenge_id' => $challenge->id],
            userId: $challenge->user_id,
        );
    }

    public function deny(LoginApprovalChallenge $challenge): void
    {
        if ($challenge->status === 'denied') {
            return;
        }

        if ($challenge->status !== 'pending') {
            throw ValidationException::withMessages([
                'decision' => ['Permintaan konfirmasi ini sudah diproses atau kedaluwarsa.'],
            ]);
        }

        $challenge->forceFill([
            'status' => 'denied',
            'responded_at' => now(),
        ])->save();

        app(LoginSecurityService::class)->block(
            $challenge->user,
            null,
            'Akun dikunci karena pemilik email menolak percobaan login.',
        );

        app(AuditLogService::class)->record(
            action: 'LOGIN_APPROVAL_DENIED_ACCOUNT_BLOCKED',
            module: 'Keamanan',
            description: 'Pemilik akun menolak percobaan login; akun dikunci sampai Super Admin membuka.',
            newValues: ['challenge_id' => $challenge->id],
            userId: $challenge->user_id,
        );
    }

    public function consume(LoginApprovalChallenge $challenge): void
    {
        $challenge->forceFill([
            'status' => 'consumed',
            'responded_at' => $challenge->responded_at ?? now(),
        ])->save();
    }

    public function invalidatePending(User $user): void
    {
        LoginApprovalChallenge::query()
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->update(['status' => 'expired', 'responded_at' => now()]);
    }

    public function forgetSession(Request $request): void
    {
        $request->session()->forget('login.approval_token');
    }
}
