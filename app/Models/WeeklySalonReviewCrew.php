<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySalonReviewCrew extends Model
{
    protected $table = 'b0701_crew';

    protected $fillable = ['role_title', 'phone_no', 'hired_on', 'station_name', 'review_on', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
