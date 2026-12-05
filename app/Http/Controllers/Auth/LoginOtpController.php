<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Services\LoginOtpService;
use App\Services\LoginSecurityService;
use App\Services\LoginSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Laravel\Fortify\Contracts\LoginResponse;

class LoginOtpController extends Controller
{
    public function __construct(
        protected LoginOtpService $otp,
        protected LoginSecurityService $security,
        protected LoginSessionService $sessions,
    ) {}

    public function challenge(Request $request): View|RedirectResponse
    {
        $challenge = $this->activeChallenge($request);

        if (! $challenge) {
            return $this->expired($request);
        }

        return view('pages::auth.login-otp', [
            'email' => $challenge->user->email,
            'challenge' => $challenge,
            'expiresMinutes' => max(1, (int) config('security.otp_expires_minutes', 5)),
            'cooldownSeconds' => max(0, (int) config('security.otp_resend_cooldown_seconds', 60)),
        ]);
    }

    public function verify(Request $request): mixed
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ], [
            'code.regex' => 'Kode OTP harus terdiri dari 6 digit angka.',
        ]);

        $challenge = $this->activeChallenge($request);

        if (! $challenge) {
            return $this->expired($request);
        }

        $user = $challenge->user;

        if ($user->isBlocked() || $user->isLocked()) {
            $this->otp->consume($challenge);
            $this->forgetChallenge($request);

            return redirect()->route('login')->withErrors([
                'email' => $user->isBlocked()
                    ? 'Akun diblokir. Hubungi Super Admin untuk membuka akses.'
                    : 'Akun sedang dikunci sementara. Coba lagi nanti.',
            ]);
        }

        if (! $this->otp->verify($challenge, $validated['code'])) {
            if ($challenge->consumed_at !== null) {
                $this->security->registerFailure($user);
                $this->forgetChallenge($request);

                return redirect()->route('login')->withErrors([
                    'email' => 'Terlalu banyak percobaan kode OTP. Silakan login kembali untuk meminta kode baru.',
                ]);
            }

            throw ValidationException::withMessages([
                'code' => ['Kode OTP salah atau sudah kedaluwarsa. Sisa percobaan: '.max(0, $challenge->max_attempts - $challenge->attempts).'.'],
            ]);
        }

        $remember = (bool) $request->session()->pull('login.otp_remember', false);
        $this->forgetChallenge($request);

        Auth::guard('web')->login($user, $remember);
        $request->session()->regenerate();

        // Admin/Super Admin tetap memakai konfirmasi email + OTP, tetapi
        // tidak dikirimi notifikasi login sesi lain.
        $this->sessions->register($user, $request, notify: ! $user->isSystemAdmin());

        return app(LoginResponse::class)->toResponse($request);
    }

    public function resend(Request $request): RedirectResponse
    {
        $challenge = $this->activeChallenge($request);

        if (! $challenge) {
            return $this->expired($request);
        }

        $this->otp->issue($challenge->user, $request, resend: true);

        return redirect()->route('login.otp.challenge')
            ->with('status', 'Kode OTP baru telah dikirim ke email Anda. Kode lama sudah tidak berlaku.');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $challenge = $this->activeChallenge($request);

        if ($challenge) {
            $this->otp->consume($challenge);
        }

        $this->forgetChallenge($request);

        return redirect()->route('login')->with('status', 'Verifikasi dibatalkan. Silakan login kembali.');
    }

    protected function activeChallenge(Request $request): ?OtpCode
    {
        $byId = $this->otp->findActiveById((int) $request->session()->get('login.otp_id', 0));

        if ($byId) {
            return $byId;
        }

        return $this->otp->findActive(
            (string) $request->session()->get('login.otp_token', '')
        );
    }

    protected function forgetChallenge(Request $request): void
    {
        $request->session()->forget([
            'login.otp_id',
            'login.otp_token',
            'login.otp_remember',
        ]);
    }

    protected function expired(Request $request): RedirectResponse
    {
        $this->forgetChallenge($request);

        return redirect()->route('login')->withErrors([
            'email' => 'Sesi verifikasi OTP kedaluwarsa. Silakan login kembali.',
        ]);
    }
}
