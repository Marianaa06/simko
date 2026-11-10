@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@push('styles')
<style>
    .dashboard-page {
        color: #172554;
    }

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
        grid-template-columns: repeat(4, 1fr);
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
        font-size: 20px;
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

    .dashboard-panel {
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

    .dashboard-table-wrapper {
        overflow-x: auto;
    }

    .dashboard-page table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .dashboard-page th,
    .dashboard-page td {
        text-align: left;
        padding: 13px 8px;
        border-bottom: 1px solid #edf0f5;
    }

    .dashboard-page th {
        color: #8491a8;
        font-weight: 600;
    }

    .status {
        display: inline-block;
        font-size: 10px;
        padding: 6px 9px;
        border-radius: 20px;
        background: #e1f6e9;
        color: #18743a;
    }

    .status.inactive {
        background: #fee2e2;
        color: #b42318;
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

    .action:hover {
        background: #e8efff;
    }

    .action.primary {
        background: #173b82;
        color: white;
        text-align: center;
    }

    .action.primary:hover {
        background: #2455a6;
    }

    .action span {
        margin-right: 8px;
        font-size: 17px;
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
@endpush

@section('content')
<div class="dashboard-page">

    <section class="welcome">
        <h2>Selamat Datang di SIMKO! <i class="fas fa-hand"></i></h2>
        <p>
            Kelola data organisasi, anggota, divisi, dan konfigurasi
            anggaran secara tertib dan aman.
        </p>
    </section>

    <h3 class="section-title">Ringkasan Organisasi</h3>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-building"></i></div>
            <p>Total Organisasi</p>
            <h3>{{ $totalOrganizations }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <p>Total Anggota</p>
            <h3>{{ $totalMembers }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-landmark"></i></div>
            <p>Total Divisi</p>
            <h3>{{ $totalDivisions }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-calendar-days"></i></div>
            <p>Tahun Berjalan</p>
            <h3>{{ now()->year }}</h3>
        </div>
    </section>

    <div class="content-grid">

        <section class="dashboard-panel">
            <div class="panel-header">
                <h3>Data Divisi Organisasi</h3>
            </div>

            <div class="dashboard-table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Divisi</th>
                            <th>Organisasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($divisions as $division)
                        <tr>
                            <td>{{ $division->name }}</td>
                            <td>{{ $organization?->name ?? '-' }}</td>
                            <td>
                                @if ($division->is_active)
                                <span class="status">Aktif</span>
                                @else
                                <span class="status inactive">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" style="text-align:center;">
                                Belum ada data divisi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="dashboard-panel">
            <div class="panel-header">
                <h3>Akses Cepat</h3>
            </div>

            <a href="{{ route('admin.members.create') }}" class="action primary">
                <i class="fas fa-plus"></i> Tambah Anggota
            </a>

            @if(auth()->user()->isSystemAdmin())
            <a href="{{ route('admin.organizations.index') }}" class="action">
                <span><i class="fas fa-building"></i></span> Kelola Organisasi
            </a>
            @endif

            <a href="{{ route('admin.divisions.index') }}" class="action">
                <span><i class="fas fa-landmark"></i></span> Kelola Divisi
            </a>

            <a href="{{ route('admin.budget-periods.index') }}" class="action">
                <span><i class="fas fa-calendar-days"></i></span> Atur Periode Anggaran
            </a>

            <a href="{{ route('admin.activity-logs.index') }}" class="action">
                <span><i class="fas fa-scroll"></i></span> Lihat Audit Log
            </a>

            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.accounts.index') }}" class="action">
                <span><i class="fas fa-user-shield"></i></span> Kelola Semua Akun
            </a>
            @endif

            <div class="notice">
                <strong>Keamanan:</strong>
                Hak akses setiap anggota harus diperiksa oleh server sesuai perannya dalam organisasi.
            </div>

            <div class="notice">
                <strong>Keamanan:</strong>
                Hak akses setiap anggota harus diperiksa oleh server
                sesuai perannya dalam organisasi.
            </div>
        </section>

    </div>
</div>
@endsection