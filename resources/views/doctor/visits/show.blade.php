<x-layout>

    <div class="container-fluid py-4">

        {{-- HEADER --}}

        <div class="card shadow border-0 mb-4">

            <div class="card-body">

                <div
                    class="d-flex justify-content-between align-items-center">

                    <div>

                        <h3 class="fw-bold">

                            Visit Details

                        </h3>

                        <small class="text-muted">

                            Clinical Encounter Sheet

                        </small>

                    </div>

                    <a
                        href="{{ route(
                    'doctor.visits.index'
                ) }}"
                        class="btn btn-secondary"
                    >

                        Back

                    </a>

                </div>

            </div>

        </div>

        {{-- PATIENT INFO --}}

        <div class="card shadow border-0 mb-4">

            <div class="card-header">

                Patient Information

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-4">

                        <strong>Name</strong>

                        <div>

                            {{ $visit->patient?->first_name }}

                            {{ $visit->patient?->middle_name }} {{ $visit->patient?->last_name }}

                        </div>

                    </div>

                    <div class="col-md-4">

                        <strong>Doctor</strong>

                        <div>

                            Dr.
                            {{ $visit->doctor?->first_name }}

                        </div>

                    </div>

                    <div class="col-md-4">

                        <strong>Date</strong>

                        <div>

                            {{ $visit->visit_date }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- VISIT DETAILS --}}

        <div class="card shadow border-0 mb-4">

            <div class="card-header">

                Clinical Information

            </div>

            <div class="card-body">

                <div class="mb-3">

                    <strong>Chief Complaint</strong>

                    <p>

                        {{ $visit->chief_complaint }}

                    </p>

                </div>

                <div>

                    <strong>Clinical Note</strong>

                    <p>

                        {{ $visit->clinical_note }}

                    </p>

                </div>

            </div>

        </div>

        {{-- HISTORY --}}

        @if($visit->history)

            <div class="card shadow border-0 mb-4">

                <div class="card-header">

                    Medical History

                </div>

                <div class="card-body">

                    <p>

                        <strong>Present Illness:</strong>

                        {{ $visit->history
                            ->history_present_illness }}

                    </p>

                    <p>

                        <strong>Past History:</strong>

                        {{ $visit->history
                            ->past_medical_history }}

                    </p>

                    <p>

                        <strong>Drug History:</strong>

                        {{ $visit->history
                            ->drug_history }}

                    </p>

                </div>

            </div>

        @endif

        {{-- EXAMINATION --}}

        @if($visit->examination)

            <div class="card shadow border-0 mb-4">

                <div class="card-header">

                    Physical Examination

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-3">

                            Temp:

                            {{ $visit->examination
                                ->temperature }}

                        </div>

                        <div class="col-md-3">

                            Pulse:

                            {{ $visit->examination
                                ->pulse }}

                        </div>

                        <div class="col-md-3">

                            RR:

                            {{ $visit->examination
                                ->respiration }}

                        </div>

                        <div class="col-md-3">

                            BP:

                            {{ $visit->examination
                                ->blood_pressure }}

                        </div>

                    </div>

                </div>

            </div>

        @endif

        {{-- DIAGNOSIS --}}

        <div class="card shadow border-0 mb-4">

            <div class="card-header">

                Diagnoses

            </div>

            <div class="card-body">

                @forelse($visit->diagnoses as $diag)

                    <span
                        class="badge bg-danger me-2"
                    >

                    {{ $diag->diagnosis }}

                    ({{ $diag->type }})

                </span>

                @empty

                    <p>

                        No diagnosis.

                    </p>

                @endforelse

            </div>

        </div>

        {{-- LAB REQUESTS --}}

        <div class="card shadow border-0">

            <div class="card-header">

                Laboratory Orders

            </div>

            <div class="card-body">

                @forelse(
                    $visit->labRequests
                    as $request
                )

                    <div class="mb-4">

                        <h6>

                            Request #

                            {{ $request->id }}

                        </h6>

                        <hr>

                        @foreach(
                            $request->items
                            as $item
                        )

                            <div>

                                •

                                {{ $item
                                    ->labTest
                                    ->name }}

                            </div>

                        @endforeach

                    </div>

                @empty

                    <p>

                        No laboratory request.

                    </p>

                @endforelse

            </div>

        </div>

    </div>

</x-layout>
