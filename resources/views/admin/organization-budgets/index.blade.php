
@extends('layouts.admin')

@section('title', 'Alokasi Anggaran')
@section('page-title', 'Alokasi Anggaran')

@push('styles')
<style>
    .ob-page { color: #263449; }
    .ob-hero {
        padding: 24px;
        border-radius: 15px;
        color: white;
        background: linear-gradient(120deg, #173b82, #2862bd);
        margin-bottom: 22px;
    }
    .ob-hero h2 { margin: 0 0 8px; font-size: 23px; }
    .ob-hero p { margin: 0; opacity: .9; }
    .ob-panel {
        background: white;
        border: 1px solid #e7ebf2;
        border-radius: 14px;
        padding: 20px;
    }
    .ob-panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .ob-panel-heading h3 { margin: 0; font-size: 18px; }
    .ob-button {
        display: inline-block;
        padding: 10px 15px;
        background: #173b82;
        color: white;
        border-radius: 8px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
    }
    .ob-button:hover { background: #2455a5; color: white; }
    .ob-table-wrap { overflow-x: auto; }
    .ob-table { width: 100%; border-collapse: collapse; min-width: 650px; }
    .ob-table th, .ob-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
        font-size: 14px;
    }
    .ob-table th { background: #f8faff; color: #718096; }
    .ob-action {
        color: #2455a5;
        font-weight: 600;
        text-decoration: none;
    }
    .ob-empty { text-align: center !important; padding: 35px !important; color: #718096; }
    .ob-alert {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 16px;
        background: #e8f7ee;
        color: #16834a;
    }
    .ob-pagination { margin-top: 18px; }
</style>
@endpush

@section('content')
<div class="ob-page">

    <div class="ob-hero">
        <h2>Alokasi Anggaran Organisasi</h2>
        <p>Kelola nominal anggaran resmi untuk setiap periode organisasi.</p>
    </div>

    @if (session('success'))
        <div class="ob-alert">{{ session('success') }}</div>
    @endif

    <div class="ob-panel">
        <div class="ob-panel-heading">
            <h3>Daftar Alokasi Anggaran</h3>
            <a href="{{ route('admin.organization-budgets.create') }}" class="ob-button">
                + Tambah Alokasi
            </a>
        </div>

        <div class="ob-table-wrap">
            <table class="ob-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Periode Anggaran</th>
                        <th>Total Anggaran</th>
                        <th>Keterangan</th>
                        <th>Dibuat Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($budgets as $budget)
                        <tr>
                            <td>{{ $budgets->firstItem() + $loop->index }}</td>
                            <td>{{ $budget->budgetPeriod->name ?? '-' }}</td>
                            <td>
                                Rp {{ number_format((float) $budget->total_amount, 0, ',', '.') }}
                            </td>
                            <td>{{ $budget->description ?: '-' }}</td>
                            <td>{{ $budget->created_at?->format('d/m/Y') }}</td>
                            <td>
                                <a class="ob-action"
                                   href="{{ route('admin.organization-budgets.edit', $budget) }}">
                                    Ubah
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="ob-empty">
                                Belum ada alokasi anggaran. Klik tombol Tambah Alokasi untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="ob-pagination">
            {{ $budgets->links() }}
        </div>
    </div>
</div>
@endsection
