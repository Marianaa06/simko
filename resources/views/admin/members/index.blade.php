@extends('layouts.admin')

@section('title', 'Data Anggota')
@section('header', 'Data Anggota')
@section('subtitle', 'Kelola anggota dari seluruh organisasi SIMKO')

@section('content')

<style>
    .member-page {
        padding: 28px;
    }

    .member-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .member-heading h2 {
        margin: 0 0 6px;
        color: #172b4d;
        font-size: 22px;
    }

    .member-heading p {
        margin: 0;
        color: #718096;
        font-size: 13px;
    }

    .btn-add {
        background: #173b82;
        color: white;
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }

    .member-card {
        background: white;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(20, 40, 80, .05);
        border: 1px solid #edf0f5;
    }

    .member-filter {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .member-filter select {
        padding: 11px 13px;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        min-width: 230px;
        color: #334155;
        background: white;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .member-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .member-table th {
        text-align: left;
        padding: 14px 12px;
        color: #718096;
        font-size: 12px;
        background: #f7f9fc;
        border-bottom: 1px solid #e8edf4;
    }

    .member-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f5;
        font-size: 13px;
        color: #334155;
    }

    .member-table tr:last-child td {
        border-bottom: none;
    }

    .member-name {
        font-weight: 600;
        color: #172b4d;
    }

    .member-email {
        color: #8792a5;
        font-size: 12px;
        margin-top: 4px;
    }

    .role-badge {
        display: inline-block;
        background: #edf3ff;
        color: #2453a6;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-active {
        color: #16834a;
        background: #e8f7ee;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-inactive {
        color: #b45309;
        background: #fff4df;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: #8792a5;
    }

    .empty-state strong {
        display: block;
        color: #334155;
        margin-bottom: 7px;
    }

    .alert-success {
        padding: 13px 16px;
        background: #e8f7ee;
        color: #16834a;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-error {
        padding: 13px 16px;
        background: #fff0f0;
        color: #b91c1c;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .system-card {
        margin-bottom: 24px;
    }

    .system-badge {
        display: inline-block;
        background: #eef2ff;
        color: #3730a3;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .system-badge-super {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-system {
        border: none;
        cursor: pointer;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        background: #edf3ff;
        color: #2453a6;
    }

    .btn-system-danger {
        background: #fff0f0;
        color: #b91c1c;
    }

    .system-note {
        color: #8792a5;
        font-size: 12px;
        margin-top: 4px;
    }

    .status-blocked {
        display: inline-block;
        color: #b91c1c;
        background: #fee2e2;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin-left: 6px;
    }

    .btn-block {
        border: none;
        cursor: pointer;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-block-danger {
        background: #fff0f0;
        color: #b91c1c;
    }

    .btn-unblock {
        background: #e8f7ee;
        color: #16834a;
    }
</style>

<div class="member-page">

    <div class="member-heading">
        <div>
            <h2>Daftar Anggota</h2>
            <p>Informasi pengguna dan keanggotaan organisasi.</p>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('admin.members.create') }}" class="btn-add">
                + Tambah Anggota
            </a>

            <a href="{{ route('admin.members.attach') }}" class="btn-add">
                + Daftarkan User Existing
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert-error">
        {{ session('error') }}
    </div>
    @endif

    @if($canManageSystemAccounts)
    <div class="member-card system-card">
        <div class="member-heading" style="margin-bottom: 16px;">
            <div>
                <h2>Akun Sistem</h2>
                <p>Kelola akun Admin Sistem dan Super Admin.</p>
            </div>
        </div>

        <div class="table-wrap">
            <table class="member-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA AKUN</th>
                        <th>EMAIL</th>
                        <th>PERAN SISTEM</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($systemUsers as $systemUser)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="member-name">{{ $systemUser->name }}</div>
                            @if($systemUser->id === auth()->id())
                            <div class="system-note">Akun Anda</div>
                            @endif
                        </td>
                        <td>{{ $systemUser->email }}</td>
                        <td>
                            @if($systemUser->isSuperAdmin())
                            <span class="system-badge system-badge-super">Super Admin</span>
                            @else
                            <span class="system-badge">Admin Sistem</span>
                            @endif

                            @if($systemUser->isBlocked())
                            <span class="status-blocked">Diblokir</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                            @if($systemUser->isSuperAdmin())
                                @if($systemUser->id !== auth()->id())
                                <form action="{{ route('admin.members.update-system-role', ['user' => $systemUser->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menurunkan Super Admin ini menjadi Admin Sistem?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_super_admin" value="0">
                                    <button type="submit" class="btn-system btn-system-danger">
                                        Turunkan
                                    </button>
                                </form>
                                @else
                                <span class="system-note">Tidak dapat menurunkan diri sendiri</span>
                                @endif
                            @else
                            <form action="{{ route('admin.members.update-system-role', ['user' => $systemUser->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menjadikan akun ini Super Admin?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_super_admin" value="1">
                                <button type="submit" class="btn-system">
                                    Jadikan Super Admin
                                </button>
                            </form>
                            @endif

                            @if($systemUser->isBlocked())
                            <form action="{{ route('admin.members.unblock', ['user' => $systemUser->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Aktifkan kembali akun sistem ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn-block btn-unblock">Aktifkan</button>
                            </form>
                            @elseif($systemUser->id !== auth()->id())
                            <form action="{{ route('admin.members.block', ['user' => $systemUser->id]) }}"
                                method="POST"
                                onsubmit="return confirm('Blokir akun sistem ini? Pengguna tidak akan bisa login.')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="reason" value="Diblokir oleh administrator.">
                                <button type="submit" class="btn-block btn-block-danger">Blokir</button>
                            </form>
                            @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <strong>Belum ada akun sistem</strong>
                                Akun Admin Sistem dan Super Admin belum tersedia.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="member-card">

        @if(auth()->user()->isSystemAdmin())
        <form method="GET"
            action="{{ route('admin.members.index') }}"
            class="member-filter">

            <select name="organization_id" onchange="this.form.submit()">
                <option value="">Semua Organisasi</option>

                @foreach($organizations as $item)
                <option value="{{ $item->id }}"
                    {{ request('organization_id') == $item->id ? 'selected' : '' }}>
                    {{ $item->name }}
                </option>
                @endforeach
            </select>

        </form>
        @else
        <div class="member-filter">
            <div class="system-note">
                Kamu hanya dapat mengelola anggota organisasi aktif:
                <strong>{{ $organization?->name ?? '-' }}</strong>
            </div>
        </div>
        @endif

        <div class="table-wrap">
            <table class="member-table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>NAMA ANGGOTA</th>
                        <th>ORGANISASI</th>
                        <th>PERAN</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @php $number = 1; @endphp

                    @forelse($users as $member)

                    @forelse($member->organizations as $org)

                    @if(!request('organization_id') || request('organization_id') == $org->id)

                    <tr>
                        <td>{{ $number++ }}</td>

                        <td>
                            <div class="member-name">
                                {{ $member->name }}
                            </div>
                            <div class="member-email">
                                {{ $member->email }}
                            </div>
                        </td>

                        <td>{{ $org->name }}</td>

                        <td>
                            <form action="{{ route('admin.members.update-role', ['user' => $member->id]) }}"
                                method="POST">
                                @csrf
                                @method('PATCH')

                                <input type="hidden"
                                    name="organization_id"
                                    value="{{ $org->id }}">

                                <select name="role_id"
                                    onchange="if(confirm('Yakin ingin mengubah peran anggota ini?')) { this.form.submit(); } else { this.value='{{ $org->pivot->role_id }}'; }"
                                    style="padding:7px 9px; border:1px solid #dce2eb; border-radius:7px; font-size:12px;">

                                    @foreach($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ $org->pivot->role_id == $role->id ? 'selected' : '' }}>
                                        {{ $role->display_name ?? $role->name }}
                                    </option>
                                    @endforeach

                                </select>
                            </form>
                        </td>

                        <td>
                            @if($org->pivot->is_active)
                            <span class="status-active">Aktif</span>
                            @else
                            <span class="status-inactive">Nonaktif</span>
                            @endif

                            @if($member->isBlocked())
                            <span class="status-blocked">Akun Diblokir</span>
                            @endif
                        </td>

                        <td>
                            <div style="display:flex; gap:8px; align-items:center;">

                                <a href="{{ route('admin.members.edit', ['member' => $member->id]) }}"
                                    style="color:#2453a6; text-decoration:none; font-weight:600;">
                                    Edit
                                </a>

                                <form action="{{ route('admin.members.toggle-status', ['user' => $member->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin mengubah status anggota ini?')">
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="organization_id" value="{{ $org->id }}">

                                    <button type="submit"
                                        style="border:none; cursor:pointer; padding:7px 10px; border-radius:7px; font-size:11px; font-weight:600;
                    background:{{ $org->pivot->is_active ? '#fff4df' : '#e8f7ee' }};
                    color:{{ $org->pivot->is_active ? '#b45309' : '#16834a' }};">
                                        {{ $org->pivot->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                @if($member->isBlocked())
                                    @if(! $member->isSystemAdmin() || auth()->user()->isSuperAdmin())
                                    <form action="{{ route('admin.members.unblock', ['user' => $member->id]) }}"
                                        method="POST"
                                        onsubmit="return confirm('Aktifkan kembali akun ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-block btn-unblock">Aktifkan Akun</button>
                                    </form>
                                    @endif
                                @elseif($member->id !== auth()->id() && (! $member->isSystemAdmin() || auth()->user()->isSuperAdmin()))
                                <form action="{{ route('admin.members.block', ['user' => $member->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Blokir akun ini? Pengguna tidak akan bisa login.')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="reason" value="Diblokir oleh administrator.">
                                    <button type="submit" class="btn-block btn-block-danger">Blokir Akun</button>
                                </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                    @endif

                    @empty
                    @endforelse

                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <strong>Belum ada data anggota</strong>
                                Data keanggotaan organisasi belum tersedia.
                            </div>
                        </td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection