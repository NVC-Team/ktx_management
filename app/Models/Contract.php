<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Bed;
use App\Models\Invoice;

class Contract extends Model
{
    protected $fillable = [
        'user_id',
        'bed_id',
        'start_date',
        'end_date',
        'status',
        'room_price_at_signing',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'room_price_at_signing' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bed()
    {
        return $this->belongsTo(Bed::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }
}
