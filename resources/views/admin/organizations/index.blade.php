@extends('layouts.admin')

@section('title', 'Data Organisasi - SIMKO')
@section('header', 'Manajemen Organisasi')

@section('content')

<style>
    .page-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 26px;
    }

    .page-top h1 {
        margin: 0;
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.7px;
    }

    .page-top p {
        color: #8a95a7;
        font-size: 12px;
        margin: 8px 0 0;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 17px;
        border-radius: 9px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        border: 0;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .18);
    }

    .btn-primary:hover {
        background: #1d4ed8;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 21px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .stat-icon {
        width: 47px;
        height: 47px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 21px;
    }

    .blue {
        background: #eaf1ff;
        color: #2563eb;
    }

    .green {
        background: #e8f8ef;
        color: #16a34a;
    }

    .red {
        background: #fff0f0;
        color: #dc2626;
    }

    .stat-label {
        color: #8994a7;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .stat-value {
        font-size: 25px;
        font-weight: 800;
    }

    .panel {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
        overflow: hidden;
    }

    .panel-header {
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        border-bottom: 1px solid #edf0f5;
    }

    .panel-header h2 {
        margin: 0;
        font-size: 15px;
        font-weight: 800;
    }

    .panel-header p {
        color: #929bad;
        font-size: 11px;
        margin: 6px 0 0;
    }

    .filters {
        display: flex;
        gap: 9px;
        align-items: center;
    }

    .search-input,
    .filter-select {
        padding: 10px 12px;
        border: 1px solid #e5e9f0;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        outline: none;
        background: white;
    }

    .search-input:focus,
    .filter-select:focus {
        border-color: #2563eb;
    }

    .search-input {
        width: 190px;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .org-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .org-table th {
        padding: 14px 22px;
        background: #f9fafc;
        color: #8a95a7;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .org-table td {
        padding: 17px 22px;
        border-bottom: 1px solid #f0f2f6;
        font-size: 12px;
        color: #536176;
    }

    .org-table tr:last-child td {
        border-bottom: 0;
    }

    .org-table tbody tr:hover {
        background: #fbfcff;
    }

    .org-name {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .org-avatar {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #eaf1ff;
        color: #2563eb;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 14px;
    }

    .org-title {
        color: #202c40;
        font-weight: 700;
        font-size: 12px;
    }

    .org-subtitle {
        color: #9aa4b4;
        font-size: 10px;
        margin-top: 4px;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .status-active {
        color: #15945b;
        background: #e9f8f0;
    }

    .status-inactive {
        color: #d34c4c;
        background: #fff0f0;
    }

    .action-group {
        display: flex;
        gap: 7px;
    }

    .btn-action {
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
        border: 0;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-edit {
        background: #edf3ff;
        color: #2563eb;
    }

    .btn-disable {
        background: #fff0f0;
        color: #dc2626;
    }

    .btn-activate {
        background: #ecfdf3;
        color: #16a34a;
    }

    .alert-success {
        padding: 13px 16px;
        margin-bottom: 18px;
        background: #e9f8f0;
        border: 1px solid #c9eed8;
        color: #16784a;
        border-radius: 9px;
        font-size: 12px;
    }

    .empty-state {
        text-align: center !important;
        padding: 40px !important;
        color: #929bad !important;
    }

    .panel-footer {
        padding: 15px 22px;
        border-top: 1px solid #edf0f5;
        color: #929bad;
        font-size: 11px;
    }

    @media(max-width: 850px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .panel-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .filters {
            width: 100%;
            flex-wrap: wrap;
        }

        .search-input {
            flex: 1;
        }
    }

    @media(max-width: 550px) {
        .page-top {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-top h1 {
            font-size: 21px;
        }
    }
</style>

@php
$totalOrganizations = $organizations->count();
$activeOrganizations = $organizations->where('is_active', true)->count();
$inactiveOrganizations = $organizations->where('is_active', false)->count();
@endphp

<div class="page-top">
    <div>
        <h1>Data Organisasi</h1>
        <p>Kelola dan pantau seluruh organisasi yang terdaftar di SIMKO.</p>
    </div>

    <a href="{{ route('admin.organizations.create') }}" class="btn-primary">
        <span>＋</span> Tambah Organisasi
    </a>
</div>

@if (session('success'))
<div class="alert-success"><i class="fas fa-check"></i> {{ session('success') }}</div>
@endif

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">▣</div>
        <div>
            <div class="stat-label">Total Organisasi</div>
            <div class="stat-value">{{ $totalOrganizations }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check"></i></div>
        <div>
            <div class="stat-label">Organisasi Aktif</div>
            <div class="stat-value">{{ $activeOrganizations }}</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon red">◷</div>
        <div>
            <div class="stat-label">Organisasi Tidak Aktif</div>
            <div class="stat-value">{{ $inactiveOrganizations }}</div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h2>Daftar Organisasi</h2>
            <p>Informasi seluruh organisasi yang terdaftar dalam sistem.</p>
        </div>

        <div class="filters">
            <input type="text" id="searchOrg" class="search-input"
                placeholder="Cari organisasi...">

            <select id="filterStatus" class="filter-select">
                <option value="">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="tidak aktif">Tidak Aktif</option>
            </select>
        </div>
    </div>

    <div class="table-wrap">
        <table class="org-table">
            <thead>
                <tr>
                    <th>Organisasi</th>
                    <th>Jenis</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="organizationTable">
                @forelse ($organizations as $organization)
                <tr>
                    <td>
                        <div class="org-name">
                            <div class="org-avatar">
                                {{ strtoupper(substr($organization->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="org-title">{{ $organization->name }}</div>
                                <div class="org-subtitle">ID Organisasi #{{ $organization->id }}</div>
                            </div>
                        </div>
                    </td>

                    <td>{{ $organization->type }}</td>

                    <td>
                        @if ($organization->is_active)
                        <span class="status status-active">Aktif</span>
                        @else
                        <span class="status status-inactive">Tidak Aktif</span>
                        @endif
                    </td>

                    <td>
                        <div class="action-group">
                            <a href="{{ route('admin.organizations.edit', $organization) }}"
                                class="btn-action btn-edit">Edit</a>

                            @if ($organization->is_active)
                            <form action="{{ route('admin.organizations.destroy', $organization) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menonaktifkan organisasi ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-action btn-disable">
                                    Nonaktifkan
                                </button>
                            </form>
                            @else
                            <form action="{{ route('admin.organizations.activate', $organization) }}"
                                method="POST"
                                onsubmit="return confirm('Aktifkan kembali organisasi ini?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn-action btn-activate">
                                    Aktifkan kembali
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="empty-state">
                        Belum ada organisasi terdaftar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="panel-footer">
        Menampilkan {{ $totalOrganizations }} organisasi.
    </div>
</div>

@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('searchOrg');
    const statusFilter = document.getElementById('filterStatus');
    const rows = document.querySelectorAll('#organizationTable tr');

    function filterOrganizations() {
        const keyword = searchInput.value.toLowerCase();
        const status = statusFilter.value.toLowerCase();

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const matchesSearch = text.includes(keyword);
            const matchesStatus = !status || text.includes(status);

            row.style.display = matchesSearch && matchesStatus ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterOrganizations);
    statusFilter.addEventListener('change', filterOrganizations);
</script>
@endpush