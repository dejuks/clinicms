<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Service;
use App\Models\Patient;
use App\Models\Payment;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | CREATE INVOICE FOR PATIENT
    |--------------------------------------------------------------------------
    */

    public function createForPatient($patientId)
    {
        $patient = Patient::findOrFail($patientId);

        $invoice = Invoice::create([

            'patient_id' => $patient->id,

            'visit_id' => null,

            'invoice_number' => 'INV-' . time(),

            'subtotal' => 0,

            'discount' => 0,

            'tax' => 0,

            'total_amount' => 0,

            'payment_status' => 'Pending',
        ]);

        return $invoice;
    }

    /*
    |--------------------------------------------------------------------------
    | ADD SERVICE
    |--------------------------------------------------------------------------
    */

    public function addService(Request $request)
    {
        $request->validate([

            'invoice_id' => 'required|exists:invoices,id',

            'service_id' => 'required|exists:services,id',

            'quantity' => 'required|integer|min:1',
        ]);

        $service = Service::findOrFail($request->service_id);

        $total = $service->price * $request->quantity;

        InvoiceItem::create([

            'invoice_id' => $request->invoice_id,

            'service_id' => $service->id,

            'quantity' => $request->quantity,

            'unit_price' => $service->price,

            'total' => $total,
        ]);

        $this->recalculateInvoice($request->invoice_id);

        return back()->with('success', 'Service added successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | RECALCULATE TOTAL
    |--------------------------------------------------------------------------
    */

    private function recalculateInvoice($invoiceId)
    {
        $invoice = Invoice::findOrFail($invoiceId);

        $subtotal = InvoiceItem::where('invoice_id', $invoiceId)
            ->sum('total');

        $discount = $invoice->discount ?? 0;

        $tax = $invoice->tax ?? 0;

        $netTotal = ($subtotal + $tax) - $discount;

        $invoice->update([

            'subtotal' => $subtotal,

            'total_amount' => $netTotal,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PAYMENT PAGE
    |--------------------------------------------------------------------------
    */

    public function payment($id)
    {
        $invoice = Invoice::with([
            'patient',
            'items.service'
        ])->findOrFail($id);

        return view('invoices.payment', compact('invoice'));
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS PAYMENT
    |--------------------------------------------------------------------------
    */

    public function processPayment(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $request->validate([

            'payment_method' => 'required',

            'amount' => 'required|numeric|min:1',
        ]);

        Payment::create([

            'invoice_id' => $invoice->id,

            'payment_method' => $request->payment_method,

            'amount' => $request->amount,

            'transaction_reference' => $request->transaction_reference,

            'payment_date' => now(),

            'received_by' => auth()->id(),
        ]);

        // UPDATE STATUS
        $invoice->update([

            'payment_status' => 'Paid'
        ]);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Payment completed successfully');
    }
    public function pay(Request $request, $id)
    {
        $request->validate([
            'payment_method' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'reference' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($id);

//        if ($invoice->status !== 'approved') {
//            return back()->with('error', 'Invoice must be approved before payment.');
//        }

        // NOTE: there is no `status` column on invoices - only
        // `payment_status` (enum Pending/Partial/Paid). Checking the
        // non-existent column here always evaluated to false, so an
        // already-paid invoice could be "paid" again without being
        // blocked.
        if ($invoice->payment_status === 'Paid') {
            return back()->with('error', 'Invoice already paid.');
        }

        // update invoice
        $invoice->payment_status = 'Paid';
        $invoice->paid_at = now();
        $invoice->payment_method = $request->payment_method;
        $invoice->paid_amount = $request->amount;
        $invoice->reference = $request->reference;
        $invoice->paid_by = auth()->id();
        $invoice->save();

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function approve($id)
    {
        $invoice = Invoice::findOrFail($id);

        if ($invoice->status === 'approved') {
            return back()->with('error', 'Invoice already approved.');
        }

        $invoice->status = 'approved';
        $invoice->approved_by = auth()->id();
        $invoice->approved_at = now();
        $invoice->save();

        return back()->with('success', 'Invoice approved successfully.');
    }

    public function show($id)
    {
        $invoice = Invoice::with(['patient', 'items.service'])
            ->findOrFail($id);

        return view('invoices.show', compact('invoice'));
    }
}
