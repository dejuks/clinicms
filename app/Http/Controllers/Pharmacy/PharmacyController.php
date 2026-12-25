<?php

namespace App\Http\Controllers\Pharmacy;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicationRequest;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PharmacyController extends Controller
{
    public function index(Request $request)
    {
        $orders = MedicationRequest::whereHas('patient')->with([

            'patient',
            'doctor',
            'items.medicine',

        ])
            // only show orders that have been paid for (or already dispensed, for history)
            ->where(function ($query) {

                $query->where('status', 'paid')
                    ->orWhere('status', 'dispensed');

            })
            ->when($request->search, function ($query) use ($request) {

                $query->whereHas('patient', function ($q) use ($request) {

                    $q->where('first_name', 'like', '%' . $request->search . '%')
                        ->orWhere('last_name', 'like', '%' . $request->search . '%')
                        ->orWhere('patient_code', 'like', '%' . $request->search . '%');

                });

            })
            ->when($request->status, function ($query) use ($request) {

                $query->where('status', $request->status);

            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'pharmacy.medication.index',
            compact('orders')
        );
    }

    public function show(MedicationRequest $medicationRequest)
    {
        $medicationRequest->load([

            'patient',
            'doctor',
            'items.medicine',

        ]);

        return view(
            'pharmacy.medication.show',
            compact('medicationRequest')
        );
    }

    /**
     * Dispense a paid medication request:
     * - deduct stock_quantity from each medicine
     * - log a StockMovement ('OUT') for each item
     * - mark each item and the whole request as dispensed
     */
    public function dispense(
        Request $request,
        MedicationRequest $medicationRequest
    )
    {
        if ($medicationRequest->status !== 'paid') {

            return back()->with(
                'error',
                'Only paid medication requests can be dispensed.'
            );
        }

        $medicationRequest->load('items.medicine');

        DB::beginTransaction();

        try {

            $hadOutOfStock = false;

            foreach ($medicationRequest->items as $item) {

                $medicine = $item->medicine;

                if (! $medicine || $medicine->stock_quantity < $item->quantity) {

                    // Not enough stock — flag this line, skip deduction, keep going
                    $item->update([
                        'status' => 'out_of_stock',
                    ]);

                    $hadOutOfStock = true;

                    continue;
                }

                // 1. Deduct stock
                $medicine->decrement('stock_quantity', $item->quantity);

                // 2. Log stock movement
                StockMovement::create([

                    'medicine_id' => $medicine->id,
                    'movement_type' => 'OUT',
                    'quantity' => $item->quantity,
                    'reference_number' => 'MED-' . $medicationRequest->id,
                    'notes' => 'Dispensed for patient #' . $medicationRequest->patient_id,
                    'created_by' => auth()->id(),

                ]);

                // 3. Mark item dispensed
                $item->update([

                    'status' => 'dispensed',
                    'dispensed_at' => now(),

                ]);
            }

            $medicationRequest->update([

                'status' => $hadOutOfStock ? 'paid' : 'dispensed',
                'pharmacist_id' => auth()->id(),
                'pharmacist_note' => $request->pharmacist_note,
                'dispensed_at' => $hadOutOfStock ? null : now(),

            ]);

            DB::commit();

            if ($hadOutOfStock) {

                return back()->with(
                    'error',
                    'Some items could not be dispensed due to insufficient stock. Please restock and try again.'
                );
            }

            NotificationHelper::sendToRole(
                'doctor',
                'Medication Dispensed',
                'Pharmacy dispensed medication request #' . $medicationRequest->id,
                route('doctor.medication.show', $medicationRequest->id)
            );

            return redirect()
                ->route(
                    'pharmacy.medication.show',
                    $medicationRequest->id
                )
                ->with(
                    'success',
                    'Medication dispensed successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }
}
