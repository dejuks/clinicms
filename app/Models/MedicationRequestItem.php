<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicationRequestItem extends Model
{
    protected $fillable = [

        'medication_request_id',
        'medicine_id',
        'dosage',
        'frequency',
        'duration',
        'quantity',
        'unit_price',
        'total',
        'instructions',
        'status',
        'dispensed_at',

    ];

    protected $casts = [

        'unit_price' => 'decimal:2',
        'total' => 'decimal:2',
        'dispensed_at' => 'datetime',

    ];

    public function medicationRequest()
    {
        return $this->belongsTo(MedicationRequest::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
