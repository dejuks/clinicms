<?php

namespace App\Http\Controllers;

use App\Models\Encounter;
use App\Models\LabCategory;
use App\Models\LabRequest;
use App\Models\LabTest;
use App\Models\Patient;
use App\Models\LabRequestItem;
use App\Models\PatientRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{

    // ======================================================
    // DOCTOR PATIENT LIST
    // ======================================================

    public function patients()
    {

        $patients = Patient::whereHas('records')
            ->with(['records' => function ($q) {
                $q->latest();
            }])
            ->latest()
            ->paginate(10);

        return view(
            'doctor.patients.index',
            compact('patients')
        );
    }

    // ======================================================
    // FULL HISTORY
    // ======================================================



    public function history(
        Request $request,
                $patientId
    )
    {
        $patient =
            Patient::findOrFail(
                $patientId
            );

        $search =
            $request->search;

        /*
        |--------------------------------------------------------------------------
        | ORIGINAL HISTORY DATA
        |--------------------------------------------------------------------------
        */

        $records = Encounter::with([

            'doctor',
            'history',
            'examination',
            'diagnoses',
            'orderSheets',
            'labRequests.items.labTest',
            'labRequests.results.labRequestItem.labTest'

        ])
            ->where(
                'patient_id',
                $patientId
            )
            ->latest()
            ->get();


        /*
        |--------------------------------------------------------------------------
        | PAGINATED LAB RESULTS
        |--------------------------------------------------------------------------
        */

        $labRequests =
            LabRequest::with([

                'results.labRequestItem.labTest',

                'doctor',

                'encounter'

            ])

                ->where(
                    'patient_id',
                    $patientId
                )

                ->when(

                    $search,

                    function($query)
                    use($search){

                        $query->whereHas(

                            'results.labRequestItem.labTest',

                            function($q)
                            use($search){

                                $q->where(

                                    'name',

                                    'LIKE',

                                    "%{$search}%"

                                );

                            }

                        );

                    }

                )

                ->latest()

                ->paginate(5)

                ->withQueryString();



        return view(

            'doctor.patients.history',

            compact(

                'patient',

                'records',

                'labRequests',

                'search'

            )

        );
    }
    // ======================================================
    // DIAGNOSIS FORM
    // ======================================================

    public function createDiagnosis(PatientRecord $record)
    {

        return view(
            'doctor.patients.diagnosis',
            compact('record')
        );
    }

    // ======================================================
    // SAVE DIAGNOSIS
    // ======================================================

    public function storeDiagnosis(
        Request       $request,
        PatientRecord $record
    )
    {

        $request->validate([

            'diagnosis' => 'required',
            'treatment' => 'nullable',
            'doctor_notes' => 'nullable',

        ]);

        $record->update([

            'diagnosis' => $request->diagnosis,

            'treatment' => $request->treatment,

            'doctor_notes' => $request->doctor_notes,

            'role' => 'doctor',

            'user_id' => auth()->id(),

        ]);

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

    public function createLabRequest(Patient $patient)
    {

        $categories = LabCategory::with([
            'tests.service'
        ])
            ->where('active', true)
            ->orderBy('sort_order')
            ->get();

        return view(
            'doctor.lab.create',
            compact('patient', 'categories')
        );
    }

    public function storeLabRequest(Request $request, Patient $patient)
    {
        $request->validate(['tests' => 'required|array|min:1',
            'tests.*' => 'exists:lab_tests,id',
            'notes' => 'nullable|array',]);
        DB::beginTransaction();
        try {
            /* |-------------------------------------------------------------------------- | Load Selected Tests + Prices |-------------------------------------------------------------------------- */
            $selectedTests = LabTest::with('service')
                ->whereIn('id', $request->tests)
                ->get();
            /* |-------------------------------------------------------------------------- | Calculate Total |-------------------------------------------------------------------------- */
            $totalCost = $selectedTests->sum(function ($test) {
                return $test->service->price ?? 0;
            }); /* |-------------------------------------------------------------------------- | Create Lab Request |-------------------------------------------------------------------------- */
            $labRequest = LabRequest::create(['patient_id' => $patient->id, 'doctor_id' => auth()->id(), 'total_cost' => $totalCost, 'status' => 'pending', 'requested_at' => now(),]); /* |-------------------------------------------------------------------------- | Create Request Items |-------------------------------------------------------------------------- */
            foreach ($selectedTests as $test) {
                LabRequestItem::create(['lab_request_id' => $labRequest->id,
                    'lab_test_id' => $test->id,
                    'price' => $test->service->price,
                    'note' => $request->notes[$test->id] ?? null,]);
            }
            DB::commit();
            return redirect()
                ->route('doctor.history', $patient->id)
                ->with('success', 'Laboratory request sent successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


}

