<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Dashboard Ketua') - SIMKO
    </title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7fb;
            color: #1f2937;
        }

        /* =========================
           SIDEBAR
        ========================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;

            background: #173b82;
            color: white;

            display: flex;
            flex-direction: column;

            z-index: 1000;

            box-shadow: 3px 0 12px rgba(0, 0, 0, 0.08);
        }

        .logo {
            padding: 24px 22px 20px;

            font-size: 24px;
            font-weight: 700;

            letter-spacing: 0.5px;
        }

        .logo span {
            color: #dbeafe;
        }

        /* =========================
           ORGANIZATION BOX
        ========================= */

        .organization-box {
            margin: 0 16px 20px;

            padding: 14px;

            background: rgba(255, 255, 255, 0.10);

            border: 1px solid rgba(255, 255, 255, 0.12);

            border-radius: 10px;
        }

        .organization-label {
            font-size: 11px;
            color: #bfdbfe;

            text-transform: uppercase;
            letter-spacing: 0.7px;

            margin-bottom: 6px;
        }

        .organization-name {
            font-size: 14px;
            font-weight: 600;

            line-height: 1.4;
        }

        .organization-status {
            display: flex;
            align-items: center;
            gap: 6px;

            margin-top: 8px;

            font-size: 11px;
            color: #dbeafe;
        }

        .status-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: #4ade80;
        }

        /* =========================
           MENU
        ========================= */

        .menu-wrapper {
            flex: 1;

            overflow-y: auto;

            padding: 0 12px 15px;
        }

        .menu-title {
            padding: 10px 12px 7px;

            font-size: 10px;
            font-weight: 700;

            color: #93c5fd;

            text-transform: uppercase;
            letter-spacing: 0.9px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .menu a {
            display: flex;
            align-items: center;

            gap: 12px;

            padding: 11px 13px;

            border-radius: 8px;

            color: #e5edff;

            text-decoration: none;

            font-size: 13px;
            font-weight: 500;

            transition:
                background 0.2s ease,
                color 0.2s ease,
                transform 0.2s ease;
        }

        .menu a:hover {
            background: rgba(255, 255, 255, 0.10);
            color: white;

            transform: translateX(2px);
        }

        .menu a.active {
            background: white;
            color: #173b82;

            font-weight: 700;

            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .menu-icon {
            width: 22px;

            text-align: center;

            font-size: 16px;

            flex-shrink: 0;
        }

        .menu-label {
            flex: 1;
        }

        /* =========================
           SIDEBAR BOTTOM
        ========================= */

        .sidebar-bottom {
            padding: 14px 16px 18px;

            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }

        .user-mini {
            display: flex;
            align-items: center;

            gap: 10px;

            margin-bottom: 12px;
        }

        .user-avatar-small {
            width: 36px;
            height: 36px;

            border-radius: 50%;

            background: white;
            color: #173b82;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 14px;
            font-weight: 700;

            flex-shrink: 0;
        }

        .user-info {
            min-width: 0;
        }

        .user-name {
            font-size: 12px;
            font-weight: 700;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            margin-top: 2px;

            font-size: 10px;
            color: #bfdbfe;
        }

        .logout-button {
            width: 100%;

            border: 1px solid rgba(255, 255, 255, 0.18);

            background: rgba(255, 255, 255, 0.08);

            color: white;

            padding: 10px 12px;

            border-radius: 8px;

            font-size: 12px;
            font-weight: 600;

            cursor: pointer;

            transition: background 0.2s ease;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        /* =========================
           MAIN CONTENT
        ========================= */

        .main {
            margin-left: 250px;

            min-height: 100vh;

            padding: 0;
        }

        /* =========================
           TOPBAR
        ========================= */

        .topbar {
            height: 70px;

            background: white;

            border-bottom: 1px solid #e5e7eb;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 30px;

            position: sticky;
            top: 0;

            z-index: 100;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 700;

            color: #173b82;
        }

        .topbar-subtitle {
            margin-top: 3px;

            font-size: 11px;

            color: #6b7280;
        }

        .profile {
            display: flex;
            align-items: center;

            gap: 10px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;

            border-radius: 50%;

            background: #173b82;
            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 14px;
            font-weight: 700;
        }

        .profile-info {
            text-align: right;
        }

        .profile-name {
            font-size: 12px;
            font-weight: 700;

            color: #111827;
        }

        .profile-role {
            margin-top: 2px;

            font-size: 10px;

            color: #6b7280;
        }

        /* =========================
           CONTENT
        ========================= */

        .content {
            padding: 30px;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
            }

            .content {
                padding: 22px;
            }

            .topbar {
                padding: 0 22px;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 72px;
            }

            .logo {
                padding: 22px 10px;

                text-align: center;

                font-size: 18px;
            }

            .organization-box {
                margin: 0 8px 15px;

                padding: 10px 6px;

                text-align: center;
            }

            .organization-label,
            .organization-name,
            .organization-status,
            .menu-label,
            .menu-title,
            .user-info,
            .logout-button {
                display: none;
            }

            .menu-wrapper {
                padding: 0 8px;
            }

            .menu a {
                justify-content: center;

                padding: 12px 8px;
            }

            .menu-icon {
                width: auto;
            }

            .sidebar-bottom {
                padding: 12px 8px;
            }

            .user-mini {
                justify-content: center;
            }

            .main {
                margin-left: 72px;
            }

            .topbar {
                padding: 0 16px;
            }

            .topbar-subtitle {
                display: none;
            }

            .content {
                padding: 18px;
            }
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>

    @php
    $activeOrganization = null;

    if (session('active_organization_id')) {
    $activeOrganization = \App\Models\Organization::find(
    session('active_organization_id')
    );
    }

    $user = auth()->user();

    $userName = $user?->name ?? 'Pengguna';

    $userInitial = strtoupper(
    substr($userName, 0, 1)
    );
    @endphp

    <!-- =========================
    SIDEBAR KETUA
========================= -->

    <aside class="sidebar">

        <div class="logo">
            SIMKO<span>.</span>
        </div>

        <div class="organization-box">

            <div class="organization-label">
                Organisasi Aktif
            </div>

            <div class="organization-name">
                {{ $activeOrganization?->name ?? 'Organisasi' }}
            </div>

            <div class="organization-status">
                <span class="status-dot"></span>
                Aktif
            </div>

        </div>

        <div class="menu-wrapper">

            <div class="menu-title">
                Menu Ketua
            </div>

            <nav class="menu">

                <!-- Dashboard -->
                <a href="{{ route('ketua.dashboard') }}"
                    class="{{ request()->routeIs('ketua.dashboard') ? 'active' : '' }}">

                    <span class="menu-icon"><i class="fas fa-chart-pie"></i></span>

                    <span class="menu-label">
                        Dashboard
                    </span>

                </a>

                <!-- Persetujuan Dana -->
                <a href="{{ route('ketua.approvals.index') }}"
                    class="{{ request()->routeIs('ketua.approvals.*') ? 'active' : '' }}">

                    <span class="menu-icon"><i class="fas fa-clipboard-list"></i></span>

                    <span class="menu-label">
                        Persetujuan Dana
                    </span>

                </a>

                <!-- Anggaran Organisasi -->
                <a href="{{ route('ketua.organization-budgets.index') }}"
                    class="{{ request()->routeIs('ketua.organization-budgets.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-money-bill-wave"></i></span>
                    <span class="menu-label">Anggaran Organisasi</span>
                </a>

                <!-- Anggaran Divisi -->
                <a href="{{ route('ketua.division-budgets.index') }}"
                    class="{{ request()->routeIs('ketua.division-budgets.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-building"></i></span>
                    <span class="menu-label">
                        Anggaran Divisi
                    </span>

                </a>

                <!-- Realisasi Kegiatan -->
                <a href="{{ route('ketua.realizations.index') }}"
                    class="{{ request()->routeIs('ketua.realizations.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-receipt"></i></span>
                    <span class="menu-label">
                        Realisasi Kegiatan
                    </span>

                </a>

                <!-- Laporan Keuangan -->
                <a href="{{ route('ketua.reports.index') }}"
                    class="{{ request()->routeIs('ketua.reports.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-chart-line"></i></span>
                    <span class="menu-label">
                        Laporan Keuangan
                    </span>

                </a>

                <!-- Log Aktivitas -->
                <a href="{{ route('ketua.activity-logs.index') }}"
                    class="{{ request()->routeIs('ketua.activity-logs.*') ? 'active' : '' }}">
                    <span class="menu-icon"><i class="fas fa-scroll"></i></span>
                    <span class="menu-label">
                        Log Aktivitas
                    </span>

                </a>

                <div class="menu-title">
                    Pengaturan
                </div>

                <!-- Keamanan Akun -->
                <a href="{{ route('security.index') }}"
                    class="{{ request()->routeIs('security.*') ? 'active' : '' }}">

                    <span class="menu-icon"><i class="fas fa-shield-halved"></i></span>

                    <span class="menu-label">
                        Keamanan Akun
                    </span>

                </a>

                <!-- Pengaturan Organisasi -->
                <a href="{{ route('ketua.pengaturan-organisasi') }}"
                    class="{{ request()->routeIs('ketua.settings.*') ? 'active' : '' }}">

                    <span class="menu-icon"><i class="fas fa-gear"></i></span>

                    <span class="menu-label">
                        Pengaturan Organisasi
                    </span>

                </a>

            </nav>

        </div>

        <!-- SIDEBAR BOTTOM -->

        <div class="sidebar-bottom">

            <div class="user-mini">

                <div class="user-avatar-small">
                    {{ $userInitial }}
                </div>

                <div class="user-info">

                    <div class="user-name">
                        {{ $userName }}
                    </div>

                    <div class="user-role">
                        Ketua
                    </div>

                </div>

            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="fas fa-right-from-bracket"></i> Keluar
                </button>
            </form>

        </div>

    </aside>


    <!-- =========================
     MAIN
========================= -->

    <main class="main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div>

                <div class="topbar-title">
                    @yield('page-title', 'Dashboard Ketua')
                </div>

                <div class="topbar-subtitle">
                    Sistem Informasi Manajemen Keuangan Organisasi
                </div>

            </div>

            <div class="profile">

                <div class="profile-info">

                    <div class="profile-name">
                        {{ $userName }}
                    </div>

                    <div class="profile-role">
                        Ketua
                    </div>

                </div>

                <div class="profile-avatar">
                    {{ $userInitial }}
                </div>

            </div>

        </header>


        <!-- CONTENT -->

        <section class="content">

            @if(session('success'))
            <div style="
                background:#ecfdf5;
                color:#047857;
                border:1px solid #a7f3d0;
                padding:12px 15px;
                border-radius:8px;
                margin-bottom:20px;
                font-size:13px;
            ">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div style="
                background:#fef2f2;
                color:#b91c1c;
                border:1px solid #fecaca;
                padding:12px 15px;
                border-radius:8px;
                margin-bottom:20px;
                font-size:13px;
            ">
                {{ session('error') }}
            </div>
            @endif

            @yield('content')

        </section>

    </main>

    @include('layouts.partials.tab-session-guard')
    @stack('scripts')

    @include('partials.idle-timeout')
    @include('partials.login-session-notifications')

</body>

</html>
