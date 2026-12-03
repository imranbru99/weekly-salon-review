<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySalonReviewDiary extends Model
{
    protected $table = 'b0701_diary';

    protected $fillable = ['witness_name', 'next_step', 'happened_on', 'follow_up_on', 'closed_flag', 'entry_body'];

    protected $casts = ['happened_on' => 'date', 'follow_up_on' => 'date', 'closed_flag' => 'boolean'];
}
