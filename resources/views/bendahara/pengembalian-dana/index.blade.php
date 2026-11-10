@extends('layouts.bendahara')

@section('title', 'Pengembalian Dana')
@section('page-title', 'Pengembalian Dana')

@section('content')

@php
$formatRupiah = fn($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');
@endphp

<style>
    .return-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .return-intro {
        background: linear-gradient(120deg, #172554, #2563eb);
        color: white;
        padding: 26px 30px;
        border-radius: 16px;
    }

    .return-intro h2 {
        font-size: 21px;
        margin-bottom: 8px;
    }

    .return-intro p {
        font-size: 13px;
        line-height: 1.7;
        opacity: .9;
        max-width: 650px;
    }

    .return-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .return-stat {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        padding: 20px;
    }

    .return-stat small {
        color: #64748b;
        font-size: 12px;
    }

    .return-stat h3 {
        color: #172554;
        font-size: 21px;
        margin-top: 10px;
    }

    .return-stat .stat-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        margin-bottom: 14px;
    }

    .return-panel {
        background: white;
        border: 1px solid #e5eaf2;
        border-radius: 14px;
        overflow: hidden;
    }

    .return-panel-header {
        padding: 20px 22px;
        border-bottom: 1px solid #e5eaf2;
    }

    .return-panel-header h3 {
        color: #172554;
        font-size: 16px;
        margin-bottom: 5px;
    }

    .return-panel-header p {
        color: #64748b;
        font-size: 12px;
    }

    .return-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .return-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .return-table th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        text-align: left;
        padding: 14px 18px;
        white-space: nowrap;
    }

    .return-table td {
        padding: 16px 18px;
        border-top: 1px solid #f1f5f9;
        color: #334155;
        font-size: 12px;
        vertical-align: middle;
    }

    .return-table tbody tr:hover {
        background: #f8fafc;
    }

    .request-title {
        color: #172554;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .request-subtitle {
        color: #94a3b8;
        font-size: 11px;
    }

    .amount-text {
        color: #172554;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-verified {
        background: #dcfce7;
        color: #166534;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-return {
        text-align: center;
        padding: 45px 20px !important;
        color: #94a3b8 !important;
    }

    .empty-return i {
        display: block;
        font-size: 28px;
        margin-bottom: 12px;
        color: #cbd5e1;
    }

    @media (max-width: 1000px) {
        .return-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .return-stats {
            grid-template-columns: 1fr;
        }

        .return-intro {
            padding: 22px;
        }
    }
</style>

<div class="return-page">

    <div class="return-intro">
        <h2>Pengembalian Dana Organisasi</h2>
        <p>
            Kelola pencatatan sisa dana kegiatan yang dikembalikan ke kas organisasi
            setelah penggunaan anggaran selesai.
        </p>
    </div>

    <div class="return-stats">

        <div class="return-stat">
            <div class="stat-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <small>Total Pengembalian Terverifikasi</small>
            <h3>{{ $formatRupiah($totalPengembalian) }}</h3>
        </div>

        <div class="return-stat">
            <div class="stat-icon">
                <i class="fas fa-rotate-left"></i>
            </div>
            <small>Jumlah Pengembalian</small>
            <h3>{{ $jumlahPengembalian }}</h3>
        </div>

        <div class="return-stat">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <small>Menunggu Verifikasi</small>
            <h3>{{ $jumlahPending }}</h3>
        </div>

        <div class="return-stat">
            <div class="stat-icon">
                <i class="fas fa-circle-check"></i>
            </div>
            <small>Terverifikasi</small>
            <h3>{{ $jumlahVerified }}</h3>
        </div>

    </div>

    <div class="return-panel">

        <div class="return-panel-header">
            <h3>Pengajuan yang Sudah Dicairkan</h3>
            <p>Daftar kegiatan yang memiliki riwayat pencairan dana.</p>
        </div>

        <div class="return-table-wrapper">
            <table class="return-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kegiatan</th>
                        <th>Pengaju</th>
                        <th>Divisi</th>
                        <th>Dana Dicairkan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>


                <tbody>
                    @forelse ($eligibleRequests as $index => $item)
                    @php
                    $danaCair = $item->disbursements->sum('amount');

                    $danaRealisasi = $item->realizations
                    ->where('status', 'verified')
                    ->sum('realized_amount');

                    $danaKembali = $item->fundReturns
                    ->where('status', 'verified')
                    ->sum('amount');

                    $sisaDana = $danaCair - $danaRealisasi - $danaKembali;
                    @endphp

                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <div class="request-title">
                                {{ $item->title }}
                            </div>
                            <div class="request-subtitle">
                                {{ $item->request_number }}
                            </div>
                        </td>

                        <td>{{ $item->user->name ?? '-' }}</td>

                        <td>{{ $item->division->name ?? '-' }}</td>

                        <td class="amount-text">
                            {{ $formatRupiah($danaCair) }}
                        </td>

                        <td>
                            @if ($sisaDana > 0)
                            <a href="{{ route('bendahara.pengembalian-dana.create', $item->id) }}"
                                style="display:inline-flex;align-items:center;gap:7px;padding:9px 13px;background:#2563eb;color:white;border-radius:8px;text-decoration:none;font-size:11px;font-weight:600;">
                                <i class="fas fa-plus"></i>
                                Catat Pengembalian
                            </a>
                            @else
                            <span style="color:#94a3b8;font-size:11px;">
                                Tidak ada sisa dana
                            </span>
                            @endif
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="6" class="empty-return">
                            <i class="fas fa-folder-open"></i>
                            Belum ada pengajuan yang dicairkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    <div class="return-panel">

        <div class="return-panel-header">
            <h3>Riwayat Pengembalian Dana</h3>
            <p>Daftar pengembalian dana yang telah dicatat oleh bendahara.</p>
        </div>

        <div class="return-table-wrapper">
            <table class="return-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Jumlah Pengembalian</th>
                        <th>Dicatat Oleh</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($fundReturns as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            <div class="request-title">
                                {{ $item->budgetRequest->title ?? '-' }}
                            </div>
                            <div class="request-subtitle">
                                {{ $item->budgetRequest->request_number ?? '-' }}
                            </div>
                        </td>

                        <td>
                            {{ $item->returned_at?->format('d M Y') ?? '-' }}
                        </td>

                        <td class="amount-text">
                            {{ $formatRupiah($item->amount) }}
                        </td>

                        <td>{{ $item->user->name ?? '-' }}</td>

                        <td>
                            @if ($item->status === 'verified')
                            <span class="status-badge status-verified">Terverifikasi</span>
                            @elseif ($item->status === 'rejected')
                            <span class="status-badge status-rejected">Ditolak</span>
                            @else
                            <span class="status-badge status-pending">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-return">
                            <i class="fas fa-receipt"></i>
                            Belum ada riwayat pengembalian dana.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection