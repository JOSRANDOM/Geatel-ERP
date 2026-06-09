<?php

namespace Modules\Inventory\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $connection = 'tenant';
    protected $fillable = ['name', 'sku', 'price', 'stock'];
}
