<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Organization;
use App\Models\Role;
use App\Models\User;

trait InteractsWithRoleLayout
{
    protected function layoutFor(User $user): string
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
    protected function activeOrganizationForLayout(User $user): ?Organization
    {
        $organizationId = (int) session('active_organization_id', 0);

        $organization = $organizationId > 0
            ? Organization::where('is_active', true)->find($organizationId)
            : null;

        if ($organization || ! $user->isSystemAdmin()) {
            return $organization;
        }

        $organization = Organization::where('is_active', true)
            ->orderBy('name')
            ->first();

        if ($organization) {
            session([
                'active_organization_id' => $organization->id,
                'active_organization_name' => $organization->name,
            ]);
        }

        return $organization;
    }
}
