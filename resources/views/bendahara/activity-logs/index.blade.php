
@extends('layouts.bendahara')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@section('content')

<style>
    .activity-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .activity-header {
        padding: 25px 28px;
        border-radius: 15px;
        color: white;
        background: linear-gradient(120deg, #172554, #1e40af);
    }

    .activity-header h2 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .activity-header p {
        font-size: 13px;
        color: #dbeafe;
        margin: 0;
    }

    .activity-info {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px 20px;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
    }

    .activity-info i {
        font-size: 22px;
        color: #2563eb;
    }

    .activity-info strong {
        display: block;
        font-size: 13px;
        color: #1e3a8a;
        margin-bottom: 4px;
    }

    .activity-info span {
        font-size: 12px;
        color: #64748b;
    }

    .activity-panel {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 22px;
    }

    .activity-panel h3 {
        font-size: 16px;
        font-weight: 700;
        color: #172554;
        margin: 0 0 20px;
    }

    .activity-table-wrapper {
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .activity-table th {
        padding: 13px 12px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .activity-table td {
        padding: 15px 12px;
        font-size: 12px;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .activity-table tbody tr:hover {
        background: #f8fafc;
    }

    .activity-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 50%;
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 700;
        font-size: 13px;
    }

    .activity-user strong {
        display: block;
        color: #334155;
        font-size: 12px;
    }

    .activity-user small {
        color: #94a3b8;
        font-size: 11px;
    }

    .activity-description {
        max-width: 350px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .activity-time {
        white-space: nowrap;
        color: #64748b;
    }

    .empty-activity {
        padding: 45px 15px;
        text-align: center;
        color: #94a3b8;
    }

    .empty-activity i {
        display: block;
        font-size: 32px;
        margin-bottom: 12px;
    }

    .pagination-wrapper {
        margin-top: 18px;
    }

    @media (max-width: 600px) {
        .activity-panel {
            padding: 15px;
        }

        .activity-header {
            padding: 20px;
        }
    }
</style>

<div class="activity-wrapper">

    <div class="activity-header">
        <h2>Log Aktivitas</h2>
        <p>Riwayat aktivitas dan perubahan data dalam pengelolaan keuangan organisasi.</p>
    </div>

    <div class="activity-info">
        <i class="fas fa-shield-alt"></i>
        <div>
            <strong>Riwayat Aktivitas Organisasi</strong>
            <span>Menampilkan catatan aktivitas pengguna pada organisasi yang sedang aktif.</span>
        </div>
    </div>

    <div class="activity-panel">

        <h3>
            <i class="fas fa-history" style="color:#2563eb;margin-right:7px;"></i>
            Riwayat Aktivitas
        </h3>

        <div class="activity-table-wrapper">
            <table class="activity-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($logs as $index => $log)
                        <tr>
                            <td>{{ $logs->firstItem() + $index }}</td>

                            <td>
                                <div class="activity-user">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($log->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong>{{ $log->user->name ?? 'Pengguna tidak diketahui' }}</strong>
                                        <small>{{ $log->user->email ?? '-' }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="activity-description">
                                    {{ $log->description ?? $log->activity ?? '-' }}
                                </div>
                            </td>

                            <td class="activity-time">
                                {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-activity">
                                    <i class="fas fa-clipboard-list"></i>
                                    <strong>Belum ada aktivitas tercatat.</strong>
                                    <div>Aktivitas pengguna akan ditampilkan di sini jika sudah tersimpan.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $logs->links() }}
        </div>

    </div>

</div>

@endsection
