<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\OrganizationSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private function getOrganization()
    {
        $organization = Organization::where('is_active', true)
            ->find(session('active_organization_id'));

        if (!$organization) {
            $organization = Organization::where('is_active', true)
                ->firstOrFail();

            session([
                'active_organization_id' => $organization->id,
            ]);
        }

        return $organization;
    }

    public function index()
    {
        $organization = $this->getOrganization();

        $setting = OrganizationSetting::firstOrCreate(
            ['organization_id' => $organization->id],
            [
                'currency' => 'IDR',
                'budget_approval_required' => true,
            ]
        );

        return view('admin.settings.index', compact(
            'organization',
            'setting'
        ));
    }

    public function update(Request $request)
    {
        $organization = $this->getOrganization();

        $validated = $request->validate([
            'currency' => ['required', 'string', 'max:10'],
            'budget_approval_required' => ['nullable', 'boolean'],
        ]);

        $setting = OrganizationSetting::firstOrCreate(
            ['organization_id' => $organization->id]
        );

        $setting->update([
            'currency' => $validated['currency'],
            'budget_approval_required' =>
                $request->boolean('budget_approval_required'),
        ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}