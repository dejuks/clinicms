<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $fillable = [

        'category_id',
        'medicine_name',
        'generic_name',
        'barcode',
        'batch_number',
        'buying_price',
        'selling_price',
        'stock_quantity',
        'minimum_stock',
        'expiry_date',

    ];

    protected $casts = [

        'buying_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'expiry_date' => 'date',

    ];

    public function category()
    {
        return $this->belongsTo(
            MedicineCategory::class,
            'category_id'
        );
    }

    public function stockMovements()
    {
        return $this->hasMany(
            StockMovement::class
        );
    }

    public function requestItems()
    {
        return $this->hasMany(
            MedicationRequestItem::class
        );
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->minimum_stock;
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }
}
