<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $connection = 'tenant';
    protected $fillable = ['name', 'slug'];
}
