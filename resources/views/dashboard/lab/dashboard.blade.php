<x-layout>

    <div class="content">

        <!-- HEADER -->

        <div class="row mb-4">

            <div class="col-md-8">

                <h3 class="fw-bold">

                    Laboratory Dashboard

                </h3>

            </div>

            <div class="col-md-4 text-end">

                <h5>

                    Welcome,
                    {{ auth()->user()->username }}

                </h5>

            </div>

        </div>


        <!-- STATISTICS CARDS -->

        <div class="row">

            <!-- TOTAL REQUESTS -->

            <div class="col-md-4 mb-3">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">
                                    Total Requests
                                </h6>

                                <h2 class="fw-bold">
                                    {{ $totalRequests }}
                                </h2>

                            </div>

                            <div>

                                <i class="fa fa-flask fa-3x text-primary"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- TODAY -->

            <div class="col-md-4 mb-3">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">
                                    Today Requests
                                </h6>

                                <h2 class="fw-bold">

                                    {{ $todayRequests }}

                                </h2>

                            </div>

                            <div>

                                <i class="fa fa-calendar fa-3x text-info"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PENDING -->

            <div class="col-md-4 mb-3">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">

                                    Pending Tests

                                </h6>

                                <h2 class="fw-bold">

                                    {{ $pendingRequests }}

                                </h2>

                            </div>

                            <div>

                                <i class="fa fa-hourglass-half fa-3x text-warning"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- COMPLETED -->

            <div class="col-md-4 mb-3">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">

                                    Completed Tests

                                </h6>

                                <h2 class="fw-bold">

                                    {{ $completedRequests }}

                                </h2>

                            </div>

                            <div>

                                <i class="fa fa-check-circle fa-3x text-success"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PAID -->

            <div class="col-md-4 mb-3">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">

                                    Paid Requests

                                </h6>

                                <h2 class="fw-bold">

                                    {{ $paidRequests }}

                                </h2>

                            </div>

                            <div>

                                <i class="fa fa-money fa-3x text-success"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PATIENTS -->

            <div class="col-md-4 mb-3">

                <div class="card shadow border-0">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <h6 class="text-muted">

                                    Registered Patients

                                </h6>

                                <h2 class="fw-bold">

                                    {{ $totalPatients }}

                                </h2>

                            </div>

                            <div>

                                <i class="fa fa-users fa-3x text-danger"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- RECENT REQUEST TABLE -->

        <div class="card shadow border-0 mt-4">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">

                    Recent Laboratory Requests

                </h4>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>
                            <th>Patient</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Doctor</th>
                            <th>Total Cost</th>
                            <th>Status</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($recentRequests as $request)

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                <td>

                                    {{ optional($request->patient)->first_name }}
                                    {{ optional($request->patient)->middle_name }} {{ optional($request->patient)->last_name }}
                                    <small class="text-muted d-block">{{ optional($request->patient)->patient_code }}</small>

                                </td>

                                <td>{{ optional($request->patient)->age ?? '-' }}</td>

                                <td>{{ optional($request->patient)->gender ?? '-' }}</td>

                                <td>

                                    Dr.
                                    {{ optional($request->doctor)->first_name }}

                                </td>

                                <td>

                                    {{ number_format($request->total_cost,2) }}
                                    ETB

                                </td>

                                <td>

                                    @if($request->status == 'pending')

                                        <span class="badge bg-warning">

                                        Pending

                                    </span>

                                    @elseif($request->status == 'completed')

                                        <span class="badge bg-success">

                                        Completed

                                    </span>

                                    @elseif($request->status == 'paid')

                                        <span class="badge bg-info">

                                        Paid

                                    </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center">

                                    No Requests Found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-layout>
