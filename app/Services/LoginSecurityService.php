<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoginSecurityService
{
    public function ensureCanAttempt(User $user): void
    {
        $user->refresh();

        if ($user->isBlocked()) {
            throw ValidationException::withMessages([
                'email' => ['Akun diblokir karena percobaan login gagal berulang. Hubungi Admin atau Super Admin untuk mengaktifkan kembali.'],
            ]);
        }

        if ($user->isLocked()) {
            $remainingSeconds = max(
                0,
                $user->locked_until->getTimestamp() - Carbon::now()->getTimestamp()
            );
            $remainingMinutes = max(1, (int) ceil($remainingSeconds / 60));

            throw ValidationException::withMessages([
                'email' => ["Terlalu banyak percobaan login gagal. Akun dikunci sementara. Coba lagi dalam {$remainingMinutes} menit."],
            ]);
        }
    }

    public function registerFailure(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            $windowStart = Carbon::now()->subMinutes(
                (int) config('security.attempt_window_minutes', 5)
            );

            if (! $lockedUser->last_failed_login_at || $lockedUser->last_failed_login_at->lt($windowStart)) {
                $lockedUser->failed_login_attempts = 0;
            }

            $lockedUser->failed_login_attempts++;
            $lockedUser->last_failed_login_at = Carbon::now();

            $maxAttempts = (int) config('security.max_failed_attempts', 5);

            if ($lockedUser->failed_login_attempts >= $maxAttempts) {
                $lockedUser->lockout_count++;
                $lockedUser->failed_login_attempts = 0;

                $blockAfterLockouts = (int) config('security.block_after_lockouts', 2);

                if ($lockedUser->lockout_count >= $blockAfterLockouts) {
                    $lockedUser->is_blocked = true;
                    $lockedUser->blocked_at = Carbon::now();
                    $lockedUser->blocked_reason = 'Terlalu banyak percobaan login gagal.';
                    $lockedUser->locked_until = null;
                } else {
                    $lockedUser->locked_until = Carbon::now()->addMinutes(
                        (int) config('security.lockout_minutes', 5)
                    );
                }
            }

            $lockedUser->save();

            $action = match (true) {
                $lockedUser->isBlocked() => 'ACCOUNT_BLOCKED',
                $lockedUser->isLocked() => 'LOGIN_LOCKED',
                default => 'LOGIN_FAILED',
            };

            $description = match ($action) {
                'ACCOUNT_BLOCKED' => 'Akun diblokir karena percobaan login gagal berulang.',
                'LOGIN_LOCKED' => 'Akun dikunci sementara karena percobaan login gagal.',
                default => 'Percobaan login gagal.',
            };

            app(AuditLogService::class)->record(
                action: $action,
                module: 'Keamanan',
                description: $description,
                userId: $lockedUser->id,
            );
        });
    }

    public function resetFailures(User $user): void
    {
        $user->forceFill([
            'failed_login_attempts' => 0,
            'lockout_count' => 0,
            'locked_until' => null,
        ])->save();
    }

    public function registerSuccess(User $user): void
    {
        $user->forceFill([
            'failed_login_attempts' => 0,
            'lockout_count' => 0,
            'locked_until' => null,
            'last_login_at' => Carbon::now(),
        ])->save();

        app(AuditLogService::class)->record(
            action: 'LOGIN_SUCCESS',
            module: 'Keamanan',
            description: 'Login berhasil.',
            userId: $user->id,
        );
    }

    public function block(User $user, ?int $actorId = null, string $reason = 'Diblokir oleh administrator.'): void
    {
        $user->forceFill([
            'is_blocked' => true,
            'blocked_at' => Carbon::now(),
            'blocked_reason' => $reason,
            'locked_until' => null,
        ])->save();

        app(AuditLogService::class)->record(
            action: 'ACCOUNT_BLOCKED',
            module: 'Keamanan',
            description: 'Memblokir akun '.$user->name.'.',
            newValues: ['blocked_reason' => $reason],
            userId: $actorId ?? $user->id,
        );
    }

    public function unblock(User $user, ?int $actorId = null): void
    {
        $user->forceFill([
            'is_blocked' => false,
            'blocked_at' => null,
            'blocked_reason' => null,
            'failed_login_attempts' => 0,
            'lockout_count' => 0,
            'locked_until' => null,
        ])->save();

        app(AuditLogService::class)->record(
            action: 'ACCOUNT_UNBLOCKED',
            module: 'Keamanan',
            description: 'Membuka blokir akun '.$user->name.'.',
            userId: $actorId ?? $user->id,
        );
    }
}
