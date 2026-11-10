<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\Organization;
use App\Models\Disbursement;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BudgetRequestController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $organization = Organization::findOrFail($organizationId);

        $requests = BudgetRequest::with([
            'budgetPeriod',
            'division',
            'budgetCategory',
            'user',
            'disbursements',
        ])
            ->where('organization_id', $organizationId)
            ->latest()
            ->get();

        return view(
            'bendahara.budget-requests.index',
            compact('organization', 'requests')
        );
    }

    public function show($id)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $request = BudgetRequest::with([
            'budgetPeriod',
            'division',
            'budgetCategory',
            'user',
            'disbursements.user',
        ])
            ->where('organization_id', $organizationId)
            ->findOrFail($id);

        return view('bendahara.budget-requests.show', compact('request'));
    }

    public function disburse(Request $request, $id)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403);

        $validated = $request->validate([
            'disbursed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use (
            $id,
            $organizationId,
            $validated
        ) {
            $budgetRequest = BudgetRequest::where('organization_id', $organizationId)
                ->with('budgetPeriod')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($budgetRequest->status !== 'approved') {
                abort(403, 'Pengajuan belum disetujui Ketua.');
            }

            if ($budgetRequest->disbursements()->exists()) {
                abort(422, 'Pengajuan ini sudah pernah dicairkan.');
            }

            $amount = $budgetRequest->requested_amount;

            $disbursement = Disbursement::create([
                'organization_id' => $organizationId,
                'budget_request_id' => $budgetRequest->id,
                'user_id' => auth()->id(),
                'disbursement_number' => 'CAIR-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'amount' => $amount,
                'disbursed_at' => $validated['disbursed_at'],
                'notes' => $validated['notes'] ?? null,
            ]);

            Transaction::create([
                'organization_id' => $organizationId,
                'budget_period_id' => $budgetRequest->budget_period_id,
                'user_id' => auth()->id(),
                'disbursement_id' => $disbursement->id,
                'transaction_number' => 'TRX-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'type' => 'expense',
                'description' => 'Pencairan dana: ' . $budgetRequest->title,
                'amount' => $amount,
                'transaction_date' => $validated['disbursed_at'],
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('bendahara.budget-requests.index')
            ->with('success', 'Pencairan dana berhasil diproses dan dicatat pada Kas Organisasi.');
    }
}
