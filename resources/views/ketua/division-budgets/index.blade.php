
@extends('layouts.ketua')

@section('title', 'Anggaran Divisi')
@section('page-title', 'Anggaran Divisi')

@section('content')
<style>
    .division-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .division-intro {
        background: linear-gradient(135deg, #173b82, #2856a5);
        color: white;
        padding: 25px;
        border-radius: 16px;
    }

    .division-intro h2 {
        margin: 0 0 8px;
        font-size: 22px;
    }

    .division-intro p {
        margin: 0;
        opacity: .9;
        line-height: 1.6;
    }

    .division-table-card {
        background: white;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
        overflow-x: auto;
    }

    .division-table-card h3 {
        margin: 0 0 18px;
        color: #173b82;
        font-size: 18px;
    }

    .division-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .division-table th,
    .division-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
        font-size: 13px;
    }

    .division-table th {
        background: #f5f7fb;
        color: #53627a;
        font-weight: 700;
    }

    .division-table td {
        color: #344054;
    }

    .division-name {
        font-weight: 700;
        color: #173b82 !important;
    }

    .amount {
        font-weight: 700;
        white-space: nowrap;
    }

    .status-count {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .pending {
        background: #fff4d6;
        color: #946200;
    }

    .approved {
        background: #dcfce7;
        color: #166534;
    }

    .rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        text-align: center !important;
        padding: 35px !important;
        color: #7b8494 !important;
    }
</style>

<div class="division-page">

    <div class="division-intro">
        <h2>Anggaran Divisi</h2>
        <p>
            Pantau pengajuan dana dan nominal pengajuan yang telah disetujui
            dari setiap divisi dalam organisasi.
        </p>
    </div>

    <div class="division-table-card">
        <h3>Ringkasan Anggaran Setiap Divisi</h3>

        <table class="division-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Divisi</th>
                    <th>Total Pengajuan</th>
                    <th>Menunggu</th>
                    <th>Disetujui</th>
                    <th>Ditolak</th>
                    <th>Total Disetujui</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($divisions as $index => $division)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="division-name">
                            {{ $division->name }}
                        </td>

                        <td>{{ $division->total_requests }}</td>

                        <td>
                            <span class="status-count pending">
                                {{ $division->pending_requests }}
                            </span>
                        </td>

                        <td>
                            <span class="status-count approved">
                                {{ $division->approved_requests }}
                            </span>
                        </td>

                        <td>
                            <span class="status-count rejected">
                                {{ $division->rejected_requests }}
                            </span>
                        </td>

                        <td class="amount">
                            Rp {{ number_format((float) ($division->approved_amount ?? 0), 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada data divisi untuk organisasi ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
