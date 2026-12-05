@extends($layout)

@section('title', 'Aktivitas Login')
@section('header', 'Aktivitas Login')
@section('subtitle', 'Pantau sesi login akun Anda dan akhiri sesi yang tidak dikenal')
@section('page-title', 'Aktivitas Login')
@section('page-description', 'Pantau sesi login akun Anda dan akhiri sesi yang tidak dikenal.')

@section('content')

<style>
    .activity-wrapper {
        display: flex;
        flex-direction: column;
        gap: 18px;
        max-width: 960px;
    }

    .activity-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 18px;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.6;
    }

    .activity-alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .activity-alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    .activity-alert-warning { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }

    .activity-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .05);
        overflow: hidden;
    }

    .activity-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .activity-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .activity-card-title i { color: #2563eb; }

    .activity-card-count {
        font-size: 12px;
        color: #64748b;
    }

    .login-row {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 18px 22px;
        border-bottom: 1px solid #f1f5f9;
    }

    .login-row:last-child { border-bottom: 0; }

    .login-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-main { flex: 1; min-width: 0; }

    .login-title {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }

    .login-meta {
        margin-top: 5px;
        font-size: 12px;
        color: #475569;
        line-height: 1.6;
        word-break: break-word;
    }

    .login-time {
        margin-top: 3px;
        font-size: 11px;
        color: #94a3b8;
    }

    .login-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 999px;
        padding: 3px 9px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .02em;
    }

    .login-badge-active { background: #dbeafe; color: #1d4ed8; }
    .login-badge-verified { background: #dcfce7; color: #166534; }
    .login-badge-suspicious { background: #fee2e2; color: #991b1b; }
    .login-badge-ended { background: #f1f5f9; color: #475569; }
    .login-badge-current { background: #fef3c7; color: #92400e; }

    .login-action { flex: 0 0 auto; }

    .login-button {
        border: 0;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
    }

    .login-button-end { background: #fee2e2; color: #991b1b; }
    .login-button-logout { background: #e2e8f0; color: #334155; }

    .activity-empty {
        padding: 38px 22px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    .activity-footnote {
        font-size: 12px;
        color: #64748b;
        line-height: 1.6;
    }

    .activity-footnote a { color: #1d4ed8; font-weight: 600; }

    @media (max-width: 640px) {
        .login-row { flex-wrap: wrap; }
        .login-action { width: 100%; padding-left: 54px; }
    }
</style>

<div class="activity-wrapper">
    @if(session('status'))
        <div class="activity-alert activity-alert-success">
            <i class="fas fa-circle-check"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="activity-alert activity-alert-error">
            <i class="fas fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(collect($sessions)->contains('status', 'suspicious'))
        <div class="activity-alert activity-alert-warning">
            <i class="fas fa-triangle-exclamation"></i>
            <span>
                Ada login yang ditolak. Sesi lain telah diakhiri. Segera
                <a href="{{ $passwordUrl }}">ubah password Anda</a>
                dan jangan bagikan kode OTP kepada siapa pun.
            </span>
        </div>
    @endif

    <div class="activity-card">
        <div class="activity-card-header">
            <div class="activity-card-title">
                <i class="fas fa-clock-rotate-left"></i>
                Sesi Login Tercatat
            </div>
            <div class="activity-card-count">{{ count($sessions) }} sesi</div>
        </div>

        @forelse($sessions as $session)
            <div class="login-row">
                <div class="login-icon">
                    <i class="fas fa-{{ $session['device'] === 'Mobile' ? 'mobile-screen' : ($session['device'] === 'Tablet' ? 'tablet' : 'desktop') }}"></i>
                </div>

                <div class="login-main">
                    <div class="login-title">
                        <span>{{ $session['browser'] }}</span>
                        <span class="login-badge {{ $session['status_class'] }}">{{ $session['status_label'] }}</span>
                        @if($session['is_current'])
                            <span class="login-badge login-badge-current">Sesi ini</span>
                        @endif
                    </div>

                    <div class="login-meta">
                        {{ $session['device'] }} · {{ $session['os'] }} · IP {{ $session['ip'] }}
                    </div>

                    <div class="login-time">Masuk pada {{ $session['logged_in_at'] }}</div>
                </div>

                <div class="login-action">
                    @if($session['can_terminate'])
                        <form method="POST" action="{{ route('activity-login.terminate', $session['id']) }}"
                            onsubmit="return confirm(@js('Akhiri sesi '.$session['browser'].' pada '.$session['os'].'?'))">
                            @csrf
                            <button type="submit" class="login-button login-button-end">
                                <i class="fas fa-right-from-bracket"></i> Akhiri sesi
                            </button>
                        </form>
                    @elseif($session['is_current'])
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="login-button login-button-logout">
                                <i class="fas fa-right-from-bracket"></i> Keluar
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="activity-empty">
                Belum ada sesi login yang tercatat.
            </div>
        @endforelse
    </div>

    <p class="activity-footnote">
        Setiap login berhasil dicatat. Jika anda melihat sesi yang tidak dikenal, akhiri sesi tersebut
        dan <a href="{{ $passwordUrl }}">ubah password Anda</a>. Notifikasi login baru muncul otomatis
        pada sesi aktif lain setiap {{ $pollSeconds }} detik.
    </p>
</div>

@endsection
