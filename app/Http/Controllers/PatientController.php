<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\PatientActivation;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use Carbon\Carbon;
use App\Models\Invoice;
class PatientController extends Controller
{
    public function index(Request $request)
    {
        PatientActivation::closeStale();

        $patients = Patient::with(['currentActivation', 'latestActivation'])

            ->when(trim((string) $request->search) !== '', function ($query) use ($request) {

                // "Iman Ahmed", "iman 0931", "PT-1796..." - every word must match
                foreach (preg_split('/\s+/', trim($request->search)) as $word) {

                    $query->where(function ($q) use ($word) {

                        $q->where('first_name', 'like', '%' . $word . '%')
                            ->orWhere('middle_name', 'like', '%' . $word . '%')
                            ->orWhere('last_name', 'like', '%' . $word . '%')
                            ->orWhere('patient_code', 'like', '%' . $word . '%')
                            ->orWhere('phone', 'like', '%' . $word . '%');
                    });
                }

            })

            ->when($request->gender, function ($query) use ($request) {

                $query->where('gender', $request->gender);

            })

            ->deskOrder()
            ->paginate(10)
            ->withQueryString();

        return view(
            'patients.index',
            compact('patients')
        );
    }
    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
            'phone' => 'required',
            'age' => 'nullable|integer|min:0|max:130',
        ], [
            'age.min' => 'Age cannot be negative.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | DUPLICATE / RETURNING CUSTOMER CHECK
        |--------------------------------------------------------------------------
        | If a patient with the same phone number already exists, this is a
        | RETURNING customer, not a new one. We must NOT create a second patient
        | record. Instead we route the front desk into the existing activation
        | flow:
        |   - Returned within 15 days of their last activation -> FREE activation
        |   - Returned after 15 days                            -> PAID reactivation
        */

        PatientActivation::closeStale();

        // Same first + last name AND (same phone OR same middle name).
        // Phone alone is not enough: family members often share one phone.
        $existing = Patient::whereRaw('LOWER(TRIM(first_name)) = ?', [mb_strtolower(trim($request->first_name))])
            ->whereRaw('LOWER(TRIM(last_name)) = ?', [mb_strtolower(trim($request->last_name))])
            ->where(function ($q) use ($request) {
                $q->where('phone', $request->phone);
                if (trim((string) $request->middle_name) !== '') {
                    $q->orWhereRaw('LOWER(TRIM(middle_name)) = ?', [mb_strtolower(trim($request->middle_name))]);
                }
            })
            ->orderBy('id')
            ->first();

        if ($existing) {

            $days = $existing->last_activation_date
                ? Carbon::parse($existing->last_activation_date)->diffInDays(now())
                : 999;

            $active = PatientActivation::where('patient_id', $existing->id)
                ->where('is_current', true)
                ->exists();

            if ($active) {
                return redirect()
                    ->route('patients.show', $existing->id)
                    ->with(
                        'error',
                        'This customer is already registered (' . $existing->patient_code . ') and is already active / waiting in queue.'
                    );
            }

            if ($days <= 15) {
                return redirect()
                    ->route('patients.activate.form', $existing->id)
                    ->with(
                        'success',
                        'Customer already registered as ' . $existing->patient_code . '. Within 15 days of last visit, so this is a FREE activation, not a new registration.'
                    );
            }

            return redirect()
                ->route('patients.reactivate.form', $existing->id)
                ->with(
                    'error',
                    'Customer already registered as ' . $existing->patient_code . '. It has been more than 15 days since their last visit, so a PAID reactivation is required instead of a new registration.'
                );
        }

        DB::beginTransaction();

        try {

            // 1. CREATE PATIENT
            $patient = Patient::create([
                'patient_code' => 'PT-' . time(),
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'age' => $request->age,
                'phone' => $request->phone,
                'email' => $request->email,
                'address' => $request->address,
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'created_by' => auth()->id(),
                'last_activation_date' => now(),

                'card_status' => 'active'
            ]);

            // 2. GET REGISTRATION SERVICE (SAFE)
            $service = Service::where('category', 'registration')->first();

            if (!$service) {
                return back()->with('error', 'Registration service not found.');
            }

            // 3. CREATE INVOICE
            $invoice = Invoice::create([
                'patient_id' => $patient->id,
                'invoice_number' => 'INV-' . time(),
                'subtotal' => 0,
                'discount' => 0,
                'tax' => 0,
                'total_amount' => 0,
                'payment_status' => 'Pending',
                'source' => 'registration',
            ]);

            // 4. ADD INVOICE ITEM
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'service_id' => $service->id,
                'quantity' => 1,
                'unit_price' => $service->price,
                'total' => $service->price,
            ]);

            // 5. UPDATE TOTAL
            $invoice->update([
                'subtotal' => $service->price,
                'total_amount' => $service->price,
            ]);

            DB::commit();

            NotificationHelper::sendToRole(
                'nurse',
                'New Patient',
                'New Patient ' . trim($patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name) . ' (' . $patient->patient_code . ')',
                route('nurse.assessment.create', $patient->id)
            );
            PatientActivation::create([

                'patient_id' => $patient->id,

                'queue_number' => PatientActivation::nextQueueNumber(),

                'status' => 'waiting',

                'served_by' => auth()->id(),

                'activation_type' => 'registration',

                'amount' => 0,

                'activated_at' => now(),

                'expires_at' => now()->addDays(15)

            ]);
            return redirect()->route('invoices.payment', $invoice->id)
                ->with('success', 'Patient registered successfully');

        } catch (\Exception $e) {

            DB::rollback();

            return back()->with('error', $e->getMessage());
        }
    }
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $request->validate([
            'age' => 'nullable|integer|min:0|max:130',
        ], [
            'age.min' => 'Age cannot be negative.',
        ]);

        $patient->update($request->all());

        return redirect()->route('patients.index')
            ->with('success', 'Patient updated successfully');
    }

    public function destroy($id)
    {
        Patient::findOrFail($id)->delete();

        return redirect()->route('patients.index')
            ->with('success', 'Patient deleted successfully');
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patients.show', compact('patient'));
    }

    public function showActivationForm($id)
    {
        $patient = Patient::findOrFail($id);

        return view(
            'patients.activate',
            compact('patient')
        );
    }

    public function activatePatient($id)
    {
        $patient = Patient::findOrFail($id);

        PatientActivation::closeStale();

        /*
        |--------------------------------------------------------------------------
        | Check active queue already exists
        |--------------------------------------------------------------------------
        */

        $active = PatientActivation::where(
            'patient_id',
            $patient->id
        )
            ->where(
                'is_current',
                true
            )
            ->exists();

        if($active){

            return back()->with(
                'error',
                'Patient already activated and waiting in queue.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Check days
        |--------------------------------------------------------------------------
        */

        $days = Carbon::parse(
            $patient->last_activation_date
        )->diffInDays(now());

        if($days > 15){

            return back()->with(
                'error',
                'Payment required for reactivation.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Queue number
        |--------------------------------------------------------------------------
        */

        $queue = PatientActivation::nextQueueNumber();

        /*
        |--------------------------------------------------------------------------
        | Create activation
        |--------------------------------------------------------------------------
        */

        PatientActivation::closeForPatient($patient->id);

        PatientActivation::create([

            'patient_id' => $patient->id,

            'activation_type' => 'free_activation',

            'served_by' => auth()->id(),

            'amount' => 0,

            'queue_number' => $queue,

            'status' => 'waiting',

            'is_current' => true,

            'activated_at' => now(),

            'expires_at' => now()->addDays(15)

        ]);

        $patient->update(['card_status' => 'active']);

        NotificationHelper::sendToRole(
            'nurse',
            'Patient Activated',
            'Returning patient ' . trim($patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name) . ' (' . $patient->patient_code . ')',
            route('nurse.assessment.create', $patient->id)
        );

        // the doctor is told too, with a link to the patient's page
        NotificationHelper::sendToRole(
            'doctor',
            'Patient Activated',
            'Returning patient ' . trim($patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name) . ' (' . $patient->patient_code . ')',
            route('doctor.history', $patient->id)
        );

        return redirect()
            ->route('patients.index', ['search' => $patient->patient_code])
            ->with(
                'success',
                'Patient activated successfully (free, within 15 days).'
            );
    }

    public function showReactivationForm($id)
    {
        $patient = Patient::with('latestActivation')->findOrFail($id);

        $service = Service::where('category', 'registration')->orderBy('id')->first();

        $lastVisit = $patient->latestActivation?->created_at
            ?? ($patient->last_activation_date ? Carbon::parse($patient->last_activation_date) : null);

        return view(
            'patients.reactivate',
            compact('patient', 'service', 'lastVisit')
        );
    }


    public function reactivatePatient(Request $request,$id)
    {
        $request->validate([

            'amount' => 'required|numeric|min:0'

        ]);

        $patient = Patient::findOrFail($id);

        PatientActivation::closeStale();

        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate queue
        |--------------------------------------------------------------------------
        */

        $active = PatientActivation::where(
            'patient_id',
            $patient->id
        )
            ->where(
                'is_current',
                true
            )
            ->exists();

        if($active){

            return back()->with(
                'error',
                'Patient already activated.'
            );
        }

        $queue = PatientActivation::nextQueueNumber();

        DB::beginTransaction();

        PatientActivation::closeForPatient($patient->id);

        PatientActivation::create([

            'patient_id' => $patient->id,

            'served_by' => auth()->id(),

            'activation_type' => 'paid_reactivation',

            'amount' => $request->amount,

            'queue_number' => $queue,

            'status' => 'waiting',

            'is_current' => true,

            'activated_at' => now(),

            'expires_at' => now()->addDays(15)

        ]);

        $patient->update([

            'last_activation_date' => now(),

            'card_status' => 'active'

        ]);

        /*
        |--------------------------------------------------------------------------
        | Reactivation fee -> invoice, paid at the cashier like a registration
        |--------------------------------------------------------------------------
        */
        $invoice = null;

        $service = Service::where('category', 'registration')->orderBy('id')->first();

        if ($service && $request->amount > 0) {

            $invoice = Invoice::create([
                'patient_id' => $patient->id,
                'invoice_number' => 'INV-RA-' . $patient->id . '-' . time(),
                'subtotal' => $request->amount,
                'discount' => 0,
                'tax' => 0,
                'total_amount' => $request->amount,
                'payment_status' => 'Pending',
                'reference' => 'Card reactivation',
                'source' => 'reactivation',
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'service_id' => $service->id,
                'quantity' => 1,
                'unit_price' => $request->amount,
                'total' => $request->amount,
                'note' => 'Card reactivation',
            ]);
        }

        DB::commit();

        NotificationHelper::sendToRole(
            'nurse',
            'Patient Reactivated',
            'Returning patient ' . trim($patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name) . ' (' . $patient->patient_code . ')',
            route('nurse.assessment.create', $patient->id)
        );

        // the doctor is told too, with a link to the patient's page
        NotificationHelper::sendToRole(
            'doctor',
            'Patient Reactivated',
            'Returning patient ' . trim($patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name) . ' (' . $patient->patient_code . ')',
            route('doctor.history', $patient->id)
        );

        if ($invoice) {
            return redirect()
                ->route('invoices.payment', $invoice->id)
                ->with('success', 'Patient reactivated. Please collect the reactivation fee.');
        }

        return redirect()
            ->route('patients.index', ['search' => $patient->patient_code])
            ->with(
                'success',
                'Patient reactivated successfully.'
            );
    }

    public function activationHistory($id)
    {
        $patient = Patient::with(
            'activations'
        )->findOrFail($id);

        return view(
            'patients.history',
            compact('patient')
        );
    }

}
