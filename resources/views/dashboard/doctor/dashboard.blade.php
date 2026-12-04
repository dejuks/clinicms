<x-layout>

    <div class="content">

        <!-- HEADER -->
        <div class="row mb-4">

            <div class="col-sm-8">

                <h3 class="page-title fw-bold">
                    Doctor Dashboard
                </h3>

            </div>

            <div class="col-sm-4 text-end">

                <h5>
                    Welcome,
                    {{ auth()->user()->username }}
                </h5>

            </div>

        </div>


        <!-- DASHBOARD CARDS -->

        <div class="row">

            <!-- TOTAL PATIENTS -->
            <div class="col-md-4 mb-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg1">

                        <i class="fa fa-users"></i>

                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $totalPatients }}</h3>

                        <span class="widget-title1">

                            Total Patients

                        </span>

                    </div>

                </div>

            </div>


            <!-- MY ENCOUNTERS -->
            <div class="col-md-4 mb-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg2">

                        <i class="fa fa-user-md"></i>

                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $myEncounters }}</h3>

                        <span class="widget-title2">

                            My Encounters

                        </span>

                    </div>

                </div>

            </div>


            <!-- TODAY APPOINTMENTS -->
            <div class="col-md-4 mb-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg3">

                        <i class="fa fa-calendar"></i>

                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $todayAppointments }}</h3>

                        <span class="widget-title3">

                            Today Appointments

                        </span>

                    </div>

                </div>

            </div>


            <!-- PENDING LABS -->
            <div class="col-md-4 mb-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg4">

                        <i class="fa fa-flask"></i>

                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $pendingLabs }}</h3>

                        <span class="widget-title4">

                            Pending Labs

                        </span>

                    </div>

                </div>

            </div>


            <!-- COMPLETED LABS -->
            <div class="col-md-4 mb-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg5">

                        <i class="fa fa-check-circle"></i>

                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $completedLabs }}</h3>

                        <span class="widget-title5">

                            Completed Labs

                        </span>

                    </div>

                </div>

            </div>


            <!-- ORDERS -->
            <div class="col-md-4 mb-4">

                <div class="dash-widget">

                    <span class="dash-widget-bg6">

                        <i class="fa fa-file-text"></i>

                    </span>

                    <div class="dash-widget-info text-right">

                        <h3>{{ $orders }}</h3>

                        <span class="widget-title6">

                            Orders Written

                        </span>

                    </div>

                </div>

            </div>

        </div>
        <div class="row mt-4">

            <div class="col-md-12">

                <div class="card shadow border-0">

                    <div class="card-header bg-primary text-white">

                        <h4 class="mb-0">

                            Recent Registered Patients

                        </h4>

                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead class="table-light">

                            <tr>

                                <th>#</th>

                                <th>Card No</th>

                                <th>Patient Name</th>

                                <th>Gender</th>

                                <th>Age</th>

                                <th>Registered Date</th>

                                <th>Action</th>

                            </tr>

                            </thead>

                            <tbody>

                            @forelse($recentPatients as $patient)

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
                                        <small class="text-muted d-block">{{ optional($patient)->patient_code }}{{ optional($patient)->phone ? ' · ' . optional($patient)->phone : '' }}</small>

                                    </td>

                                    <td>

                                        {{ $patient->gender }}

                                    </td>

                                    <td>

                                        {{ $patient->age }}

                                    </td>

                                    <td>

                                        {{ $patient->created_at->format('d M Y') }}

                                    </td>

                                    <td>

                                        <a
                                            href="{{ route('doctor.history', $patient->id) }}"
                                            class="btn btn-sm btn-primary"
                                        >

                                            View

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7" class="text-center text-muted">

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


        <!-- SUMMARY TABLE -->

        <div class="row">

            <div class="col-md-12">

                <div class="card shadow">

                    <div class="card-header">

                        <h4>
                            Doctor Activity Summary
                        </h4>

                    </div>

                    <div class="card-body">

                        <table class="table table-bordered">

                            <thead class="table-primary">

                            <tr>

                                <th>Module</th>
                                <th>Total</th>

                            </tr>

                            </thead>

                            <tbody>

                            <tr>

                                <td>Total Patients</td>

                                <td>{{ $totalPatients }}</td>

                            </tr>

                            <tr>

                                <td>My Encounters</td>

                                <td>{{ $myEncounters }}</td>

                            </tr>

                            <tr>

                                <td>Pending Lab Requests</td>

                                <td>{{ $pendingLabs }}</td>

                            </tr>

                            <tr>

                                <td>Completed Lab Results</td>

                                <td>{{ $completedLabs }}</td>

                            </tr>

                            <tr>

                                <td>Orders Written</td>

                                <td>{{ $orders }}</td>

                            </tr>

                            <tr>

                                <td>Today Appointments</td>

                                <td>{{ $todayAppointments }}</td>

                            </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>


        <!-- OPTIONAL CHART PLACEHOLDER -->

        <div class="row mt-4">

            <div class="col-md-6">

                <div class="card">

                    <div class="card-body">

                        <h4>Patient Progress</h4>

                        <canvas id="linegraph"></canvas>

                    </div>

                </div>

            </div>


            <div class="col-md-6">

                <div class="card">

                    <div class="card-body">

                        <h4>Treatment Statistics</h4>

                        <canvas id="bargraph"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
