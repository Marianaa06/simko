<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_organisasis', function (Blueprint $table) {
            $table->id();

            // Identitas Organisasi
            $table->string('nama_organisasi');
            $table->string('logo')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('program_studi')->nullable();
            $table->string('perguruan_tinggi')->nullable();

            // Informasi Kepengurusan
            $table->string('periode_kepengurusan')->nullable();
            $table->string('nama_ketua')->nullable();
            $table->string('nama_sekretaris')->nullable();
            $table->string('nama_bendahara')->nullable();

            // Pengaturan Keuangan
            $table->string('mata_uang')->default('IDR');
            $table->year('tahun_anggaran')->nullable();

            // Informasi Tambahan
            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_organisasis');
    }
};
