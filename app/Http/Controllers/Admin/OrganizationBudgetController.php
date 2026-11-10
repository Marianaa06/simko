<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\BudgetPeriod;
use App\Models\OrganizationBudget;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationBudgetController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(): View
    {
        $organizationId = $this->requireActiveOrganization()->id;

        $budgets = OrganizationBudget::with('budgetPeriod')
            ->where('organization_id', $organizationId)
            ->latest()
            ->paginate(10);

        $organization = $this->activeOrganization();

        return view('admin.organization-budgets.index', compact(
            'budgets',
            'organization'
        ));
    }

    public function create(): View
    {
        $organizationId = $this->requireActiveOrganization()->id;

        $periods = BudgetPeriod::where('organization_id', $organizationId)
            ->orderByDesc('start_date')
            ->get();

        $organization = $this->activeOrganization();

        return view('admin.organization-budgets.create', compact(
            'periods',
            'organization'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $organizationId = $this->requireActiveOrganization()->id;

        $validated = $request->validate([
            'budget_period_id' => [
                'required',
                Rule::exists('budget_periods', 'id')
                    ->where('organization_id', $organizationId),
                Rule::unique('organization_budgets', 'budget_period_id')
                    ->where('organization_id', $organizationId),
            ],
            'total_amount' => ['required', 'numeric', 'min:1', 'max:9999999999999'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'budget_period_id.unique' => 'Periode ini sudah memiliki alokasi anggaran.',
        ]);

        OrganizationBudget::create([
            'organization_id' => $organizationId,
            'budget_period_id' => $validated['budget_period_id'],
            'total_amount' => $validated['total_amount'],
            'description' => $validated['description'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.organization-budgets.index')
            ->with('success', 'Alokasi anggaran berhasil ditambahkan.');
    }

    public function edit(OrganizationBudget $organizationBudget): View
    {
        $this->ensureSameOrganization($organizationBudget);

        $organization = $this->activeOrganization();

        return view('admin.organization-budgets.edit', compact(
            'organizationBudget',
            'organization'
        ));
    }

    public function update(Request $request, OrganizationBudget $organizationBudget): RedirectResponse
    {
        $this->ensureSameOrganization($organizationBudget);

        $validated = $request->validate([
            'total_amount' => ['required', 'numeric', 'min:1', 'max:9999999999999'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $organizationBudget->update($validated);

        return redirect()
            ->route('admin.organization-budgets.index')
            ->with('success', 'Alokasi anggaran berhasil diperbarui.');
    }

    public function destroy(OrganizationBudget $organizationBudget): RedirectResponse
    {
        $this->ensureSameOrganization($organizationBudget);

        $organizationBudget->delete();

        return redirect()
            ->route('admin.organization-budgets.index')
            ->with('success', 'Alokasi anggaran berhasil dihapus.');
    }

    private function ensureSameOrganization(OrganizationBudget $organizationBudget): void
    {
        $this->ensureRecordAccess($organizationBudget);
    }
}
