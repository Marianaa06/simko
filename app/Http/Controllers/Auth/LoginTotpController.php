<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginTotpChallenge;
use App\Services\LoginSecurityService;
use App\Services\LoginTotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\LoginResponse;

class LoginTotpController extends Controller
{
    public function __construct(
        protected LoginTotpService $totp,
        protected LoginSecurityService $security,
    ) {}

    public function challenge(Request $request)
    {
        $challenge = $this->activeChallenge($request);

        if (! $challenge) {
            return $this->expired($request);
        }

        if ($challenge->stage === 'enroll') {
            return redirect()->route('login.totp.setup');
        }

        return view('pages::auth.login-totp');
    }

    public function setup(Request $request)
    {
        $challenge = $this->activeChallenge($request);

        if (! $challenge) {
            return $this->expired($request);
        }

        if ($challenge->stage !== 'enroll') {
            return redirect()->route('login.totp.challenge');
        }

        $user = $challenge->user;
        $secret = $this->totp->secret($user);

        if ($secret === null) {
            return $this->expired($request);
        }

        return view('pages::auth.login-totp-setup', [
            'qrCodeSvg' => $user->twoFactorQrCodeSvg(),
            'secret' => $secret,
        ]);
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'recovery_code' => ['nullable', 'string', 'max:255'],
        ]);

        $code = trim((string) ($validated['code'] ?? ''));
        $recoveryCode = trim((string) ($validated['recovery_code'] ?? ''));

        if ($code === '' && $recoveryCode === '') {
            throw ValidationException::withMessages([
                'code' => ['Masukkan kode authenticator atau kode pemulihan.'],
            ]);
        }

        $challenge = $this->activeChallenge($request);

        if (! $challenge) {
            return $this->expired($request);
        }

        $user = $challenge->user;

        if ($user->isBlocked() || $user->isLocked()) {
            $this->totp->consume($challenge);
            $request->session()->forget('login.totp_token');

            return redirect()->route('login')->withErrors([
                'email' => $user->isBlocked()
                    ? 'Akun diblokir. Hubungi Super Admin untuk membuka akses.'
                    : 'Akun sedang dikunci sementara. Coba lagi nanti.',
            ]);
        }

        if ($recoveryCode !== '') {
            $valid = $this->totp->verifyRecoveryCode($user, $recoveryCode);

            if ($valid) {
                $user->replaceRecoveryCode($recoveryCode);
            }
        } else {
            $valid = $this->totp->verifyTotp($user, $code);
        }

        if (! $valid) {
            $exhausted = $this->totp->registerFailedAttempt($challenge);

            if ($exhausted) {
                $request->session()->forget('login.totp_token');
                $this->security->registerFailure($user);

                return redirect()->route('login')->withErrors([
                    'email' => 'Terlalu banyak percobaan kode verifikasi. Silakan login kembali.',
                ]);
            }

            $remaining = max(0, $challenge->max_attempts - $challenge->attempts);

            throw ValidationException::withMessages([
                $recoveryCode !== '' ? 'recovery_code' : 'code' => [
                    "Kode verifikasi salah. Sisa percobaan: {$remaining}.",
                ],
            ]);
        }

        if ($challenge->stage === 'enroll') {
            $user->forceFill(['two_factor_confirmed_at' => now()])->save();
        }

        $this->totp->consume($challenge);
        $request->session()->forget('login.totp_token');

        Auth::guard('web')->login($user, false);
        $request->session()->regenerate();

        return app(LoginResponse::class)->toResponse($request);
    }

    public function confirmSetup(Request $request)
    {
        return $this->verify($request);
    }

    public function cancel(Request $request)
    {
        $token = (string) $request->session()->get('login.totp_token', '');

        if ($token !== '' && ($challenge = $this->totp->findActive($token))) {
            $this->totp->consume($challenge);
        }

        $request->session()->forget('login.totp_token');

        return redirect()->route('login')->with('status', 'Verifikasi dibatalkan. Silakan login kembali.');
    }

    protected function activeChallenge(Request $request): ?LoginTotpChallenge
    {
        $token = (string) $request->session()->get('login.totp_token', '');

        if ($token === '') {
            return null;
        }

        return $this->totp->findActive($token);
    }

    protected function expired(Request $request)
    {
        $request->session()->forget('login.totp_token');

        return redirect()->route('login')->withErrors([
            'email' => 'Sesi verifikasi dua faktor kedaluwarsa. Silakan login kembali.',
        ]);
    }
}
