<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerAutoCrew extends Model
{
    protected $table = 'b0773_crew';

    protected $fillable = ['phone_no', 'hired_on', 'hours_week', 'station_name', 'review_on', 'shift_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
