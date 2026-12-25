<?php

namespace App\Http\Controllers\Cashier;

use App\Helpers\NotificationHelper;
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

        $this->notifyStaff($invoice);

        $change = $request->amount_paid - $total;

        return redirect()
            ->route('cashier.quick-services.receipt', $invoice->id)
            ->with('success', 'Sale recorded. Change due: ' . number_format(max($change, 0), 2));
    }

    /**
     * After payment, tell the nurse and/or the lab (whoever does each service),
     * so the customer no longer has to walk over and explain it.
     */
    private function notifyStaff(Invoice $invoice): void
    {
        $invoice->load('items.service');
        $who = $invoice->walk_in_name ?: 'Walk-in customer';

        $invoice->items
            ->filter(fn ($item) => $item->service)
            ->groupBy(fn ($item) => $item->service->servedByRole())
            ->each(function ($items, $role) use ($invoice, $who) {
                $list = $items->map(fn ($i) => $i->service->name . ($i->quantity > 1 ? ' x' . $i->quantity : ''))->implode(', ');

                NotificationHelper::sendToRole(
                    $role,
                    'Quick Service Paid',
                    $who . ' paid for: ' . $list . ' (' . $invoice->invoice_number . ')',
                    route('quick-work.index', ['invoice' => $invoice->id])
                );
            });
    }

    /** Nurse / lab: counter services paid at the cashier that they must do. */
    public function work(Request $request)
    {
        $role = getRoleName();
        abort_unless(in_array($role, ['nurse', 'laboratory', 'admin'], true), 403);

        $tab = in_array($request->tab, ['waiting', 'done', 'all'], true) ? $request->tab : 'waiting';

        $mine = fn ($item) => $item->service && ($role === 'admin' || $item->service->servedByRole() === $role);

        $invoices = Invoice::with(['items.service', 'items.doneBy', 'paidBy'])
            ->where('source', 'quick_service')
            ->when($request->search, function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('walk_in_name', 'like', '%' . $request->search . '%')
                        ->orWhere('invoice_number', 'like', '%' . $request->search . '%');
                });
            })
            ->when($tab === 'waiting', fn ($q) => $q->whereHas('items', fn ($i) => $i->whereNull('done_at')))
            ->when($tab === 'done', fn ($q) => $q->where('created_at', '>=', now()->subDays(30)))
            ->orderBy('created_at', $tab === 'waiting' ? 'asc' : 'desc') // waiting: first come, first served
            ->limit(300)
            ->get()
            ->map(function ($inv) use ($mine) {
                $inv->setRelation('items', $inv->items->filter($mine)->values());
                $inv->my_waiting = $inv->items->whereNull('done_at')->count();

                return $inv;
            })
            ->filter(fn ($inv) => $inv->items->isNotEmpty())
            ->filter(fn ($inv) => match ($tab) {
                'waiting' => $inv->my_waiting > 0,
                'done' => $inv->my_waiting === 0,
                default => true,
            })
            ->values();

        $waitingCount = $tab === 'waiting' ? $invoices->count() : null;

        return view('quick-work.index', compact('invoices', 'tab', 'role', 'waitingCount'));
    }

    /** Nurse / lab marks their part of a counter-service sale as done. */
    public function markDone(Invoice $invoice)
    {
        $role = getRoleName();
        abort_unless(in_array($role, ['nurse', 'laboratory', 'admin'], true), 403);
        abort_unless($invoice->source === 'quick_service', 404);

        $count = 0;
        foreach ($invoice->items()->with('service')->whereNull('done_at')->get() as $item) {
            if ($item->service && ($role === 'admin' || $item->service->servedByRole() === $role)) {
                $item->update(['done_at' => now(), 'done_by' => auth()->id()]);
                $count++;
            }
        }

        return back()->with('success', $count
            ? 'Marked as done: ' . ($invoice->walk_in_name ?: 'Walk-in customer') . ' (' . $invoice->invoice_number . ')'
            : 'Nothing left to do for this sale.');
    }

    public function receipt(Invoice $invoice)
    {
        abort_unless($invoice->source === 'quick_service', 404);

        $invoice->load('items.service');

        return view('cashier.quick-services.receipt', compact('invoice'));
    }
}
