
@extends('layouts.anggota')

@section('title', 'Dashboard Anggota | SIMKO')
@section('page-title', 'Dashboard Anggota')
@section('page-description', 'Ringkasan aktivitas dan pengajuan dana kamu')

@section('content')

<style>
    .welcome {
        background: linear-gradient(110deg, #173b82, #2861b5);
        color: white;
        border-radius: 17px;
        padding: 28px 32px;
        margin-bottom: 27px;
    }

    .welcome h2 {
        font-size: 23px;
        margin-bottom: 9px;
    }

    .welcome p {
        color: #dbeafe;
        font-size: 14px;
        line-height: 1.7;
    }

    .section-title {
        font-size: 17px;
        margin-bottom: 16px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 17px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 14px;
        border: 1px solid #e8edf5;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #edf2ff;
        font-size: 18px;
        color: #2455a6;
        margin-bottom: 17px;
    }

    .stat-card p {
        color: #8491a8;
        font-size: 12px;
    }

    .stat-card h3 {
        font-size: 21px;
        margin-top: 7px;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
    }

    .panel {
        background: white;
        border: 1px solid #e8edf5;
        border-radius: 14px;
        padding: 23px;
        margin-bottom: 20px;
        min-width: 0;
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .panel-header h3 {
        font-size: 16px;
    }

    .panel-header a {
        color: #2455a6;
        font-size: 12px;
        text-decoration: none;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 500px;
    }

    th, td {
        text-align: left;
        padding: 13px 8px;
        border-bottom: 1px solid #edf0f5;
    }

    th {
        color: #8491a8;
        font-weight: 600;
    }

    .status {
        display: inline-block;
        font-size: 10px;
        padding: 6px 9px;
        border-radius: 20px;
        background: #fff4dc;
        color: #b77913;
        white-space: nowrap;
    }

    .status.approved {
        background: #e1f6e9;
        color: #18743a;
    }

    .status.revision {
        background: #e8efff;
        color: #315da8;
    }

    .status.rejected {
        background: #fee2e2;
        color: #b91c1c;
    }

    .action {
        display: block;
        padding: 16px 12px;
        background: #f5f7fc;
        border-radius: 11px;
        margin-bottom: 11px;
        color: #173b82;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .action.primary {
        background: #173b82;
        color: white;
        text-align: center;
    }

    .action:hover {
        background: #e8efff;
    }

    .action.primary:hover {
        background: #2455a6;
    }

    .action span {
        margin-right: 8px;
    }

    .notice {
        background: #fff8e8;
        padding: 14px;
        border-radius: 8px;
        color: #87611b;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 15px;
    }

    .empty-state {
        text-align: center;
        padding: 30px 15px;
        color: #8491a8;
        font-size: 13px;
    }

    .empty-state i {
        display: block;
        font-size: 30px;
        margin-bottom: 12px;
        color: #b8c5d9;
    }

    @media(max-width: 1100px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width: 800px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 500px) {
        .stats {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-card h3 {
            font-size: 17px;
        }

        .welcome {
            padding: 22px;
        }
    }
</style>

<section class="welcome">
    <h2>Selamat Datang, {{ auth()->user()->name }}! <i class="fas fa-hand"></i></h2>
    <p>
        Kelola pengajuan dana, pantau status persetujuan,
        dan kirim laporan realisasi kegiatan organisasi.
    </p>
</section>

<h3 class="section-title">Ringkasan Pengajuan Saya</h3>

<section class="stats">

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-file-lines"></i>
        </div>
        <p>Total Pengajuan</p>
        <h3>{{ $totalPengajuan }} Pengajuan</h3>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-clock"></i>
        </div>
        <p>Menunggu Persetujuan</p>
        <h3>{{ $menunggu }} Pengajuan</h3>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-circle-check"></i>
        </div>
        <p>Pengajuan Disetujui</p>
        <h3>{{ $disetujui }} Pengajuan</h3>
    </div>

</section>

<div class="content-grid">

    <section class="panel">

        <div class="panel-header">
            <h3>Riwayat Pengajuan Dana</h3>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Kegiatan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayatPengajuan as $item)
                        <tr>
                            <td>{{ $item->request_number }}</td>
                            <td>{{ $item->title }}</td>
                            <td>
                                Rp{{ number_format((float) $item->requested_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($item->status === 'approved')
                                    <span class="status approved">Disetujui</span>
                                @elseif($item->status === 'revision')
                                    <span class="status revision">Revisi</span>
                                @elseif($item->status === 'rejected')
                                    <span class="status rejected">Ditolak</span>
                                @else
                                    <span class="status">Menunggu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="fas fa-folder-open"></i>
                                    Belum ada pengajuan dana.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="notice">
            Periksa status pengajuan secara berkala. Jika diminta revisi,
            perbarui rincian pengajuan sebelum mengirimkannya kembali.
        </div>

    </section>

    <section class="panel">

        <div class="panel-header">
            <h3>Akses Cepat</h3>
        </div>

        <a href="#" class="action primary">
            <span><i class="fas fa-plus"></i></span> Ajukan Dana Baru
        </a>

        <a href="#" class="action">
            <span><i class="fas fa-file-lines"></i></span> Lihat Semua Pengajuan
        </a>

        <a href="#" class="action">
            <span><i class="fas fa-file-invoice"></i></span> Lihat Laporan Realisasi
        </a>

        <a href="#" class="action">
            <span><i class="fas fa-bell"></i></span> Lihat Notifikasi
        </a>

        <div class="notice">
            <strong>Pengingat:</strong>
            Setiap kegiatan yang telah menerima dana wajib menyertakan
            laporan realisasi dan bukti transaksi.
        </div>

    </section>

</div>

@endsection
