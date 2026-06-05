<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\PatientRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientRecordController extends Controller
{
    // =========================
    // PATIENT HISTORY LIST
    // =========================
    public function index(Patient $patient)
    {
        $user = Auth::user();

        // RULE:
        // Nurse sees only nurse + doctor
        // Doctor sees only doctor + nurse
        $records = PatientRecord::where('patient_id', $patient->id)
            ->whereIn('role', ['nurse', 'doctor'])
            ->latest()
            ->get();

        return view('patient-records.index', compact('patient', 'records'));
    }

    // =========================
    // CREATE FORM (NURSE)
    // =========================
    public function create(Patient $patient)
    {
        return view('patient-records.create', compact('patient'));
    }

    // =========================
    // STORE RECORD
    // =========================
    public function store(Request $request, Patient $patient)
    {
        $request->validate([
            'temperature' => 'nullable',
            'blood_pressure' => 'nullable',
            'pulse' => 'nullable',
            'respiratory_rate' => 'nullable',
            'oxygen_saturation' => 'nullable',
            'weight' => 'nullable',
            'height' => 'nullable',
            'blood_sugar' => 'nullable',
            'symptoms' => 'nullable',
            'notes' => 'nullable',
        ]);

        PatientRecord::create([
            'patient_id' => $patient->id,
            'user_id' => Auth::id(),
            'role' => 'nurse',

            'temperature' => $request->temperature,
            'blood_pressure' => $request->blood_pressure,
            'pulse' => $request->pulse,
            'respiratory_rate' => $request->respiratory_rate,
            'oxygen_saturation' => $request->oxygen_saturation,

            'weight' => $request->weight,
            'height' => $request->height,
            'blood_sugar' => $request->blood_sugar,

            'symptoms' => $request->symptoms,
            'notes' => $request->notes,
        ]);

        return redirect()
            ->route('patient.records.index', $patient->id)
            ->with('success', 'Patient record saved successfully.');
    }

    // =========================
    // SHOW SINGLE RECORD
    // =========================
    public function show(PatientRecord $record)
    {
        return view('patient-records.show', compact('record'));
    }
}
