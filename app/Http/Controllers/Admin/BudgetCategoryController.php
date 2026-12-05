<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\BudgetCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetCategoryController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(Request $request): View
    {
        $organizations = $this->accessibleOrganizations();

        $query = BudgetCategory::with('organization');

        if (! $this->isSystemAdmin()) {
            $query->where(
                'organization_id',
                $this->requireActiveOrganization()->id
            );
        } elseif ($request->filled('organization_id')) {
            $query->where(
                'organization_id',
                $request->integer('organization_id')
            );
        }

        $categories = $query->orderBy('name')->get();

        $organization = $this->activeOrganization();

        return view(
            'admin.budget-categories.index',
            compact('categories', 'organizations', 'organization')
        );
    }

    public function create(): View
    {
        $organizations = $this->accessibleOrganizations();

        $organization = $this->activeOrganization();

        return view(
            'admin.budget-categories.create',
            compact('organizations', 'organization')
        );
    }

    public function store(Request $request): RedirectResponse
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

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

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

    public function edit(BudgetCategory $budgetCategory): View
    {
        $this->ensureRecordAccess($budgetCategory);

        $organizations = $this->accessibleOrganizations();

        $organization = $this->activeOrganization();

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
    ): RedirectResponse {
        $this->ensureRecordAccess($budgetCategory);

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

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

        $budgetCategory->update($validated);

        return redirect()
            ->route('admin.budget-categories.index')
            ->with(
                'success',
                'Kategori anggaran berhasil diperbarui.'
            );
    }

    public function destroy(BudgetCategory $budgetCategory): RedirectResponse
    {
        $this->ensureRecordAccess($budgetCategory);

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

    public function activate(BudgetCategory $budgetCategory): RedirectResponse
    {
        $this->ensureRecordAccess($budgetCategory);

        if ($budgetCategory->is_active) {
            return back()->with('success', 'Kategori anggaran sudah aktif.');
        }

        $budgetCategory->update([
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.budget-categories.index')
            ->with('success', 'Kategori anggaran berhasil diaktifkan kembali.');
    }
}
