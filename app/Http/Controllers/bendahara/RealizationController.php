<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\BudgetRealization;
use App\Models\BudgetRequest;
use App\Models\Organization;
use App\Models\Disbursement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RealizationController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $organization = Organization::findOrFail($organizationId);

        $realizations = BudgetRealization::with([
            'budgetRequest.user',
            'budgetRequest.division',
            'transaction',
            'user',
        ])
            ->where('organization_id', $organizationId)
            ->latest()
            ->get();

        $disbursedRequests = BudgetRequest::with([
            'user',
            'division',
            'budgetCategory',
            'budgetPeriod',
            'disbursements',
        ])
            ->where('organization_id', $organizationId)
            ->whereHas('disbursements')
            ->latest()
            ->get();

        $totalRealisasi = $realizations
            ->where('status', 'verified')
            ->sum('realized_amount');

        $jumlahRealisasi = $realizations->count();

        $jumlahPending = $realizations
            ->where('status', 'pending')
            ->count();

        $jumlahVerified = $realizations
            ->where('status', 'verified')
            ->count();

        return view('bendahara.realisasi-anggaran.index', compact(
            'organization',
            'realizations',
            'disbursedRequests',
            'totalRealisasi',
            'jumlahRealisasi',
            'jumlahPending',
            'jumlahVerified'
        ));
    }

    public function create($id)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $budgetRequest = BudgetRequest::with([
            'disbursements.transactions',
            'budgetPeriod',
            'user',
        ])
            ->where('organization_id', $organizationId)
            ->findOrFail($id);

        $disbursement = $budgetRequest->disbursements->first();

        abort_unless($disbursement, 404);

        return view('bendahara.realisasi-anggaran.create', compact(
            'budgetRequest',
            'disbursement'
        ));
    }

    public function store(Request $request, $id)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $validated = $request->validate([
            'realized_amount' => [
                'required',
                'numeric',
                'min:1',
            ],
            'realization_date' => [
                'required',
                'date',
            ],
            'description' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        DB::transaction(function () use (
            $validated,
            $organizationId,
            $id
        ) {
            $budgetRequest = BudgetRequest::where('organization_id', $organizationId)
                ->lockForUpdate()
                ->findOrFail($id);

            $disbursement = Disbursement::where(
                'organization_id',
                $organizationId
            )
                ->where('budget_request_id', $budgetRequest->id)
                ->firstOrFail();

            $transaction = $disbursement->transactions()
                ->where('type', 'expense')
                ->first();

            if (!$transaction) {
                abort(422, 'Transaksi pengeluaran pencairan tidak ditemukan.');
            }

            $totalSebelumnya = BudgetRealization::where(
                'budget_request_id',
                $budgetRequest->id
            )
                ->whereIn('status', ['pending', 'verified'])
                ->sum('realized_amount');

            $totalBaru = $totalSebelumnya + $validated['realized_amount'];

            if ($totalBaru > (float) $disbursement->amount) {
                abort(422, 'Total realisasi melebihi dana yang telah dicairkan.');
            }

            BudgetRealization::create([
                'organization_id' => $organizationId,
                'budget_request_id' => $budgetRequest->id,
                'transaction_id' => $transaction->id,
                'user_id' => auth()->id(),
                'realized_amount' => $validated['realized_amount'],
                'realization_date' => $validated['realization_date'],
                'description' => $validated['description'],
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('bendahara.realisasi-anggaran.index')
            ->with('success', 'Realisasi anggaran berhasil dicatat dan menunggu verifikasi.');
    }
}