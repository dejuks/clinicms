<?php

namespace App\Http\Controllers\Cashier;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\MedicationRequest;
use Illuminate\Http\Request;

class MedicationCashierController extends Controller
{
    public function index(Request $request)
    {
        $orders = MedicationRequest::whereHas('patient')->with([

            'patient',
            'doctor',
            'items.medicine',

        ])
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
            'cashier.medication.index',
            compact('orders')
        );
    }

    public function pay(MedicationRequest $medicationRequest)
    {
        if ($medicationRequest->status !== 'pending') {

            return back()->with(
                'error',
                'This medication request has already been paid or is no longer pending.'
            );
        }

        $medicationRequest->update([

            'status' => 'paid',
            'cashier_id' => auth()->id(),
            'paid_at' => now(),

        ]);

        NotificationHelper::sendToRole(
            'pharmacy',
            'Payment received',
            'Medication Request #' . $medicationRequest->id . ' is paid - ready for dispensing.',
            route('pharmacy.medication.show', $medicationRequest->id)
        );

        return back()->with(
            'success',
            'Payment collected successfully. Sent to pharmacy for dispensing.'
        );
    }

    public function receipt(MedicationRequest $medicationRequest)
    {
        $medicationRequest->load([

            'patient',
            'doctor',
            'cashier',
            'items.medicine',

        ]);

        return view(
            'cashier.medication.receipt',
            compact('medicationRequest')
        );
    }
}
