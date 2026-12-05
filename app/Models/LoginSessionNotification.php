<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property int $login_session_id
 * @property array<int, string> $recipient_session_hashes
 * @property string $approve_token_hash
 * @property string $deny_token_hash
 * @property string $status
 * @property string|null $response
 * @property Carbon $expires_at
 * @property Carbon|null $responded_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read LoginSession $loginSession
 * @property-read User $user
 */
class LoginSessionNotification extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'recipient_session_hashes' => 'encrypted:array',
            'expires_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<LoginSession, $this> */
    public function loginSession(): BelongsTo
    {
        return $this->belongsTo(LoginSession::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
