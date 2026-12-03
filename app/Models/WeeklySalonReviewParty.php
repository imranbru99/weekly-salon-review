<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySalonReviewParty extends Model
{
    protected $table = 'b0701_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'priority_band', 'location_name', 'approved_flag'];

    protected $casts = ['opened_on' => 'date', 'approved_flag' => 'boolean'];
}
