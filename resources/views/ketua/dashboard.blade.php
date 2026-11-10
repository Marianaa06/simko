
@extends('layouts.ketua')

@section('title', 'Dashboard Ketua')
@section('page-title', 'Dashboard Ketua')

@section('content')

<style>
.ketua-dashboard { color:#243247; }
.welcome-card {
    background:linear-gradient(135deg,#173b82,#2455a4);
    color:white;border-radius:14px;padding:28px 30px;
    margin-bottom:24px;box-shadow:0 8px 20px rgba(23,59,130,.15);
}
.welcome-card h1 {font-size:24px;margin-bottom:8px;}
.welcome-card p {font-size:13px;color:#dbeafe;line-height:1.6;}
.stats-grid {
    display:grid;grid-template-columns:repeat(4,1fr);
    gap:18px;margin-bottom:24px;
}
.stat-card {
    background:white;border:1px solid #e5e7eb;
    border-radius:12px;padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,.04);
}
.stat-header {
    display:flex;align-items:center;justify-content:space-between;
    margin-bottom:14px;
}
.stat-title {font-size:12px;color:#6b7280;font-weight:600;}
.stat-icon {
    width:36px;height:36px;display:grid;place-items:center;
    border-radius:9px;background:#eff6ff;font-size:17px;
}
.stat-value {font-size:23px;font-weight:700;color:#173b82;}
.stat-description {margin-top:6px;font-size:11px;color:#9ca3af;}
.dashboard-grid {
    display:grid;grid-template-columns:1.5fr 1fr;
    gap:20px;margin-bottom:24px;
}
.k-card {
    background:white;border:1px solid #e5e7eb;
    border-radius:12px;box-shadow:0 3px 10px rgba(0,0,0,.04);
    overflow:hidden;margin-bottom:20px;min-width:0;
}
.k-card-header {
    padding:18px 20px;border-bottom:1px solid #f0f0f0;
    display:flex;justify-content:space-between;align-items:center;
    gap:10px;
}
.k-card-title {font-size:14px;font-weight:700;color:#173b82;}
.k-card-link {font-size:11px;color:#173b82;text-decoration:none;font-weight:600;}
.k-card-link:hover {text-decoration:underline;}
.k-card-body {padding:20px;}
.request-item {padding:15px 0;border-bottom:1px solid #f1f5f9;}
.request-item:first-child {padding-top:0;}
.request-item:last-child {border-bottom:none;padding-bottom:0;}
.request-top {
    display:flex;align-items:center;justify-content:space-between;
    gap:15px;margin-bottom:7px;
}
.request-title {font-size:13px;font-weight:700;color:#111827;}
.request-number {font-size:10px;color:#9ca3af;margin-top:3px;}
.request-amount {font-size:13px;font-weight:700;color:#173b82;white-space:nowrap;}
.request-info {font-size:11px;color:#6b7280;margin-bottom:10px;}
.request-actions {display:flex;gap:7px;flex-wrap:wrap;}
.k-btn {
    display:inline-block;border:none;border-radius:6px;
    padding:8px 12px;font-size:11px;font-weight:600;
    text-decoration:none;cursor:pointer;
}
.k-btn-detail {background:#eff6ff;color:#173b82;}
.k-btn-approve {background:#dcfce7;color:#166534;}
.k-btn-revise {background:#fef3c7;color:#92400e;}
.k-btn-reject {background:#fee2e2;color:#991b1b;}
.empty-state {text-align:center;padding:30px 15px;color:#94a3b8;}
.empty-state div {font-size:30px;margin-bottom:10px;}
.empty-state p {font-size:12px;line-height:1.6;}
.activity-item {
    display:flex;gap:12px;padding:12px 0;
    border-bottom:1px solid #f1f5f9;
}
.activity-item:last-child {border-bottom:none;}
.activity-icon {
    width:32px;height:32px;border-radius:8px;background:#eff6ff;
    display:grid;place-items:center;flex-shrink:0;
}
.activity-description {font-size:11px;color:#374151;line-height:1.5;}
.activity-time {margin-top:4px;font-size:10px;color:#9ca3af;}
.quick-grid {display:grid;grid-template-columns:repeat(3,1fr);gap:12px;}
.quick-action {
    display:block;padding:16px;border:1px solid #e5e7eb;
    border-radius:10px;text-decoration:none;background:white;
    transition:all .2s ease;
}
.quick-action:hover {border-color:#173b82;transform:translateY(-2px);}
.quick-icon {font-size:20px;margin-bottom:8px;}
.quick-title {font-size:12px;font-weight:700;color:#173b82;margin-bottom:4px;}
.quick-description {font-size:10px;color:#9ca3af;line-height:1.4;}
.quick-disabled {opacity:.55;cursor:not-allowed;background:#f8fafc;}
@media(max-width:1100px) {
    .stats-grid {grid-template-columns:repeat(2,1fr);}
    .dashboard-grid {grid-template-columns:1fr;}
}
@media(max-width:700px) {
    .stats-grid {grid-template-columns:1fr 1fr;}
    .quick-grid {grid-template-columns:1fr;}
    .welcome-card {padding:22px;}
    .welcome-card h1 {font-size:20px;}
    .request-top {align-items:flex-start;flex-direction:column;gap:5px;}
}
</style>

<div class="ketua-dashboard">

    <div class="welcome-card">
        <h1>Selamat Datang, {{ auth()->user()->name }} <i class="fas fa-hand"></i></h1>
        <p>
            Pantau kondisi keuangan organisasi, tinjau pengajuan dana,
            dan lakukan persetujuan sesuai kewenangan Anda sebagai Ketua.
        </p>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title">Pengajuan Menunggu</div>
                <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
            </div>
            <div class="stat-value">{{ $pendingCount }}</div>
            <div class="stat-description">Menunggu keputusan Ketua</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title">Pengajuan Disetujui</div>
                <div class="stat-icon"><i class="fas fa-circle-check"></i></div>
            </div>
            <div class="stat-value">{{ $approvedCount }}</div>
            <div class="stat-description">Total pengajuan disetujui</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title">Perlu Revisi</div>
                <div class="stat-icon"><i class="fas fa-pen-to-square"></i></div>
            </div>
            <div class="stat-value">{{ $revisionCount }}</div>
            <div class="stat-description">Pengajuan dikembalikan untuk revisi</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-title">Pengajuan Ditolak</div>
                <div class="stat-icon"><i class="fas fa-circle-xmark"></i></div>
            </div>
            <div class="stat-value">{{ $rejectedCount }}</div>
            <div class="stat-description">Total pengajuan ditolak</div>
        </div>

    </div>

    <div class="dashboard-grid">

        <div class="k-card">

            <div class="k-card-header">
                <div class="k-card-title">Pengajuan Dana Menunggu Persetujuan</div>
                <a href="{{ route('ketua.approvals.index') }}" class="k-card-link">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="k-card-body">

                @forelse($pendingRequests as $budgetRequest)

                    <div class="request-item">

                        <div class="request-top">
                            <div>
                                <div class="request-title">
                                    {{ $budgetRequest->title }}
                                </div>
                                <div class="request-number">
                                    {{ $budgetRequest->request_number }}
                                </div>
                            </div>

                            <div class="request-amount">
                                Rp{{ number_format((float) $budgetRequest->requested_amount, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="request-info">
                            {{ $budgetRequest->division->name ?? 'Tanpa divisi' }}
                            · Pemohon: {{ $budgetRequest->user->name ?? '-' }}
                            · {{ $budgetRequest->created_at->format('d-m-Y') }}
                        </div>

                        <div class="request-actions">

                            <a href="{{ route('ketua.approvals.show', $budgetRequest) }}"
                               class="k-btn k-btn-detail">
                                Lihat Detail
                            </a>

                            <a href="{{ route('ketua.approvals.show', $budgetRequest) }}"
                               class="k-btn k-btn-approve">
                                <i class="fas fa-check"></i> Setujui
                            </a>

                            <a href="{{ route('ketua.approvals.show', $budgetRequest) }}"
                               class="k-btn k-btn-revise">
                                <i class="fas fa-rotate"></i> Minta Revisi
                            </a>

                            <a href="{{ route('ketua.approvals.show', $budgetRequest) }}"
                               class="k-btn k-btn-reject">
                                <i class="fas fa-xmark"></i> Tolak
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="empty-state">
                        <div><i class="fas fa-clipboard-list"></i></div>
                        <strong>Belum Ada Pengajuan Dana</strong>
                        <p>
                            Pengajuan dana yang dikirim Bendahara akan muncul
                            di bagian ini setelah tersimpan.
                        </p>
                    </div>

                @endforelse

            </div>
        </div>

        <div class="k-card">

            <div class="k-card-header">
                <div class="k-card-title">Ringkasan Persetujuan</div>
                <a href="{{ route('ketua.approvals.index') }}" class="k-card-link">
                    Buka Daftar <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="k-card-body">

                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div>
                        <div class="activity-description">
                            {{ $pendingCount }} pengajuan sedang menunggu keputusan.
                        </div>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-circle-check"></i></div>
                    <div>
                        <div class="activity-description">
                            {{ $approvedCount }} pengajuan telah disetujui.
                        </div>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-pen-to-square"></i></div>
                    <div>
                        <div class="activity-description">
                            {{ $revisionCount }} pengajuan memerlukan revisi.
                        </div>
                    </div>
                </div>

                <div class="activity-item">
                    <div class="activity-icon"><i class="fas fa-circle-xmark"></i></div>
                    <div>
                        <div class="activity-description">
                            {{ $rejectedCount }} pengajuan telah ditolak.
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <div class="k-card">

        <div class="k-card-header">
            <div class="k-card-title">Akses Cepat</div>
        </div>

        <div class="k-card-body">

            <div class="quick-grid">

                <a href="{{ route('ketua.approvals.index') }}" class="quick-action">
                    <div class="quick-icon"><i class="fas fa-clipboard-list"></i></div>
                    <div class="quick-title">Persetujuan Dana</div>
                    <div class="quick-description">
                        Tinjau dan proses pengajuan dana organisasi.
                    </div>
                </a>

                <div class="quick-action quick-disabled">
                    <div class="quick-icon"><i class="fas fa-chart-pie"></i></div>
                    <div class="quick-title">Laporan Keuangan</div>
                    <div class="quick-description">
                        Menu laporan akan dihubungkan setelah fiturnya dibuat.
                    </div>
                </div>

                <div class="quick-action quick-disabled">
                    <div class="quick-icon"><i class="fas fa-receipt"></i></div>
                    <div class="quick-title">Realisasi Kegiatan</div>
                    <div class="quick-description">
                        Menu realisasi akan dihubungkan setelah fiturnya dibuat.
                    </div>
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
