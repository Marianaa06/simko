```blade
@extends('layouts.ketua')

@section('title', 'Detail Pengajuan Dana')
@section('page-title', 'Detail Pengajuan Dana')

@push('styles')
<style>
.detail-page {
    max-width: 1100px;
    margin: 0 auto;
    color: #243247;
}
.detail-header {
    background: linear-gradient(135deg, #173b82, #2856a5);
    color: white;
    padding: 28px;
    border-radius: 16px;
    margin-bottom: 22px;
}
.detail-header h2 {
    font-size: 23px;
    margin-bottom: 8px;
}
.detail-header p {
    opacity: .9;
    font-size: 14px;
}
.detail-card {
    background: white;
    border: 1px solid #e5eaf2;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
}
.detail-card h3 {
    font-size: 17px;
    margin-bottom: 20px;
    color: #173b82;
}
.detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}
.detail-item small {
    display: block;
    color: #718096;
    margin-bottom: 7px;
    font-size: 12px;
}
.detail-item strong {
    display: block;
    font-size: 14px;
    overflow-wrap: anywhere;
}
.detail-description {
    line-height: 1.7;
    color: #4a5568;
    white-space: pre-line;
}
.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}
.status-pending { background: #fff4d6; color: #9a6700; }
.status-approved { background: #dcfce7; color: #166534; }
.status-rejected { background: #fee2e2; color: #991b1b; }
.status-revision { background: #dbeafe; color: #1e40af; }

.approval-form label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}
.approval-form select,
.approval-form textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #d8dfeb;
    border-radius: 9px;
    margin-bottom: 18px;
    font: inherit;
}
.approval-form textarea {
    min-height: 110px;
    resize: vertical;
}
.approval-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.btn {
    border: 0;
    border-radius: 9px;
    padding: 11px 18px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    font-size: 13px;
}
.btn-primary { background: #173b82; color: white; }
.btn-secondary { background: #edf1f7; color: #34445c; }
.alert {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 16px;
    font-size: 13px;
}
.alert-success { background: #dcfce7; color: #166534; }
.alert-error { background: #fee2e2; color: #991b1b; }
.history-item {
    border-left: 3px solid #2856a5;
    padding: 4px 0 16px 16px;
    margin-bottom: 12px;
}
.history-item strong { display: block; margin-bottom: 5px; }
.history-item p { color: #64748b; font-size: 13px; }
@media(max-width: 650px) {
    .detail-grid { grid-template-columns: 1fr; }
    .detail-card { padding: 18px; }
}
</style>
@endpush

@section('content')
<div class="detail-page">

    <div class="detail-header">
        <h2>Detail Pengajuan Dana</h2>
        <p>Periksa informasi pengajuan sebelum memberikan keputusan.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali isian:</strong>
            <ul style="padding-left:20px; margin-top:6px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="detail-card">
        <h3>Informasi Pengajuan</h3>

        <div class="detail-grid">
            <div class="detail-item">
                <small>Nomor Pengajuan</small>
                <strong>{{ $budgetRequest->request_number }}</strong>
            </div>

            <div class="detail-item">
                <small>Status</small>
                <strong>
                    @php
                        $statusLabels = [
                            'pending' => 'Menunggu Persetujuan',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            'revision' => 'Perlu Revisi',
                        ];
                    @endphp

                    <span class="status status-{{ $budgetRequest->status }}">
                        {{ $statusLabels[$budgetRequest->status] ?? $budgetRequest->status }}
                    </span>
                </strong>
            </div>

            <div class="detail-item">
                <small>Nama Kegiatan</small>
                <strong>{{ $budgetRequest->title }}</strong>
            </div>

            <div class="detail-item">
                <small>Pemohon</small>
                <strong>{{ $budgetRequest->user->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Divisi</small>
                <strong>{{ $budgetRequest->division->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Kategori Anggaran</small>
                <strong>{{ $budgetRequest->budgetCategory->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Periode Anggaran</small>
                <strong>{{ $budgetRequest->budgetPeriod->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <small>Tanggal Kegiatan</small>
                <strong>
                    {{ $budgetRequest->activity_date
                        ? $budgetRequest->activity_date->format('d-m-Y')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <small>Jumlah Dana Diajukan</small>
                <strong style="font-size:20px; color:#173b82;">
                    Rp {{ number_format((float) $budgetRequest->requested_amount, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        <div style="margin-top:24px;">
            <div class="detail-item">
                <small>Deskripsi Kegiatan</small>
                <div class="detail-description">
                    {{ $budgetRequest->description }}
                </div>
            </div>
        </div>
    </div>

    @if($budgetRequest->approvals->isNotEmpty())
        <div class="detail-card">
            <h3>Riwayat Keputusan</h3>

            @foreach($budgetRequest->approvals as $approval)
                <div class="history-item">
                    <strong>
                        {{ $approval->user->name ?? 'Pengguna' }}
                        —
                        {{ $statusLabels[$approval->action] ?? $approval->action }}
                    </strong>

                    <p>
                        {{ $approval->created_at->format('d-m-Y H:i') }}
                    </p>

                    @if($approval->notes)
                        <p style="margin-top:7px;">
                            Catatan: {{ $approval->notes }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if($budgetRequest->status === 'pending')
        <div class="detail-card">
            <h3>Berikan Keputusan</h3>

            <form
                action="{{ route('ketua.approvals.decide', $budgetRequest) }}"
                method="POST"
                class="approval-form"
            >
                @csrf

                <label for="action">Keputusan Ketua</label>
                <select name="action" id="action" required>
                    <option value="">-- Pilih Keputusan --</option>
                    <option value="approved" {{ old('action') === 'approved' ? 'selected' : '' }}>
                        Setujui Pengajuan
                    </option>
                    <option value="rejected" {{ old('action') === 'rejected' ? 'selected' : '' }}>
                        Tolak Pengajuan
                    </option>
                    <option value="revision" {{ old('action') === 'revision' ? 'selected' : '' }}>
                        Minta Revisi
                    </option>
                </select>

                <label for="notes">Catatan / Alasan</label>
                <textarea
                    name="notes"
                    id="notes"
                    maxlength="2000"
                    placeholder="Wajib diisi jika pengajuan ditolak atau diminta revisi."
                >{{ old('notes') }}</textarea>

                <div class="approval-actions">
                    <button type="submit" class="btn btn-primary"
                        onclick="return confirm('Apakah Anda yakin ingin menyimpan keputusan ini?')">
                        Simpan Keputusan
                    </button>

                    <a href="{{ route('ketua.approvals.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    @else
        <div class="detail-card">
            <p style="color:#64748b; font-size:14px;">
                Pengajuan ini sudah diproses. Keputusan tidak dapat diubah melalui halaman ini.
            </p>

            <a href="{{ route('ketua.approvals.index') }}" class="btn btn-secondary"
                style="display:inline-block; margin-top:15px;">
                Kembali ke Daftar Pengajuan
            </a>
        </div>
    @endif

</div>
@endsection