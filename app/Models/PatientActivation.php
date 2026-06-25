<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientActivation extends Model
{
    protected $fillable = [

        'patient_id',
        'activation_type',
        'amount',
        'queue_number',
        'status',
        'is_current',
        'activated_at',
        'expires_at'

    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
