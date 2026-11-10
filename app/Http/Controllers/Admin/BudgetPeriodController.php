<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BudgetPeriod;
use App\Models\Organization;
use Illuminate\Http\Request;

class BudgetPeriodController extends Controller
{
    public function index(Request $request)
    {
        $organizations = Organization::orderBy('name')->get();

        $query = BudgetPeriod::with('organization');

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->integer('organization_id'));
        }

        $budgetPeriods = $query->orderByDesc('start_date')->get();

        $organization = Organization::find(session('active_organization_id'));

        return view('admin.budget-periods.index', compact(
            'budgetPeriods',
            'organizations',
            'organization'
        ));
    }

    public function create()
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')
            ->get();

        $organization = Organization::find(session('active_organization_id'));

        return view('admin.budget-periods.create', compact(
            'organizations',
            'organization'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
        ]);

        Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        BudgetPeriod::create($validated + ['is_active' => true]);

        return redirect()->route('admin.budget-periods.index')
            ->with('success', 'Periode anggaran berhasil ditambahkan.');
    }

    public function edit(BudgetPeriod $budgetPeriod)
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')
            ->get();

        $organization = Organization::find(session('active_organization_id'));

        return view('admin.budget-periods.edit', compact(
            'budgetPeriod',
            'organizations',
            'organization'
        ));
    }

    public function update(Request $request, BudgetPeriod $budgetPeriod)
    {
        $validated = $request->validate([
            'organization_id' => ['required', 'integer', 'exists:organizations,id'],
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
        ]);

        Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $budgetPeriod->update($validated);

        return redirect()->route('admin.budget-periods.index')
            ->with('success', 'Periode anggaran berhasil diperbarui.');
    }

    public function destroy(BudgetPeriod $budgetPeriod)
    {
        $budgetPeriod->update(['is_active' => false]);

        return redirect()->route('admin.budget-periods.index')
            ->with('success', 'Periode anggaran berhasil dinonaktifkan.');
    }
}
