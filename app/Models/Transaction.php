<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    protected $fillable = [
        'organization_id',
        'budget_period_id',
        'user_id',
        'disbursement_id',
        'transaction_number',
        'type',
        'description',
        'amount',
        'transaction_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function budgetPeriod(): BelongsTo
    {
        return $this->belongsTo(BudgetPeriod::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function disbursement(): BelongsTo
    {
        return $this->belongsTo(Disbursement::class);
    }

    public function proofs(): HasMany
    {
        return $this->hasMany(TransactionProof::class);
    }

    public function realizations(): HasMany
    {
        return $this->hasMany(BudgetRealization::class);
    }

    public function fundReturns(): HasMany
    {
        return $this->hasMany(FundReturn::class);
    }
}
