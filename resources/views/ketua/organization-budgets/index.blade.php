
@extends('layouts.ketua')

@section('title', 'Anggaran Organisasi')
@section('page-title', 'Anggaran Organisasi')

@push('styles')
<style>
    .budget-page { color: #263449; }
    .budget-hero {
        padding: 25px;
        border-radius: 16px;
        color: white;
        background: linear-gradient(120deg, #173b82, #2862bd);
        margin-bottom: 22px;
    }
    .budget-hero h2 { margin: 0 0 8px; font-size: 23px; }
    .budget-hero p { margin: 0; opacity: .9; }
    .budget-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .budget-stat, .budget-panel {
        background: white;
        border: 1px solid #e7ebf2;
        border-radius: 14px;
        padding: 20px;
    }
    .budget-stat small { color: #718096; display: block; margin-bottom: 10px; }
    .budget-stat strong { font-size: 23px; display: block; }
    .budget-stat.approved strong { color: #16834a; }
    .budget-stat.pending strong { color: #bd790e; }
    .budget-stat.rejected strong { color: #c43d49; }
    .budget-panel h3 { margin: 0 0 16px; font-size: 18px; }
    .budget-table-wrap { overflow-x: auto; }
    .budget-table { width: 100%; border-collapse: collapse; min-width: 650px; }
    .budget-table th, .budget-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf0f5;
        text-align: left;
        font-size: 14px;
    }
    .budget-table th { color: #718096; background: #f8faff; }
    .budget-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    .budget-badge.active { color: #16834a; background: #e8f7ee; }
    .budget-badge.inactive { color: #718096; background: #edf0f5; }
    .budget-empty { padding: 30px; text-align: center; color: #718096; }
    @media(max-width: 750px) {
        .budget-stats { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="budget-page">

    <div class="budget-hero">
        <h2>Anggaran Organisasi</h2>
        <p>Pantau pengajuan dana dan anggaran yang telah disetujui dalam setiap periode organisasi.</p>
    </div>

    <div class="budget-stats">
        <div class="budget-stat approved">
            <small>Total Pengajuan Disetujui</small>
            <strong>Rp {{ number_format((float) $totalApproved, 0, ',', '.') }}</strong>
        </div>

        <div class="budget-stat pending">
            <small>Total Pengajuan Menunggu</small>
            <strong>Rp {{ number_format((float) $totalPending, 0, ',', '.') }}</strong>
        </div>

        <div class="budget-stat rejected">
            <small>Total Pengajuan Ditolak</small>
            <strong>Rp {{ number_format((float) $totalRejected, 0, ',', '.') }}</strong>
        </div>
    </div>

    <div class="budget-panel">
        <h3>Daftar Periode Anggaran</h3>

        <div class="budget-table-wrap">
            <table class="budget-table">
                <thead>
                    <tr>
                        <th>Nama Periode</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Total Pengajuan</th>
                        <th>Disetujui</th>
                        <th>Nilai Disetujui</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($periods as $period)
                        <tr>
                            <td>{{ $period->name }}</td>
                            <td>{{ $period->start_date?->format('d/m/Y') }}</td>
                            <td>{{ $period->end_date?->format('d/m/Y') }}</td>
                            <td>{{ $period->total_requests }}</td>
                            <td>{{ $period->approved_requests }}</td>
                            <td>
                                Rp {{ number_format((float) $period->approved_amount, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($period->is_active)
                                    <span class="budget-badge active">Aktif</span>
                                @else
                                    <span class="budget-badge inactive">Tidak Aktif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="budget-empty">
                                Belum ada periode anggaran untuk organisasi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
