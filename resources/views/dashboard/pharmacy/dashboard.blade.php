{{-- resources/views/pharmacy/dashboard.blade.php --}}

<x-layout>

    <div class="content">

        <!-- Page Header -->
        <div class="row">
            <div class="col-sm-8">
                <h4 class="page-title">
                    Pharmacy Dashboard
                </h4>
            </div>

            <div class="col-sm-4 text-right">
                <h5>
                    Welcome,
                    {{ auth()->user()->username }}
                </h5>
            </div>
        </div>

        <!-- Dashboard Cards -->
        <div class="row">

            <!-- Total Medicines -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg2">
                        <i class="fa fa-medkit"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $totalMedicines }}</h3>

                        <span class="widget-title2">
                            Medicines
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Issued Prescriptions -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg1">
                        <i class="fa fa-file-text"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $totalPrescriptions }}</h3>

                        <span class="widget-title1">
                            Prescriptions
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

            <!-- Pending Dispensing -->
            <div class="col-md-6 col-sm-6 col-lg-6 col-xl-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg3">
                        <i class="fa fa-hourglass-half"></i>
                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $pendingDispensing }}</h3>

                        <span class="widget-title3">
                            Pending Dispensing
                            <i class="fa fa-check"></i>
                        </span>

                    </div>

                </div>

            </div>

        </div>

        @if($lowStockCount > 0)
            <div class="alert alert-warning d-flex justify-content-between align-items-center">
                <span>
                    <i class="fa fa-exclamation-triangle"></i>
                    {{ $lowStockCount }} medicine(s) are at or below minimum stock level.
                </span>
                <a href="{{ route('medicines.index', ['low_stock' => 1]) }}" class="btn btn-sm btn-dark">
                    View Low Stock
                </a>
            </div>
        @endif

        <!-- Quick Links -->
        <div class="row mb-3">
            <div class="col-12 d-flex gap-2 flex-wrap">
                <a href="{{ route('pharmacy.medication.index') }}" class="btn btn-primary">
                    <i class="fa fa-list"></i> Medication Orders
                </a>
                <a href="{{ route('medicines.index') }}" class="btn btn-outline-primary">
                    <i class="fa fa-medkit"></i> Medicine Inventory
                </a>
                <a href="{{ route('medicine-categories.index') }}" class="btn btn-outline-secondary">
                    <i class="fa fa-tags"></i> Medicine Categories
                </a>
            </div>
        </div>

        <!-- Recent Medication Requests -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Medication Requests</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td>MED-{{ $order->id }}</td>
                                    <td>{{ optional($order->patient)->first_name }} {{ optional($order->patient)->middle_name }} {{ optional($order->patient)->last_name }}</td>
                                    <td>Dr. {{ optional($order->doctor)->first_name ?? '-' }}</td>
                                    <td><span class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span></td>
                                    <td>{{ number_format($order->total_cost, 2) }} ETB</td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td>
                                        <a href="{{ route('pharmacy.medication.show', $order->id) }}" class="btn btn-sm btn-info">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No medication requests yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mt-3">

            <!-- Medicine Stock Trends -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Stock Trends</h4>

                            <span class="float-right">
                                <i class="fa fa-caret-up"></i>
                                Inventory updates
                            </span>

                        </div>

                        <canvas id="linegraph"></canvas>

                    </div>

                </div>

            </div>

            <!-- Pharmacy Activity -->
            <div class="col-12 col-md-6 col-lg-6 col-xl-6">

                <div class="card">

                    <div class="card-body">

                        <div class="chart-title">

                            <h4>Dispensing Status</h4>

                            <div class="float-right">

                                <ul class="chat-user-total">
                                    <li>
                                        <i class="fa fa-circle current-users"></i>
                                        Dispensed
                                    </li>

                                    <li>
                                        <i class="fa fa-circle old-users"></i>
                                        Pending
                                    </li>
                                </ul>

                            </div>

                        </div>

                        <canvas id="bargraph"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
