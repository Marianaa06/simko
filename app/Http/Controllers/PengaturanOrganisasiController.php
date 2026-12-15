<?php

namespace App\Http\Controllers;

use App\Models\PengaturanOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanOrganisasiController extends Controller
{
    public function index()
    {
        $organizationId = $this->activeOrganizationId();
        $pengaturan = $this->settingForOrganization($organizationId);

        return view('ketua.pengaturan-organisasi.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $organizationId = $this->activeOrganizationId();

        $request->validate([
            'nama_organisasi' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'fakultas' => 'nullable|string|max:255',
            'program_studi' => 'nullable|string|max:255',
            'perguruan_tinggi' => 'nullable|string|max:255',
            'periode_kepengurusan' => 'nullable|string|max:255',
            'nama_ketua' => 'nullable|string|max:255',
            'nama_sekretaris' => 'nullable|string|max:255',
            'nama_bendahara' => 'nullable|string|max:255',
            'mata_uang' => 'required|string|max:10',
            'tahun_anggaran' => 'nullable|integer|min:2000|max:2100',
            'deskripsi' => 'nullable|string',
        ]);

        $pengaturan = $this->settingForOrganization($organizationId);

        $data = $request->except('logo');
        $data['organization_id'] = $organizationId;

        if ($request->hasFile('logo')) {
            if ($pengaturan->logo) {
                Storage::disk('public')->delete($pengaturan->logo);
            }

            $data['logo'] = $request->file('logo')
                ->store('logo-organisasi', 'public');
        }

        $pengaturan->fill($data);
        $pengaturan->save();

        return redirect()
            ->route('ketua.pengaturan-organisasi')
            ->with('success', 'Pengaturan organisasi berhasil disimpan.');
    }

    private function activeOrganizationId(): int
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        return (int) $organizationId;
    }

    private function settingForOrganization(int $organizationId): PengaturanOrganisasi
    {
        $setting = PengaturanOrganisasi::query()
            ->where('organization_id', $organizationId)
            ->first();

        if ($setting) {
            return $setting;
        }

        // Kompatibilitas data lama (belum punya organization_id): klaim hanya jika belum dipakai org lain.
        $legacy = PengaturanOrganisasi::query()
            ->whereNull('organization_id')
            ->first();

        if ($legacy && ! PengaturanOrganisasi::query()->where('organization_id', $organizationId)->exists()) {
            $legacy->organization_id = $organizationId;
            $legacy->save();

            return $legacy;
        }

        return new PengaturanOrganisasi(['organization_id' => $organizationId]);
    }
}
