<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Encounter extends Model
{
    protected $fillable = [

        'patient_id',
        'doctor_id',
        'visit_date',
        'chief_complaint',
        'clinical_note',
        'status'
    ];

    public function labRequests()
    {
        return $this->hasMany(
            LabRequest::class,
            'encounter_id'
        );
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function diagnoses()
    {
        return $this->hasMany(
            Diagnosis::class
        );
    }
    public function doctor()
    {
        return $this->belongsTo(
            User::class,
            'doctor_id'
        );
    }
    public function examination()
    {
        return $this->hasOne(
            PhysicalExamination::class,
            'encounter_id'
        );
    }
    public function orderSheets()
    {
        return $this->hasMany(
            OrderSheet::class,
            'encounter_id'
        );
    }
    public function medicationRequests()
    {
        return $this->hasMany(
            MedicationRequest::class,
            'encounter_id'
        );
    }
    public function history()
    {
        return $this->hasOne(
            PatientHistory::class
        );
    }

}
