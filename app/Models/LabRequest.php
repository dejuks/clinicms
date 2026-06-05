<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabRequest extends Model
{
    protected $fillable = [

        'encounter_id',
        'patient_id',
        'doctor_id',
        'laboratorist_id',
        'cashier_id',
        'total_cost',
        'status',
        'doctor_note',
        'lab_note',
        'requested_at',
        'paid_at',
        'completed_at'
    ];

    protected $casts = [

        'total_cost' => 'decimal:2',
        'requested_at' => 'datetime',
        'completed_at' => 'datetime',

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

    public function doctor()
    {
        return $this->belongsTo(
            User::class,
            'doctor_id'
        );
    }

    public function items()
    {
        return $this->hasMany(
            LabRequestItem::class
        );
    }
    public function cashier()
    {
        return $this->belongsTo(
            User::class,
            'cashier_id'
        );
    }

    public function laboratorist()
    {
        return $this->belongsTo(
            User::class,
            'laboratorist_id'
        );
    }
    public function results()
    {
        return $this->hasMany(
            LaboratoryResult::class
        );
    }
    public function laboratoryResults()
    {
        return $this->hasMany(
            LaboratoryResult::class,
            'lab_request_id'
        );
    }

    public function encounter()
    {
        return $this->belongsTo(
            Encounter::class
        );
    }
}
