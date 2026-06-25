
<x-layout>

    <div class="container-fluid py-4">

        {{-- HEADER CARD --}}
        <div class="card border-0 shadow-lg rounded-4 mb-4 overflow-hidden">

            <div class="card-body bg-primary text-white p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h2 class="fw-bold mb-1">

                            {{ $patient->first_name }}
                            {{ $patient->last_name }}

                        </h2>

                        <div class="opacity-75">

                            Card No:
                            {{ $patient->patient_code }}

                        </div>

                    </div>

                    <div class="d-flex gap-2">

                        <div class="d-flex gap-2">

                            <a
                                href="{{ route(
            'doctor.encounter.create',
            $patient->id
        ) }}"
                                class="btn btn-light"
                            >

                                ➕ New Encounter

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- NAVIGATION TABS --}}

        <ul class="nav nav-pills nav-fill mb-4 shadow-sm p-2 rounded-4 bg-white">

            <li class="nav-item">
                <button class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#history">

                    📋 History
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#exam">

                    🩺 Examination
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#orders">

                    📝 Orders
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#labs">

                    🧪 Lab Requests
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#results">

                    📊 Results
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#diagnosis">

                    👨‍⚕️ Diagnosis
                </button>
            </li>

        </ul>


        <div class="tab-content">

            {{-- HISTORY TAB --}}

            <div class="tab-pane fade show active"
                 id="history">

                <div class="card shadow rounded-4 border-0">

                    <div class="card-body table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                            <tr>

                                <th>Date</th>
                                <th>Temperature</th>
                                <th>BP</th>
                                <th>Pulse</th>
                                <th>Symptoms</th>

                            </tr>

                            </thead>

                            <tbody>

                            @forelse($patientRecords as $record)

                                <tr>

                                    <td>
                                        {{ $record->created_at->format('d M Y h:i A') }}
                                    </td>

                                    <td>
                                        {{ $record->temperature }}
                                    </td>

                                    <td>
                                        {{ $record->blood_pressure }}
                                    </td>

                                    <td>
                                        {{ $record->pulse }}
                                    </td>

                                    <td>
                                        {{ $record->symptoms }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5"
                                        class="text-center text-muted">

                                        No Patient Records Found

                                    </td>

                                </tr>

                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            {{-- EXAM TAB --}}

            <div class="tab-pane fade"
                 id="exam">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-body table-responsive">

                        <table class="table table-bordered">

                            <thead class="table-primary">

                            <tr>

                                <th>Date</th>
                                <th>General</th>
                                <th>Cardiovascular</th>
                                <th>Respiratory</th>
                                <th>Allergies</th>

                            </tr>

                            </thead>

                            <tbody>

                            @foreach($records as $encounter)

                                <tr>

                                    <td>

                                        {{ $encounter->visit_date }}

                                    </td>

                                    <td>

                                        {{ optional(
                                        $encounter->history
                                        )->history_notes }}

                                    </td>

                                    <td>

                                        {{ optional(
                                        $encounter->history
                                        )->cardiovascular_system }}

                                    </td>

                                    <td>

                                        {{ optional(
                                        $encounter->history
                                        )->respiratory_system }}

                                    </td>

                                    <td>

                                        {{ optional(
                                        $encounter->history
                                        )->allergies }}

                                    </td>

                                </tr>

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            {{-- ORDERS TAB --}}

            <div class="tab-pane fade"
                 id="orders">

                @foreach($records as $encounter)

                    <div class="card mb-4 shadow border-0">

                        <div class="card-header bg-warning d-flex justify-content-between">

                            <strong>

                                Encounter #{{ $encounter->id }}

                            </strong>

                            <a href="{{ route('doctor.orders.create',$encounter->id) }}"
                                class="btn btn-dark btn-sm"
                            >

                                Create Order

                            </a>

                        </div>

                        <div class="card-body">

                            @forelse(
                                $encounter->orderSheets
                                as $order
                            )

                                <pre>

{{ $order->order_text }}

            </pre>

                            @empty

                                <div class="text-muted">

                                    No Orders.

                                </div>

                            @endforelse

                        </div>

                    </div>

                @endforeach

            </div>


            {{-- LAB REQUEST TAB --}}

            <div class="tab-pane fade" id="labs">

                @forelse($records as $encounter)

                    <div class="card shadow border-0 mb-4">

                        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">

                            <div>

                                <strong>

                                    Encounter #{{ $encounter->id }}

                                </strong>

                            </div>

                            @if($encounter->labRequests->count() == 0)

                                <a
                                    href="{{ route('doctor.lab.create',$encounter->id) }}"
                                    class="btn btn-light btn-sm"
                                >

                                    🧪 Create Lab Request

                                </a>

                            @else

                                <span class="badge bg-success">

                        {{ $encounter->labRequests->count() }}
                        Request(s)

                    </span>

                            @endif

                        </div>

                        <div class="card-body">

                            @forelse($encounter->labRequests as $lab)

                                <div class="card border mb-3">

                                    <div
                                        class="card-header bg-light d-flex justify-content-between align-items-center"
                                    >

                                        <div>

                                            <strong>

                                                Lab Request #{{ $lab->id }}

                                            </strong>

                                            <br>

                                            <small class="text-muted">

                                                Requested:
                                                {{ $lab->created_at->format('d M Y h:i A') }}

                                            </small>

                                        </div>

                                        <div>

                                <span class="badge bg-primary">

                                    {{ ucfirst($lab->status) }}

                                </span>

                                            <button
                                                class="btn btn-outline-secondary btn-sm ms-2"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#lab{{ $lab->id }}"
                                            >

                                                View Details

                                            </button>

                                        </div>

                                    </div>

                                    <div
                                        id="lab{{ $lab->id }}"
                                        class="collapse"
                                    >

                                        <div class="card-body">

                                            <div class="row mb-3">

                                                <div class="col-md-3">

                                                    <strong>ID:</strong>

                                                    {{ $lab->id }}

                                                </div>

                                                <div class="col-md-3">

                                                    <strong>Status:</strong>

                                                    {{ ucfirst($lab->status) }}

                                                </div>

                                                <div class="col-md-3">

                                                    <strong>Total:</strong>

                                                    {{ number_format($lab->total_cost,2) }}
                                                    ETB

                                                </div>

                                                <div class="col-md-3">

                                                    <strong>Date:</strong>

                                                    {{ $lab->created_at->format('d M Y') }}

                                                </div>

                                            </div>

                                            <table class="table table-bordered">

                                                <thead>

                                                <tr>

                                                    <th>#</th>
                                                    <th>Test</th>
                                                    <th>Price</th>

                                                </tr>

                                                </thead>

                                                <tbody>

                                                @foreach($lab->items as $item)

                                                    <tr>

                                                        <td>

                                                            {{ $loop->iteration }}

                                                        </td>

                                                        <td>

                                                            {{
                                                                optional(
                                                                    $item->labTest
                                                                )->name ?? 'N/A'
                                                            }}

                                                        </td>

                                                        <td>

                                                            {{
                                                                number_format(
                                                                    $item->price,
                                                                    2
                                                                )
                                                            }}
                                                            ETB

                                                        </td>

                                                    </tr>

                                                @endforeach

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>

                                </div>

                            @empty

                                <div class="alert alert-warning">

                                    No laboratory request found for this encounter.

                                </div>

                            @endforelse

                        </div>

                    </div>

                @empty

                    <div class="alert alert-warning">

                        No encounters found.

                    </div>

                @endforelse

            </div>

            {{-- LAB RESULTS TAB --}}

            <div class="tab-pane fade" id="results">

                @forelse($records as $encounter)

                    <div class="card shadow border-0 rounded-4 mb-4">

                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">

                            <div>

                                <strong>

                                    Encounter #{{ $encounter->id }}

                                </strong>

                            </div>

                            @if($encounter->labRequests->count() == 0)

                                <a
                                    href="{{ route('doctor.lab.create',$encounter->id) }}"
                                    class="btn btn-light btn-sm"
                                >

                                    🧪 Create Lab Request

                                </a>

                            @endif

                        </div>

                        <div class="card-body">

                            @php

                                $hasResults = false;

                            @endphp

                            @foreach($encounter->labRequests as $lab)

                                @if($lab->results->count())

                                    @php

                                        $hasResults = true;

                                    @endphp

                                    <div class="card border mb-3">

                                        <div
                                            class="card-header bg-light d-flex justify-content-between align-items-center"
                                        >

                                            <div>

                                                <div>

                                                    <strong>

                                                        Lab Result #{{ $lab->id }}

                                                    </strong>

                                                </div>

                                                <small class="text-muted">

                                                    Requested:
                                                    {{ $lab->created_at->format('d M Y h:i A') }}

                                                </small>

                                                <br>

                                                <small class="text-muted">
                                                    Completed:
                                                    {{ $lab->completed_at
                                                        ? \Carbon\Carbon::parse($lab->completed_at)->format('d M Y h:i A')
                                                        : 'Pending'
                                                    }}
                                                </small>

                                            </div>

                                            <div>

                                    <span class="badge bg-success">

                                        {{ ucfirst($lab->status) }}

                                    </span>

                                                <button
                                                    class="btn btn-outline-success btn-sm ms-2"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#result{{ $lab->id }}"
                                                >

                                                    View Details

                                                </button>

                                            </div>

                                        </div>

                                        <div
                                            id="result{{ $lab->id }}"
                                            class="collapse"
                                        >

                                            <div class="card-body">

                                                <div class="row mb-3">

                                                    <div class="col-md-3">

                                                        <strong>

                                                            Request ID:

                                                        </strong>

                                                        {{ $lab->id }}

                                                    </div>

                                                    <div class="col-md-3">

                                                        <strong>

                                                            Total Cost:

                                                        </strong>

                                                        {{ number_format($lab->total_cost,2) }}
                                                        ETB

                                                    </div>

                                                    <div class="col-md-3">

                                                        <strong>

                                                            Tests:

                                                        </strong>

                                                        {{ $lab->items->count() }}

                                                    </div>

                                                    <div class="col-md-3">

                                                        <strong>

                                                            Status:

                                                        </strong>

                                                        {{ ucfirst($lab->status) }}

                                                    </div>

                                                </div>

                                                <table
                                                    class="table table-bordered table-hover align-middle"
                                                >

                                                    <thead class="table-success">

                                                    <tr>

                                                        <th>#</th>
                                                        <th>Test</th>
                                                        <th>Result</th>
                                                        <th>Unit</th>
                                                        <th>Reference Range</th>
                                                        <th>Remarks</th>

                                                    </tr>

                                                    </thead>

                                                    <tbody>

                                                    @foreach($lab->results as $result)

                                                        <tr>

                                                            <td>

                                                                {{ $loop->iteration }}

                                                            </td>

                                                            <td>

                                                                {{
                                                                    optional(
                                                                        optional(
                                                                            $result->labRequestItem
                                                                        )->labTest
                                                                    )->name
                                                                    ?? 'N/A'
                                                                }}

                                                            </td>

                                                            <td>

                                                    <span class="fw-bold text-primary">

                                                        {{ $result->result }}

                                                    </span>

                                                            </td>

                                                            <td>

                                                                {{ $result->unit }}

                                                            </td>

                                                            <td>

                                                                {{ $result->reference_range }}

                                                            </td>

                                                            <td>

                                                                {{ $result->remarks }}

                                                            </td>

                                                        </tr>

                                                    @endforeach

                                                    </tbody>

                                                </table>

                                            </div>

                                        </div>

                                    </div>

                                @endif

                            @endforeach

                            @if(!$hasResults)

                                <div class="alert alert-warning">

                                    <div class="d-flex justify-content-between align-items-center">

                            <span>

                                No laboratory results available for this encounter.

                            </span>

                                        <a
                                            href="{{ route('doctor.lab.create',$encounter->id) }}"
                                            class="btn btn-danger btn-sm"
                                        >

                                            🧪 Create Lab Request

                                        </a>

                                    </div>

                                </div>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="alert alert-warning">

                        No encounters found.

                    </div>

                @endforelse

            </div>


            {{-- DIAGNOSIS TAB --}}

            <div class="tab-pane fade"
                 id="diagnosis">

                @foreach($records as $record)

                    <div class="card shadow border-0 mb-3">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <h5>

                                    Encounter #{{ $record->id }}

                                </h5>

                                <a
                                    href="{{ route(
                                'doctor.diagnosis.create',
                                $record->id
                                ) }}"
                                    class="btn btn-primary btn-sm"
                                >

                                    Add Diagnosis

                                </a>

                            </div>

                            <hr>

                            @forelse(
                            $record->diagnoses
                            as $dx
                            )

                                <div
                                    class="alert alert-light border-start border-4 border-primary"
                                >

                                    <h6>

                                        {{ $dx->diagnosis }}

                                    </h6>

                                    <p>

                                        <strong>Treatment:</strong>

                                        {{ $dx->treatment }}

                                    </p>

                                </div>

                            @empty

                                <div class="text-muted">

                                    No Diagnosis.

                                </div>

                            @endforelse

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>

</x-layout>

