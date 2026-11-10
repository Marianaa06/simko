
@extends('layouts.admin')

@section('title', 'Edit Anggota')
@section('header', 'Edit Anggota')
@section('subtitle', 'Perbarui informasi akun anggota SIMKO')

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

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        font-size: 13px;
        box-sizing: border-box;
    }

    .form-group input:focus {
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

        <h2>Form Edit Anggota</h2>
        <p class="form-description">
            Perbarui nama dan alamat email anggota.
        </p>

        @if($errors->any())
            <div style="background:#fff0f0;color:#b91c1c;padding:13px;border-radius:8px;margin-bottom:20px;font-size:13px;">
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        <form action="{{ route('admin.members.update', ['member' => $user->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                >
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.members.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
