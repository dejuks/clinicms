<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\LabRequest;
use Illuminate\Http\Request;

class DoctorLabController extends Controller
{
    //
    public function results()
    {
        $requests = LabRequest::with([

            'patient',
            'items.labTest',
            'laboratoryResults'

        ])
            ->where('doctor_id',auth()->id())
            ->where('status','completed')
            ->latest()
            ->paginate(15);

        return view(
            'doctor.lab.results',
            compact('requests')
        );
    }

    public function showResult(
        LabRequest $labRequest
    )
    {
        abort_if(
            $labRequest->doctor_id
            != auth()->id(),
            403
        );
        $labRequest->load([

            'patient',

            'doctor',

            'items.labTest',

            'items.laboratoryResult'

        ]);

        return view(
            'doctor.lab.show-result',
            compact('labRequest')
        );
    }
}
