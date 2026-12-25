<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\LabCategory;
use App\Models\LabRequest;
use App\Models\LabRequestItem;
use App\Models\LabTest;
use Illuminate\Http\Request;
use App\Helpers\NotificationHelper;
use Illuminate\Support\Facades\DB;

class LabRequestController extends Controller
{

    public function index()
    {

        $requests = LabRequest::whereHas('patient')->with([

            'patient',
            'doctor',
            'items.labTest'

        ])
            ->latest()
            ->paginate(20);

        return view(
            'doctor.lab.index',
            compact('requests')
        );
    }

    public function create($encounterId)
    {

        $encounter = Encounter::with(
            'patient'
        )->findOrFail(
            $encounterId
        );

        $categories = LabCategory::with([
            'tests.service'
        ])->orderBy(
            'name'
        )->get();

        return view(
            'doctor.lab.create',
            compact(
                'encounter',
                'categories'
            )
        );
    }


    public function store(
        Request $request,
        Encounter $encounter
    )
    {
        $request->validate([

            'tests' => 'required|array|min:1',

            'tests.*' => 'exists:lab_tests,id'

        ]);

        DB::beginTransaction();

        try {

            /*
            |--------------------------------------------------------------------------
            | Get selected tests directly
            |--------------------------------------------------------------------------
            */

            $selectedTests = LabTest::with('service')
                ->whereIn('id', $request->tests)
                ->get();


            /*
            |--------------------------------------------------------------------------
            | Calculate total price
            |--------------------------------------------------------------------------
            */

            $total = $selectedTests->sum(function ($test) {

                return $test->service?->price ?? 0;

            });


            /*
            |--------------------------------------------------------------------------
            | Create lab request
            |--------------------------------------------------------------------------
            */

            $labRequest = LabRequest::create([

                'encounter_id' => $encounter->id,

                'patient_id' => $encounter->patient_id,

                'doctor_id' => auth()->id(),

                'total_cost' => $total,

                'status' => 'pending'

            ]);


            /*
            |--------------------------------------------------------------------------
            | Create request items
            |--------------------------------------------------------------------------
            */

            foreach ($selectedTests as $test) {

                $labRequest->items()->create([

                    'lab_test_id' => $test->id,

                    'price' => $test->service?->price ?? 0

                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | Send notification to cashier
            |--------------------------------------------------------------------------
            */

            NotificationHelper::sendToRole(
                'cashier',
                'New Lab Request',
                'Lab Request #' . $labRequest->id . ' for ' . optional($labRequest->patient)->first_name . ' ' . optional($labRequest->patient)->last_name . ' is waiting for payment.',
                route('cashier.lab.index', ['search' => optional($labRequest->patient)->patient_code])
            );


            DB::commit();


            return redirect()
                ->route(
                    'doctor.patients.history',
                    $encounter->patient_id
                )
                ->with(
                    'success',
                    'Laboratory request created successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(

                'error',

                $e->getMessage()   // temporary for debugging

            );
        }
    }


    public function show(
        LabRequest $labRequest
    )
    {

        $labRequest->load([

            'patient',

            'doctor',

            'items.labTest',

            'results'

        ]);

        return view(
            'doctor.lab.show',
            compact('labRequest')
        );
    }
  public function update(
    Request $request,
    LabRequest $labRequest
)
{

    $request->validate([

        'tests'=>'required|array|min:1',

        'tests.*'=>'exists:lab_tests,id'

    ]);



    DB::beginTransaction();


    try {


        $selectedTests = LabTest::with('service')
            ->whereIn(
                'id',
                $request->tests
            )
            ->get();



        $total = $selectedTests->sum(function($test){

            return $test->service?->price ?? 0;

        });



        /*
        |--------------------------------------------------------------------------
        | Update Header
        |--------------------------------------------------------------------------
        */


        $labRequest->update([

            'total_cost'=>$total,

            'status'=>'pending'

        ]);



        /*
        |--------------------------------------------------------------------------
        | Remove Old Items
        |--------------------------------------------------------------------------
        */


        $labRequest->items()->delete();




        /*
        |--------------------------------------------------------------------------
        | Insert New Items
        |--------------------------------------------------------------------------
        */


        foreach($selectedTests as $test)
        {

            $labRequest->items()->create([

                'lab_test_id'=>$test->id,

                'price'=>$test->service?->price ?? 0

            ]);

        }




        DB::commit();



        return redirect()
            ->route(
                'doctor.patients.history',
                $labRequest->patient_id
            )
            ->with(
                'success',
                'Laboratory request updated successfully.'
            );



    }
    catch(\Exception $e)
    {

        DB::rollBack();


        return back()->with(
            'error',
            $e->getMessage()
        );

    }

}

public function edit(LabRequest $labRequest)
{

    $labRequest->load([
        'encounter.patient',
        'items.labTest'
    ]);


    $categories = LabCategory::with([
        'tests.service'
    ])
    ->orderBy('name')
    ->get();


    return view(
        'doctor.lab.edit',
        compact(
            'labRequest',
            'categories'
        )
    );

}
}
