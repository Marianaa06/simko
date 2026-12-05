<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property bool $is_system_admin
 * @property bool $is_super_admin
 * @property bool $is_blocked
 * @property Carbon|null $blocked_at
 * @property string|null $blocked_reason
 * @property int $failed_login_attempts
 * @property int $lockout_count
 * @property Carbon|null $locked_until
 * @property Carbon|null $last_failed_login_at
 * @property Carbon|null $last_login_at
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable;

    /**
     * @return BelongsToMany<Organization, $this, Pivot, 'pivot'>
     */
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(
            Organization::class,
            'organization_user'
        )->withPivot([
            'role_id',
            'is_active',
        ])->withTimestamps();
    }

    /**
     * @return HasMany<UserAgreement, $this>
     */
    public function agreements(): HasMany
    {
        return $this->hasMany(UserAgreement::class);
    }

    /**
     * @return HasMany<LoginSession, $this>
     */
    public function loginSessions(): HasMany
    {
        return $this->hasMany(LoginSession::class);
    }

    /**
     * @return HasMany<LoginSessionNotification, $this>
     */
    public function loginSessionNotifications(): HasMany
    {
        return $this->hasMany(LoginSessionNotification::class);
    }

    public function roleInOrganization(int $organizationId): ?Role
    {
        $organization = $this->organizations()
            ->where('organizations.id', $organizationId)
            ->wherePivot('is_active', true)
            ->first();

        if (! $organization) {
            return null;
        }

        return Role::find((int) $organization->pivot->getAttribute('role_id'));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_system_admin' => 'boolean',
            'is_super_admin' => 'boolean',
            'is_blocked' => 'boolean',
            'blocked_at' => 'datetime',
            'locked_until' => 'datetime',
            'last_failed_login_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }

    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_super_admin;
    }

    public function isSystemAdmin(): bool
    {
        return $this->isSuperAdmin() || (bool) $this->is_system_admin;
    }

    public function isBlocked(): bool
    {
        return (bool) $this->is_blocked;
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }
}
