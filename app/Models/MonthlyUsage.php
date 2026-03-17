<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyUsage extends Model
{
    protected $fillable = [
        'room_id',
        'billing_month',
        'electric_old',
        'electric_new',
        'water_old',
        'water_new',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
