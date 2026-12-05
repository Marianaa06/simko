<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Konfirmasi login sebelum OTP dikirim. Token keputusan disimpan sebagai
     * hash; tautan email hanya berisi token acak bertanda tangan.
     */
    public function up(): void
    {
        Schema::create('login_approval_challenges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->string('approve_token_hash', 64)->unique();
            $table->string('deny_token_hash', 64)->unique();
            $table->boolean('remember')->default(false);
            $table->text('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('expires_at');
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('login_approval_challenges');
    }
};
