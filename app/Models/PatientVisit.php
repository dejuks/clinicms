<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientVisit extends Model
{
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'visit_date',
        'visit_type',
        'chief_complaint',
        'diagnosis',
        'status'
    ];
    public function patient()
    {
        return $this->belongsTo(
            Patient::class
        );
    }
    public function doctor()
    {
        return $this->belongsTo(
            User::class,
            'doctor_id'
        );
    }
}
