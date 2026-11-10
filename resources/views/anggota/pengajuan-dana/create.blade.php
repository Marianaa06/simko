
@extends('layouts.anggota')

@section('title', 'Ajukan Dana | SIMKO')
@section('page-title', 'Pengajuan Dana')
@section('page-description', 'Ajukan kebutuhan dana untuk kegiatan organisasi.')

@section('content')

<div class="form-wrapper">

    <div class="form-heading">
        <div>
            <h2>Formulir Pengajuan Dana</h2>
            <p>Lengkapi informasi berikut sebelum mengirim pengajuan kepada ketua organisasi.</p>
        </div>
        <a href="{{ route('anggota.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Pengajuan belum dapat diproses.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($periodeAnggaran->isEmpty() || $divisi->isEmpty() || $kategoriAnggaran->isEmpty())
        <div class="alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Data pengajuan belum lengkap.</strong>
                <p>
                    Pastikan periode anggaran, divisi, dan kategori anggaran sudah
                    tersedia serta berstatus aktif. Hubungi pengurus organisasi
                    jika pilihan belum tersedia.
                </p>
            </div>
        </div>
    @endif

    <form action="{{ route('anggota.pengajuan-dana.store') }}" method="POST">
        @csrf

        <div class="form-card">
            <div class="section-title">
                <span class="section-icon"><i class="fas fa-file-alt"></i></span>
                <div>
                    <h3>Informasi Pengajuan</h3>
                    <p>Masukkan informasi dasar kegiatan yang diajukan.</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group full">
                    <label for="title">Nama Kegiatan <span>*</span></label>
                    <input type="text" id="title" name="title"
                        value="{{ old('title') }}"
                        placeholder="Contoh: Seminar Nasional Teknologi"
                        required>
                </div>

                <div class="form-group">
                    <label for="budget_period_id">Periode Anggaran <span>*</span></label>
                    <select id="budget_period_id" name="budget_period_id" required>
                        <option value="">Pilih periode anggaran</option>
                        @foreach($periodeAnggaran as $periode)
                            <option value="{{ $periode->id }}"
                                {{ old('budget_period_id') == $periode->id ? 'selected' : '' }}>
                                {{ $periode->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="division_id">Divisi <span>*</span></label>
                    <select id="division_id" name="division_id" required>
                        <option value="">Pilih divisi</option>
                        @foreach($divisi as $item)
                            <option value="{{ $item->id }}"
                                {{ old('division_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="budget_category_id">Kategori Anggaran <span>*</span></label>
                    <select id="budget_category_id" name="budget_category_id" required>
                        <option value="">Pilih kategori anggaran</option>
                        @foreach($kategoriAnggaran as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('budget_category_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="activity_date">Tanggal Kegiatan</label>
                    <input type="date" id="activity_date" name="activity_date"
                        value="{{ old('activity_date') }}">
                </div>
            </div>
        </div>

        <div class="form-card">
            <div class="section-title">
                <span class="section-icon"><i class="fas fa-wallet"></i></span>
                <div>
                    <h3>Rincian Anggaran</h3>
                    <p>Tentukan jumlah dana dan jelaskan kebutuhan kegiatan.</p>
                </div>
            </div>

            <div class="form-group">
                <label for="requested_amount">Jumlah Dana yang Diajukan <span>*</span></label>
                <div class="amount-input">
                    <span>Rp</span>
                    <input type="number" id="requested_amount"
                        name="requested_amount"
                        value="{{ old('requested_amount') }}"
                        min="1" step="0.01"
                        placeholder="Contoh: 1500000" required>
                </div>
                <small>Masukkan nominal pengajuan dalam rupiah tanpa tanda titik.</small>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi dan Alasan Pengajuan <span>*</span></label>
                <textarea id="description" name="description" rows="6"
                    placeholder="Jelaskan tujuan kegiatan, kebutuhan dana, dan rincian penggunaannya..."
                    required>{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="form-footer">
            <p><i class="fas fa-info-circle"></i> Pastikan seluruh informasi sudah benar sebelum dikirim.</p>
            <div class="form-actions">
                <a href="{{ route('anggota.dashboard') }}" class="btn-cancel">Batal</a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Pengajuan
                </button>
            </div>
        </div>
    </form>
</div>

@endsection

@push('styles')
<style>
.form-wrapper {
    max-width: 1100px;
    margin: 0 auto;
}

.form-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.form-heading h2 {
    font-size: 20px;
    color: #202b46;
    margin: 0 0 6px;
}

.form-heading p,
.section-title p {
    color: #7b8498;
    font-size: 13px;
    margin: 0;
}

.btn-back {
    text-decoration: none;
    color: #4f46a5;
    background: #f0efff;
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}

.form-card {
    background: #fff;
    border: 1px solid #e9ebf2;
    border-radius: 13px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 3px 12px rgba(31, 41, 70, .035);
}

.section-title {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 20px;
    margin-bottom: 22px;
    border-bottom: 1px solid #eef0f5;
}

.section-icon {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #f0efff;
    color: #6156b5;
    font-size: 17px;
}

.section-title h3 {
    margin: 0 0 5px;
    color: #27324b;
    font-size: 16px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-grid .form-group {
    margin-bottom: 0;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    display: block;
    color: #35405a;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 9px;
}

.form-group label span {
    color: #e05262;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #dfe3ec;
    border-radius: 8px;
    padding: 12px 13px;
    font-family: inherit;
    font-size: 13px;
    color: #303b54;
    background: #fff;
    outline: none;
    transition: .2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #7468c7;
    box-shadow: 0 0 0 3px rgba(116, 104, 199, .10);
}

.form-group input::placeholder,
.form-group textarea::placeholder {
    color: #a6adbb;
}

.form-group textarea {
    resize: vertical;
    min-height: 130px;
}

.form-group small {
    display: block;
    color: #8991a2;
    font-size: 11px;
    margin-top: 7px;
}

.amount-input {
    display: flex;
    align-items: center;
    border: 1px solid #dfe3ec;
    border-radius: 8px;
    overflow: hidden;
}

.amount-input:focus-within {
    border-color: #7468c7;
    box-shadow: 0 0 0 3px rgba(116, 104, 199, .10);
}

.amount-input span {
    padding: 12px 15px;
    background: #f6f7fb;
    color: #56617a;
    font-size: 13px;
    font-weight: 600;
    border-right: 1px solid #e5e8ef;
}

.amount-input input {
    border: none;
    box-shadow: none !important;
}

.form-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.form-footer p {
    color: #7b8498;
    font-size: 12px;
    margin: 0;
}

.form-footer p i {
    color: #7468c7;
    margin-right: 5px;
}

.form-actions {
    display: flex;
    gap: 10px;
}

.btn-cancel,
.btn-submit {
    padding: 11px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
}

.btn-cancel {
    background: #f1f2f6;
    color: #596278;
    border: none;
}

.btn-submit {
    background: #6256b5;
    color: #fff;
    border: none;
}

.btn-submit:hover {
    background: #50449f;
}

.alert-success,
.alert-error,
.alert-warning {
    padding: 14px 17px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 13px;
}

.alert-success {
    background: #eaf8f0;
    color: #23784b;
}

.alert-error {
    background: #fff0f0;
    color: #b43c45;
}

.alert-error ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

.alert-warning {
    display: flex;
    gap: 12px;
    background: #fff8e9;
    color: #94651c;
}

.alert-warning p {
    margin: 5px 0 0;
    line-height: 1.5;
}

@media (max-width: 650px) {
    .form-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .form-card {
        padding: 18px;
    }

    .form-footer {
        align-items: stretch;
        flex-direction: column;
    }

    .form-actions {
        width: 100%;
    }

    .form-actions a,
    .form-actions button {
        flex: 1;
        text-align: center;
    }
}
</style>
@endpush
