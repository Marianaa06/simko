@extends('layouts.ketua')

@section('title', 'Laporan Keuangan')
@section('page-title', 'Laporan Keuangan')

@section('content')
<style>
    .report-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .report-hero {
        background: linear-gradient(135deg, #173b82, #2856a5);
        color: white;
        padding: 25px;
        border-radius: 16px;
    }

    .report-hero h2 {
        margin: 0 0 8px;
        font-size: 22px;
    }

    .report-hero p {
        margin: 0;
        opacity: .9;
        line-height: 1.6;
    }

    .filter-card {
        background: white;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 14px;
        flex-wrap: wrap;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 280px;
    }

    .filter-group label {
        font-size: 13px;
        font-weight: 700;
        color: #344054;
    }

    .filter-group select {
        padding: 11px 13px;
        border: 1px solid #d0d5dd;
        border-radius: 8px;
        background: white;
        font-size: 13px;
        outline: none;
    }

    .filter-button {
        padding: 11px 18px;
        border: none;
        border-radius: 8px;
        background: #173b82;
        color: white;
        font-weight: 700;
        cursor: pointer;
    }

    .filter-button:hover {
        background: #12316d;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    .summary-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
    }

    .summary-label {
        font-size: 13px;
        color: #667085;
        margin-bottom: 8px;
    }

    .summary-value {
        font-size: 23px;
        font-weight: 800;
        color: #173b82;
    }

    .income-value {
        color: #166534;
    }

    .expense-value {
        color: #b42318;
    }

    .balance-value {
        color: #173b82;
    }

    .report-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
        overflow-x: auto;
    }

    .report-card h3 {
        margin: 0 0 18px;
        color: #173b82;
        font-size: 18px;
    }

    .report-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .report-table th,
    .report-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
        font-size: 13px;
    }

    .report-table th {
        background: #f5f7fb;
        color: #53627a;
        font-weight: 700;
    }

    .report-table td {
        color: #344054;
    }

    .transaction-number {
        font-weight: 700;
        color: #173b82 !important;
    }

    .money {
        font-weight: 700;
        white-space: nowrap;
    }

    .type {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .type-income {
        background: #dcfce7;
        color: #166534;
    }

    .type-expense {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        text-align: center !important;
        padding: 35px !important;
        color: #7b8494 !important;
    }

    .report-note {
        margin-top: 15px;
        color: #667085;
        font-size: 12px;
        line-height: 1.6;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media (max-width: 850px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }

        .filter-group {
            width: 100%;
            min-width: 0;
        }

        .filter-button {
            width: 100%;
        }
    }
</style>

<div class="report-page">

    <div class="report-hero">
        <h2>Laporan Keuangan</h2>

        <p>
            Pantau pemasukan, pengeluaran, dan saldo kas organisasi
            berdasarkan periode anggaran.
        </p>
    </div>

    <div class="filter-card">
        <form method="GET"
              action="{{ route('ketua.reports.index') }}"
              class="filter-form">

            <div class="filter-group">
                <label for="budget_period_id">
                    Periode Anggaran
                </label>

                <select name="budget_period_id" id="budget_period_id">
                    <option value="">
                        Semua Periode
                    </option>

                    @foreach ($periods as $period)
                        <option
                            value="{{ $period->id }}"
                            {{ (string) $selectedPeriodId === (string) $period->id ? 'selected' : '' }}
                        >
                            {{ $period->name }}
                            ({{ $period->start_date->format('d/m/Y') }}
                            -
                            {{ $period->end_date->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="filter-button">
                Tampilkan Laporan
            </button>
        </form>
    </div>

    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-label">
                Total Pemasukan
            </div>

            <div class="summary-value income-value">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">
                Total Pengeluaran
            </div>

            <div class="summary-value expense-value">
                Rp {{ number_format($totalExpense, 0, ',', '.') }}
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-label">
                Saldo Kas
            </div>

            <div class="summary-value balance-value">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </div>
        </div>

    </div>

    <div class="report-card">

        <h3>
            @if ($selectedPeriod)
                Transaksi Periode: {{ $selectedPeriod->name }}
            @else
                Seluruh Transaksi Organisasi
            @endif
        </h3>

        <table class="report-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>No. Transaksi</th>
                    <th>Jenis</th>
                    <th>Deskripsi</th>
                    <th>Pengguna</th>
                    <th>Nominal</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transactions as $index => $transaction)
                    <tr>
                        <td>
                            {{ $transactions->firstItem() + $index }}
                        </td>

                        <td>
                            {{ $transaction->transaction_date->format('d/m/Y') }}
                        </td>

                        <td class="transaction-number">
                            {{ $transaction->transaction_number }}
                        </td>

                        <td>
                            @if ($transaction->type === 'income')
                                <span class="type type-income">
                                    Pemasukan
                                </span>
                            @else
                                <span class="type type-expense">
                                    Pengeluaran
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $transaction->description }}
                        </td>

                        <td>
                            {{ $transaction->user->name ?? '-' }}
                        </td>

                        <td class="money">
                            Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada transaksi keuangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $transactions->links() }}
        </div>

        <p class="report-note">
            Catatan: Laporan keuangan menggunakan tabel transaksi sebagai
            sumber utama arus kas organisasi. Saldo dihitung dari total
            pemasukan dikurangi total pengeluaran.
        </p>

    </div>

</div>
@endsection