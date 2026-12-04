<x-layout>

    <div class="content">

        {{-- HEADER --}}
        <div class="row mb-4">

            <div class="col-md-12">

                <div class="card shadow border-0">

                    <div class="card-body bg-primary text-white">

                        <h2 class="mb-1">

                            Doctor Activity Report

                        </h2>

                        <small>

                            Welcome Dr. {{ auth()->user()->username }}

                            | Date: {{ now()->format('d M Y') }}

                        </small>

                    </div>

                </div>

            </div>

        </div>


        {{-- CLINICAL PERFORMANCE REPORT --}}

        <div class="card shadow border-0 mb-4">

            <div class="card-header bg-success text-white">

                <h4 class="mb-0">

                    Clinical Performance Summary

                </h4>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover text-center align-middle">

                    <thead class="table-dark">

                    <tr>

                        <th>#</th>
                        <th>Clinical Activity</th>
                        <th>Total Count</th>
                        <th>Status</th>

                    </tr>

                    </thead>

                    <tbody>

                    <tr>

                        <td>1</td>

                        <td>Total Registered Patients</td>

                        <td>

                            <span class="badge bg-primary px-3 py-2">

                                {{ $totalPatients ?? 0 }}

                            </span>

                        </td>

                        <td>Active</td>

                    </tr>

                    <tr>

                        <td>2</td>

                        <td>Today Visits</td>

                        <td>

                            <span class="badge bg-info px-3 py-2">

                                {{ $todayVisits ?? 0 }}

                            </span>

                        </td>

                        <td>Scheduled</td>

                    </tr>

                    <tr>

                        <td>3</td>

                        <td>Total Consultations</td>

                        <td>

                            <span class="badge bg-warning px-3 py-2">

                                {{ $myEncounters ?? 0 }}

                            </span>

                        </td>

                        <td>Ongoing</td>

                    </tr>

                    <tr>

                        <td>4</td>

                        <td>Pending Laboratory Requests</td>

                        <td>

                            <span class="badge bg-danger px-3 py-2">

                                {{ $pendingLabs ?? 0 }}

                            </span>

                        </td>

                        <td>Waiting</td>

                    </tr>

                    <tr>

                        <td>5</td>

                        <td>Completed Lab Results</td>

                        <td>

                            <span class="badge bg-success px-3 py-2">

                                {{ $completedLabs ?? 0 }}

                            </span>

                        </td>

                        <td>Finished</td>

                    </tr>

                    <tr>

                        <td>6</td>

                        <td>Orders / Prescriptions Written</td>

                        <td>

                            <span class="badge bg-secondary px-3 py-2">

                                {{ $orders ?? 0 }}

                            </span>

                        </td>

                        <td>Recorded</td>

                    </tr>

                    </tbody>

                </table>

            </div>

        </div>


        {{-- RECENT PATIENTS REPORT --}}

        <div class="card shadow border-0 mb-4">

            <div class="card-header bg-dark text-white">

                <h4 class="mb-0">

                    Recent Patient Registration Report

                </h4>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-primary">

                    <tr>

                        <th>#</th>
                        <th>Patient ID</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Age</th>
                        <th>Registered Date</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($recentPatients ?? [] as $patient)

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

                                {{ $patient->age }}

                            </td>

                            <td>

                                {{ $patient->created_at->format('d M Y') }}

                            </td>

                            <td>

                                <a
                                    href="{{ route('doctor.history',$patient->id) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >

                                    Open Record

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center text-muted">

                                No recent patients found

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- LAB REQUEST REPORT --}}

        <div class="card shadow border-0">

            <div class="card-header bg-danger text-white">

                <h4>

                    Pending Laboratory Report

                </h4>

            </div>

            <div class="card-body table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-danger">

                    <tr>

                        <th>#</th>
                        <th>Lab Request ID</th>
                        <th>Patient Name</th>
                        <th>Total Cost</th>
                        <th>Status</th>

                    </tr>

                    </thead>

                    <tbody>

                    @forelse($recentLabs ?? [] as $lab)

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                LAB-{{ $lab->id }}

                            </td>

                            <td>

                                {{ optional($lab->patient)->first_name }}
                                {{ optional($lab->patient)->middle_name }} {{ optional($lab->patient)->last_name }}

                            </td>

                            <td>

                                {{ number_format($lab->total_cost,2) }}

                                ETB

                            </td>

                            <td>

                                <span class="badge bg-warning">

                                    {{ ucfirst($lab->status) }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5"
                                class="text-center text-muted">

                                No pending laboratory requests

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-layout>
