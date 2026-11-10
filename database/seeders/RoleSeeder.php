<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Mengelola pengaturan dan data organisasi.',
            ],
            [
                'name' => 'bendahara',
                'display_name' => 'Bendahara',
                'description' => 'Mengelola anggaran dan transaksi keuangan.',
            ],
            [
                'name' => 'ketua',
                'display_name' => 'Ketua',
                'description' => 'Menyetujui atau menolak pengajuan anggaran.',
            ],
            [
                'name' => 'anggota',
                'display_name' => 'Anggota',
                'description' => 'Mengajukan kebutuhan dan laporan penggunaan dana.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
    }
}
