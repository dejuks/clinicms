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


        <!-- SEARCH -->

        <div class="card border-0 shadow-sm mb-3">

            <div class="card-body">

                <form method="GET"
                      action="{{ route('doctor.patients') }}">

                    <div class="row g-2">

                        <div class="col-md-4">

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search patient name, code..."
                                   value="{{ request('search') }}">

                        </div>


                        <div class="col-md-3">

                            <select name="gender"
                                    class="form-control">

                                <option value="">
                                    All Gender
                                </option>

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

                                <i class="fa fa-search"></i>

                                Search

                            </button>

                        </div>


                        <div class="col-md-2">

                            <a href="{{ route('doctor.patients') }}"
                               class="btn btn-secondary w-100">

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
 <th>Age</th>

    <th>Sex</th>
                            <th>Card No.</th>

                            <th>Phone</th>

                            <th>Address</th>

                            <th>Previous visit</th>

                            <th>Latest Symptoms</th>

                            <th>Status</th>

                            <th width="180">

                                Actions

                            </th>

                        </tr>

                        </thead>


                        <tbody>

                        @forelse($patients as $patient)

                            @php

                                // latest patient record
                                $latestRecord =
                                    $patient->records
                                        ->sortBy(fn ($r) => sprintf('%s-%012d', $r->created_at, $r->id))
                                        ->last();

                                // latest encounter
                                $latestEncounter =
                                    $patient->encounters
                                        ->sortBy(fn ($e) => sprintf('%s-%012d', $e->created_at, $e->id))
                                        ->last();

                                // latest diagnosis
                                $latestDiagnosis = null;

                                if($latestEncounter){

                                    $latestDiagnosis =
                                        $latestEncounter
                                        ->diagnoses
                                        ->sortBy(fn ($d) => sprintf('%s-%012d', $d->created_at, $d->id))
                                        ->last();

                                }

                                // Patient with a visit today: the status follows the queue rule -
                                // "Diagnosed" only when a diagnosis was written AFTER they arrived today
                                // (in any encounter); otherwise "Waiting Diagnosis".
                                $waitingToday = $patient->arrived_at && $patient->is_waiting;

                                if ($patient->arrived_at) {
                                    $arrived = \Carbon\Carbon::parse($patient->arrived_at);

                                    if ($waitingToday) {
                                        $latestDiagnosis = null;
                                    } elseif (! $latestDiagnosis || $latestDiagnosis->created_at->lt($arrived)) {
                                        $latestDiagnosis = $patient->encounters
                                            ->flatMap->diagnoses
                                            ->filter(fn ($d) => $d->created_at->gte($arrived))
                                            ->sortBy(fn ($d) => sprintf('%s-%012d', $d->created_at, $d->id))
                                            ->last();
                                    }

                                    if ($latestRecord && $latestRecord->created_at->lt($arrived)) {
                                        $latestRecord = null;
                                    }
                                }

                            @endphp


                            <tr>

                                <!-- PATIENT -->
                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>

                                    <div class="fw-semibold">

                                        {{ $patient->first_name }}

                                        {{ $patient->middle_name }}
                                        {{ $patient->last_name }}

                                    </div>

                                    @if($patient->arrived_at)
                                        <small class="text-muted">
                                            @if($patient->today_queue_number)
                                                Queue #{{ $patient->today_queue_number }} &middot;
                                            @endif
                                            arrived {{ \Carbon\Carbon::parse($patient->arrived_at, config('app.timezone'))->timezone('Africa/Addis_Ababa')->format('H:i') }}
                                        </small>
                                    @endif

                                    

                                </td>
                                <td>
{{ $patient->age }}

</td>
                                

<td>
    <badge class="text-muted">

                                        {{ $patient->gender }}

                                    </small>
</td>
                                <!-- CARD NO. -->

                                <td>

                                    {{ $patient->patient_code }}

                                </td>

                                <!-- PHONE (tap to call on a phone) -->

                                <td style="white-space: nowrap;">

                                    @if($patient->phone)
                                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $patient->phone) }}">
                                            <i class="fa fa-phone"></i> {{ $patient->phone }}
                                        </a>
                                    @else
                                        -
                                    @endif

                                </td>

                                <!-- ADDRESS -->

                                <td>

                                    {{ $patient->address ? \Illuminate\Support\Str::limit($patient->address, 30) : '-' }}

                                </td>

                                <!-- PREVIOUS VISIT (before today) -->

                                <td style="white-space: nowrap;">

                                    @php
                                        $todayStart = now('Africa/Addis_Ababa')->startOfDay()->setTimezone(config('app.timezone', 'UTC'));
                                        $previousVisit = $patient->encounters
                                            ->filter(fn ($e) => $e->created_at && $e->created_at->lt($todayStart))
                                            ->max('created_at');
                                    @endphp

                                    {{ $previousVisit ? $previousVisit->timezone('Africa/Addis_Ababa')->format('d M Y') : 'First visit' }}

                                </td>


                                <!-- SYMPTOMS -->

                                <td>

                                    {{ $latestRecord
                                        ? \Illuminate\Support\Str::limit(
                                            $latestRecord->symptoms,
                                            40
                                          )
                                        : '-'
                                    }}

                                </td>


                                <!-- STATUS -->

                                <td>

                                    @if($latestDiagnosis)

                                        <span class="badge bg-success">

                                            Diagnosed

                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">

                                            Waiting Diagnosis

                                        </span>

                                    @endif

                                </td>


                                <!-- ACTIONS -->

                                <td>

                                    <div class="d-flex gap-1">

                                        <!-- History -->

                                        <a href="{{ route('doctor.history', $patient->id) }}"
                                           class="btn btn-sm btn-primary">

                                            <i class="fa fa-folder-open"></i>

                                        </a>

                                        <!-- Chat about this patient -->
                                        <a href="{{ route('chat.index', ['new' => 1, 'patients' => [$patient->id]]) }}"
                                           class="btn btn-sm btn-outline-primary" title="Chat with nurse / lab about this patient">
                                            <i class="fa fa-comments"></i>
                                        </a>


                                        <!-- Lab -->

{{--                                        <a href="{{ route('doctor.lab.create', $patient->id) }}"--}}
{{--                                           class="btn btn-sm btn-success"--}}
{{--                                           title="Lab Request">--}}

{{--                                            <i class="fa fa-flask"></i>--}}

{{--                                        </a>--}}

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="11"
                                    class="text-center py-5 text-muted">

                                    No patients found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>
                <div class="card-footer d-flex justify-content-between align-items-center">

                    <small class="text-muted">

                        Showing

                        {{ $patients->firstItem() }}

                        to

                        {{ $patients->lastItem() }}

                        of

                        {{ $patients->total() }}

                        patients

                    </small>

                    {{ $patients->links() }}

                </div>
            </div>

        </div>

    </div>

</x-layout>
