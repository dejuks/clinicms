<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\PatientHistory;
use Illuminate\Http\Request;

class DoctorHistoryController extends Controller
{
    /** write OR edit the history / examination of one visit (form is pre-filled) */
    public function create($encounterId)
    {
        $encounter = Encounter::with(['patient', 'history'])->findOrFail($encounterId);

        return view('doctor.history.create', compact('encounter'));
    }

    public function store(Request $request, $encounterId)
    {
        $encounter = Encounter::findOrFail($encounterId);

        PatientHistory::updateOrCreate(
            ['encounter_id' => $encounterId],
            $request->only((new PatientHistory)->getFillable())
        );

        // "Save & write diagnosis" button
        if ($request->input('next') === 'diagnosis') {
            return redirect()
                ->route('doctor.diagnosis.create', $encounterId)
                ->with('success', 'History saved. Now write the diagnosis.');
        }

        return redirect()
            ->route('doctor.history', $encounter->patient_id)
            ->with('success', 'History saved. You can view or edit it under the "Exam / History" tab.');
    }
}
