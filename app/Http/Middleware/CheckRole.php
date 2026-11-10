<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($role === 'super_admin') {
            if ($user->isSuperAdmin()) {
                return $next($request);
            }

            abort(403, 'Kamu tidak memiliki hak akses ke halaman ini.');
        }

        // Hanya Admin Sistem dan Super Admin yang boleh mengelola data
        // tingkat sistem (mis. organisasi).
        if ($role === 'system_admin') {
            if ($user->isSystemAdmin()) {
                return $next($request);
            }

            abort(403, 'Kamu tidak memiliki hak akses ke halaman ini.');
        }

        // Admin Sistem (termasuk Super Admin) boleh mengakses dashboard admin
        // tanpa harus memilih organisasi.
        if ($role === 'admin' && $user->isSystemAdmin()) {
            return $next($request);
        }

        $organizationId = session('active_organization_id');

        if (! $organizationId) {
            abort(403, 'Organisasi aktif belum dipilih.');
        }

        $userRole = $user->roleInOrganization((int) $organizationId);

        if (! $userRole || $userRole->name !== $role) {
            abort(403, 'Kamu tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
