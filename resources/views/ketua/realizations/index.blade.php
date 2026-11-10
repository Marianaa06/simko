
@extends('layouts.ketua')

@section('title', 'Realisasi Kegiatan')
@section('page-title', 'Realisasi Kegiatan')

@section('content')
<style>
    .realization-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .realization-hero {
        background: linear-gradient(135deg, #173b82, #2856a5);
        color: white;
        padding: 25px;
        border-radius: 16px;
    }

    .realization-hero h2 {
        margin: 0 0 8px;
        font-size: 22px;
    }

    .realization-hero p {
        margin: 0;
        opacity: .9;
        line-height: 1.6;
    }

    .realization-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.05);
        overflow-x: auto;
    }

    .realization-card h3 {
        margin: 0 0 18px;
        color: #173b82;
        font-size: 18px;
    }

    .realization-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .realization-table th,
    .realization-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
        font-size: 13px;
    }

    .realization-table th {
        background: #f5f7fb;
        color: #53627a;
        font-weight: 700;
    }

    .realization-table td {
        color: #344054;
    }

    .request-title {
        color: #173b82 !important;
        font-weight: 700;
    }

    .money {
        font-weight: 700;
        white-space: nowrap;
    }

    .balance {
        color: #166534 !important;
    }

    .negative {
        color: #b42318 !important;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff4d6;
        color: #946200;
    }

    .status-verified {
        background: #dcfce7;
        color: #166534;
    }

    .status-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .empty-state {
        text-align: center !important;
        padding: 35px !important;
        color: #7b8494 !important;
    }

    .realization-note {
        color: #667085;
        font-size: 12px;
        line-height: 1.6;
        margin-top: 15px;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }
</style>

<div class="realization-page">

    <div class="realization-hero">
        <h2>Realisasi Kegiatan</h2>
        <p>
            Pantau pencairan dana, pengeluaran aktual, dan pengembalian
            dana dari setiap kegiatan organisasi.
        </p>
    </div>

    <div class="realization-card">
        <h3>Ringkasan Realisasi Pengajuan Dana</h3>

        <table class="realization-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Kegiatan</th>
                    <th>Divisi</th>
                    <th>Dana Dicairkan</th>
                    <th>Pengeluaran Terverifikasi</th>
                    <th>Dana Dikembalikan</th>
                    <th>Sisa Belum Digunakan</th>
                    <th>Status Realisasi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($requests as $index => $request)
                    @php
                        $disbursed = (float) ($request->disbursed_amount ?? 0);
                        $realized = (float) ($request->verified_realization_amount ?? 0);
                        $returned = (float) ($request->verified_return_amount ?? 0);

                        $remaining = $disbursed - $realized - $returned;
                    @endphp

                    <tr>
                        <td>
                            {{ $requests->firstItem() + $index }}
                        </td>

                        <td class="request-title">
                            {{ $request->title }}
                        </td>

                        <td>
                            {{ $request->division->name ?? '-' }}
                        </td>

                        <td class="money">
                            Rp {{ number_format($disbursed, 0, ',', '.') }}
                        </td>

                        <td class="money">
                            Rp {{ number_format($realized, 0, ',', '.') }}
                        </td>

                        <td class="money">
                            Rp {{ number_format($returned, 0, ',', '.') }}
                        </td>

                        <td class="money {{ $remaining < 0 ? 'negative' : 'balance' }}">
                            Rp {{ number_format($remaining, 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($request->pending_realizations > 0 || $request->pending_returns > 0)
                                <span class="status status-pending">
                                    Menunggu Verifikasi
                                </span>
                            @elseif ($request->rejected_realizations > 0)
                                <span class="status status-rejected">
                                    Ada Realisasi Ditolak
                                </span>
                            @elseif ($request->verified_realizations > 0)
                                <span class="status status-verified">
                                    Terverifikasi
                                </span>
                            @else
                                <span class="status status-pending">
                                    Belum Ada Realisasi
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            Belum ada pengajuan dana yang disetujui.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $requests->links() }}
        </div>

        <p class="realization-note">
            Catatan: Pengeluaran dan pengembalian yang ditampilkan hanya
            yang sudah diverifikasi. Sisa belum digunakan dihitung dari
            dana dicairkan dikurangi pengeluaran terverifikasi dan
            pengembalian terverifikasi.
        </p>
    </div>

</div>
@endsection
