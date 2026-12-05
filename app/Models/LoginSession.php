<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $session_id_hash
 * @property string $session_id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $browser
 * @property string|null $os
 * @property string|null $device
 * @property string $status
 * @property Carbon $logged_in_at
 * @property Carbon|null $verified_at
 * @property Carbon|null $ended_at
 * @property Carbon|null $last_seen_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User $user
 */
class LoginSession extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'session_id' => 'encrypted',
            'ip_address' => 'encrypted',
            'user_agent' => 'encrypted',
            'logged_in_at' => 'datetime',
            'verified_at' => 'datetime',
            'ended_at' => 'datetime',
            'last_seen_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isEnded(): bool
    {
        return $this->status === 'ended' || $this->ended_at !== null;
    }
}
