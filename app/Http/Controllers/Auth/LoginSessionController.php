<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginSessionNotification;
use App\Services\LoginSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;

class LoginSessionController extends Controller
{
    public function __construct(
        protected LoginSessionService $sessions,
    ) {}

    public function poll(Request $request): JsonResponse
    {
        $this->sessions->markCurrentSessionSeen($request);

        $notifications = $this->sessions->pendingForCurrentSession($request)
            ->map(fn (LoginSessionNotification $notification): array => $this->sessions->payload($notification))
            ->values()
            ->all();

        return response()->json([
            'notifications' => $notifications,
            'interval' => max(2, (int) config('security.login_notification_poll_seconds', 5)),
        ]);
    }

    /**
     * Tautan dari email: URL harus bertanda tangan, belum kedaluwarsa, dan
     * token sesuai dengan keputusan yang dipilih.
     */
    public function respondFromEmail(Request $request): RedirectResponse
    {
        $decision = (string) $request->query('decision', '');

        if (! in_array($decision, ['approve', 'deny'], true) || ! URL::hasValidSignature($request)) {
            return $this->invalidResponse('Tautan konfirmasi tidak valid atau sudah kedaluwarsa. Silakan masuk untuk memeriksa Aktivitas Login.');
        }

        $token = (string) $request->route('token');
        $column = $decision === 'approve' ? 'approve_token_hash' : 'deny_token_hash';

        $notification = LoginSessionNotification::query()
            ->where($column, hash('sha256', $token))
            ->first();

        if (! $notification) {
            return $this->invalidResponse('Tautan konfirmasi tidak ditemukan atau sudah digunakan.');
        }

        return $this->respond($notification, $decision, $request);
    }

    /** Respons dari banner polling di dalam aplikasi. */
    public function respondInApp(Request $request, LoginSessionNotification $notification): JsonResponse
    {
        $user = $request->user();
        $decision = (string) $request->input('decision', '');

        if ($user === null || $notification->user_id !== $user->id) {
            return response()->json(['message' => 'Notifikasi tidak ditemukan.'], 404);
        }

        try {
            $this->sessions->ensureRecipient($notification, $request);
            $result = $this->sessions->respond($notification, $decision, $request);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => $this->firstError($exception),
            ], 422);
        }

        return response()->json([
            'status' => $result,
            'message' => $result === 'approve'
                ? 'Login baru telah diverifikasi.'
                : 'Login baru ditolak. Sesi lain diakhiri; segera ubah password Anda.',
        ]);
    }

    private function respond(LoginSessionNotification $notification, string $decision, Request $request): RedirectResponse
    {
        $user = $notification->user;

        try {
            $result = $this->sessions->respond($notification, $decision, $request);
        } catch (ValidationException $exception) {
            return $this->invalidResponse($this->firstError($exception));
        }

        $authenticated = Auth::guard('web')->check() && Auth::id() === $user->id;

        if ($result === 'deny' && $authenticated && $this->sessions->currentSessionIsEnded($request)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $authenticated = false;
        }

        if ($result === 'approve') {
            return $authenticated
                ? redirect()->route('activity-login.index')->with('status', 'Login baru diverifikasi. Sesi tersebut kini ditandai aman.')
                : redirect()->route('login')->with('status', 'Login baru diverifikasi. Anda dapat masuk kembali kapan saja.');
        }

        return $authenticated
            ? redirect()->route('activity-login.index')->with('error', 'Login baru ditolak. Sesi lain telah diakhiri. Segera ubah password Anda.')
            : redirect()->route('login')->with('status', 'Login baru ditolak. Sesi lain telah diakhiri. Segera ubah password Anda.');
    }

    private function invalidResponse(string $message): RedirectResponse
    {
        return redirect()->route('login')->with('error', $message);
    }

    private function firstError(ValidationException $exception): string
    {
        $errors = $exception->errors();
        $first = reset($errors);

        return is_array($first) && $first !== [] ? (string) reset($first) : 'Permintaan tidak dapat diproses.';
    }
}
