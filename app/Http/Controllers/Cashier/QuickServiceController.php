<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * "Quick / counter services" - sold straight at reception/cashier with
 * no patient card and no doctor visit (BP check, wound care, Implanon /
 * Jadelle removal, etc. - the price list from Dr. Mohaba Ibrahim).
 *
 * Each sale becomes a normal Invoice (patient_id left null, source =
 * 'quick_service'), paid in full at the moment of sale, so it shows up
 * on the admin "Money by source" dashboard like everything else - the
 * whole point of the request was for admin to be able to see this
 * revenue instead of it only being known to reception/cashier.
 */
class QuickServiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with('items.service')
            ->where('source', 'quick_service')
            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('walk_in_name', 'like', '%' . $request->search . '%')
                        ->orWhere('invoice_number', 'like', '%' . $request->search . '%');
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('cashier.quick-services.index', compact('invoices'));
    }

    public function create()
    {
        $services = Service::where('category', 'quick_service')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('cashier.quick-services.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'walk_in_name' => 'nullable|string|max:255',
            'qty' => 'required|array',
            'qty.*' => 'nullable|integer|min:0',
            'payment_method' => 'required|in:cash,telebirr,bank',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_reference' => 'nullable|string|max:255',
        ]);

        if ($request->payment_method !== 'cash' && !$request->payment_reference) {
            return back()
                ->withInput()
                ->with('error', 'A transaction reference is required for ' . $request->payment_method . ' payments.');
        }

        $selected = collect($request->qty)
            ->filter(fn ($qty) => (int) $qty > 0);

        if ($selected->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Select at least one service and a quantity.');
        }

        $services = Service::whereIn('id', $selected->keys())->get()->keyBy('id');

        $total = $selected->sum(fn ($qty, $serviceId) => $services[$serviceId]->price * (int) $qty);

        if ((float) $request->amount_paid < (float) $total) {
            $shortfall = number_format($total - $request->amount_paid, 2);
            return back()
                ->withInput()
                ->with('error', "Amount received is short by {$shortfall}. Total due is " . number_format($total, 2) . '.');
        }

        $invoice = DB::transaction(function () use ($request, $selected, $services, $total) {
            $invoice = Invoice::create([
                'patient_id' => null,
                'invoice_number' => 'INV-QS-' . time(),
                'subtotal' => $total,
                'discount' => 0,
                'tax' => 0,
                'total_amount' => $total,
                'payment_status' => 'Paid',
                'source' => 'quick_service',
                'walk_in_name' => $request->walk_in_name,
                'paid_at' => now(),
                'payment_method' => $request->payment_method,
                'paid_amount' => $request->amount_paid,
                'reference' => $request->payment_reference,
                'paid_by' => auth()->id(),
            ]);

            foreach ($selected as $serviceId => $qty) {
                $service = $services[$serviceId];
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'service_id' => $service->id,
                    'quantity' => (int) $qty,
                    'unit_price' => $service->price,
                    'total' => $service->price * (int) $qty,
                ]);
            }

            return $invoice;
        });

        $change = $request->amount_paid - $total;

        return redirect()
            ->route('cashier.quick-services.receipt', $invoice->id)
            ->with('success', 'Sale recorded. Change due: ' . number_format(max($change, 0), 2));
    }

    public function receipt(Invoice $invoice)
    {
        abort_unless($invoice->source === 'quick_service', 404);

        $invoice->load('items.service');

        return view('cashier.quick-services.receipt', compact('invoice'));
    }
}
