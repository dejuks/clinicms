<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow rounded-4">

            <!-- HEADER -->
            <div class="card-header bg-white border-0 py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h4 class="fw-bold mb-1">
                            💰 Laboratory Orders
                        </h4>

                        <small class="text-muted">
                            Doctor laboratory payment requests
                        </small>

                    </div>

                    <span class="badge bg-primary px-3 py-2">

                        {{ $orders->total() }} Orders

                    </span>

                </div>

            </div>


            <!-- PAID / UNPAID SUMMARY -->
            <div class="px-3 pb-2">
                <div class="row">
                    @foreach($summary as $key => $s)
                        <div class="col-md-4 mb-3">
                            <div class="border rounded-3 p-3 h-100 {{ $key === 'all' ? 'bg-light' : '' }}">
                                <div class="fw-bold mb-2">{{ $s['label'] }}</div>

                                <div class="d-flex justify-content-between">
                                    <span class="text-success">
                                        <i class="fa fa-check-circle"></i> Paid
                                        <small class="text-muted">({{ number_format($s['paid_n']) }})</small>
                                    </span>
                                    <strong class="text-success">{{ number_format($s['paid'], 2) }} ETB</strong>
                                </div>

                                <div class="d-flex justify-content-between mt-1">
                                    <a href="{{ route('cashier.lab.index', ['status' => 'pending']) }}" class="text-warning text-decoration-none">
                                        <i class="fa fa-clock-o"></i> Unpaid
                                        <small class="text-muted">({{ number_format($s['unpaid_n']) }})</small>
                                    </a>
                                    <strong class="text-warning">{{ number_format($s['unpaid'], 2) }} ETB</strong>
                                </div>

                                @isset($s['cancel'])
                                    <div class="d-flex justify-content-between mt-1">
                                        <a href="{{ route('cashier.lab.index', ['status' => 'cancelled']) }}" class="text-secondary text-decoration-none">
                                            <i class="fa fa-ban"></i> Cancelled
                                            <small class="text-muted">({{ number_format($s['cancel_n']) }})</small>
                                        </a>
                                        <span class="text-secondary">{{ number_format($s['cancel'], 2) }} ETB</span>
                                    </div>
                                @endisset

                                <div class="d-flex justify-content-between border-top mt-2 pt-2">
                                    <span>Total requested</span>
                                    <strong>{{ number_format($s['paid'] + $s['unpaid'], 2) }} ETB</strong>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- FILTER -->

            <div class="card-body border-bottom">

                <form method="GET"
                      action="{{ route('cashier.lab.index') }}">

                    <div class="row">

                        <!-- SEARCH -->

                        <div class="col-md-4">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search patient..."
                                value="{{ request('search') }}"
                            >

                        </div>


                        <!-- STATUS -->

                        <div class="col-md-3">

                            <select
                                name="status"
                                class="form-control"
                            >

                                <option value="">
                                    All Status
                                </option>

                                <option value="pending"
                                    {{ request('status') == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="paid"
                                    {{ request('status') == 'paid' ? 'selected' : '' }}>
                                    Paid
                                </option>

                                <option value="completed"
                                    {{ request('status') == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                            </select>

                        </div>


                        <!-- BUTTON -->

                        <div class="col-md-2">

                            <button class="btn btn-primary w-100">

                                Search

                            </button>

                        </div>


                        <!-- RESET -->

                        <div class="col-md-2">

                            <a href="{{ route('cashier.lab.index') }}"
                               class="btn btn-secondary w-100">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>


            <!-- TABLE -->

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle table-bordered"
                    >

                        <thead class="table-light">

                        <tr>

                            <th>#</th>
                            <th>Patient</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Doctor</th>
                            <th>Requested Tests</th>
                            <th>Total Cost</th>
                            <th>Status</th>
                            <th class="text-center">
                                Action
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <!-- SERIAL -->

                                <td>

                                    {{
                                      ($orders->currentPage() - 1)
                                      * $orders->perPage()
                                      + $loop->iteration
                                    }}

                                </td>


                                <!-- PATIENT -->

                                <td>

                                    <div class="fw-semibold">

                                        {{ $order->patient->first_name }}
                                        {{ $order->patient->middle_name }} {{ $order->patient->last_name }}

                                    </div>

                                    <small class="text-muted">

                                        Card:
                                        {{ $order->patient->patient_code }}

                                    </small>

                                </td>
                                <td>{{ $order->patient->age ?? '-' }}</td>
                                <td>{{ $order->patient->gender ?? '-' }}</td>


                                <!-- DOCTOR -->

                                <td>

                                    Dr.
                                    {{ $order->doctor->first_name }}

                                </td>


                                <!-- TESTS -->

                                <td>

                                    <div
                                        class="d-flex flex-wrap gap-1"
                                    >

                                        @foreach($order->items as $item)

                                            <span
                                                class="badge bg-light text-dark border"
                                            >

                                                {{ $item->labTest->name }}

                                            </span>

                                        @endforeach

                                    </div>

                                </td>


                                <!-- COST -->

                                <td>

                                    <span
                                        class="fw-bold text-success"
                                    >

                                        {{ number_format($order->total_cost,2) }}

                                        ETB

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    @if($order->status=='pending')

                                        <span
                                            class="badge bg-warning text-dark"
                                        >
                                            Pending
                                        </span>

                                    @elseif($order->status=='paid')

                                        <span
                                            class="badge bg-success"
                                        >
                                            Paid
                                        </span>

                                    @else

                                        <span
                                            class="badge bg-secondary"
                                        >
                                            Completed
                                        </span>

                                    @endif

                                </td>


                                <!-- ACTION -->

                                <td class="text-center">

                                    @if($order->status=='pending')

                                        <form
                                            method="POST"
                                            action="{{ route('cashier.lab.pay',$order->id) }}"
                                        >

                                            @csrf

                                            <button
                                                class="btn btn-success btn-sm"
                                            >

                                                💵 Collect Payment

                                            </button>

                                        </form>


                                    @elseif($order->status=='paid')

                                        <a
                                            href="{{ route('cashier.lab.receipt',$order->id) }}"
                                            class="btn btn-primary btn-sm"
                                        >

                                            🧾 Receipt

                                        </a>

                                    @else

                                        <button
                                            class="btn btn-light btn-sm"
                                            disabled
                                        >

                                            Completed

                                        </button>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center py-4">

                                    No laboratory orders found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                @if($orders->hasPages())

                    <div
                        class="d-flex justify-content-between mt-3"
                    >

                        <small class="text-muted">

                            Showing

                            {{ $orders->firstItem() }}

                            to

                            {{ $orders->lastItem() }}

                            of

                            {{ $orders->total() }}

                            records

                        </small>

                        <div>

                            {{ $orders->links('pagination::bootstrap-5') }}

                        </div>

                    </div>

                @endif


            </div>

        </div>

    </div>

</x-layout>
