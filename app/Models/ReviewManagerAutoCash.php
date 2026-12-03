<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerAutoCash extends Model
{
    protected $table = 'b0773_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'issued_on', 'due_on', 'method_name', 'money_state'];

    protected $casts = ['approved_flag' => 'boolean', 'issued_on' => 'date', 'due_on' => 'date'];
}
