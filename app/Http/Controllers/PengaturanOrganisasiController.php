<?php

namespace App\Http\Controllers;

use App\Models\PengaturanOrganisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanOrganisasiController extends Controller
{
    public function index()
    {
        $pengaturan = PengaturanOrganisasi::first();

        return view('ketua.pengaturan-organisasi.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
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

        $pengaturan = PengaturanOrganisasi::first();

        if (!$pengaturan) {
            $pengaturan = new PengaturanOrganisasi();
        }

        $data = $request->except('logo');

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
}
