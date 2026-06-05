{{-- resources/views/doctor/patients/index.blade.php --}}

<x-layout>

    <div class="container-fluid mt-3">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>

                <h4 class="mb-0">
                    👨‍⚕️ Doctor Module
                </h4>

                <small class="text-muted">
                    Patient diagnosis & treatment
                </small>

            </div>

        </div>

        <!-- TABLE -->
        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                        <tr>

                            <th>Patient</th>
                            <th>Code</th>
                            <th>Latest Symptoms</th>
                            <th>Status</th>
                            <th width="180">Actions</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($patients as $patient)

                            @php
                                $latest = $patient->records->last();
                            @endphp

                            <tr>

                                <td>

                                    <div class="fw-semibold">
                                        {{ $patient->first_name }}
                                        {{ $patient->last_name }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $patient->gender }}
                                    </small>

                                </td>

                                <td>
                                    {{ $patient->patient_code }}
                                </td>

                                <td>

                                    {{ \Illuminate\Support\Str::limit($latest->symptoms, 40) }}

                                </td>

                                <td>

                                    @if($latest->diagnosis)

                                        <span class="badge bg-success">
                                            Diagnosed
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Waiting Diagnosis
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a href="{{ route('doctor.history', $patient->id) }}"
                                           class="btn btn-sm btn-primary">

                                            <i class="fa fa-folder-open"></i>

                                        </a>
                                        <!-- LAB REQUEST -->
                                        <a href="{{ route('doctor.lab.create', $patient->id) }}"
                                           class="btn btn-sm btn-success"
                                           title="Lab Request">

                                            <i class="fa fa-flask"></i>

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center py-5 text-muted">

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

</x-layout>
