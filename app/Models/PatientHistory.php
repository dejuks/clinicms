<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientHistory extends Model
{
    protected $fillable=[

        'encounter_id',

        'history_notes',
        'allergies',

        'general_appearance',
        'lymphoglandular_system',
        'respiratory_system',
        'cardiovascular_system',
        'abdomen_pelvis',
        'genitourinary_system',
        'musculoskeletal_system',
        'integumentary_system',
        'nervous_system',

        'plan'
    ];

    public function encounter()
    {
        return $this->belongsTo(
            Encounter::class
        );
    }
}
