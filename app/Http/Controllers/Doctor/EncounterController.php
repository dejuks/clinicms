<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\Patient;
use App\Models\PatientHistory;
use Illuminate\Http\Request;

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
}
