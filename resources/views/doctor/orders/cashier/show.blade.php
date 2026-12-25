<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-success text-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        📋 Order Sheet Detail
                    </h4>

                    <span class="badge bg-light text-dark">
                        #{{ $order->id }}
                    </span>

                </div>

            </div>

            <div class="card-body">

                {{-- Patient Information --}}
                <div class="row mb-4">

                    <div class="col-md-6">

                        <h5 class="fw-bold">

                            👤 Patient Information

                        </h5>

                        <hr>

                        <p>

                            <strong>Name:</strong>

                            {{ $order->encounter?->patient?->first_name }}

                            {{ $order->encounter?->patient?->middle_name }} {{ $order->encounter?->patient?->last_name }}

                        </p>

                        <p>

                            <strong>Patient ID:</strong>

                            {{ $order->encounter?->patient?->id }}

                        </p>

                        <p>

                            <strong>Encounter ID:</strong>

                            {{ $order->encounter_id }}

                        </p>

                    </div>

                    <div class="col-md-6">

                        <h5 class="fw-bold">

                            👨‍⚕️ Staff Information

                        </h5>

                        <hr>

                        <p>

                            <strong>Doctor:</strong>

                            Dr.
                            {{ $order->doctor?->first_name }}
                            {{ $order->doctor?->last_name }}

                        </p>

                        <p>

                            <strong>Assigned Nurse:</strong>

                            {{ optional($order->nurse)->first_name }}
                            {{ optional($order->nurse)->last_name }}

                        </p>

                        <p>

                            <strong>Order Date:</strong>

                            {{ $order->order_date }}

                        </p>

                    </div>

                </div>

                {{-- Status Section --}}
                <div class="row mb-4">

                    <div class="col-md-6">

                        <div class="card border">

                            <div class="card-header bg-light">

                                <strong>
                                    📌 Order Status
                                </strong>

                            </div>

                            <div class="card-body">

                                <p>

                                    <strong>Status:</strong>

                                    @switch($order->status)

                                        @case('completed')
                                            <span class="badge bg-success">
                                                Completed
                                            </span>
                                            @break

                                        @case('in_progress')
                                            <span class="badge bg-info">
                                                In Progress
                                            </span>
                                            @break

                                        @case('assigned')
                                            <span class="badge bg-primary">
                                                Assigned
                                            </span>
                                            @break

                                        @case('cancelled')
                                            <span class="badge bg-danger">
                                                Cancelled
                                            </span>
                                            @break

                                        @default
                                            <span class="badge bg-warning text-dark">
                                                Pending
                                            </span>
                                    @endswitch

                                </p>

                                <p>

                                    <strong>Completed At:</strong>

                                    {{ $order->completed_at ?? 'N/A' }}

                                </p>

                                <p>

                                    <strong>Completed By:</strong>

                                    {{ optional($order->completedBy)->first_name }}
                                    {{ optional($order->completedBy)->last_name }}

                                </p>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-6">

                        {{-- Success Message --}}
                        @if(session('success'))

                            <div class="alert alert-success alert-dismissible fade show">

                                {{ session('success') }}

                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="alert">
                                </button>

                            </div>

                        @endif

                        {{-- Error Messages --}}
                        @if($errors->any())

                            <div class="alert alert-danger">

                                <strong>

                                    Please fix the following errors:

                                </strong>

                                <ul class="mb-0 mt-2">

                                    @foreach($errors->all() as $error)

                                        <li>{{ $error }}</li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif

                        @if($order->payment_status !== 'paid')

                            <div class="card border mt-4 shadow-sm">

                                <div class="card-header bg-warning">

                                    <strong>

                                        💰 Record Payment

                                    </strong>

                                </div>

                                <div class="card-body">

                                    <form
                                        method="POST"
                                        action="{{ route(
                        'orders.payment',
                        $order->id
                    ) }}"
                                    >

                                        @csrf

                                        <div class="row g-3">

                                            <div class="col-md-4">

                                                <label class="form-label">

                                                    Total Amount

                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="{{ number_format(
                                    $order->amount ?? 0,
                                    2
                                ) }}"
                                                    readonly
                                                >

                                            </div>

                                            <div class="col-md-4">

                                                <label class="form-label">

                                                    Paid Amount

                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="{{ number_format(
                                    $order->paid_amount ?? 0,
                                    2
                                ) }}"
                                                    readonly
                                                >

                                            </div>

                                            <div class="col-md-4">

                                                <label class="form-label">

                                                    Remaining Balance

                                                </label>

                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    value="{{ number_format(
                                    $order->balance ?? 0,
                                    2
                                ) }}"
                                                    readonly
                                                >

                                            </div>

                                            <div class="col-md-8">

                                                <label class="form-label">

                                                    Amount Received

                                                </label>

                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    min="0.01"
                                                    max="{{ $order->balance }}"
                                                    name="amount"
                                                    class="form-control @error('amount') is-invalid @enderror"
                                                    value="{{ old('amount') }}"
                                                    required
                                                >

                                                @error('amount')

                                                <div class="invalid-feedback">

                                                    {{ $message }}

                                                </div>

                                                @enderror

                                            </div>

                                            <div class="col-md-4 d-flex align-items-end">

                                                <button
                                                    type="submit"
                                                    class="btn btn-success w-100"
                                                >

                                                    💵 Save Payment

                                                </button>

                                            </div>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        @else

                            <div class="alert alert-success mt-4">

                                <h6 class="mb-1">

                                    ✅ Order Fully Paid

                                </h6>

                                <strong>

                                    Paid Amount:

                                    {{ number_format(
                                        $order->paid_amount,
                                        2
                                    ) }}

                                </strong>

                            </div>

                        @endif

                    </div>

                </div>

                {{-- Clinical Orders --}}
                <div class="card border">

                    <div class="card-header bg-light">

                        <h5 class="mb-0">

                            📝 Clinical Orders

                        </h5>

                    </div>

                    <div class="card-body">

                        <pre class="mb-0 border rounded p-3 bg-light">

{{ $order->order_text }}

                        </pre>

                    </div>

                </div>

            </div>


        </div>

    </div>

</x-layout>
