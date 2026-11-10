
@extends('layouts.bendahara')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')

@php
    $formatRupiah = fn($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
@endphp

<style>
    .report-wrapper {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .report-heading {
        background: linear-gradient(120deg, #172554, #1e40af);
        color: white;
        padding: 25px 28px;
        border-radius: 16px;
    }

    .report-heading h2 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .report-heading p {
        margin: 0;
        color: #dbeafe;
        font-size: 13px;
    }

    .report-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px;
        min-width: 0;
    }

    .summary-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .summary-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .summary-card small {
        color: #64748b;
        font-size: 12px;
    }

    .summary-card h3 {
        font-size: 19px;
        font-weight: 700;
        color: #172554;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .summary-card .description {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 7px;
    }

    .report-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 22px;
    }

    .panel-title {
        font-size: 16px;
        font-weight: 700;
        color: #172554;
        margin-bottom: 18px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr auto auto;
        gap: 12px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 7px;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        height: 42px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        padding: 0 11px;
        font-size: 13px;
        color: #334155;
        background: white;
    }

    .btn-filter,
    .btn-reset {
        height: 42px;
        padding: 0 17px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-filter {
        color: white;
        background: #1e40af;
    }

    .btn-reset {
        color: #475569;
        background: #f1f5f9;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .report-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 13px 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .report-table td {
        padding: 14px 12px;
        font-size: 12px;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
    }

    .report-table tbody tr:hover {
        background: #f8fafc;
    }

    .transaction-number {
        color: #1e40af;
        font-weight: 600;
    }

    .type-label {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .type-income {
        color: #15803d;
        background: #dcfce7;
    }

    .type-expense {
        color: #b91c1c;
        background: #fee2e2;
    }

    .amount-income {
        color: #15803d !important;
        font-weight: 700;
    }

    .amount-expense {
        color: #b91c1c !important;
        font-weight: 700;
    }

    .empty-state {
        padding: 45px 15px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 32px;
        margin-bottom: 12px;
    }

    .pagination-wrapper {
        margin-top: 18px;
    }

    @media (max-width: 1100px) {
        .report-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .report-summary {
            grid-template-columns: 1fr;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .report-panel {
            padding: 16px;
        }
    }
</style>

<div class="report-wrapper">

    <div class="report-heading">
        <h2>Laporan Keuangan Organisasi</h2>
        <p>Pantau pemasukan, pengeluaran, dan saldo kas berdasarkan periode transaksi.</p>
    </div>

    <div class="report-summary">

        <div class="summary-card">
            <div class="summary-top">
                <small>Total Pemasukan</small>
                <div class="summary-icon" style="background:#dcfce7;color:#15803d;">
                    <i class="fas fa-arrow-down"></i>
                </div>
            </div>
            <h3>{{ $formatRupiah($totalPemasukan) }}</h3>
            <div class="description">Akumulasi seluruh transaksi pemasukan</div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <small>Total Pengeluaran</small>
                <div class="summary-icon" style="background:#fee2e2;color:#dc2626;">
                    <i class="fas fa-arrow-up"></i>
                </div>
            </div>
            <h3>{{ $formatRupiah($totalPengeluaran) }}</h3>
            <div class="description">Akumulasi seluruh transaksi pengeluaran</div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <small>Saldo Kas</small>
                <div class="summary-icon" style="background:#dbeafe;color:#1d4ed8;">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
            <h3>{{ $formatRupiah($saldoKas) }}</h3>
            <div class="description">Pemasukan dikurangi pengeluaran</div>
        </div>

        <div class="summary-card">
            <div class="summary-top">
                <small>Total Transaksi</small>
                <div class="summary-icon" style="background:#ede9fe;color:#7c3aed;">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
            <h3>{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
            <div class="description">Jumlah transaksi pada hasil filter</div>
        </div>

    </div>

    <div class="report-panel">
        <div class="panel-title">
            <i class="fas fa-filter" style="color:#1e40af;margin-right:7px;"></i>
            Filter Laporan
        </div>

        <form action="{{ route('bendahara.laporan-keuangan.index') }}" method="GET">
            <div class="filter-grid">

                <div class="filter-group">
                    <label>Periode Anggaran</label>
                    <select name="budget_period_id">
                        <option value="">Semua Periode</option>
                        @foreach($periodeAnggaran as $periode)
                            <option value="{{ $periode->id }}"
                                {{ request('budget_period_id') == $periode->id ? 'selected' : '' }}>
                                {{ $periode->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label>Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}">
                </div>

                <div class="filter-group">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}">
                </div>

                <button type="submit" class="btn-filter">
                    <i class="fas fa-search"></i> Terapkan
                </button>

                <a href="{{ route('bendahara.laporan-keuangan.index') }}" class="btn-reset">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>

            </div>
        </form>
    </div>

    <div class="report-panel">

        <div class="panel-title">
            <i class="fas fa-list" style="color:#1e40af;margin-right:7px;"></i>
            Riwayat Transaksi
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>No. Transaksi</th>
                        <th>Keterangan</th>
                        <th>Periode</th>
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksi as $index => $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $index }}</td>
                            <td>{{ $item->transaction_date?->format('d/m/Y') ?? '-' }}</td>
                            <td class="transaction-number">
                                {{ $item->transaction_number }}
                            </td>
                            <td>{{ $item->description }}</td>
                            <td>{{ $item->budgetPeriod->name ?? '-' }}</td>
                            <td>
                                @if($item->type === 'income')
                                    <span class="type-label type-income">Pemasukan</span>
                                @else
                                    <span class="type-label type-expense">Pengeluaran</span>
                                @endif
                            </td>
                            <td class="{{ $item->type === 'income' ? 'amount-income' : 'amount-expense' }}">
                                {{ $formatRupiah($item->amount) }}
                            </td>
                            <td>{{ $item->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-folder-open"></i>
                                    <div>Belum ada transaksi keuangan.</div>
                                    <small>Transaksi akan ditampilkan setelah tercatat dalam kas organisasi.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $transaksi->links() }}
        </div>

    </div>

</div>

@endsection
