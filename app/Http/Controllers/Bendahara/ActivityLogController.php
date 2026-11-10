<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless(
            $organizationId,
            403,
            'Organisasi aktif tidak ditemukan.'
        );

        $logs = AuditLog::with('user')
            ->where('organization_id', $organizationId)
            ->latest('created_at')
            ->paginate(15);

        return view('bendahara.activity-logs.index', compact('logs'));
    }
}
