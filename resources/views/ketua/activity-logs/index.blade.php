
@extends('layouts.ketua')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@push('styles')
<style>
    .activity-page {
        width: 100%;
        color: #243047;
    }

    .activity-page * {
        box-sizing: border-box;
    }

    /* HEADER */

    .activity-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 16px;
        color: white;
        background: linear-gradient(120deg, #173b82, #2563b8);
        margin-bottom: 25px;
    }

    .activity-hero::after {
        content: "◷";
        position: absolute;
        right: 35px;
        top: -40px;
        font-size: 170px;
        font-weight: bold;
        color: rgba(255,255,255,.08);
    }

    .activity-hero-label {
        display: inline-block;
        padding: 6px 11px;
        background: rgba(255,255,255,.13);
        border-radius: 20px;
        font-size: 10px;
        letter-spacing: 1px;
        margin-bottom: 13px;
    }

    .activity-hero h1 {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .activity-hero p {
        color: #dbeafe;
        font-size: 13px;
        line-height: 1.7;
        max-width: 550px;
        margin-bottom: 0;
    }

    /* STATISTIK */

    .activity-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .activity-stat {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(20,40,80,.035);
    }

    .activity-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .activity-stat-label {
        color: #788397;
        font-size: 12px;
        font-weight: 500;
    }

    .activity-stat-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 18px;
    }

    .activity-stat-number {
        font-size: 27px;
        font-weight: 700;
        color: #243047;
        margin-top: 14px;
    }

    .activity-stat-note {
        color: #98a2b3;
        font-size: 11px;
        margin-top: 5px;
    }

    .stat-blue {
        background: #eaf1ff;
        color: #2458a5;
    }

    .stat-green {
        background: #e7f8ef;
        color: #16834c;
    }

    /* PANEL */

    .activity-panel {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(20,40,80,.035);
        overflow: hidden;
    }

    .activity-panel-header {
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .activity-panel-header h2 {
        font-size: 16px;
        font-weight: 700;
        color: #243047;
        margin: 0;
    }

    .activity-panel-header p {
        margin-top: 5px;
        margin-bottom: 0;
        color: #8a94a6;
        font-size: 12px;
    }

    .activity-total {
        background: #edf3ff;
        color: #2458a5;
        padding: 8px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* TABLE */

    .activity-table-wrap {
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .activity-table thead {
        background: #f7f9fc;
    }

    .activity-table th {
        padding: 14px 18px;
        text-align: left;
        color: #7b8799;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    .activity-table td {
        padding: 16px 18px;
        border-top: 1px solid #edf0f5;
        font-size: 12px;
        vertical-align: middle;
        color: #455269;
    }

    .activity-table tbody tr {
        transition: .2s;
    }

    .activity-table tbody tr:hover {
        background: #f8faff;
    }

    /* NOMOR */

    .activity-number {
        width: 29px;
        height: 29px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        background: #edf3ff;
        color: #2458a5;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
    }

    /* WAKTU */

    .activity-time {
        display: flex;
        flex-direction: column;
        gap: 5px;
        white-space: nowrap;
    }

    .activity-time strong {
        color: #455269;
        font-weight: 600;
        font-size: 12px;
    }

    .activity-time small {
        color: #98a2b3;
        font-size: 11px;
    }

    /* PENGGUNA */

    .activity-user {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .activity-user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #eaf1ff;
        color: #2458a5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .activity-user-name {
        color: #344054;
        font-size: 12px;
        font-weight: 600;
    }

    /* BADGE */

    .activity-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .activity-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .badge-add {
        background: #e7f8ef;
        color: #16834c;
    }

    .badge-edit {
        background: #fff5dc;
        color: #b77912;
    }

    .badge-delete {
        background: #fff0ee;
        color: #d04437;
    }

    .badge-login {
        background: #eaf1ff;
        color: #2458a5;
    }

    .badge-logout {
        background: #f1f4f9;
        color: #667085;
    }

    .badge-other {
        background: #edf3ff;
        color: #3267b1;
    }

    /* MODUL */

    .activity-module {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 7px;
        background: #f1f4f9;
        color: #586579;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* DESKRIPSI */

    .activity-description {
        color: #667085;
        font-size: 12px;
        line-height: 1.6;
        max-width: 280px;
        overflow-wrap: anywhere;
    }

    /* DATA KOSONG */

    .activity-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .activity-empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: #edf3ff;
        color: #2458a5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        margin: 0 auto 15px;
    }

    .activity-empty h3 {
        color: #344054;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .activity-empty p {
        max-width: 390px;
        margin: 0 auto;
        color: #8a94a6;
        font-size: 12px;
        line-height: 1.7;
    }

    /* PAGINATION */

    .activity-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf0f5;
    }

    .activity-pagination nav > div:first-child {
        display: none;
    }

    .activity-pagination nav > div:last-child {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    .activity-pagination nav a {
        color: #2458a5 !important;
    }

    .activity-pagination nav span[aria-current="page"] span {
        background: #173b82 !important;
        border-color: #173b82 !important;
        color: white !important;
    }

    @media (max-width: 700px) {
        .activity-hero {
            padding: 23px;
        }

        .activity-hero h1 {
            font-size: 22px;
        }

        .activity-stats {
            grid-template-columns: 1fr;
        }

        .activity-panel-header {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="activity-page">

    {{-- HEADER --}}
    <div class="activity-hero">
        <div class="activity-hero-label">PANEL KETUA ORGANISASI</div>
        <h1>Log Aktivitas</h1>
        <p>
            Pantau seluruh riwayat aktivitas pengguna dalam organisasi.
            Setiap aktivitas tercatat sebagai bentuk transparansi dan
            pengawasan sistem informasi organisasi.
        </p>
    </div>

    {{-- STATISTIK --}}
    <div class="activity-stats">

        <div class="activity-stat">
            <div class="activity-stat-top">
                <span class="activity-stat-label">Total Aktivitas</span>
                <span class="activity-stat-icon stat-blue">
                    <i class="fas fa-history"></i>
                </span>
            </div>

            <div class="activity-stat-number">
                {{ $logs->total() }}
            </div>

            <div class="activity-stat-note">
                Seluruh aktivitas yang tercatat
            </div>
        </div>

        <div class="activity-stat">
            <div class="activity-stat-top">
                <span class="activity-stat-label">Aktivitas Ditampilkan</span>
                <span class="activity-stat-icon stat-green">
                    <i class="fas fa-list-check"></i>
                </span>
            </div>

            <div class="activity-stat-number">
                {{ $logs->count() }}
            </div>

            <div class="activity-stat-note">
                Data pada halaman ini
            </div>
        </div>

    </div>

    {{-- RIWAYAT AKTIVITAS --}}
    <div class="activity-panel">

        <div class="activity-panel-header">
            <div>
                <h2>Riwayat Aktivitas Pengguna</h2>
                <p>Daftar aktivitas yang dilakukan oleh pengguna sistem.</p>
            </div>

            <span class="activity-total">
                <i class="fas fa-database"></i>
                {{ $logs->total() }} Data
            </span>
        </div>

        <div class="activity-table-wrap">
            <table class="activity-table">

                <thead>
                    <tr>
                        <th width="65">No.</th>
                        <th width="150">Waktu</th>
                        <th width="190">Pengguna</th>
                        <th width="130">Aktivitas</th>
                        <th width="130">Modul</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($logs as $log)

                        @php
                            $action = strtolower($log->action ?? '');

                            if (
                                str_contains($action, 'tambah') ||
                                str_contains($action, 'create')
                            ) {
                                $badgeClass = 'badge-add';

                            } elseif (
                                str_contains($action, 'edit') ||
                                str_contains($action, 'update')
                            ) {
                                $badgeClass = 'badge-edit';

                            } elseif (
                                str_contains($action, 'hapus') ||
                                str_contains($action, 'delete')
                            ) {
                                $badgeClass = 'badge-delete';

                            } elseif (str_contains($action, 'login')) {
                                $badgeClass = 'badge-login';

                            } elseif (str_contains($action, 'logout')) {
                                $badgeClass = 'badge-logout';

                            } else {
                                $badgeClass = 'badge-other';
                            }
                        @endphp

                        <tr>
                            <td>
                                <span class="activity-number">
                                    {{ $logs->firstItem() + $loop->index }}
                                </span>
                            </td>

                            <td>
                                <div class="activity-time">
                                    <strong>
                                        {{ $log->created_at
                                            ? $log->created_at->format('d/m/Y')
                                            : '-' }}
                                    </strong>

                                    <small>
                                        <i class="far fa-clock"></i>
                                        {{ $log->created_at
                                            ? $log->created_at->format('H:i')
                                            : '-' }}
                                    </small>
                                </div>
                            </td>

                            <td>
                                <div class="activity-user">
                                    <div class="activity-user-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>

                                    <span class="activity-user-name">
                                        {{ $log->user->name ?? 'Pengguna tidak tersedia' }}
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="activity-badge {{ $badgeClass }}">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td>
                                <span class="activity-module">
                                    {{ $log->module ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="activity-description">
                                    {{ $log->description ?? '-' }}
                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="activity-empty">
                                    <div class="activity-empty-icon">
                                        <i class="fas fa-history"></i>
                                    </div>

                                    <h3>Belum Ada Aktivitas</h3>

                                    <p>
                                        Belum terdapat riwayat aktivitas pengguna
                                        yang tercatat dalam sistem.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($logs->hasPages())
            <div class="activity-pagination">
                {{ $logs->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
