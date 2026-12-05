<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::latest()->get();

        $organization = Organization::find(
            session('active_organization_id')
        );

        return view('admin.organizations.index', compact(
            'organizations',
            'organization'
        ));
    }

    public function create()
    {
        return view('admin.organizations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Organization::create($validated);

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organisasi berhasil ditambahkan.');
    }

    public function show(Organization $organization)
    {
        return view('admin.organizations.show', compact('organization'));
    }

    public function edit(Organization $organization)
    {
        return view('admin.organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $organization->update($validated);

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organisasi berhasil diperbarui.');
    }

    public function destroy(Organization $organization)
    {
        $organization->update(['is_active' => false]);

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organisasi berhasil dinonaktifkan.');
    }

    public function activate(Organization $organization)
    {
        if ($organization->is_active) {
            return back()->with('success', 'Organisasi sudah aktif.');
        }

        $organization->update(['is_active' => true]);

        return redirect()
            ->route('admin.organizations.index')
            ->with('success', 'Organisasi berhasil diaktifkan kembali.');
    }
}
