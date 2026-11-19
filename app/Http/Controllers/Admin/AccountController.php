<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\LoginTotpChallenge;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\LoginSecurityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;

class AccountController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(Request $request): View
    {
        $query = User::query()->with([
            'organizations' => function ($query) {
                $query->withPivot(['role_id', 'is_active']);
            },
        ]);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        match ($request->input('status')) {
            'blocked' => $query->where('is_blocked', true),
            'locked' => $query->where('locked_until', '>', now()),
            'active' => $query->where('is_blocked', false)
                ->where(function ($query) {
                    $query->whereNull('locked_until')
                        ->orWhere('locked_until', '<=', now());
                }),
            'two_factor_enabled' => $query->whereNotNull('two_factor_confirmed_at'),
            'two_factor_disabled' => $query->whereNull('two_factor_confirmed_at'),
            'super_admin' => $query->where('is_super_admin', true),
            'system_admin' => $query->where('is_system_admin', true),
            'regular' => $query->where('is_system_admin', false),
            default => null,
        };

        $users = $query->orderBy('name')->paginate(20)->withQueryString();

        $summary = [
            'total' => User::count(),
            'blocked' => User::where('is_blocked', true)->count(),
            'locked' => User::where('locked_until', '>', now())->count(),
            'two_factor_enabled' => User::whereNotNull('two_factor_confirmed_at')->count(),
        ];

        $organization = $this->activeOrganization();

        return view('admin.accounts.index', compact(
            'users',
            'summary',
            'organization'
        ));
    }

    public function block(Request $request, User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat memblokir akun sendiri.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        app(LoginSecurityService::class)->block(
            $user,
            (int) auth()->id(),
            $validated['reason'] ?? 'Diblokir oleh Super Admin.'
        );

        return back()->with('success', 'Akun '.$user->name.' berhasil diblokir.');
    }

    public function unblock(User $user): RedirectResponse
    {
        app(LoginSecurityService::class)->unblock($user, (int) auth()->id());

        return back()->with('success', 'Akun '.$user->name.' berhasil diaktifkan kembali.');
    }

    public function resetLockout(User $user): RedirectResponse
    {
        app(LoginSecurityService::class)->resetFailures($user);

        app(AuditLogService::class)->record(
            action: 'RESET_LOGIN_LOCKOUT',
            module: 'Keamanan',
            description: 'Mereset kunci login akun '.$user->name.'.',
            userId: (int) auth()->id(),
        );

        return back()->with('success', 'Kunci login akun '.$user->name.' berhasil direset.');
    }

    public function disableTwoFactor(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menonaktifkan 2FA akun sendiri dari halaman ini.');
        }

        app(DisableTwoFactorAuthentication::class)($user);

        LoginTotpChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        app(AuditLogService::class)->record(
            action: 'DISABLE_TWO_FACTOR',
            module: 'Keamanan',
            description: 'Menonaktifkan 2FA akun '.$user->name.'.',
            userId: (int) auth()->id(),
        );

        return back()->with('success', '2FA akun '.$user->name.' berhasil dinonaktifkan.');
    }

    public function updateSystemRole(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'is_super_admin' => ['required', 'boolean'],
        ]);

        $makeSuperAdmin = (bool) $validated['is_super_admin'];

        if ($makeSuperAdmin) {
            if ($user->isSuperAdmin()) {
                return back()->with('success', 'Akun sudah menjadi Super Admin.');
            }

            $user->forceFill([
                'is_super_admin' => true,
                'is_system_admin' => true,
            ])->save();

            app(AuditLogService::class)->record(
                action: 'UPDATE',
                module: 'Akun Sistem',
                description: 'Mempromosikan '.$user->name.' menjadi Super Admin',
                oldValues: ['is_super_admin' => false],
                newValues: ['is_super_admin' => true, 'is_system_admin' => true],
                userId: (int) auth()->id(),
            );

            return back()->with('success', 'Akun berhasil dipromosikan menjadi Super Admin.');
        }

        if (! $user->isSuperAdmin()) {
            return back()->with('success', 'Akun bukan Super Admin.');
        }

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menurunkan Super Admin milik sendiri.');
        }

        if (User::where('is_super_admin', true)->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu Super Admin aktif.');
        }

        $user->forceFill([
            'is_super_admin' => false,
            'is_system_admin' => true,
        ])->save();

        app(AuditLogService::class)->record(
            action: 'UPDATE',
            module: 'Akun Sistem',
            description: 'Menurunkan '.$user->name.' menjadi Admin Sistem',
            oldValues: ['is_super_admin' => true],
            newValues: ['is_super_admin' => false, 'is_system_admin' => true],
            userId: (int) auth()->id(),
        );

        return back()->with('success', 'Akun berhasil diturunkan menjadi Admin Sistem.');
    }
}
