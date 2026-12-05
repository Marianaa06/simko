<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $token_hash
 * @property string $approve_token_hash
 * @property string $deny_token_hash
 * @property bool $remember
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string $status
 * @property int|null $otp_code_id
 * @property Carbon $expires_at
 * @property Carbon|null $responded_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 */
class LoginApprovalChallenge extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'remember' => 'boolean',
            'otp_code_id' => 'integer',
            'ip_address' => 'encrypted',
            'user_agent' => 'encrypted',
            'expires_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending' && $this->expires_at->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
