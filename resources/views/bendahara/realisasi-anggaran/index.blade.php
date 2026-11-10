
@extends('layouts.bendahara')

@section('title', 'Realisasi Anggaran')
@section('page-title', 'Realisasi Anggaran')

@section('content')

@php
    $formatRupiah = fn($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');

    $statusLabel = [
        'pending' => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ];
@endphp

<style>
    .realization-page {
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
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 13px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 13px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .icon-blue { background: #eff6ff; color: #2563eb; }
    .icon-green { background: #ecfdf5; color: #059669; }
    .icon-orange { background: #fff7ed; color: #ea580c; }
    .icon-red { background: #fef2f2; color: #dc2626; }

    .stat-info span {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .stat-info h3 {
        font-size: 18px;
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

    .realization-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .realization-table th {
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

    .realization-table td {
        padding: 15px 17px;
        border-top: 1px solid #f1f5f9;
        color: #475569;
        font-size: 12px;
        vertical-align: middle;
    }

    .realization-table tbody tr:hover {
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
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-pending { background: #fff7ed; color: #c2410c; }
    .status-verified { background: #ecfdf5; color: #047857; }
    .status-rejected { background: #fef2f2; color: #b91c1c; }

    .btn-realization {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 12px;
        background: #2946b8;
        color: #fff;
        border-radius: 7px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 650;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-realization:hover {
        background: #1e3697;
        color: #fff;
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

    @media(max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="realization-page">

    {{-- INFORMASI HALAMAN --}}
    <div class="page-intro">
        <div>
            <h2>Manajemen Realisasi Anggaran</h2>
            <p>Pantau dan kelola penggunaan dana dari kegiatan organisasi.</p>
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
                <span>Total Realisasi Terverifikasi</span>
                <h3>{{ $formatRupiah($totalRealisasi) }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="stat-info">
                <span>Jumlah Catatan Realisasi</span>
                <h3>{{ $jumlahRealisasi }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-orange">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <span>Menunggu Verifikasi</span>
                <h3>{{ $jumlahPending }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-red">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-info">
                <span>Sudah Terverifikasi</span>
                <h3>{{ $jumlahVerified }}</h3>
            </div>
        </div>

    </div>

    {{-- DAFTAR PENGAJUAN YANG SUDAH DICAIRKAN --}}
    <div class="content-card">

        <div class="card-header-custom">
            <div>
                <h3>Pengajuan yang Sudah Dicairkan</h3>
                <p>Daftar kegiatan yang telah menerima pencairan dana.</p>
            </div>

            <span class="organization-label">
                {{ $disbursedRequests->count() }} Pengajuan
            </span>
        </div>

        <div class="table-wrapper">
            <table class="realization-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi Kegiatan</th>
                        <th>Pemohon</th>
                        <th>Divisi</th>
                        <th>Nominal Pengajuan</th>
                        <th>Tanggal Kegiatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($disbursedRequests as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="main-text">{{ $item->title }}</div>
                                <div class="sub-text">{{ $item->request_number }}</div>
                            </td>

                            <td>{{ $item->user->name ?? '-' }}</td>

                            <td>{{ $item->division->name ?? '-' }}</td>

                            <td>
                                <span class="amount">
                                    {{ $formatRupiah($item->requested_amount) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->activity_date
                                    ? \Carbon\Carbon::parse($item->activity_date)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                <a href="{{ route('bendahara.realisasi-anggaran.create', $item->id) }}"
                                   class="btn-realization">
                                    <i class="fas fa-plus"></i>
                                    Catat Realisasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h4>Belum Ada Dana yang Dicairkan</h4>
                                <p>Pengajuan yang sudah dicairkan akan muncul di bagian ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- RIWAYAT REALISASI --}}
    <div class="content-card">

        <div class="card-header-custom">
            <div>
                <h3>Riwayat Realisasi Anggaran</h3>
                <p>Daftar penggunaan dana yang telah dicatat oleh Bendahara.</p>
            </div>

            <span class="organization-label">
                {{ $realizations->count() }} Catatan
            </span>
        </div>

        <div class="table-wrapper">
            <table class="realization-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kegiatan</th>
                        <th>Nominal Realisasi</th>
                        <th>Tanggal</th>
                        <th>Dicatat Oleh</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($realizations as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="main-text">
                                    {{ $item->budgetRequest->title ?? '-' }}
                                </div>
                                <div class="sub-text">
                                    {{ $item->budgetRequest->request_number ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <span class="amount">
                                    {{ $formatRupiah($item->realized_amount) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->realization_date
                                    ? \Carbon\Carbon::parse($item->realization_date)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>{{ $item->user->name ?? '-' }}</td>

                            <td>
                                <span class="status-badge status-{{ $item->status }}">
                                    {{ $statusLabel[$item->status] ?? ucfirst($item->status) }}
                                </span>
                            </td>

                            <td>{{ $item->description ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-file-invoice-dollar"></i>
                                <h4>Belum Ada Realisasi Anggaran</h4>
                                <p>Catatan realisasi akan muncul setelah Bendahara mencatat penggunaan dana.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
