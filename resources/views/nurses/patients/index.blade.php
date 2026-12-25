<x-layout>

    <div class="container-fluid mt-3">

        <!-- SEARCH -->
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

                            <select name="gender" class="form-control">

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

                                <i class="fa fa-filter"></i> Filter

                            </button>

                        </div>

                        <div class="col-md-2">

                            <a href="{{ route('nurse.patients') }}"
                               class="btn btn-light border w-100">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        <!-- TABLE -->
        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0 table-bordered">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>
                            <th>Patient</th>
                            <th>Code</th>
                            <th>Gender</th>
                            <th>Phone</th>
                            <th>Queue Status</th>
                            <th>Last Assessment</th>
                            <th width="240">Actions</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($patients as $p)

                            @php

                                $latestRecord = $p->records
                                    ->sortByDesc('created_at')
                                    ->first();

                                $activation = $p->latestActivation;

                            @endphp

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                <!-- PATIENT -->
                                <td>

                                    <div>

                                        <div class="fw-bold">

                                            {{ $p->first_name }}
                                            {{ $p->middle_name }}
                                            {{ $p->last_name }}

                                        </div>

                                        <small class="text-muted">

                                            Registered:
                                            {{ $p->created_at->format('d M Y') }}

                                        </small>

                                    </div>

                                </td>

                                <!-- CODE -->
                                <td>

                                    <span class="badge bg-light text-dark border">

                                        {{ $p->patient_code }}

                                    </span>

                                </td>

                                <!-- GENDER -->
                                <td>

                                    @if($p->gender == 'Male')

                                        <span class="badge bg-primary">

                                            Male

                                        </span>

                                    @else

                                        <span class="badge bg-danger">

                                            Female

                                        </span>

                                    @endif

                                </td>

                                <!-- PHONE -->
                                <td>

                                    {{ $p->phone }}

                                </td>

                                <!-- QUEUE STATUS -->
                                <td>

                                    {{-- ACTIVATED + WAITING --}}
                                    @if($activation && $activation->status == 'waiting')

                                        <span class="badge bg-primary">

                                            Queue #{{ $p->today_queue_number ?? $activation->queue_number ?? '-' }}
                                            @if($p->arrived_at)
                                                <small class="d-block">{{ \Carbon\Carbon::parse($p->arrived_at, config('app.timezone'))->timezone('Africa/Addis_Ababa')->format('H:i') }}</small>
                                            @endif

                                        </span>

                                        {{-- ALREADY ASSESSED --}}
                                    @elseif($latestRecord)

                                        <span class="badge bg-success">

                                            Assessed

                                        </span>

                                        {{-- NORMAL WAITING --}}
                                    @else

                                        <span class="badge bg-warning text-dark">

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
                                                {{ $latestRecord->user?->username ?? 'Nurse' }}

                                            </small>

                                        </div>

                                    @else

                                        <span class="text-muted">

                                            No assessment

                                        </span>

                                    @endif

                                </td>

                                <!-- ACTION -->
                                <td>

                                    <div class="d-flex gap-1">

                                        <!-- VIEW HISTORY -->
                                        <a href="{{ route('patient.records.index',$p->id) }}"
                                           class="btn btn-sm btn-light border">

                                            <i class="fa fa-folder-open"></i>

                                        </a>

                                        <!-- CHAT ABOUT THIS PATIENT -->
                                        <a href="{{ route('chat.index', ['new' => 1, 'patients' => [$p->id]]) }}"
                                           class="btn btn-sm btn-outline-primary" title="Chat with doctor / lab about this patient">
                                            <i class="fa fa-comments"></i>
                                        </a>

                                        <!-- ASSESSMENT -->
                                        <a href="{{ route('nurse.assessment.create',$p->id) }}"
                                           class="btn btn-sm btn-primary">

                                            <i class="fa fa-stethoscope"></i>

                                        </a>

                                        <!-- SEND TO DOCTOR -->
                                        <form action="{{ route('nurse.sendToDoctor',$p->id) }}"
                                              method="POST">

                                            @csrf

                                            <button class="btn btn-sm btn-success">

                                                <i class="fa fa-share"></i>

                                            </button>

                                        </form>

                                        <!-- COLLAPSE -->
                                        @if($latestRecord)

                                            <button class="btn btn-sm btn-dark"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#record{{ $p->id }}">

                                                <i class="fa fa-chevron-down"></i>

                                            </button>

                                        @endif

                                    </div>

                                </td>

                            </tr>


                            {{-- COLLAPSE --}}
                            @if($latestRecord)

                                <tr>

                                    <td colspan="8" class="p-0 border-0">

                                        <div class="collapse"
                                             id="record{{ $p->id }}">

                                            <div class="bg-light p-4">

                                                <div class="row">

                                                    <div class="col-md-3">

                                                        <strong>Temperature</strong>

                                                        <br>

                                                        {{ $latestRecord->temperature ?? '-' }}

                                                    </div>

                                                    <div class="col-md-3">

                                                        <strong>Blood Pressure</strong>

                                                        <br>

                                                        {{ $latestRecord->blood_pressure ?? '-' }}

                                                    </div>

                                                    <div class="col-md-2">

                                                        <strong>Pulse</strong>

                                                        <br>

                                                        {{ $latestRecord->pulse ?? '-' }}

                                                    </div>

                                                    <div class="col-md-2">

                                                        <strong>Oxygen</strong>

                                                        <br>

                                                        {{ $latestRecord->oxygen_saturation ?? '-' }}

                                                    </div>

                                                    <div class="col-md-12 mt-3">

                                                        <strong>Symptoms</strong>

                                                        <p>

                                                            {{ $latestRecord->symptoms ?? 'No symptoms' }}

                                                        </p>

                                                    </div>

                                                    <div class="col-md-12">

                                                        <strong>Notes</strong>

                                                        <p>

                                                            {{ $latestRecord->notes ?? 'No notes' }}

                                                        </p>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                </tr>

                            @endif

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="text-center py-5">

                                    No Patients Found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <!-- PAGINATION -->
        <div class="mt-3">

            {{ $patients->withQueryString()->links('pagination::bootstrap-5') }}

        </div>

    </div>

</x-layout>
