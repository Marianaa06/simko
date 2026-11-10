<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        // Mengambil seluruh pengajuan milik anggota yang sedang login.
        $baseQuery = BudgetRequest::where('user_id', $userId)
            ->where('organization_id', $organizationId);

        // Ringkasan pengajuan.
        $totalPengajuan = (clone $baseQuery)->count();

        $menunggu = (clone $baseQuery)
            ->where('status', 'pending')
            ->count();

        $disetujui = (clone $baseQuery)
            ->where('status', 'approved')
            ->count();

        // Riwayat lima pengajuan terbaru.
        $riwayatPengajuan = (clone $baseQuery)
            ->with(['division', 'budgetCategory', 'budgetPeriod'])
            ->latest()
            ->take(5)
            ->get();

        return view('anggota.dashboard', compact(
            'totalPengajuan',
            'menunggu',
            'disetujui',
            'riwayatPengajuan'
        ));
    }
}
