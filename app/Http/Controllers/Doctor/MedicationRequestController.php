<?php

namespace App\Http\Controllers\Doctor;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\Encounter;
use App\Models\Medicine;
use App\Models\MedicationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MedicationRequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = MedicationRequest::whereHas('patient')->with([

            'patient',
            'doctor',
            'items.medicine'

        ])
            ->when($request->search, function ($query) use ($request) {

                $query->whereHas('patient', function ($q) use ($request) {

                    $q->where('first_name', 'like', '%' . $request->search . '%')
                        ->orWhere('last_name', 'like', '%' . $request->search . '%')
                        ->orWhere('patient_code', 'like', '%' . $request->search . '%');

                });

            })
            ->when($request->status, function ($query) use ($request) {

                $query->where('status', $request->status);

            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view(
            'doctor.medication.index',
            compact('requests')
        );
    }

    public function create($encounterId)
    {
        $encounter = Encounter::with(
            'patient'
        )->findOrFail(
            $encounterId
        );

        $medicines = Medicine::with('category')
            ->orderBy('medicine_name')
            ->get();

        return view(
            'doctor.medication.create',
            compact(
                'encounter',
                'medicines'
            )
        );
    }

    public function store(
        Request $request,
        Encounter $encounter
    )
    {
        $request->validate([

            'medicine_id' => 'required|array|min:1',
            'medicine_id.*' => 'exists:medicines,id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|integer|min:1',

        ]);

        DB::beginTransaction();

        try {

            $medicines = Medicine::whereIn(
                'id',
                $request->medicine_id
            )->get()->keyBy('id');

            $total = 0;

            $rows = [];

            foreach ($request->medicine_id as $index => $medicineId) {

                $medicine = $medicines->get($medicineId);

                if (! $medicine) {
                    continue;
                }

                $qty = (int) ($request->quantity[$index] ?? 1);

                $lineTotal = $medicine->selling_price * $qty;

                $total += $lineTotal;

                $rows[] = [

                    'medicine_id' => $medicine->id,
                    'dosage' => $request->dosage[$index] ?? null,
                    'frequency' => $request->frequency[$index] ?? null,
                    'duration' => $request->duration[$index] ?? null,
                    'quantity' => $qty,
                    'unit_price' => $medicine->selling_price,
                    'total' => $lineTotal,
                    'instructions' => $request->instructions[$index] ?? null,
                    'status' => 'pending',

                ];
            }

            if (empty($rows)) {
                throw new \Exception('Please select at least one valid medicine.');
            }

            $medicationRequest = MedicationRequest::create([

                'encounter_id' => $encounter->id,
                'patient_id' => $encounter->patient_id,
                'doctor_id' => auth()->id(),
                'total_cost' => $total,
                'status' => 'pending',
                'doctor_note' => $request->doctor_note,
                'requested_at' => now(),

            ]);

            foreach ($rows as $row) {

                $medicationRequest->items()->create($row);

            }

            NotificationHelper::sendToRole(
                'cashier',
                'New Medication Request',
                'Medication Request #' . $medicationRequest->id . ' for ' . optional($encounter->patient)->first_name . ' ' . optional($encounter->patient)->last_name . ' is waiting for payment.',
                route('cashier.medication.index', ['search' => optional($encounter->patient)->patient_code])
            );

            DB::commit();

            return redirect()
                ->route(
                    'doctor.patients.history',
                    $encounter->patient_id
                )
                ->with(
                    'success',
                    'Medication request created successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(

                'error',

                $e->getMessage()

            )->withInput();
        }
    }

    public function show(MedicationRequest $medicationRequest)
    {
        $medicationRequest->load([

            'patient',
            'doctor',
            'pharmacist',
            'cashier',
            'items.medicine',

        ]);

        return view(
            'doctor.medication.show',
            compact('medicationRequest')
        );
    }

    public function edit(MedicationRequest $medicationRequest)
    {
        $medicationRequest->load([
            'encounter.patient',
            'items.medicine',
        ]);

        $medicines = Medicine::with('category')
            ->orderBy('medicine_name')
            ->get();

        return view(
            'doctor.medication.edit',
            compact(
                'medicationRequest',
                'medicines'
            )
        );
    }

    public function update(
        Request $request,
        MedicationRequest $medicationRequest
    )
    {
        $request->validate([

            'medicine_id' => 'required|array|min:1',
            'medicine_id.*' => 'exists:medicines,id',
            'quantity' => 'required|array|min:1',
            'quantity.*' => 'required|integer|min:1',

        ]);

        if ($medicationRequest->status !== 'pending') {

            return back()->with(
                'error',
                'Only pending (unpaid) medication requests can be edited.'
            );
        }

        DB::beginTransaction();

        try {

            $medicines = Medicine::whereIn(
                'id',
                $request->medicine_id
            )->get()->keyBy('id');

            $total = 0;

            $rows = [];

            foreach ($request->medicine_id as $index => $medicineId) {

                $medicine = $medicines->get($medicineId);

                if (! $medicine) {
                    continue;
                }

                $qty = (int) ($request->quantity[$index] ?? 1);

                $lineTotal = $medicine->selling_price * $qty;

                $total += $lineTotal;

                $rows[] = [

                    'medicine_id' => $medicine->id,
                    'dosage' => $request->dosage[$index] ?? null,
                    'frequency' => $request->frequency[$index] ?? null,
                    'duration' => $request->duration[$index] ?? null,
                    'quantity' => $qty,
                    'unit_price' => $medicine->selling_price,
                    'total' => $lineTotal,
                    'instructions' => $request->instructions[$index] ?? null,
                    'status' => 'pending',

                ];
            }

            $medicationRequest->update([

                'total_cost' => $total,
                'doctor_note' => $request->doctor_note,

            ]);

            $medicationRequest->items()->delete();

            foreach ($rows as $row) {

                $medicationRequest->items()->create($row);

            }

            DB::commit();

            return redirect()
                ->route(
                    'doctor.patients.history',
                    $medicationRequest->patient_id
                )
                ->with(
                    'success',
                    'Medication request updated successfully.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                $e->getMessage()
            )->withInput();
        }
    }
}
