<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaboratoryResult extends Model
{
    protected $fillable = [

        'lab_request_id',
        'lab_request_item_id',
        'performed_by',
        'result',
        'unit',
        'reference_range',
        'remarks',
        'result_date'
    ];

    public function labRequest()
    {
        return $this->belongsTo(
            LabRequest::class
        );
    }

    public function labRequestItem()
    {
        return $this->belongsTo(
            LabRequestItem::class,
            'lab_request_item_id'
        );
    }
}
