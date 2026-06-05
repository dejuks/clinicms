<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\LabRequest;

class LabCashierController extends Controller
{
    public function index()
    {
        $orders = LabRequest::with([

            'patient',
            'doctor',
            'items.labTest.service'

        ])
            ->latest()
            ->paginate(20);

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
