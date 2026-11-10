<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('roles')->insert([
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Mengelola pengaturan dan data organisasi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'bendahara',
                'display_name' => 'Bendahara',
                'description' => 'Mengelola anggaran dan transaksi keuangan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ketua',
                'display_name' => 'Ketua',
                'description' => 'Menyetujui atau menolak pengajuan anggaran.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'anggota',
                'display_name' => 'Anggota',
                'description' => 'Mengajukan kebutuhan dan laporan penggunaan dana.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}