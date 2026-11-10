@extends('layouts.admin')

@section('title', 'Kelola Semua Akun')
@section('header', 'Kelola Semua Akun')
@section('subtitle', 'Kelola akses, keamanan, dan peran seluruh akun SIMKO')

@section('content')

<style>
    .account-page {
        padding: 4px 0 20px;
    }

    .account-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .account-heading h2 {
        margin: 0 0 6px;
        color: #172b4d;
        font-size: 22px;
    }

    .account-heading p {
        margin: 0;
        color: #718096;
        font-size: 13px;
    }

    .account-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .summary-card {
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 18px;
        box-shadow: 0 3px 15px rgba(20, 40, 80, .05);
    }

    .summary-card span {
        display: block;
        color: #718096;
        font-size: 12px;
        margin-bottom: 8px;
    }

    .summary-card strong {
        color: #172b4d;
        font-size: 24px;
    }

    .account-card {
        background: white;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 3px 15px rgba(20, 40, 80, .05);
        border: 1px solid #edf0f5;
    }

    .account-filter {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .account-filter input,
    .account-filter select {
        padding: 11px 13px;
        border: 1px solid #dce2eb;
        border-radius: 8px;
        color: #334155;
        background: white;
        font-size: 13px;
    }

    .account-filter input {
        min-width: 260px;
    }

    .account-filter select {
        min-width: 200px;
    }

    .account-filter button {
        border: none;
        background: #173b82;
        color: white;
        padding: 11px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .account-filter a {
        align-self: center;
        color: #64748b;
        font-size: 13px;
        text-decoration: none;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .account-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1080px;
    }

    .account-table th {
        text-align: left;
        padding: 14px 12px;
        color: #718096;
        font-size: 12px;
        background: #f7f9fc;
        border-bottom: 1px solid #e8edf4;
        white-space: nowrap;
    }

    .account-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0f5;
        font-size: 13px;
        color: #334155;
        vertical-align: top;
    }

    .account-table tr:last-child td {
        border-bottom: none;
    }

    .account-name {
        font-weight: 600;
        color: #172b4d;
    }

    .account-email {
        color: #8792a5;
        font-size: 12px;
        margin-top: 4px;
    }

    .account-meta {
        color: #8792a5;
        font-size: 11px;
        margin-top: 5px;
    }

    .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        margin: 0 5px 5px 0;
        white-space: nowrap;
    }

    .badge-active {
        color: #16834a;
        background: #e8f7ee;
    }

    .badge-blocked {
        color: #b91c1c;
        background: #fee2e2;
    }

    .badge-locked {
        color: #b45309;
        background: #fff4df;
    }

    .badge-super {
        color: #92400e;
        background: #fef3c7;
    }

    .badge-system {
        color: #3730a3;
        background: #eef2ff;
    }

    .badge-muted {
        color: #64748b;
        background: #f1f5f9;
    }

    .badge-2fa {
        color: #0f766e;
        background: #ccfbf1;
    }

    .badge-2fa-off {
        color: #64748b;
        background: #f1f5f9;
    }

    .action-group {
        display: flex;
        gap: 7px;
        align-items: center;
        flex-wrap: wrap;
    }

    .action-group form {
        display: inline;
    }

    .btn-action {
        border: none;
        cursor: pointer;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-unblock {
        background: #e8f7ee;
        color: #16834a;
    }

    .btn-reset {
        background: #eef2ff;
        color: #3730a3;
    }

    .btn-block {
        background: #fff0f0;
        color: #b91c1c;
    }

    .btn-2fa {
        background: #fff4df;
        color: #b45309;
    }

    .btn-promote {
        background: #fef3c7;
        color: #92400e;
    }

    .btn-demote {
        background: #f1f5f9;
        color: #475569;
    }

    .alert-success {
        padding: 13px 16px;
        background: #e8f7ee;
        color: #16834a;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .alert-error {
        padding: 13px 16px;
        background: #fff0f0;
        color: #b91c1c;
        border-radius: 9px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .empty-state {
        text-align: center;
        padding: 45px 15px;
        color: #8792a5;
    }

    .empty-state strong {
        display: block;
        color: #334155;
        margin-bottom: 7px;
    }

    .pagination-wrap {
        margin-top: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .pagination-info {
        color: #718096;
        font-size: 12px;
    }

    .account-pagination {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 11px;
        border-radius: 8px;
        border: 1px solid #dce2eb;
        background: white;
        color: #334155;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
    }

    .page-btn:hover {
        border-color: #173b82;
        color: #173b82;
    }

    .page-btn.active {
        background: #173b82;
        border-color: #173b82;
        color: white;
    }

    .page-btn.disabled {
        color: #b6c0cf;
        background: #f7f9fc;
        cursor: not-allowed;
    }

    @media (max-width: 1000px) {
        .account-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .account-summary {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="account-page">

    <div class="account-heading">
        <div>
            <h2>Kelola Semua Akun</h2>
            <p>Aktifkan akun terblokir, reset kunci login, nonaktifkan 2FA, dan atur peran sistem.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="account-summary">
        <div class="summary-card">
            <span>Total Akun</span>
            <strong>{{ $summary['total'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Akun Diblokir</span>
            <strong>{{ $summary['blocked'] }}</strong>
        </div>

        <div class="summary-card">
            <span>Sedang Terkunci</span>
            <strong>{{ $summary['locked'] }}</strong>
        </div>

        <div class="summary-card">
            <span>2FA Aktif</span>
            <strong>{{ $summary['two_factor_enabled'] }}</strong>
        </div>
    </div>

    <div class="account-card">
        <form method="GET" action="{{ route('admin.accounts.index') }}" class="account-filter">
            <input type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau email...">

            <select name="status">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Diblokir</option>
                <option value="locked" {{ request('status') === 'locked' ? 'selected' : '' }}>Terkunci Sementara</option>
                <option value="two_factor_enabled" {{ request('status') === 'two_factor_enabled' ? 'selected' : '' }}>2FA Aktif</option>
                <option value="two_factor_disabled" {{ request('status') === 'two_factor_disabled' ? 'selected' : '' }}>2FA Nonaktif</option>
                <option value="super_admin" {{ request('status') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="system_admin" {{ request('status') === 'system_admin' ? 'selected' : '' }}>Admin Sistem</option>
                <option value="regular" {{ request('status') === 'regular' ? 'selected' : '' }}>Pengguna Biasa</option>
            </select>

            <button type="submit">Terapkan</button>

            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.accounts.index') }}">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table class="account-table">
                <thead>
                    <tr>
                        <th>AKUN</th>
                        <th>ORGANISASI</th>
                        <th>STATUS AKUN</th>
                        <th>2FA</th>
                        <th>PERAN SISTEM</th>
                        <th>LOGIN TERAKHIR</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="account-name">
                                    {{ $user->name }}
                                    @if($user->id === auth()->id())
                                        <span class="badge badge-muted">Akun Anda</span>
                                    @endif
                                </div>
                                <div class="account-email">{{ $user->email }}</div>
                                @if($user->failed_login_attempts > 0)
                                    <div class="account-meta">
                                        Percobaan gagal: {{ $user->failed_login_attempts }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @forelse($user->organizations as $organization)
                                    <div class="account-meta">
                                        {{ $organization->name }}
                                        @if(! $organization->pivot->is_active)
                                            <span class="badge badge-muted">Nonaktif</span>
                                        @endif
                                    </div>
                                @empty
                                    <span class="account-meta">Tidak ada organisasi</span>
                                @endforelse
                            </td>

                            <td>
                                @if($user->isBlocked())
                                    <span class="badge badge-blocked">Diblokir</span>
                                    @if($user->blocked_reason)
                                        <div class="account-meta">{{ $user->blocked_reason }}</div>
                                    @endif
                                @elseif($user->isLocked())
                                    <span class="badge badge-locked">Terkunci</span>
                                    <div class="account-meta">
                                        Sampai {{ $user->locked_until?->format('d M Y H:i') }}
                                    </div>
                                @else
                                    <span class="badge badge-active">Aktif</span>
                                @endif
                            </td>

                            <td>
                                @if($user->hasEnabledTwoFactorAuthentication())
                                    <span class="badge badge-2fa">Aktif</span>
                                @elseif($user->two_factor_secret !== null)
                                    <span class="badge badge-locked">Belum dikonfirmasi</span>
                                @else
                                    <span class="badge badge-2fa-off">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                @if($user->isSuperAdmin())
                                    <span class="badge badge-super">Super Admin</span>
                                @elseif($user->isSystemAdmin())
                                    <span class="badge badge-system">Admin Sistem</span>
                                @else
                                    <span class="badge badge-muted">Pengguna</span>
                                @endif
                            </td>

                            <td>
                                @if($user->last_login_at)
                                    <div>{{ $user->last_login_at->format('d M Y H:i') }}</div>
                                @else
                                    <span class="account-meta">Belum pernah login</span>
                                @endif
                            </td>

                            <td>
                                <div class="action-group">
                                    @if($user->isBlocked())
                                        <form action="{{ route('admin.accounts.unblock', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm(@js('Aktifkan kembali akun '.$user->name.'?'))">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-action btn-unblock">
                                                Aktifkan Akun
                                            </button>
                                        </form>
                                    @elseif($user->id !== auth()->id())
                                        <form action="{{ route('admin.accounts.block', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm(@js('Blokir akun '.$user->name.'? Pengguna tidak akan bisa login.'))">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="reason" value="Diblokir oleh Super Admin.">
                                            <button type="submit" class="btn-action btn-block">
                                                Blokir
                                            </button>
                                        </form>
                                    @endif

                                    @if($user->isLocked() || $user->failed_login_attempts > 0 || $user->lockout_count > 0)
                                        <form action="{{ route('admin.accounts.reset-lockout', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm(@js('Reset kunci login akun '.$user->name.'?'))">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-action btn-reset">
                                                Reset Kunci
                                            </button>
                                        </form>
                                    @endif

                                    @if($user->two_factor_secret !== null && $user->id !== auth()->id())
                                        <form action="{{ route('admin.accounts.disable-two-factor', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm(@js('Nonaktifkan 2FA akun '.$user->name.'? Pengguna harus mendaftarkan ulang authenticator saat login.'))">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-action btn-2fa">
                                                Nonaktifkan 2FA
                                            </button>
                                        </form>
                                    @endif

                                    @if($user->isSuperAdmin())
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('admin.accounts.update-system-role', $user) }}"
                                                method="POST"
                                                onsubmit="return confirm(@js('Turunkan '.$user->name.' menjadi Admin Sistem?'))">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="is_super_admin" value="0">
                                                <button type="submit" class="btn-action btn-demote">
                                                    Turunkan
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <form action="{{ route('admin.accounts.update-system-role', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm(@js('Jadikan '.$user->name.' Super Admin?'))">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="is_super_admin" value="1">
                                            <button type="submit" class="btn-action btn-promote">
                                                Jadikan Super Admin
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <strong>Tidak ada akun yang cocok</strong>
                                    Ubah kata kunci atau filter status akun.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="pagination-wrap">
                <div class="pagination-info">
                    Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }}
                    dari {{ $users->total() }} akun
                </div>

                <nav class="account-pagination" aria-label="Navigasi halaman akun">
                    @if($users->onFirstPage())
                        <span class="page-btn disabled">Sebelumnya</span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" class="page-btn">Sebelumnya</a>
                    @endif

                    @foreach($users->getUrlRange(
                        max(1, $users->currentPage() - 2),
                        min($users->lastPage(), $users->currentPage() + 2)
                    ) as $page => $url)
                        @if($page === $users->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" class="page-btn">Berikutnya</a>
                    @else
                        <span class="page-btn disabled">Berikutnya</span>
                    @endif
                </nav>
            </div>
        @endif
    </div>
</div>

@endsection
