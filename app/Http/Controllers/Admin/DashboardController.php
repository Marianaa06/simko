<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use App\Models\Division;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $activeOrganizationId = session('active_organization_id');

        $organization = Organization::find($activeOrganizationId);

        $totalOrganizations = Organization::count();

        $totalMembers = $organization
            ? $organization->users()->wherePivot('is_active', true)->count()
            : 0;

        $totalDivisions = $organization
            ? $organization->divisions()->count()
            : 0;

        $divisions = $organization
            ? $organization->divisions()->get()
            : collect();

        return view('admin.dashboard', compact(
            'user',
            'organization',
            'totalOrganizations',
            'totalMembers',
            'totalDivisions',
            'divisions'
        ));
    }
}
