<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderSheet extends Model
{
    protected $fillable = [

        'encounter_id',
        'doctor_id',
        'nurse_id',
        'order_date',
        'order_text',

        'amount',
        'balance',
        'paid_amount',
        'payment_status',

        'status',          // MUST EXIST

        'completed_by',
        'completed_at'
    ];

    public function encounter()
    {
        return $this->belongsTo(
            Encounter::class
        );
    }

    public function doctor()
    {
        return $this->belongsTo(
            User::class,
            'doctor_id'
        );
    }

    public function nurse()
    {
        return $this->belongsTo(
            User::class,
            'nurse_id'
        );
    }
}
