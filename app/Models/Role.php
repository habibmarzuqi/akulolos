<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $dateFormat = 'Y-m-d H:i:s.u';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'scope',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsToMany<Permission, $this>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')->withTimestamps();
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function globalUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'global_user_roles')->withTimestamps();
    }

    /**
     * @return BelongsToMany<TenantMember, $this>
     */
    public function tenantMembers(): BelongsToMany
    {
        return $this->belongsToMany(TenantMember::class, 'user_roles')->withTimestamps();
    }
}
