
@extends('layouts.bendahara')

@section('title', 'Dashboard Bendahara')
@section('page-title', 'Dashboard Bendahara')

@section('content')

@php
    $namaPengguna = auth()->user()->name ?? 'Bendahara';
    $namaOrganisasi = session('active_organization_name', 'Organisasi Aktif');

    $formatRupiah = function ($angka) {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    };

    $statusPengajuan = [
        'pending' => 'Menunggu Persetujuan Ketua',
        'approved' => 'Disetujui',
        'revision' => 'Perlu Revisi',
        'rejected' => 'Ditolak',
    ];

    $classStatus = [
        'pending' => 'bd-status-wait',
        'approved' => 'bd-status-approved',
        'revision' => 'bd-status-revision',
        'rejected' => 'bd-status-rejected',
    ];
@endphp


<style>
    .bendahara-dashboard {
        color: #243247;
        font-family: 'Segoe UI', Arial, sans-serif;
        width: 100%;
    }

    .bd-welcome {
        position: relative;
        overflow: hidden;
        background: linear-gradient(115deg, #173b82, #2861b5);
        color: white;
        padding: 30px 32px;
        border-radius: 17px;
        margin-bottom: 27px;
        box-shadow: 0 8px 22px rgba(23,59,130,.12);
    }

    .bd-welcome::after {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        right: -55px;
        top: -95px;
        border: 35px solid rgba(255,255,255,.07);
        border-radius: 50%;
    }

    .bd-welcome h2 {
        font-size: 23px;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .bd-welcome p {
        color: #dbeafe;
        font-size: 13px;
        line-height: 1.8;
        max-width: 650px;
    }

    .bd-welcome-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 30px;
        background: rgba(255,255,255,.13);
        font-size: 11px;
        margin-bottom: 14px;
    }

    .bd-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }

    .bd-section-heading h3 {
        font-size: 16px;
        font-weight: 700;
        color: #243247;
    }

    .bd-section-heading p {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
    }

    /* RINGKASAN KEUANGAN */
    .bd-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .bd-stat-card {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        padding: 20px;
        transition: .2s ease;
        min-width: 0;
    }

    .bd-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(31,55,90,.07);
    }

    .bd-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 19px;
    }

    .bd-stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .bd-icon-blue {
        color: #2455a6;
        background: #edf3ff;
    }

    .bd-icon-green {
        color: #159568;
        background: #e8f8f1;
    }

    .bd-icon-red {
        color: #dc5555;
        background: #fff0f0;
    }

    .bd-icon-orange {
        color: #d58b18;
        background: #fff6e5;
    }

    .bd-stat-caption {
        font-size: 12px;
        color: #8491a8;
        margin-bottom: 7px;
    }

    .bd-stat-value {
        font-size: 21px;
        font-weight: 750;
        color: #172554;
        overflow-wrap: anywhere;
    }

    .bd-stat-note {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 8px;
    }

    /* SUSUNAN PANEL UTAMA */
    .bd-main-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        width: 100%;
    }

    /* Transaksi dan Pengajuan Dana */
    .bd-main-grid > section:first-child {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        align-items: start;
        min-width: 0;
    }

    /* Ringkasan, Status, dan Akses Cepat */
    .bd-main-grid > section:last-child {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        align-items: start;
        min-width: 0;
    }

    .bd-panel {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 0;
        min-width: 0;
        height: 100%;
    }

    .bd-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .bd-panel-header h3 {
        font-size: 15px;
        color: #243247;
        font-weight: 700;
    }

    .bd-panel-header p {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 5px;
        line-height: 1.6;
    }

    .bd-link {
        text-decoration: none;
        color: #2455a6;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .bd-link:hover {
        color: #173b82;
    }

    /* TRANSAKSI */
    .bd-transaction {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 15px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .bd-transaction:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .bd-transaction-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .bd-transaction-icon {
        width: 39px;
        height: 39px;
        min-width: 39px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 11px;
        font-size: 16px;
    }

    .bd-transaction-info {
        min-width: 0;
    }

    .bd-transaction-info h4 {
        font-size: 12px;
        color: #334155;
        margin-bottom: 5px;
        overflow-wrap: anywhere;
    }

    .bd-transaction-info p {
        font-size: 10px;
        color: #94a3b8;
    }

    .bd-amount {
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .bd-income {
        color: #159568;
    }

    .bd-expense {
        color: #dc5555;
    }

    /* PENGAJUAN */
    .bd-request {
        padding: 15px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .bd-request:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .bd-request-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }

    .bd-request h4 {
        font-size: 12px;
        color: #334155;
        margin-bottom: 5px;
    }

    .bd-request p {
        font-size: 10px;
        color: #94a3b8;
    }

    .bd-request-amount {
        font-size: 12px;
        font-weight: 700;
        color: #243247;
        white-space: nowrap;
    }

    .bd-status {
        display: inline-block;
        font-size: 10px;
        padding: 5px 9px;
        border-radius: 20px;
        margin-top: 9px;
        font-weight: 600;
    }

    .bd-status-wait {
        color: #a66b0b;
        background: #fff5df;
    }

    .bd-status-approved {
        color: #13845e;
        background: #e6f7ef;
    }

    .bd-status-revision {
        color: #2455a6;
        background: #edf3ff;
    }

    .bd-status-rejected {
        color: #c24141;
        background: #fff0f0;
    }

    /* RINGKASAN DANA */
    .bd-summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 15px 0;
        border-bottom: 1px solid #edf0f5;
    }

    .bd-summary-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .bd-summary-left {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .bd-summary-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        background: #edf3ff;
        color: #2455a6;
        font-size: 15px;
    }

    .bd-summary-left strong {
        display: block;
        font-size: 11px;
        color: #334155;
        margin-bottom: 4px;
    }

    .bd-summary-left small {
        font-size: 10px;
        color: #94a3b8;
    }

    .bd-summary-value {
        font-size: 12px;
        font-weight: 700;
        color: #243247;
        text-align: right;
        overflow-wrap: anywhere;
    }

    /* AKSES CEPAT */
    .bd-quick-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 11px;
    }

    .bd-action {
        text-decoration: none;
        color: #2455a6;
        background: #f6f8fc;
        border: 1px solid #edf0f6;
        border-radius: 11px;
        padding: 16px 10px;
        text-align: center;
        transition: .2s ease;
        display: block;
    }

    .bd-action:hover {
        background: #edf3ff;
        border-color: #d7e4fc;
        transform: translateY(-2px);
    }

    .bd-action-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 9px;
        background: #e8efff;
        border-radius: 10px;
        font-size: 17px;
    }

    .bd-action span:last-child {
        display: block;
        font-size: 11px;
        font-weight: 600;
    }

    /* PENGINGAT */
    .bd-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 15px 17px;
        background: #f1f6ff;
        border: 1px solid #e1eafe;
        border-radius: 11px;
        margin-top: 0;
        grid-column: 1 / -1;
    }

    .bd-note-icon {
        color: #2455a6;
        font-size: 17px;
    }

    .bd-note p {
        font-size: 11px;
        line-height: 1.7;
        color: #53647c;
    }

    .bd-empty {
        padding: 22px 10px;
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
    }

    /* LAPTOP DAN TABLET */
    @media(max-width: 1150px) {
        .bd-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bd-main-grid > section:first-child {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bd-main-grid > section:last-child {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .bd-main-grid > section:last-child .bd-note {
            grid-column: 1 / -1;
        }
    }

    /* TABLET KECIL DAN HP */
    @media(max-width: 750px) {
        .bd-main-grid > section:first-child,
        .bd-main-grid > section:last-child {
            grid-template-columns: 1fr;
        }

        .bd-main-grid > section:last-child .bd-note {
            grid-column: auto;
        }

        .bd-panel {
            height: auto;
        }
    }

    @media(max-width: 600px) {
        .bd-welcome {
            padding: 23px 20px;
        }

        .bd-welcome h2 {
            font-size: 19px;
        }

        .bd-stats {
            gap: 10px;
        }

        .bd-stat-card {
            padding: 15px;
        }

        .bd-stat-value {
            font-size: 17px;
        }

        .bd-panel {
            padding: 17px;
        }

        .bd-transaction {
            align-items: flex-start;
        }

        .bd-amount {
            font-size: 11px;
        }
    }

    @media(max-width: 380px) {
        .bd-stats {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="bendahara-dashboard">

    {{-- Sambutan --}}
    <section class="bd-welcome">
        <div class="bd-welcome-label">
            <span>●</span> PANEL BENDAHARA
        </div>

        <h2>Selamat Datang, {{ $namaPengguna }}!</h2>

        <p>
            Kelola dan pantau kondisi keuangan {{ $namaOrganisasi }}
            melalui satu halaman. Pastikan setiap pemasukan,
            pengeluaran, pencairan, dan realisasi anggaran
            tercatat dengan baik.
        </p>
    </section>

    {{-- Ringkasan Keuangan --}}
    <div class="bd-section-heading">
        <div>
            <h3>Ringkasan Keuangan</h3>
            <p>Gambaran umum kondisi keuangan organisasi</p>
        </div>
    </div>

    <section class="bd-stats">

        <div class="bd-stat-card">
            <div class="bd-stat-top">
                <div class="bd-stat-icon bd-icon-blue"><i class="fas fa-money-bill-wave"></i></div>
            </div>
            <p class="bd-stat-caption">Total Saldo Kas</p>
            <h3 class="bd-stat-value">{{ $formatRupiah($saldoKas) }}</h3>
            <p class="bd-stat-note">Pemasukan dikurangi pengeluaran</p>
        </div>

        <div class="bd-stat-card">
            <div class="bd-stat-top">
                <div class="bd-stat-icon bd-icon-green"><i class="fas fa-arrow-trend-up"></i></div>
            </div>
            <p class="bd-stat-caption">Total Pemasukan</p>
            <h3 class="bd-stat-value">{{ $formatRupiah($totalPemasukan) }}</h3>
            <p class="bd-stat-note">Akumulasi seluruh transaksi masuk</p>
        </div>

        <div class="bd-stat-card">
            <div class="bd-stat-top">
                <div class="bd-stat-icon bd-icon-red"><i class="fas fa-arrow-trend-down"></i></div>
            </div>
            <p class="bd-stat-caption">Total Pengeluaran</p>
            <h3 class="bd-stat-value">{{ $formatRupiah($totalPengeluaran) }}</h3>
            <p class="bd-stat-note">Akumulasi seluruh transaksi keluar</p>
        </div>

        <div class="bd-stat-card">
            <div class="bd-stat-top">
                <div class="bd-stat-icon bd-icon-orange"><i class="fas fa-hourglass-half"></i></div>
            </div>
            <p class="bd-stat-caption">Menunggu Persetujuan</p>
            <h3 class="bd-stat-value">{{ $pengajuanPending }} Pengajuan</h3>
            <p class="bd-stat-note">Pengajuan dengan status pending</p>
        </div>

    </section>

    <div class="bd-main-grid">

        {{-- Kolom Kiri --}}
        <section>

            {{-- Transaksi Terbaru --}}
            <div class="bd-panel">
                <div class="bd-panel-header">
                    <div>
                        <h3>Transaksi Terbaru</h3>
                        <p>Aktivitas pemasukan dan pengeluaran kas</p>
                    </div>
                    <span class="bd-link">5 Transaksi Terakhir</span>
                </div>

                @forelse($transaksiTerbaru as $transaksi)
                    <div class="bd-transaction">
                        <div class="bd-transaction-left">
                            <div class="bd-transaction-icon {{ $transaksi->type === 'income' ? 'bd-icon-green' : 'bd-icon-red' }}">
                                <i class="fas {{ $transaksi->type === 'income' ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }}"></i>
                            </div>

                            <div class="bd-transaction-info">
                                <h4>{{ $transaksi->description }}</h4>
                                <p>
                                    {{ $transaksi->transaction_date ? $transaksi->transaction_date->format('d/m/Y') : '-' }}
                                    ·
                                    {{ $transaksi->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                                </p>
                            </div>
                        </div>

                        <span class="bd-amount {{ $transaksi->type === 'income' ? 'bd-income' : 'bd-expense' }}">
                            {{ $transaksi->type === 'income' ? '+' : '-' }}{{ $formatRupiah($transaksi->amount) }}
                        </span>
                    </div>
                @empty
                    <div class="bd-empty">
                        Belum ada transaksi keuangan untuk organisasi ini.
                    </div>
                @endforelse
            </div>

            {{-- Pengajuan Dana --}}
            <div class="bd-panel">
                <div class="bd-panel-header">
                    <div>
                        <h3>Pengajuan Dana Terbaru</h3>
                        <p>Pantau status pengajuan dana organisasi</p>
                    </div>

                    <a href="{{ route('bendahara.budget-requests.index') }}" class="bd-link">
                        Lihat Semua <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                @forelse($pengajuanTerbaru as $pengajuan)
                    <div class="bd-request">
                        <div class="bd-request-top">
                            <div>
                                <h4>{{ $pengajuan->title }}</h4>
                                <p>
                                    {{ $pengajuan->division->name ?? 'Divisi tidak tersedia' }}
                                    ·
                                    {{ $pengajuan->user->name ?? 'Pengguna tidak tersedia' }}
                                </p>
                            </div>

                            <span class="bd-request-amount">
                                {{ $formatRupiah($pengajuan->requested_amount) }}
                            </span>
                        </div>

                        <span class="bd-status {{ $classStatus[$pengajuan->status] ?? 'bd-status-wait' }}">
                            {{ $statusPengajuan[$pengajuan->status] ?? ucfirst($pengajuan->status) }}
                        </span>
                    </div>
                @empty
                    <div class="bd-empty">
                        Belum ada pengajuan dana untuk organisasi ini.
                    </div>
                @endforelse
            </div>

        </section>

        {{-- Kolom Kanan --}}
        <section>

            {{-- Ringkasan Pencairan dan Realisasi --}}
            <div class="bd-panel">
                <div class="bd-panel-header">
                    <div>
                        <h3>Ringkasan Pengelolaan Dana</h3>
                        <p>Informasi pencairan, realisasi, dan pengembalian</p>
                    </div>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-credit-card"></i></div>
                        <div>
                            <strong>Total Pencairan Dana</strong>
                            <small>{{ $jumlahPencairan }} kali pencairan</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">
                        {{ $formatRupiah($totalPencairan) }}
                    </span>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-receipt"></i></div>
                        <div>
                            <strong>Realisasi Terverifikasi</strong>
                            <small>{{ $realisasiPending }} menunggu verifikasi</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">
                        {{ $formatRupiah($totalRealisasi) }}
                    </span>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-rotate-left"></i></div>
                        <div>
                            <strong>Pengembalian Dana</strong>
                            <small>{{ $pengembalianPending }} menunggu verifikasi</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">
                        {{ $formatRupiah($totalPengembalian) }}
                    </span>
                </div>
            </div>

            {{-- Status Pengajuan --}}
            <div class="bd-panel">
                <div class="bd-panel-header">
                    <div>
                        <h3>Status Pengajuan Dana</h3>
                        <p>Rekapitulasi seluruh pengajuan organisasi</p>
                    </div>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-clipboard-list"></i></div>
                        <div>
                            <strong>Total Pengajuan</strong>
                            <small>Seluruh pengajuan dana</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">{{ $totalPengajuan }}</span>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-hourglass-half"></i></div>
                        <div>
                            <strong>Menunggu Persetujuan</strong>
                            <small>Status pending</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">{{ $pengajuanPending }}</span>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-check"></i></div>
                        <div>
                            <strong>Disetujui</strong>
                            <small>Status approved</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">{{ $pengajuanApproved }}</span>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-rotate"></i></div>
                        <div>
                            <strong>Perlu Revisi</strong>
                            <small>Status revision</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">{{ $pengajuanRevision }}</span>
                </div>

                <div class="bd-summary-item">
                    <div class="bd-summary-left">
                        <div class="bd-summary-icon"><i class="fas fa-xmark"></i></div>
                        <div>
                            <strong>Ditolak</strong>
                            <small>Status rejected</small>
                        </div>
                    </div>
                    <span class="bd-summary-value">{{ $pengajuanRejected }}</span>
                </div>
            </div>

            {{-- Akses Cepat --}}
            <div class="bd-panel">
                <div class="bd-panel-header">
                    <div>
                        <h3>Akses Cepat</h3>
                        <p>Fitur yang sering digunakan Bendahara</p>
                    </div>
                </div>

                <div class="bd-quick-grid">
                    <a href="{{ route('bendahara.budget-requests.index') }}" class="bd-action">
                        <span class="bd-action-icon"><i class="fas fa-clipboard-list"></i></span>
                        <span>Pengajuan Dana</span>
                    </a>

                    <div class="bd-action">
                        <span class="bd-action-icon"><i class="fas fa-money-bill-wave"></i></span>
                        <span>Kas Organisasi</span>
                    </div>

                    <div class="bd-action">
                        <span class="bd-action-icon"><i class="fas fa-credit-card"></i></span>
                        <span>Pencairan Dana</span>
                    </div>

                    <div class="bd-action">
                        <span class="bd-action-icon"><i class="fas fa-chart-pie"></i></span>
                        <span>Laporan Keuangan</span>
                    </div>
                </div>
            </div>

            {{-- Pengingat --}}
            <div class="bd-note">
                <span class="bd-note-icon">ⓘ</span>
                <p>
                    Pastikan setiap transaksi memiliki bukti pendukung
                    dan seluruh realisasi anggaran dicatat agar laporan
                    keuangan organisasi tetap transparan dan akuntabel.
                </p>
            </div>

        </section>

    </div>

</div>

@endsection
