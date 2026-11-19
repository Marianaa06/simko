<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Services\LoginSecurityService;
use App\Services\LoginTotpService;
use Closure;
use Illuminate\Auth\Events\Failed;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class AttemptPasswordAuthentication
{
    public function __construct(
        protected StatefulGuard $guard,
        protected LoginRateLimiter $limiter,
        protected LoginSecurityService $security,
        protected LoginTotpService $totp,
    ) {}

    public function handle(Request $request, Closure $next): mixed
    {
        $email = Str::lower(trim((string) $request->input(Fortify::username())));
        $request->merge([Fortify::username() => $email]);

        if ($this->limiter->tooManyAttempts($request)) {
            throw ValidationException::withMessages([
                Fortify::username() => [
                    'Terlalu banyak percobaan login. Coba lagi dalam '.$this->limiter->availableIn($request).' detik.',
                ],
            ]);
        }

        $user = User::where(Fortify::username(), $email)->first();

        if ($user) {
            $this->security->ensureCanAttempt($user);
        }

        $credentials = [
            Fortify::username() => $email,
            'password' => (string) $request->input('password'),
        ];

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            $this->limiter->increment($request);

            if ($user) {
                $this->security->registerFailure($user);
            }

            event(new Failed('web', $user, $credentials));

            throw ValidationException::withMessages([
                Fortify::username() => [trans('auth.failed')],
            ]);
        }

        $this->limiter->clear($request);
        $this->security->resetFailures($user);

        $challenge = $this->totp->start($user, $request);

        if (! $challenge) {
            Auth::guard('web')->login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return app(LoginResponse::class)->toResponse($request);
        }

        return redirect()->route(
            $challenge->stage === 'enroll'
                ? 'login.totp.setup'
                : 'login.totp.challenge'
        );
    }
}
