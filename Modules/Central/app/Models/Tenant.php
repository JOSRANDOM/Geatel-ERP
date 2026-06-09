<?php

namespace Modules\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tenant extends Model
{
    protected $fillable = ['name', 'slug', 'db_name', 'email'];

    protected static function booted(): void
    {
        static::creating(function (self $tenant) {
            $tenant->slug = Str::slug($tenant->name);
            $tenant->db_name = 'geatel_' . $tenant->slug;
        });
    }
}
