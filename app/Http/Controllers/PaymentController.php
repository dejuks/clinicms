<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    // SHOW PAYMENT PAGE
    public function show($invoiceId)
    {
        $invoice = Invoice::with('items.service', 'patient')->findOrFail($invoiceId);

        return view('payments.show', compact('invoice'));
    }

    // PROCESS PAYMENT
    public function store(Request $request)
    {
        $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'payment_method' => 'required',
            'amount' => 'required',
        ]);

        $invoice = Invoice::findOrFail($request->invoice_id);

        Payment::create([
            'invoice_id' => $invoice->id,
            'payment_method' => $request->payment_method,
            'amount' => $request->amount,
            'payment_date' => now(),
            'received_by' => Auth::id(),
        ]);

        // UPDATE INVOICE STATUS
        $this->updateInvoiceStatus($invoice);

        return redirect()->route('invoices.payment', $invoice->id)
            ->with('success', 'Payment successful');
    }

    // UPDATE STATUS
    private function updateInvoiceStatus($invoice)
    {
        $paid = Payment::where('invoice_id', $invoice->id)->sum('amount');

        if ($paid >= $invoice->net_total) {
            $invoice->update(['status' => 'paid']);
        } elseif ($paid > 0) {
            $invoice->update(['status' => 'partial']);
        } else {
            $invoice->update(['status' => 'pending']);
        }
    }
}
