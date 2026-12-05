
@extends('layouts.admin')

@section('title', 'Data Divisi')
@section('header', 'Data Divisi')
@section('subtitle', 'Kelola daftar divisi dalam organisasi.')

@section('content')
<style>
    .division-card {
        background: #fff;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 3px 14px rgba(0,0,0,.05);
    }
    .division-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }
    .division-toolbar select {
        min-width: 220px;
        padding: 11px 14px;
        border: 1px solid #dce2ec;
        border-radius: 8px;
        background: white;
    }
    .btn-primary {
        display: inline-block;
        background: #173b82;
        color: white;
        padding: 11px 17px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }
    .division-table {
        width: 100%;
        border-collapse: collapse;
    }
    .division-table th {
        color: #64748b;
        font-size: 12px;
        text-align: left;
        padding: 14px 12px;
        background: #f7f9fc;
    }
    .division-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f5;
        color: #334155;
        font-size: 14px;
    }
    .status-active {
        color: #15803d;
        background: #dcfce7;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
    }
    .status-inactive {
        color: #b91c1c;
        background: #fee2e2;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
    }
    .btn-edit, .btn-delete {
        border: none;
        border-radius: 6px;
        padding: 7px 10px;
        cursor: pointer;
        text-decoration: none;
        font-size: 12px;
        display: inline-block;
    }
    .btn-edit {
        background: #e8efff;
        color: #173b82;
    }
    .btn-delete {
        background: #fee2e2;
        color: #b91c1c;
    }
    .btn-activate {
        background: #dcfce7;
        color: #166534;
        border: none;
        border-radius: 6px;
        padding: 7px 10px;
        cursor: pointer;
        font-size: 12px;
        display: inline-block;
    }
    .success-message {
        background: #dcfce7;
        color: #166534;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 18px;
    }
    .table-wrapper {
        overflow-x: auto;
    }
</style>

<div class="division-card">

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="division-toolbar">
        <form method="GET" action="{{ route('admin.divisions.index') }}">
            <select name="organization_id" onchange="this.form.submit()">
                <option value="">Semua Organisasi</option>
                @foreach($organizations as $org)
                    <option value="{{ $org->id }}"
                        {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                        {{ $org->name }}
                    </option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('admin.divisions.create') }}" class="btn-primary">
            + Tambah Divisi
        </a>
    </div>

    <div class="table-wrapper">
        <table class="division-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA DIVISI</th>
                    <th>ORGANISASI</th>
                    <th>DESKRIPSI</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($divisions as $index => $division)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $division->name }}</strong></td>
                        <td>{{ $division->organization->name ?? '-' }}</td>
                        <td>{{ $division->description ?: '-' }}</td>
                        <td>
                            @if($division->is_active)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.divisions.edit', $division->id) }}"
                               class="btn-edit">Edit</a>

                            @if($division->is_active)
                                <form action="{{ route('admin.divisions.destroy', $division->id) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Yakin ingin menonaktifkan divisi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        Nonaktifkan
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.divisions.activate', $division) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Aktifkan kembali divisi ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-activate">
                                        Aktifkan kembali
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:30px;color:#64748b">
                            Belum ada data divisi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
