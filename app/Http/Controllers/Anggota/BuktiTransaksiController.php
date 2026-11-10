<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\BudgetRealization;

class BuktiTransaksiController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $buktiTransaksi = BudgetRealization::with([
                'budgetRequest',
                'transaction',
            ])
            ->where('organization_id', $organizationId)
            ->where('user_id', auth()->id())
            ->latest('realization_date')
            ->paginate(10);

        return view('anggota.bukti-transaksi.index', compact(
            'buktiTransaksi'
        ));
    }
}
