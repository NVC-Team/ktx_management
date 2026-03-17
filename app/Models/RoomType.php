<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = [
        'name',
        'base_price',
        'max_occupancy',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
