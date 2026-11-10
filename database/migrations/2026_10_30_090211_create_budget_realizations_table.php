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
    Schema::create('budget_realizations', function (Blueprint $table) {
        $table->id();

        $table->foreignId('organization_id')
            ->constrained('organizations')
            ->cascadeOnDelete();

        $table->foreignId('budget_request_id')
            ->constrained('budget_requests')
            ->restrictOnDelete();

        $table->foreignId('transaction_id')
            ->nullable()
            ->constrained('transactions')
            ->restrictOnDelete();

        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->decimal('realized_amount', 15, 2);
        $table->date('realization_date');
        $table->text('description')->nullable();

        $table->enum('status', [
            'pending',
            'verified',
            'rejected'
        ])->default('pending');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_realizations');
    }
};
