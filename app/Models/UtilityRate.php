<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UtilityRate extends Model
{
    protected $fillable = [
        'type',
        'unit_price',
        'effective_date',
    ];

    protected $casts = [
        'unit_price' => 'float',
        'effective_date' => 'date',
    ];
}
