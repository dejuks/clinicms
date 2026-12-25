<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\OrderSheet;
use App\Models\User;
use Illuminate\Http\Request;

class OrderSheetController extends Controller
{

    public function index(Request $request)
    {
        $orders = OrderSheet::whereHas('encounter.patient')->with([
            'encounter.patient',
            'doctor',
            'nurse'
        ])

            ->when($request->search, function ($query) use ($request) {

                $query->where(function ($q) use ($request) {

                    // search order date
                    $q->where('order_date', 'like', '%' . $request->search . '%')

                        // search patient name
                        ->orWhereHas('encounter.patient', function ($patient) use ($request) {

                            $patient->where('first_name', 'like', '%' . $request->search . '%')
                                ->orWhere('last_name', 'like', '%' . $request->search . '%');

                        })

                        // search doctor name
                        ->orWhereHas('doctor', function ($doctor) use ($request) {

                            $doctor->where('first_name', 'like', '%' . $request->search . '%');

                        });

                });

            })

            ->latest()

            ->paginate(10)

            ->withQueryString();

        return view(
            'doctor.orders.index',
            compact('orders')
        );
    }
    public function cashierOrderlist(Request $request)
    {
        $orders = OrderSheet::whereHas('encounter.patient')->with([
            'encounter.patient',
            'doctor',
            'nurse'
        ])

            // filter by doctor
            ->when($request->doctor, function ($query) use ($request) {

                $query->whereHas('doctor', function ($q) use ($request) {

                    $q->where('first_name', 'like', '%' . $request->doctor . '%')
                        ->orWhere('last_name', 'like', '%' . $request->doctor . '%');

                });

            })

            ->latest()
            ->paginate(20)
            ->appends($request->all());

        return view(
            'doctor.orders.cashier.index',
            compact('orders')
        );
    }


    public function create($encounterId)
    {
        $encounter = Encounter::with(
            'patient'
        )->findOrFail(
            $encounterId
        );

        $nurses = User::whereHas(
            'role',
            function ($query) {

                $query->where(
                    'name',
                    'nurse'
                );

            }
        )
            ->orderBy('first_name')
            ->get();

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

        // same order for the same visit saved again within 2 minutes = double click: keep only one
        $duplicate = OrderSheet::where('encounter_id', $encounterId)
            ->where('order_text', $request->order_text)
            ->where('created_at', '>=', now()->subMinutes(2))
            ->exists();

        if ($duplicate) {
            return redirect()
                ->route('doctor.orders.index')
                ->with('success', 'Order Sheet created.');
        }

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
        ])
//            ->where('nurse_id', auth()->id())   // only assigned nurse
            ->findOrFail($id);

        return view(
            'nurses.orders.show',
            compact('order')
        );
    }
    public function cashierOrdershow($id)
    {

        $order = OrderSheet::with([

            'encounter.patient',
            'doctor',
            'nurse'

        ])->findOrFail($id);

        return view(
            'doctor.orders.cashier.show',
            compact('order')
        );
    }
    public function payment(
        Request $request,
        OrderSheet $order
    )
    {
        $request->validate([
            'amount' => [
                'required',
                'numeric',
                'min:0.01'
            ]
        ]);


        $order->update([

            'paid_amount' => $request->amount,

            'payment_status' => 'paid'

        ]);

        return back()->with(
            'success',
            'Payment recorded successfully.'
        );
    }
}
