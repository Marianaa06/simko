<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OtpCode;
use App\Services\LoginApprovalService;
use App\Services\LoginOtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginApprovalController extends Controller
{
    public function __construct(
        protected LoginApprovalService $approval,
        protected LoginOtpService $otp,
    ) {}

    public function challenge(Request $request): View|RedirectResponse
    {
        $challenge = $this->approval->findPendingBySession($request);

        if (! $challenge) {
            // Bisa terjadi saat tab email dan tab login berbagi sesi: salah
            // satu tab sudah menerbitkan OTP lebih dulu.
            if ($this->activeOtp($request)) {
                return redirect()->route('login.otp.challenge');
            }

            return $this->expired($request, 'Sesi konfirmasi login kedaluwarsa. Silakan login kembali.');
        }

        if ($challenge->isExpired() && $challenge->status === 'pending') {
            $challenge->forceFill(['status' => 'expired', 'responded_at' => now()])->save();
        }

        return view('pages::auth.login-approval', [
            'email' => $challenge->user->email,
            'expiresMinutes' => max(1, (int) config('security.login_approval_expires_minutes', 10)),
            'pollSeconds' => 2,
        ]);
    }

    public function status(Request $request): JsonResponse
    {
        $challenge = $this->approval->findPendingBySession($request);

        if (! $challenge) {
            if ($this->activeOtp($request)) {
                return response()->json([
                    'status' => 'otp_sent',
                    'redirect' => route('login.otp.challenge'),
                ]);
            }

            return response()->json([
                'status' => 'expired',
                'redirect' => route('login'),
                'message' => 'Sesi konfirmasi login kedaluwarsa. Silakan login kembali.',
            ]);
        }

        if ($challenge->status === 'pending' && $challenge->isExpired()) {
            $challenge->forceFill(['status' => 'expired', 'responded_at' => now()])->save();
        }

        if ($challenge->status === 'approved') {
            try {
                if ($challenge->otp_code_id) {
                    $otp = $this->otp->findActiveById($challenge->otp_code_id);

                    if (! $otp) {
                        $this->approval->consume($challenge);
                        $this->approval->forgetSession($request);

                        return response()->json([
                            'status' => 'expired',
                            'redirect' => route('login'),
                            'message' => 'Kode OTP sudah kedaluwarsa. Silakan login kembali.',
                        ]);
                    }

                    // Adopsi OTP yang sudah diterbitkan saat tautan email
                    // disetujui. Kode tidak diterbitkan ulang agar tidak
                    // menghanguskan kode yang sudah dikirim. Token mentah tidak
                    // tersedia di sini; sesi login memakai otp_id.
                    $request->session()->put('login.otp_id', $otp->id);
                    $request->session()->put('login.otp_remember', $challenge->remember);
                    $request->session()->forget('login.otp_token');
                } else {
                    $existing = $this->activeOtp($request);

                    if (! $existing) {
                        $request->merge(['remember' => $challenge->remember]);
                        $this->otp->issue($challenge->user, $request);
                    }
                }

                $this->approval->consume($challenge);
                $this->approval->forgetSession($request);

                return response()->json([
                    'status' => 'otp_sent',
                    'redirect' => route('login.otp.challenge'),
                ]);
            } catch (ValidationException $exception) {
                $this->approval->consume($challenge);
                $this->approval->forgetSession($request);
                $request->session()->flash('errors', (new ViewErrorBag)->put('default', new MessageBag([
                    'email' => $this->firstError($exception),
                ])));

                return response()->json([
                    'status' => 'error',
                    'redirect' => route('login'),
                    'message' => $this->firstError($exception),
                ], 422);
            }
        }

        if ($challenge->status === 'denied') {
            $this->approval->forgetSession($request);
            $request->session()->flash('errors', (new ViewErrorBag)->put('default', new MessageBag([
                'email' => 'Percobaan login ditolak. Akun dikunci demi keamanan. Hubungi Super Admin untuk membuka akses.',
            ])));

            return response()->json([
                'status' => 'denied',
                'redirect' => route('login'),
                'message' => 'Percobaan login ditolak. Akun dikunci demi keamanan. Hubungi Super Admin untuk membuka akses.',
            ]);
        }

        if (in_array($challenge->status, ['expired', 'consumed'], true)) {
            $this->approval->forgetSession($request);
            $request->session()->flash('errors', (new ViewErrorBag)->put('default', new MessageBag([
                'email' => 'Sesi konfirmasi login kedaluwarsa. Silakan login kembali.',
            ])));

            return response()->json([
                'status' => 'expired',
                'redirect' => route('login'),
                'message' => 'Sesi konfirmasi login kedaluwarsa. Silakan login kembali.',
            ]);
        }

        return response()->json([
            'status' => 'pending',
        ]);
    }

    /**
     * Halaman ringan untuk tab yang dibuka dari tautan email. Tab ini hanya
     * memberi sinyal ke tab login asal lalu mencoba menutup dirinya sendiri.
     */
    public function approved(): View
    {
        return view('pages::auth.login-approved');
    }

    /**
     * Tautan dari email: signed URL, sekali pakai, dan kedaluwarsa.
     */
    public function respond(Request $request): RedirectResponse
    {
        $decision = (string) $request->query('decision', '');

        if (! in_array($decision, ['approve', 'deny'], true) || ! URL::hasValidSignature($request)) {
            return redirect()->route('login')->withErrors([
                'email' => 'Tautan konfirmasi login tidak valid atau sudah kedaluwarsa.',
            ]);
        }

        $token = (string) $request->route('token');
        $challenge = $this->approval->findByResponseToken($token, $decision);

        if (! $challenge) {
            return redirect()->route('login')->withErrors([
                'email' => 'Tautan konfirmasi login tidak ditemukan atau sudah digunakan.',
            ]);
        }

        try {
            if ($decision === 'approve') {
                if (! $challenge->isPending()) {
                    return redirect()->route('login')->withErrors([
                        'email' => 'Tautan konfirmasi login sudah diproses atau kedaluwarsa.',
                    ]);
                }

                // OTP dikirim SEKARANG, saat tombol "Ya, ini saya" ditekan,
                // bukan menunggu browser login melakukan polling. OTP sengaja
                // tidak ditautkan ke sesi tab email: tab login asal yang akan
                // mengadopsinya lewat otp_code_id, sehingga alur login tidak
                // berpindah ke tab baru buatan Gmail.
                $this->otp->issueForApproval($challenge, $request, bindToSession: false);

                $this->approval->approve($challenge);

                return redirect()->route('login.approval.approved');
            }

            $this->approval->deny($challenge);

            return redirect()->route('login')->withErrors([
                'email' => 'Percobaan login ditolak. Akun dikunci demi keamanan. Hubungi Super Admin untuk membuka akses.',
            ]);
        } catch (ValidationException $exception) {
            return redirect()->route('login')->withErrors([
                'email' => $this->firstError($exception),
            ]);
        }
    }

    public function cancel(Request $request): RedirectResponse
    {
        $challenge = $this->approval->findPendingBySession($request);

        if ($challenge && $challenge->status === 'pending') {
            $challenge->forceFill(['status' => 'expired', 'responded_at' => now()])->save();
        }

        $this->approval->forgetSession($request);

        return redirect()->route('login')->with('status', 'Konfirmasi login dibatalkan. Silakan login kembali.');
    }

    private function expired(Request $request, string $message): RedirectResponse
    {
        $this->approval->forgetSession($request);

        return redirect()->route('login')->withErrors(['email' => $message]);
    }

    private function firstError(ValidationException $exception): string
    {
        $errors = $exception->errors();
        $first = reset($errors);

        return is_array($first) && $first !== [] ? (string) reset($first) : 'Permintaan tidak dapat diproses.';
    }

    private function activeOtp(Request $request): ?OtpCode
    {
        $byId = $this->otp->findActiveById((int) $request->session()->get('login.otp_id', 0));

        if ($byId) {
            return $byId;
        }

        return $this->otp->findActive(
            (string) $request->session()->get('login.otp_token', '')
        );
    }
}
