<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SIMKO - Bendahara')</title>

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
            color: #243247;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #173b82;
            color: white;
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 1000;
            transition: .3s;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            padding: 0 12px;
            margin-bottom: 30px;
            letter-spacing: .5px;
        }

        .logo span {
            color: #f3a712;
        }

        .org {
            padding: 14px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 11px;
            margin-bottom: 25px;
        }

        .org small {
            color: #cbdaf5;
            font-size: 10px;
        }

        .org h3 {
            font-size: 13px;
            margin-top: 6px;
            font-weight: 700;
        }

        .menu-label {
            font-size: 10px;
            color: #b9cbed;
            margin: 18px 12px 9px;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            font-weight: 700;
        }

        .menu a {
            display: flex;
            gap: 13px;
            align-items: center;
            padding: 12px 14px;
            margin: 4px 0;
            color: #e5edff;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .menu a i {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255, 255, 255, .17);
            color: white;
        }

        .menu a.active {
            font-weight: 700;
            box-shadow: inset 3px 0 #f3a712;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout button {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, .25);
            background: rgba(255, 255, 255, .07);
            color: white;
            padding: 11px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 12px;
            transition: .2s;
        }

        .logout button:hover {
            background: rgba(255, 255, 255, .17);
        }

        .main {
            margin-left: 255px;
            min-height: 100vh;
            padding: 27px 32px;
            transition: .3s;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h2 {
            font-size: 23px;
            color: #1c3559;
            font-weight: 750;
        }

        .topbar p {
            color: #8491a8;
            font-size: 12px;
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .avatar {
            width: 41px;
            height: 41px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dce7ff;
            color: #173b82;
            border-radius: 50%;
            font-weight: 750;
            font-size: 14px;
        }

        .profile strong {
            font-size: 12px;
            color: #243b5c;
        }

        .profile small {
            color: #8491a8;
            font-size: 11px;
        }

        .mobile-menu {
            display: none;
            border: none;
            background: #173b82;
            color: white;
            border-radius: 8px;
            width: 38px;
            height: 38px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        @media(max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 30, 55, .4);
                z-index: 999;
            }

            .main {
                margin-left: 0;
                padding: 22px;
            }

            .mobile-menu {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }

        @media(max-width: 500px) {
            .main {
                padding: 18px 14px;
            }

            .topbar h2 {
                font-size: 19px;
            }

            .profile-info {
                display: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar" id="sidebar">

        <div class="logo">SIMKO<span>.</span></div>

        <div class="org">
            <small>Organisasi Aktif</small>
            <h3>{{ $pengaturan->nama_organisasi ?? 'Organisasi SIMKO' }}</h3>
        </div>

        <div class="menu-label">Menu Utama</div>

        <nav class="menu">
            <a href="{{ route('bendahara.dashboard') }}"
                class="{{ request()->routeIs('bendahara.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('bendahara.kas-organisasi.index') }}"
                class="{{ request()->is('bendahara/kas-organisasi*') ? 'active' : '' }}">
                <i class="fas fa-wallet"></i>
                <span>Kas Organisasi</span>
            </a>

            <a href="{{ route('bendahara.budget-requests.index') }}"
                class="{{ request()->is('bendahara/budget-requests*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i>
                <span>Pengajuan Dana</span>
            </a>

            <a href="{{ route('bendahara.pencairan-dana.index') }}"
                class="{{ request()->routeIs('bendahara.pencairan-dana.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-transfer"></i>
                <span>Pencairan Dana</span>
            </a>

            <a href="{{ route('bendahara.realisasi-anggaran.index') }}"
                class="{{ request()->routeIs('bendahara.realisasi-anggaran.*') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Realisasi Anggaran</span>
            </a>

            <a href="{{ route('bendahara.pengembalian-dana.index') }}"
                class="sidebar-link {{ request()->routeIs('bendahara.pengembalian-dana.*') ? 'active' : '' }}">

                <i class="fas fa-rotate-left"></i>
                <span>Pengembalian Dana</span>

            </a>
        </nav>

        <div class="menu-label">Lainnya</div>

        <nav class="menu">
            <a href="{{ route('bendahara.laporan-keuangan.index') }}"
                class="sidebar-link {{ request()->routeIs('bendahara.laporan-keuangan.*') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i>
                <span>Laporan Keuangan</span>
            </a>

            <a href="{{ route('bendahara.activity-logs.index') }}"
                class="sidebar-link {{ request()->routeIs('bendahara.activity-logs.*') ? 'active' : '' }}">
                <i class="fas fa-clock-rotate-left"></i>
                <span>Log Aktivitas</span>
            </a>

            <a href="{{ route('security.index') }}"
                class="sidebar-link {{ request()->routeIs('security.*') ? 'active' : '' }}">
                <i class="fas fa-shield-halved"></i>
                <span>Keamanan Akun</span>
            </a>

            <a href="{{ route('bendahara.pengaturan.index') }}"
                class="sidebar-link {{ request()->routeIs('bendahara.pengaturan.*') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <form class="logout" action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    <i class="fas fa-right-from-bracket mr-2"></i>
                    Keluar dari SIMKO
                </button>
            </form>
        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <main class="main">

        <header class="topbar">
            <div style="display:flex; align-items:center; gap:13px;">
                <button class="mobile-menu" id="mobileMenu" type="button">
                    <i class="fas fa-bars"></i>
                </button>

                <div>
                    <h2>@yield('page-title', 'Dashboard')</h2>
                    <p>Kelola keuangan organisasi melalui SIMKO</p>
                </div>
            </div>

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ auth()->user()->name ?? 'Bendahara' }}</strong><br>
                    <small>Bendahara</small>
                </div>
            </div>
        </header>

        @yield('content')

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const mobileMenu = document.getElementById('mobileMenu');

            function toggleSidebar() {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
            }

            mobileMenu.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', toggleSidebar);
        });
    </script>

    @include('layouts.partials.tab-session-guard')
    @stack('scripts')

    @include('partials.idle-timeout')
    @include('partials.login-session-notifications')

</body>

</html>
