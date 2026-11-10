@extends('layouts.bendahara')

@section('title', 'Pencairan Dana')
@section('page-title', 'Pencairan Dana')

@section('content')

@php
    $formatRupiah = fn($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');
@endphp

<style>
    .disbursement-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #1e293b;
    }

    .page-intro {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .page-intro h2 {
        font-size: 21px;
        font-weight: 750;
        color: #172554;
        margin: 0 0 5px;
    }

    .page-intro p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .organization-label {
        padding: 9px 14px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        color: #1d4ed8;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 650;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 13px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .icon-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .icon-green {
        background: #ecfdf5;
        color: #059669;
    }

    .icon-orange {
        background: #fff7ed;
        color: #ea580c;
    }

    .stat-info span {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .stat-info h3 {
        font-size: 19px;
        font-weight: 750;
        color: #172554;
        margin: 0;
    }

    .content-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .card-header-custom {
        padding: 19px 21px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .card-header-custom h3 {
        color: #172554;
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 4px;
    }

    .card-header-custom p {
        color: #94a3b8;
        font-size: 12px;
        margin: 0;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .disbursement-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .disbursement-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 17px;
        text-align: left;
        white-space: nowrap;
    }

    .disbursement-table td {
        padding: 15px 17px;
        border-top: 1px solid #f1f5f9;
        color: #475569;
        font-size: 12px;
        vertical-align: middle;
    }

    .disbursement-table tbody tr:hover {
        background: #f8fafc;
    }

    .main-text {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .sub-text {
        color: #94a3b8;
        font-size: 11px;
    }

    .amount {
        font-weight: 750;
        color: #0f766e;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 20px;
        background: #ecfdf5;
        color: #047857;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 12px;
        background: #eff6ff;
        color: #2563eb;
        text-decoration: none;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-detail:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .empty-state {
        text-align: center;
        padding: 38px 20px !important;
    }

    .empty-state i {
        font-size: 30px;
        color: #cbd5e1;
        margin-bottom: 12px;
    }

    .empty-state h4 {
        font-size: 13px;
        color: #475569;
        margin: 0 0 5px;
    }

    .empty-state p {
        font-size: 11px;
        color: #94a3b8;
        margin: 0;
    }

    @media(max-width: 900px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stat-card {
            padding: 16px;
        }
    }
</style>

<div class="disbursement-page">

    {{-- INFORMASI HALAMAN --}}
    <div class="page-intro">
        <div>
            <h2>Manajemen Pencairan Dana</h2>
            <p>Kelola pencairan dana dari pengajuan yang telah disetujui oleh Ketua Organisasi.</p>
        </div>

        <div class="organization-label">
            <i class="fas fa-building"></i>
            {{ $organization->nama_organisasi ?? 'Organisasi SIMKO' }}
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon icon-blue">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-info">
                <span>Total Dana Dicairkan</span>
                <h3>{{ $formatRupiah($totalPencairan) }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-info">
                <span>Jumlah Pencairan</span>
                <h3>{{ $jumlahPencairan }} Transaksi</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-orange">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <span>Siap Dicairkan</span>
                <h3>{{ $jumlahMenunggu }} Pengajuan</h3>
            </div>
        </div>

    </div>

    {{-- PENGAJUAN SIAP DICAIRKAN --}}
    <div class="content-card">

        <div class="card-header-custom">
            <div>
                <h3>Pengajuan Siap Dicairkan</h3>
                <p>Pengajuan yang telah disetujui Ketua dan belum memiliki pencairan.</p>
            </div>

            <span class="organization-label">
                {{ $approvedRequests->count() }} Pengajuan
            </span>
        </div>

        <div class="table-wrapper">
            <table class="disbursement-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi Pengajuan</th>
                        <th>Pemohon</th>
                        <th>Divisi</th>
                        <th>Periode</th>
                        <th>Nominal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($approvedRequests as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="main-text">{{ $item->title }}</div>
                                <div class="sub-text">{{ $item->request_number }}</div>
                            </td>

                            <td>
                                {{ $item->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $item->division->name ?? '-' }}
                            </td>

                            <td>
                                {{ $item->budgetPeriod->name ?? '-' }}
                            </td>

                            <td>
                                <span class="amount">
                                    {{ $formatRupiah($item->requested_amount) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('bendahara.budget-requests.show', $item->id) }}"
                                   class="btn-detail">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h4>Belum Ada Pengajuan Siap Dicairkan</h4>
                                <p>Pengajuan yang telah disetujui Ketua akan muncul di bagian ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- RIWAYAT PENCAIRAN --}}
    <div class="content-card">

        <div class="card-header-custom">
            <div>
                <h3>Riwayat Pencairan Dana</h3>
                <p>Daftar seluruh pencairan dana yang telah dilakukan oleh Bendahara.</p>
            </div>

            <span class="organization-label">
                {{ $disbursements->count() }} Riwayat
            </span>
        </div>

        <div class="table-wrapper">
            <table class="disbursement-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Pencairan</th>
                        <th>Nama Kegiatan</th>
                        <th>Pemohon</th>
                        <th>Nominal</th>
                        <th>Tanggal Pencairan</th>
                        <th>Diproses Oleh</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($disbursements as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="main-text">
                                    {{ $item->disbursement_number }}
                                </div>
                            </td>

                            <td>
                                <div class="main-text">
                                    {{ $item->budgetRequest->title ?? '-' }}
                                </div>
                                <div class="sub-text">
                                    {{ $item->budgetRequest->request_number ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $item->budgetRequest->user->name ?? '-' }}
                            </td>

                            <td>
                                <span class="amount">
                                    {{ $formatRupiah($item->amount) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->disbursed_at
                                    ? \Carbon\Carbon::parse($item->disbursed_at)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $item->user->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-file-invoice-dollar"></i>
                                <h4>Belum Ada Riwayat Pencairan</h4>
                                <p>Riwayat pencairan akan tercatat setelah Bendahara memproses pengajuan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection