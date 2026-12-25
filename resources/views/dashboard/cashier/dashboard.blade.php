{{-- resources/views/cashier/dashboard.blade.php --}}

<x-layout>

    <div class="content">

        <!-- ========================= -->
        <!-- HEADER -->
        <!-- ========================= -->
        <div class="row mb-3">

            <div class="col-sm-8">
                <h4 class="page-title fw-bold">
                    Cashier Dashboard
                </h4>
            </div>

            <div class="col-sm-4 text-end">
                <h5>
                    Welcome, {{ auth()->user()->username }}
                </h5>
            </div>

        </div>

        <!-- ========================= -->
        <!-- STATS CARDS -->
        <!-- ========================= -->
        <div class="row">

            <!-- Total Patients -->
            <div class="col-md-6 col-xl-3">
                <div class="dash-widget">

                <span class="dash-widget-bg1">
                    <i class="fa fa-users"></i>
                </span>

                    <div class="dash-widget-info text-end">
                        <h3>{{ $totalPatients ?? 0 }}</h3>
                        <span class="widget-title1">Total Patients</span>
                    </div>

                </div>
            </div>

            <!-- Today Patients -->
            <div class="col-md-6 col-xl-3">
                <div class="dash-widget">

                <span class="dash-widget-bg2">
                    <i class="fa fa-user-plus"></i>
                </span>

                    <div class="dash-widget-info text-end">
                        <h3>{{ $todayPatients ?? 0 }}</h3>
                        <span class="widget-title2">Registered Today</span>
                    </div>

                </div>
            </div>

            <!-- Total Bills -->
            <div class="col-md-6 col-xl-3">
                <div class="dash-widget">

                <span class="dash-widget-bg3">
                    <i class="fa fa-file-text"></i>
                </span>

                    <div class="dash-widget-info text-end">
                        <h3>{{ $totalBills ?? 0 }}</h3>
                        <span class="widget-title3">Total Bills</span>
                    </div>

                </div>
            </div>

            <!-- Paid Bills -->
            <div class="col-md-6 col-xl-3">
                <div class="dash-widget">

                <span class="dash-widget-bg1">
                    <i class="fa fa-money"></i>
                </span>

                    <div class="dash-widget-info text-end">
                        <h3>{{ $paidBills ?? 0 }}</h3>
                        <span class="widget-title1">Paid Bills</span>
                    </div>

                </div>
            </div>

        </div>

        <!-- ========================= -->
        <!-- MONTHLY REVENUE -->
        <!-- ========================= -->
        <div class="row mt-4">

            <div class="col-12">

                <div class="card shadow-sm border-0">

                    <div class="card-body d-flex justify-content-between align-items-center">

                        <div>
                            <h5 class="mb-0 fw-bold">💰 Monthly Revenue</h5>
                            <small class="text-muted">Total income for this month</small>
                        </div>

                        <h3 class="text-success fw-bold">
                            ETB {{ number_format($monthlyRevenue ?? 0, 2) }}
                        </h3>

                    </div>

                </div>

            </div>

        </div>

        <!-- ========================= -->
        <!-- CHARTS -->
        <!-- ========================= -->
        <div class="row mt-4">

            <!-- Revenue Chart -->
            <div class="col-md-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">
                            <h4>Revenue Overview</h4>
                            <span class="float-end">
                            Income trend this month
                        </span>
                        </div>

                        <canvas id="linegraph"></canvas>

                    </div>

                </div>

            </div>

            <!-- Payment Status -->
            <div class="col-md-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">
                            <h4>Payment Status</h4>

                            <div class="float-end">
                                <ul class="chat-user-total">
                                    <li><i class="fa fa-circle text-success"></i> Paid</li>
                                    <li><i class="fa fa-circle text-warning"></i> Pending</li>
                                </ul>
                            </div>

                        </div>

                        <canvas id="bargraph"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <!-- ========================= -->
        <!-- RECENT INVOICES -->
        <!-- ========================= -->
        <div class="row mt-4">

            <div class="col-12">

                <div class="card shadow-sm">

                    <div class="card-header bg-light fw-bold">
                        🧾 Recent Invoices
                    </div>

                    <div class="card-body p-0">

                        <table class="table table-hover mb-0">

                            <thead class="table-light">
                            <tr>
                                <th>Invoice</th>
                                <th>Patient</th>
                                <th>Status</th>
                                <th>Amount</th>
                            </tr>
                            </thead>

                            <tbody>

                            @forelse($recentInvoices as $inv)

                                <tr>
                                    <td>{{ $inv->invoice_number }}</td>

                                    <td>
                                        {{ $inv->patient?->first_name ?? '' }}
                                        {{ $inv->patient?->middle_name ?? '' }} {{ $inv->patient?->last_name ?? '' }}
                                    </td>

                                    <td>
                                    <span class="badge
                                        @if($inv->payment_status == 'Paid') bg-success
                                        @elseif($inv->payment_status == 'Partial') bg-warning
                                        @else bg-danger @endif">

                                        {{ $inv->payment_status }}
                                    </span>
                                    </td>

                                    <td>
                                        ETB {{ number_format($inv->paid_amount ?? 0, 2) }}
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        No invoices found
                                    </td>
                                </tr>
                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

        <!-- ========================= -->
        <!-- RECENT PATIENTS -->
        <!-- ========================= -->
        <div class="row mt-4">

            <div class="col-12">

                <div class="card shadow-sm">

                    <div class="card-header bg-light fw-bold">
                        🧑‍⚕️ Recent Patients
                    </div>

                    <div class="card-body p-0">

                        <table class="table table-hover mb-0">

                            <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Patient ID</th>
                                <th>Phone</th>
                                <th>Date</th>
                            </tr>
                            </thead>

                            <tbody>

                            @forelse($recentPatients as $patient)

                                <tr>
                                    <td>
                                        {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}
                                    </td>

                                    <td>{{ $patient->patient_code ?? '-' }}</td>

                                    <td>{{ $patient->phone ?? 'N/A' }}</td>

                                    <td>{{ $patient->created_at->format('d M Y') }}</td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">
                                        No patients found
                                    </td>
                                </tr>
                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
