<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerAutoSupply extends Model
{
    protected $table = 'b0773_supply';

    protected $fillable = ['sku_code', 'last_cost', 'next_delivery', 'preferred', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
