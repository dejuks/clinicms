<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\PatientHistory;
use Illuminate\Http\Request;

class DoctorHistoryController extends Controller
{
    //
    public function create($encounterId)
    {
        $encounter=Encounter::with(
            'patient'
        )->findOrFail($encounterId);

        return view(
            'doctor.history.create',
            compact('encounter')
        );
    }

    public function store(
        Request $request,
                $encounterId
    ){

        PatientHistory::updateOrCreate(

            [

                'encounter_id'=>$encounterId

            ],

            $request->all()

        );

        return redirect()
            ->back()
            ->with(
                'success',
                'History saved.'
            );
    }
}
