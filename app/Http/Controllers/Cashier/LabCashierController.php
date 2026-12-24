<?php

namespace App\Http\Controllers\Cashier;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\LabRequest;
use Illuminate\Http\Request;

class LabCashierController extends Controller
{
    public function index(Request $request)
    {
        $orders = LabRequest::with([
            'patient',
            'doctor',
            'items.labTest.service'
        ])

            // skip orders whose patient was deleted (would crash the page)
            ->whereHas('patient')

            // SEARCH
            ->when($request->search, function ($query) use ($request) {

                $query->whereHas('patient', function ($q) use ($request) {

                    $q->where('first_name', 'like', '%' . $request->search . '%')
                        ->orWhere('middle_name', 'like', '%' . $request->search . '%')
                        ->orWhere('last_name', 'like', '%' . $request->search . '%')
                        ->orWhere('phone', 'like', '%' . $request->search . '%')
                        ->orWhere('patient_code', 'like', '%' . $request->search . '%');

                });

            })

            // FILTER STATUS
            ->when($request->status, function ($query) use ($request) {

                $query->where('status', $request->status);

            })

            ->latest()

            ->paginate(20)

            ->withQueryString();

        return view(
            'cashier.lab.index',
            compact('orders')
        );
    }

    public function pay(LabRequest $labRequest)
    {
        $labRequest->update([

            'status' => 'paid',

            'cashier_id' => auth()->id(),

            'paid_at' => now()

        ]);
        NotificationHelper::sendToRole(
            'laboratory',
            'Payment request received',
            'Lab Request #' . $labRequest->id . ' for ' . optional($labRequest->patient)->first_name . ' ' . optional($labRequest->patient)->last_name . ' is paid - ready for testing.',
            route('laboratorist.lab.show', $labRequest->id)
        );
        return back()->with(
            'success',
            'Payment collected successfully.'
        );
    }
    public function receipt(LabRequest $labRequest)
    {
        $labRequest->load([

            'patient',
            'doctor',
            'items.labTest'

        ]);

        return view(
            'cashier.lab.receipt',
            compact('labRequest')
        );
    }
}
