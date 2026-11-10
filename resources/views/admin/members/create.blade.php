@extends('layouts.admin')

@section('title', 'Tambah Anggota')
@section('header', 'Tambah Anggota')
@section('subtitle', 'Tambahkan pengguna dan daftarkan ke organisasi')

@section('content')

<style>
    .form-page {
        min-height: calc(100vh - 100px);
        padding: 28px;
        display: flex;
        justify-content: center;
        align-items: center;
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
    .form-group select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        font-size: 13px;
        box-sizing: border-box;
        background: white;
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

        <h2>Form Tambah Anggota</h2>
        <p class="form-description">
            Isi informasi akun dan tentukan organisasi serta peran anggota.
        </p>

        @if($errors->any())
        <div style="background:#fff0f0;color:#b91c1c;padding:13px;border-radius:8px;margin-bottom:20px;font-size:13px;">
            Periksa kembali data yang kamu masukkan.
        </div>
        @endif

        <form action="{{ route('admin.members.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap" required>
                @error('name')
                <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com" required>
                @error('email')
                <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Minimal 8 karakter" required>
                @error('password')
                <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Organisasi</label>
                <select name="organization_id" required>
                    <option value="">Pilih Organisasi</option>
                    @foreach($organizations as $item)
                    <option value="{{ $item->id }}"
                        {{ old('organization_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }}
                    </option>
                    @endforeach
                </select>
                @error('organization_id')
                <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Peran Anggota</label>
                <select name="role_id" required>
                    <option value="">Pilih Peran</option>
                    @foreach($roles as $role)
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
                <button type="submit" class="btn-save">
                    Simpan Anggota
                </button>

                <a href="{{ route('admin.members.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection