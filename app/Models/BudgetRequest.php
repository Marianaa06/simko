<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetRequest extends Model
{
    protected $fillable = [
        'organization_id',
        'budget_period_id',
        'division_id',
        'budget_category_id',
        'user_id',
        'request_number',
        'title',
        'description',
        'requested_amount',
        'activity_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'activity_date' => 'date',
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

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }

    public function budgetCategory(): BelongsTo
    {
        return $this->belongsTo(BudgetCategory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(BudgetRequestApproval::class);
    }

    public function disbursements(): HasMany
    {
        return $this->hasMany(Disbursement::class);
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
