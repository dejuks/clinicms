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
        $tz = 'Africa/Addis_Ababa';
        $appTz = config('app.timezone', 'UTC');
        $toApp = fn ($c) => $c->copy()->setTimezone($appTz)->toDateTimeString();

        // quick period -> from / to (Addis Ababa days)
        $from = null; $to = null;
        $now = now($tz);
        switch ($request->period) {
            case 'today': $from = $now->copy()->startOfDay(); $to = $now->copy()->endOfDay(); break;
            case 'yesterday': $from = $now->copy()->subDay()->startOfDay(); $to = $now->copy()->subDay()->endOfDay(); break;
            case 'week': $from = $now->copy()->startOfWeek(); $to = $now->copy()->endOfWeek(); break;
            case 'month': $from = $now->copy()->startOfMonth(); $to = $now->copy()->endOfMonth(); break;
        }
        if ($request->filled('from')) {
            try { $from = \Carbon\Carbon::parse($request->from, $tz)->startOfDay(); } catch (\Throwable $e) {}
        }
        if ($request->filled('to')) {
            try { $to = \Carbon\Carbon::parse($request->to, $tz)->endOfDay(); } catch (\Throwable $e) {}
        }

        $requests = LabRequest::whereHas('patient')->with([
            'patient',
            'doctor',
            'items.labTest',
            'laboratoryResults'
        ])
            ->where('doctor_id', auth()->id())
            ->whereIn('status', ['processing', 'completed']) // processing = some results already sent

            // SEARCH: name (first / father / grandfather), phone, card no., request #, test name; every word must match
            ->when(trim((string) $request->search) !== '', function ($query) use ($request) {
                foreach (preg_split('/\s+/', trim($request->search)) as $word) {
                    $number = ltrim($word, '#');
                    $query->where(function ($q) use ($word, $number) {
                        if (ctype_digit($number)) {
                            $q->where('lab_requests.id', $number);
                        }
                        $q->orWhereHas('patient', function ($p) use ($word) {
                            $p->where('first_name', 'like', '%' . $word . '%')
                                ->orWhere('middle_name', 'like', '%' . $word . '%')
                                ->orWhere('last_name', 'like', '%' . $word . '%')
                                ->orWhere('phone', 'like', '%' . $word . '%')
                                ->orWhere('patient_code', 'like', '%' . $word . '%');
                        })
                            ->orWhereHas('items.labTest', fn ($t) => $t->where('name', 'like', '%' . $word . '%'));
                    });
                }
            })

            // DATE (request date, Addis Ababa days)
            ->when($from, fn ($q) => $q->where('lab_requests.created_at', '>=', $toApp($from)))
            ->when($to, fn ($q) => $q->where('lab_requests.created_at', '<=', $toApp($to)))

            // STATUS
            ->when($request->status === 'completed', fn ($q) => $q->where('status', 'completed'))
            ->when($request->status === 'partial', fn ($q) => $q->where('status', 'processing'))

            // TEST
            ->when($request->filled('test'), fn ($q) => $q->whereHas('items', fn ($i) => $i->where('lab_test_id', $request->test)))

            // SEX
            ->when(in_array($request->gender, ['Male', 'Female'], true), fn ($q) => $q->whereHas('patient', fn ($p) => $p->where('gender', $request->gender)))

            ->orderBy('lab_requests.created_at', $request->sort === 'oldest' ? 'asc' : 'desc')
            ->orderBy('lab_requests.id', $request->sort === 'oldest' ? 'asc' : 'desc')
            ->paginate(30)
            ->withQueryString();   // keeps the filters when changing page

        // tests this doctor has requested (for the Test filter)
        $tests = \App\Models\LabTest::whereIn('id', function ($q) {
            $q->select('lab_test_id')->from('lab_request_items')
                ->join('lab_requests', 'lab_requests.id', '=', 'lab_request_items.lab_request_id')
                ->where('lab_requests.doctor_id', auth()->id());
        })->orderBy('name')->get(['id', 'name']);

        return view(
            'doctor.lab.results',
            compact('requests', 'tests')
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
