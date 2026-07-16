<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\Patient;
use App\Models\PatientHistory;
use Illuminate\Http\Request;
use App\Models\OrderSheet;
use App\Models\User;

class EncounterController extends Controller
{
    public function create()
    {
        $patients = Patient::latest()
            ->take(50)
            ->get();

        return view(
            'doctor.encounter.create',
            compact('patients')
        );
    }

    public function store(
        Request $request
    ){

        $request->validate([

            'patient_id'=>'required',

            'visit_date'=>'required',

            'chief_complaint'=>'nullable'

        ]);

        $encounter=
            Encounter::create([

                'patient_id'
                =>$request->patient_id,

                'doctor_id'
                =>auth()->id(),

                'visit_date'
                =>$request->visit_date,

                'chief_complaint'
                =>$request->chief_complaint,

                'status'=>'open'
            ]);

        return redirect()

            ->route(

                'doctor.history.create',

                $encounter->id

            );
    }

    public function createHistory(
        Encounter $encounter
    ){
        return view(
            'doctor.history.create',
            compact(
                'encounter'
            )
        );
    }

    public function saveHistory(
        Request $request,
        Encounter $encounter
    ){

        PatientHistory::updateOrCreate(

            [

                'encounter_id'
                =>$encounter->id

            ],

            [

                'history_present_illness'
                =>$request->history_present_illness,

                'past_medical_history'
                =>$request->past_medical_history,

                'surgical_history'
                =>$request->surgical_history,

                'family_history'
                =>$request->family_history,

                'social_history'
                =>$request->social_history,

                'allergies'
                =>$request->allergies,

                'current_medications'
                =>$request->current_medications
            ]
        );

        return redirect()

            ->route(
                'doctor.encounters.show',
                $encounter->id
            )

            ->with(
                'success',
                'History saved.'
            );
    }

    public function show(
        Encounter $encounter
    ){

        $encounter->load([

            'patient',

            'doctor',

            'history'

        ]);

        return view(

            'doctor.encounter.show',

            compact('encounter')

        );
    }
    public function editOrder(OrderSheet $order)
{
    $nurses = User::where('role_id', 4)->get();

    return view(
        'doctor.orders.edit',
        compact('order', 'nurses')
    );
}

public function updateOrder(
    Request $request,
    OrderSheet $order
)
{
    $request->validate([
        'order_date' => 'required',
        'order_text' => 'required',
        'amount' => 'nullable|numeric',
    ]);

    $balance =
        ($request->amount ?? 0)
        -
        ($order->paid_amount ?? 0);

    $paymentStatus = 'unpaid';

    if (
        ($order->paid_amount ?? 0)
        > 0
    ) {
        $paymentStatus = 'partial';
    }

    if (
        ($order->paid_amount ?? 0)
        >= ($request->amount ?? 0)
    ) {
        $paymentStatus = 'paid';
    }

    $order->update([

        'nurse_id' => $request->nurse_id,

        'order_date' => $request->order_date,

        'order_text' => $request->order_text,

        'amount' => $request->amount,

        'balance' => $balance,

        'payment_status' => $paymentStatus,

        'status' => $request->status,
    ]);

  return redirect()
    ->route(
        'doctor.orders.index'
    )
    ->with(
        'success',
        'Order Updated Successfully'
    );
}

public function destroyOrder(OrderSheet $order)
{
    $order->delete();

    return back()->with(
        'success',
        'Order Deleted Successfully'
    );
}

}
