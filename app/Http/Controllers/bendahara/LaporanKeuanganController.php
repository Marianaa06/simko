<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\BudgetPeriod;
use Illuminate\Http\Request;

class LaporanKeuanganController extends Controller
{
    public function index(Request $request)
    {
        $organizationId = session('active_organization_id');

        abort_unless($organizationId, 403, 'Organisasi aktif tidak ditemukan.');

        // Mengambil periode anggaran organisasi.
        $periodeAnggaran = BudgetPeriod::where('organization_id', $organizationId)
            ->orderByDesc('start_date')
            ->get();

        // Query dasar transaksi organisasi.
        $baseQuery = Transaction::where('organization_id', $organizationId);

        // Filter periode anggaran.
        if ($request->filled('budget_period_id')) {
            $baseQuery->where('budget_period_id', $request->budget_period_id);
        }

        // Filter tanggal awal.
        if ($request->filled('start_date')) {
            $baseQuery->whereDate('transaction_date', '>=', $request->start_date);
        }

        // Filter tanggal akhir.
        if ($request->filled('end_date')) {
            $baseQuery->whereDate('transaction_date', '<=', $request->end_date);
        }

        // Ringkasan keuangan berdasarkan filter.
        $totalPemasukan = (clone $baseQuery)
            ->where('type', 'income')
            ->sum('amount');

        $totalPengeluaran = (clone $baseQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $totalTransaksi = (clone $baseQuery)->count();

        // Riwayat transaksi.
        $transaksi = (clone $baseQuery)
            ->with(['user', 'budgetPeriod'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('bendahara.laporan-keuangan.index', compact(
            'periodeAnggaran',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'totalTransaksi',
            'transaksi'
        ));
    }
}
