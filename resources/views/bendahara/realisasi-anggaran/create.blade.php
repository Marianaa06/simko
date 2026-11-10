
@extends('layouts.bendahara')

@section('title', 'Catat Realisasi Anggaran')
@section('page-title', 'Catat Realisasi Anggaran')

@section('content')

<style>
    .realization-container {
        max-width: 850px;
        margin: 0 auto;
    }

    .realization-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 14px;
        padding: 26px;
        margin-bottom: 22px;
    }

    .realization-card h3 {
        color: #172b4d;
        font-size: 17px;
        margin-bottom: 20px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .info-item small {
        display: block;
        color: #718096;
        margin-bottom: 6px;
    }

    .info-item strong {
        color: #243b53;
        font-size: 14px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #334155;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dce3ec;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
    }

    .form-control:focus {
        border-color: #4361ee;
        box-shadow: 0 0 0 3px rgba(67, 97, 238, .1);
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .amount-info {
        background: #f1f5ff;
        padding: 16px;
        border-radius: 10px;
        margin-bottom: 22px;
    }

    .amount-info small {
        color: #64748b;
    }

    .amount-info strong {
        display: block;
        font-size: 22px;
        color: #2946b8;
        margin-top: 5px;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .btn {
        padding: 11px 18px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-back {
        background: #edf1f7;
        color: #475569;
    }

    .btn-submit {
        background: #2946b8;
        color: #fff;
    }

    .error-message {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    @media(max-width: 600px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .realization-card {
            padding: 18px;
        }
    }
</style>

<div class="realization-container">

    <div class="realization-card">
        <h3>Informasi Pengajuan Dana</h3>

        <div class="info-grid">
            <div class="info-item">
                <small>Nomor Pengajuan</small>
                <strong>{{ $budgetRequest->request_number }}</strong>
            </div>

            <div class="info-item">
                <small>Nama Kegiatan</small>
                <strong>{{ $budgetRequest->title }}</strong>
            </div>

            <div class="info-item">
                <small>Pengaju</small>
                <strong>{{ $budgetRequest->user->name ?? '-' }}</strong>
            </div>

            <div class="info-item">
                <small>Kategori Anggaran</small>
                <strong>{{ $budgetRequest->budgetCategory->name ?? '-' }}</strong>
            </div>

            <div class="info-item">
                <small>Tanggal Pencairan</small>
                <strong>{{ $disbursement->disbursed_at?->format('d M Y') ?? '-' }}</strong>
            </div>

            <div class="info-item">
                <small>Status Pengajuan</small>
                <strong>{{ ucfirst($budgetRequest->status) }}</strong>
            </div>
        </div>
    </div>

    <div class="realization-card">
        <h3>Formulir Realisasi Anggaran</h3>

        <div class="amount-info">
            <small>Total Dana yang Dicairkan</small>
            <strong>Rp {{ number_format($disbursement->amount, 0, ',', '.') }}</strong>
        </div>

        <form action="{{ route('bendahara.realisasi-anggaran.store', $budgetRequest->id) }}"
              method="POST">

            @csrf

            <div class="form-group">
                <label for="realized_amount">Jumlah Dana yang Direalisasikan</label>

                <input
                    type="number"
                    name="realized_amount"
                    id="realized_amount"
                    class="form-control"
                    min="1"
                    max="{{ $disbursement->amount }}"
                    step="0.01"
                    value="{{ old('realized_amount') }}"
                    placeholder="Masukkan jumlah dana"
                    required
                >

                @error('realized_amount')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="realization_date">Tanggal Realisasi</label>

                <input
                    type="date"
                    name="realization_date"
                    id="realization_date"
                    class="form-control"
                    value="{{ old('realization_date', date('Y-m-d')) }}"
                    required
                >

                @error('realization_date')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Keterangan Penggunaan Dana</label>

                <textarea
                    name="description"
                    id="description"
                    class="form-control"
                    placeholder="Contoh: Pembelian konsumsi, ATK, transportasi, dan kebutuhan kegiatan lainnya."
                    required
                >{{ old('description') }}</textarea>

                @error('description')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('bendahara.realisasi-anggaran.index') }}"
                   class="btn btn-back">
                    Batal
                </a>

                <button type="submit" class="btn btn-submit">
                    Simpan Realisasi
                </button>
            </div>

        </form>
    </div>

</div>

@endsection
