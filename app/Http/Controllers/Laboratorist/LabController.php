<?php

namespace App\Http\Controllers\Laboratorist;

use App\Http\Controllers\Controller;
use App\Models\LaboratoryResult;
use App\Models\LabRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LabController extends Controller
{
    public function index()
    {
        $orders = LabRequest::with([

            'patient',
            'doctor',
            'items.labTest'

        ])
            ->where('status','paid')
            ->orWhere('status','completed')
            ->latest()
            ->paginate(20);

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
