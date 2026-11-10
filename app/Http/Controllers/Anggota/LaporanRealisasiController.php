<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Disbursement;

class LaporanRealisasiController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $pencairanDana = Disbursement::with([
                'budgetRequest.budgetPeriod',
                'budgetRequest.division',
                'budgetRequest.budgetCategory',
                'budgetRequest.realizations',
            ])
            ->where('organization_id', $organizationId)
            ->where('user_id', auth()->id())
            ->whereHas('budgetRequest', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest('disbursed_at')
            ->paginate(10);

        return view('anggota.laporan-realisasi.index', compact(
            'pencairanDana'
        ));
    }
}
