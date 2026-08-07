<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationRequest extends Model
{
    protected $fillable = [

        'encounter_id',
        'patient_id',
        'doctor_id',
        'pharmacist_id',
        'cashier_id',
        'total_cost',
        'status',
        'doctor_note',
        'pharmacist_note',
        'requested_at',
        'paid_at',
        'dispensed_at',

    ];

    protected $casts = [

        'total_cost' => 'decimal:2',
        'requested_at' => 'datetime',
        'paid_at' => 'datetime',
        'dispensed_at' => 'datetime',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function encounter()
    {
        return $this->belongsTo(Encounter::class);
    }

    public function doctor()
    {
        return $this->belongsTo(
            User::class,
            'doctor_id'
        );
    }

    public function pharmacist()
    {
        return $this->belongsTo(
            User::class,
            'pharmacist_id'
        );
    }

    public function cashier()
    {
        return $this->belongsTo(
            User::class,
            'cashier_id'
        );
    }

    public function items()
    {
        return $this->hasMany(
            MedicationRequestItem::class
        );
    }
}
