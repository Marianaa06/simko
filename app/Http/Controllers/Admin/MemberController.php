<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\LoginSecurityService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    private function isSystemAdmin(): bool
    {
        return (bool) auth()->user()?->isSystemAdmin();
    }

    private function activeOrganization(): ?Organization
    {
        $organizationId = session('active_organization_id');

        if (! $organizationId) {
            return null;
        }

        return Organization::where('is_active', true)->find($organizationId);
    }

    private function orgRoles()
    {
        return Role::whereNotIn('name', ['super_admin'])->orderBy('id')->get();
    }

    private function ensureOrganizationAccess(int $organizationId): void
    {
        if ($this->isSystemAdmin()) {
            return;
        }

        $activeOrganization = $this->activeOrganization();

        if (! $activeOrganization || $activeOrganization->id !== $organizationId) {
            abort(403, 'Kamu hanya dapat mengelola anggota organisasi aktif.');
        }
    }

    private function ensureMemberAccess(User $member): void
    {
        if ($this->isSystemAdmin()) {
            return;
        }

        $activeOrganization = $this->activeOrganization();

        $hasAccess = $activeOrganization
            && $member->organizations()
                ->where('organizations.id', $activeOrganization->id)
                ->exists();

        if (! $hasAccess) {
            abort(403, 'Kamu tidak memiliki akses ke anggota ini.');
        }
    }

    private function ensureCanManageSystemAccount(User $member): void
    {
        if ($member->isSystemAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat mengelola akun sistem.');
        }
    }

    private function accessibleOrganizations()
    {
        if ($this->isSystemAdmin()) {
            return Organization::where('is_active', true)
                ->orderBy('name')->get();
        }

        $activeOrganization = $this->activeOrganization();

        return collect($activeOrganization ? [$activeOrganization] : []);
    }

    public function index(Request $request)
    {
        $activeOrganization = $this->activeOrganization();
        $organizations = $this->accessibleOrganizations();
        $roles = $this->orgRoles();

        $query = User::query()->with([
            'organizations' => function ($query) {
                $query->withPivot(['role_id', 'is_active']);
            },
        ]);

        if (! $this->isSystemAdmin()) {
            if (! $activeOrganization) {
                abort(403, 'Organisasi aktif belum dipilih.');
            }

            $query->whereHas('organizations', function ($query) use ($activeOrganization) {
                $query->where('organizations.id', $activeOrganization->id)
                    ->where('organization_user.is_active', true);
            });
        } elseif ($request->filled('organization_id')) {
            $organizationId = $request->integer('organization_id');

            $query->whereHas('organizations', function ($query) use ($organizationId) {
                $query->where('organizations.id', $organizationId)
                    ->where('organization_user.is_active', true);
            });
        }

        $users = $query->orderBy('name')->get();
        $organization = $activeOrganization;

        $canManageSystemAccounts = (bool) auth()->user()?->isSuperAdmin();

        $systemUsers = $canManageSystemAccounts
            ? User::query()
                ->where(function ($query) {
                    $query->where('is_super_admin', true)
                        ->orWhere('is_system_admin', true);
                })
                ->orderBy('name')
                ->get()
            : collect();

        return view('admin.members.index', compact(
            'users',
            'organizations',
            'roles',
            'organization',
            'activeOrganization',
            'canManageSystemAccounts',
            'systemUsers',
        ));
    }

    public function create()
    {
        $organizations = $this->accessibleOrganizations();
        $roles = $this->orgRoles();
        $organization = $this->activeOrganization();

        return view('admin.members.create', compact(
            'organizations', 'roles', 'organization'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

        $organization = Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $role = Role::whereNotIn('name', ['super_admin'])
            ->findOrFail($validated['role_id']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();

        $user->organizations()->attach($organization->id, [
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        app(AuditLogService::class)->record(
            action: 'CREATE',
            module: 'Data Anggota',
            description: 'Menambahkan anggota '.$user->name,
            newValues: [
                'name' => $user->name,
                'email' => $user->email,
                'organization' => $organization->name,
                'role_id' => $role->id,
            ]
        );

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Daftarkan pengguna yang sudah punya akun ke dalam organisasi.
     *
     * Pendaftaran publik sengaja tidak memberikan keanggotaan organisasi.
     * Admin perlu jalur ini untuk menetapkan user yang sudah verifikasi email.
     */
    public function attach(Request $request): View
    {
        $organizations = $this->accessibleOrganizations();
        $requestedOrganizationId = $request->integer('organization_id');
        $organization = $requestedOrganizationId > 0
            ? $organizations->firstWhere('id', $requestedOrganizationId)
            : $organizations->first();

        $users = collect();

        if ($organization) {
            $search = trim($request->string('q')->toString());

            $users = User::query()
                ->whereDoesntHave('organizations', function ($query) use ($organization) {
                    $query->where('organizations.id', $organization->id)
                        ->where('organization_user.is_active', true);
                })
                ->when(! $this->isSystemAdmin(), function ($query) {
                    $query->where('is_system_admin', false)
                        ->where('is_super_admin', false);
                })
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    });
                })
                ->orderBy('name')
                ->get();
        }

        return view('admin.members.attach', [
            'organizations' => $organizations,
            'organization' => $organization,
            'users' => $users,
            'roles' => $this->orgRoles(),
        ]);
    }

    public function attachStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

        $organization = Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);
        $user = User::findOrFail($validated['user_id']);
        $role = Role::whereNotIn('name', ['super_admin'])
            ->findOrFail($validated['role_id']);

        $this->ensureCanManageSystemAccount($user);

        $existing = $user->organizations()
            ->where('organizations.id', $organization->id)
            ->withPivot(['role_id', 'is_active'])
            ->first();

        if ($existing && $existing->pivot->getAttribute('is_active')) {
            return redirect()->route('admin.members.attach', [
                'organization_id' => $organization->id,
            ])->with('error', 'Pengguna ini sudah menjadi anggota aktif organisasi tersebut.');
        }

        if ($existing) {
            $user->organizations()->updateExistingPivot($organization->id, [
                'role_id' => $role->id,
                'is_active' => true,
            ]);
            $description = 'Mengaktifkan kembali keanggotaan '.$user->name;
            $action = 'UPDATE';
        } else {
            $user->organizations()->attach($organization->id, [
                'role_id' => $role->id,
                'is_active' => true,
            ]);
            $description = 'Menetapkan pengguna terdaftar '.$user->name.' sebagai anggota';
            $action = 'CREATE';
        }

        app(AuditLogService::class)->record(
            action: $action,
            module: 'Data Anggota',
            description: $description,
            newValues: [
                'user_id' => $user->id,
                'organization' => $organization->name,
                'role_id' => $role->id,
                'is_active' => true,
            ]
        );

        return redirect()->route('admin.members.index', [
            'organization_id' => $organization->id,
        ])->with('success', 'Pengguna berhasil ditetapkan sebagai anggota organisasi.');
    }

    public function edit(User $member)
    {
        $this->ensureMemberAccess($member);
        $this->ensureCanManageSystemAccount($member);

        $organizations = $this->accessibleOrganizations();
        $roles = $this->orgRoles();

        $member->load('organizations');

        $organization = $this->activeOrganization();

        return view('admin.members.edit', [
            'user' => $member,
            'organizations' => $organizations,
            'roles' => $roles,
            'organization' => $organization,
        ]);
    }

    public function update(Request $request, User $member)
    {
        $this->ensureMemberAccess($member);
        $this->ensureCanManageSystemAccount($member);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($member->id),
            ],
        ]);

        $oldValues = [
            'name' => $member->name,
            'email' => $member->email,
        ];

        $member->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        app(AuditLogService::class)->record(
            action: 'UPDATE',
            module: 'Data Anggota',
            description: 'Memperbarui data anggota '.$member->name,
            oldValues: $oldValues,
            newValues: [
                'name' => $member->name,
                'email' => $member->email,
            ]
        );

        return redirect()->route('admin.members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);
        $this->ensureCanManageSystemAccount($user);

        $organization = Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $membership = $user->organizations()
            ->where('organizations.id', $organization->id)
            ->first();

        if (! $membership) {
            abort(404, 'Anggota tidak terdaftar di organisasi tersebut.');
        }

        $oldRoleId = $membership->pivot->role_id;
        $oldRole = Role::find($oldRoleId);
        $newRole = Role::whereNotIn('name', ['super_admin'])
            ->findOrFail($validated['role_id']);

        $user->organizations()->updateExistingPivot($organization->id, [
            'role_id' => $newRole->id,
        ]);

        app(AuditLogService::class)->record(
            action: 'UPDATE',
            module: 'Data Anggota',
            description: 'Mengubah peran '.$user->name.
                ' dari '.($oldRole?->display_name ?? 'Tidak diketahui').
                ' menjadi '.$newRole->display_name,
            oldValues: ['role_id' => $oldRoleId],
            newValues: ['role_id' => $newRole->id]
        );

        return redirect()->route('admin.members.index')
            ->with('success', 'Peran anggota berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, User $user)
    {
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);
        $this->ensureCanManageSystemAccount($user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat mengubah status keanggotaan sendiri.');
        }

        $organization = Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $membership = $user->organizations()
            ->where('organizations.id', $organization->id)
            ->first();

        if (! $membership) {
            abort(404, 'Anggota tidak terdaftar di organisasi tersebut.');
        }

        $currentStatus = (bool) $membership->pivot->is_active;
        $newStatus = ! $currentStatus;

        $user->organizations()->updateExistingPivot($organization->id, [
            'is_active' => $newStatus,
        ]);

        app(AuditLogService::class)->record(
            action: 'UPDATE',
            module: 'Data Anggota',
            description: $newStatus
                ? 'Mengaktifkan anggota '.$user->name
                : 'Menonaktifkan anggota '.$user->name,
            oldValues: ['is_active' => $currentStatus],
            newValues: ['is_active' => $newStatus]
        );

        return redirect()->route('admin.members.index')
            ->with(
                'success',
                $currentStatus
                    ? 'Anggota berhasil dinonaktifkan.'
                    : 'Anggota berhasil diaktifkan.'
            );
    }

    public function updateSystemRole(Request $request, User $user)
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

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
                userId: auth()->id(),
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
            userId: auth()->id(),
        );

        return back()->with('success', 'Akun berhasil diturunkan menjadi Admin Sistem.');
    }

    public function blockAccount(Request $request, User $user)
    {
        $this->ensureMemberAccess($user);
        $this->ensureCanManageSystemAccount($user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat memblokir akun sendiri.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        app(LoginSecurityService::class)->block(
            $user,
            auth()->id(),
            $validated['reason'] ?? 'Diblokir oleh administrator.'
        );

        return back()->with('success', 'Akun berhasil diblokir.');
    }

    public function unblockAccount(User $user)
    {
        $this->ensureMemberAccess($user);
        $this->ensureCanManageSystemAccount($user);

        app(LoginSecurityService::class)->unblock($user, auth()->id());

        return back()->with('success', 'Akun berhasil diaktifkan kembali.');
    }
}
