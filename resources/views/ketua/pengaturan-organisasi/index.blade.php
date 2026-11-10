
@extends('layouts.ketua')

@section('title', 'Pengaturan Organisasi')
@section('page-title', 'Pengaturan Organisasi')

@section('content')

<style>
.org-settings {
    color: #24344d;
    padding-bottom: 30px;
}

.org-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 23px;
    gap: 15px;
}

.org-top h2 {
    font-size: 23px;
    font-weight: 750;
    color: #19345e;
    margin: 0 0 6px;
}

.org-top p {
    font-size: 13px;
    color: #8793a6;
    margin: 0;
}

.org-top-icon {
    width: 49px;
    height: 49px;
    background: #eaf1fc;
    color: #28599e;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.org-banner {
    background: linear-gradient(115deg, #17366c, #2457a0);
    border-radius: 16px;
    padding: 26px 28px;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}

.org-banner::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    border: 30px solid rgba(255,255,255,.07);
    border-radius: 50%;
    right: 20px;
    top: -100px;
}

.org-banner h3 {
    font-size: 19px;
    font-weight: 750;
    margin: 0 0 8px;
}

.org-banner p {
    font-size: 12px;
    color: rgba(255,255,255,.8);
    margin: 0;
    max-width: 600px;
    line-height: 1.7;
}

.org-banner-icon {
    font-size: 46px;
    color: rgba(255,255,255,.75);
    margin-right: 20px;
    position: relative;
    z-index: 1;
}

.org-card {
    background: white;
    border: 1px solid #e9edf4;
    border-radius: 14px;
    margin-bottom: 20px;
    overflow: hidden;
    box-shadow: 0 3px 13px rgba(28,49,78,.035);
}

.org-card-head {
    padding: 18px 22px;
    border-bottom: 1px solid #edf0f5;
    display: flex;
    align-items: center;
    gap: 13px;
}

.org-icon {
    width: 39px;
    height: 39px;
    background: #edf3ff;
    color: #28599e;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    font-size: 16px;
}

.org-card-head h4 {
    font-size: 14px;
    color: #203957;
    font-weight: 750;
    margin: 0 0 4px;
}

.org-card-head p {
    font-size: 11px;
    color: #98a3b3;
    margin: 0;
}

.org-card-body {
    padding: 22px;
}

.org-field {
    margin-bottom: 19px;
}

.org-field:last-child {
    margin-bottom: 0;
}

.org-field label {
    font-size: 12px;
    font-weight: 700;
    color: #42536c;
    display: block;
    margin-bottom: 8px;
}

.org-field label .required {
    color: #e45b5b;
}

.org-field .form-control {
    height: 43px;
    border: 1px solid #dfe5ed;
    border-radius: 8px;
    padding: 9px 12px;
    color: #34445b;
    font-size: 12px;
    box-shadow: none;
}

.org-field .form-control:focus {
    border-color: #4779c4;
    box-shadow: 0 0 0 3px rgba(71,121,196,.10);
}

.org-field textarea.form-control {
    height: auto;
    min-height: 105px;
    resize: vertical;
}

.org-field .form-control::placeholder {
    color: #adb7c5;
}

.org-field small {
    display: block;
    color: #a0aaba;
    font-size: 10px;
    margin-top: 6px;
}

.org-logo-wrap {
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
}

.org-logo-preview {
    width: 110px;
    height: 110px;
    border: 1px dashed #c9d5e4;
    border-radius: 13px;
    background: #f7f9fc;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.org-logo-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 8px;
}

.org-logo-empty {
    text-align: center;
    color: #a7b3c2;
}

.org-logo-empty i {
    font-size: 27px;
    display: block;
    margin-bottom: 7px;
}

.org-logo-empty span {
    font-size: 10px;
}

.org-logo-input {
    flex: 1;
    min-width: 220px;
}

.org-logo-input p {
    color: #8996a9;
    font-size: 11px;
    line-height: 1.7;
    margin-bottom: 11px;
}

.org-logo-input input {
    width: 100%;
    font-size: 11px;
    color: #78869a;
}

.org-logo-input input::file-selector-button {
    border: 0;
    background: #edf3ff;
    color: #28599e;
    padding: 9px 12px;
    border-radius: 7px;
    font-weight: 700;
    cursor: pointer;
    margin-right: 8px;
}

.org-note {
    display: flex;
    gap: 10px;
    align-items: flex-start;
    background: #f5f8fd;
    border: 1px solid #e5ebf5;
    padding: 13px 15px;
    border-radius: 9px;
    color: #718198;
    font-size: 11px;
    line-height: 1.7;
    margin-top: 5px;
}

.org-note i {
    color: #3973b9;
    margin-top: 2px;
}

.org-actions {
    background: white;
    border: 1px solid #e9edf4;
    border-radius: 13px;
    padding: 17px 21px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.org-actions p {
    font-size: 11px;
    color: #8b98aa;
    margin: 0;
}

.org-save {
    background: linear-gradient(135deg,#1c478b,#326cba);
    color: white;
    border: 0;
    border-radius: 8px;
    padding: 12px 20px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.org-save:hover {
    background: #173b78;
    transform: translateY(-1px);
    color: white;
}

.org-alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 12px;
}

.org-success {
    background: #eaf8f0;
    border: 1px solid #c9ead7;
    color: #247447;
}

.org-error {
    background: #fff0f0;
    border: 1px solid #f3d0d0;
    color: #b63c3c;
}

@media(max-width: 768px) {
    .org-banner-icon {
        display: none;
    }

    .org-card-body {
        padding: 17px;
    }

    .org-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .org-save {
        width: 100%;
    }
}
</style>

<div class="org-settings">

    {{-- HEADER --}}
    <div class="org-top">
        <div>
            <h2>Pengaturan Organisasi</h2>
            <p>Kelola identitas dan informasi organisasi yang menggunakan SIMKO.</p>
        </div>
        <div class="org-top-icon">
            <i class="fas fa-building"></i>
        </div>
    </div>

    {{-- BANNER --}}
    <div class="org-banner">
        <div>
            <h3>Profil Organisasi</h3>
            <p>
                Atur informasi organisasi sebagai identitas dalam sistem
                manajemen keuangan. Pengaturan ini dapat disesuaikan
                dengan kebutuhan BEM, HMJ, maupun UKM.
            </p>
        </div>
        <div class="org-banner-icon">
            <i class="fas fa-landmark"></i>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="org-alert org-success">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="org-alert org-error">
            <strong><i class="fas fa-exclamation-circle mr-1"></i> Periksa kembali data berikut:</strong>
            <ul class="mb-0 mt-2 pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ketua.pengaturan-organisasi.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- IDENTITAS --}}
        <div class="org-card">
            <div class="org-card-head">
                <div class="org-icon">
                    <i class="fas fa-id-card"></i>
                </div>
                <div>
                    <h4>Identitas Organisasi</h4>
                    <p>Informasi utama yang menjadi identitas organisasi.</p>
                </div>
            </div>

            <div class="org-card-body">

                <div class="org-field">
                    <label>Logo Organisasi</label>

                    <div class="org-logo-wrap">
                        <div class="org-logo-preview" id="logoPreview">
                            @if($pengaturan && $pengaturan->logo)
                                <img src="{{ asset('storage/' . $pengaturan->logo) }}" alt="Logo Organisasi">
                            @else
                                <div class="org-logo-empty">
                                    <i class="fas fa-image"></i>
                                    <span>Belum ada logo</span>
                                </div>
                            @endif
                        </div>

                        <div class="org-logo-input">
                            <p>
                                Unggah logo resmi BEM, HMJ, atau UKM.
                                Gunakan gambar JPG, JPEG, atau PNG dengan ukuran maksimal 2 MB.
                            </p>
                            <input type="file"
                                   name="logo"
                                   id="logoInput"
                                   accept=".jpg,.jpeg,.png">
                        </div>
                    </div>
                </div>

                <hr style="border-color:#edf0f5; margin:22px 0;">

                <div class="row">
                    <div class="col-md-7">
                        <div class="org-field">
                            <label>Nama Organisasi <span class="required">*</span></label>
                            <input type="text"
                                   name="nama_organisasi"
                                   class="form-control"
                                   placeholder="Masukkan nama organisasi"
                                   value="{{ old('nama_organisasi', $pengaturan->nama_organisasi ?? '') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="org-field">
                            <label>Jenis Organisasi</label>
                            <select class="form-control" id="jenisOrganisasi">
                                <option value="">Pilih jenis organisasi</option>
                                <option value="BEM">BEM (Badan Eksekutif Mahasiswa)</option>
                                <option value="HMJ">HMJ (Himpunan Mahasiswa Jurusan)</option>
                                <option value="UKM">UKM (Unit Kegiatan Mahasiswa)</option>
                            </select>
                            <small>Jenis organisasi ditampilkan sebagai pilihan identitas.</small>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="org-field">
                            <label>Perguruan Tinggi</label>
                            <input type="text"
                                   name="perguruan_tinggi"
                                   class="form-control"
                                   placeholder="Masukkan nama perguruan tinggi"
                                   value="{{ old('perguruan_tinggi', $pengaturan->perguruan_tinggi ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Fakultas <small style="display:inline;">(Opsional)</small></label>
                            <input type="text"
                                   name="fakultas"
                                   class="form-control"
                                   placeholder="Masukkan nama fakultas jika ada"
                                   value="{{ old('fakultas', $pengaturan->fakultas ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Program Studi <small style="display:inline;">(Opsional)</small></label>
                            <input type="text"
                                   name="program_studi"
                                   class="form-control"
                                   placeholder="Masukkan program studi jika ada"
                                   value="{{ old('program_studi', $pengaturan->program_studi ?? '') }}">
                        </div>
                    </div>
                </div>

                <div class="org-note">
                    <i class="fas fa-info-circle"></i>
                    <span>
                        Fakultas dan program studi tidak wajib diisi.
                        Organisasi UKM yang tidak memiliki keterkaitan dengan fakultas
                        atau program studi dapat membiarkan kolom tersebut kosong.
                    </span>
                </div>
            </div>
        </div>

        {{-- PENGURUS INTI --}}
        <div class="org-card">
            <div class="org-card-head">
                <div class="org-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h4>Pengurus Organisasi</h4>
                    <p>Informasi ketua dan bendahara organisasi.</p>
                </div>
            </div>

            <div class="org-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Nama Ketua</label>
                            <input type="text"
                                   name="nama_ketua"
                                   class="form-control"
                                   placeholder="Masukkan nama ketua"
                                   value="{{ old('nama_ketua', $pengaturan->nama_ketua ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Nama Bendahara</label>
                            <input type="text"
                                   name="nama_bendahara"
                                   class="form-control"
                                   placeholder="Masukkan nama bendahara"
                                   value="{{ old('nama_bendahara', $pengaturan->nama_bendahara ?? '') }}">
                        </div>
                    </div>
                </div>

                <div class="org-note">
                    <i class="fas fa-user-shield"></i>
                    <span>
                        SIMKO menggunakan empat role pengguna:
                        Admin, Ketua, Bendahara, dan Anggota.
                        Pengaturan nama pengurus di sini hanya untuk informasi profil organisasi.
                    </span>
                </div>
            </div>
        </div>

        {{-- PERIODE --}}
        <div class="org-card">
            <div class="org-card-head">
                <div class="org-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <h4>Periode Kepengurusan</h4>
                    <p>Atur masa kepengurusan dan tahun anggaran organisasi.</p>
                </div>
            </div>

            <div class="org-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Periode Kepengurusan</label>
                            <input type="text"
                                   name="periode_kepengurusan"
                                   class="form-control"
                                   placeholder="Contoh: 2026 - 2027"
                                   value="{{ old('periode_kepengurusan', $pengaturan->periode_kepengurusan ?? '') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Tahun Anggaran</label>
                            <input type="number"
                                   name="tahun_anggaran"
                                   class="form-control"
                                   min="2000"
                                   max="2100"
                                   placeholder="Contoh: 2026"
                                   value="{{ old('tahun_anggaran', $pengaturan->tahun_anggaran ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KEUANGAN --}}
        <div class="org-card">
            <div class="org-card-head">
                <div class="org-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <h4>Pengaturan Keuangan</h4>
                    <p>Konfigurasi dasar pencatatan keuangan organisasi.</p>
                </div>
            </div>

            <div class="org-card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Mata Uang <span class="required">*</span></label>
                            <select name="mata_uang" class="form-control" required>
                                <option value="IDR"
                                    {{ old('mata_uang', $pengaturan->mata_uang ?? 'IDR') == 'IDR' ? 'selected' : '' }}>
                                    IDR - Rupiah Indonesia
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="org-field">
                            <label>Deskripsi Organisasi</label>
                            <textarea name="deskripsi"
                                      class="form-control"
                                      placeholder="Tuliskan gambaran singkat organisasi...">{{ old('deskripsi', $pengaturan->deskripsi ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOMBOL SIMPAN --}}
        <div class="org-actions">
            <p>
                <i class="fas fa-info-circle mr-1"></i>
                Pastikan seluruh informasi sudah benar sebelum disimpan.
            </p>

            <button type="submit" class="org-save">
                <i class="fas fa-save mr-2"></i>
                Simpan Pengaturan
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const logoInput = document.getElementById('logoInput');
    const logoPreview = document.getElementById('logoPreview');

    if (logoInput && logoPreview) {
        logoInput.addEventListener('change', function (event) {
            const file = event.target.files[0];

            if (!file) return;

            const allowedTypes = ['image/jpeg', 'image/png'];

            if (!allowedTypes.includes(file.type)) {
                alert('Format logo harus JPG, JPEG, atau PNG.');
                logoInput.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran logo maksimal 2 MB.');
                logoInput.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {
                logoPreview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview Logo">
                `;
            };

            reader.readAsDataURL(file);
        });
    }
});
</script>

@endsection
