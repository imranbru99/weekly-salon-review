<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySalonReviewCash extends Model
{
    protected $table = 'b0701_cash';

    protected $fillable = ['payer_name', 'due_on', 'money_state', 'reference_code', 'currency_code', 'money_note'];

    protected $casts = ['due_on' => 'date'];
}
