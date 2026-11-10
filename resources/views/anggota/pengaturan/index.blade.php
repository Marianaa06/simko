@extends('layouts.anggota')

@section('title', 'Pengaturan Akun')
@section('page-title', 'Pengaturan Akun')
@section('page-description', 'Kelola informasi profil dan keamanan akun Anda.')

@section('content')

<style>
    .setting-card {
        background: #fff;
        border: 1px solid #eeeaf5;
        border-radius: 14px;
        padding: 24px;
        margin-bottom: 22px;
    }

    .setting-heading {
        font-size: 17px;
        font-weight: 700;
        color: #30264a;
        margin-bottom: 5px;
    }

    .setting-description {
        color: #888398;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .setting-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #514966;
        margin-bottom: 8px;
    }

    .setting-input {
        width: 100%;
        border: 1px solid #e5e0ed;
        border-radius: 9px;
        padding: 11px 13px;
        font-size: 14px;
        outline: none;
        margin-bottom: 17px;
    }

    .setting-input:focus {
        border-color: #7653c7;
        box-shadow: 0 0 0 3px rgba(118, 83, 199, .1);
    }

    .setting-button {
        background: #7653c7;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 19px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .setting-button:hover {
        background: #6542b5;
    }

    .setting-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: -12px;
        margin-bottom: 13px;
    }
</style>

<div class="setting-card">
    <div class="setting-heading">
        <i class="fas fa-user-circle"></i> Informasi Profil
    </div>
    <div class="setting-description">
        Perbarui nama dan alamat email yang digunakan pada akun SIMKO.
    </div>

    <form action="{{ route('anggota.pengaturan.update') }}" method="POST">
        @csrf
        @method('PUT')

        <label class="setting-label">Nama Lengkap</label>
        <input type="text" name="name" class="setting-input"
            value="{{ old('name', $user->name) }}" required>
        @error('name')
        <div class="setting-error">{{ $message }}</div>
        @enderror

        <label class="setting-label">Alamat Email</label>
        <input type="email" name="email" class="setting-input"
            value="{{ old('email', $user->email) }}" required>
        @error('email')
        <div class="setting-error">{{ $message }}</div>
        @enderror

        <button type="submit" class="setting-button">
            <i class="fas fa-save"></i> Simpan Perubahan
        </button>
    </form>
</div>

<div class="setting-card">
    <div class="setting-heading">
        <i class="fas fa-lock"></i> Keamanan Akun
    </div>
    <div class="setting-description">
        Kosongkan bagian kata sandi jika tidak ingin mengubahnya.
    </div>

    <form action="{{ route('anggota.pengaturan.update') }}" method="POST">
        @csrf
        @method('PUT')

        <input type="hidden" name="name" value="{{ $user->name }}">
        <input type="hidden" name="email" value="{{ $user->email }}">

        <label class="setting-label">Kata Sandi Baru</label>
        <input type="password" name="password" class="setting-input"
            placeholder="Minimal 8 karakter">
        @error('password')
        <div class="setting-error">{{ $message }}</div>
        @enderror

        <label class="setting-label">Konfirmasi Kata Sandi Baru</label>
        <input type="password" name="password_confirmation" class="setting-input"
            placeholder="Masukkan ulang kata sandi baru">

        <button type="submit" class="setting-button">
            <i class="fas fa-key"></i> Perbarui Kata Sandi
        </button>
    </form>
</div>

@endsection