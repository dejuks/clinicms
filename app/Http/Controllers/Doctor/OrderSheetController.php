<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\OrderSheet;
use App\Models\User;
use Illuminate\Http\Request;

class OrderSheetController extends Controller
{

    public function index()
    {

        $orders = OrderSheet::with([

            'encounter.patient',
            'doctor',
            'nurse'

        ])
            ->latest()
            ->paginate(20);

        return view(
            'doctor.orders.index',
            compact('orders')
        );
    }

    public function create($encounterId)
    {

        $encounter = Encounter::with(
            'patient'
        )->findOrFail($encounterId);

        $nurses = User::all();

        return view(
            'doctor.orders.create',
            compact(
                'encounter',
                'nurses'
            )
        );
    }

    public function store(
        Request $request,
                $encounterId
    ){

        $request->validate([

            'order_date'=>'required',

            'order_text'=>'required',

            'nurse_id'=>'nullable'

        ]);

        OrderSheet::create([

            'encounter_id'=>$encounterId,

            'doctor_id'=>auth()->id(),

            'nurse_id'=>$request->nurse_id,

            'order_date'=>$request->order_date,

            'order_text'=>$request->order_text

        ]);

        return redirect()

            ->route(
                'doctor.orders.index'
            )

            ->with(
                'success',
                'Order Sheet created.'
            );
    }

    public function show($id)
    {

        $order = OrderSheet::with([

            'encounter.patient',
            'doctor',
            'nurse'

        ])->findOrFail($id);

        return view(
            'doctor.orders.show',
            compact('order')
        );
    }

}
