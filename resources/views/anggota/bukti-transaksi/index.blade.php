@extends('layouts.anggota')

@section('title', 'Bukti Transaksi')
@section('page-title', 'Bukti Transaksi')
@section('page-description', 'Lihat riwayat bukti transaksi dari penggunaan dana pengajuanmu.')

@section('content')

<style>
    .proof-wrapper {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .proof-card {
        background: #fff;
        border: 1px solid #e9eaf2;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(25, 35, 70, .035);
    }

    .proof-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .proof-heading h3 {
        margin: 0;
        color: #20243a;
        font-size: 17px;
        font-weight: 700;
    }

    .proof-count {
        color: #777d91;
        font-size: 13px;
    }

    .proof-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .proof-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .proof-table th {
        padding: 14px 12px;
        background: #f7f7fc;
        color: #777d91;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .proof-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #f0f0f5;
        color: #44495e;
        font-size: 13px;
        vertical-align: middle;
    }

    .proof-table tbody tr:last-child td {
        border-bottom: none;
    }

    .proof-number {
        color: #7653c7;
        font-weight: 700;
    }

    .proof-title {
        color: #252940;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .proof-description {
        color: #9296a7;
        font-size: 12px;
    }

    .proof-amount {
        color: #292d43;
        font-weight: 700;
        white-space: nowrap;
    }

    .proof-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        background: #e5f7ed;
        color: #218653;
        font-size: 11px;
        font-weight: 700;
    }

    .proof-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .proof-empty i {
        font-size: 42px;
        color: #c5b7e8;
        margin-bottom: 15px;
    }

    .proof-empty h4 {
        color: #34384e;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .proof-empty p {
        color: #9296a7;
        font-size: 13px;
        margin: 0;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .proof-card {
            padding: 15px;
        }

        .proof-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="proof-wrapper">
    <div class="proof-card">

        <div class="proof-heading">
            <h3>Daftar Bukti Transaksi</h3>

            <span class="proof-count">
                {{ $buktiTransaksi->total() }} transaksi
            </span>
        </div>

        @if($buktiTransaksi->count() > 0)

        <div class="proof-table-wrapper">
            <table class="proof-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengajuan</th>
                        <th>Tanggal Realisasi</th>
                        <th>Uraian Transaksi</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($buktiTransaksi as $index => $realisasi)
                    <tr>
                        <td>
                            {{ $buktiTransaksi->firstItem() + $index }}
                        </td>

                        <td>
                            <div class="proof-title">
                                {{ $realisasi->budgetRequest->title ?? '-' }}
                            </div>

                            <div class="proof-description">
                                {{ $realisasi->budgetRequest->request_number ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $realisasi->realization_date
                                        ? $realisasi->realization_date->format('d/m/Y')
                                        : '-' }}
                        </td>

                        <td>
                            {{ $realisasi->description ?? '-' }}
                        </td>

                        <td>
                            <span class="proof-amount">
                                Rp {{ number_format($realisasi->realized_amount, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            <span class="proof-status">
                                {{ ucfirst($realisasi->status ?? 'Tercatat') }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $buktiTransaksi->links() }}
        </div>

        @else

        <div class="proof-empty">
            <i class="fas fa-receipt"></i>

            <h4>Belum Ada Bukti Transaksi</h4>

            <p>
                Bukti transaksi akan ditampilkan setelah
                realisasi penggunaan dana dicatat.
            </p>
        </div>

        @endif

    </div>
</div>

@endsection