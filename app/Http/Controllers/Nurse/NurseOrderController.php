<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\OrderSheet;
use Illuminate\Http\Request;

class NurseOrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | List Nurse Orders
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $orders = OrderSheet::whereHas('encounter.patient')->with([
            'encounter.patient',
            'doctor',
            'nurse'
        ])
            ->where('nurse_id', auth()->id())   // only assigned nurse
            ->when($request->search, function ($query) use ($request) {

                $query->where(function ($q) use ($request) {

                    $q->whereHas('encounter.patient', function ($patient) use ($request) {

                        $patient->where('first_name', 'like', '%' . $request->search . '%')
                            ->orWhere('last_name', 'like', '%' . $request->search . '%');

                    })
                        ->orWhereDate('created_at', $request->search);

                });

            })
            ->latest()
            ->paginate(15);

        return view(
            'nurses.orders.index',
            compact('orders')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Show Single Order
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $order = OrderSheet::with([
            'encounter.patient',
            'doctor',
            'nurse'
        ])
            ->where('nurse_id', auth()->id())
            ->findOrFail($id);

        return view(
            'nurses.orders.show',
            compact('order')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Start Order Processing
    |--------------------------------------------------------------------------
    */
    public function start($id)
    {
        $order = OrderSheet::where('id', $id)
            ->where('nurse_id', auth()->id())
            ->first();

        if (!$order) {
            return back()->with(
                'error',
                'Order not assigned to you.'
            );
        }

        if ($order->payment_status != 'paid') {
            return back()->with(
                'error',
                'Payment not completed.'
            );
        }

        if (
            $order->status != ''
            &&
            $order->status != 'assigned'
        ) {
            return back()->with(
                'error',
                'Order cannot be started.'
            );
        }

        $updated = $order->update([
            'status' => 'in_progress'
        ]);

//        dd($updated, $order->fresh());   // TEMP DEBUG

        return back()->with(
            'success',
            'Order started successfully'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Complete Order
    |--------------------------------------------------------------------------
    */
    public function complete($id)
    {
        $order = OrderSheet::where(
            'nurse_id',
            auth()->id()
        )->findOrFail($id);

        /*
         | must be in progress first
         */
        if ($order->status !== 'in_progress') {

            return back()->with(
                'error',
                'Order is not in progress.'
            );
        }

        $order->update([

            'status' => 'completed',

            'completed_by' => auth()->id(),

            'completed_at' => now()

        ]);

        return back()->with(
            'success',
            'Order completed successfully.'
        );
    }
}
