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

        'done_at',

        'done_by',
    ];

    protected $casts = [
        'done_at' => 'datetime',
    ];

    public function doneBy()
    {
        return $this->belongsTo(User::class, 'done_by');
    }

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
