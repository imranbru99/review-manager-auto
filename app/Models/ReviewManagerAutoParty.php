<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerAutoParty extends Model
{
    protected $table = 'b0773_party';

    protected $fillable = ['account_name', 'contact_name', 'priority_band', 'location_name', 'window_start', 'tax_amount'];

    protected $casts = ['window_start' => 'datetime', 'tax_amount' => 'decimal:2'];
}
