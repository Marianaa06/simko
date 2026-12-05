<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DivisionController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(Request $request): View
    {
        $organizations = $this->accessibleOrganizations();

        $query = Division::with('organization');

        if (! $this->isSystemAdmin()) {
            $query->where(
                'organization_id',
                $this->requireActiveOrganization()->id
            );
        } elseif ($request->filled('organization_id')) {
            $query->where('organization_id', $request->integer('organization_id'));
        }

        $divisions = $query->orderBy('name')->get();

        $organization = $this->activeOrganization();

        return view('admin.divisions.index', compact(
            'divisions',
            'organizations',
            'organization'
        ));
    }

    public function create(): View
    {
        $organizations = $this->accessibleOrganizations();

        $organization = $this->activeOrganization();

        return view('admin.divisions.create', compact(
            'organizations',
            'organization'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'organization_id' => [
                'required',
                'integer',
                'exists:organizations,id',
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = true;

        Division::create($validated);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function edit(Division $division): View
    {
        $this->ensureRecordAccess($division);

        $organizations = $this->accessibleOrganizations();

        $organization = $this->activeOrganization();

        return view('admin.divisions.edit', compact(
            'division',
            'organizations',
            'organization'
        ));
    }

    public function update(Request $request, Division $division): RedirectResponse
    {
        $this->ensureRecordAccess($division);

        $validated = $request->validate([
            'organization_id' => [
                'required',
                'integer',
                'exists:organizations,id',
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $this->ensureOrganizationAccess((int) $validated['organization_id']);

        $validated['slug'] = Str::slug($validated['name']);

        $division->update($validated);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Division $division): RedirectResponse
    {
        $this->ensureRecordAccess($division);

        $division->update(['is_active' => false]);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil dinonaktifkan.');
    }

    public function activate(Division $division): RedirectResponse
    {
        $this->ensureRecordAccess($division);

        if ($division->is_active) {
            return back()->with('success', 'Divisi sudah aktif.');
        }

        $division->update(['is_active' => true]);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil diaktifkan kembali.');
    }
}
