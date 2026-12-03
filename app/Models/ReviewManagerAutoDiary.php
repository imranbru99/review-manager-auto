<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerAutoDiary extends Model
{
    protected $table = 'b0773_diary';

    protected $fillable = ['location_name', 'severity', 'witness_name', 'cost_impact', 'diary_note', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
