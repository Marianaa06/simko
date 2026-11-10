
@extends('layouts.admin')

@section('title', 'Buat Pengajuan Anggaran')

@section('content')
<div class="page-header">
    <div>
        <h1>Buat Pengajuan Anggaran</h1>
        <p>Isi formulir untuk mengajukan kebutuhan anggaran organisasi.</p>
    </div>
    <a href="{{ route('budget-requests.index') }}" class="btn-secondary">
        Kembali
    </a>
</div>

<div class="card">
    <form action="{{ route('budget-requests.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="budget_period_id">Periode Anggaran</label>
            <select name="budget_period_id" id="budget_period_id" required>
                <option value="">-- Pilih Periode --</option>
                @foreach ($budgetPeriods as $period)
                    <option value="{{ $period->id }}" @selected(old('budget_period_id') == $period->id)>
                        {{ $period->name }}
                    </option>
                @endforeach
            </select>
            @error('budget_period_id') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="division_id">Divisi</label>
            <select name="division_id" id="division_id" required>
                <option value="">-- Pilih Divisi --</option>
                @foreach ($divisions as $division)
                    <option value="{{ $division->id }}" @selected(old('division_id') == $division->id)>
                        {{ $division->name }}
                    </option>
                @endforeach
            </select>
            @error('division_id') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="budget_category_id">Kategori Anggaran</label>
            <select name="budget_category_id" id="budget_category_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('budget_category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('budget_category_id') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="title">Nama Kegiatan / Keperluan</label>
            <input type="text" name="title" id="title"
                   value="{{ old('title') }}" required maxlength="255"
                   placeholder="Contoh: Seminar Nasional Teknologi">
            @error('title') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Pengajuan</label>
            <textarea name="description" id="description" rows="4" required
                      placeholder="Jelaskan tujuan dan rincian kebutuhan anggaran...">{{ old('description') }}</textarea>
            @error('description') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="requested_amount">Jumlah Anggaran (Rp)</label>
            <input type="number" name="requested_amount" id="requested_amount"
                   value="{{ old('requested_amount') }}" required min="1" step="0.01"
                   placeholder="Contoh: 5000000">
            @error('requested_amount') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-group">
            <label for="activity_date">Tanggal Kegiatan</label>
            <input type="date" name="activity_date" id="activity_date"
                   value="{{ old('activity_date') }}">
            @error('activity_date') <small class="error">{{ $message }}</small> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Kirim Pengajuan</button>
            <a href="{{ route('budget-requests.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<style>
    .form-group { margin-bottom: 20px; }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #253858;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #d5dbea;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #173b82;
    }
    .error { display: block; color: #dc2626; margin-top: 6px; }
    .form-actions { display: flex; gap: 10px; margin-top: 25px; }
    .btn-primary, .btn-secondary {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        font-size: 14px;
    }
    .btn-primary { background: #173b82; color: white; }
    .btn-secondary { background: #e9edf5; color: #253858; }
</style>
@endsection
