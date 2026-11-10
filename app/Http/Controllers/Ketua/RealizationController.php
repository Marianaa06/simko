<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;

class RealizationController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless(
            $organizationId,
            403,
            'Organisasi aktif tidak ditemukan.'
        );

        $requests = BudgetRequest::with([
            'division',
            'user',
        ])
            ->withSum('disbursements as disbursed_amount', 'amount')

            ->withSum([
                'realizations as verified_realization_amount' => function ($query) {
                    $query->where('status', 'verified');
                },
            ], 'realized_amount')

            ->withCount([
                'realizations as pending_realizations' => function ($query) {
                    $query->where('status', 'pending');
                },

                'realizations as verified_realizations' => function ($query) {
                    $query->where('status', 'verified');
                },

                'realizations as rejected_realizations' => function ($query) {
                    $query->where('status', 'rejected');
                },
            ])

            ->withSum([
                'fundReturns as verified_return_amount' => function ($query) {
                    $query->where('status', 'verified');
                },
            ], 'amount')

            ->withCount([
                'fundReturns as pending_returns' => function ($query) {
                    $query->where('status', 'pending');
                },
            ])

            ->where('organization_id', $organizationId)
            ->where('status', 'approved')
            ->latest()
            ->paginate(10);

        return view('ketua.realizations.index', compact('requests'));
    }
}
