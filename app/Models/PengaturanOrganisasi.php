<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaturanOrganisasi extends Model
{
    protected $table = 'pengaturan_organisasis';

    protected $fillable = [
        'organization_id',
        'nama_organisasi',
        'logo',
        'fakultas',
        'program_studi',
        'perguruan_tinggi',
        'periode_kepengurusan',
        'nama_ketua',
        'nama_sekretaris',
        'nama_bendahara',
        'mata_uang',
        'tahun_anggaran',
        'deskripsi',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }
}
