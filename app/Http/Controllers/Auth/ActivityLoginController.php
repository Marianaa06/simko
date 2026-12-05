<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Concerns\InteractsWithRoleLayout;
use App\Http\Controllers\Controller;
use App\Models\LoginSession;
use App\Models\User;
use App\Services\LoginSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ActivityLoginController extends Controller
{
    use InteractsWithRoleLayout;

    public function __construct(
        protected LoginSessionService $sessions,
    ) {}

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $sessions = $user->loginSessions()
            ->latest('logged_in_at')
            ->get()
            ->map(function (LoginSession $session) use ($request): array {
                $isCurrent = $this->sessions->isCurrentSession($session, $request);

                return [
                    'id' => $session->id,
                    'browser' => $session->browser ?: 'Browser tidak dikenal',
                    'os' => $session->os ?: 'Sistem tidak dikenal',
                    'device' => $session->device ?: 'Perangkat tidak dikenal',
                    'ip' => (string) $session->ip_address,
                    'logged_in_at' => $session->logged_in_at->format('d M Y, H:i').' WITA',
                    'status' => $session->status,
                    'status_label' => $this->statusLabel($session->status),
                    'status_class' => $this->statusClass($session->status),
                    'is_current' => $isCurrent,
                    'can_terminate' => ! $isCurrent && ! $session->isEnded(),
                ];
            })
            ->all();

        return view('activity-login.index', [
            'layout' => $this->layoutFor($user),
            'organization' => $this->activeOrganizationForLayout($user),
            'sessions' => $sessions,
            'passwordUrl' => route('security.edit'),
            'pollSeconds' => max(2, (int) config('security.login_notification_poll_seconds', 5)),
        ]);
    }

    public function terminate(Request $request, LoginSession $loginSession): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $this->sessions->terminate($loginSession, $user, $request);
        } catch (ValidationException $exception) {
            return back()->with('error', 'Sesi ini tidak dapat diakhiri.');
        }

        return back()->with('status', 'Sesi login tersebut telah diakhiri.');
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'active' => 'Aktif',
            'verified' => 'Terverifikasi',
            'suspicious' => 'Mencurigakan',
            default => 'Diakhiri',
        };
    }

    private function statusClass(string $status): string
    {
        return match ($status) {
            'active' => 'login-badge-active',
            'verified' => 'login-badge-verified',
            'suspicious' => 'login-badge-suspicious',
            default => 'login-badge-ended',
        };
    }
}
