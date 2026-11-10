<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DivisionController extends Controller
{
    public function index(Request $request)
    {
        $organizations = Organization::orderBy('name')->get();

        $query = Division::with('organization');

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->integer('organization_id'));
        }

        $divisions = $query->orderBy('name')->get();

        $organization = Organization::find(session('active_organization_id'));

        return view('admin.divisions.index', compact(
            'divisions',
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

        return view('admin.divisions.create', compact(
            'organizations',
            'organization'
        ));
    }

    public function store(Request $request)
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

        Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = true;

        Division::create($validated);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil ditambahkan.');
    }

    public function edit(Division $division)
    {
        $organizations = Organization::where('is_active', true)
            ->orderBy('name')
            ->get();

        $organization = Organization::find(session('active_organization_id'));

        return view('admin.divisions.edit', compact(
            'division',
            'organizations',
            'organization'
        ));
    }

    public function update(Request $request, Division $division)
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

        Organization::where('is_active', true)
            ->findOrFail($validated['organization_id']);

        $validated['slug'] = Str::slug($validated['name']);

        $division->update($validated);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil diperbarui.');
    }

    public function destroy(Division $division)
    {
        $division->update(['is_active' => false]);

        return redirect()
            ->route('admin.divisions.index')
            ->with('success', 'Divisi berhasil dinonaktifkan.');
    }
}
