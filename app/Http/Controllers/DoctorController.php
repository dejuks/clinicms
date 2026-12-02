<?php

namespace App\Http\Controllers;

use App\Models\Encounter;
use App\Models\LabCategory;
use App\Models\LabRequest;
use App\Models\LabTest;
use App\Models\Patient;
use App\Models\LabRequestItem;
use App\Models\PatientRecord;
use App\Models\PatientActivation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\NotificationHelper;

class DoctorController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DOCTOR PATIENT LIST
    |--------------------------------------------------------------------------
    */
    public function patients(Request $request)
    {
        PatientActivation::closeStale();

        $patients = Patient::with([
            'records.user',
            'encounters.diagnoses',
            'latestActivation'
        ])

            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */
            ->when($request->search, function ($query) use ($request) {

                $query->where(function ($q) use ($request) {

                    $q->where(
                        'first_name',
                        'like',
                        '%' . $request->search . '%'
                    )
                        ->orWhere(
                            'last_name',
                            'like',
                            '%' . $request->search . '%'
                        )
                        ->orWhere(
                            'patient_code',
                            'like',
                            '%' . $request->search . '%'
                        );

                });

            })

            /*
            |--------------------------------------------------------------------------
            | Gender Filter
            |--------------------------------------------------------------------------
            */
            ->when($request->gender, function ($query) use ($request) {

                $query->where(
                    'gender',
                    $request->gender
                );

            })

            /*
            |--------------------------------------------------------------------------
            | Join Activation Table
            |--------------------------------------------------------------------------
            */
            // only today's open visit, so a patient with several visits is listed once
            ->leftJoin('patient_activations', function ($join) {
                $join->on('patients.id', '=', 'patient_activations.patient_id')
                    ->where('patient_activations.is_current', true);
            })

            ->select('patients.*')

            ->orderByRaw("
    CASE
        WHEN patient_activations.activation_type = 'registration' THEN 0
        WHEN patient_activations.status = 'waiting' THEN 1
        WHEN patient_activations.status = 'nurse_done' THEN 2
        ELSE 3
    END
")

            /*
            |--------------------------------------------------------------------------
            | newest registered first
            |--------------------------------------------------------------------------
            */
            ->orderByRaw("
    CASE
        WHEN patient_activations.activation_type = 'registration'
        THEN patients.created_at
    END DESC
")

            /*
            |--------------------------------------------------------------------------
            | activated queue after registration
            |--------------------------------------------------------------------------
            */
            ->orderBy(
                'patient_activations.queue_number',
                'asc'
            )

            /*
            |--------------------------------------------------------------------------
            | Latest normal patients after queue sorting
            |--------------------------------------------------------------------------
            */
            ->orderBy(
                'patients.created_at',
                'asc'
            )

            ->paginate(15)

            ->withQueryString();

        return view(
            'doctor.patients.index',
            compact('patients')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FULL HISTORY
    |--------------------------------------------------------------------------
    */
    public function history(
        Request $request,
                $patientId
    )
    {
        $patient = Patient::findOrFail($patientId);

        $patientRecords = PatientRecord::with('user')
            ->where('patient_id', $patientId)
            ->latest()
            ->paginate(10, ['*'], 'records_page');

        $records = Encounter::with([
            'doctor',
            'history',
            'diagnoses',
            'orderSheets',
            'labRequests',
            'labRequests.items',
            'labRequests.items.labTest',
            'labRequests.results',
            'labRequests.results.labRequestItem',
            'labRequests.results.labRequestItem.labTest',
        ])
            ->where('patient_id', $patientId)
            ->latest()
            ->get();

        $labRequests = LabRequest::with([
            'doctor',
            'encounter',
            'results.labRequestItem.labTest'
        ])
            ->where('patient_id', $patientId)
            ->latest()
            ->paginate(5, ['*'], 'labs_page');

        return view(
            'doctor.patients.history',
            compact(
                'patient',
                'patientRecords',
                'records',
                'labRequests'
            )
        );
    }

    public function updatePatientRecord(Request $request, PatientRecord $record)
{
    $request->validate([
        'temperature'         => 'nullable|string|max:50',
        'blood_pressure'      => 'nullable|string|max:50',
        'pulse'               => 'nullable|string|max:50',
        'respiratory_rate'    => 'nullable|string|max:50',
        'oxygen_saturation'   => 'nullable|string|max:50',
        'symptoms'            => 'nullable|string',
        'diagnosis'           => 'nullable|string',
        'treatment'           => 'nullable|string',
        'notes'               => 'nullable|string',
    ]);

    $record->update([

        'temperature'        => $request->temperature,
        'blood_pressure'     => $request->blood_pressure,
        'pulse'              => $request->pulse,
        'respiratory_rate'   => $request->respiratory_rate,
        'oxygen_saturation'  => $request->oxygen_saturation,
        'symptoms'           => $request->symptoms,
        'diagnosis'          => $request->diagnosis,
        'treatment'          => $request->treatment,
        'notes'              => $request->notes,

    ]);

    return back()->with(
        'success',
        'Patient history updated successfully.'
    );
}


public function updateHistory(Request $request, Encounter $history)
{
    $history->update($request->all());

    return back()->with(
        'success',
        'Examination updated successfully.'
    );
}

    /*
    |--------------------------------------------------------------------------
    | DIAGNOSIS FORM
    |--------------------------------------------------------------------------
    */
    public function createDiagnosis(Encounter $record)
    {
        return view(
            'doctor.patients.diagnosis',
            compact('record')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SAVE DIAGNOSIS + REMOVE FROM QUEUE
    |--------------------------------------------------------------------------
    */
    public function storeDiagnosis(
        Request $request,
        PatientRecord $record
    )
    {
        $request->validate([

            'diagnosis' => 'required',

            'treatment' => 'nullable',

            'doctor_notes' => 'nullable',

        ]);


        /*
        |--------------------------------------------------------------------------
        | Save doctor diagnosis
        |--------------------------------------------------------------------------
        */
        $record->update([

            'diagnosis' => $request->diagnosis,

            'treatment' => $request->treatment,

            'doctor_notes' => $request->doctor_notes,

            'role' => 'doctor',

            'user_id' => auth()->id(),

        ]);


        /*
        |--------------------------------------------------------------------------
        | Remove from doctor queue
        |--------------------------------------------------------------------------
        */
        $activation = PatientActivation::where(
            'patient_id',
            $record->patient_id
        )
            ->latest()
            ->first();

        if ($activation) {

            $activation->update([

                'status' => 'doctor_done'

            ]);
        }


        return redirect()
            ->route(
                'doctor.history',
                $record->patient_id
            )
            ->with(
                'success',
                'Diagnosis added successfully.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE LAB REQUEST
    |--------------------------------------------------------------------------
    */
    public function createLabRequest(Encounter $encounter)
    {
        $categories = LabCategory::with([
            'tests.service'
        ])
            ->where('active', true)
            ->orderBy('sort_order')
            ->get();

        return view(
            'doctor.lab.create',
            compact(
                'encounter',
                'categories'
            )
        );
    }

  public function updatePhysicalExamination(
    Request $request,
    PatientHistory $history
)
{
    $request->validate([
    'history_notes'          => 'nullable|string',
    'allergies'              => 'nullable|string',
    'general_appearance'     => 'nullable|string',
    'lymphoglandular_system' => 'nullable|string',
    'respiratory_system'     => 'nullable|string',
    'cardiovascular_system'  => 'nullable|string',
    'abdomen_pelvis'         => 'nullable|string',
    'genitourinary_system'   => 'nullable|string',
    'musculoskeletal_system' => 'nullable|string',
    'integumentary_system'   => 'nullable|string',
    'nervous_system'         => 'nullable|string',
    'plan'                   => 'nullable|string',
]);

    $history->update([

    'history_notes'          => $request->history_notes,
    'allergies'              => $request->allergies,
    'general_appearance'     => $request->general_appearance,
    'lymphoglandular_system' => $request->lymphoglandular_system,
    'respiratory_system'     => $request->respiratory_system,
    'cardiovascular_system'  => $request->cardiovascular_system,
    'abdomen_pelvis'         => $request->abdomen_pelvis,
    'genitourinary_system'   => $request->genitourinary_system,
    'musculoskeletal_system' => $request->musculoskeletal_system,
    'integumentary_system'   => $request->integumentary_system,
    'nervous_system'         => $request->nervous_system,
    'plan'                   => $request->plan,

]);

    return back()->with(
        'success',
        'Physical examination updated successfully.'
    );
}

    /*
    |--------------------------------------------------------------------------
    | STORE LAB REQUEST
    |--------------------------------------------------------------------------
    */
    public function storeLabRequest(
        Request $request,
        Encounter $encounter
    )
    {
        $request->validate([
            'tests' => 'required|array|min:1',
            'tests.*' => 'exists:lab_tests,id',
        ]);

        DB::beginTransaction();

        try {

            $selectedTests = LabTest::with('service')
                ->whereIn('id', $request->tests)
                ->get();

            $totalCost = $selectedTests->sum(function ($test) {

                return $test->service->price ?? 0;

            });


            $labRequest = LabRequest::create([

                'patient_id' => $encounter->patient_id,

                'doctor_id' => auth()->id(),

                'total_cost' => $totalCost,

                'status' => 'pending',

                'requested_at' => now(),

            ]);


            foreach ($selectedTests as $test) {

                LabRequestItem::create([

                    'lab_request_id' => $labRequest->id,

                    'lab_test_id' => $test->id,

                    'price' => $test->service->price ?? 0,

                    'note' => null,

                ]);
            }


            DB::commit();


            NotificationHelper::sendToRole(

                'cashier',

                'New Lab Request',

                'Doctor created new laboratory payment request.'

            );


            return redirect()
                ->route(
                    'doctor.history',
                    $encounter->patient_id
                )
                ->with(
                    'success',
                    'Lab request sent successfully'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    
}
