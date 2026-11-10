<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BudgetCategory;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetCategoryController extends Controller
{
    public function index(Request $request)
    {
        $organizations = Organization::orderBy('name')->get();

        $query = BudgetCategory::with('organization');

        if ($request->filled('organization_id')) {
            $query->where(
                'organization_id',
                $request->integer('organization_id')
            );
        }

        $categories = $query->orderBy('name')->get();

        $organization = Organization::find(
            session('active_organization_id')
        );

        return view(
            'admin.budget-categories.index',
            compact('categories', 'organizations', 'organization')
        );
    }

    public function create()
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')
            ->get();

        $organization = Organization::find(
            session('active_organization_id')
        );

        return view(
            'admin.budget-categories.create',
            compact('organizations', 'organization')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'integer',
                'exists:organizations,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);

        Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $request->validate([
            'name' => [
                Rule::unique('budget_categories', 'name')
                    ->where(
                        'organization_id',
                        $validated['organization_id']
                    ),
            ],
        ]);

        BudgetCategory::create(
            $validated + ['is_active' => true]
        );

        return redirect()
            ->route('admin.budget-categories.index')
            ->with(
                'success',
                'Kategori anggaran berhasil ditambahkan.'
            );
    }

    public function edit(BudgetCategory $budgetCategory)
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')
            ->get();

        $organization = Organization::find(
            session('active_organization_id')
        );

        return view(
            'admin.budget-categories.edit',
            compact(
                'budgetCategory',
                'organizations',
                'organization'
            )
        );
    }

    public function update(
        Request $request,
        BudgetCategory $budgetCategory
    ) {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'integer',
                'exists:organizations,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('budget_categories', 'name')
                    ->where(
                        'organization_id',
                        $request->input('organization_id')
                    )
                    ->ignore($budgetCategory->id),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ]);

        Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $budgetCategory->update($validated);

        return redirect()
            ->route('admin.budget-categories.index')
            ->with(
                'success',
                'Kategori anggaran berhasil diperbarui.'
            );
    }

    public function destroy(BudgetCategory $budgetCategory)
    {
        $budgetCategory->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.budget-categories.index')
            ->with(
                'success',
                'Kategori anggaran berhasil dinonaktifkan.'
            );
    }
}