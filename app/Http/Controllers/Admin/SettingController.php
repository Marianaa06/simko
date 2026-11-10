<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\InteractsWithActiveOrganization;
use App\Http\Controllers\Controller;
use App\Models\OrganizationSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    use InteractsWithActiveOrganization;

    public function index(): View
    {
        $organization = $this->requireActiveOrganization();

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

    public function update(Request $request): RedirectResponse
    {
        $organization = $this->requireActiveOrganization();

        $validated = $request->validate([
            'currency' => ['required', 'string', 'max:10'],
            'budget_approval_required' => ['nullable', 'boolean'],
        ]);

        $setting = OrganizationSetting::firstOrCreate(
            ['organization_id' => $organization->id]
        );

        $setting->update([
            'currency' => $validated['currency'],
            'budget_approval_required' => $request->boolean('budget_approval_required'),
        ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
