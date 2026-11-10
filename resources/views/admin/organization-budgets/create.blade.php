@extends('layouts.admin')

@section('title', 'Tambah Alokasi Anggaran')
@section('page-title', 'Tambah Alokasi Anggaran')

@push('styles')
<style>
    .ob-form-page {
        color: #263449;
    }

    .ob-form-hero {
        padding: 24px;
        border-radius: 15px;
        color: white;
        background: linear-gradient(120deg, #173b82, #2862bd);
        margin: 0 auto 22px;
        max-width: 700px;
    }

    .ob-form-hero h2 {
        margin: 0 0 8px;
        font-size: 23px;
    }

    .ob-form-hero p {
        margin: 0;
        opacity: .9;
    }

    .ob-form-panel {
        background: white;
        border: 1px solid #e7ebf2;
        border-radius: 14px;
        padding: 28px;
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
        box-sizing: border-box;
    }

    .ob-field {
        margin-bottom: 20px;
    }

    .ob-field label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 600;
    }

    .ob-field input,
    .ob-field select,
    .ob-field textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dce2ec;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        outline: none;
    }

    .ob-field input:focus,
    .ob-field select:focus,
    .ob-field textarea:focus {
        border-color: #2862bd;
        box-shadow: 0 0 0 3px rgba(40, 98, 189, .1);
    }

    .ob-field textarea {
        min-height: 110px;
        resize: vertical;
    }

    .ob-required {
        color: #dc3545;
    }

    .ob-error {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
    }

    .ob-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
    }

    .ob-button {
        border: 0;
        display: inline-block;
        padding: 11px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .ob-save {
        background: #173b82;
        color: white;
    }

    .ob-save:hover {
        background: #2455a5;
    }

    .ob-cancel {
        background: #edf0f5;
        color: #475569;
    }

    .ob-cancel:hover {
        background: #dfe5ee;
    }

    .ob-note {
        color: #718096;
        font-size: 12px;
        margin-top: 7px;
    }
</style>
@endpush

@section('content')
<div class="ob-form-page">

    <div class="ob-form-hero">
        <h2>Tambah Alokasi Anggaran</h2>
        <p>Tetapkan nominal anggaran resmi untuk periode organisasi.</p>
    </div>

    <div class="ob-form-panel">

        <form action="{{ route('admin.organization-budgets.store') }}" method="POST">
            @csrf

            <div class="ob-field">
                <label>Periode Anggaran <span class="ob-required">*</span></label>

                <select name="budget_period_id" required>
                    <option value="">-- Pilih Periode Anggaran --</option>

                    @foreach ($periods as $period)
                    <option value="{{ $period->id }}"
                        {{ old('budget_period_id') == $period->id ? 'selected' : '' }}>
                        {{ $period->name }}
                    </option>
                    @endforeach
                </select>

                @error('budget_period_id')
                <div class="ob-error">{{ $message }}</div>
                @enderror

                @if ($periods->isEmpty())
                <div class="ob-error">
                    Belum ada periode anggaran. Buat periode terlebih dahulu melalui menu Periode Anggaran.
                </div>
                @endif
            </div>

            <div class="ob-field">
                <label>Total Anggaran (Rp) <span class="ob-required">*</span></label>

                <input
                    type="number"
                    name="total_amount"
                    value="{{ old('total_amount') }}"
                    min="1"
                    max="9999999999999"
                    step="0.01"
                    placeholder="Contoh: 50000000"
                    required>

                <div class="ob-note">
                    Masukkan nominal dalam angka tanpa tanda titik atau simbol rupiah.
                </div>

                @error('total_amount')
                <div class="ob-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="ob-field">
                <label>Keterangan</label>

                <textarea
                    name="description"
                    placeholder="Tuliskan keterangan atau sumber anggaran...">{{ old('description') }}</textarea>

                @error('description')
                <div class="ob-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="ob-actions">
                <button type="submit" class="ob-button ob-save"
                    {{ $periods->isEmpty() ? 'disabled' : '' }}>
                    Simpan Alokasi
                </button>

                <a href="{{ route('admin.organization-budgets.index') }}"
                    class="ob-button ob-cancel">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>
@endsection