<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Core\Models\Role;

class TenantUser extends Model
{
    protected $connection = 'tenant';
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'password', 'role_id'];
    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function hasPermission(string $slug): bool
    {
        return $this->role?->hasPermission($slug) ?? false;
    }
}
