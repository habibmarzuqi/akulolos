<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserMfaSecret extends Model
{
    protected $dateFormat = 'Y-m-d H:i:s.u';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'secret_encrypted',
        'recovery_codes_encrypted',
        'enabled_at',
        'confirmed_at',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'secret_encrypted',
        'recovery_codes_encrypted',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'enabled_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function isEnabled(): bool
    {
        return $this->enabled_at !== null && $this->confirmed_at !== null;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
