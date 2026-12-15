<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIMKO - Anggota')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f5f7fc;
            color: #172554;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #173b82;
            color: white;
            padding: 28px 18px;
            overflow-y: auto;
            z-index: 100;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            padding: 0 12px;
            margin-bottom: 40px;
        }

        .logo span {
            color: #f3a712;
        }

        .org {
            padding: 14px;
            background: rgba(255, 255, 255, .12);
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .org small {
            color: #cbdaf5;
        }

        .org h3 {
            font-size: 14px;
            margin-top: 6px;
        }

        .menu-label {
            font-size: 11px;
            color: #b9cbed;
            margin: 22px 12px 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: flex;
            gap: 13px;
            align-items: center;
            padding: 13px 14px;
            margin: 5px 0;
            color: #e5edff;
            text-decoration: none;
            border-radius: 9px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a i {
            width: 20px;
            text-align: center;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255, 255, 255, .17);
            color: white;
        }

        .logout {
            margin-top: 35px;
        }

        .logout button {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, .25);
            background: transparent;
            color: white;
            padding: 12px;
            border-radius: 9px;
            cursor: pointer;
            transition: .2s;
        }

        .logout button:hover {
            background: rgba(255, 255, 255, .12);
        }

        .main {
            margin-left: 255px;
            padding: 30px 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            gap: 15px;
        }

        .topbar h2 {
            font-size: 24px;
        }

        .topbar p {
            color: #8491a8;
            font-size: 13px;
            margin-top: 6px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #dce7ff;
            color: #173b82;
            border-radius: 50%;
            font-weight: bold;
        }

        .profile small {
            color: #8491a8;
        }

        .content {
            width: 100%;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e1f6e9;
            color: #18743a;
        }

        .alert-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 22px 10px;
            }

            .logo {
                font-size: 18px;
                padding: 0 5px;
            }

            .logo span,
            .org,
            .menu-label,
            .menu a .label,
            .logout button {
                display: none;
            }

            .menu a {
                justify-content: center;
                font-size: 18px;
                padding: 13px 5px;
            }

            .main {
                margin-left: 75px;
                padding: 23px 18px;
            }
        }

        @media (max-width: 500px) {
            .topbar h2 {
                font-size: 19px;
            }

            .profile div:last-child {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">

        <div class="logo">SIMKO<span>.</span></div>

        <div class="org">
            <small>Organisasi Aktif</small>
            <h3>{{ session('active_organization_name', 'Organisasi') }}</h3>
        </div>

        <div class="menu-label">Menu Utama</div>

        <nav class="menu">

            <a href="{{ route('anggota.dashboard') }}"
                class="{{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span class="label">Dashboard</span>
            </a>

            <a href="{{ route('anggota.pengajuan-dana.create') }}"
                class="{{ request()->routeIs('anggota.pengajuan-dana.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i>
                <span>Pengajuan Dana</span>
            </a>

            <a href="{{ route('anggota.riwayat-pengajuan.index') }}"
                class="{{ request()->routeIs('anggota.riwayat-pengajuan.*') ? 'active' : '' }}">
                <i class="fas fa-history"></i>
                <span>Riwayat Pengajuan</span>
            </a>

            <a href="{{ route('anggota.laporan-realisasi.index') }}"
                class="{{ request()->routeIs('anggota.laporan-realisasi.*') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Laporan Realisasi</span>
            </a>
            <a href="{{ route('anggota.bukti-transaksi.index') }}"
                class="{{ request()->routeIs('anggota.bukti-transaksi.*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i>
                <span>Bukti Transaksi</span>
            </a>

        </nav>

        <div class="menu-label">Lainnya</div>

        <nav class="menu">

            <a href="{{ route('anggota.notifikasi.index') }}"
                class="{{ request()->routeIs('anggota.notifikasi.*') ? 'active' : '' }}">
                <i class="fas fa-bell"></i>
                <span>Notifikasi</span>
            </a>

            <a href="{{ route('security.index') }}"
                class="{{ request()->routeIs('security.*') ? 'active' : '' }}">
                <i class="fas fa-shield-halved"></i>
                <span>Keamanan Akun</span>
            </a>

            <a href="{{ route('anggota.pengaturan.index') }}"
                class="{{ request()->routeIs('anggota.pengaturan.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>

        </nav>

        <form class="logout" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="fas fa-sign-out-alt"></i>
                Keluar dari SIMKO
            </button>
        </form>

    </aside>

    <main class="main">

        <header class="topbar">

            <div>
                <h2>@yield('page-title', 'Dashboard Anggota')</h2>
                <p>@yield('page-description', 'Sistem Informasi Manajemen Keuangan Organisasi')</p>
            </div>

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name ?? 'Anggota' }}</strong><br>
                    <small>Anggota</small>
                </div>
            </div>

        </header>

        <div class="content">

            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
            @endif

            @yield('content')

        </div>

    </main>

    @include('layouts.partials.tab-session-guard')
    @stack('scripts')

    @include('partials.idle-timeout')
    @include('partials.login-session-notifications')

</body>

</html>
