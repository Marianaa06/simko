<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu baris mewakili satu peristiwa login baru yang harus dikonfirmasi
     * oleh sesi aktif lain. Dua token keputusan hanya disimpan sebagai hash.
     */
    public function up(): void
    {
        Schema::create('login_session_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('login_session_id')->constrained()->cascadeOnDelete();
            $table->text('recipient_session_hashes');
            $table->string('approve_token_hash', 64)->unique();
            $table->string('deny_token_hash', 64)->unique();
            $table->string('status', 20)->default('pending');
            $table->string('response', 20)->nullable();
            $table->timestamp('expires_at');
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['login_session_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_session_notifications');
    }
};
