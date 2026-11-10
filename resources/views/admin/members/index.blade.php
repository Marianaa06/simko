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
</style>

<div class="member-page">

    <div class="member-heading">
        <div>
            <h2>Daftar Anggota</h2>
            <p>Informasi pengguna dan keanggotaan organisasi.</p>
        </div>

        <a href="{{ route('admin.members.create') }}" class="btn-add">
            + Tambah Anggota
        </a>
    </div>

    @if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="member-card">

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