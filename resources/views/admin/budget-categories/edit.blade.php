@extends('layouts.admin')

@section('title', 'Edit Kategori Anggaran')
@section('header', 'Edit Kategori Anggaran')
@section('subtitle', 'Perbarui informasi kategori anggaran.')

@section('content')

<style>
    .category-form-card {
        max-width: 700px;
        margin: 0 auto;
        background: white;
        border-radius: 12px;
        padding: 28px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }

    .category-form-group {
        margin-bottom: 20px;
    }

    .category-form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .category-form-group input,
    .category-form-group select,
    .category-form-group textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #dce3ef;
        border-radius: 9px;
        font-size: 13px;
        outline: none;
    }

    .category-form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .category-form-group input:focus,
    .category-form-group select:focus,
    .category-form-group textarea:focus {
        border-color: #173b82;
    }

    .category-form-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .category-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
    }

    .category-btn {
        display: inline-block;
        padding: 11px 17px;
        border: none;
        border-radius: 9px;
        background: #173b82;
        color: white;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
    }

    .category-btn:hover {
        background: #102d65;
        color: white;
    }

    .category-btn-secondary {
        background: #e2e8f0;
        color: #334155;
    }

    .category-btn-secondary:hover {
        background: #cbd5e1;
        color: #334155;
    }
</style>

<div class="category-form-card">

    <form
        action="{{ route('admin.budget-categories.update', $budgetCategory->id) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <div class="category-form-group">
            <label for="organization_id">
                Organisasi
            </label>

            <select name="organization_id" id="organization_id" required>
                <option value="">-- Pilih Organisasi --</option>

                @foreach($organizations as $org)
                    <option
                        value="{{ $org->id }}"
                        {{ old('organization_id', $budgetCategory->organization_id) == $org->id ? 'selected' : '' }}
                    >
                        {{ $org->name }}
                    </option>
                @endforeach
            </select>

            @error('organization_id')
                <div class="category-form-error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="category-form-group">
            <label for="name">
                Nama Kategori
            </label>

            <input
                type="text"
                name="name"
                id="name"
                value="{{ old('name', $budgetCategory->name) }}"
                required
            >

            @error('name')
                <div class="category-form-error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="category-form-group">
            <label for="description">
                Deskripsi
            </label>

            <textarea
                name="description"
                id="description"
                placeholder="Masukkan deskripsi kategori (opsional)"
            >{{ old('description', $budgetCategory->description) }}</textarea>

            @error('description')
                <div class="category-form-error">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="category-form-actions">

            <a
                href="{{ route('admin.budget-categories.index') }}"
                class="category-btn category-btn-secondary"
            >
                Batal
            </a>

            <button type="submit" class="category-btn">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

@endsection