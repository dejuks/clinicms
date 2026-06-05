<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
    protected $fillable = [

        'lab_category_id',
        'service_id',
        'name',
        'description',
        'active',
        'sort_order'

    ];

    public function category()
    {
        return $this->belongsTo(
            LabCategory::class,
            'lab_category_id'
        );
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Price Accessor
    |--------------------------------------------------------------------------
    */

    public function getPriceAttribute()
    {
        return $this->service?->price ?? 0;
    }
}
