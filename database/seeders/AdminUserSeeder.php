<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (blank($email) || blank($password)) {
            $this->command?->warn(
                'AdminUserSeeder dilewati: set ADMIN_EMAIL dan ADMIN_PASSWORD di .env.'
            );

            return;
        }

        $user = User::firstOrNew(['email' => $email]);

        $user->forceFill([
            'name' => env('ADMIN_NAME', 'Administrator SIMKO'),
            'password' => Hash::make($password),
            'is_system_admin' => true,
            'email_verified_at' => now(),
        ])->save();

        $this->command?->info("Admin sistem siap: {$email}");
    }
}
