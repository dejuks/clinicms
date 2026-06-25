<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientRecord;
use App\Models\PatientActivation;
use Illuminate\Http\Request;

class NurseController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | PATIENT LIST FOR NURSE
    | Activated patients (waiting) come first by queue
    |--------------------------------------------------------------------------
    */
    public function patients(Request $request)
    {
        $patients = Patient::with([
            'records.user',
            'latestActivation'
        ])

            ->when($request->search, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('first_name', 'like', '%' . $request->search . '%')
                        ->orWhere('last_name', 'like', '%' . $request->search . '%')
                        ->orWhere('patient_code', 'like', '%' . $request->search . '%')
                        ->orWhere('phone', 'like', '%' . $request->search . '%');
                });
            })

            ->when($request->gender, function ($query) use ($request) {
                $query->where('gender', $request->gender);
            })

            ->leftJoin(
                'patient_activations',
                function ($join) {
                    $join->on(
                        'patients.id',
                        '=',
                        'patient_activations.patient_id'
                    )
                        ->where(
                            'patient_activations.is_current',
                            true
                        );
                }
            )

            ->select('patients.*')

            /*
            |--------------------------------------------------------------------------
            | PRIORITY ORDER
            |--------------------------------------------------------------------------
            |
            | 0 = Newly registered patients (latest created)
            | 1 = Activated waiting queue
            | 2 = Others
            |
            */

            ->orderByRaw("
        CASE

            WHEN patient_activations.id IS NULL
            THEN 0

            WHEN patient_activations.status = 'waiting'
            THEN 1

            ELSE 2

        END
    ")

            /*
            |--------------------------------------------------------------------------
            | New registered patient first
            |--------------------------------------------------------------------------
            */
            ->orderByDesc('patients.created_at')

            /*
            |--------------------------------------------------------------------------
            | Queue ordering
            |--------------------------------------------------------------------------
            */
            ->orderBy(
                'patient_activations.queue_number',
                'asc'
            )

            ->paginate(10)

            ->withQueryString();

        return view(
            'nurses.patients.index',
            compact('patients')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW PATIENT
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $patient = Patient::findOrFail($id);

        return view(
            'nurses.patients.show',
            compact('patient')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | ASSESSMENT FORM
    |--------------------------------------------------------------------------
    */
    public function create(Patient $patient)
    {
        return view(
            'nurses.assessment.create',
            compact('patient')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | NURSE HISTORY
    |--------------------------------------------------------------------------
    */
    public function history(Patient $patient)
    {
        $records = PatientRecord::where(
            'patient_id',
            $patient->id
        )
            ->with('user')
            ->latest()
            ->get();

        return view(
            'nurses.patients.history',
            compact(
                'patient',
                'records'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SAVE NURSE ASSESSMENT
    |--------------------------------------------------------------------------
    */
    public function store(
        Request $request,
        Patient $patient
    )
    {
        $request->validate([

            'temperature' => 'nullable',

            'blood_pressure' => 'nullable',

            'pulse' => 'nullable',

            'respiratory_rate' => 'nullable',

            'oxygen_saturation' => 'nullable',

            'symptoms' => 'nullable',

            'notes' => 'nullable',

        ]);


        /*
        |--------------------------------------------------------------------------
        | Save assessment
        |--------------------------------------------------------------------------
        */
        PatientRecord::create([

            'patient_id' => $patient->id,

            'user_id' => auth()->id(),

            'role' => 'nurse',

            'temperature' => $request->temperature,

            'blood_pressure' => $request->blood_pressure,

            'pulse' => $request->pulse,

            'respiratory_rate' => $request->respiratory_rate,

            'oxygen_saturation' => $request->oxygen_saturation,

            'symptoms' => $request->symptoms,

            'notes' => $request->notes,

        ]);


        /*
        |--------------------------------------------------------------------------
        | Remove from nurse queue
        |--------------------------------------------------------------------------
        */
        $activation = PatientActivation::where(
            'patient_id',
            $patient->id
        )

            ->where(
                'status',
                'waiting'
            )

            ->latest()

            ->first();


        if ($activation) {

            $activation->update([

                'status' => 'nurse_done'

            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Update patient status
        |--------------------------------------------------------------------------
        */
        $patient->update([

            'nurse_status' => 'Assessed'

        ]);


        return redirect()

            ->route('nurse.patients')

            ->with(
                'success',
                'Assessment saved successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SEND TO DOCTOR
    |--------------------------------------------------------------------------
    */
    public function sendToDoctor(
        Patient $patient
    )
    {
        $patient->update([

            'nurse_status' => 'Sent to Doctor'

        ]);


        /*
        |--------------------------------------------------------------------------
        | Move queue status
        |--------------------------------------------------------------------------
        */
        $activation = PatientActivation::where(
            'patient_id',
            $patient->id
        )

            ->latest()

            ->first();


        if ($activation) {

            $activation->update([

                'status' => 'doctor_done'

            ]);
        }


        return redirect()

            ->route('nurse.patients')

            ->with(
                'success',
                'Patient sent to doctor.'
            );
    }
}
