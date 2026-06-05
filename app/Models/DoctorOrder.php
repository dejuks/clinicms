<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorOrder extends Model
{
    //
    public function patient()
    {
        return $this->belongsTo(
            Patient::class
        );
    }

    public function encounter()
    {
        return $this->belongsTo(
            Encounter::class
        );
    }

    public function doctor()
    {
        return $this->belongsTo(
            User::class,
            'ordered_by'
        );
    }

    public function items()
    {
        return $this->hasMany(
            DoctorOrderItem::class
        );
    }
}
