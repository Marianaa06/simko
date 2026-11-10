<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder
{
    public function run(): void
    {
        $organization = DB::table('organizations')
            ->where('slug', 'bem-fakultas-teknik')
            ->first();

        if (!$organization) {
            throw new \RuntimeException(
                'Organisasi BEM Fakultas Teknik belum tersedia.'
            );
        }

        $divisions = [
            'PSDM',
            'Komunikasi dan Informasi',
            'Advokasi dan Kesejahteraan Mahasiswa',
            'Hubungan Luar',
            'Minat dan Bakat',
        ];

        foreach ($divisions as $division) {
            DB::table('divisions')->updateOrInsert(
                [
                    'organization_id' => $organization->id,
                    'name' => $division,
                ],
                [
                    'description' => 'Divisi ' . $division . ' BEM Fakultas Teknik.',
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}