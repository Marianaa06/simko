<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\Transaction;
use App\Models\Disbursement;
use App\Models\BudgetRealization;
use App\Models\FundReturn;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil organisasi yang sedang aktif
        $organizationId = session('active_organization_id');

        abort_unless(
            $organizationId,
            403,
            'Organisasi aktif tidak ditemukan.'
        );

        /*
        |--------------------------------------------------------------------------
        | DATA TRANSAKSI DAN SALDO KAS
        |--------------------------------------------------------------------------
        */

        $transactionQuery = Transaction::where(
            'organization_id',
            $organizationId
        );

        $totalPemasukan = (clone $transactionQuery)
            ->where('type', 'income')
            ->sum('amount');

        $totalPengeluaran = (clone $transactionQuery)
            ->where('type', 'expense')
            ->sum('amount');

        $saldoKas = $totalPemasukan - $totalPengeluaran;

        $totalTransaksi = (clone $transactionQuery)->count();

        /*
        |--------------------------------------------------------------------------
        | DATA PENGAJUAN DANA
        |--------------------------------------------------------------------------
        */

        $requestQuery = BudgetRequest::where(
            'organization_id',
            $organizationId
        );

        $totalPengajuan = (clone $requestQuery)->count();

        $pengajuanPending = (clone $requestQuery)
            ->where('status', 'pending')
            ->count();

        $pengajuanApproved = (clone $requestQuery)
            ->where('status', 'approved')
            ->count();

        $pengajuanRevision = (clone $requestQuery)
            ->where('status', 'revision')
            ->count();

        $pengajuanRejected = (clone $requestQuery)
            ->where('status', 'rejected')
            ->count();

        $pengajuanTerbaru = BudgetRequest::with([
            'user',
            'division',
            'budgetCategory',
        ])
            ->where('organization_id', $organizationId)
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | DATA PENCAIRAN DANA
        |--------------------------------------------------------------------------
        */

        $totalPencairan = Disbursement::where(
            'organization_id',
            $organizationId
        )->sum('amount');

        $jumlahPencairan = Disbursement::where(
            'organization_id',
            $organizationId
        )->count();

        /*
        |--------------------------------------------------------------------------
        | DATA REALISASI ANGGARAN
        |--------------------------------------------------------------------------
        */

        $totalRealisasi = BudgetRealization::where(
            'organization_id',
            $organizationId
        )
            ->where('status', 'verified')
            ->sum('realized_amount');

        $realisasiPending = BudgetRealization::where(
            'organization_id',
            $organizationId
        )
            ->where('status', 'pending')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | DATA PENGEMBALIAN DANA
        |--------------------------------------------------------------------------
        */

        $totalPengembalian = FundReturn::where(
            'organization_id',
            $organizationId
        )
            ->where('status', 'verified')
            ->sum('amount');

        $pengembalianPending = FundReturn::where(
            'organization_id',
            $organizationId
        )
            ->where('status', 'pending')
            ->count();

        /*
        |--------------------------------------------------------------------------
        | TRANSAKSI TERBARU
        |--------------------------------------------------------------------------
        */

        $transaksiTerbaru = Transaction::with('user')
            ->where('organization_id', $organizationId)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | DATA DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('bendahara.dashboard', compact(
            'saldoKas',
            'totalPemasukan',
            'totalPengeluaran',
            'totalTransaksi',
            'totalPengajuan',
            'pengajuanPending',
            'pengajuanApproved',
            'pengajuanRevision',
            'pengajuanRejected',
            'pengajuanTerbaru',
            'totalPencairan',
            'jumlahPencairan',
            'totalRealisasi',
            'realisasiPending',
            'totalPengembalian',
            'pengembalianPending',
            'transaksiTerbaru'
        ));
    }
}