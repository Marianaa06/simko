<?php

namespace App\Services;

use App\Models\LoginSession;
use App\Models\LoginSessionNotification;
use App\Models\User;
use App\Notifications\Auth\LoginFromNewDeviceNotification;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class LoginSessionService
{
    /**
     * Catat sesi setelah autentikasi berhasil. Sesi lain yang masih hidup
     * mendapat notifikasi in-app dan email konfirmasi.
     */
    public function register(User $user, Request $request, bool $notify = true): LoginSession
    {
        $sessionId = (string) $request->session()->getId();
        $hash = $this->hashSessionId($sessionId);
        $fingerprint = $this->fingerprint($request);

        $attributes = [
            'user_id' => $user->id,
            'session_id' => $sessionId,
            'ip_address' => $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'browser' => $fingerprint['browser'],
            'os' => $fingerprint['os'],
            'device' => $fingerprint['device'],
            'status' => 'active',
            'logged_in_at' => now(),
            'verified_at' => null,
            'ended_at' => null,
            'last_seen_at' => now(),
        ];

        $session = LoginSession::query()
            ->where('session_id_hash', $hash)
            ->first();

        if ($session) {
            $session->forceFill($attributes)->save();
        } else {
            $session = LoginSession::create($attributes + ['session_id_hash' => $hash]);
        }

        $otherSessions = LoginSession::query()
            ->where('user_id', $user->id)
            ->where('session_id_hash', '!=', $hash)
            ->whereIn('status', ['active', 'verified'])
            ->latest('logged_in_at')
            ->get()
            ->filter(fn (LoginSession $candidate): bool => $this->sessionExists($candidate))
            ->values();

        if ($notify && $otherSessions->isNotEmpty()) {
            $this->notifyOtherSessions($user, $session, $otherSessions);
        }

        return $session;
    }

    /**
     * Notifikasi yang masih menunggu keputusan untuk sesi saat ini.
     * Polling sengaja mengabaikan expiry tautan email agar notifikasi
     * tetap tersimpan dan tetap dapat dijawab setelah 10 menit.
     *
     * @return Collection<int, LoginSessionNotification>
     */
    public function pendingForCurrentSession(Request $request): Collection
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return collect();
        }

        $currentHash = $this->currentHash($request);

        return LoginSessionNotification::query()
            ->with('loginSession')
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->get()
            ->filter(fn (LoginSessionNotification $notification): bool => in_array(
                $currentHash,
                $notification->recipient_session_hashes,
                true,
            ))
            ->filter(fn (LoginSessionNotification $notification): bool => ! $notification->loginSession->isEnded())
            ->values();
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(LoginSessionNotification $notification): array
    {
        $session = $notification->loginSession;

        return [
            'id' => $notification->id,
            'time' => $session->logged_in_at->format('d M Y, H:i').' WITA',
            'browser' => $session->browser ?: 'Browser tidak dikenal',
            'os' => $session->os ?: 'Sistem tidak dikenal',
            'device' => $session->device ?: 'Perangkat tidak dikenal',
            'ip' => (string) $session->ip_address,
            'age' => $notification->created_at?->diffForHumans() ?? 'baru saja',
            'email_expired' => $notification->expires_at->isPast(),
            'respond_url' => route('login-session.respond.in-app', $notification),
        ];
    }

    /**
     * Proses keputusan dari email (URL bertanda tangan) maupun dari banner
     * aplikasi. Token sudah diverifikasi controller sebelum metode ini dipanggil.
     */
    public function respond(LoginSessionNotification $notification, string $decision, Request $request): string
    {
        if (! in_array($decision, ['approve', 'deny'], true)) {
            throw ValidationException::withMessages([
                'decision' => ['Keputusan tidak valid.'],
            ]);
        }

        if (! $notification->isPending()) {
            throw ValidationException::withMessages([
                'decision' => ['Notifikasi ini sudah dijawab atau tidak valid.'],
            ]);
        }

        return $decision === 'approve'
            ? $this->approve($notification, $request)
            : $this->deny($notification, $request);
    }

    public function ensureRecipient(LoginSessionNotification $notification, Request $request): void
    {
        if (! in_array($this->currentHash($request), $notification->recipient_session_hashes, true)) {
            throw ValidationException::withMessages([
                'decision' => ['Notifikasi ini tidak ditujukan ke sesi Anda.'],
            ]);
        }
    }

    /**
     * Akhiri satu sesi dari halaman Aktivitas Login. Sesi saat ini tidak
     * boleh diakhiri lewat tombol ini; gunakan logout biasa.
     */
    public function terminate(LoginSession $session, User $actor, Request $request): void
    {
        if ($session->user_id !== $actor->id) {
            throw ValidationException::withMessages([
                'session' => ['Sesi ini bukan milik Anda.'],
            ]);
        }

        if ($this->currentHash($request) === $session->session_id_hash) {
            throw ValidationException::withMessages([
                'session' => ['Gunakan tombol Keluar untuk mengakhiri sesi Anda sendiri.'],
            ]);
        }

        if ($session->isEnded()) {
            return;
        }

        DB::transaction(function () use ($session): void {
            $session->forceFill([
                'status' => 'ended',
                'ended_at' => now(),
            ])->save();

            $this->deleteSessionRecord($session);
        });

        app(AuditLogService::class)->record(
            action: 'SESSION_TERMINATED',
            module: 'Keamanan',
            description: 'Mengakhiri sesi login '.$session->browser.' pada '.$session->os.'.',
            userId: $actor->id,
        );
    }

    public function isCurrentSession(LoginSession $session, Request $request): bool
    {
        return $session->session_id_hash === $this->currentHash($request);
    }

    public function markCurrentSessionSeen(Request $request): void
    {
        $session = $this->currentSession($request);

        if ($session && ! $session->isEnded()) {
            $session->forceFill(['last_seen_at' => now()])->save();
        }
    }

    public function currentSessionIsEnded(Request $request): bool
    {
        $session = $this->currentSession($request);

        return $session === null || $session->isEnded();
    }

    /** Dipanggil sebelum logout idle agar status sesi historis tetap benar. */
    public function endCurrentSession(Request $request): void
    {
        $user = $request->user();

        if ($user instanceof User) {
            $this->endSessionFor($user, $request);
        }
    }

    /** Dipakai dari event Logout Fortify, di mana user sudah keluar dari session. */
    public function endSessionFor(User $user, Request $request): void
    {
        $session = $this->currentSession($request, $user);

        if ($session && in_array($session->status, ['active', 'verified'], true)) {
            $session->forceFill([
                'status' => 'ended',
                'ended_at' => now(),
            ])->save();
        }
    }

    /** @param Collection<int, LoginSession> $recipients */
    private function notifyOtherSessions(User $user, LoginSession $session, Collection $recipients): void
    {
        $approveToken = Str::random(64);
        $denyToken = Str::random(64);
        $expiresMinutes = max(1, (int) config('security.login_notification_url_expires_minutes', 10));

        $notification = LoginSessionNotification::create([
            'user_id' => $user->id,
            'login_session_id' => $session->id,
            'recipient_session_hashes' => $recipients
                ->map(fn (LoginSession $recipient): string => $recipient->session_id_hash)
                ->values()
                ->all(),
            'approve_token_hash' => $this->hashToken($approveToken),
            'deny_token_hash' => $this->hashToken($denyToken),
            'status' => 'pending',
            'expires_at' => now()->addMinutes($expiresMinutes),
        ]);

        try {
            $urls = [
                'approve' => URL::signedRoute(
                    'login-session.respond',
                    ['token' => $approveToken, 'decision' => 'approve'],
                    now()->addMinutes($expiresMinutes),
                ),
                'deny' => URL::signedRoute(
                    'login-session.respond',
                    ['token' => $denyToken, 'decision' => 'deny'],
                    now()->addMinutes($expiresMinutes),
                ),
            ];

            $user->notify(new LoginFromNewDeviceNotification($session, $urls, $expiresMinutes));
        } catch (Throwable $exception) {
            // Notifikasi di aplikasi tetap aktif; kegagalan email tidak boleh
            // menggagalkan login yang sudah berhasil.
            report($exception);
        }
    }

    private function approve(LoginSessionNotification $notification, Request $request): string
    {
        $session = $notification->loginSession;

        DB::transaction(function () use ($notification, $session): void {
            $this->resolveAll($notification, 'approved');

            $session->forceFill([
                'status' => 'verified',
                'verified_at' => now(),
            ])->save();
        });

        app(AuditLogService::class)->record(
            action: 'LOGIN_APPROVED',
            module: 'Keamanan',
            description: 'Login baru diverifikasi dari sesi lain.',
            newValues: ['login_session_id' => $session->id],
            userId: $notification->user_id,
        );

        return 'approved';
    }

    private function deny(LoginSessionNotification $notification, Request $request): string
    {
        $target = $notification->loginSession;
        $targetHash = $target->session_id_hash;
        $user = $notification->user;

        $keepHash = $this->responderSessionToKeep($user, $request, $targetHash);

        DB::transaction(function () use ($notification, $target, $user, $targetHash, $keepHash): void {
            $this->resolveAll($notification, 'denied');

            $target->forceFill([
                'status' => 'suspicious',
                'ended_at' => now(),
            ])->save();

            $this->deleteSessionRecord($target);

            LoginSession::query()
                ->where('user_id', $user->id)
                ->where('session_id_hash', '!=', $targetHash)
                ->whereIn('status', ['active', 'verified'])
                ->get()
                ->each(function (LoginSession $session) use ($keepHash): void {
                    if ($keepHash !== null && $session->session_id_hash === $keepHash) {
                        return;
                    }

                    $session->forceFill([
                        'status' => 'ended',
                        'ended_at' => now(),
                    ])->save();

                    $this->deleteSessionRecord($session);
                });
        });

        app(AuditLogService::class)->record(
            action: 'SUSPICIOUS_LOGIN_DENIED',
            module: 'Keamanan',
            description: 'Login baru ditolak; sesi lain diakhiri dan pengguna disarankan mengganti password.',
            newValues: [
                'login_session_id' => $target->id,
                'ip_address' => (string) $target->ip_address,
            ],
            userId: $user->id,
        );

        return 'denied';
    }

    /**
     * Jika keputusan diambil dari sesi pengguna yang sah (bukan sesi baru),
     * sesi itu dipertahankan. Sesi lain tetap diakhiri.
     */
    private function responderSessionToKeep(User $user, Request $request, string $targetHash): ?string
    {
        $authenticated = $request->user();

        if (! $authenticated instanceof User || $authenticated->id !== $user->id) {
            return null;
        }

        $currentHash = $this->currentHash($request);

        if ($currentHash === $targetHash) {
            return null;
        }

        $knownSession = LoginSession::query()
            ->where('user_id', $user->id)
            ->where('session_id_hash', $currentHash)
            ->exists();

        return $knownSession ? $currentHash : null;
    }

    private function resolveAll(LoginSessionNotification $notification, string $response): void
    {
        LoginSessionNotification::query()
            ->where('login_session_id', $notification->login_session_id)
            ->where('status', 'pending')
            ->update([
                'status' => $response,
                'response' => $response,
                'responded_at' => now(),
            ]);

        $notification->refresh();
    }

    /**
     * @return array{browser: string, os: string, device: string}
     */
    private function fingerprint(Request $request): array
    {
        $agent = (string) $request->userAgent();

        $browser = match (true) {
            preg_match('/Edg\//', $agent) === 1 => 'Microsoft Edge',
            preg_match('/OPR\//', $agent) === 1 => 'Opera',
            preg_match('/Firefox\//', $agent) === 1 => 'Mozilla Firefox',
            preg_match('/Chrome\//', $agent) === 1 => 'Google Chrome',
            preg_match('/Safari\//', $agent) === 1 => 'Safari',
            default => 'Browser tidak dikenal',
        };

        $os = match (true) {
            Str::contains($agent, 'Windows NT 10.0') => 'Windows 10/11',
            Str::contains($agent, 'Windows NT 6.3') => 'Windows 8.1',
            Str::contains($agent, 'Android') => 'Android',
            Str::contains($agent, 'iPhone') || Str::contains($agent, 'iPad') => 'iOS',
            Str::contains($agent, 'Mac OS X') => 'macOS',
            Str::contains($agent, 'Linux') => 'Linux',
            default => 'Sistem tidak dikenal',
        };

        $device = match (true) {
            Str::contains($agent, 'iPad') || Str::contains($agent, 'Tablet') => 'Tablet',
            Str::contains($agent, 'Mobile') || Str::contains($agent, 'Android') => 'Mobile',
            default => 'Desktop',
        };

        return [
            'browser' => $browser,
            'os' => $os,
            'device' => $device,
        ];
    }

    private function currentSession(Request $request, ?User $user = null): ?LoginSession
    {
        $user ??= $request->user();

        if (! $user instanceof User || ! $request->hasSession()) {
            return null;
        }

        return LoginSession::query()
            ->where('user_id', $user->id)
            ->where('session_id_hash', $this->currentHash($request))
            ->first();
    }

    private function currentHash(Request $request): string
    {
        return $this->hashSessionId((string) $request->session()->getId());
    }

    private function hashSessionId(string $sessionId): string
    {
        return hash('sha256', $sessionId);
    }

    private function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    private function sessionExists(LoginSession $session): bool
    {
        if (config('session.driver') !== 'database') {
            return true;
        }

        $table = (string) config('session.table', 'sessions');

        if (! Schema::hasTable($table)) {
            return false;
        }

        try {
            return DB::table($table)->where('id', $session->session_id)->exists();
        } catch (DecryptException|QueryException) {
            return false;
        }
    }

    private function deleteSessionRecord(LoginSession $session): void
    {
        if (config('session.driver') !== 'database') {
            return;
        }

        $table = (string) config('session.table', 'sessions');

        if (! Schema::hasTable($table)) {
            return;
        }

        try {
            DB::table($table)->where('id', $session->session_id)->delete();
        } catch (DecryptException|QueryException) {
            // Sesi sudah dihapus pihak lain atau kunci enkripsi berubah.
        }
    }
}
