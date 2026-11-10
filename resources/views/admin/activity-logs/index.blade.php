
@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
<div class="page-header">
    <div>
        <h1>Log Aktivitas</h1>
        <p>Riwayat aktivitas pengguna dalam sistem SIMKO.</p>
    </div>
</div>

<div class="card">
    <form action="{{ route('admin.activity-logs.index') }}" method="GET"
          style="display:flex; gap:10px; margin-bottom:20px;">
        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Cari pengguna, aktivitas, atau modul..."
               style="flex:1; padding:11px 13px; border:1px solid #d5dbea; border-radius:8px;">
        <button type="submit"
                style="background:#173b82; color:white; border:0; padding:10px 18px; border-radius:8px; cursor:pointer;">
            Cari
        </button>
        <a href="{{ route('admin.activity-logs.index') }}"
           style="background:#e9edf5; color:#253858; padding:10px 18px; border-radius:8px; text-decoration:none;">
            Reset
        </a>
    </form>

    <div style="width:100%; overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f7f9fc;">
                    <th style="padding:13px; text-align:left;">No.</th>
                    <th style="padding:13px; text-align:left;">Pengguna</th>
                    <th style="padding:13px; text-align:left;">Aktivitas</th>
                    <th style="padding:13px; text-align:left;">Modul</th>
                    <th style="padding:13px; text-align:left;">Deskripsi</th>
                    <th style="padding:13px; text-align:left;">Alamat IP</th>
                    <th style="padding:13px; text-align:left;">Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $index => $log)
                    <tr style="border-bottom:1px solid #e8ecf3;">
                        <td style="padding:13px;">
                            {{ $logs->firstItem() + $index }}
                        </td>
                        <td style="padding:13px;">
                            {{ $log->user?->name ?? 'Pengguna tidak tersedia' }}
                        </td>
                        <td style="padding:13px;">
                            {{ $log->action }}
                        </td>
                        <td style="padding:13px;">
                            {{ $log->module }}
                        </td>
                        <td style="padding:13px;">
                            {{ $log->description ?? '-' }}
                        </td>
                        <td style="padding:13px;">
                            {{ $log->ip_address ?? '-' }}
                        </td>
                        <td style="padding:13px; white-space:nowrap;">
                            {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7"
                            style="padding:30px; text-align:center; color:#8792a5;">
                            Belum ada aktivitas yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $logs->links() }}
    </div>
</div>
@endsection
