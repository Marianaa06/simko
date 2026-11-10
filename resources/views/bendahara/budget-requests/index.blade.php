```blade
@extends('layouts.bendahara')

@section('title', 'Data Pengajuan Dana')
@section('page-title', 'Data Pengajuan Dana')

@section('content')

@php
    $totalPengajuan = $requests->count();
    $menunggu = $requests->where('status', 'pending')->count();
    $disetujui = $requests->where('status', 'approved')->count();
    $revisi = $requests->where('status', 'revision')->count();
    $ditolak = $requests->where('status', 'rejected')->count();

    $statusLabels = [
        'pending' => 'Menunggu',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
        'revision' => 'Perlu Revisi',
    ];
@endphp

<div class="request-page">

    <div class="header-info">
        <span class="info-icon">▤</span>
        <div>
            <small>Organisasi Aktif</small>
            <strong>{{ $organization->name }}</strong>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert-success">
            <span><i class="fas fa-check"></i></span>
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistik --}}
    <div class="request-stats">

        <div class="stat-card">
            <div class="stat-icon icon-blue">▤</div>
            <div>
                <span>Total Pengajuan</span>
                <h3>{{ $totalPengajuan }}</h3>
                <small>Seluruh pengajuan dana</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-orange">◷</div>
            <div>
                <span>Menunggu</span>
                <h3>{{ $menunggu }}</h3>
                <small>Belum diputuskan Ketua</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-green"><i class="fas fa-check"></i></div>
            <div>
                <span>Disetujui</span>
                <h3>{{ $disetujui }}</h3>
                <small>Siap diproses pencairan</small>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon icon-red">!</div>
            <div>
                <span>Perlu Tindak Lanjut</span>
                <h3>{{ $revisi + $ditolak }}</h3>
                <small>Revisi dan ditolak</small>
            </div>
        </div>

    </div>

    {{-- Informasi --}}
    <div class="request-info">
        <div class="info-symbol">i</div>
        <div>
            <strong>Informasi Pengajuan Dana</strong>
            <p>
                Bendahara dapat memantau pengajuan seluruh anggota.
                Pengajuan yang telah disetujui Ketua dapat dilanjutkan
                ke proses pencairan dana.
            </p>
        </div>
    </div>

    {{-- Daftar Pengajuan --}}
    <div class="request-panel">

        <div class="panel-heading">
            <div>
                <h3>Daftar Pengajuan</h3>
                <p>Informasi pengajuan dana organisasi</p>
            </div>

            <span class="total-label">
                {{ $totalPengajuan }} Pengajuan
            </span>
        </div>

        {{-- Filter --}}
        <div class="filter-area">

            <div class="search-box">
                <span><i class="fas fa-magnifying-glass"></i></span>
                <input
                    type="text"
                    id="searchRequest"
                    placeholder="Cari nomor, kegiatan, atau nama pengaju..."
                >
            </div>

            <select id="statusFilter">
                <option value="">Semua Status</option>
                <option value="pending">Menunggu</option>
                <option value="approved">Disetujui</option>
                <option value="revision">Perlu Revisi</option>
                <option value="rejected">Ditolak</option>
            </select>

        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="request-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Informasi Pengajuan</th>
                        <th>Pengaju</th>
                        <th>Divisi</th>
                        <th>Kategori</th>
                        <th>Jumlah Dana</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="requestTableBody">

                    @forelse ($requests as $index => $item)

                        <tr
                            class="request-row"
                            data-search="{{ strtolower(
                                ($item->request_number ?? '') . ' ' .
                                ($item->title ?? '') . ' ' .
                                ($item->user->name ?? '')
                            ) }}"
                            data-status="{{ $item->status }}"
                        >
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <div class="request-title">
                                    {{ $item->title }}
                                </div>
                                <small class="request-number">
                                    {{ $item->request_number }}
                                </small>
                            </td>

                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($item->user->name ?? '?', 0, 1)) }}
                                    </div>
                                    <span>
                                        {{ $item->user->name ?? 'Pengguna tidak ditemukan' }}
                                    </span>
                                </div>
                            </td>

                            <td>{{ $item->division->name ?? '-' }}</td>

                            <td>{{ $item->budgetCategory->name ?? '-' }}</td>

                            <td class="amount-cell">
                                Rp {{ number_format($item->requested_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status-badge status-{{ $item->status }}">
                                    {{ $statusLabels[$item->status] ?? $item->status }}
                                </span>
                            </td>

                            <td>
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>

                            {{-- Tombol Detail --}}
                            <td>
                                <a
                                    href="{{ route('bendahara.budget-requests.show', $item->id) }}"
                                    class="btn-detail"
                                >
                                    <span>◉</span> Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div class="empty-icon">▤</div>
                                    <strong>Belum Ada Pengajuan Dana</strong>
                                    <p>
                                        Pengajuan dari anggota organisasi
                                        akan ditampilkan di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                    <tr id="noSearchResult" style="display:none;">
                        <td colspan="9">
                            <div class="empty-state">
                                <strong>Data Tidak Ditemukan</strong>
                                <p>Coba ubah kata kunci atau filter status.</p>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <span>Menampilkan {{ $totalPengajuan }} data pengajuan</span>
        </div>

    </div>

</div>

<style>
.request-page {
    color: #243247;
    width: 100%;
}

.header-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 17px;
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 12px;
    margin-bottom: 22px;
}

.info-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #edf3ff;
    color: #2855a0;
    font-size: 20px;
}

.header-info small,
.header-info strong {
    display: block;
}

.header-info small {
    color: #8792a5;
    font-size: 11px;
    margin-bottom: 4px;
}

.header-info strong {
    font-size: 13px;
    color: #263b5c;
}

.request-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}

.stat-card {
    background: #fff;
    border: 1px solid #e9edf4;
    border-radius: 13px;
    padding: 19px;
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.stat-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 12px;
    font-size: 21px;
    font-weight: 700;
}

.icon-blue { background: #eaf1ff; color: #315ca9; }
.icon-orange { background: #fff4df; color: #d18a17; }
.icon-green { background: #e4f7ed; color: #21945c; }
.icon-red { background: #ffeded; color: #d34b4b; }

.stat-card span {
    color: #748198;
    font-size: 12px;
}

.stat-card h3 {
    margin: 5px 0;
    font-size: 25px;
    color: #1d3456;
    font-weight: 750;
}

.stat-card small {
    color: #9aa4b4;
    font-size: 11px;
}

.request-info {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background: #edf4ff;
    border: 1px solid #dce8fb;
    border-radius: 11px;
    padding: 15px 18px;
    margin-bottom: 22px;
}

.info-symbol {
    width: 25px;
    height: 25px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #315da5;
    color: #fff;
    font-weight: 700;
    font-size: 13px;
}

.request-info strong {
    color: #294b80;
    font-size: 13px;
}

.request-info p {
    color: #607594;
    font-size: 12px;
    line-height: 1.6;
    margin: 5px 0 0;
}

.request-panel {
    background: #fff;
    border: 1px solid #e9edf4;
    border-radius: 14px;
    overflow: hidden;
}

.panel-heading {
    padding: 21px 23px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #edf0f5;
}

.panel-heading h3 {
    margin: 0 0 5px;
    color: #203653;
    font-size: 16px;
    font-weight: 700;
}

.panel-heading p {
    margin: 0;
    color: #8994a6;
    font-size: 12px;
}

.total-label {
    background: #edf3ff;
    color: #315ba2;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 650;
}

.filter-area {
    padding: 17px 22px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #edf0f5;
}

.search-box {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #e1e6ef;
    border-radius: 9px;
    padding: 0 12px;
    max-width: 440px;
    height: 41px;
}

.search-box span {
    color: #8995a8;
    font-size: 22px;
}

.search-box input {
    border: none;
    outline: none;
    width: 100%;
    font-size: 12px;
    color: #34445e;
    background: transparent;
}

.filter-area select {
    height: 41px;
    min-width: 160px;
    border: 1px solid #e1e6ef;
    border-radius: 9px;
    padding: 0 12px;
    background: #fff;
    color: #53627a;
    font-size: 12px;
    outline: none;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.request-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1150px;
}

.request-table th {
    background: #f7f9fc;
    color: #69778e;
    font-size: 11px;
    font-weight: 700;
    text-align: left;
    padding: 15px 13px;
    white-space: nowrap;
}

.request-table td {
    padding: 15px 13px;
    border-bottom: 1px solid #edf0f5;
    font-size: 12px;
    color: #53627a;
    white-space: nowrap;
}

.request-table tbody tr:hover {
    background: #fafcff;
}

.request-title {
    font-weight: 650;
    color: #263c5c;
    margin-bottom: 5px;
}

.request-number {
    font-size: 10px;
    color: #929daf;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 9px;
}

.user-avatar {
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    background: #eaf0fc;
    color: #315ba2;
    border-radius: 50%;
    font-size: 12px;
    font-weight: 700;
}

.amount-cell {
    color: #203b63 !important;
    font-weight: 700;
}

.status-badge {
    display: inline-block;
    border-radius: 20px;
    padding: 6px 10px;
    font-size: 10px;
    font-weight: 700;
}

.status-pending { background: #fff3d8; color: #a66b08; }
.status-approved { background: #e0f5e9; color: #21804e; }
.status-rejected { background: #fde8e8; color: #b83d3d; }
.status-revision { background: #e6efff; color: #315da5; }

/* Tombol Detail */
.btn-detail {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 8px 13px;
    border-radius: 8px;
    background: #edf3ff;
    color: #315ba2;
    border: 1px solid #dce7fa;
    text-decoration: none;
    font-size: 11px;
    font-weight: 700;
    transition: .2s;
}

.btn-detail:hover {
    background: #315ba2;
    color: #fff;
    border-color: #315ba2;
}

.empty-state {
    text-align: center;
    padding: 45px 20px;
    white-space: normal;
}

.empty-icon {
    font-size: 34px;
    color: #a8b6ca;
    margin-bottom: 12px;
}

.empty-state strong {
    color: #435570;
    font-size: 14px;
}

.empty-state p {
    color: #929daf;
    font-size: 12px;
    margin: 7px 0 0;
}

.table-footer {
    padding: 15px 22px;
    color: #8994a6;
    font-size: 11px;
    border-top: 1px solid #edf0f5;
}

.alert-success {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #e4f7ed;
    color: #21764a;
    border: 1px solid #c8ebd7;
    padding: 13px 16px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 18px;
}

@media (max-width: 1100px) {
    .request-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 650px) {
    .request-stats {
        grid-template-columns: 1fr;
    }

    .filter-area {
        flex-direction: column;
        align-items: stretch;
    }

    .search-box {
        max-width: none;
    }

    .filter-area select {
        width: 100%;
    }

    .panel-heading {
        padding: 17px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchRequest');
    const statusFilter = document.getElementById('statusFilter');
    const rows = document.querySelectorAll('.request-row');
    const noResult = document.getElementById('noSearchResult');

    function filterRequests() {
        const keyword = searchInput.value.toLowerCase().trim();
        const status = statusFilter.value;
        let visibleCount = 0;

        rows.forEach(function (row) {
            const searchText = row.dataset.search || '';
            const rowStatus = row.dataset.status || '';

            const matchesSearch = searchText.includes(keyword);
            const matchesStatus = status === '' || rowStatus === status;

            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (noResult) {
            noResult.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    searchInput.addEventListener('input', filterRequests);
    statusFilter.addEventListener('change', filterRequests);
});
</script>

@endsection