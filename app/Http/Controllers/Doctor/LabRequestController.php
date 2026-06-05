<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\LabCategory;
use App\Models\LabRequest;
use App\Models\LabRequestItem;
use App\Models\LabTest;
use Illuminate\Http\Request;

class LabRequestController extends Controller
{

    public function index()
    {

        $requests = LabRequest::with([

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

        $selectedTests = collect();

        foreach ($categories = LabCategory::with(
            'tests.service'
        )->get() as $category) {

            foreach ($category->tests as $test) {

                if (
                    in_array(
                        $test->id,
                        $request->tests
                    )
                ) {

                    $selectedTests->push(
                        $test
                    );
                }
            }
        }

        $total = $selectedTests->sum(function($test){

            return optional(
                $test->service
            )->price ?? 0;

        });

        $labRequest = LabRequest::create([

            'encounter_id' => $encounter->id,

            'patient_id' => $encounter->patient_id,

            'doctor_id' => auth()->id(),

            'total_cost' => $total,

            'status' => 'pending'

        ]);

        foreach(
            $selectedTests
            as $test
        ){

            $labRequest
                ->items()
                ->create([

                    'lab_test_id' => $test->id,

                    'price' => optional(
                            $test->service
                        )->price ?? 0

                ]);
        }

        return redirect()
            ->route(
                'doctor.patients.history',
                $encounter->patient_id
            )
            ->with(
                'success',
                'Laboratory request created successfully.'
            );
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

}
