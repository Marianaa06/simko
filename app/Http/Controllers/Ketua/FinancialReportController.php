<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\BudgetPeriod;
use App\Models\Transaction;
use Illuminate\Http\Request;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless(
            $organizationId,
            403,
            'Organisasi aktif tidak ditemukan.'
        );

        $periods = BudgetPeriod::where('organization_id', $organizationId)
            ->orderByDesc('start_date')
            ->get();

        $selectedPeriodId = $request->input('budget_period_id');

        $selectedPeriod = null;

        if ($selectedPeriodId) {
            $selectedPeriod = BudgetPeriod::where('organization_id', $organizationId)
                ->findOrFail($selectedPeriodId);
        }

        $transactionQuery = Transaction::where(
            'organization_id',
            $organizationId
        );

        if ($selectedPeriod) {
            $transactionQuery->where(
                'budget_period_id',
                $selectedPeriod->id
            );
        }

        $totalIncome = (clone $transactionQuery)
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = (clone $transactionQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        $transactions = (clone $transactionQuery)
            ->with('user')
            ->latest('transaction_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('ketua.reports.index', compact(
            'periods',
            'selectedPeriod',
            'selectedPeriodId',
            'totalIncome',
            'totalExpense',
            'balance',
            'transactions'
        ));
    }
}