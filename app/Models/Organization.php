<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Organization extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'description',
        'is_active',
    ];

    public function setting(): HasOne
    {
        return $this->hasOne(OrganizationSetting::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'organization_user'
        )->withPivot([
            'role_id',
            'is_active',
        ])->withTimestamps();
    }

    public function divisions(): HasMany
    {
        return $this->hasMany(Division::class);
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(OrganizationBudget::class);
    }
}
