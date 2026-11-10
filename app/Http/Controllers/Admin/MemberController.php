<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')->get();

        $roles = Role::orderBy('id')->get();

        $query = User::query()->with([
            'organizations' => function ($query) {
                $query->withPivot(['role_id', 'is_active']);
            }
        ]);

        if ($request->filled('organization_id')) {
            $organizationId = $request->integer('organization_id');

            $query->whereHas('organizations', function ($query) use ($organizationId) {
                $query->where('organizations.id', $organizationId)
                    ->where('organization_user.is_active', true);
            });
        }

        $users = $query->orderBy('name')->get();

        $organization = Organization::find(session('active_organization_id'));

        return view('admin.members.index', compact(
            'users', 'organizations', 'roles', 'organization'
        ));
    }

    public function create()
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')->get();

        $roles = Role::orderBy('id')->get();

        $organization = Organization::find(session('active_organization_id'));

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

        $organization = Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->organizations()->attach($organization->id, [
            'role_id' => $validated['role_id'],
            'is_active' => true,
        ]);

        AuditLogService::class;
        app(AuditLogService::class)->record(
            action: 'CREATE',
            module: 'Data Anggota',
            description: 'Menambahkan anggota ' . $user->name,
            newValues: [
                'name' => $user->name,
                'email' => $user->email,
                'organization' => $organization->name,
                'role_id' => $validated['role_id'],
            ]
        );

        return redirect()->route('admin.members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(User $member)
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')->get();

        $roles = Role::orderBy('id')->get();

        $member->load('organizations');

        $organization = Organization::find(session('active_organization_id'));

        return view('admin.members.edit', [
            'user' => $member,
            'organizations' => $organizations,
            'roles' => $roles,
            'organization' => $organization,
        ]);
    }

    public function update(Request $request, User $member)
    {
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
            description: 'Memperbarui data anggota ' . $member->name,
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

        $organization = Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $membership = $user->organizations()
            ->where('organizations.id', $organization->id)
            ->first();

        if (!$membership) {
            abort(404, 'Anggota tidak terdaftar di organisasi tersebut.');
        }

        $oldRoleId = $membership->pivot->role_id;
        $oldRole = Role::find($oldRoleId);
        $newRole = Role::findOrFail($validated['role_id']);

        $user->organizations()->updateExistingPivot($organization->id, [
            'role_id' => $validated['role_id'],
        ]);

        app(AuditLogService::class)->record(
            action: 'UPDATE',
            module: 'Data Anggota',
            description: 'Mengubah peran ' . $user->name .
                ' dari ' . ($oldRole?->display_name ?? 'Tidak diketahui') .
                ' menjadi ' . $newRole->display_name,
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

        $organization = Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $membership = $user->organizations()
            ->where('organizations.id', $organization->id)
            ->first();

        if (!$membership) {
            abort(404, 'Anggota tidak terdaftar di organisasi tersebut.');
        }

        $currentStatus = (bool) $membership->pivot->is_active;
        $newStatus = !$currentStatus;

        $user->organizations()->updateExistingPivot($organization->id, [
            'is_active' => $newStatus,
        ]);

        app(AuditLogService::class)->record(
            action: 'UPDATE',
            module: 'Data Anggota',
            description: $newStatus
                ? 'Mengaktifkan anggota ' . $user->name
                : 'Menonaktifkan anggota ' . $user->name,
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
}
