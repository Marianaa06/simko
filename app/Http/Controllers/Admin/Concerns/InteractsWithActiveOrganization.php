<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

trait InteractsWithActiveOrganization
{
    protected function isSystemAdmin(): bool
    {
        return (bool) auth()->user()?->isSystemAdmin();
    }

    protected function activeOrganization(): ?Organization
    {
        $organizationId = session('active_organization_id');

        if (! $organizationId) {
            return null;
        }

        return Organization::where('is_active', true)
            ->whereKey($organizationId)
            ->first();
    }

    /**
     * @return Collection<int, Organization>
     */
    protected function accessibleOrganizations(): Collection
    {
        if ($this->isSystemAdmin()) {
            return Organization::where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        $activeOrganization = $this->activeOrganization();

        return $activeOrganization
            ? collect([$activeOrganization])
            : collect();
    }

    /**
     * Pastikan organisasi aktif tersedia. Admin Sistem boleh memakai
     * organisasi aktif pertama sebagai fallback.
     */
    protected function requireActiveOrganization(): Organization
    {
        $activeOrganization = $this->activeOrganization();

        if ($activeOrganization) {
            return $activeOrganization;
        }

        if ($this->isSystemAdmin()) {
            $fallback = Organization::where('is_active', true)
                ->orderBy('name')
                ->first();

            if ($fallback) {
                session([
                    'active_organization_id' => $fallback->id,
                    'active_organization_name' => $fallback->name,
                ]);

                return $fallback;
            }
        }

        abort(403, 'Organisasi aktif belum dipilih.');
    }

    /**
     * Admin Sistem boleh mengakses seluruh organisasi. Pengguna lain hanya
     * boleh mengakses organisasi yang sedang aktif.
     */
    protected function ensureOrganizationAccess(int $organizationId): void
    {
        if ($this->isSystemAdmin()) {
            return;
        }

        $activeOrganization = $this->activeOrganization();

        if (! $activeOrganization || (int) $activeOrganization->id !== $organizationId) {
            abort(403, 'Kamu hanya dapat mengelola data organisasi aktif.');
        }
    }

    /**
     * Pastikan record milik organisasi yang boleh diakses pengguna.
     */
    protected function ensureRecordAccess(Model $record): void
    {
        if ($this->isSystemAdmin()) {
            return;
        }

        $activeOrganization = $this->activeOrganization();

        if (
            ! $activeOrganization
            || (int) $record->getAttribute('organization_id') !== (int) $activeOrganization->id
        ) {
            abort(404);
        }
    }
}
