<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [

        'invoice_id',

        'service_id',

        'quantity',

        'unit_price',

        'total',

        'note',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONSHIPS
    |--------------------------------------------------------------------------
    */

    // Invoice relationship
    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }

    // Service relationship
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
