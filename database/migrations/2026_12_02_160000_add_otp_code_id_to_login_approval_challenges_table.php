<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * OTP diterbitkan tepat saat pemilik akun menyetujui percobaan login dari
     * email. Kolom ini menautkan OTP tersebut ke challenge agar sesi browser
     * yang memulai login dapat mengambil alih kode tanpa menerbitkannya ulang.
     */
    public function up(): void
    {
        Schema::table('login_approval_challenges', function (Blueprint $table) {
            $table->foreignId('otp_code_id')
                ->nullable()
                ->after('status')
                ->constrained('otp_codes')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('login_approval_challenges', function (Blueprint $table) {
            $table->dropConstrainedForeignId('otp_code_id');
        });
    }
};
