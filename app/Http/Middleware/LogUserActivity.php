<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogUserActivity
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $user = $request->user();

        if (! $user) {
            return;
        }

        if ($request->isMethod('OPTIONS')) {
            return;
        }

        $routeName = (string) ($request->route()?->getName() ?? '');
        $path = '/'.ltrim($request->path(), '/');

        // Hindari membanjiri log dengan polling otomatis.
        $ignoredRoutes = [
            'login-session.poll',
            'tab-session.status',
            'tab-session.claim',
            'tab-session.expired',
            'debugbar.',
            'livewire.update',
            'livewire.upload-file',
        ];

        foreach ($ignoredRoutes as $ignored) {
            if ($routeName === $ignored || str_starts_with($routeName, $ignored)) {
                return;
            }
        }

        // Jangan log polling notifikasi/tab berdasarkan path juga (jaga-jaga).
        if (str_starts_with($path, '/keamanan/notifikasi-login') || str_starts_with($path, '/keamanan/tab/')) {
            return;
        }

        $method = $request->method();
        $status = $response->getStatusCode();

        // Catat semua aktivitas (termasuk GET) sesuai kebutuhan audit superadmin.
        $action = $this->actionFor($method, $routeName, $path);
        $module = $this->moduleFor($routeName, $path);
        $description = $this->descriptionFor($method, $routeName, $path, $status);

        try {
            app(AuditLogService::class)->record(
                action: $action,
                module: $module,
                description: $description,
                oldValues: null,
                newValues: [
                    'method' => $method,
                    'route' => $routeName !== '' ? $routeName : null,
                    'path' => $path,
                    'status' => $status,
                ],
                userId: $user->id,
            );
        } catch (\Throwable) {
            // Jangan gagalkan respons utama bila pencatatan log gagal.
        }
    }

    private function actionFor(string $method, string $routeName, string $path): string
    {
        return match (strtoupper($method)) {
            'POST' => 'CREATE_OR_ACTION',
            'PUT', 'PATCH' => 'UPDATE',
            'DELETE' => 'DELETE',
            default => 'VIEW',
        };
    }

    private function moduleFor(string $routeName, string $path): string
    {
        $map = [
            'admin.organizations' => 'Organisasi',
            'admin.members' => 'Anggota',
            'admin.divisions' => 'Divisi',
            'admin.budget-periods' => 'Periode Anggaran',
            'admin.budget-categories' => 'Kategori Anggaran',
            'admin.accounts' => 'Akun Sistem',
            'admin.settings' => 'Pengaturan',
            'admin.activity-logs' => 'Log Aktivitas',
            'admin.budgets' => 'Anggaran Organisasi',
            'bendahara.' => 'Bendahara',
            'ketua.' => 'Ketua',
            'anggota.' => 'Anggota',
            'profile.' => 'Profil',
            'activity-login.' => 'Aktivitas Login',
            'login-session.' => 'Keamanan Login',
            'password.' => 'Password',
            'verification.' => 'Verifikasi Email',
            'logout' => 'Autentikasi',
        ];

        foreach ($map as $prefix => $module) {
            if ($routeName !== '' && str_starts_with($routeName, $prefix)) {
                return $module;
            }
        }

        return 'Sistem';
    }

    private function descriptionFor(string $method, string $routeName, string $path, int $status): string
    {
        $label = $routeName !== '' ? $routeName : $path;

        return sprintf('%s %s (status %d)', strtoupper($method), $label, $status);
    }
}
