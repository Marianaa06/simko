@extends('layouts.bendahara')

@section('title', 'Catat Pengembalian Dana')
@section('page-title', 'Catat Pengembalian Dana')

@section('content')

@php
$formatRupiah = fn($angka) => 'Rp ' . number_format((float) $angka, 0, ',', '.');
@endphp

<style>
    .return-form-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .return-form-card {
        background: #fff;
        border: 1px solid #e5eaf2;
        border-radius: 16px;
        overflow: hidden;
    }

    .return-form-header {
        padding: 24px 28px;
        background: linear-gradient(120deg, #172554, #2563eb);
        color: #fff;
    }

    .return-form-header h2 {
        font-size: 20px;
        margin-bottom: 7px;
    }

    .return-form-header p {
        font-size: 12px;
        opacity: .9;
    }

    .return-form-body {
        padding: 28px;
    }

    .request-info {
        background: #f8fafc;
        border: 1px solid #e5eaf2;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }

    .request-info h3 {
        font-size: 15px;
        color: #172554;
        margin-bottom: 16px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .info-item small {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .info-item strong {
        color: #172554;
        font-size: 13px;
    }

    .remaining-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        padding: 17px 20px;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .remaining-box small {
        display: block;
        color: #1e40af;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .remaining-box h3 {
        color: #1d4ed8;
        font-size: 24px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 12px 14px;
        font-size: 13px;
        color: #334155;
        outline: none;
        background: #fff;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .form-hint {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 6px;
    }

    .field-error {
        color: #dc2626;
        font-size: 11px;
        margin-top: 6px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid #e5eaf2;
    }

    .btn-return {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 9px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
    }

    .btn-submit {
        background: #2563eb;
        color: #fff;
    }

    .btn-submit:hover {
        background: #1d4ed8;
    }

    @media (max-width: 600px) {
        .return-form-body {
            padding: 18px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-return {
            width: 100%;
        }
    }
</style>

<div class="return-form-page">

    <div class="return-form-card">

        <div class="return-form-header">
            <h2>Form Pengembalian Dana</h2>
            <p>Catat sisa dana kegiatan yang dikembalikan ke kas organisasi.</p>
        </div>

        <div class="return-form-body">

            <div class="request-info">
                <h3>Informasi Kegiatan</h3>

                <div class="info-grid">
                    <div class="info-item">
                        <small>Nama Kegiatan</small>
                        <strong>{{ $budgetRequest->title }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Nomor Pengajuan</small>
                        <strong>{{ $budgetRequest->request_number }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Pengaju</small>
                        <strong>{{ $budgetRequest->user->name ?? '-' }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Periode Anggaran</small>
                        <strong>{{ $budgetRequest->budgetPeriod->name ?? '-' }}</strong>
                    </div>
                </div>
            </div>

            <div class="remaining-box">
                <small>Sisa Dana yang Dapat Dikembalikan</small>
                <h3>{{ $formatRupiah($remainingAmount) }}</h3>
            </div>

            <form action="{{ route('bendahara.pengembalian-dana.store', $budgetRequest->id) }}"
                method="POST">

                @csrf

                <div class="form-group">
                    <label for="amount">Nominal Pengembalian (Rp)</label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        class="form-control"
                        min="1"
                        max="{{ $remainingAmount }}"
                        step="0.01"
                        value="{{ old('amount') }}"
                        placeholder="Masukkan nominal pengembalian"
                        required>

                    <span class="form-hint">
                        Maksimal {{ $formatRupiah($remainingAmount) }}.
                    </span>

                    @error('amount')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="returned_at">Tanggal Pengembalian</label>

                    <input
                        type="date"
                        id="returned_at"
                        name="returned_at"
                        class="form-control"
                        value="{{ old('returned_at', date('Y-m-d')) }}"
                        required>

                    @error('returned_at')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="notes">Catatan</label>

                    <textarea
                        id="notes"
                        name="notes"
                        class="form-control"
                        placeholder="Tuliskan keterangan pengembalian dana (opsional)">{{ old('notes') }}</textarea>

                    @error('notes')
                    <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <a href="{{ route('bendahara.pengembalian-dana.index') }}"
                        class="btn-return btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-return btn-submit">
                        <i class="fas fa-save"></i>
                        Simpan Pengembalian
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection