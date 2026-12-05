
@extends('layouts.admin')

@section('title', 'Kategori Anggaran')
@section('header', 'Kategori Anggaran')
@section('subtitle', 'Kelola kategori pengeluaran setiap organisasi.')

@section('content')

<style>
    .category-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .category-filter {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .category-filter select {
        min-width: 220px;
        padding: 11px 14px;
        border: 1px solid #dce3ef;
        border-radius: 9px;
        background: white;
    }

    .category-btn {
        display: inline-block;
        padding: 11px 17px;
        border: none;
        border-radius: 9px;
        background: #173b82;
        color: white;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
    }

    .category-btn:hover {
        background: #102d65;
        color: white;
    }

    .category-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    .category-table th,
    .category-table td {
        padding: 15px 13px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
        font-size: 13px;
    }

    .category-table th {
        color: #64748b;
        font-weight: 600;
        background: #f8fafc;
    }

    .category-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .category-active {
        background: #dcfce7;
        color: #166534;
    }

    .category-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .category-action {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .category-edit {
        color: #173b82;
        text-decoration: none;
        font-weight: 600;
    }

    .category-delete {
        border: none;
        background: none;
        color: #dc2626;
        cursor: pointer;
        font-size: 13px;
    }

    .category-activate {
        border: none;
        background: none;
        color: #16a34a;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .category-empty {
        text-align: center !important;
        color: #94a3b8;
        padding: 30px !important;
    }

    .category-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 9px;
        background: #dcfce7;
        color: #166534;
        font-size: 13px;
    }

    .category-error {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 9px;
        background: #fee2e2;
        color: #991b1b;
        font-size: 13px;
    }
</style>

@if(session('success'))
    <div class="category-alert">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="category-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="category-toolbar">

    <form action="{{ route('admin.budget-categories.index') }}"
          method="GET"
          class="category-filter">

        <select name="organization_id">
            <option value="">Semua Organisasi</option>

            @foreach($organizations as $org)
                <option value="{{ $org->id }}"
                    {{ request('organization_id') == $org->id ? 'selected' : '' }}>
                    {{ $org->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="category-btn">
            Filter
        </button>
    </form>

    <a href="{{ route('admin.budget-categories.create') }}"
       class="category-btn">
        + Tambah Kategori
    </a>

</div>

<div style="background:white; border-radius:12px; overflow-x:auto;">

    <table class="category-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA KATEGORI</th>
                <th>ORGANISASI</th>
                <th>DESKRIPSI</th>
                <th>STATUS</th>
                <th>AKSI</th>
            </tr>
        </thead>

        <tbody>
            @forelse($categories as $index => $category)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td>
                        <strong>{{ $category->name }}</strong>
                    </td>

                    <td>{{ $category->organization->name ?? '-' }}</td>

                    <td>{{ $category->description ?: '-' }}</td>

                    <td>
                        @if($category->is_active)
                            <span class="category-status category-active">
                                Aktif
                            </span>
                        @else
                            <span class="category-status category-inactive">
                                Nonaktif
                            </span>
                        @endif
                    </td>

                    <td>
                        <div class="category-action">

                            <a href="{{ route('admin.budget-categories.edit', $category->id) }}"
                               class="category-edit">
                                Edit
                            </a>

                            @if($category->is_active)
                                <form action="{{ route('admin.budget-categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menonaktifkan kategori ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="category-delete">
                                        Nonaktifkan
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.budget-categories.activate', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Aktifkan kembali kategori anggaran ini?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="category-activate">
                                        Aktifkan kembali
                                    </button>
                                </form>
                            @endif

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="category-empty">
                        Belum ada kategori anggaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

@endsection
