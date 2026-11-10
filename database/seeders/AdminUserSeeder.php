<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@simko.test'],
            [
                'name' => 'Administrator SIMKO',
                'password' => Hash::make('AdminSIMKO123!'),
            ]
        );

        // Admin Sistem belum terikat pada organisasi tertentu.
        // Penetapan role akan kita atur pada tahap berikutnya.
    }
}
