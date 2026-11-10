<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;

class RiwayatPengajuanController extends Controller
{
    public function index()
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        $riwayatPengajuan = BudgetRequest::with([
                'budgetPeriod',
                'division',
                'budgetCategory',
            ])
            ->where('organization_id', $organizationId)
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('anggota.riwayat-pengajuan.index', compact(
            'riwayatPengajuan'
        ));
    }
}
