<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $organizations = $user->isSystemAdmin()
            ? Organization::where('is_active', true)->orderBy('name')->get()
            : $user->organizations()
                ->wherePivot('is_active', true)
                ->where('organizations.is_active', true)
                ->get();

        return view('organizations.select', [
            'organizations' => $organizations,
            'isSystemAdmin' => $user->isSystemAdmin(),
        ]);
    }

    public function select(Request $request): RedirectResponse
    {
        $request->validate([
            'organization_id' => ['required', 'integer'],
        ]);

        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ($user->isSystemAdmin()) {
            $organization = Organization::where('is_active', true)
                ->whereKey($request->organization_id)
                ->firstOrFail();
        } else {
            $organization = Organization::whereHas('users', function ($query) use ($user) {
                $query->where('users.id', $user->id)
                    ->where('organization_user.is_active', true);
            })
                ->where('is_active', true)
                ->whereKey($request->organization_id)
                ->firstOrFail();
        }

        session([
            'active_organization_id' => $organization->id,
            'active_organization_name' => $organization->name,
        ]);

        if ($user->isSystemAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $role = $user->roleInOrganization($organization->id);

        if (! $role) {
            abort(403, 'Role organisasi tidak ditemukan.');
        }

        switch ($role->name) {
            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'bendahara':
                return redirect()->route('bendahara.dashboard');

            case 'ketua':
                return redirect()->route('ketua.dashboard');

            case 'anggota':
                return redirect()->route('anggota.dashboard');

            default:
                abort(403, 'Role organisasi tidak dikenali.');
        }
    }
}
