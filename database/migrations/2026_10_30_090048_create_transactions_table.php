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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();

        $table->foreignId('organization_id')
            ->constrained('organizations')
            ->cascadeOnDelete();

        $table->foreignId('budget_period_id')
            ->constrained('budget_periods')
            ->restrictOnDelete();

        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->foreignId('disbursement_id')
            ->nullable()
            ->constrained('disbursements')
            ->restrictOnDelete();

        $table->string('transaction_number')->unique();

        $table->enum('type', [
            'income',
            'expense'
        ]);

        $table->string('description');
        $table->decimal('amount', 15, 2);
        $table->date('transaction_date');

        $table->text('notes')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
