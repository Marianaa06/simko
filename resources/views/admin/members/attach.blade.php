@extends('layouts.admin')

@section('title', 'Daftarkan Pengguna ke Organisasi')
@section('header', 'Daftarkan Pengguna ke Organisasi')
@section('subtitle', 'Tetapkan akun yang sudah terdaftar sebagai anggota organisasi')

@section('content')

<style>
    .form-page {
        min-height: calc(100vh - 100px);
        padding: 28px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .form-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 28px;
        width: 100%;
        max-width: 750px;
        box-shadow: 0 3px 15px rgba(20, 40, 80, .05);
    }

    .form-card h2 {
        margin: 0 0 7px;
        color: #172b4d;
        font-size: 20px;
    }

    .form-description {
        color: #8792a5;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .filter-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 22px;
        padding-bottom: 22px;
        border-bottom: 1px solid #edf0f5;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .filter-form input,
    .filter-form select {
        padding: 12px 14px;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        font-size: 13px;
        background: white;
    }

    .form-group select,
    .filter-form select {
        width: 100%;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #173b82;
    }

    .form-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .empty-notice {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        padding: 16px;
        color: #64748b;
        font-size: 13px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .btn-save {
        background: #173b82;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-save:disabled {
        background: #94a3b8;
        cursor: not-allowed;
    }

    .btn-filter {
        background: #f1f4f9;
        color: #475569;
        border: 1px solid #dce2eb;
        padding: 12px 18px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
    }

    .btn-back {
        background: #f1f4f9;
        color: #475569;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
    }
</style>

<div class="form-page">
    <div class="form-card">

        <h2>Tetapkan Anggota dari Akun yang Sudah Ada</h2>
        <p class="form-description">
            Gunakan ini untuk pengguna yang mendaftar lewat halaman register dan belum memiliki organisasi.
        </p>

        @if ($errors->any())
            <div style="background:#fff0f0;color:#b91c1c;padding:13px;border-radius:8px;margin-bottom:20px;font-size:13px;">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form method="GET" action="{{ route('admin.members.attach') }}" class="filter-form">
            @if ($organizations->count() > 1)
                <select name="organization_id" onchange="this.form.submit()">
                    @foreach ($organizations as $item)
                        <option value="{{ $item->id }}"
                            {{ $organization?->id === $item->id ? 'selected' : '' }}>
                            {{ $item->name }}
                        </option>
                    @endforeach
                </select>
            @elseif ($organization)
                <input type="hidden" name="organization_id" value="{{ $organization->id }}">
            @endif

            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email">
            <button type="submit" class="btn-filter">Cari</button>
        </form>

        @if (! $organization)
            <div class="empty-notice">
                Belum ada organisasi aktif yang dapat dipilih. Tambahkan atau aktifkan organisasi terlebih dahulu.
            </div>
        @else
            <form method="POST" action="{{ route('admin.members.attach.store') }}">
                @csrf
                <input type="hidden" name="organization_id" value="{{ $organization->id }}">

                <div class="form-group">
                    <label>Pengguna Terdaftar</label>
                    <select name="user_id" required {{ $users->isEmpty() ? 'disabled' : '' }}>
                        @forelse ($users as $candidate)
                            <option value="{{ $candidate->id }}"
                                {{ old('user_id') == $candidate->id ? 'selected' : '' }}>
                                {{ $candidate->name }} — {{ $candidate->email }}
                            </option>
                        @empty
                            <option disabled>Tidak ada pengguna yang dapat ditambahkan</option>
                        @endforelse
                    </select>
                    @error('user_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Peran Anggota</label>
                    <select name="role_id" required>
                        <option value="">Pilih Peran</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->display_name ?? $role->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save" {{ $users->isEmpty() ? 'disabled' : '' }}>
                        Tetapkan sebagai Anggota
                    </button>

                    <a href="{{ route('admin.members.index') }}" class="btn-back">
                        Kembali
                    </a>
                </div>
            </form>
        @endif

    </div>
</div>

@endsection
