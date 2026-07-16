<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Diagnosis;
use App\Models\Encounter;
use Illuminate\Http\Request;

class DiagnosisController extends Controller
{

    public function create($encounterId)
    {
        $encounter = Encounter::with(
            'patient'
        )->findOrFail($encounterId);

        return view(
            'doctor.diagnosis.create',
            compact('encounter')
        );
    }

    public function store(
        Request $request,
                $encounterId
    ){

        $request->validate([

            'diagnosis'=>'required',

            'treatment'=>'nullable',

            'notes'=>'nullable'

        ]);

        Diagnosis::create([

            'encounter_id'=>$encounterId,

            'diagnosis'=>
                $request->diagnosis,

            'treatment'=>
                $request->treatment,

            'notes'=>
                $request->notes

        ]);

        return redirect()

            ->route(
                'doctor.patients.history',
                Encounter::findOrFail(
                    $encounterId
                )->patient_id
            )

            ->with(
                'success',
                'Diagnosis saved.'
            );
    }

    public function updateDiagnosis(
    Request $request,
    Diagnosis $diagnosis
)
{
    $request->validate([
        'diagnosis' => 'required',
        'treatment' => 'required',
    ]);

    $diagnosis->update([
        'diagnosis' => $request->diagnosis,
        'treatment' => $request->treatment,
        'notes' => $request->notes,
    ]);

    return back()->with(
        'success',
        'Diagnosis updated successfully.'
    );
}

public function destroyDiagnosis(
    Diagnosis $diagnosis
)
{
    $diagnosis->delete();

    return back()->with(
        'success',
        'Diagnosis deleted successfully.'
    );
}

}
