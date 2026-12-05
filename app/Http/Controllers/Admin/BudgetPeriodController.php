<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\BudgetPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BudgetPeriodController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(Request $request): View
    {
        $organizations = $this->accessibleOrganizations();

        $query = BudgetPeriod::with('organization');

        if (! $this->isSystemAdmin()) {
            $query->where(
                'organization_id',
                $this->requireActiveOrganization()->id
            );
        } elseif ($request->filled('organization_id')) {
            $query->where('organization_id', $request->integer('organization_id'));
        }

        $budgetPeriods = $query->orderByDesc('start_date')->get();

        $organization = $this->activeOrganization();

        return view('admin.budget-periods.index', compact(
            'budgetPeriods',
            'organizations',
            'organization'
        ));
    }

    public function create(): View
    {
        $organizations = $this->accessibleOrganizations();

        $organization = $this->activeOrganization();

        return view('admin.budget-periods.create', compact(
            'organizations',
            'organization'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

        BudgetPeriod::create($validated + ['is_active' => true]);

        return redirect()->route('admin.budget-periods.index')
            ->with('success', 'Periode anggaran berhasil ditambahkan.');
    }

    public function edit(BudgetPeriod $budgetPeriod): View
    {
        $this->ensureRecordAccess($budgetPeriod);

        $organizations = $this->accessibleOrganizations();

        $organization = $this->activeOrganization();

        return view('admin.budget-periods.edit', compact(
            'budgetPeriod',
            'organizations',
            'organization'
        ));
    }

    public function update(Request $request, BudgetPeriod $budgetPeriod): RedirectResponse
    {
        $this->ensureRecordAccess($budgetPeriod);

        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

        $budgetPeriod->update($validated);

        return redirect()->route('admin.budget-periods.index')
            ->with('success', 'Periode anggaran berhasil diperbarui.');
    }

    public function destroy(BudgetPeriod $budgetPeriod): RedirectResponse
    {
        $this->ensureRecordAccess($budgetPeriod);

        $budgetPeriod->update(['is_active' => false]);

        return redirect()->route('admin.budget-periods.index')
            ->with('success', 'Periode anggaran berhasil dinonaktifkan.');
    }

    public function activate(BudgetPeriod $budgetPeriod): RedirectResponse
    {
        $this->ensureRecordAccess($budgetPeriod);

        if ($budgetPeriod->is_active) {
            return back()->with('success', 'Periode anggaran sudah aktif.');
        }

        $budgetPeriod->update(['is_active' => true]);

        return redirect()->route('admin.budget-periods.index')
            ->with('success', 'Periode anggaran berhasil diaktifkan kembali.');
    }
}
