<x-layout>

    <div class="content">

        {{-- HEADER --}}
        <div class="row mb-4">

            <div class="col-md-8">

                <h3 class="fw-bold">
                    Nurse Dashboard
                </h3>

            </div>

            <div class="col-md-4 text-end">

                <h5>
                    Welcome,
                    {{ auth()->user()->username }}
                </h5>

            </div>

        </div>


        {{-- SUMMARY CARDS --}}
        <div class="row">

            {{-- TOTAL PATIENTS --}}
            <div class="col-md-3 mb-4">

                <div class="card shadow border-0">

                    <div class="card-body text-center">

                        <div class="mb-2">

                            <i class="fa fa-users fa-2x text-primary"></i>

                        </div>

                        <h2>{{ $totalPatients }}</h2>

                        <small class="text-muted">

                            Registered Patients

                        </small>

                    </div>

                </div>

            </div>


            {{-- TODAY VISITS --}}
            <div class="col-md-3 mb-4">

                <div class="card shadow border-0">

                    <div class="card-body text-center">

                        <div class="mb-2">

                            <i class="fa fa-bed fa-2x text-success"></i>

                        </div>

                        <h2>{{ $todayPatients }}</h2>

                        <small class="text-muted">

                            Today Visits

                        </small>

                    </div>

                </div>

            </div>


            {{-- NURSE ORDERS --}}
            <div class="col-md-3 mb-4">

                <div class="card shadow border-0">

                    <div class="card-body text-center">

                        <div class="mb-2">

                            <i class="fa fa-file-text fa-2x text-warning"></i>

                        </div>

                        <h2>{{ $nurseOrders }}</h2>

                        <small class="text-muted">

                            Assigned Orders

                        </small>

                    </div>

                </div>

            </div>


            {{-- PENDING LABS --}}
            <div class="col-md-3 mb-4">

                <div class="card shadow border-0">

                    <div class="card-body text-center">

                        <div class="mb-2">

                            <i class="fa fa-flask fa-2x text-danger"></i>

                        </div>

                        <h2>{{ $pendingLabs }}</h2>

                        <small class="text-muted">

                            Pending Labs

                        </small>

                    </div>

                </div>

            </div>

        </div>


        {{-- ACTIVITY REPORT TABLE --}}
        <div class="card shadow border-0 mb-4">

            <div class="card-header bg-primary text-white">

                <h4 class="mb-0">

                    Nurse Activity Summary

                </h4>

            </div>

            <div class="card-body">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">

                    <tr>

                        <th>#</th>
                        <th>Activity</th>
                        <th>Total</th>
                        <th>Status</th>

                    </tr>

                    </thead>

                    <tbody>

                    <tr>

                        <td>1</td>

                        <td>Total Registered Patients</td>

                        <td>{{ $totalPatients }}</td>

                        <td>

                            <span class="badge bg-success">

                                Active

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <td>2</td>

                        <td>Today Patient Visits</td>

                        <td>{{ $todayPatients }}</td>

                        <td>

                            <span class="badge bg-info">

                                Today

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <td>3</td>

                        <td>Assigned Nursing Orders</td>

                        <td>{{ $nurseOrders }}</td>

                        <td>

                            <span class="badge bg-warning text-dark">

                                Working

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <td>4</td>

                        <td>Pending Lab Requests</td>

                        <td>{{ $pendingLabs }}</td>

                        <td>

                            <span class="badge bg-danger">

                                Pending

                            </span>

                        </td>

                    </tr>

                    </tbody>

                </table>

            </div>

        </div>


        {{-- RECENT PATIENTS --}}
        <div class="card shadow border-0">

            <div class="card-header bg-dark text-white">

                <h4 class="mb-0">

                    Recent Registered Patients

                </h4>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-striped">

                        <thead class="table-secondary">

                        <tr>

                            <th>#</th>
                            <th>Patient Code</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Phone</th>

                        </tr>

                        </thead>

                        <tbody>

                        @foreach($recentPatients as $patient)

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                <td>

                                    {{ $patient->patient_code }}

                                </td>

                                <td>

                                    {{ $patient->first_name }}
                                    {{ $patient->middle_name }} {{ $patient->last_name }}

                                </td>

                                <td>

                                    {{ $patient->gender }}

                                </td>

                                <td>

                                    {{ $patient->phone }}

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-layout>
