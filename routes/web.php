<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\BudgetCategoryController;
use App\Http\Controllers\Admin\BudgetPeriodController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\OrganizationBudgetController as AdminOrganizationBudgetController;
use App\Http\Controllers\Admin\OrganizationController as AdminOrganizationController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Anggota\BuktiTransaksiController;
use App\Http\Controllers\Anggota\DashboardController as AnggotaDashboardController;
use App\Http\Controllers\Anggota\LaporanRealisasiController;
use App\Http\Controllers\Anggota\NotifikasiController;
use App\Http\Controllers\Anggota\PengajuanDanaController;
use App\Http\Controllers\Anggota\PengaturanController;
use App\Http\Controllers\Anggota\RiwayatPengajuanController;
use App\Http\Controllers\Auth\AccountSecurityController;
use App\Http\Controllers\Auth\ActivityLoginController;
use App\Http\Controllers\Auth\LoginApprovalController;
use App\Http\Controllers\Auth\LoginOtpController;
use App\Http\Controllers\Auth\LoginSessionController;
use App\Http\Controllers\Auth\TabSessionController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Bendahara\BudgetRequestController as BendaharaBudgetRequestController;
use App\Http\Controllers\Bendahara\DashboardController as BendaharaDashboardController;
use App\Http\Controllers\Bendahara\DisbursementController as BendaharaDisbursementController;
use App\Http\Controllers\Bendahara\FundReturnController;
use App\Http\Controllers\Bendahara\KasOrganisasiController;
use App\Http\Controllers\Bendahara\LaporanKeuanganController;
use App\Http\Controllers\Ketua\ActivityLogController;
use App\Http\Controllers\Ketua\ApprovalController;
use App\Http\Controllers\Ketua\DashboardController as KetuaDashboardController;
use App\Http\Controllers\Ketua\DivisionBudgetController;
use App\Http\Controllers\Ketua\FinancialReportController;
use App\Http\Controllers\Ketua\OrganizationBudgetController;
use App\Http\Controllers\Ketua\RealizationController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PengaturanOrganisasiController;
use App\Services\AuditLogService;
use App\Services\LoginSessionService;
use App\Support\IdleTimeout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/syarat-layanan', [LegalController::class, 'termsOfService'])
    ->name('legal.terms-of-service');

Route::get('/syarat-ketentuan', [LegalController::class, 'termsAndConditions'])
    ->name('legal.terms-and-conditions');

Route::get('/kebijakan-privasi', [LegalController::class, 'privacyPolicy'])
    ->name('legal.privacy-policy');

Route::middleware('guest')->group(function () {
    Route::get('/login/konfirmasi', [LoginApprovalController::class, 'challenge'])
        ->name('login.approval.challenge');

    Route::get('/login/konfirmasi/status', [LoginApprovalController::class, 'status'])
        ->middleware('throttle:30,1')
        ->name('login.approval.status');

    Route::post('/login/konfirmasi/batal', [LoginApprovalController::class, 'cancel'])
        ->name('login.approval.cancel');

    Route::get('/login/otp', [LoginOtpController::class, 'challenge'])
        ->name('login.otp.challenge');

    Route::post('/login/otp', [LoginOtpController::class, 'verify'])
        ->middleware('throttle:otp-verify')
        ->name('login.otp.verify');

    Route::post('/login/otp/kirim-ulang', [LoginOtpController::class, 'resend'])
        ->middleware('throttle:otp-send')
        ->name('login.otp.resend');

    Route::post('/login/otp/batal', [LoginOtpController::class, 'cancel'])
        ->name('login.otp.cancel');
});

// Tautan konfirmasi login sebelum OTP: sengaja dapat diakses tanpa sesi login.
Route::get('/login-konfirmasi/{token}/respon', [LoginApprovalController::class, 'respond'])
    ->middleware('throttle:10,1')
    ->name('login.approval.respond');

// Halaman ringan untuk tab yang dibuka dari tautan email. Sengaja tidak memakai
// middleware guest agar tetap dapat mencoba menutup tab setelah sesi login asal
// berhasil masuk.
Route::get('/login-konfirmasi/disetujui', [LoginApprovalController::class, 'approved'])
    ->middleware('throttle:30,1')
    ->name('login.approval.approved');

// Tautan email konfirmasi login: sengaja dapat diakses tanpa sesi login.
Route::get('/login-sesi/{token}/respon', [LoginSessionController::class, 'respondFromEmail'])
    ->middleware('throttle:10,1')
    ->name('login-session.respond');

// Override route verifikasi email Fortify: jangan wajib auth agar user yang
// baru daftar (belum login) bisa memverifikasi email dari tautan email.
Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware('auth')
    ->prefix('keamanan')
    ->name('login-session.')
    ->group(function () {
        Route::get('/notifikasi-login', [LoginSessionController::class, 'poll'])
            ->name('poll');

        Route::post('/notifikasi-login/{notification}/respon', [LoginSessionController::class, 'respondInApp'])
            ->name('respond.in-app');
    });

Route::middleware('auth')
    ->prefix('keamanan/tab')
    ->name('tab-session.')
    ->group(function () {
        Route::post('/claim', [TabSessionController::class, 'claim'])
            ->name('claim');

        Route::get('/status', [TabSessionController::class, 'status'])
            ->name('status');

        Route::get('/berakhir', [TabSessionController::class, 'expired'])
            ->name('expired');
    });

Route::middleware('auth')
    ->prefix('aktivitas-login')
    ->name('activity-login.')
    ->group(function () {
        Route::get('/', [ActivityLoginController::class, 'index'])
            ->name('index');

        Route::post('/{loginSession}/keluar', [ActivityLoginController::class, 'terminate'])
            ->name('terminate');
    });

Route::post('/logout/idle', function (Request $request) {
    $user = $request->user();

    if ($user) {
        app(LoginSessionService::class)->endCurrentSession($request);

        app(AuditLogService::class)->record(
            action: 'SESSION_IDLE_TIMEOUT',
            module: 'Keamanan',
            description: 'Sesi berakhir karena tidak ada aktivitas.',
            userId: $user->id,
        );
    }

    Auth::guard('web')->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login')->with(
        'status',
        IdleTimeout::message((int) config('security.idle_timeout', 300))
    );
})->middleware('auth')->name('logout.idle');

// Perpanjang sesi dari modal peringatan idle (klik "Lanjut").
Route::post('/sesi/perpanjang', function () {
    return response()->noContent();
})->middleware('auth')->name('session.keep-alive');

// Keamanan akun untuk semua peran
Route::middleware('auth')
    ->prefix('keamanan')
    ->name('security.')
    ->group(function () {
        Route::get('/', [AccountSecurityController::class, 'index'])
            ->name('index');
    });

// Dashboard umum: redirect ke dashboard sesuai role/org
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function (Request $request) {
        $user = $request->user();
        if ($user->isSystemAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $orgId = (int) session('active_organization_id');
        if ($orgId > 0) {
            $role = $user->roleInOrganization($orgId);
            if ($role) {
                return match ($role->name) {
                    'admin' => redirect()->route('admin.dashboard'),
                    'bendahara' => redirect()->route('bendahara.dashboard'),
                    'ketua' => redirect()->route('ketua.dashboard'),
                    'anggota' => redirect()->route('anggota.dashboard'),
                    default => abort(403, 'Role organisasi tidak dikenali.'),
                };
            }
        }

        // Belum pilih organisasi atau tidak ada role
        return redirect()->route('organizations.index');
    })->name('dashboard');
});

// Pemilihan organisasi
Route::middleware('auth')->group(function () {
    Route::get('/organizations', [OrganizationController::class, 'index'])
        ->name('organizations.index');

    Route::post('/organizations/select', [OrganizationController::class, 'select'])
        ->name('organizations.select');
});

Route::resource('/admin/organizations', AdminOrganizationController::class)
    ->except(['show'])
    ->middleware(['auth', 'role:system_admin'])
    ->names('admin.organizations');

Route::patch('/admin/organizations/{organization}/activate', [AdminOrganizationController::class, 'activate'])
    ->middleware(['auth', 'role:system_admin'])
    ->name('admin.organizations.activate');

Route::middleware(['auth', 'role:super_admin'])
    ->prefix('admin/accounts')
    ->name('admin.accounts.')
    ->group(function () {
        Route::get('/', [AccountController::class, 'index'])
            ->name('index');

        Route::patch('/{user}/block', [AccountController::class, 'block'])
            ->name('block');

        Route::patch('/{user}/unblock', [AccountController::class, 'unblock'])
            ->name('unblock');

        Route::patch('/{user}/reset-lockout', [AccountController::class, 'resetLockout'])
            ->name('reset-lockout');

        Route::patch('/{user}/system-role', [AccountController::class, 'updateSystemRole'])
            ->name('update-system-role');
    });

Route::get('/admin/members/attach', [MemberController::class, 'attach'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.members.attach');

Route::post('/admin/members/attach', [MemberController::class, 'attachStore'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.members.attach.store');

Route::resource('/admin/members', MemberController::class)
    ->only(['index', 'create', 'store', 'edit', 'update'])
    ->middleware(['auth', 'role:admin'])
    ->names('admin.members');

Route::patch('/admin/members/{user}/role', [MemberController::class, 'updateRole'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.members.update-role');

Route::patch('/admin/members/{user}/status', [MemberController::class, 'toggleStatus'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.members.toggle-status');

Route::patch('/admin/members/{user}/system-role', [MemberController::class, 'updateSystemRole'])
    ->middleware(['auth', 'role:super_admin'])
    ->name('admin.members.update-system-role');

Route::patch('/admin/members/{user}/block', [MemberController::class, 'blockAccount'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.members.block');

Route::patch('/admin/members/{user}/unblock', [MemberController::class, 'unblockAccount'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.members.unblock');

Route::resource('/admin/divisions', DivisionController::class)
    ->except(['show'])
    ->middleware(['auth', 'role:admin'])
    ->names('admin.divisions');

Route::patch('/admin/divisions/{division}/activate', [DivisionController::class, 'activate'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.divisions.activate');

Route::resource('/admin/budget-periods', BudgetPeriodController::class)
    ->except(['show'])
    ->middleware(['auth', 'role:admin'])
    ->names('admin.budget-periods');

Route::patch('/admin/budget-periods/{budgetPeriod}/activate', [BudgetPeriodController::class, 'activate'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.budget-periods.activate');

Route::resource('/admin/budget-categories', BudgetCategoryController::class)
    ->except(['show'])
    ->middleware(['auth', 'role:admin'])
    ->names('admin.budget-categories');

Route::patch('/admin/budget-categories/{budgetCategory}/activate', [BudgetCategoryController::class, 'activate'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.budget-categories.activate');

Route::get('/admin/activity-logs', [AdminActivityLogController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.activity-logs.index');

Route::get('/admin/settings', [SettingController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.settings.index');

Route::put('/admin/settings', [SettingController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.settings.update');

Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/organization-budgets', [AdminOrganizationBudgetController::class, 'index'])
        ->name('admin.organization-budgets.index');

    Route::get('/admin/organization-budgets/create', [AdminOrganizationBudgetController::class, 'create'])
        ->name('admin.organization-budgets.create');

    Route::post('/admin/organization-budgets', [AdminOrganizationBudgetController::class, 'store'])
        ->name('admin.organization-budgets.store');

    Route::get('/admin/organization-budgets/{organizationBudget}/edit', [AdminOrganizationBudgetController::class, 'edit'])
        ->name('admin.organization-budgets.edit');

    Route::put('/admin/organization-budgets/{organizationBudget}', [AdminOrganizationBudgetController::class, 'update'])
        ->name('admin.organization-budgets.update');

    Route::delete('/admin/organization-budgets/{organizationBudget}', [AdminOrganizationBudgetController::class, 'destroy'])
        ->name('admin.organization-budgets.destroy');
});

Route::get('/ketua/division-budgets', [DivisionBudgetController::class, 'index'])
    ->middleware(['auth', 'role:ketua'])
    ->name('ketua.division-budgets.index');

// Dashboard berdasarkan role
// Dashboard Bendahara
Route::get('/bendahara/dashboard', [BendaharaDashboardController::class, 'index'])
    ->middleware(['auth', 'role:bendahara'])
    ->name('bendahara.dashboard');

Route::middleware(['auth', 'role:bendahara'])
    ->prefix('bendahara')
    ->name('bendahara.')
    ->group(function () {

        // Dashboard Bendahara
        Route::get('/dashboard', [BendaharaDashboardController::class, 'index'])
            ->name('dashboard');

        // Kas Organisasi
        Route::get('/kas-organisasi', [KasOrganisasiController::class, 'index'])
            ->name('kas-organisasi.index');

        Route::post('/kas-organisasi', [KasOrganisasiController::class, 'store'])
            ->name('kas-organisasi.store');

        // Data Pengajuan Dana
        Route::get('/budget-requests', [BendaharaBudgetRequestController::class, 'index'])
            ->name('budget-requests.index');

        Route::get('/budget-requests/{id}', [BendaharaBudgetRequestController::class, 'show'])
            ->name('budget-requests.show');

        Route::post('/budget-requests/{id}/disburse', [BendaharaBudgetRequestController::class, 'disburse'])
            ->name('budget-requests.disburse');

        Route::get('/pencairan-dana', [BendaharaDisbursementController::class, 'index'])
            ->name('pencairan-dana.index');

        Route::get('/realisasi-anggaran', [App\Http\Controllers\Bendahara\RealizationController::class, 'index'])
            ->name('realisasi-anggaran.index');

        Route::get(
            '/realisasi-anggaran/{id}/create',
            [App\Http\Controllers\Bendahara\RealizationController::class, 'create']
        )->name('realisasi-anggaran.create');

        Route::post(
            '/realisasi-anggaran/{id}',
            [App\Http\Controllers\Bendahara\RealizationController::class, 'store']
        )->name('realisasi-anggaran.store');

        Route::get(
            '/pengembalian-dana',
            [FundReturnController::class, 'index']
        )->name('pengembalian-dana.index');

        Route::get(
            '/pengembalian-dana/{id}/create',
            [FundReturnController::class, 'create']
        )->name('pengembalian-dana.create');

        Route::post(
            '/pengembalian-dana/{id}',
            [FundReturnController::class, 'store']
        )->name('pengembalian-dana.store');

        Route::get(
            '/laporan-keuangan',
            [LaporanKeuanganController::class, 'index']
        )->name('laporan-keuangan.index');

        Route::get('/activity-logs', [App\Http\Controllers\Bendahara\ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        Route::get('/pengaturan', [App\Http\Controllers\Bendahara\PengaturanController::class, 'index'])
            ->name('pengaturan.index');
    });

// Role Ketua
Route::get('/ketua/dashboard', [KetuaDashboardController::class, 'index'])
    ->middleware(['auth', 'role:ketua'])
    ->name('ketua.dashboard');

Route::middleware(['auth', 'role:ketua'])->group(function () {

    // Daftar pengajuan dana
    Route::get('/ketua/approvals', [ApprovalController::class, 'index'])
        ->name('ketua.approvals.index');

    // Detail pengajuan dana
    Route::get('/ketua/approvals/{budgetRequest}', [ApprovalController::class, 'show'])
        ->name('ketua.approvals.show');

    Route::get('/ketua/organization-budgets', [OrganizationBudgetController::class, 'index'])
        ->name('ketua.organization-budgets.index');

    Route::get('/ketua/realizations', [RealizationController::class, 'index'])
        ->middleware(['auth', 'role:ketua'])
        ->name('ketua.realizations.index');

    Route::get('/ketua/reports', [FinancialReportController::class, 'index'])
        ->middleware(['auth', 'role:ketua'])
        ->name('ketua.reports.index');

    Route::get('/ketua/activity-logs', [ActivityLogController::class, 'index'])
        ->middleware(['auth', 'role:ketua'])
        ->name('ketua.activity-logs.index');

    Route::get('/ketua/pengaturan-organisasi', [PengaturanOrganisasiController::class, 'index'])
        ->middleware(['auth', 'role:ketua'])
        ->name('ketua.pengaturan-organisasi');

    Route::put('/ketua/pengaturan-organisasi', [PengaturanOrganisasiController::class, 'update'])
        ->middleware(['auth', 'role:ketua'])
        ->name('ketua.pengaturan-organisasi.update');
    // Proses keputusan Ketua
    Route::post('/ketua/approvals/{budgetRequest}/decide', [ApprovalController::class, 'decide'])
        ->name('ketua.approvals.decide');
});

// ROLE ANGGOTA
Route::middleware(['auth', 'role:anggota'])->group(function () {

    Route::get('/anggota/dashboard', [AnggotaDashboardController::class, 'index'])
        ->name('anggota.dashboard');

    Route::get('/anggota/pengajuan-dana/create', [PengajuanDanaController::class, 'create'])
        ->name('anggota.pengajuan-dana.create');

    Route::post('/anggota/pengajuan-dana', [PengajuanDanaController::class, 'store'])
        ->name('anggota.pengajuan-dana.store');

    Route::get('/anggota/riwayat-pengajuan', [RiwayatPengajuanController::class, 'index'])
        ->name('anggota.riwayat-pengajuan.index');

    Route::get('/anggota/laporan-realisasi', [LaporanRealisasiController::class, 'index'])
        ->name('anggota.laporan-realisasi.index');

    Route::get('/anggota/bukti-transaksi', [BuktiTransaksiController::class, 'index'])
        ->name('anggota.bukti-transaksi.index');

    // NOTIFIKASI ANGGOTA
    Route::get('/anggota/notifikasi', [NotifikasiController::class, 'index'])
        ->name('anggota.notifikasi.index');

    Route::patch('/anggota/notifikasi/{id}/dibaca', [NotifikasiController::class, 'tandaiDibaca'])
        ->name('anggota.notifikasi.dibaca');

    Route::patch('/anggota/notifikasi/dibaca-semua', [NotifikasiController::class, 'tandaiSemuaDibaca'])
        ->name('anggota.notifikasi.dibaca-semua');

    // PENGATURAN ANGGOTA
    Route::get('/anggota/pengaturan', [PengaturanController::class, 'index'])
        ->name('anggota.pengaturan.index');

    Route::put('/anggota/pengaturan', [PengaturanController::class, 'update'])
        ->name('anggota.pengaturan.update');
});

require __DIR__.'/settings.php';
