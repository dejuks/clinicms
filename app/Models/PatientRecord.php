<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientRecord extends Model
{
    protected $fillable = [
        'patient_id',
        'user_id',
        'role',
        'temperature',
        'blood_pressure',
        'pulse',
        'respiratory_rate',
        'oxygen_saturation',
        'symptoms',
        'diagnosis',
        'treatment',
        'notes',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
