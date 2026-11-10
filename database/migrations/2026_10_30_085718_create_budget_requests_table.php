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
    Schema::create('budget_requests', function (Blueprint $table) {
        $table->id();

        $table->foreignId('organization_id')
            ->constrained('organizations')
            ->cascadeOnDelete();

        $table->foreignId('budget_period_id')
            ->constrained('budget_periods')
            ->restrictOnDelete();

        $table->foreignId('division_id')
            ->constrained('divisions')
            ->restrictOnDelete();

        $table->foreignId('budget_category_id')
            ->constrained('budget_categories')
            ->restrictOnDelete();

        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->string('request_number')->unique();
        $table->string('title');
        $table->text('description');
        $table->decimal('requested_amount', 15, 2);
        $table->date('activity_date')->nullable();

        $table->enum('status', [
            'pending',
            'approved',
            'rejected',
            'revision'
        ])->default('pending');

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_requests');
    }
};
