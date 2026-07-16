<x-layout>

    <div class="container-fluid py-4">

        {{-- HEADER CARD --}}
        <div class="card border-0 shadow-lg rounded-4 mb-4 overflow-hidden">

            <div class="card-body bg-primary text-white p-4">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h2 class="fw-bold mb-1">

                            {{ $patient->first_name }}
                            {{ $patient->middle_name }}
                            {{ $patient->last_name }}

                        </h2>
                    <div class="opacity-75">

                            Phone No:
                            {{ $patient->phone }}

                        </div>
                        <div class="opacity-75">

                            Age :
                            {{ $patient->age }}

                        </div>
                        <div class="opacity-75">

                            Age :
                            {{ $patient->gender }}

                        </div>
                        <div class="opacity-75">

                            Card No:
                            {{ $patient->patient_code }}

                        </div>
                        

                    </div>

                    <div class="d-flex gap-2">

                        <div class="d-flex gap-2">

                            <a href="{{ route('doctor.encounter.create', $patient->id) }}" class="btn btn-light">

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
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#history">

                    📋 History
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#exam">

                    🩺 Examination
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#orders">

                    📝 Orders
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#labs">

                    🧪 Lab Requests
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#results">

                    📊 Results
                </button>
            </li>

            <li class="nav-item">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#diagnosis">

                    👨‍⚕️ Diagnosis
                </button>
            </li>

        </ul>


        <div class="tab-content">

            {{-- HISTORY TAB --}}

            <div class="tab-pane fade show active" id="history">

                <div class="card shadow rounded-4 border-0">

                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="bi bi-clock-history text-primary"></i>
                            Patient History
                        </h5>
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>Date</th>
                                    <th>Temperature</th>
                                    <th>BP</th>
                                    <th>Pulse</th>
                                    <th>Symptoms</th>
                                    <th width="120">Action</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($patientRecords as $record)
                                    <tr>

                                        <td>{{ $record->created_at->format('d M Y h:i A') }}</td>

                                        <td>{{ $record->temperature }}</td>

                                        <td>{{ $record->blood_pressure }}</td>

                                        <td>{{ $record->pulse }}</td>

                                        <td>{{ $record->symptoms }}</td>

                                        <td>

                                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                                data-bs-target="#editRecord{{ $record->id }}">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </button>

                                        </td>

                                    </tr>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editRecord{{ $record->id }}" tabindex="-1">

                                        <div class="modal-dialog modal-lg">

                                            <form action="{{ route('doctor.patient-records.update', $record->id) }}"
                                                method="POST">

                                                @csrf
                                                @method('PUT')

                                                <div class="modal-content">

                                                    <div class="modal-header">

                                                        <h5 class="modal-title">
                                                            Edit Patient History
                                                        </h5>

                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>

                                                    </div>

                                                    <div class="modal-body">

                                                        <div class="row">

                                                            <div class="col-md-4 mb-3">
                                                                <label>Temperature</label>
                                                                <input type="text" name="temperature"
                                                                    class="form-control"
                                                                    value="{{ $record->temperature }}">
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Blood Pressure</label>
                                                                <input type="text" name="blood_pressure"
                                                                    class="form-control"
                                                                    value="{{ $record->blood_pressure }}">
                                                            </div>

                                                            <div class="col-md-4 mb-3">
                                                                <label>Pulse</label>
                                                                <input type="text" name="pulse"
                                                                    class="form-control" value="{{ $record->pulse }}">
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Respiratory Rate</label>
                                                                <input type="text" name="respiratory_rate"
                                                                    class="form-control"
                                                                    value="{{ $record->respiratory_rate }}">
                                                            </div>

                                                            <div class="col-md-6 mb-3">
                                                                <label>Oxygen Saturation</label>
                                                                <input type="text" name="oxygen_saturation"
                                                                    class="form-control"
                                                                    value="{{ $record->oxygen_saturation }}">
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label>Symptoms</label>
                                                                <textarea name="symptoms" class="form-control" rows="3">{{ $record->symptoms }}</textarea>
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label>Diagnosis</label>
                                                                <textarea name="diagnosis" class="form-control" rows="3">{{ $record->diagnosis }}</textarea>
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label>Treatment</label>
                                                                <textarea name="treatment" class="form-control" rows="3">{{ $record->treatment }}</textarea>
                                                            </div>

                                                            <div class="col-md-12 mb-3">
                                                                <label>Clinical Notes</label>
                                                                <textarea name="notes" class="form-control" rows="4">{{ $record->notes }}</textarea>
                                                            </div>

                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">

                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            Cancel
                                                        </button>

                                                        <button class="btn btn-primary">
                                                            <i class="bi bi-check-circle"></i>
                                                            Update Record
                                                        </button>

                                                    </div>

                                                </div>

                                            </form>

                                        </div>

                                    </div>

                                @empty

                                    <tr>

                                        <td colspan="6" class="text-center text-muted">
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

            <div class="tab-pane fade" id="exam">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                        <h5 class="mb-0">
                            <i class="bi bi-clipboard2-pulse"></i>
                            Physical Examination
                        </h5>
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show">
                                <strong>Please fix the following errors:</strong>

                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                    </div>

                    <div class="card-body table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th>Date</th>
                                    <th>General</th>
                                    <th>Cardiovascular</th>
                                    <th>Respiratory</th>
                                    <th>Allergies</th>
                                    <th width="120">Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($records as $encounter)
                                    <tr>

                                        <td>

                                            {{ \Carbon\Carbon::parse($encounter->visit_date)->format('d M Y') }}

                                        </td>

                                        <td>

                                            {{ optional($encounter->history)->history_notes }}

                                        </td>

                                        <td>

                                            {{ optional($encounter->history)->cardiovascular_system }}

                                        </td>

                                        <td>

                                            {{ optional($encounter->history)->respiratory_system }}

                                        </td>

                                        <td>

                                            {{ optional($encounter->history)->allergies }}

                                        </td>

                                        <td>

                                            @if ($encounter->history)
                                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editHistory{{ $encounter->history->id }}">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit

                                                </button>
                                            @endif

                                        </td>

                                    </tr>

                                    @if ($encounter->history)
                                        <div class="modal fade" id="editHistory{{ $encounter->history->id }}"
                                            tabindex="-1">

                                            <div class="modal-dialog modal-xl modal-dialog-scrollable">

                                                <form method="POST"
                                                    action="{{ route('doctor.history.update', $encounter->history->id) }}">

                                                    @csrf
                                                    @method('PUT')

                                                    <div class="modal-content">

                                                        <div class="modal-header bg-primary text-white">

                                                            <h5 class="modal-title">

                                                                Edit Physical Examination

                                                            </h5>

                                                            <button type="button" class="btn-close btn-close-white"
                                                                data-bs-dismiss="modal"></button>

                                                        </div>

                                                        <div class="modal-body">

                                                            <div class="row">

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        General Examination

                                                                    </label>

                                                                    <textarea name="history_notes" class="form-control" rows="3">{{ $encounter->history->history_notes }}</textarea>

                                                                </div>

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        Cardiovascular System

                                                                    </label>

                                                                    <textarea name="cardiovascular_system" class="form-control" rows="3">{{ $encounter->history->cardiovascular_system }}</textarea>

                                                                </div>

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        Respiratory System

                                                                    </label>

                                                                    <textarea name="respiratory_system" class="form-control" rows="3">{{ $encounter->history->respiratory_system }}</textarea>

                                                                </div>

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        Allergies

                                                                    </label>

                                                                    <textarea name="allergies" class="form-control" rows="3">{{ $encounter->history->allergies }}</textarea>

                                                                </div>

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        Gastrointestinal System

                                                                    </label>

                                                                    <textarea name="gastrointestinal_system" class="form-control" rows="3">{{ $encounter->history->gastrointestinal_system }}</textarea>

                                                                </div>

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        Nervous System

                                                                    </label>

                                                                    <textarea name="nervous_system" class="form-control" rows="3">{{ $encounter->history->nervous_system }}</textarea>

                                                                </div>

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        Musculoskeletal System

                                                                    </label>

                                                                    <textarea name="musculoskeletal_system" class="form-control" rows="3">{{ $encounter->history->musculoskeletal_system }}</textarea>

                                                                </div>

                                                                <div class="col-md-6 mb-3">

                                                                    <label class="form-label">

                                                                        Genitourinary System

                                                                    </label>

                                                                    <textarea name="genitourinary_system" class="form-control" rows="3">{{ $encounter->history->genitourinary_system }}</textarea>

                                                                </div>

                                                                <div class="col-md-12 mb-3">

                                                                    <label class="form-label">

                                                                        Assessment

                                                                    </label>

                                                                    <textarea name="assessment" class="form-control" rows="4">{{ $encounter->history->assessment }}</textarea>

                                                                </div>

                                                                <div class="col-md-12 mb-3">

                                                                    <label class="form-label">

                                                                        Plan

                                                                    </label>

                                                                    <textarea name="plan" class="form-control" rows="4">{{ $encounter->history->plan }}</textarea>

                                                                </div>

                                                            </div>

                                                        </div>

                                                        <div class="modal-footer">

                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">

                                                                Cancel

                                                            </button>

                                                            <button class="btn btn-primary">

                                                                <i class="bi bi-check-circle"></i>

                                                                Update Examination

                                                            </button>

                                                        </div>

                                                    </div>

                                                </form>

                                            </div>

                                        </div>
                                    @endif

                                @empty

                                    <tr>

                                        <td colspan="6" class="text-center text-muted">

                                            No examination records found.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            {{-- ORDERS TAB --}}

            <div class="tab-pane fade" id="orders">

                @foreach ($records as $encounter)
                    <div class="card shadow border-0 mb-4">

                        <div class="card-header bg-warning d-flex justify-content-between align-items-center">

                            <div>

                                <strong>
                                    Encounter #{{ $encounter->id }}
                                </strong>

                                <br>

                                <small>
                                    {{ $encounter->visit_date }}
                                </small>

                            </div>

                            <a href="{{ route('doctor.orders.create', $encounter->id) }}"
                                class="btn btn-dark btn-sm">

                                <i class="fa fa-plus"></i>
                                Create Order

                            </a>

                        </div>

                        <div class="card-body">

                            @if ($encounter->orderSheets->count())
                                <div class="table-responsive">

                                    <table class="table table-bordered table-hover align-middle">

                                        <thead class="table-warning">

                                            <tr>

                                                <th>#</th>

                                                <th>Order Date</th>

                                                <th>Doctor</th>

                                                <th>Nurse</th>

                                                <th>Order Details</th>

                                                <th>Amount</th>

                                                <th>Paid</th>

                                                <th>Balance</th>

                                                <th>Payment Status</th>

                                                <th>Status</th>

                                                <th>Created</th>

                                                <th width="180">
                                                    Actions
                                                </th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach ($encounter->orderSheets as $order)
                                                <tr>

                                                    <td>
                                                        {{ $loop->iteration }}
                                                    </td>

                                                    <td>
                                                        {{ $order->order_date }}
                                                    </td>

                                                    <td>

                                                        {{ optional($order->doctor)->first_name }}
                                                        {{ optional($order->doctor)->last_name }}

                                                    </td>

                                                    <td>

                                                        {{ optional($order->nurse)->first_name }}
                                                        {{ optional($order->nurse)->last_name }}

                                                    </td>

                                                    <td>

                                                        {!! nl2br(e(\Illuminate\Support\Str::limit($order->order_text, 100))) !!}

                                                    </td>

                                                    <td>

                                                        {{ number_format($order->amount ?? 0, 2) }}
                                                        ETB

                                                    </td>

                                                    <td>

                                                        {{ number_format($order->paid_amount ?? 0, 2) }}
                                                        ETB

                                                    </td>

                                                    <td>

                                                        {{ number_format($order->balance ?? 0, 2) }}
                                                        ETB

                                                    </td>

                                                    <td>

                                                        @if ($order->payment_status == 'paid')
                                                            <span class="badge bg-success">
                                                                Paid
                                                            </span>
                                                        @elseif($order->payment_status == 'partial')
                                                            <span class="badge bg-warning text-dark">
                                                                Partial
                                                            </span>
                                                        @else
                                                            <span class="badge bg-info">
                                                                Unpaid
                                                            </span>
                                                        @endif

                                                    </td>

                                                    <td>

                                                        @if ($order->status == 'completed')
                                                            <span class="badge bg-success">
                                                                Completed
                                                            </span>
                                                        @elseif($order->status == 'assigned')
                                                            <span class="badge bg-info">
                                                                Assigned
                                                            </span>
                                                        @elseif($order->status == 'in_progress')
                                                            <span class="badge bg-primary">
                                                                In Progress
                                                            </span>
                                                        @elseif($order->status == 'cancelled')
                                                            <span class="badge bg-danger">
                                                                Cancelled
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">
                                                                Pending
                                                            </span>
                                                        @endif

                                                    </td>

                                                    <td>

                                                        {{ $order->created_at->format('d M Y') }}

                                                    </td>

                                                    <td>

                                                        <div class="btn-group">

                                                            <a href="{{ route('doctor.orders.edit', $order->id) }}"
                                                                class="btn btn-warning btn-sm">

                                                                <i class="fa fa-edit"></i>

                                                            </a>

                                                            <form
                                                                action="{{ route('doctor.orders.destroy', $order->id) }}"
                                                                method="POST">

                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit" class="btn btn-danger btn-sm"
                                                                    onclick="return confirm('Delete this order?')">

                                                                    <i class="fa fa-trash"></i>

                                                                </button>

                                                            </form>

                                                        </div>

                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>
                            @else
                                <div class="alert alert-warning mb-0">

                                    No Orders Found For This Encounter.

                                </div>
                            @endif

                        </div>

                    </div>
                @endforeach

            </div>


            {{-- LAB REQUEST TAB --}}

            <div class="tab-pane fade" id="labs">


                @forelse($records as $encounter)


                    <div class="card shadow border-0 mb-4">


                        <div
                            class="card-header bg-info text-white 
                d-flex justify-content-between align-items-center">


                            <div>

                                <strong>
                                    <i class="fa fa-flask"></i>
                                    Encounter #{{ $encounter->id }}
                                </strong>

                            </div>



                            @if ($encounter->labRequests->count() == 0)
                                <a href="{{ route('doctor.lab.create', $encounter->id) }}"
                                    class="btn btn-light btn-sm">

                                    🧪 Create Lab Request

                                </a>
                            @else
                                <span class="badge badge-info">

                                    {{ $encounter->labRequests->count() }}
                                    Request(s)

                                </span>
                            @endif


                        </div>





                        <div class="card-body">


                            @forelse($encounter->labRequests as $lab)
                                <div class="card border mb-3">


                                    <div
                                        class="card-header bg-light 
                        d-flex justify-content-between">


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



                                            @if ($lab->status == 'pending')
                                                <span class="badge badge-warning">
                                                    Pending
                                                </span>
                                            @elseif($lab->status == 'processing')
                                                <span class="badge badge-info">
                                                    Processing
                                                </span>
                                            @elseif($lab->status == 'completed')
                                                <span class="badge badge-success">
                                                    Completed
                                                </span>
                                            @endif
                                            <button class="btn btn-outline-secondary btn-sm ml-2"
                                                data-toggle="collapse" data-target="#lab{{ $lab->id }}">
                                                View Details
                                            </button>
                                            @if ($lab->status == 'pending')
                                                <a href="{{ route('doctor.lab.edit', $lab->id) }}"
                                                    class="btn btn-warning btn-sm">

                                                    <i class="fa fa-edit"></i>
                                                    Edit

                                                </a>
                                            @endif




                                        </div>



                                    </div>


                                    <div id="lab{{ $lab->id }}" class="collapse">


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

                                                    {{ number_format($lab->total_cost, 2) }}

                                                    ETB


                                                </div>


                                                <div class="col-md-3">


                                                    <strong>Date:</strong>

                                                    {{ $lab->created_at->format('d M Y') }}


                                                </div>


                                            </div>





                                            <table class="table table-whitesmoke">


                                                <thead class="thead-light">


                                                    <tr>

                                                        <th>#</th>

                                                        <th>Test</th>

                                                        <th>Price</th>

                                                        <th>Status</th>

                                                    </tr>


                                                </thead>



                                                <tbody>


                                                    @foreach ($lab->items as $item)
                                                        <tr>


                                                            <td>

                                                                {{ $loop->iteration }}

                                                            </td>



                                                            <td>

                                                                {{ optional($item->labTest)->name ?? 'N/A' }}

                                                            </td>



                                                            <td>

                                                                {{ number_format($item->price, 2) }}

                                                                ETB

                                                            </td>




                                                            <td>


                                                                @if ($lab->result)
                                                                    <span class="badge badge-success">

                                                                        Result Available

                                                                    </span>
                                                                @else
                                                                    <span class="badge badge-secondary">

                                                                        Waiting Result

                                                                    </span>
                                                                @endif


                                                            </td>


                                                        </tr>
                                                    @endforeach


                                                </tbody>


                                            </table>







                                            {{-- LAB TECHNICIAN ACTION --}}


                                            @if (auth()->user()->role_id == 5)
                                                @if (!$lab->result)
                                                    <a href="{{ route('laboratory.result.create', $lab->id) }}"
                                                        class="btn btn-primary btn-sm">


                                                        <i class="fa fa-edit"></i>

                                                        Enter Result


                                                    </a>
                                                @else
                                                    <a href="{{ route('laboratory.result.show', $lab->id) }}"
                                                        class="btn btn-success btn-sm">


                                                        <i class="fa fa-eye"></i>

                                                        View Result


                                                    </a>
                                                @endif
                                            @endif







                                            {{-- DOCTOR VIEW RESULT --}}


                                            @if (auth()->user()->role_id == 3)
                                                @if ($lab->result)
                                                    <div class="alert alert-success mt-3">


                                                        <h6>

                                                            <i class="fa fa-file-medical"></i>

                                                            Laboratory Result


                                                        </h6>



                                                        {!! nl2br(e($lab->result->result)) !!}



                                                        <br>


                                                        <small>

                                                            Completed:

                                                            {{ $lab->result->created_at->format('d M Y') }}


                                                        </small>


                                                    </div>
                                                @else
                                                    <div class="alert alert-info mt-3">


                                                        Waiting laboratory result...


                                                    </div>
                                                @endif
                                            @endif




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

                        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">

                            <div>

                                <strong>

                                    Encounter #{{ $encounter->id }}

                                </strong>

                            </div>

                            @if ($encounter->labRequests->count() == 0)
                                <a href="{{ route('doctor.lab.create', $encounter->id) }}"
                                    class="btn btn-light btn-sm">

                                    🧪 Create Lab Request

                                </a>
                            @endif

                        </div>

                        <div class="card-body">

                            @php

                                $hasResults = false;

                            @endphp

                            @foreach ($encounter->labRequests as $lab)
                                @if ($lab->results->count())
                                    @php

                                        $hasResults = true;

                                    @endphp

                                    <div class="card border mb-3">

                                        <div
                                            class="card-header bg-light d-flex justify-content-between align-items-center">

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
                                                    {{ $lab->completed_at ? \Carbon\Carbon::parse($lab->completed_at)->format('d M Y h:i A') : 'Pending' }}
                                                </small>

                                            </div>

                                            <div>

                                                <span class="badge bg-success">

                                                    {{ ucfirst($lab->status) }}

                                                </span>

                                                <button class="btn btn-outline-success btn-sm ms-2"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#result{{ $lab->id }}">

                                                    View Details

                                                </button>

                                            </div>

                                        </div>

                                        <div id="result{{ $lab->id }}" class="collapse">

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

                                                        {{ number_format($lab->total_cost, 2) }}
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

                                                <table class="table table-bordered table-hover align-middle">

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

                                                        @foreach ($lab->results as $result)
                                                            <tr>

                                                                <td>

                                                                    {{ $loop->iteration }}

                                                                </td>

                                                                <td>

                                                                    {{ optional(optional($result->labRequestItem)->labTest)->name ?? 'N/A' }}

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
                            @if (!$hasResults)
                                <div class="alert alert-warning">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <span>
                                            No laboratory results available for this encounter.
                                        </span>

                                        <a href="{{ route('doctor.lab.create', $encounter->id) }}"
                                            class="btn btn-danger btn-sm">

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

            <div class="tab-pane fade" id="diagnosis">

                @foreach ($records as $record)
                    <div class="card shadow border-0 mb-3">

                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center">

                                <h5 class="mb-0">
                                    Encounter #{{ $record->id }}
                                </h5>

                                <a href="{{ route('doctor.diagnosis.create', $record->id) }}"
                                    class="btn btn-primary btn-sm">

                                    <i class="fa fa-plus"></i>
                                    Add Diagnosis

                                </a>

                            </div>

                            <hr>

                            @forelse($record->diagnoses as $dx)
                                <div class="card border-start border-4 border-primary mb-3">

                                    <div class="card-body">

                                        <div class="d-flex justify-content-between">

                                            <div>

                                                <h6 class="fw-bold text-primary">

                                                    {{ $dx->diagnosis }}

                                                </h6>

                                                <p class="mb-2">

                                                    <strong>Treatment:</strong>
                                                    {{ $dx->treatment }}

                                                </p>

                                                @if (!empty($dx->notes))
                                                    <p class="mb-0">

                                                        <strong>Notes:</strong>
                                                        {{ $dx->notes }}

                                                    </p>
                                                @endif

                                            </div>

                                            <div>

                                                <!-- Edit Button -->
                                                <button type="button" class="btn btn-warning btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editDiagnosis{{ $dx->id }}">

                                                    <i class="fa fa-edit"></i>

                                                </button>

                                                <!-- Delete Button -->
                                                <form action="{{ route('doctor.diagnosis.destroy', $dx->id) }}"
                                                    method="POST" class="d-inline">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Delete this diagnosis?')">

                                                        <i class="fa fa-trash"></i>

                                                    </button>

                                                </form>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- Edit Modal -->
                                <div class="modal fade" id="editDiagnosis{{ $dx->id }}" tabindex="-1">

                                    <div class="modal-dialog modal-lg">

                                        <form action="{{ route('doctor.diagnosis.update', $dx->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('PUT')

                                            <div class="modal-content">

                                                <div class="modal-header bg-warning">

                                                    <h5 class="modal-title">

                                                        Edit Diagnosis

                                                    </h5>

                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>

                                                </div>

                                                <div class="modal-body">

                                                    <div class="mb-3">

                                                        <label class="form-label">

                                                            Diagnosis

                                                        </label>

                                                        <input type="text" name="diagnosis" class="form-control"
                                                            value="{{ $dx->diagnosis }}" required>

                                                    </div>

                                                    <div class="mb-3">

                                                        <label class="form-label">

                                                            Treatment

                                                        </label>

                                                        <textarea name="treatment" rows="4" class="form-control" required>{{ $dx->treatment }}</textarea>

                                                    </div>

                                                    <div class="mb-3">

                                                        <label class="form-label">

                                                            Notes

                                                        </label>

                                                        <textarea name="notes" rows="3" class="form-control">{{ $dx->notes }}</textarea>

                                                    </div>

                                                </div>

                                                <div class="modal-footer">

                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">

                                                        Close

                                                    </button>

                                                    <button type="submit" class="btn btn-success">

                                                        <i class="fa fa-save"></i>
                                                        Update Diagnosis

                                                    </button>

                                                </div>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            @empty

                                <div class="text-muted">

                                    No Diagnosis Found.

                                </div>
                            @endforelse

                        </div>

                    </div>
                @endforeach

            </div>

        </div>

    </div>

</x-layout>
