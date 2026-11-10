<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $organizations = $user->organizations()
            ->wherePivot('is_active', true)
            ->where('organizations.is_active', true)
            ->get();

        return view('organizations.select', [
            'organizations' => $organizations
        ]);
    }

    public function select(Request $request)
    {
        $request->validate([
            'organization_id' => ['required', 'integer']
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $organization = Organization::whereHas('users', function ($query) use ($user) {
            $query->where('users.id', $user->id)
                ->where('organization_user.is_active', true);
        })
        ->where('is_active', true)
        ->findOrFail($request->organization_id);

        session([
            'active_organization_id' => $organization->id
        ]);

        $role = $user->roleInOrganization($organization->id);

        if (!$role) {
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
