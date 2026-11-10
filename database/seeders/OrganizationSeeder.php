<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrganizationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('organizations')->insert([
            'name' => 'BEM Fakultas Teknik',
            'slug' => Str::slug('BEM Fakultas Teknik'),
            'type' => 'BEM',
            'description' => 'Organisasi Badan Eksekutif Mahasiswa Fakultas Teknik.',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}