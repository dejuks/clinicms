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

    /**
     * A visit (activation) only lasts for the day it was opened.
     * Close every activation from an earlier day so the patient can be
     * activated / reactivated again when they come back.
     */
    public static function closeStale(): int
    {
        return static::where('is_current', true)
            ->whereDate('created_at', '<', today())
            ->update(['is_current' => false]);
    }

    /**
     * Close any open activation of this patient before a new one is opened.
     */
    public static function closeForPatient(int $patientId): int
    {
        return static::where('patient_id', $patientId)
            ->where('is_current', true)
            ->update(['is_current' => false]);
    }

    /**
     * Daily ticket number: 1, 2, 3 ... in order of arrival, restarts every day.
     * New registrations, free activations and paid reactivations share ONE queue.
     */
    public static function nextQueueNumber(): int
    {
        return (int) static::whereDate('created_at', today())->max('queue_number') + 1;
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
