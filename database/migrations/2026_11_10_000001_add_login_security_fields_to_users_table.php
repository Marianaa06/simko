<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_blocked')->default(false)->after('is_super_admin');
            $table->timestamp('blocked_at')->nullable()->after('is_blocked');
            $table->string('blocked_reason')->nullable()->after('blocked_at');
            $table->unsignedInteger('failed_login_attempts')->default(0)->after('blocked_reason');
            $table->unsignedInteger('lockout_count')->default(0)->after('failed_login_attempts');
            $table->timestamp('locked_until')->nullable()->after('lockout_count');
            $table->timestamp('last_failed_login_at')->nullable()->after('locked_until');
            $table->timestamp('last_login_at')->nullable()->after('last_failed_login_at');

            $table->index('is_blocked');
            $table->index('locked_until');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['is_blocked']);
            $table->dropIndex(['locked_until']);

            $table->dropColumn([
                'is_blocked',
                'blocked_at',
                'blocked_reason',
                'failed_login_attempts',
                'lockout_count',
                'locked_until',
                'last_failed_login_at',
                'last_login_at',
            ]);
        });
    }
};
