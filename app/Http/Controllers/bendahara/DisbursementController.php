<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Disbursement;
use App\Models\BudgetRequest;
use App\Models\Organization;

class DisbursementController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $organization = Organization::findOrFail($organizationId);

        // Mengambil seluruh data pencairan organisasi aktif
        $disbursements = Disbursement::with([
            'budgetRequest.user',
            'budgetRequest.division',
            'budgetRequest.budgetCategory',
            'user',
        ])
            ->where('organization_id', $organizationId)
            ->latest()
            ->get();

        // Mengambil pengajuan yang sudah disetujui tetapi belum dicairkan
        $approvedRequests = BudgetRequest::with([
            'user',
            'division',
            'budgetCategory',
            'budgetPeriod',
        ])
            ->where('organization_id', $organizationId)
            ->where('status', 'approved')
            ->whereDoesntHave('disbursements')
            ->latest()
            ->get();

        $totalPencairan = $disbursements->sum('amount');
        $jumlahPencairan = $disbursements->count();
        $jumlahMenunggu = $approvedRequests->count();

        return view('bendahara.pencairan-dana.index', compact(
            'organization',
            'disbursements',
            'approvedRequests',
            'totalPencairan',
            'jumlahPencairan',
            'jumlahMenunggu'
        ));
    }
}