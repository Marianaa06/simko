<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\FundReturn;
use App\Models\BudgetRequest;
use App\Models\Organization;
use App\Models\Disbursement;
use App\Models\BudgetRealization;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FundReturnController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $organization = Organization::findOrFail($organizationId);

        $fundReturns = FundReturn::with([
            'budgetRequest.user',
            'budgetRequest.division',
            'user',
            'transaction',
        ])
            ->where('organization_id', $organizationId)
            ->latest()
            ->get();

        $eligibleRequests = BudgetRequest::with([
            'user',
            'division',
            'budgetCategory',
            'disbursements',
            'realizations',
            'fundReturns',
        ])
            ->where('organization_id', $organizationId)
            ->whereHas('disbursements')
            ->latest()
            ->get();

        $totalPengembalian = $fundReturns
            ->where('status', 'verified')
            ->sum('amount');

        $jumlahPengembalian = $fundReturns->count();

        $jumlahPending = $fundReturns
            ->where('status', 'pending')
            ->count();

        $jumlahVerified = $fundReturns
            ->where('status', 'verified')
            ->count();

        return view('bendahara.pengembalian-dana.index', compact(
            'organization',
            'fundReturns',
            'eligibleRequests',
            'totalPengembalian',
            'jumlahPengembalian',
            'jumlahPending',
            'jumlahVerified'
        ));
    }

    public function create($id)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $budgetRequest = BudgetRequest::with([
            'disbursements',
            'realizations',
            'fundReturns',
            'budgetPeriod',
            'user',
        ])
            ->where('organization_id', $organizationId)
            ->findOrFail($id);

        $disbursedAmount = $budgetRequest->disbursements->sum('amount');

        $realizedAmount = $budgetRequest->realizations
            ->where('status', 'verified')
            ->sum('realized_amount');

        $returnedAmount = $budgetRequest->fundReturns
            ->where('status', 'verified')
            ->sum('amount');

        $remainingAmount = $disbursedAmount - $realizedAmount - $returnedAmount;

        abort_unless($disbursedAmount > 0 && $remainingAmount > 0, 422);

        return view('bendahara.pengembalian-dana.create', compact(
            'budgetRequest',
            'disbursedAmount',
            'realizedAmount',
            'returnedAmount',
            'remainingAmount'
        ));
    }

    public function store(Request $request, $id)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'returned_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $organizationId, $id) {
            $budgetRequest = BudgetRequest::where('organization_id', $organizationId)
                ->lockForUpdate()
                ->findOrFail($id);

            $disbursement = Disbursement::where('organization_id', $organizationId)
                ->where('budget_request_id', $budgetRequest->id)
                ->first();

            abort_unless($disbursement, 404);

            $disbursedAmount = (float) Disbursement::where(
                'budget_request_id',
                $budgetRequest->id
            )->sum('amount');

            $realizedAmount = (float) BudgetRealization::where(
                'budget_request_id',
                $budgetRequest->id
            )
                ->where('status', 'verified')
                ->sum('realized_amount');

            $returnedAmount = (float) FundReturn::where(
                'budget_request_id',
                $budgetRequest->id
            )
                ->where('status', 'verified')
                ->sum('amount');

            $remainingAmount = $disbursedAmount - $realizedAmount - $returnedAmount;

            if ((float) $validated['amount'] > $remainingAmount) {
                abort(422, 'Nominal pengembalian melebihi sisa dana yang tersedia.');
            }

            FundReturn::create([
                'organization_id' => $organizationId,
                'budget_request_id' => $budgetRequest->id,
                'user_id' => auth()->id(),
                'amount' => $validated['amount'],
                'returned_at' => $validated['returned_at'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);
        });

        return redirect()
            ->route('bendahara.pengembalian-dana.index')
            ->with('success', 'Pengembalian dana berhasil dicatat dan menunggu verifikasi.');
    }
}
