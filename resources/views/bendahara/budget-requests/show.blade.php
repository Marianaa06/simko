
@extends('layouts.bendahara')

@section('title', 'Detail Pengajuan Dana')
@section('page-title', 'Detail Pengajuan Dana')

@section('content')

@php
    $statusLabels = [
        'pending' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui Ketua',
        'rejected' => 'Ditolak',
        'revision' => 'Perlu Revisi',
    ];

    $statusColors = [
        'pending' => 'warning',
        'approved' => 'success',
        'rejected' => 'danger',
        'revision' => 'info',
    ];

    $sudahDicairkan = $request->disbursements->isNotEmpty();
    $totalDicairkan = $request->disbursements->sum('amount');
@endphp

<style>
.detail-page {
    color: #263449;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 24px;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    background: #fff;
    border: 1px solid #dce3ed;
    border-radius: 9px;
    color: #334155;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.back-button:hover {
    background: #f1f5f9;
    color: #1d4ed8;
}

.detail-card {
    background: #fff;
    border: 1px solid #e8edf4;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
}

.card-heading {
    font-size: 16px;
    font-weight: 700;
    color: #243247;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-heading i {
    color: #4169a9;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 30px;
}

.detail-item small {
    display: block;
    color: #8491a5;
    font-size: 12px;
    margin-bottom: 7px;
}

.detail-item strong {
    display: block;
    color: #334155;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.amount-box {
    background: linear-gradient(135deg, #173b82, #315da6);
    color: white;
    border-radius: 12px;
    padding: 23px;
    margin-bottom: 20px;
}

.amount-box small {
    display: block;
    opacity: .8;
    font-size: 12px;
    margin-bottom: 8px;
}

.amount-box h2 {
    font-size: 28px;
    font-weight: 750;
    margin: 0;
}

.status-badge {
    display: inline-block;
    padding: 7px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
}

.status-warning {
    background: #fff4d6;
    color: #9a6700;
}

.status-success {
    background: #dcfce7;
    color: #15803d;
}

.status-danger {
    background: #fee2e2;
    color: #b91c1c;
}

.status-info {
    background: #dbeafe;
    color: #1d4ed8;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
    color: #334155;
}

.form-control {
    width: 100%;
    padding: 11px 13px;
    border: 1px solid #dce3ed;
    border-radius: 9px;
    font-size: 13px;
    color: #334155;
    outline: none;
}

.form-control:focus {
    border-color: #4169a9;
    box-shadow: 0 0 0 3px rgba(65, 105, 169, .1);
}

.btn-disburse {
    width: 100%;
    border: none;
    border-radius: 9px;
    padding: 13px;
    background: #2455a4;
    color: white;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}

.btn-disburse:hover {
    background: #173b82;
}

.disbursement-item {
    border: 1px solid #e8edf4;
    border-radius: 10px;
    padding: 17px;
    margin-bottom: 12px;
}

.disbursement-item:last-child {
    margin-bottom: 0;
}

.alert-box {
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 13px;
    margin-bottom: 20px;
}

.alert-success {
    background: #dcfce7;
    color: #166534;
}

.alert-danger {
    background: #fee2e2;
    color: #991b1b;
}

.alert-warning {
    background: #fff7df;
    color: #946200;
}

.description-box {
    background: #f8fafc;
    padding: 14px;
    border-radius: 9px;
    color: #475569;
    font-size: 13px;
    line-height: 1.7;
    white-space: pre-line;
}

@media(max-width: 650px) {
    .detail-grid {
        grid-template-columns: 1fr;
        gap: 17px;
    }

    .detail-card {
        padding: 18px;
    }

    .amount-box h2 {
        font-size: 23px;
    }
}
</style>

<div class="detail-page">

    <div class="detail-header">
        <div>
            <h3 style="font-size:20px;font-weight:750;margin-bottom:5px;">
                Detail Pengajuan Dana
            </h3>
            <p style="font-size:13px;color:#8491a5;margin:0;">
                Informasi lengkap pengajuan dan proses pencairan dana organisasi.
            </p>
        </div>

        <a href="{{ route('bendahara.budget-requests.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar
        </a>
    </div>

    @if(session('success'))
        <div class="alert-box alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-box alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="detail-card">
        <div class="card-heading">
            <i class="fas fa-file-invoice"></i>
            Informasi Pengajuan
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <small>Nomor Pengajuan</small>
                <strong>{{ $request->request_number }}</strong>
            </div>

            <div class="detail-item">
                <small>Status Persetujuan</small>
                <span class="status-badge status-{{ $statusColors[$request->status] ?? 'warning' }}">
                    {{ $statusLabels[$request->status] ?? ucfirst($request->status) }}
                </span>
            </div>

            <div class="detail-item">
                <small>Nama Kegiatan / Pengajuan</small>
                <strong>{{ $request->title }}</strong>
            </div>

            <div class="detail-item">
                <small>Nama Pengaju</small>
                <strong>{{ $request->user->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Divisi</small>
                <strong>{{ $request->division->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Kategori Anggaran</small>
                <strong>{{ $request->budgetCategory->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Periode Anggaran</small>
                <strong>{{ $request->budgetPeriod->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Kegiatan</small>
                <strong>
                    {{ $request->activity_date ? $request->activity_date->format('d/m/Y') : '-' }}
                </strong>
            </div>
        </div>

        <div style="margin-top:23px;">
            <small style="display:block;color:#8491a5;font-size:12px;margin-bottom:8px;">
                Deskripsi Pengajuan
            </small>

            <div class="description-box">
                {{ $request->description ?: 'Tidak ada deskripsi pengajuan.' }}
            </div>
        </div>
    </div>

    <div class="amount-box">
        <small>Total Dana yang Diajukan</small>
        <h2>Rp {{ number_format($request->requested_amount, 0, ',', '.') }}</h2>
    </div>

    @if($sudahDicairkan)

        <div class="detail-card">
            <div class="card-heading">
                <i class="fas fa-check-circle" style="color:#16a34a;"></i>
                Riwayat Pencairan Dana
            </div>

            <div style="margin-bottom:17px;">
                <small style="color:#8491a5;">Total Dana Dicairkan</small>
                <h3 style="color:#15803d;font-weight:750;margin-top:5px;">
                    Rp {{ number_format($totalDicairkan, 0, ',', '.') }}
                </h3>
            </div>

            @foreach($request->disbursements as $disbursement)
                <div class="disbursement-item">
                    <div class="detail-grid">
                        <div class="detail-item">
                            <small>Nomor Pencairan</small>
                            <strong>{{ $disbursement->disbursement_number }}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Tanggal Pencairan</small>
                            <strong>
                                {{ \Carbon\Carbon::parse($disbursement->disbursed_at)->format('d/m/Y') }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <small>Nominal</small>
                            <strong>
                                Rp {{ number_format($disbursement->amount, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="detail-item">
                            <small>Diproses Oleh</small>
                            <strong>{{ $disbursement->user->name ?? '-' }}</strong>
                        </div>
                    </div>

                    @if($disbursement->notes)
                        <div style="margin-top:15px;">
                            <small style="color:#8491a5;">Catatan</small>
                            <p style="font-size:13px;margin:6px 0 0;">
                                {{ $disbursement->notes }}
                            </p>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

    @elseif($request->status === 'approved')

        <div class="detail-card">
            <div class="card-heading">
                <i class="fas fa-money-bill-transfer"></i>
                Proses Pencairan Dana
            </div>

            <div class="alert-box alert-warning">
                Pengajuan ini sudah disetujui Ketua dan dapat diproses pencairannya oleh Bendahara.
                Pastikan nominal dan informasi pengajuan sudah sesuai.
            </div>

            <form
                action="{{ route('bendahara.budget-requests.disburse', $request->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin akan mencairkan dana pengajuan ini?')"
            >
                @csrf

                <div class="form-group">
                    <label>Tanggal Pencairan <span style="color:red;">*</span></label>
                    <input
                        type="date"
                        name="disbursed_at"
                        class="form-control"
                        value="{{ old('disbursed_at', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Nominal Pencairan</label>
                    <input
                        type="text"
                        class="form-control"
                        value="Rp {{ number_format($request->requested_amount, 0, ',', '.') }}"
                        readonly
                    >
                    <small style="color:#8491a5;font-size:11px;">
                        Pencairan dilakukan sesuai nominal pengajuan.
                    </small>
                </div>

                <div class="form-group">
                    <label>Catatan Pencairan</label>
                    <textarea
                        name="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Tambahkan catatan jika diperlukan..."
                    >{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="btn-disburse">
                    <i class="fas fa-money-bill-wave"></i>
                    Proses Pencairan Dana
                </button>
            </form>
        </div>

    @else

        <div class="detail-card">
            <div class="alert-box alert-warning" style="margin:0;">
                <i class="fas fa-info-circle"></i>
                Pengajuan belum dapat dicairkan karena belum mendapatkan persetujuan Ketua.
                Bendahara hanya dapat mencairkan pengajuan dengan status disetujui.
            </div>
        </div>

    @endif

</div>

@endsection
