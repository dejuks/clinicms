<?php

namespace App\Http\Controllers;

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
        return view('dashboard.nurse.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | DOCTOR
    |--------------------------------------------------------------------------
    */
    public function doctorDashboard()
    {
        return view('dashboard.doctor.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | LAB
    |--------------------------------------------------------------------------
    */
    public function labDashboard()
    {
        return view('dashboard.lab.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | PHARMACY
    |--------------------------------------------------------------------------
    */
    public function pharmacyDashboard()
    {
        return view('dashboard.pharmacy.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | DEFAULT
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        return view('dashboard');
    }
}
