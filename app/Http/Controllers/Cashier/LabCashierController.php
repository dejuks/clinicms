<?php

namespace App\Http\Controllers\Cashier;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Models\LabRequest;
use Illuminate\Http\Request;

class LabCashierController extends Controller
{
    public function index(Request $request)
    {
        $orders = LabRequest::with([
            'patient',
            'doctor',
            'items.labTest.service'
        ])

            // SEARCH
            ->when($request->search, function ($query) use ($request) {

                $query->whereHas('patient', function ($q) use ($request) {

                    $q->where('first_name', 'like', '%' . $request->search . '%')
                        ->orWhere('last_name', 'like', '%' . $request->search . '%')
                        ->orWhere('patient_code', 'like', '%' . $request->search . '%');

                });

            })

            // FILTER STATUS
            ->when($request->status, function ($query) use ($request) {

                $query->where('status', $request->status);

            })

            ->latest()

            ->paginate(20)

            ->withQueryString();

        $summary = $this->summary();

        return view(
            'cashier.lab.index',
            compact('orders', 'summary')
        );
    }

    /**
     * Paid / unpaid totals for today, this month and all time (one query).
     *  paid    = paid, processing or completed (counted on the day it was paid)
     *  unpaid  = pending (counted on the day it was requested)
     *  cancelled is shown separately
     * Day / month boundaries are Addis Ababa time.
     */
    private function summary(): array
    {
        $tz = 'Africa/Addis_Ababa';
        $appTz = config('app.timezone');

        $todayStart = now($tz)->startOfDay()->setTimezone($appTz)->toDateTimeString();
        $monthStart = now($tz)->startOfMonth()->setTimezone($appTz)->toDateTimeString();

        $paid = "status IN ('paid','processing','completed')";
        $paidAt = 'COALESCE(paid_at, created_at)';

        $row = LabRequest::query()->selectRaw("
            SUM($paid) AS all_paid_n,                       SUM(CASE WHEN $paid THEN total_cost END) AS all_paid,
            SUM(status = 'pending') AS all_unpaid_n,        SUM(CASE WHEN status = 'pending' THEN total_cost END) AS all_unpaid,
            SUM(status = 'cancelled') AS all_cancel_n,      SUM(CASE WHEN status = 'cancelled' THEN total_cost END) AS all_cancel,

            SUM($paid AND $paidAt >= ?) AS month_paid_n,    SUM(CASE WHEN $paid AND $paidAt >= ? THEN total_cost END) AS month_paid,
            SUM(status = 'pending' AND created_at >= ?) AS month_unpaid_n,
            SUM(CASE WHEN status = 'pending' AND created_at >= ? THEN total_cost END) AS month_unpaid,

            SUM($paid AND $paidAt >= ?) AS today_paid_n,    SUM(CASE WHEN $paid AND $paidAt >= ? THEN total_cost END) AS today_paid,
            SUM(status = 'pending' AND created_at >= ?) AS today_unpaid_n,
            SUM(CASE WHEN status = 'pending' AND created_at >= ? THEN total_cost END) AS today_unpaid
        ", [$monthStart, $monthStart, $monthStart, $monthStart, $todayStart, $todayStart, $todayStart, $todayStart])
            ->first();

        $get = fn ($k) => (float) ($row->$k ?? 0);

        return [
            'today' => [
                'label' => 'Today (' . now($tz)->format('d M Y') . ')',
                'paid' => $get('today_paid'), 'paid_n' => (int) $get('today_paid_n'),
                'unpaid' => $get('today_unpaid'), 'unpaid_n' => (int) $get('today_unpaid_n'),
            ],
            'month' => [
                'label' => 'This month (' . now($tz)->format('F Y') . ')',
                'paid' => $get('month_paid'), 'paid_n' => (int) $get('month_paid_n'),
                'unpaid' => $get('month_unpaid'), 'unpaid_n' => (int) $get('month_unpaid_n'),
            ],
            'all' => [
                'label' => 'All time',
                'paid' => $get('all_paid'), 'paid_n' => (int) $get('all_paid_n'),
                'unpaid' => $get('all_unpaid'), 'unpaid_n' => (int) $get('all_unpaid_n'),
                'cancel' => $get('all_cancel'), 'cancel_n' => (int) $get('all_cancel_n'),
            ],
        ];
    }

    public function pay(LabRequest $labRequest)
    {
        $labRequest->update([

            'status' => 'paid',

            'cashier_id' => auth()->id(),

            'paid_at' => now()

        ]);
        NotificationHelper::sendToRole(
            'laboratory',
            'Payment request received',
            'Lab Request #' . $labRequest->id . ' for ' . optional($labRequest->patient)->first_name . ' ' . optional($labRequest->patient)->last_name . ' is paid - ready for testing.',
            route('laboratorist.lab.show', $labRequest->id)
        );
        return back()->with(
            'success',
            'Payment collected successfully.'
        );
    }
    public function receipt(LabRequest $labRequest)
    {
        $labRequest->load([

            'patient',
            'doctor',
            'items.labTest'

        ]);

        return view(
            'cashier.lab.receipt',
            compact('labRequest')
        );
    }
}
