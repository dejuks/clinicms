<?php

namespace App\Http\Controllers\Laboratorist;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\LaboratoryResult;
use App\Models\LabRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabController extends Controller
{
    public function index(Request $request)
    {
        $orders = LabRequest::with([
            'patient',
            'doctor',
            'items.labTest'
        ])

            // status condition
            ->where(function ($query) {
                $query->where('status', 'paid')
                    ->orWhere('status', 'completed');
            })

            // search patient / doctor
            ->when($request->search, function ($query) use ($request) {

                $query->where(function ($q) use ($request) {

                    $q->whereHas('patient', function ($patient) use ($request) {

                        $patient->where('first_name', 'like', '%' . $request->search . '%')
                            ->orWhere('last_name', 'like', '%' . $request->search . '%')
                            ->orWhere('patient_code', 'like', '%' . $request->search . '%');

                    })

                        ->orWhereHas('doctor', function ($doctor) use ($request) {

                            $doctor->where('first_name', 'like', '%' . $request->search . '%');

                        });

                });

            })

            // filter by status
            ->when($request->status, function ($query) use ($request) {

                $query->where('status', $request->status);

            })

            ->latest()

            ->paginate(10)

            ->withQueryString();

        return view(
            'laboratorist.lab.index',
            compact('orders')
        );
    }

    public function show(LabRequest $labRequest)
    {
        $labRequest->load([

            'patient',
            'doctor',
            'items.labTest',
            'items.laboratoryResult'

        ]);

        return view(
            'laboratorist.lab.show',
            compact('labRequest')
        );
    }

    public function saveResults(
        Request $request,
        LabRequest $labRequest
    )
    {
        $request->validate([

            'results' => 'required|array'

        ]);

        DB::beginTransaction();

        try {

            foreach($labRequest->items as $item){

                LaboratoryResult::updateOrCreate(

                    [

                        'lab_request_id' => $labRequest->id,

                        'lab_request_item_id' => $item->id

                    ],

                    [

                        'performed_by' => auth()->id(),

                        'result' =>
                            $request->results[$item->id] ?? null,

                        'unit' =>
                            $request->units[$item->id] ?? null,

                        'reference_range' =>
                            $request->ranges[$item->id] ?? null,

                        'remarks' =>
                            $request->remarks[$item->id] ?? null,

                        'result_date' => now()

                    ]
                );
            }

            $labRequest->update([

                'status' => 'completed',

                'laboratorist_id' => auth()->id(),

                'completed_at' => now()

            ]);

            DB::commit();

            // the doctor who asked for the test, straight to the result page
            if ($labRequest->doctor_id) {
                NotificationHelper::sendToUser(
                    $labRequest->doctor_id,
                    'Lab Results',
                    'Lab Results for Lab Request #' . $labRequest->id . ' - ' . optional($labRequest->patient)->first_name . ' ' . optional($labRequest->patient)->last_name,
                    route('doctor.lab.result.show', $labRequest->id)
                );
            } else {
                NotificationHelper::sendToRole(
                    'doctor',
                    'Lab Results',
                    'Lab Results for Lab Request #' . $labRequest->id,
                    route('doctor.lab.results', ['search' => $labRequest->id])
                );
            }

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withErrors(
                $e->getMessage()
            );
        }

        return redirect()
            ->route(
                'laboratorist.lab.show',
                $labRequest->id
            )
            ->with(
                'success',
                'Results saved successfully.'
            );
    }





}
