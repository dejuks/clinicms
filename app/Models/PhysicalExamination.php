<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhysicalExamination extends Model
{
    //
    protected $fillable = [

        'encounter_id',
        'general_appearance',
        'heent',
        'cardiovascular',
        'respiratory',
        'abdomen',
        'neurological',
        'musculoskeletal',
        'skin',
        'notes'
    ];

    public function encounter()
    {
        return $this->belongsTo(
            Encounter::class
        );
    }
}
