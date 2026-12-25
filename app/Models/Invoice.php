<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    /**
     * These must match the real `invoices` table columns exactly.
     *
     * NOTE: this list used to contain stale/invented column names
     * (invoice_date, invoice_amount, invoice_discount, invoice_total,
     * invoice_status) that do not exist on the table. Because none of
     * those matched real columns, every Invoice::create([...]) /
     * $invoice->update([...]) call anywhere in the app that tried to
     * set subtotal/total_amount/payment_status/etc. was silently
     * ignored by Eloquent's mass-assignment guard (no error is thrown
     * for a non-fillable key) - so registration and reactivation
     * invoices were always saved with total_amount stuck at 0. Keep
     * this list in sync with the migrations in
     * database/migrations/*_invoices_table.php.
     */
    protected $fillable = [
        'patient_id',
        'visit_id',
        'invoice_number',
        'subtotal',
        'discount',
        'tax',
        'total_amount',
        'payment_status',
        'paid_at',
        'payment_method',
        'paid_amount',
        'reference',
        'paid_by',
        // Where this invoice came from: 'registration', 'reactivation',
        // or 'quick_service' (a walk-in counter sale with no patient
        // record). Older rows may have this as null - treated as
        // 'registration' everywhere it's read.
        'source',
        // Name typed in by the cashier for a walk-in quick-service sale
        // that has no registered patient (patient_id is null).
        'walk_in_name',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /** cashier who took the payment */
    public function paidBy()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}
