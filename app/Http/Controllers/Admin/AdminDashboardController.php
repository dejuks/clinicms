<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Admin dashboard: everything from all modules, for a chosen period
 * (today / this week / this month / this year / custom / all time),
 * plus month-by-month and year-by-year totals.
 * All day / week / month boundaries are Addis Ababa time.
 */
class AdminDashboardController extends Controller
{
    private const TZ = 'Africa/Addis_Ababa';

    /** SQL: shift a UTC column to Addis Ababa time (for grouping by month / year) */
    private const LOCAL = "CONVERT_TZ(%s, '+00:00', '+03:00')";

    public function index(Request $request)
    {
        abort_unless(getRoleName() === 'admin', 403);

        [$from, $to, $period, $label] = $this->range($request);
        $chartYear = (int) ($request->year ?: now(self::TZ)->year);
        $hasMedication = Schema::hasTable('medication_requests');

        $data = [
            'period' => $period,
            'label' => $label,
            'from' => $from,
            'to' => $to,
            'chartYear' => $chartYear,
            'years' => $this->availableYears(),
            'hasMedication' => $hasMedication,
            'patients' => $this->patients($from, $to),
            'visits' => $this->visits($from, $to),
            'lab' => $this->lab($from, $to),
            'orders' => $this->orders($from, $to),
            'medication' => $hasMedication ? $this->medication($from, $to) : null,
            'money' => $this->money($from, $to, $hasMedication),
            'staff' => $this->staff($from, $to),
            'monthly' => $this->monthly($chartYear, $hasMedication),
            'yearly' => $this->yearly($hasMedication),
        ];

        return view('dashboard.admin.dashboard', $data);
    }

    /*
    |--------------------------------------------------------------------------
    | PERIOD
    |--------------------------------------------------------------------------
    */
    private function range(Request $request): array
    {
        $now = now(self::TZ);
        $period = $request->input('period', 'month');

        switch ($period) {
            case 'today':
                $from = $now->copy()->startOfDay(); $to = $now->copy()->endOfDay();
                $label = 'Today, ' . $from->format('d M Y');
                break;
            case 'week':
                $from = $now->copy()->startOfWeek(Carbon::MONDAY); $to = $now->copy()->endOfWeek(Carbon::SUNDAY);
                $label = 'This week, ' . $from->format('d M') . ' - ' . $to->format('d M Y');
                break;
            case 'year':
                $year = (int) ($request->year ?: $now->year);
                $from = Carbon::create($year, 1, 1, 0, 0, 0, self::TZ); $to = $from->copy()->endOfYear();
                $label = 'Year ' . $year;
                break;
            case 'custom':
                try {
                    $from = Carbon::parse($request->from, self::TZ)->startOfDay();
                    $to = Carbon::parse($request->to ?: $request->from, self::TZ)->endOfDay();
                } catch (\Throwable $e) {
                    $from = $now->copy()->startOfMonth(); $to = $now->copy()->endOfMonth();
                }
                if ($from->gt($to)) {
                    [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
                }
                $label = $from->format('d M Y') . ' - ' . $to->format('d M Y');
                break;
            case 'all':
                $from = null; $to = null;
                $label = 'All time';
                break;
            default:
                $period = 'month';
                $from = $now->copy()->startOfMonth(); $to = $now->copy()->endOfMonth();
                $label = 'This month, ' . $from->format('F Y');
        }

        // stored timestamps are in the app timezone (UTC)
        $tz = config('app.timezone', 'UTC');

        return [
            $from?->copy()->setTimezone($tz)->toDateTimeString(),
            $to?->copy()->setTimezone($tz)->toDateTimeString(),
            $period,
            $label,
        ];
    }

    private function within($query, string $column, ?string $from, ?string $to)
    {
        if ($from) {
            $query->where(DB::raw($column), '>=', $from);
        }
        if ($to) {
            $query->where(DB::raw($column), '<=', $to);
        }

        return $query;
    }

    private function availableYears(): array
    {
        $first = DB::table('patients')->min('created_at');
        $start = $first ? Carbon::parse($first)->setTimezone(self::TZ)->year : now(self::TZ)->year;

        return range(now(self::TZ)->year, $start);
    }

    /*
    |--------------------------------------------------------------------------
    | MODULES
    |--------------------------------------------------------------------------
    */
    private function patients(?string $from, ?string $to): array
    {
        $new = $this->within(DB::table('patients')->whereNull('deleted_at'), 'created_at', $from, $to);

        $byGender = (clone $new)->select('gender', DB::raw('COUNT(*) n'))->groupBy('gender')->pluck('n', 'gender');

        return [
            'new' => (clone $new)->count(),
            'male' => (int) ($byGender['Male'] ?? 0),
            'female' => (int) ($byGender['Female'] ?? 0),
            'total' => DB::table('patients')->whereNull('deleted_at')->count(),
        ];
    }

    private function visits(?string $from, ?string $to): array
    {
        $act = $this->within(DB::table('patient_activations'), 'created_at', $from, $to)
            ->select('activation_type', DB::raw('COUNT(*) n'))->groupBy('activation_type')->pluck('n', 'activation_type');

        return [
            'registration' => (int) ($act['registration'] ?? 0),
            'free' => (int) ($act['free_activation'] ?? 0),
            'reactivation' => (int) ($act['paid_reactivation'] ?? 0),
            'doctor' => $this->within(DB::table('encounters'), 'created_at', $from, $to)->count(),
            'nurse' => $this->within(DB::table('patient_records'), 'created_at', $from, $to)->count(),
            'diagnoses' => $this->within(DB::table('diagnoses'), 'created_at', $from, $to)->count(),
        ];
    }

    private function lab(?string $from, ?string $to): array
    {
        $byStatus = $this->within(DB::table('lab_requests'), 'created_at', $from, $to)
            ->select('status', DB::raw('COUNT(*) n'), DB::raw('SUM(total_cost) amount'))
            ->groupBy('status')->get()->keyBy('status');

        $tests = $this->within(
            DB::table('lab_request_items as i')->join('lab_requests as r', 'r.id', '=', 'i.lab_request_id'),
            'r.created_at', $from, $to
        );

        $top = (clone $tests)->join('lab_tests as t', 't.id', '=', 'i.lab_test_id')
            ->where('r.status', '!=', 'cancelled')
            ->select('t.name', DB::raw('COUNT(*) n'))
            ->groupBy('t.name')->orderByDesc('n')->limit(10)->get();

        $s = fn ($k) => (int) optional($byStatus->get($k))->n;

        return [
            'requests' => $byStatus->sum('n'),
            'tests' => (clone $tests)->where('r.status', '!=', 'cancelled')->count(),
            'unpaid' => $s('pending'),
            'paid_waiting' => $s('paid'),
            'partial' => $s('processing'),
            'completed' => $s('completed'),
            'cancelled' => $s('cancelled'),
            'top' => $top,
        ];
    }

    private function orders(?string $from, ?string $to): array
    {
        $q = $this->within(DB::table('order_sheets'), 'created_at', $from, $to);

        return [
            'total' => (clone $q)->count(),
            'completed' => (clone $q)->where('status', 'completed')->count(),
            'in_progress' => (clone $q)->whereIn('status', ['assigned', 'in_progress'])->count(),
        ];
    }

    private function medication(?string $from, ?string $to): array
    {
        $q = $this->within(DB::table('medication_requests'), 'created_at', $from, $to);

        return [
            'total' => (clone $q)->count(),
            'unpaid' => (clone $q)->where('status', 'pending')->count(),
            'waiting' => (clone $q)->where('status', 'paid')->count(),
            'dispensed' => (clone $q)->where('status', 'dispensed')->count(),
        ];
    }

    /** money collected (paid) and still unpaid, by source */
    private function money(?string $from, ?string $to, bool $hasMedication): array
    {
        $paidAt = 'COALESCE(paid_at, created_at)';

        // 'quick_service' = walk-in counter sales (BP check, wound care,
        // etc. - no patient card, no doctor visit). Kept separate from
        // 'card' (registration / reactivation) so admin can actually
        // see this revenue on its own line, per Dr. Mohaba's request.
        $card = (float) $this->within(DB::table('invoices'), $paidAt, $from, $to)
            ->whereIn('payment_status', ['Paid', 'Partial'])
            ->where(function ($q) {
                $q->whereNull('source')->orWhere('source', '!=', 'quick_service');
            })
            ->sum(DB::raw('COALESCE(NULLIF(paid_amount, 0), total_amount)'));

        $quickService = (float) $this->within(DB::table('invoices'), $paidAt, $from, $to)
            ->whereIn('payment_status', ['Paid', 'Partial'])
            ->where('source', 'quick_service')
            ->sum(DB::raw('COALESCE(NULLIF(paid_amount, 0), total_amount)'));

        $lab = (float) $this->within(DB::table('lab_requests'), $paidAt, $from, $to)
            ->whereIn('status', ['paid', 'processing', 'completed'])->sum('total_cost');

        $orders = (float) $this->within(DB::table('order_sheets'), 'created_at', $from, $to)
            ->where('paid_amount', '>', 0)->sum('paid_amount');

        $med = $hasMedication
            ? (float) $this->within(DB::table('medication_requests'), $paidAt, $from, $to)
                ->whereIn('status', ['paid', 'dispensed'])->sum('total_cost')
            : 0.0;

        $unpaid = [
            'card' => (float) $this->within(DB::table('invoices'), 'created_at', $from, $to)
                ->where('payment_status', 'Pending')
                ->where(function ($q) {
                    $q->whereNull('source')->orWhere('source', '!=', 'quick_service');
                })
                ->sum('total_amount'),
            'quick_service' => (float) $this->within(DB::table('invoices'), 'created_at', $from, $to)
                ->where('payment_status', 'Pending')
                ->where('source', 'quick_service')
                ->sum('total_amount'),
            'lab' => (float) $this->within(DB::table('lab_requests'), 'created_at', $from, $to)->where('status', 'pending')->sum('total_cost'),
            'orders' => (float) $this->within(DB::table('order_sheets'), 'created_at', $from, $to)
                ->whereIn('payment_status', ['unpaid', 'partial'])->sum(DB::raw('GREATEST(COALESCE(amount, 0) - COALESCE(paid_amount, 0), 0)')),
            'medication' => $hasMedication
                ? (float) $this->within(DB::table('medication_requests'), 'created_at', $from, $to)->where('status', 'pending')->sum('total_cost')
                : 0.0,
        ];

        return [
            'paid' => ['card' => $card, 'quick_service' => $quickService, 'lab' => $lab, 'orders' => $orders, 'medication' => $med],
            'paid_total' => $card + $quickService + $lab + $orders + $med,
            'unpaid' => $unpaid,
            'unpaid_total' => array_sum($unpaid),
        ];
    }

    /** what each staff member did in the period */
    private function staff(?string $from, ?string $to)
    {
        $users = DB::table('users as u')->join('roles as r', 'r.id', '=', 'u.role_id')
            ->select('u.id', 'u.first_name', 'u.last_name', 'u.username', 'r.name as role', 'u.status')
            ->orderBy('r.name')->orderBy('u.first_name')->get();

        $count = function ($table, $userCol, $dateCol = 'created_at', $extra = null) use ($from, $to) {
            $q = $this->within(DB::table($table), $dateCol, $from, $to)->whereNotNull($userCol);
            if ($extra) {
                $extra($q);
            }

            return $q->select($userCol . ' as uid', DB::raw('COUNT(*) n'))->groupBy($userCol)->pluck('n', 'uid');
        };

        $registered = $count('patients', 'created_by');
        $assess = $count('patient_records', 'user_id');
        $encounters = $count('encounters', 'doctor_id');
        $labReq = $count('lab_requests', 'doctor_id');
        $results = $count('laboratory_results', 'performed_by');
        $labPaid = $count('lab_requests', 'cashier_id', 'COALESCE(paid_at, created_at)');
        $invPaid = $count('invoices', 'paid_by', 'COALESCE(paid_at, created_at)');
        $diag = $this->within(DB::table('diagnoses as d')->join('encounters as e', 'e.id', '=', 'd.encounter_id'), 'd.created_at', $from, $to)
            ->select('e.doctor_id as uid', DB::raw('COUNT(*) n'))->groupBy('e.doctor_id')->pluck('n', 'uid');

        return $users->map(function ($u) use ($registered, $assess, $encounters, $labReq, $results, $labPaid, $invPaid, $diag) {
            $u->work = array_filter([
                'Patients registered' => $registered[$u->id] ?? 0,
                'Nurse assessments' => $assess[$u->id] ?? 0,
                'Doctor visits' => $encounters[$u->id] ?? 0,
                'Diagnoses' => $diag[$u->id] ?? 0,
                'Lab requests sent' => $labReq[$u->id] ?? 0,
                'Lab results entered' => $results[$u->id] ?? 0,
                'Lab payments taken' => $labPaid[$u->id] ?? 0,
                'Card payments taken' => $invPaid[$u->id] ?? 0,
            ]);

            return $u;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | MONTH BY MONTH (one year) and YEAR BY YEAR
    |--------------------------------------------------------------------------
    */
    private function grouped(string $table, string $dateCol, string $format, string $agg = 'COUNT(*)', $extra = null, ?int $year = null)
    {
        $local = sprintf(self::LOCAL, $dateCol);
        $q = DB::table($table)->selectRaw("DATE_FORMAT($local, '$format') AS k, $agg AS v");

        if ($year) {
            $q->whereRaw("YEAR($local) = ?", [$year]);
        }
        if ($extra) {
            $extra($q);
        }

        return $q->groupBy('k')->pluck('v', 'k');
    }

    private function revenueGrouped(string $format, ?int $year, bool $hasMedication)
    {
        $paidAt = 'COALESCE(paid_at, created_at)';

        $parts = [
            $this->grouped('invoices', $paidAt, $format, 'SUM(COALESCE(NULLIF(paid_amount, 0), total_amount))', fn ($q) => $q->whereIn('payment_status', ['Paid', 'Partial']), $year),
            $this->grouped('lab_requests', $paidAt, $format, 'SUM(total_cost)', fn ($q) => $q->whereIn('status', ['paid', 'processing', 'completed']), $year),
            $this->grouped('order_sheets', 'created_at', $format, 'SUM(paid_amount)', fn ($q) => $q->where('paid_amount', '>', 0), $year),
        ];

        if ($hasMedication) {
            $parts[] = $this->grouped('medication_requests', $paidAt, $format, 'SUM(total_cost)', fn ($q) => $q->whereIn('status', ['paid', 'dispensed']), $year);
        }

        $sum = [];
        foreach ($parts as $p) {
            foreach ($p as $k => $v) {
                $sum[$k] = ($sum[$k] ?? 0) + (float) $v;
            }
        }

        return $sum;
    }

    private function monthly(int $year, bool $hasMedication): array
    {
        $fmt = '%m';
        $patients = $this->grouped('patients', 'created_at', $fmt, 'COUNT(*)', fn ($q) => $q->whereNull('deleted_at'), $year);
        $visits = $this->grouped('encounters', 'created_at', $fmt, 'COUNT(*)', null, $year);
        $lab = $this->grouped('lab_requests', 'created_at', $fmt, 'COUNT(*)', fn ($q) => $q->where('status', '!=', 'cancelled'), $year);
        $revenue = $this->revenueGrouped($fmt, $year, $hasMedication);

        $rows = [];
        foreach (range(1, 12) as $m) {
            $k = sprintf('%02d', $m);
            $rows[] = [
                'month' => Carbon::create($year, $m, 1)->format('M'),
                'patients' => (int) ($patients[$k] ?? 0),
                'visits' => (int) ($visits[$k] ?? 0),
                'lab' => (int) ($lab[$k] ?? 0),
                'revenue' => round($revenue[$k] ?? 0, 2),
            ];
        }

        return $rows;
    }

    private function yearly(bool $hasMedication): array
    {
        $fmt = '%Y';
        $patients = $this->grouped('patients', 'created_at', $fmt, 'COUNT(*)', fn ($q) => $q->whereNull('deleted_at'));
        $visits = $this->grouped('encounters', 'created_at', $fmt);
        $lab = $this->grouped('lab_requests', 'created_at', $fmt, 'COUNT(*)', fn ($q) => $q->where('status', '!=', 'cancelled'));
        $revenue = $this->revenueGrouped($fmt, null, $hasMedication);

        $years = collect([$patients, $visits, $lab, $revenue])->flatMap(fn ($c) => array_keys(is_array($c) ? $c : $c->all()))
            ->unique()->sortDesc()->values();

        return $years->map(fn ($y) => [
            'year' => $y,
            'patients' => (int) ($patients[$y] ?? 0),
            'visits' => (int) ($visits[$y] ?? 0),
            'lab' => (int) ($lab[$y] ?? 0),
            'revenue' => round($revenue[$y] ?? 0, 2),
        ])->all();
    }
}
