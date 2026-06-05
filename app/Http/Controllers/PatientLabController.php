<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\LabRequest;

class PatientLabController extends Controller
{
    public function history(Patient $patient)
    {
        $orders = LabRequest::with([

            'doctor',
            'items.labTest'

        ])
            ->where('patient_id',$patient->id)
            ->where('status','paid')
            ->latest()
            ->paginate(15);

        return view(
            'patients.lab.history',
            compact(
                'patient',
                'orders'
            )
        );
    }
}
