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

    /**
     * Age is never negative: "-8" typed by mistake is saved as 8.
     * Empty or unrealistic values (over 130) are saved as empty.
     * Works for every form and import, not only the registration page.
     */
    public function setAgeAttribute($value): void
    {
        if ($value === null || trim((string) $value) === '' || ! is_numeric($value)) {
            $this->attributes['age'] = null;
            return;
        }

        $age = abs((int) $value);

        $this->attributes['age'] = $age <= 130 ? $age : null;
    }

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
    /**
     * FIFO queue (first come, first served) for today's visits.
     *
     * Arrival time = when today's visit was opened at the desk
     * (new registration, free activation or paid reactivation - all treated the same).
     *
     *  1. today's visits still WAITING for this desk, oldest arrival first (FIFO)
     *  2. today's visits already handled (e.g. diagnosed), latest first
     *  3. patients with no visit today, latest registered first
     *
     * @param  array  $waitingStatuses   activation statuses that still need this desk
     * @param  bool   $untilDiagnosed    doctor queue: a visit stays "waiting" only until
     *                                   a diagnosis is written after the patient arrived
     * @param  bool   $newestFirst       true  = the patient activated / reactivated last is on top
     *                                   false = first come, first served (oldest arrival on top)
     */
    public function scopeQueueOrder($query, array $waitingStatuses, bool $untilDiagnosed = false, bool $newestFirst = false)
    {
        $dir = $newestFirst ? 'DESC' : 'ASC';

        $in = implode(',', array_map(fn ($s) => \DB::getPdo()->quote($s), $waitingStatuses));

        $waiting = "qa.id IS NOT NULL AND qa.status IN ($in)";

        if ($untilDiagnosed) {
            $waiting .= " AND NOT EXISTS (
                SELECT 1 FROM diagnoses dq
                JOIN encounters eq ON eq.id = dq.encounter_id
                WHERE eq.patient_id = patients.id AND dq.created_at >= qa.created_at
            )";
        }

        return $query
            ->leftJoin('patient_activations as qa', function ($join) {
                $join->on('patients.id', '=', 'qa.patient_id')
                    ->where('qa.is_current', true)
                    ->where('qa.created_at', '>=', today());
            })
            ->select('patients.*', 'qa.queue_number as today_queue_number', 'qa.created_at as arrived_at', 'qa.status as visit_status')
            ->selectRaw("CASE WHEN $waiting THEN 1 ELSE 0 END AS is_waiting")
            ->orderByRaw("CASE WHEN qa.id IS NULL THEN 2 WHEN $waiting THEN 0 ELSE 1 END")
            ->orderByRaw("CASE WHEN $waiting THEN qa.created_at END $dir")
            ->orderByRaw("CASE WHEN $waiting THEN qa.id END $dir")
            ->orderByDesc('qa.created_at')
            ->orderByDesc('patients.created_at');
    }

    /**
     * Front-desk list: patients opened today first, the most recent one on top
     * (a patient who was just reactivated jumps to the top), then everybody else
     * by registration date.
     */
    public function scopeDeskOrder($query)
    {
        return $query
            ->leftJoin('patient_activations as qa', function ($join) {
                $join->on('patients.id', '=', 'qa.patient_id')
                    ->where('qa.is_current', true)
                    ->where('qa.created_at', '>=', today());
            })
            ->select('patients.*', 'qa.queue_number as today_queue_number', 'qa.created_at as arrived_at', 'qa.status as visit_status')
            ->orderByRaw('CASE WHEN qa.id IS NULL THEN 1 ELSE 0 END')
            ->orderByDesc('qa.created_at')
            ->orderByDesc('qa.id')
            ->orderByDesc('patients.created_at');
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
