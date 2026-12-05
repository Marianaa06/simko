<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $document_type
 * @property string $version
 * @property Carbon $accepted_at
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class UserAgreement extends Model
{
    /**
     * Jenis dokumen legal yang dicatat persetujuannya saat registrasi.
     */
    public const DOCUMENT_TYPES = [
        'tos' => 'Syarat Layanan',
        'tc' => 'Syarat & Ketentuan',
        'privacy' => 'Kebijakan Privasi',
    ];

    protected $fillable = [
        'user_id',
        'document_type',
        'version',
        'accepted_at',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'accepted_at' => 'datetime',
            'ip_address' => 'encrypted',
            'user_agent' => 'encrypted',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
