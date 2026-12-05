<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pastikan tabel sesi database tersedia untuk SESSION_DRIVER=database.
 * Migrasi ini sengaja bersifat idempoten karena instalasi lokal mungkin
 * sudah memiliki tabel yang dibuat oleh `php artisan session:table`.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sessions')) {
            return;
        }

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        // Tabel sesi tidak dihapus agar tidak memaksa logout semua pengguna
        // saat rollback migrasi fitur notifikasi login.
    }
};
