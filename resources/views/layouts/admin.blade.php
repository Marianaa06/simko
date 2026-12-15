<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMKO')</title>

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
        }

        .menu a:hover,
        .menu a.active {
            background: rgba(255, 255, 255, .17);
            color: white;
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
        }

        @media(max-width: 800px) {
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
                font-size: 20px;
                padding: 13px 5px;
            }

            .main {
                margin-left: 75px;
                padding: 23px 18px;
            }
        }

        @media(max-width: 500px) {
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
            <h3>{{ $organization?->name ?? 'Belum ada organisasi' }}</h3>
        </div>

        <div class="menu-label">Menu Utama</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> <span class="label">Dashboard</span>
            </a>

            @if(auth()->user()->isSystemAdmin())
            <a href="{{ route('admin.organizations.index') }}"
                class="{{ request()->routeIs('admin.organizations.*') ? 'active' : '' }}">
                <i class="fas fa-building"></i> <span class="label">Data Organisasi</span>
            </a>
            @endif

            <a href="{{ route('admin.members.index') }}"
                class="{{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> <span class="label">Data Anggota</span>
            </a>

            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.accounts.index') }}"
                class="{{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
                <i class="fas fa-user-shield"></i> <span class="label">Kelola Semua Akun</span>
            </a>
            @endif

            <a href="{{ route('admin.divisions.index') }}"
                class="{{ request()->routeIs('admin.divisions.*') ? 'active' : '' }}">
                <i class="fas fa-landmark"></i> <span class="label">Data Divisi</span>
            </a>

            <a href="{{ route('admin.budget-periods.index') }}"
                class="{{ request()->routeIs('admin.budget-periods.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-days"></i> <span class="label">Periode Anggaran</span>
            </a>

            <a href="{{ route('admin.budget-categories.index') }}"
                class="{{ request()->routeIs('admin.budget-categories.*') ? 'active' : '' }}">
                <i class="fas fa-folder-open"></i> <span class="label">Kategori Anggaran</span>
            </a>

            <a href="{{ route('admin.organization-budgets.index') }}"
                class="{{ request()->routeIs('admin.organization-budgets.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> <span class="label">Alokasi Anggaran</span>
            </a>

        </nav>

        <div class="menu-label">Lainnya</div>

        <nav class="menu">
            <a href="{{ route('admin.activity-logs.index') }}"
                class="{{ request()->routeIs('admin.activity-logs.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i> <span class="label">Log Aktivitas</span>
            </a>

            <a href="{{ route('security.index') }}"
                class="{{ request()->routeIs('security.*') ? 'active' : '' }}">
                <i class="fas fa-shield-halved"></i> <span class="label">Keamanan Akun</span>
            </a>

            <a href="{{ route('admin.settings.index') }}"
                class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fas fa-gear"></i> <span class="label">Pengaturan</span>
            </a>
        </nav>

        <form class="logout" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Keluar dari SIMKO</button>
        </form>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h2>@yield('header', 'Dashboard Admin')</h2>
                <p>@yield('subtitle', 'Pengelolaan Sistem SIMKO')</p>
            </div>

            <div class="profile">
                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <small>Administrator</small>
                </div>
            </div>
        </header>

        @yield('content')
    </main>

    @include('layouts.partials.tab-session-guard')
    @stack('scripts')

    @include('partials.idle-timeout')
    @include('partials.login-session-notifications')

</body>

</html>
