<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(): View
    {
        $user = Auth::user();

        $organization = $this->isSystemAdmin()
            ? $this->activeOrganization()
            : $this->requireActiveOrganization();

        $totalOrganizations = $this->isSystemAdmin()
            ? Organization::where('is_active', true)->count()
            : 1;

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
