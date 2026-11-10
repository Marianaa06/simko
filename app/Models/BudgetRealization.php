<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetRealization extends Model
{
    protected $fillable = [
        'organization_id',
        'budget_request_id',
        'transaction_id',
        'user_id',
        'realized_amount',
        'realization_date',
        'description',  
        'status',
    ];

    protected function casts(): array
    {
        return [
            'realized_amount' => 'decimal:2',
            'realization_date' => 'date',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function budgetRequest(): BelongsTo
    {
        return $this->belongsTo(BudgetRequest::class);
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
