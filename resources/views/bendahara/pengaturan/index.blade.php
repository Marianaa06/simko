
@extends('layouts.bendahara')

@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan')

@section('content')

<style>
    .setting-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .setting-header {
        padding: 25px 28px;
        border-radius: 15px;
        color: white;
        background: linear-gradient(120deg, #172554, #1e40af);
    }

    .setting-header h2 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .setting-header p {
        color: #dbeafe;
        font-size: 13px;
        margin: 0;
    }

    .setting-notice {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 16px 20px;
        border-radius: 12px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
    }

    .setting-notice i {
        font-size: 22px;
        color: #2563eb;
    }

    .setting-notice strong {
        display: block;
        font-size: 13px;
        color: #1e3a8a;
        margin-bottom: 4px;
    }

    .setting-notice span {
        font-size: 12px;
        color: #64748b;
    }

    .setting-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 22px;
    }

    .setting-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 17px;
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
    }

    .setting-card-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 17px;
    }

    .setting-card-header h3 {
        margin: 0 0 4px;
        font-size: 15px;
        font-weight: 700;
        color: #172554;
    }

    .setting-card-header p {
        margin: 0;
        font-size: 12px;
        color: #94a3b8;
    }

    .setting-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .setting-item label {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 7px;
    }

    .setting-value {
        min-height: 43px;
        padding: 11px 13px;
        display: flex;
        align-items: center;
        gap: 9px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #f8fafc;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .setting-value i {
        color: #64748b;
    }

    .organization-logo {
        width: 75px;
        height: 75px;
        object-fit: contain;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        padding: 5px;
        background: white;
    }

    .no-data {
        padding: 25px;
        border-radius: 10px;
        background: #f8fafc;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    @media (max-width: 650px) {
        .setting-grid {
            grid-template-columns: 1fr;
        }

        .setting-card {
            padding: 16px;
        }
    }
</style>

<div class="setting-wrapper">

    <div class="setting-header">
        <h2>Pengaturan Bendahara</h2>
        <p>Informasi organisasi dan konfigurasi keuangan yang digunakan dalam pengelolaan SIMKO.</p>
    </div>

    <div class="setting-notice">
        <i class="fas fa-circle-info"></i>
        <div>
            <strong>Informasi hanya dapat dilihat</strong>
            <span>Perubahan identitas organisasi dan tahun anggaran dikelola melalui menu Pengaturan Organisasi oleh Ketua.</span>
        </div>
    </div>

    @if($pengaturan)

        <div class="setting-card">

            <div class="setting-card-header">
                <div class="setting-card-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div>
                    <h3>Identitas Organisasi</h3>
                    <p>Informasi umum organisasi yang terdaftar.</p>
                </div>
            </div>

            <div style="display:flex;align-items:center;gap:18px;margin-bottom:22px;">
                @if($pengaturan->logo)
                    <img
                        src="{{ asset('storage/' . $pengaturan->logo) }}"
                        alt="Logo Organisasi"
                        class="organization-logo"
                    >
                @else
                    <div class="organization-logo" style="display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                        <i class="fas fa-image fa-2x"></i>
                    </div>
                @endif

                <div>
                    <div style="font-size:17px;font-weight:700;color:#172554;">
                        {{ $pengaturan->nama_organisasi }}
                    </div>
                    <div style="font-size:12px;color:#94a3b8;margin-top:5px;">
                        {{ $pengaturan->periode_kepengurusan ?? 'Periode belum diatur' }}
                    </div>
                </div>
            </div>

            <div class="setting-grid">

                <div class="setting-item">
                    <label>Fakultas</label>
                    <div class="setting-value">
                        {{ $pengaturan->fakultas ?: '-' }}
                    </div>
                </div>

                <div class="setting-item">
                    <label>Program Studi</label>
                    <div class="setting-value">
                        {{ $pengaturan->program_studi ?: '-' }}
                    </div>
                </div>

                <div class="setting-item">
                    <label>Perguruan Tinggi</label>
                    <div class="setting-value">
                        {{ $pengaturan->perguruan_tinggi ?: '-' }}
                    </div>
                </div>

                <div class="setting-item">
                    <label>Periode Kepengurusan</label>
                    <div class="setting-value">
                        {{ $pengaturan->periode_kepengurusan ?: '-' }}
                    </div>
                </div>

            </div>

        </div>

        <div class="setting-card">

            <div class="setting-card-header">
                <div class="setting-card-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <h3>Informasi Keuangan</h3>
                    <p>Konfigurasi keuangan yang digunakan organisasi.</p>
                </div>
            </div>

            <div class="setting-grid">

                <div class="setting-item">
                    <label>Mata Uang</label>
                    <div class="setting-value">
                        <i class="fas fa-money-bill-wave"></i>
                        {{ $pengaturan->mata_uang ?: '-' }}
                    </div>
                </div>

                <div class="setting-item">
                    <label>Tahun Anggaran</label>
                    <div class="setting-value">
                        <i class="fas fa-calendar"></i>
                        {{ $pengaturan->tahun_anggaran ?: '-' }}
                    </div>
                </div>

            </div>

        </div>

        <div class="setting-card">

            <div class="setting-card-header">
                <div class="setting-card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h3>Informasi Pengurus</h3>
                    <p>Susunan pengurus yang tercatat dalam organisasi.</p>
                </div>
            </div>

            <div class="setting-grid">

                <div class="setting-item">
                    <label>Ketua</label>
                    <div class="setting-value">
                        <i class="fas fa-user"></i>
                        {{ $pengaturan->nama_ketua ?: '-' }}
                    </div>
                </div>

                <div class="setting-item">
                    <label>Sekretaris</label>
                    <div class="setting-value">
                        <i class="fas fa-user"></i>
                        {{ $pengaturan->nama_sekretaris ?: '-' }}
                    </div>
                </div>

                <div class="setting-item">
                    <label>Bendahara</label>
                    <div class="setting-value">
                        <i class="fas fa-user"></i>
                        {{ $pengaturan->nama_bendahara ?: '-' }}
                    </div>
                </div>

            </div>

        </div>

        <div class="setting-card">

            <div class="setting-card-header">
                <div class="setting-card-icon">
                    <i class="fas fa-align-left"></i>
                </div>
                <div>
                    <h3>Deskripsi Organisasi</h3>
                    <p>Keterangan tambahan mengenai organisasi.</p>
                </div>
            </div>

            <div class="setting-value" style="min-height:80px;align-items:flex-start;line-height:1.7;">
                {{ $pengaturan->deskripsi ?: 'Belum ada deskripsi organisasi.' }}
            </div>

        </div>

    @else

        <div class="setting-card">
            <div class="no-data">
                <i class="fas fa-circle-exclamation" style="font-size:25px;margin-bottom:12px;"></i>
                <div style="font-weight:700;margin-bottom:5px;">Pengaturan organisasi belum tersedia.</div>
                <div>Silakan hubungi Ketua untuk melengkapi informasi organisasi.</div>
            </div>
        </div>

    @endif

</div>

@endsection
