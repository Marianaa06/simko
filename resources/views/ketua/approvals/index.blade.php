@extends('layouts.ketua')

@section('title', 'Persetujuan Dana')
@section('page-title', 'Persetujuan Dana')

@push('styles')
<style>
    .approval-page {
        width: 100%;
        color: #243047;
    }

    .approval-page * {
        box-sizing: border-box;
    }

    .approval-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        border-radius: 16px;
        color: white;
        background: linear-gradient(120deg, #173b82, #2563b8);
        margin-bottom: 25px;
    }

    .approval-hero::after {
        content: "\f00c";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        position: absolute;
        right: 35px;
        top: -30px;
        font-size: 150px;
        color: rgba(255,255,255,.08);
    }

    .approval-hero h1 {
        font-size: 27px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .approval-hero p {
        color: #dbeafe;
        font-size: 13px;
        line-height: 1.7;
        max-width: 550px;
    }

    .approval-hero-label {
        display: inline-block;
        padding: 6px 11px;
        background: rgba(255,255,255,.13);
        border-radius: 20px;
        font-size: 10px;
        letter-spacing: 1px;
        margin-bottom: 13px;
    }

    .approval-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .approval-stat {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(20,40,80,.035);
    }

    .approval-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .approval-stat-label {
        color: #788397;
        font-size: 12px;
        font-weight: 500;
    }

    .approval-stat-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 19px;
    }

    .approval-stat-number {
        font-size: 27px;
        font-weight: 700;
        color: #243047;
        margin-top: 14px;
    }

    .approval-stat-note {
        color: #98a2b3;
        font-size: 11px;
        margin-top: 5px;
    }

    .stat-blue { background: #eaf1ff; }
    .stat-yellow { background: #fff5dc; }
    .stat-green { background: #e7f8ef; }
    .stat-red { background: #fff0ee; }

    .approval-panel {
        background: white;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(20,40,80,.035);
    }

    .approval-panel-header {
        padding: 20px 23px;
        border-bottom: 1px solid #edf0f5;
    }

    .approval-panel-header h2 {
        font-size: 16px;
        font-weight: 700;
        color: #243047;
    }

    .approval-panel-header p {
        margin-top: 5px;
        color: #8a94a6;
        font-size: 12px;
    }

    .approval-filter {
        padding: 20px 23px;
        display: grid;
        grid-template-columns: 1.5fr 1fr auto;
        gap: 14px;
        align-items: end;
    }

    .approval-field label {
        display: block;
        color: #596579;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .approval-field input,
    .approval-field select {
        width: 100%;
        height: 43px;
        border: 1px solid #dfe4ed;
        border-radius: 8px;
        padding: 0 13px;
        font-size: 12px;
        color: #344054;
        background: #fff;
        outline: none;
    }

    .approval-field input:focus,
    .approval-field select:focus {
        border-color: #2563b8;
        box-shadow: 0 0 0 3px rgba(37,99,184,.09);
    }

    .approval-filter-actions {
        display: flex;
        gap: 8px;
    }

    .approval-btn {
        height: 43px;
        border: 0;
        border-radius: 8px;
        padding: 0 17px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s;
    }

    .approval-btn-primary {
        background: #173b82;
        color: white;
    }

    .approval-btn-primary:hover {
        background: #102e68;
    }

    .approval-btn-light {
        background: #f1f4f9;
        color: #586579;
    }

    .approval-btn-light:hover {
        background: #e5eaf2;
    }

    .approval-table-wrap {
        overflow-x: auto;
    }

    .approval-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 800px;
    }

    .approval-table thead {
        background: #f7f9fc;
    }

    .approval-table th {
        padding: 14px 20px;
        text-align: left;
        color: #7b8799;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    .approval-table td {
        padding: 17px 20px;
        border-top: 1px solid #edf0f5;
        font-size: 12px;
        vertical-align: middle;
    }

    .approval-table tbody tr:hover {
        background: #f8faff;
    }

    .request-title {
        font-size: 13px;
        color: #263650;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .request-number {
        font-size: 11px;
        color: #3267b1;
    }

    .request-division {
        font-size: 10px;
        color: #9aa4b3;
        margin-top: 5px;
    }

    .request-person {
        color: #455269;
        font-weight: 600;
    }

    .request-amount {
        color: #173b82;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .request-date {
        color: #667085;
        white-space: nowrap;
    }

    .approval-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .approval-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .badge-pending {
        background: #fff5dc;
        color: #b77912;
    }

    .badge-approved {
        background: #e7f8ef;
        color: #16834c;
    }

    .badge-rejected {
        background: #fff0ee;
        color: #d04437;
    }

    .badge-revision {
        background: #fff0e5;
        color: #c66a21;
    }

    .approval-detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 13px;
        border-radius: 7px;
        color: white;
        background: #173b82;
        text-decoration: none;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        transition: .2s;
    }

    .approval-detail-btn:hover {
        background: #102e68;
    }

    .approval-empty {
        padding: 55px 20px;
        text-align: center;
    }

    .approval-empty-icon {
        width: 65px;
        height: 65px;
        border-radius: 18px;
        background: #edf3ff;
        color: #2458a5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 29px;
        margin: 0 auto 15px;
    }

    .approval-empty h3 {
        color: #344054;
        font-size: 15px;
        font-weight: 700;
    }

    .approval-empty p {
        max-width: 390px;
        margin: 8px auto 17px;
        color: #8a94a6;
        font-size: 12px;
        line-height: 1.7;
    }

    .approval-pagination {
        padding: 17px 22px;
        border-top: 1px solid #edf0f5;
    }

    .approval-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 16px;
        font-size: 12px;
    }

    .approval-alert-success {
        background: #eaf8f0;
        color: #18794e;
        border: 1px solid #c8ead6;
    }

    .approval-alert-error {
        background: #fff0ee;
        color: #bd3b32;
        border: 1px solid #f3d0cc;
    }

    @media (max-width: 1050px) {
        .approval-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .approval-hero {
            padding: 23px;
        }

        .approval-hero h1 {
            font-size: 22px;
        }

        .approval-stats {
            gap: 10px;
        }

        .approval-stat {
            padding: 15px;
        }

        .approval-stat-number {
            font-size: 23px;
        }

        .approval-filter {
            grid-template-columns: 1fr;
        }

        .approval-filter-actions {
            width: 100%;
        }

        .approval-filter-actions .approval-btn {
            flex: 1;
        }

        .approval-panel-header,
        .approval-filter {
            padding: 17px;
        }
    }
</style>
@endpush

@section('content')
<div class="approval-page">

    {{-- HEADER --}}
    <div class="approval-hero">
        <div class="approval-hero-label">PANEL KETUA ORGANISASI</div>
        <h1>Persetujuan Dana</h1>
        <p>
            Tinjau pengajuan dana organisasi, periksa rincian kebutuhan,
            dan berikan keputusan secara transparan dan bertanggung jawab.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="approval-alert approval-alert-success">
            <i class="fas fa-check"></i> {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="approval-alert approval-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="approval-alert approval-alert-error">
            <strong>Periksa kembali:</strong>
            <ul style="padding-left:18px; margin-top:7px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="approval-stats">

        <div class="approval-stat">
            <div class="approval-stat-top">
                <span class="approval-stat-label">Total Pengajuan</span>
                <span class="approval-stat-icon stat-blue"><i class="fas fa-file-lines"></i></span>
            </div>
            <div class="approval-stat-number">{{ $requests->total() }}</div>
            <div class="approval-stat-note">Hasil pencarian saat ini</div>
        </div>

        <div class="approval-stat">
            <div class="approval-stat-top">
                <span class="approval-stat-label">Menunggu</span>
                <span class="approval-stat-icon stat-yellow"><i class="fas fa-hourglass-half"></i></span>
            </div>
            <div class="approval-stat-number">
                {{ $requests->getCollection()->where('status', 'pending')->count() }}
            </div>
            <div class="approval-stat-note">Pada halaman ini</div>
        </div>

        <div class="approval-stat">
            <div class="approval-stat-top">
                <span class="approval-stat-label">Disetujui</span>
                <span class="approval-stat-icon stat-green"><i class="fas fa-check"></i></span>
            </div>
            <div class="approval-stat-number">
                {{ $requests->getCollection()->where('status', 'approved')->count() }}
            </div>
            <div class="approval-stat-note">Pada halaman ini</div>
        </div>

        <div class="approval-stat">
            <div class="approval-stat-top">
                <span class="approval-stat-label">Ditolak / Revisi</span>
                <span class="approval-stat-icon stat-red">!</span>
            </div>
            <div class="approval-stat-number">
                {{ $requests->getCollection()->whereIn('status', ['rejected', 'revision'])->count() }}
            </div>
            <div class="approval-stat-note">Pada halaman ini</div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="approval-panel">
        <div class="approval-panel-header">
            <h2>Filter Pengajuan</h2>
            <p>Temukan pengajuan berdasarkan kata kunci atau status.</p>
        </div>

        <form method="GET" action="{{ route('ketua.approvals.index') }}" class="approval-filter">

            <div class="approval-field">
                <label for="search">Kata Kunci</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nomor, judul, atau nama pemohon...">
            </div>

            <div class="approval-field">
                <label for="status">Status Pengajuan</label>
                <select id="status" name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected(request('status') === 'pending')>Menunggu</option>
                    <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
                    <option value="rejected" @selected(request('status') === 'rejected')>Ditolak</option>
                    <option value="revision" @selected(request('status') === 'revision')>Perlu Revisi</option>
                </select>
            </div>

            <div class="approval-filter-actions">
                <button type="submit" class="approval-btn approval-btn-primary">
                    <i class="fas fa-magnifying-glass"></i> Cari
                </button>

                <a href="{{ route('ketua.approvals.index') }}" class="approval-btn approval-btn-light">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- TABEL --}}
    <div class="approval-panel">

        <div class="approval-panel-header" style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
            <div>
                <h2>Daftar Pengajuan Dana</h2>
                <p>Daftar permohonan dana yang masuk ke organisasi.</p>
            </div>

            <span style="background:#edf3ff; color:#2458a5; padding:8px 12px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap;">
                {{ $requests->total() }} Pengajuan
            </span>
        </div>

        @if ($requests->count() > 0)

            <div class="approval-table-wrap">
                <table class="approval-table">
                    <thead>
                        <tr>
                            <th>Informasi Pengajuan</th>
                            <th>Pemohon</th>
                            <th>Jumlah Dana</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($requests as $item)
                            <tr>
                                <td>
                                    <div class="request-title">{{ $item->title }}</div>
                                    <div class="request-number">{{ $item->request_number }}</div>
                                    <div class="request-division">
                                        {{ $item->division?->name ?? 'Divisi tidak tersedia' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="request-person">
                                        {{ $item->user?->name ?? 'Pengguna tidak tersedia' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="request-amount">
                                        Rp{{ number_format((float) $item->requested_amount, 0, ',', '.') }}
                                    </div>
                                </td>

                                <td>
                                    <div class="request-date">
                                        {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    @if ($item->status === 'pending')
                                        <span class="approval-badge badge-pending">Menunggu</span>
                                    @elseif ($item->status === 'approved')
                                        <span class="approval-badge badge-approved">Disetujui</span>
                                    @elseif ($item->status === 'rejected')
                                        <span class="approval-badge badge-rejected">Ditolak</span>
                                    @elseif ($item->status === 'revision')
                                        <span class="approval-badge badge-revision">Perlu Revisi</span>
                                    @else
                                        <span class="approval-badge badge-pending">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td style="text-align:center;">
                                    <a href="{{ route('ketua.approvals.show', $item) }}"
                                       class="approval-detail-btn">
                                        Lihat Detail <i class="fas fa-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="approval-pagination">
                {{ $requests->links() }}
            </div>

        @else

            <div class="approval-empty">
                <div class="approval-empty-icon"><i class="fas fa-folder-open"></i></div>
                <h3>Belum Ada Pengajuan Dana</h3>
                <p>
                    Belum ada pengajuan yang sesuai dengan pencarian atau filter.
                    Pengajuan baru dari Bendahara akan muncul di halaman ini.
                </p>

                <a href="{{ route('ketua.approvals.index') }}"
                   class="approval-btn approval-btn-primary">
                    Tampilkan Semua Pengajuan
                </a>
            </div>

        @endif

    </div>

</div>
@endsection