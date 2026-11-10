@extends('layouts.anggota')

@section('title', 'Laporan Realisasi')
@section('page-title', 'Laporan Realisasi Anggaran')
@section('page-description', 'Pantau penggunaan dana dari setiap pengajuan yang telah dicairkan.')

@section('content')

<style>
    .realization-wrapper {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .realization-card {
        background: #fff;
        border: 1px solid #e9eaf2;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(25, 35, 70, .035);
    }

    .realization-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .realization-heading h3 {
        margin: 0;
        color: #20243a;
        font-size: 17px;
        font-weight: 700;
    }

    .realization-count {
        color: #777d91;
        font-size: 13px;
    }

    .realization-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .realization-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .realization-table th {
        padding: 14px 12px;
        background: #f7f7fc;
        color: #777d91;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .realization-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #f0f0f5;
        color: #44495e;
        font-size: 13px;
        vertical-align: middle;
    }

    .realization-table tbody tr:last-child td {
        border-bottom: none;
    }

    .request-number {
        color: #7653c7;
        font-weight: 700;
        white-space: nowrap;
    }

    .request-title {
        color: #252940;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .request-subtitle {
        color: #9699a9;
        font-size: 12px;
    }

    .amount {
        color: #292d43;
        font-weight: 700;
        white-space: nowrap;
    }

    .remaining {
        color: #218653;
        font-weight: 700;
        white-space: nowrap;
    }

    .progress-container {
        width: 110px;
        height: 7px;
        background: #eeeaf7;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 7px;
    }

    .progress-bar {
        height: 100%;
        background: #7653c7;
        border-radius: 10px;
    }

    .progress-label {
        color: #777d91;
        font-size: 11px;
    }

    .empty-realization {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-realization i {
        font-size: 42px;
        color: #c5b7e8;
        margin-bottom: 15px;
    }

    .empty-realization h4 {
        color: #34384e;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .empty-realization p {
        color: #9296a7;
        font-size: 13px;
        margin: 0;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .realization-card {
            padding: 15px;
        }

        .realization-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="realization-wrapper">

    <div class="realization-card">

        <div class="realization-heading">
            <h3>Daftar Realisasi Anggaran</h3>

            <span class="realization-count">
                {{ $pencairanDana->total() }} pencairan dana
            </span>
        </div>

        @if($pencairanDana->count() > 0)

        <div class="realization-table-wrapper">
            <table class="realization-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengajuan</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal Pencairan</th>
                        <th>Dana Dicairkan</th>
                        <th>Total Realisasi</th>
                        <th>Sisa Dana</th>
                        <th>Progres</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($pencairanDana as $index => $pencairan)
                    @php
                    $pengajuan = $pencairan->budgetRequest;

                    $totalRealisasi = $pengajuan
                    ? $pengajuan->realizations->sum('realized_amount')
                    : 0;

                    $danaDicairkan = (float) $pencairan->amount;

                    $sisaDana = $danaDicairkan - $totalRealisasi;

                    $persentase = $danaDicairkan > 0
                    ? min(100, ($totalRealisasi / $danaDicairkan) * 100)
                    : 0;
                    @endphp

                    <tr>
                        <td>
                            {{ $pencairanDana->firstItem() + $index }}
                        </td>

                        <td>
                            <span class="request-number">
                                {{ $pengajuan->request_number ?? '-' }}
                            </span>
                        </td>

                        <td>
                            <div class="request-title">
                                {{ $pengajuan->title ?? '-' }}
                            </div>

                            <div class="request-subtitle">
                                {{ $pengajuan->division->name ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $pencairan->disbursed_at
                                        ? $pencairan->disbursed_at->format('d/m/Y')
                                        : '-' }}
                        </td>

                        <td>
                            <span class="amount">
                                Rp {{ number_format($danaDicairkan, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            <span class="amount">
                                Rp {{ number_format($totalRealisasi, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            <span class="{{ $sisaDana < 0 ? 'text-danger' : 'remaining' }}">
                                Rp {{ number_format($sisaDana, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            <span class="progress-label">
                                {{ number_format($persentase, 1, ',', '.') }}%
                            </span>

                            <div class="progress-container">
                                <div class="progress-bar"
                                    style="width: {{ $persentase }}%">
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $pencairanDana->links() }}
        </div>

        @else

        <div class="empty-realization">
            <i class="fas fa-chart-pie"></i>

            <h4>Belum Ada Data Realisasi</h4>

            <p>
                Data akan muncul setelah pengajuan dana kamu
                disetujui dan dicairkan oleh bendahara.
            </p>
        </div>

        @endif

    </div>

</div>

@endsection