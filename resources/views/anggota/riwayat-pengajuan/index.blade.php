@extends('layouts.anggota')

@section('title', 'Riwayat Pengajuan')
@section('page-title', 'Riwayat Pengajuan Dana')
@section('page-description', 'Pantau seluruh pengajuan dana yang telah kamu kirim.')

@section('content')

<style>
    .history-wrapper {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .history-card {
        background: #fff;
        border: 1px solid #e9eaf2;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(25, 35, 70, .035);
    }

    .history-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .history-heading h3 {
        margin: 0;
        color: #20243a;
        font-size: 17px;
        font-weight: 700;
    }

    .history-count {
        color: #777d91;
        font-size: 13px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .history-table th {
        padding: 14px 12px;
        background: #f7f7fc;
        color: #777d91;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .history-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #f0f0f5;
        color: #44495e;
        font-size: 13px;
        vertical-align: middle;
    }

    .history-table tbody tr:last-child td {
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

    .request-description {
        color: #9699a9;
        font-size: 12px;
        max-width: 220px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .amount {
        font-weight: 700;
        color: #292d43;
        white-space: nowrap;
    }

    .status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff5df;
        color: #b7791f;
    }

    .status-approved {
        background: #e5f7ed;
        color: #218653;
    }

    .status-rejected {
        background: #fdeaea;
        color: #d14343;
    }

    .status-revision {
        background: #eaf0ff;
        color: #4968bd;
    }

    .empty-history {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-history i {
        font-size: 42px;
        color: #c5b7e8;
        margin-bottom: 15px;
    }

    .empty-history h4 {
        color: #34384e;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .empty-history p {
        color: #9296a7;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .btn-create {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: #7653c7;
        color: #fff;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-create:hover {
        background: #6341b2;
        color: #fff;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .history-card {
            padding: 15px;
        }

        .history-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="history-wrapper">

    <div class="history-card">

        <div class="history-heading">
            <h3>Daftar Pengajuan Dana</h3>

            <span class="history-count">
                Total {{ $riwayatPengajuan->total() }} pengajuan
            </span>
        </div>

        @if($riwayatPengajuan->count() > 0)

        <div class="table-responsive">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pengajuan</th>
                        <th>Informasi Pengajuan</th>
                        <th>Periode</th>
                        <th>Divisi</th>
                        <th>Jumlah Dana</th>
                        <th>Tanggal Kegiatan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($riwayatPengajuan as $index => $pengajuan)
                    <tr>
                        <td>
                            {{ $riwayatPengajuan->firstItem() + $index }}
                        </td>

                        <td>
                            <span class="request-number">
                                {{ $pengajuan->request_number }}
                            </span>
                        </td>

                        <td>
                            <div class="request-title">
                                {{ $pengajuan->title }}
                            </div>

                            <div class="request-description">
                                {{ $pengajuan->description }}
                            </div>
                        </td>

                        <td>
                            {{ $pengajuan->budgetPeriod->name ?? '-' }}
                        </td>

                        <td>
                            {{ $pengajuan->division->name ?? '-' }}
                        </td>

                        <td>
                            <span class="amount">
                                Rp {{ number_format($pengajuan->requested_amount, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            {{ $pengajuan->activity_date
                                        ? $pengajuan->activity_date->format('d/m/Y')
                                        : '-' }}
                        </td>

                        <td>
                            @php
                            $statusClass = [
                            'pending' => 'status-pending',
                            'approved' => 'status-approved',
                            'rejected' => 'status-rejected',
                            'revision' => 'status-revision',
                            ];

                            $statusLabel = [
                            'pending' => 'Menunggu',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            'revision' => 'Perlu Revisi',
                            ];
                            @endphp

                            <span class="status {{ $statusClass[$pengajuan->status] ?? 'status-pending' }}">
                                {{ $statusLabel[$pengajuan->status] ?? ucfirst($pengajuan->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $riwayatPengajuan->links() }}
        </div>

        @else

        <div class="empty-history">
            <i class="fas fa-folder-open"></i>

            <h4>Belum Ada Pengajuan</h4>

            <p>
                Kamu belum pernah mengirim pengajuan dana.
                Pengajuan yang dibuat akan muncul di halaman ini.
            </p>

            <a href="{{ route('anggota.pengajuan-dana.create') }}"
                class="btn-create">
                <i class="fas fa-plus"></i>
                Buat Pengajuan
            </a>
        </div>

        @endif

    </div>

</div>

@endsection