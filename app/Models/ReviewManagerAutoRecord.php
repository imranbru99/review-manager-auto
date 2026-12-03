<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerAutoRecord extends Model
{
    protected $table = 'b0773_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'external_ref', 'renewal_on', 'sequence_no'];

    protected $casts = ['due_on' => 'date', 'renewal_on' => 'date'];
}
