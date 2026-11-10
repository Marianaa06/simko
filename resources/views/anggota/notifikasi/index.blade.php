@extends('layouts.anggota')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('page-description', 'Lihat informasi dan pemberitahuan terbaru terkait aktivitas keuanganmu.')

@section('content')

<style>
    .notification-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .notification-card {
        background: #fff;
        border: 1px solid #e9eaf2;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(25, 35, 70, .035);
    }

    .notification-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .notification-heading h3 {
        margin: 0;
        color: #20243a;
        font-size: 17px;
        font-weight: 700;
    }

    .unread-count {
        color: #7653c7;
        font-size: 12px;
        font-weight: 600;
        margin-top: 5px;
    }

    .btn-read-all {
        border: 1px solid #7653c7;
        background: #fff;
        color: #7653c7;
        padding: 9px 13px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-read-all:hover {
        background: #7653c7;
        color: #fff;
    }

    .notification-item {
        display: flex;
        gap: 15px;
        padding: 18px 12px;
        border-bottom: 1px solid #f0f0f5;
        border-radius: 8px;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item.unread {
        background: #faf8ff;
    }

    .notification-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 12px;
        background: #eee8fb;
        color: #7653c7;
        font-size: 17px;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-title {
        color: #292d43;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .notification-message {
        color: #777d91;
        font-size: 13px;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .notification-time {
        color: #a0a3b1;
        font-size: 11px;
        margin-top: 8px;
    }

    .notification-action {
        display: flex;
        align-items: center;
    }

    .btn-read {
        border: none;
        background: transparent;
        color: #7653c7;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-read:hover {
        text-decoration: underline;
    }

    .read-label {
        color: #9296a7;
        font-size: 11px;
        white-space: nowrap;
    }

    .empty-notification {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-notification i {
        font-size: 42px;
        color: #c5b7e8;
        margin-bottom: 15px;
    }

    .empty-notification h4 {
        color: #34384e;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .empty-notification p {
        color: #9296a7;
        font-size: 13px;
    }

    .pagination-wrapper {
        margin-top: 20px;
    }

    @media (max-width: 600px) {
        .notification-card {
            padding: 15px;
        }

        .notification-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .notification-item {
            gap: 10px;
            padding: 15px 5px;
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            min-width: 36px;
        }
    }
</style>

<div class="notification-wrapper">

    <div class="notification-card">

        <div class="notification-heading">
            <div>
                <h3>Semua Notifikasi</h3>

                <div class="unread-count">
                    {{ $jumlahBelumDibaca }} notifikasi belum dibaca
                </div>
            </div>

            @if($jumlahBelumDibaca > 0)
            <form action="{{ route('anggota.notifikasi.dibaca-semua') }}"
                method="POST">
                @csrf
                @method('PATCH')

                <button type="submit" class="btn-read-all">
                    <i class="fas fa-check-double"></i>
                    Tandai Semua Dibaca
                </button>
            </form>
            @endif
        </div>

        @if($notifikasi->count() > 0)

        <div>
            @foreach($notifikasi as $item)
            @php
            $data = $item->data;

            $judul = $data['title']
            ?? $data['judul']
            ?? 'Pemberitahuan SIMKO';

            $pesan = $data['message']
            ?? $data['pesan']
            ?? $data['body']
            ?? 'Terdapat informasi terbaru terkait aktivitas keuangan organisasi.';

            $icon = $data['icon'] ?? 'fa-bell';
            @endphp

            <div class="notification-item {{ $item->read_at ? '' : 'unread' }}">

                <div class="notification-icon">
                    <i class="fas {{ $icon }}"></i>
                </div>

                <div class="notification-content">
                    <div class="notification-title">
                        {{ $judul }}
                    </div>

                    <div class="notification-message">
                        {{ $pesan }}
                    </div>

                    <div class="notification-time">
                        {{ $item->created_at->format('d/m/Y H:i') }}
                    </div>
                </div>

                <div class="notification-action">
                    @if(!$item->read_at)
                    <form action="{{ route('anggota.notifikasi.dibaca', $item->id) }}"
                        method="POST">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn-read">
                            Tandai dibaca
                        </button>
                    </form>
                    @else
                    <span class="read-label">
                        <i class="fas fa-check"></i> Dibaca
                    </span>
                    @endif
                </div>

            </div>
            @endforeach
        </div>

        <div class="pagination-wrapper">
            {{ $notifikasi->links() }}
        </div>

        @else

        <div class="empty-notification">
            <i class="fas fa-bell-slash"></i>

            <h4>Belum Ada Notifikasi</h4>

            <p>
                Pemberitahuan mengenai pengajuan dan aktivitas
                keuangan akan muncul di halaman ini.
            </p>
        </div>

        @endif

    </div>

</div>

@endsection