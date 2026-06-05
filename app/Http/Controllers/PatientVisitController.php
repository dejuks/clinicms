<?php

namespace App\Http\Controllers;

use App\Models\Encounter;
use App\Models\Patient;
use App\Models\PatientVisit;
use Illuminate\Http\Request;

class PatientVisitController extends Controller
{

    public function index()
    {
        $visits = PatientVisit::with([

            'patient',
            'doctor'

        ])
            ->latest()
            ->paginate(20);

        return view(
            'doctor.visits.index',
            compact('visits')
        );
    }

    public function create()
    {
        $patients = Patient::all();

        return view(
            'doctor.visits.create',
            compact('patients')
        );
    }

    public function store(
        Request $request
    ){

        $request->validate([

            'patient_id'=>'required',

            'visit_date'=>'required',

            'visit_type'=>'required',

            'chief_complaint'=>'nullable',

            'diagnosis'=>'nullable'

        ]);

        PatientVisit::create([

            'patient_id'=>
                $request->patient_id,

            'doctor_id'=>
                auth()->id(),

            'visit_date'=>
                $request->visit_date,

            'visit_type'=>
                $request->visit_type,

            'chief_complaint'=>
                $request->chief_complaint,

            'diagnosis'=>
                $request->diagnosis,

            'status'=>'open'

        ]);

        return redirect()
            ->route(
                'doctor.visits.index'
            )
            ->with(
                'success',
                'Visit created.'
            );
    }

    public function show($visit)
    {
        $visit = Encounter::with([
            'patient',
            'doctor',
            'history',
            'examination',
            'diagnoses',
            'labRequests.items.labTest',
            'labRequests.results'

        ])->findOrFail($visit);

        return view(
            'doctor.visits.show',
            compact('visit')
        );
    }

}
