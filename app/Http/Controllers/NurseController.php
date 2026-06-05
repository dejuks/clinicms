<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientHistory;
use App\Models\PatientRecord;
use Illuminate\Http\Request;

class NurseController extends Controller
{
    //
    public function patients()
    {
        $patients = Patient::withCount('records')
            ->latest()
            ->paginate(10);

        return view('nurses.patients.index', compact('patients'));
    }
    //show
    public function show($id){
        $patient=Patient::find($id);
        return view('nurses.patients.show',compact('patient'));
    }

    public function create(Patient $patient)
    {
        return view('nurses.assessment.create', compact('patient'));
    }

    // NURSE HISTORY (ONLY NURSE DATA)
    public function history(Patient $patient)
    {
        $records = PatientRecord::where('patient_id', $patient->id)
            ->with('user')
            ->latest()
            ->get();

        return view('nurses.patients.history', compact('patient', 'records'));
    }
    // SAVE ASSESSMENT
    public function store(Request $request, Patient $patient)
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

        return redirect()
            ->route('nurse.patients')
            ->with('success', 'Nurse assessment saved successfully.');
    }

    // =========================
    // SEND TO DOCTOR
    // =========================
    public function sendToDoctor(Patient $patient)
    {
        // update patient workflow status
        $patient->update([
            'nurse_status' => 'Sent to Doctor',
        ]);

        // OPTIONAL: if you have doctor queue field
        // $patient->update(['doctor_status' => 'Waiting']);

        return redirect()
            ->route('nurse.patients')
            ->with('success', 'Patient sent to doctor successfully.');
    }

}
