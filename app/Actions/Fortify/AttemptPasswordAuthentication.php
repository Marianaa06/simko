<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\UserAgreement;
use App\Services\LoginApprovalService;
use App\Services\LoginSecurityService;
use Closure;
use Illuminate\Auth\Events\Failed;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class AttemptPasswordAuthentication
{
    public function __construct(
        protected StatefulGuard $guard,
        protected LoginRateLimiter $limiter,
        protected LoginSecurityService $security,
        protected LoginApprovalService $approval,
    ) {}

    public function handle(Request $request, Closure $next): mixed
    {
        $email = Str::lower(trim((string) $request->input(Fortify::username())));
        $request->merge([Fortify::username() => $email]);

        // Persetujuan Syarat Layanan dan Syarat & Ketentuan wajib dicentang
        // setiap kali pengguna akan login.
        Validator::make($request->all(), [
            'accepted_tos' => ['required', 'accepted'],
            'accepted_tc' => ['required', 'accepted'],
        ], [
            'accepted_tos.required' => 'Anda wajib menyetujui Syarat Layanan sebelum login.',
            'accepted_tos.accepted' => 'Anda wajib menyetujui Syarat Layanan sebelum login.',
            'accepted_tc.required' => 'Anda wajib menyetujui Syarat & Ketentuan sebelum login.',
            'accepted_tc.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan sebelum login.',
        ])->validate();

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

            // Percobaan yang baru saja memicu kunci/blokir harus langsung
            // menampilkan pesan yang sesuai, bukan pesan gagal generik.
            if ($user) {
                $this->security->ensureCanAttempt($user);
            }

            throw ValidationException::withMessages([
                Fortify::username() => [trans('auth.failed')],
            ]);
        }

        // OTP dikirim ke email asli pengguna, jadi email harus terverifikasi
        // lebih dulu. Tautan verifikasi dikirim ulang bila diperlukan.
        if (Features::emailVerification() && ! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();

            throw ValidationException::withMessages([
                Fortify::username() => ['Email Anda belum terverifikasi. Kami telah mengirim tautan verifikasi ke email tersebut.'],
            ]);
        }

        $this->limiter->clear($request);
        $this->security->resetFailures($user);

        $this->recordAgreements($user);

        // Semua pengguna, termasuk Admin dan Super Admin, melewati email
        // konfirmasi sebelum OTP dikirim.
        $this->approval->issue($user, $request);

        return redirect()->route('login.approval.challenge');
    }

    /**
     * Simpan persetujuan dokumen legal yang dicentang saat login.
     */
    private function recordAgreements(User $user): void
    {
        $version = (string) config('legal.version');
        $acceptedAt = now();

        foreach (['tos', 'tc'] as $documentType) {
            UserAgreement::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'document_type' => $documentType,
                    'version' => $version,
                ],
                [
                    'accepted_at' => $acceptedAt,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]
            );
        }
    }
}
