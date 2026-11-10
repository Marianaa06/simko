<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\BudgetPeriod;
use App\Models\BudgetRequest;

class OrganizationBudgetController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $periods = BudgetPeriod::where('organization_id', $organizationId)
            ->withCount([
                'budgetRequests as total_requests',
                'budgetRequests as pending_requests' => function ($query) {
                    $query->where('status', 'pending');
                },
                'budgetRequests as approved_requests' => function ($query) {
                    $query->where('status', 'approved');
                },
                'budgetRequests as rejected_requests' => function ($query) {
                    $query->where('status', 'rejected');
                },
            ])
            ->withSum([
                'budgetRequests as approved_amount' => function ($query) {
                    $query->where('status', 'approved');
                },
            ], 'requested_amount')
            ->orderByDesc('start_date')
            ->get();

        $totalApproved = BudgetRequest::where('organization_id', $organizationId)
            ->where('status', 'approved')
            ->sum('requested_amount');

        $totalPending = BudgetRequest::where('organization_id', $organizationId)
            ->where('status', 'pending')
            ->sum('requested_amount');

        $totalRejected = BudgetRequest::where('organization_id', $organizationId)
            ->where('status', 'rejected')
            ->sum('requested_amount');

        return view('ketua.organization-budgets.index', compact(
            'periods',
            'totalApproved',
            'totalPending',
            'totalRejected'
        ));
    }
}
