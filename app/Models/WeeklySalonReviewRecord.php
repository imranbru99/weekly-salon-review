<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySalonReviewRecord extends Model
{
    protected $table = 'b0701_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'opened_on', 'due_on', 'external_ref'];

    protected $casts = ['retail_added' => 'boolean', 'opened_on' => 'date', 'due_on' => 'date'];
}
