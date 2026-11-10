<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('organization_settings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('organization_id')
            ->unique()
            ->constrained('organizations')
            ->cascadeOnDelete();

        $table->string('email')->nullable();
        $table->string('phone', 30)->nullable();
        $table->string('address')->nullable();
        $table->string('logo_path')->nullable();
        $table->string('currency', 3)->default('IDR');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_settings');
    }
};
