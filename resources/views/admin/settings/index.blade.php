@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<div class="page-header">
    <div>
        <h1>Pengaturan</h1>
        <p>Kelola pengaturan organisasi dan sistem keuangan.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert-error">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="settings-grid">

    <div class="settings-card">
        <div class="card-header">
            <div>
                <h2>Pengaturan Organisasi</h2>
                <p>{{ $organization->name }}</p>
            </div>
            <div class="card-icon"><i class="fas fa-gear"></i></div>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="currency">Mata Uang</label>

                <select name="currency" id="currency">
                    <option value="IDR" {{ old('currency', $setting->currency) === 'IDR' ? 'selected' : '' }}>
                        IDR - Rupiah Indonesia
                    </option>

                    <option value="USD" {{ old('currency', $setting->currency) === 'USD' ? 'selected' : '' }}>
                        USD - Dollar Amerika
                    </option>
                </select>

                <small>
                    Mata uang yang digunakan dalam pencatatan keuangan organisasi.
                </small>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input
                        type="checkbox"
                        name="budget_approval_required"
                        value="1"
                        {{ old('budget_approval_required', $setting->budget_approval_required) ? 'checked' : '' }}
                    >

                    <span>
                        Wajibkan persetujuan anggaran
                    </span>
                </label>

                <small>
                    Jika aktif, pengajuan anggaran harus melalui proses persetujuan
                    sebelum dapat diproses lebih lanjut.
                </small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-floppy-disk"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

    <div class="settings-card">
        <div class="card-header">
            <div>
                <h2>Informasi Organisasi</h2>
                <p>Informasi organisasi yang sedang aktif.</p>
            </div>
            <div class="card-icon"><i class="fas fa-building"></i></div>
        </div>

        <div class="info-list">

            <div class="info-item">
                <span class="info-label">Nama Organisasi</span>
                <span class="info-value">
                    {{ $organization->name }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Slug</span>
                <span class="info-value">
                    {{ $organization->slug }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Jenis Organisasi</span>
                <span class="info-value">
                    {{ $organization->type ?? '-' }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Status</span>
                <span class="status-badge {{ $organization->is_active ? 'active' : 'inactive' }}">
                    {{ $organization->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

        </div>
    </div>

</div>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .page-header h1 {
        margin: 0 0 6px;
        color: #173b82;
        font-size: 28px;
    }

    .page-header p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
    }

    .alert-success {
        background: #ecfdf3;
        border: 1px solid #a7f3d0;
        color: #047857;
        padding: 14px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        padding: 14px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .alert-error ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    .settings-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(280px, 1fr);
        gap: 20px;
    }

    .settings-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 16px rgba(23, 59, 130, 0.08);
        border: 1px solid #e5e7eb;
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-header h2 {
        margin: 0 0 5px;
        color: #173b82;
        font-size: 19px;
    }

    .card-header p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }

    .card-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eef4ff;
        border-radius: 10px;
        font-size: 20px;
        flex-shrink: 0;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label:not(.checkbox-label) {
        display: block;
        margin-bottom: 8px;
        color: #374151;
        font-size: 14px;
        font-weight: 600;
    }

    .form-group select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #ffffff;
        color: #111827;
        font-size: 14px;
        outline: none;
    }

    .form-group select:focus {
        border-color: #173b82;
        box-shadow: 0 0 0 3px rgba(23, 59, 130, 0.1);
    }

    .form-group small {
        display: block;
        margin-top: 7px;
        color: #6b7280;
        font-size: 12px;
        line-height: 1.5;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        color: #374151;
        font-size: 14px;
        font-weight: 600;
    }

    .checkbox-label input {
        width: 17px;
        height: 17px;
        accent-color: #173b82;
        cursor: pointer;
    }

    .form-actions {
        margin-top: 28px;
        padding-top: 18px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-primary {
        border: none;
        background: #173b82;
        color: #ffffff;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-primary:hover {
        background: #102f6b;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 15px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .info-item:first-child {
        padding-top: 0;
    }

    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .info-label {
        color: #6b7280;
        font-size: 13px;
    }

    .info-value {
        color: #111827;
        font-size: 14px;
        font-weight: 600;
        text-align: right;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-badge.active {
        background: #dcfce7;
        color: #15803d;
    }

    .status-badge.inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    @media (max-width: 900px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection