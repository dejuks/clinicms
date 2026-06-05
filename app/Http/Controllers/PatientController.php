<?php

namespace App\Http\Controllers;

use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\Invoice;
class PatientController extends Controller
{
    public function index()
    {
        $patients = Patient::latest()->paginate(10);
        return view('patients.index', compact('patients'));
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
        ]);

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
}
