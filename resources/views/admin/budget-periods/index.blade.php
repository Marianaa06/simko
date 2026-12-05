
@extends('layouts.admin')

@section('title', 'Periode Anggaran')
@section('header', 'Periode Anggaran')
@section('subtitle', 'Kelola periode keuangan setiap organisasi.')

@section('content')
<style>
    .period-card {
        background: #fff;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 3px 14px rgba(0,0,0,.05);
    }
    .period-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }
    .period-toolbar select {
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
    .period-table {
        width: 100%;
        border-collapse: collapse;
    }
    .period-table th {
        color: #64748b;
        font-size: 12px;
        text-align: left;
        padding: 14px 12px;
        background: #f7f9fc;
    }
    .period-table td {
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

<div class="period-card">

    @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
    @endif

    <div class="period-toolbar">
        <form method="GET" action="{{ route('admin.budget-periods.index') }}">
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

        <a href="{{ route('admin.budget-periods.create') }}" class="btn-primary">
            + Tambah Periode
        </a>
    </div>

    <div class="table-wrapper">
        <table class="period-table">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA PERIODE</th>
                    <th>ORGANISASI</th>
                    <th>TANGGAL MULAI</th>
                    <th>TANGGAL SELESAI</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($budgetPeriods as $index => $period)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $period->name }}</strong></td>
                        <td>{{ $period->organization->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($period->start_date)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($period->end_date)->format('d/m/Y') }}</td>
                        <td>
                            @if($period->is_active)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.budget-periods.edit', $period->id) }}"
                               class="btn-edit">Edit</a>

                            @if($period->is_active)
                                <form action="{{ route('admin.budget-periods.destroy', $period->id) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Yakin ingin menonaktifkan periode ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        Nonaktifkan
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.budget-periods.activate', $period) }}"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Aktifkan kembali periode anggaran ini?')">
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
                        <td colspan="7" style="text-align:center;padding:30px;color:#64748b">
                            Belum ada periode anggaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
