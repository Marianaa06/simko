
@extends('layouts.bendahara')

@section('title', 'Kas Organisasi')
@section('page-title', 'Kas Organisasi')

@section('content')

@php
    $formatRupiah = function ($angka) {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    };
@endphp

<style>
    .kas-page {
        color: #243247;
        font-family: 'Segoe UI', Arial, sans-serif;
    }

    .kas-heading {
        margin-bottom: 22px;
    }

    .kas-heading h2 {
        font-size: 21px;
        color: #243247;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .kas-heading p {
        color: #94a3b8;
        font-size: 12px;
        line-height: 1.7;
    }

    .kas-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .kas-stat {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        padding: 20px;
        min-width: 0;
        transition: .2s ease;
    }

    .kas-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 22px rgba(31,55,90,.07);
    }

    .kas-stat-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 19px;
        margin-bottom: 17px;
    }

    .kas-blue {
        color: #2455a6;
        background: #edf3ff;
    }

    .kas-green {
        color: #159568;
        background: #e8f8f1;
    }

    .kas-red {
        color: #dc5555;
        background: #fff0f0;
    }

    .kas-orange {
        color: #d58b18;
        background: #fff6e5;
    }

    .kas-stat-label {
        font-size: 12px;
        color: #8491a8;
        margin-bottom: 8px;
    }

    .kas-stat-value {
        font-size: 20px;
        font-weight: 750;
        color: #172554;
        overflow-wrap: anywhere;
    }

    .kas-stat-note {
        font-size: 10px;
        color: #94a3b8;
        margin-top: 8px;
    }

    .kas-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(300px, .75fr);
        gap: 20px;
        align-items: start;
    }

    .kas-panel {
        background: #fff;
        border: 1px solid #e9edf4;
        border-radius: 14px;
        padding: 23px;
        min-width: 0;
        margin-bottom: 20px;
    }

    .kas-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 21px;
    }

    .kas-panel-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: #243247;
    }

    .kas-panel-header p {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
    }

    .kas-form-group {
        margin-bottom: 16px;
    }

    .kas-form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-bottom: 8px;
    }

    .kas-form-group input,
    .kas-form-group select,
    .kas-form-group textarea {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 11px 12px;
        font-size: 12px;
        color: #334155;
        background: #fff;
        outline: none;
        font-family: inherit;
        transition: .2s ease;
    }

    .kas-form-group input:focus,
    .kas-form-group select:focus,
    .kas-form-group textarea:focus {
        border-color: #4b75bd;
        box-shadow: 0 0 0 3px rgba(37,85,166,.08);
    }

    .kas-form-group textarea {
        min-height: 85px;
        resize: vertical;
    }

    .kas-type-options {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .kas-type-option {
        position: relative;
    }

    .kas-type-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .kas-type-option label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 12px 8px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        transition: .2s ease;
    }

    .kas-type-option input:checked + label.income-label {
        color: #13845e;
        background: #e8f8f1;
        border-color: #86d5b3;
    }

    .kas-type-option input:checked + label.expense-label {
        color: #c24141;
        background: #fff0f0;
        border-color: #f2aaaa;
    }

    .kas-submit {
        width: 100%;
        border: none;
        background: linear-gradient(115deg, #173b82, #2861b5);
        color: #fff;
        padding: 13px;
        border-radius: 9px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    .kas-submit:hover {
        box-shadow: 0 5px 15px rgba(23,59,130,.2);
        transform: translateY(-1px);
    }

    .kas-alert {
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 17px;
    }

    .kas-alert-success {
        color: #13734f;
        background: #e8f8f1;
        border: 1px solid #c6efdc;
    }

    .kas-alert-error {
        color: #b42323;
        background: #fff0f0;
        border: 1px solid #ffd5d5;
    }

    .kas-error {
        color: #dc5555;
        font-size: 10px;
        margin-top: 6px;
    }

    .kas-filter {
        display: grid;
        grid-template-columns: 1.4fr 1fr 1fr 1fr auto;
        gap: 10px;
        margin-bottom: 18px;
        align-items: end;
    }

    .kas-filter-group label {
        display: block;
        font-size: 10px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 7px;
    }

    .kas-filter-group input,
    .kas-filter-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 11px;
        outline: none;
        color: #475569;
        background: #fff;
    }

    .kas-filter-button {
        padding: 10px 15px;
        border: none;
        background: #2455a6;
        color: white;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
    }

    .kas-table-wrap {
        overflow-x: auto;
        width: 100%;
    }

    .kas-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .kas-table th {
        text-align: left;
        font-size: 10px;
        color: #8491a8;
        font-weight: 700;
        padding: 13px 12px;
        background: #f8fafc;
        border-bottom: 1px solid #e9edf4;
        white-space: nowrap;
    }

    .kas-table td {
        padding: 14px 12px;
        font-size: 11px;
        color: #475569;
        border-bottom: 1px solid #edf0f5;
        vertical-align: middle;
    }

    .kas-table tbody tr:hover {
        background: #fafcff;
    }

    .kas-table tbody tr:last-child td {
        border-bottom: none;
    }

    .kas-number {
        font-weight: 700;
        color: #2455a6;
        white-space: nowrap;
    }

    .kas-transaction-name {
        font-weight: 600;
        color: #334155;
        margin-bottom: 4px;
    }

    .kas-transaction-note {
        font-size: 10px;
        color: #94a3b8;
    }

    .kas-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .kas-badge-income {
        color: #13845e;
        background: #e8f8f1;
    }

    .kas-badge-expense {
        color: #c24141;
        background: #fff0f0;
    }

    .kas-amount-income {
        color: #159568;
        font-weight: 700;
        white-space: nowrap;
    }

    .kas-amount-expense {
        color: #dc5555;
        font-weight: 700;
        white-space: nowrap;
    }

    .kas-empty {
        text-align: center;
        padding: 35px 15px;
        color: #94a3b8;
        font-size: 12px;
    }

    .kas-pagination {
        margin-top: 18px;
    }

    .kas-pagination nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .kas-pagination p {
        font-size: 11px;
        color: #64748b;
    }

    .kas-info {
        padding: 14px;
        background: #f1f6ff;
        border: 1px solid #e1eafe;
        border-radius: 10px;
        color: #53647c;
        font-size: 11px;
        line-height: 1.7;
    }

    @media(max-width: 1150px) {
        .kas-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kas-main-grid {
            grid-template-columns: 1fr;
        }

        .kas-filter {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .kas-stats {
            gap: 10px;
        }

        .kas-stat {
            padding: 15px;
        }

        .kas-stat-value {
            font-size: 16px;
        }

        .kas-panel {
            padding: 16px;
        }

        .kas-filter {
            grid-template-columns: 1fr;
        }

        .kas-heading h2 {
            font-size: 19px;
        }
    }

    @media(max-width: 380px) {
        .kas-stats {
            grid-template-columns: 1fr;
        }
    }
</style>


    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="kas-alert kas-alert-success">
            <i class="fas fa-check"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="kas-alert kas-alert-error">
            Terdapat kesalahan pada pengisian formulir. Silakan periksa kembali.
        </div>
    @endif

    {{-- Ringkasan Kas --}}
    <section class="kas-stats">

        <div class="kas-stat">
            <div class="kas-stat-icon kas-blue"><i class="fas fa-money-bill-wave"></i></div>
            <p class="kas-stat-label">Saldo Kas</p>
            <h3 class="kas-stat-value">{{ $formatRupiah($saldoKas) }}</h3>
            <p class="kas-stat-note">Pemasukan dikurangi pengeluaran</p>
        </div>

        <div class="kas-stat">
            <div class="kas-stat-icon kas-green"><i class="fas fa-arrow-trend-up"></i></div>
            <p class="kas-stat-label">Total Pemasukan</p>
            <h3 class="kas-stat-value">{{ $formatRupiah($totalPemasukan) }}</h3>
            <p class="kas-stat-note">Seluruh transaksi pemasukan</p>
        </div>

        <div class="kas-stat">
            <div class="kas-stat-icon kas-red"><i class="fas fa-arrow-trend-down"></i></div>
            <p class="kas-stat-label">Total Pengeluaran</p>
            <h3 class="kas-stat-value">{{ $formatRupiah($totalPengeluaran) }}</h3>
            <p class="kas-stat-note">Seluruh transaksi pengeluaran</p>
        </div>

        <div class="kas-stat">
            <div class="kas-stat-icon kas-orange"><i class="fas fa-clipboard-list"></i></div>
            <p class="kas-stat-label">Jumlah Transaksi</p>
            <h3 class="kas-stat-value">{{ $totalTransaksi }}</h3>
            <p class="kas-stat-note">Seluruh transaksi tercatat</p>
        </div>

    </section>

    <div class="kas-main-grid">

        {{-- Formulir Transaksi --}}
        <section class="kas-panel">

            <div class="kas-panel-header">
                <div>
                    <h3>Tambah Transaksi</h3>
                    <p>Masukkan data pemasukan atau pengeluaran kas</p>
                </div>
            </div>

            <form action="{{ route('bendahara.kas-organisasi.store') }}" method="POST">
                @csrf

                <div class="kas-form-group">
                    <label>Jenis Transaksi</label>

                    <div class="kas-type-options">
                        <div class="kas-type-option">
                            <input
                                type="radio"
                                name="type"
                                id="income"
                                value="income"
                                {{ old('type', 'income') === 'income' ? 'checked' : '' }}
                            >
                            <label for="income" class="income-label">
                                <i class="fas fa-arrow-trend-up"></i> Pemasukan
                            </label>
                        </div>

                        <div class="kas-type-option">
                            <input
                                type="radio"
                                name="type"
                                id="expense"
                                value="expense"
                                {{ old('type') === 'expense' ? 'checked' : '' }}
                            >
                            <label for="expense" class="expense-label">
                                <i class="fas fa-arrow-trend-down"></i> Pengeluaran
                            </label>
                        </div>
                    </div>

                    @error('type')
                        <div class="kas-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="kas-form-group">
                    <label for="budget_period_id">Periode Anggaran</label>

                    <select name="budget_period_id" id="budget_period_id" required>
                        <option value="">Pilih periode anggaran</option>

                        @foreach($periodeAnggaran as $periode)
                            <option
                                value="{{ $periode->id }}"
                                {{ old('budget_period_id') == $periode->id ? 'selected' : '' }}
                            >
                                {{ $periode->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('budget_period_id')
                        <div class="kas-error">{{ $message }}</div>
                    @enderror

                    @if($periodeAnggaran->isEmpty())
                        <div class="kas-error">
                            Belum ada periode anggaran aktif. Hubungi pengurus yang mengelola periode anggaran.
                        </div>
                    @endif
                </div>

                <div class="kas-form-group">
                    <label for="description">Keterangan Transaksi</label>
                    <input
                        type="text"
                        name="description"
                        id="description"
                        placeholder="Contoh: Iuran anggota atau pembelian perlengkapan"
                        value="{{ old('description') }}"
                        maxlength="255"
                        required
                    >
                    @error('description')
                        <div class="kas-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="kas-form-group">
                    <label for="amount">Jumlah Transaksi (Rp)</label>
                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        placeholder="Masukkan nominal transaksi"
                        value="{{ old('amount') }}"
                        min="0.01"
                        step="0.01"
                        required
                    >
                    @error('amount')
                        <div class="kas-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="kas-form-group">
                    <label for="transaction_date">Tanggal Transaksi</label>
                    <input
                        type="date"
                        name="transaction_date"
                        id="transaction_date"
                        value="{{ old('transaction_date', date('Y-m-d')) }}"
                        required
                    >
                    @error('transaction_date')
                        <div class="kas-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="kas-form-group">
                    <label for="notes">Catatan Tambahan (Opsional)</label>
                    <textarea
                        name="notes"
                        id="notes"
                        placeholder="Tambahkan informasi atau keterangan transaksi..."
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <div class="kas-error">{{ $message }}</div>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="kas-submit"
                    {{ $periodeAnggaran->isEmpty() ? 'disabled' : '' }}
                >
                    + Simpan Transaksi
                </button>
            </form>

        </section>

        {{-- Informasi Pengelolaan Kas --}}
        <section>

            <div class="kas-panel">
                <div class="kas-panel-header">
                    <div>
                        <h3>Informasi Pengelolaan Kas</h3>
                        <p>Hal yang perlu diperhatikan Bendahara</p>
                    </div>
                </div>

                <div class="kas-info">
                    <strong>1. Pencatatan pemasukan</strong><br>
                    Catat setiap uang yang diterima organisasi, seperti iuran, dana kegiatan, atau sumber pemasukan lainnya.
                </div>

                <div class="kas-info" style="margin-top:12px;">
                    <strong>2. Pencatatan pengeluaran</strong><br>
                    Catat setiap penggunaan dana organisasi sesuai kebutuhan dan peruntukannya.
                </div>

                <div class="kas-info" style="margin-top:12px;">
                    <strong>3. Kelengkapan transaksi</strong><br>
                    Pastikan setiap transaksi memiliki keterangan dan bukti pendukung agar dapat dipertanggungjawabkan.
                </div>
            </div>

        </section>

    </div>

    {{-- Riwayat Transaksi --}}
    <section class="kas-panel" style="margin-top:2px;">

        <div class="kas-panel-header">
            <div>
                <h3>Riwayat Transaksi Kas</h3>
                <p>Daftar seluruh pemasukan dan pengeluaran organisasi</p>
            </div>
        </div>

        {{-- Filter --}}
        <form action="{{ route('bendahara.kas-organisasi.index') }}" method="GET">
            <div class="kas-filter">

                <div class="kas-filter-group">
                    <label>Cari Transaksi</label>
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari keterangan atau nomor transaksi..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="kas-filter-group">
                    <label>Jenis Transaksi</label>
                    <select name="type">
                        <option value="">Semua Jenis</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>
                            Pemasukan
                        </option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>
                            Pengeluaran
                        </option>
                    </select>
                </div>

                <div class="kas-filter-group">
                    <label>Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}">
                </div>

                <div class="kas-filter-group">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}">
                </div>

                <button type="submit" class="kas-filter-button">
                    Cari
                </button>

            </div>
        </form>

        <div class="kas-table-wrap">
            <table class="kas-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Transaksi</th>
                        <th>Keterangan</th>
                        <th>Periode Anggaran</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Nominal</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksi as $index => $item)
                        <tr>
                            <td>{{ $transaksi->firstItem() + $index }}</td>

                            <td>
                                <span class="kas-number">
                                    {{ $item->transaction_number }}
                                </span>
                            </td>

                            <td>
                                <div class="kas-transaction-name">
                                    {{ $item->description }}
                                </div>

                                @if($item->notes)
                                    <div class="kas-transaction-note">
                                        {{ $item->notes }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                {{ $item->budgetPeriod->name ?? '-' }}
                            </td>

                            <td>
                                {{ $item->transaction_date ? $item->transaction_date->format('d/m/Y') : '-' }}
                            </td>

                            <td>
                                @if($item->type === 'income')
                                    <span class="kas-badge kas-badge-income">Pemasukan</span>
                                @else
                                    <span class="kas-badge kas-badge-expense">Pengeluaran</span>
                                @endif
                            </td>

                            <td>
                                <span class="{{ $item->type === 'income' ? 'kas-amount-income' : 'kas-amount-expense' }}">
                                    {{ $item->type === 'income' ? '+' : '-' }}{{ $formatRupiah($item->amount) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->user->name ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="kas-empty">
                                    Belum ada transaksi kas yang tercatat.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kas-pagination">
            {{ $transaksi->links() }}
        </div>

    </section>

</div>

@endsection
