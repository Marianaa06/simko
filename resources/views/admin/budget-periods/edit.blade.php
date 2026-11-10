
@extends('layouts.admin')

@section('title', 'Edit Periode Anggaran')
@section('header', 'Edit Periode Anggaran')
@section('subtitle', 'Perbarui informasi periode keuangan organisasi.')

@section('content')
<style>
    .period-form-card {
        background: #fff;
        max-width: 750px;
        margin: 0 auto;
        padding: 28px;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(0,0,0,.05);
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #334155;
        font-weight: 600;
        font-size: 14px;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce2ec;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
        background: #fff;
    }
    .form-group textarea {
        min-height: 110px;
        resize: vertical;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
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
        justify-content: flex-end;
        gap: 10px;
        margin-top: 26px;
    }
    .btn-primary {
        background: #173b82;
        color: white;
        padding: 11px 20px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        text-decoration: none;
        font-weight: 600;
    }
    .btn-secondary {
        background: #eef2f7;
        color: #475569;
        padding: 11px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
    }
</style>

<div class="period-form-card">
    <form action="{{ route('admin.budget-periods.update', $budgetPeriod->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="organization_id">Organisasi</label>
            <select name="organization_id" id="organization_id" required>
                <option value="">-- Pilih Organisasi --</option>
                @foreach($organizations as $org)
                    <option value="{{ $org->id }}"
                        {{ old('organization_id', $budgetPeriod->organization_id) == $org->id ? 'selected' : '' }}>
                        {{ $org->name }}
                    </option>
                @endforeach
            </select>
            @error('organization_id')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="name">Nama Periode Anggaran</label>
            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $budgetPeriod->name) }}"
                placeholder="Contoh: Tahun Anggaran 2026"
                required
            >
            @error('name')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="start_date">Tanggal Mulai</label>
            <input
                type="date"
                name="start_date"
                id="start_date"
                value="{{ old('start_date', $budgetPeriod->start_date?->format('Y-m-d')) }}"
                required
            >
            @error('start_date')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="end_date">Tanggal Selesai</label>
            <input
                type="date"
                name="end_date"
                id="end_date"
                value="{{ old('end_date', $budgetPeriod->end_date?->format('Y-m-d')) }}"
                required
            >
            @error('end_date')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea
                name="description"
                id="description"
                placeholder="Keterangan periode anggaran..."
            >{{ old('description', $budgetPeriod->description) }}</textarea>
            @error('description')
                <div class="form-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.budget-periods.index') }}" class="btn-secondary">
                Batal
            </a>
            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
