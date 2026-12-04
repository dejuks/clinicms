<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\LabRequest;
use Illuminate\Http\Request;

class DoctorLabController extends Controller
{
    //
    public function results(Request $request)
    {
        $requests = LabRequest::with([
            'patient',
            'doctor',
            'items.labTest',
            'laboratoryResults'
        ])
            ->where('doctor_id', auth()->id())
            ->whereIn('status', ['processing', 'completed']) // processing = some results already sent

            ->when($request->search, function ($query) use ($request) {

                $query->where(function ($q) use ($request) {

                    $q->where('id', 'like', '%' . $request->search . '%')

                        ->orWhereHas('patient', function ($patient) use ($request) {

                            $patient->where('first_name', 'like', '%' . $request->search . '%')
                                ->orWhere('last_name', 'like', '%' . $request->search . '%');

                        });

                });

            })

            ->latest()
            ->paginate(30)
            ->withQueryString();   // keeps search when changing page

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

            'items.labTest.category',

            'items.laboratoryResult'

        ]);

        return view(
            'doctor.lab.show-result',
            compact('labRequest')
        );
    }
}
