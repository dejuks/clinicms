<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabRequestItem extends Model
{
    protected $fillable = [

        'lab_request_id',
        'lab_test_id',
        'price',
        'note',
        'result',
        'status',
        'unit',
        'reference_range',
        'completed'

    ];

    protected $casts = [

        'price' => 'decimal:2',

        'completed' => 'boolean'

    ];

    public function laboratoryResult()
    {
        return $this->hasOne(
            LaboratoryResult::class,
            'lab_request_item_id'
        );
    }
    public function labTest()
    {
        return $this->belongsTo(
            LabTest::class,
            'lab_test_id'
        );
    }
}
