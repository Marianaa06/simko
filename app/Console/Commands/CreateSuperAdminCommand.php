<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateSuperAdminCommand extends Command
{
    protected $signature = 'simko:create-super-admin
        {email? : Email akun super admin}
        {--name= : Nama akun super admin}
        {--password= : Password akun super admin (disarankan lewat prompt)}';

    protected $description = 'Membuat atau mempromosikan akun menjadi Super Admin SIMKO';

    public function handle(): int
    {
        $email = $this->argument('email');
        $name = $this->option('name');
        $password = $this->option('password');

        if (blank($email)) {
            if (! $this->input->isInteractive()) {
                $this->error('Email wajib diisi pada mode non-interaktif.');

                return self::FAILURE;
            }

            $email = $this->ask('Email super admin');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        if (blank($name)) {
            $name = $this->input->isInteractive()
                ? $this->ask('Nama super admin', 'Super Administrator')
                : 'Super Administrator';
        }

        if (blank($password)) {
            if (! $this->input->isInteractive()) {
                $this->error('Password wajib diisi pada mode non-interaktif.');

                return self::FAILURE;
            }

            $password = $this->secret('Password super admin (minimal 8 karakter)');
        }

        if (strlen((string) $password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill([
            'name' => $name,
            'password' => Hash::make($password),
            'is_super_admin' => true,
            'is_system_admin' => true,
            'email_verified_at' => now(),
        ])->save();

        $this->info("Super Admin siap: {$user->email}");

        return self::SUCCESS;
    }
}
