<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Division;

class DivisionBudgetController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless(
            $organizationId,
            403,
            'Organisasi aktif tidak ditemukan.'
        );

        $divisions = Division::where('organization_id', $organizationId)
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
            ->orderBy('name')
            ->get();

        return view('ketua.division-budgets.index', compact('divisions'));
    }
}
