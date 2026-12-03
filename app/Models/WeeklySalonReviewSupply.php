<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySalonReviewSupply extends Model
{
    protected $table = 'b0701_supply';

    protected $fillable = ['item_name', 'last_cost', 'next_delivery', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date'];
}
