<?php

namespace App\Http\Controllers;

use App\Models\Encounter;
use App\Models\LabRequest;
use App\Models\OrderSheet;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */
    public function adminDashboard()
    {
        return view('dashboard.admin.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | RECEPTION
    |--------------------------------------------------------------------------
    */

    public function cashierDashboard()
    {
        // =========================
        // BILLING STATS
        // =========================
        $totalBills = Invoice::count();

        $paidBills = Invoice::where('payment_status', 'Paid')->count();

        $pendingBills = Invoice::whereIn('payment_status', ['Pending', 'Partial'])->count();

        // =========================
        // PATIENT STATS
        // =========================
        $totalPatients = Patient::count();

        $todayPatients = Patient::whereDate('created_at', Carbon::today())->count();

        $monthlyPatients = Patient::whereMonth('created_at', Carbon::now()->month)->count();

        // =========================
        // 💰 REVENUE THIS MONTH
        // =========================
        $monthlyRevenue = Invoice::where('payment_status', 'Paid')
            ->whereMonth('paid_at', Carbon::now()->month)
            ->sum('paid_amount');

        // =========================
        // 📊 DAILY REVENUE (Chart)
        // =========================
        $dailyRevenue = Invoice::select(
            DB::raw('DATE(paid_at) as date'),
            DB::raw('SUM(paid_amount) as total')
        )
            ->where('payment_status', 'Paid')
            ->whereMonth('paid_at', Carbon::now()->month)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // =========================
        // 🧾 RECENT INVOICES
        // =========================
        $recentInvoices = Invoice::with('patient')
            ->latest()
            ->take(5)
            ->get();
        $recentPatients = Patient::latest()->take(5)->get();

        return view('dashboard.cashier.dashboard', compact(
            'totalBills',
            'paidBills',
            'pendingBills',
            'totalPatients',
            'todayPatients',
            'monthlyPatients',
            'monthlyRevenue',
            'dailyRevenue',
            'recentInvoices',
            'recentPatients',
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | NURSE
    |--------------------------------------------------------------------------
    */
    public function nurseDashboard()
    {
        /*
        |--------------------------------------------------------------------------
        | SUMMARY COUNTS
        |--------------------------------------------------------------------------
        */

        // Total registered patients
        $totalPatients = Patient::count();

        // Today's patient visits / encounters
        $todayPatients = Encounter::whereDate(
            'created_at',
            today()
        )->count();

        // Orders assigned to nurse
        $nurseOrders = OrderSheet::where(
            'nurse_id',
            auth()->id()
        )->count();

        // Pending laboratory requests
        $pendingLabs = LabRequest::where(
            'status',
            'pending'
        )->count();


        /*
        |--------------------------------------------------------------------------
        | RECENT PATIENTS
        |--------------------------------------------------------------------------
        */

        $recentPatients = Patient::latest()
            ->take(5)
            ->get();


        return view(
            'dashboard.nurse.dashboard',
            compact(
                'totalPatients',
                'todayPatients',
                'nurseOrders',
                'pendingLabs',
                'recentPatients'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DOCTOR
    |--------------------------------------------------------------------------
    */
    public function doctorDashboard()
    {
        /*
        |--------------------------------------------------------------------------
        | CARD COUNTS
        |--------------------------------------------------------------------------
        */

        // Total patients
        $totalPatients = Patient::count();

        // Doctor encounters
        $myEncounters = Encounter::where(
            'doctor_id',
            auth()->id()
        )->count();

        // Orders written by doctor
        $orders = OrderSheet::where(
            'doctor_id',
            auth()->id()
        )->count();

        // Pending lab requests
        $pendingLabs = LabRequest::where(
            'doctor_id',
            auth()->id()
        )
            ->where('status', 'pending')
            ->count();

        // Completed lab requests
        $completedLabs = LabRequest::where(
            'doctor_id',
            auth()->id()
        )
            ->where('status', 'completed')
            ->count();

        // Today's appointments / encounters
        $todayAppointments = Encounter::where(
            'doctor_id',
            auth()->id()
        )
            ->whereDate('created_at', today())
            ->count();


        /*
        |--------------------------------------------------------------------------
        | CHART DATA
        |--------------------------------------------------------------------------
        */

        $monthlyEncounters = Encounter::selectRaw(
            'MONTH(created_at) as month, count(*) as total'
        )
            ->where('doctor_id', auth()->id())
            ->groupBy('month')
            ->pluck('total');

        $monthlyLabs = LabRequest::selectRaw(
            'MONTH(created_at) as month, count(*) as total'
        )
            ->where('doctor_id', auth()->id())
            ->where('status', 'completed')
            ->groupBy('month')
            ->pluck('total');

        $recentPatients = Patient::latest()
            ->take(5)
            ->get();

        return view(
            'dashboard.doctor.dashboard',
            compact(
                'totalPatients',
                'myEncounters',
                'orders',
                'pendingLabs',
                'completedLabs',
                'todayAppointments',
                'monthlyEncounters',
                'monthlyLabs',
                'recentPatients'
            )
        );
    }

    public function doctorReport()
    {
        $doctorId = auth()->id();

        // Summary

        $totalPatients = Patient::count();

        $myEncounters = Encounter::where(
            'doctor_id',
            $doctorId
        )->count();

        $todayVisits = Encounter::where(
            'doctor_id',
            $doctorId
        )
            ->whereDate('created_at', today())
            ->count();

        $orders = OrderSheet::where(
            'doctor_id',
            $doctorId
        )->count();

        $pendingLabs = LabRequest::where(
            'doctor_id',
            $doctorId
        )
            ->where('status', 'pending')
            ->count();

        $completedLabs = LabRequest::where(
            'doctor_id',
            $doctorId
        )
            ->where('status', 'completed')
            ->count();


        // Recent Patients

        $recentPatients = Patient::latest()
            ->take(10)
            ->get();


        // Recent Pending Labs  ← ADD THIS

        $recentLabs = LabRequest::whereHas('patient')->with('patient')
            ->where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->latest()
            ->take(10)
            ->get();


        return view(
            'dashboard.doctor.report.index',
            compact(
                'totalPatients',
                'myEncounters',
                'todayVisits',
                'orders',
                'pendingLabs',
                'completedLabs',
                'recentPatients',
                'recentLabs'
            )
        );
    }
    /*
    |--------------------------------------------------------------------------
    | LAB
    |--------------------------------------------------------------------------
    */
    public function labDashboard()
    {
        /*
        |--------------------------------------------------------------------------
        | LAB SUMMARY
        |--------------------------------------------------------------------------
        */

        // total lab requests
        $totalRequests = LabRequest::count();

        // pending requests
        $pendingRequests = LabRequest::where(
            'status',
            'pending'
        )->count();

        // completed requests
        $completedRequests = LabRequest::where(
            'status',
            'completed'
        )->count();

        // paid requests
        $paidRequests = LabRequest::where(
            'status',
            'paid'
        )->count();

        // today requests
        $todayRequests = LabRequest::whereDate(
            'created_at',
            today()
        )->count();

        // total patients sent to lab
        $totalPatients = Patient::count();

        /*
        |--------------------------------------------------------------------------
        | RECENT LAB REQUESTS
        |--------------------------------------------------------------------------
        */

        $recentRequests = LabRequest::whereHas('patient')->with([
            'patient',
            'doctor'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view(
            'dashboard.lab.dashboard',
            compact(
                'totalRequests',
                'pendingRequests',
                'completedRequests',
                'paidRequests',
                'todayRequests',
                'totalPatients',
                'recentRequests'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PHARMACY
    |--------------------------------------------------------------------------
    */
    public function pharmacyDashboard()
    {
        $totalMedicines = \App\Models\Medicine::count();

        $totalPrescriptions = \App\Models\MedicationRequest::count();

        $pendingDispensing = \App\Models\MedicationRequest::where('status', 'paid')->count();

        $lowStockCount = \App\Models\Medicine::whereColumn(
            'stock_quantity',
            '<=',
            'minimum_stock'
        )->count();

        $recentOrders = \App\Models\MedicationRequest::whereHas('patient')->with([
            'patient',
            'doctor',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view(
            'dashboard.pharmacy.dashboard',
            compact(
                'totalMedicines',
                'totalPrescriptions',
                'pendingDispensing',
                'lowStockCount',
                'recentOrders'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | DEFAULT
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        // send each user to the dashboard of their role (logo link, after login...)
        $routes = [
            'admin' => 'admin.dashboard',
            'doctor' => 'doctor.dashboard',
            'nurse' => 'nurse.dashboard',
            'cashier' => 'cashier.dashboard',
            'laboratory' => 'lab.dashboard',
            'pharmacy' => 'pharmacy.dashboard',
        ];

        $route = $routes[getRoleName()] ?? null;

        if ($route && \Illuminate\Support\Facades\Route::has($route)) {
            return redirect()->route($route);
        }

        return redirect()->route('login');
    }
}
