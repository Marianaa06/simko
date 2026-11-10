<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $baseQuery = BudgetRequest::where('organization_id', $organizationId);

        $pendingCount = (clone $baseQuery)->where('status', 'pending')->count();
        $approvedCount = (clone $baseQuery)->where('status', 'approved')->count();
        $revisionCount = (clone $baseQuery)->where('status', 'revision')->count();
        $rejectedCount = (clone $baseQuery)->where('status', 'rejected')->count();

        $pendingRequests = BudgetRequest::with([
            'user',
            'division',
            'budgetCategory',
        ])
            ->where('organization_id', $organizationId)
            ->where('status', 'pending')
            ->latest()
            ->take(3)
            ->get();

        return view('ketua.dashboard', compact(
            'pendingCount',
            'approvedCount',
            'revisionCount',
            'rejectedCount',
            'pendingRequests'
        ));
    }
}
