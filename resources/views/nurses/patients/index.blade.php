<x-layout>

    <div class="container-fluid mt-3">

        <!-- ========================= -->
        <!-- SEARCH + FILTER -->
        <!-- ========================= -->
        <div class="card border-0 shadow-sm mb-3">

            <div class="card-body">

                <form method="GET">

                    <div class="row g-2 align-items-center">

                        <div class="col-md-5">

                            <div class="input-group">

                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fa fa-search text-muted"></i>
                                </span>

                                <input type="text"
                                       name="search"
                                       value="{{ request('search') }}"
                                       class="form-control border-start-0"
                                       placeholder="Search patient by name, code or phone">

                            </div>

                        </div>

                        <div class="col-md-3">

                            <select name="gender" class="form-select">

                                <option value="">All Gender</option>

                                <option value="Male"
                                    {{ request('gender') == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>

                                <option value="Female"
                                    {{ request('gender') == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>

                            </select>

                        </div>

                        <div class="col-md-2">

                            <button class="btn btn-primary w-100">
                                <i class="fa fa-filter me-1"></i> Filter
                            </button>

                        </div>

                        <div class="col-md-2">

                            <a href="{{ route('nurse.patients') }}"
                               class="btn btn-light border w-100">

                                <i class="fa fa-refresh me-1"></i> Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>

        <!-- ========================= -->
        <!-- PATIENT TABLE -->
        <!-- ========================= -->
        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                        <tr>
                            <th>#</th>
                            <th class="ps-3">Patient</th>
                            <th>Code</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Last Assessment</th>
                            <th class="text-center" style="width:240px;">
                                Actions
                            </th>
                        </tr>

                        </thead>

                        <tbody>

                        @forelse($patients as $p)

                            @php
                                $latestRecord = $p->records->sortByDesc('created_at')->first();
                            @endphp

                                <!-- ========================= -->
                            <!-- MAIN ROW -->
                            <!-- ========================= -->
                            <tr>

                                <td>{{$loop->iteration}}</td>
                                <!-- PATIENT -->
                                <td class="ps-3">

                                    <div class="d-flex align-items-center">



                                        <div>

                                            <div class="fw-bold">
                                                {{ $p->first_name }} {{ $p->last_name }}
                                            </div>

                                            <small class="text-muted">
                                                Registered:
                                                {{ $p->created_at->format('d M Y') }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                <!-- CODE -->
                                <td>

                                    <span class="badge bg-light text-dark border px-3 py-2">
                                        {{ $p->patient_code }}
                                    </span>

                                </td>

                                <!-- GENDER -->
                                <td>

                                    @if($p->gender == 'Male')

                                        <span class="badge bg-primary-subtle text-primary border px-3 py-2">
                                            <i class="fa fa-male me-1"></i> Male
                                        </span>

                                    @else

                                        <span class="badge bg-danger-subtle text-danger border px-3 py-2">
                                            <i class="fa fa-female me-1"></i> Female
                                        </span>

                                    @endif

                                </td>

                                <!-- PHONE -->
                                <td>

                                    <div class="fw-semibold">
                                        {{ $p->phone ?? '-' }}
                                    </div>

                                </td>

                                <!-- STATUS -->
                                <td>

                                    @if($latestRecord)

                                        <span class="badge bg-success px-3 py-2">
                                            <i class="fa fa-check-circle me-1"></i>
                                            Assessed
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            <i class="fa fa-clock-o me-1"></i>
                                            Waiting
                                        </span>

                                    @endif

                                </td>

                                <!-- LAST ASSESSMENT -->
                                <td>

                                    @if($latestRecord)

                                        <div class="small">

                                            <div class="fw-semibold">
                                                {{ $latestRecord->created_at->diffForHumans() }}
                                            </div>

                                            <small class="text-muted">
                                                By:
                                                {{ $latestRecord->user->username ?? 'Nurse' }}
                                            </small>

                                        </div>

                                    @else

                                        <span class="text-muted small">
                                            No assessment
                                        </span>

                                    @endif

                                </td>

                                <!-- ACTIONS -->
                                <td>

                                    <div class="d-flex justify-content-center gap-1">

                                        <!-- COLLAPSE -->
                                        @if($latestRecord)

                                            <button class="btn btn-sm btn-outline-dark"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#recordCollapse{{ $p->id }}"
                                                    aria-expanded="false">

                                                <i class="fa fa-chevron-down"></i>

                                            </button>

                                        @endif

                                        <!-- HISTORY -->
                                        <a href="{{ route('patient.records.index', $p->id) }}"
                                           class="btn btn-sm btn-light border">

                                            <i class="fa fa-folder-open"></i>

                                        </a>

                                        <!-- ASSESSMENT -->
                                        <a href="{{ route('nurse.assessment.create', $p->id) }}"
                                           class="btn btn-sm btn-primary">

                                            <i class="fa fa-stethoscope"></i>

                                        </a>

                                        <!-- SEND -->
                                        <form action="{{ route('nurse.sendToDoctor', $p->id) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf

                                            <button type="submit"
                                                    class="btn btn-sm btn-success">

                                                <i class="fa fa-share"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                            <!-- ========================= -->
                            <!-- COLLAPSIBLE RECORD -->
                            <!-- ========================= -->
                            @if($latestRecord)

                                <tr>

                                    <td colspan="7" class="p-0 border-0">

                                        <div class="collapse"
                                             id="recordCollapse{{ $p->id }}">

                                            <div class="bg-light p-4">

                                                <div class="row g-3">

                                                    <!-- Temperature -->
                                                    <div class="col-md-2">

                                                        <div class="card border-0 shadow-sm h-100">

                                                            <div class="card-body text-center">

                                                                <div class="fs-3 mb-2">🌡</div>

                                                                <small class="text-muted d-block">
                                                                    Temperature
                                                                </small>

                                                                <div class="fw-bold">
                                                                    {{ $latestRecord->temperature ?? '-' }}
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <!-- Blood Pressure -->
                                                    <div class="col-md-2">

                                                        <div class="card border-0 shadow-sm h-100">

                                                            <div class="card-body text-center">

                                                                <div class="fs-3 mb-2">❤️</div>

                                                                <small class="text-muted d-block">
                                                                    Blood Pressure
                                                                </small>

                                                                <div class="fw-bold">
                                                                    {{ $latestRecord->blood_pressure ?? '-' }}
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <!-- Pulse -->
                                                    <div class="col-md-2">

                                                        <div class="card border-0 shadow-sm h-100">

                                                            <div class="card-body text-center">

                                                                <div class="fs-3 mb-2">💓</div>

                                                                <small class="text-muted d-block">
                                                                    Pulse
                                                                </small>

                                                                <div class="fw-bold">
                                                                    {{ $latestRecord->pulse ?? '-' }}
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <!-- Oxygen -->
                                                    <div class="col-md-2">

                                                        <div class="card border-0 shadow-sm h-100">

                                                            <div class="card-body text-center">

                                                                <div class="fs-3 mb-2">🫁</div>

                                                                <small class="text-muted d-block">
                                                                    Oxygen
                                                                </small>

                                                                <div class="fw-bold">
                                                                    {{ $latestRecord->oxygen_saturation ?? '-' }}
                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <!-- Symptoms -->
                                                    <div class="col-md-4">

                                                        <div class="card border-0 shadow-sm h-100">

                                                            <div class="card-body">

                                                                <div class="fw-bold mb-2">
                                                                    🤒 Symptoms
                                                                </div>

                                                                <p class="text-muted mb-0">
                                                                    {{ $latestRecord->symptoms ?? 'No symptoms added.' }}
                                                                </p>

                                                            </div>

                                                        </div>

                                                    </div>

                                                    <!-- Notes -->
                                                    <div class="col-md-12">

                                                        <div class="card border-0 shadow-sm">

                                                            <div class="card-body">

                                                                <div class="fw-bold mb-2">
                                                                    📝 Clinical Notes
                                                                </div>

                                                                <p class="text-muted mb-0">
                                                                    {{ $latestRecord->notes ?? 'No notes added.' }}
                                                                </p>

                                                            </div>

                                                        </div>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                </tr>

                            @endif

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-5">

                                    <div class="py-5">

                                        <i class="fa fa-users fa-3x text-muted mb-3"></i>

                                        <h5 class="text-muted">
                                            No Patients Found
                                        </h5>

                                        <small class="text-muted">
                                            No patients available for nurse assessment.
                                        </small>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <!-- ========================= -->
        <!-- PAGINATION -->
        <!-- ========================= -->
        <div class="mt-3">

            {{ $patients->withQueryString()->links('pagination::bootstrap-5') }}

        </div>

    </div>
</x-layout>
