<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Contract;

class Invoice extends Model
{
    protected $fillable = [
        'user_id',
        'contract_id',
        'billing_month',
        'room_fee',
        'utility_fee',
        'total_amount',
        'status',
        'due_date',
    ];

    protected $casts = [
        'room_fee' => 'float',
        'utility_fee' => 'float',
        'total_amount' => 'float',
        'due_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}
