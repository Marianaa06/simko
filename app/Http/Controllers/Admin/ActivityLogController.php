<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(Request $request): View
    {
        $query = AuditLog::with(['user', 'organization'])
            ->latest('created_at');

        if (! $this->isSystemAdmin()) {
            $query->where(
                'organization_id',
                $this->requireActiveOrganization()->id
            );
        } elseif ($request->filled('organization_id')) {
            $query->where(
                'organization_id',
                $request->integer('organization_id')
            );
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $logs = $query->paginate(15)->withQueryString();

        $organizations = $this->isSystemAdmin()
            ? Organization::where('is_active', true)->orderBy('name')->get()
            : collect();

        $organization = $this->activeOrganization();

        return view('admin.activity-logs.index', compact(
            'logs',
            'organizations',
            'organization'
        ));
    }
}
