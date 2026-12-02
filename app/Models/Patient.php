<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_code',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'age',
        'phone',
        'email',
        'address',
        'occupation',
        'blood_group',
        'allergies',
        'chronic_disease',
        'emergency_contact_name',
        'emergency_contact_phone',
        'created_by',
        'last_activation_date',
        'card_status'
    ];

    protected $casts = [
        'last_activation_date' => 'date'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function records()
    {
        return $this->hasMany(PatientRecord::class);
    }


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

    public function items()
    {
        return $this->hasMany(
            LabRequestItem::class
        );
    }
    public function activations()
    {
        return $this->hasMany(PatientActivation::class);
    }

    public function currentActivation()
    {
        return $this->hasOne(
            PatientActivation::class
        )->where(
            'is_current',
            true
        )->whereDate(
            'patient_activations.created_at',
            today()
        );
    }

    public function latestActivation()
    {
        return $this->hasOne(
            PatientActivation::class
        )->latestOfMany('activated_at');
    }



//    public function visits()
//    {
//        return $this->hasMany(
//            PatientVisit::class
//        );
//    }
    public function encounters()
    {
        return $this->hasMany(
            Encounter::class,
            'patient_id'
        );
    }

    public function medicationRequests()
    {
        return $this->hasMany(
            MedicationRequest::class,
            'patient_id'
        );
    }


}
