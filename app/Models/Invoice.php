<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    //
    protected $fillable = [
        'patient_id',
        'invoice_number',
        'invoice_date',
        'invoice_amount',
        'invoice_discount',
        'invoice_total',
        'invoice_status',
    ];
    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
