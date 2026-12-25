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
        $orders = LabRequest::whereHas('patient')->with([
            'patient',
            'doctor',
            'items.labTest'
        ])

            // status condition
            ->where(function ($query) {
                $query->whereIn('status', ['paid', 'processing', 'completed']);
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

    /**
     * Save results. Tests that are finished can be sent now; empty tests stay
     * pending and can be filled later (before, one empty test blocked everything).
     */
    public function saveResults(
        Request $request,
        LabRequest $labRequest
    )
    {
        $request->validate([
            'results' => 'required|array',
        ]);

        $labRequest->load(['items.laboratoryResult', 'patient']);

        $saved = 0;

        DB::beginTransaction();

        try {

            foreach ($labRequest->items as $item) {

                $value = trim((string) ($request->results[$item->id] ?? ''));

                // not done yet: leave it pending (an earlier saved result is kept)
                if ($value === '') {
                    continue;
                }

                LaboratoryResult::updateOrCreate(
                    [
                        'lab_request_id' => $labRequest->id,
                        'lab_request_item_id' => $item->id,
                    ],
                    [
                        'performed_by' => auth()->id(),
                        'result' => $value,
                        'unit' => $request->units[$item->id] ?? null,
                        'reference_range' => $request->ranges[$item->id] ?? null,
                        'remarks' => $request->remarks[$item->id] ?? null,
                        'result_date' => now(),
                    ]
                );

                $item->update([
                    'result' => $value,
                    'unit' => $request->units[$item->id] ?? $item->unit,
                    'reference_range' => $request->ranges[$item->id] ?? $item->reference_range,
                    'completed' => 1,
                    'status' => 'completed',
                ]);

                $saved++;
            }

            if ($saved === 0 && ! $labRequest->items->contains(fn ($it) => $it->laboratoryResult)) {
                DB::rollBack();

                return back()->withInput()->withErrors('Enter the result of at least one test.');
            }

            $done = LaboratoryResult::where('lab_request_id', $labRequest->id)
                ->whereIn('lab_request_item_id', $labRequest->items->pluck('id'))
                ->count();
            $total = $labRequest->items->count();
            $allDone = $done >= $total;

            $labRequest->update([
                'status' => $allDone ? 'completed' : 'processing',
                'laboratorist_id' => auth()->id(),
                'completed_at' => $allDone ? now() : null,
            ]);

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->withInput()->withErrors($e->getMessage());
        }

        // tell the doctor who asked for the test - straight to the result page
        if ($saved > 0) {
            $patientName = trim(optional($labRequest->patient)->first_name . ' ' . optional($labRequest->patient)->middle_name);
            $progress = $allDone ? 'all tests ready' : "$done of $total tests ready";

            if ($labRequest->doctor_id) {
                NotificationHelper::sendToUser(
                    $labRequest->doctor_id,
                    'Lab Results',
                    "Lab Results for $patientName ($progress) - Lab Request #" . $labRequest->id,
                    route('doctor.lab.result.show', $labRequest->id)
                );
            } else {
                NotificationHelper::sendToRole(
                    'doctor',
                    'Lab Results',
                    "Lab Results for $patientName ($progress) - Lab Request #" . $labRequest->id,
                    route('doctor.lab.results', ['search' => $labRequest->id])
                );
            }
        }

        return redirect()
            ->route('laboratorist.lab.show', $labRequest->id)
            ->with(
                'success',
                $allDone
                    ? 'All results saved and sent to the doctor.'
                    : "$done of $total results sent to the doctor. Fill the remaining tests when they are ready."
            );
    }

}
