<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginTotpChallenge;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\LoginTotpService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;

class AccountSecurityController extends Controller
{
    public function __construct(
        protected LoginTotpService $totp,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $twoFactorEnabled = $user->hasEnabledTwoFactorAuthentication()
            && $this->totp->secret($user) !== null;

        $twoFactorPending = ! $twoFactorEnabled && $user->two_factor_secret !== null;

        return view('security.index', [
            'layout' => $this->layoutFor($user),
            'organization' => $this->activeOrganizationForLayout($user),
            'user' => $user,
            'twoFactorEnabled' => $twoFactorEnabled,
            'twoFactorPending' => $twoFactorPending,
            'twoFactorRequired' => $user->isSystemAdmin(),
            'canDisableTwoFactor' => ! $user->isSystemAdmin(),
            'qrCodeSvg' => $twoFactorPending ? $user->twoFactorQrCodeSvg() : null,
            'secret' => $twoFactorPending ? $this->totp->secret($user) : null,
            'recoveryCodes' => $twoFactorEnabled ? $this->recoveryCodes($user) : [],
        ]);
    }

    public function enable(Request $request, EnableTwoFactorAuthentication $enable): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasEnabledTwoFactorAuthentication()) {
            return redirect()->route('security.index')
                ->with('status', 'Autentikasi dua faktor sudah aktif.');
        }

        $enable($user, true);

        app(AuditLogService::class)->record(
            action: 'START_TWO_FACTOR_ENROLLMENT',
            module: 'Keamanan',
            description: 'Memulai pendaftaran autentikasi dua faktor.',
            userId: $user->id,
        );

        return redirect()->route('security.index')
            ->with('status', 'Pindai QR code dengan aplikasi authenticator, lalu masukkan kode 6 digit untuk mengaktifkan 2FA.');
    }

    public function confirm(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $user = $request->user();
        $code = preg_replace('/\s+/', '', $validated['code']) ?? '';

        if ($this->totp->secret($user) === null) {
            return redirect()->route('security.index')
                ->with('error', 'Sesi pendaftaran 2FA tidak ditemukan. Silakan mulai ulang.');
        }

        if (! $this->totp->verifyTotp($user, $code)) {
            throw ValidationException::withMessages([
                'code' => ['Kode verifikasi salah. Pastikan jam perangkat sudah sinkron, lalu coba lagi.'],
            ]);
        }

        $user->forceFill(['two_factor_confirmed_at' => now()])->save();

        app(AuditLogService::class)->record(
            action: 'ENABLE_TWO_FACTOR',
            module: 'Keamanan',
            description: 'Mengaktifkan autentikasi dua faktor.',
            userId: $user->id,
        );

        return redirect()->route('security.index')
            ->with('status', 'Autentikasi dua faktor berhasil diaktifkan. Simpan kode pemulihan di tempat aman.');
    }

    public function disable(Request $request, DisableTwoFactorAuthentication $disable): RedirectResponse
    {
        $user = $request->user();

        if ($user->isSystemAdmin()) {
            return redirect()->route('security.index')
                ->with('error', 'Super Admin dan Admin wajib menggunakan autentikasi dua faktor.');
        }

        $disable($user);

        LoginTotpChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        app(AuditLogService::class)->record(
            action: 'DISABLE_TWO_FACTOR',
            module: 'Keamanan',
            description: 'Menonaktifkan autentikasi dua faktor.',
            userId: $user->id,
        );

        return redirect()->route('security.index')
            ->with('status', 'Autentikasi dua faktor telah dinonaktifkan.');
    }

    /**
     * @return array<int, string>
     */
    private function recoveryCodes(User $user): array
    {
        if (empty($user->two_factor_recovery_codes)) {
            return [];
        }

        try {
            $codes = $user->recoveryCodes();
        } catch (DecryptException) {
            return [];
        }

        return array_values($codes);
    }

    private function layoutFor(User $user): string
    {
        if ($user->isSystemAdmin()) {
            return 'layouts.admin';
        }

        $organizationId = (int) session('active_organization_id', 0);
        $role = $organizationId > 0
            ? $user->roleInOrganization($organizationId)
            : null;

        if (! $role) {
            $membership = $user->organizations()
                ->wherePivot('is_active', true)
                ->first();

            $roleId = $membership?->pivot->getAttribute('role_id');

            $role = is_numeric($roleId)
                ? Role::whereKey((int) $roleId)->first()
                : null;
        }

        return match ($role?->name) {
            'bendahara' => 'layouts.bendahara',
            'ketua' => 'layouts.ketua',
            default => 'layouts.anggota',
        };
    }

    /**
     * Layout admin membutuhkan variabel $organization untuk sidebar.
     * Admin Sistem juga otomatis diarahkan ke organisasi aktif pertama.
     */
    private function activeOrganizationForLayout(User $user): ?Organization
    {
        if (! $user->isSystemAdmin()) {
            $organizationId = (int) session('active_organization_id', 0);

            return $organizationId > 0
                ? Organization::where('is_active', true)->find($organizationId)
                : null;
        }

        $organizationId = (int) session('active_organization_id', 0);

        $organization = $organizationId > 0
            ? Organization::where('is_active', true)->find($organizationId)
            : null;

        if (! $organization) {
            $organization = Organization::where('is_active', true)
                ->orderBy('name')
                ->first();

            if ($organization) {
                session([
                    'active_organization_id' => $organization->id,
                    'active_organization_name' => $organization->name,
                ]);
            }
        }

        return $organization;
    }
}
