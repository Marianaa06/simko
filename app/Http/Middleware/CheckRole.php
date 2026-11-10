<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Admin Sistem boleh mengakses dashboard admin
        // tanpa harus memilih organisasi.
        if ($role === 'admin' && $user->isSystemAdmin()) {
            return $next($request);
        }

        $organizationId = session('active_organization_id');

        if (!$organizationId) {
            abort(403, 'Organisasi aktif belum dipilih.');
        }

        $userRole = $user->roleInOrganization((int) $organizationId);
        

        if (!$userRole || $userRole->name !== $role) {
            abort(403, 'Kamu tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
