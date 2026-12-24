<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-1">💰 Medication Orders</h4>
                        <small class="text-muted">Doctor medication payment requests</small>
                    </div>
                    <span class="badge bg-primary px-3 py-2">{{ $orders->total() }} Orders</span>
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('cashier.medication.index') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control"
                                   placeholder="Search patient..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="dispensed" {{ request('status') == 'dispensed' ? 'selected' : '' }}>Dispensed</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">Search</button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('cashier.medication.index') }}" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Medicines</th>
                                <th>Total Cost</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>{{ ($orders->currentPage() - 1) * $orders->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $order->patient?->first_name }} {{ $order->patient?->middle_name }} {{ $order->patient?->last_name }}
                                        </div>
                                        <small class="text-muted">Card: {{ $order->patient?->patient_code }}</small>
                                    </td>
                                    <td>Dr. {{ optional($order->doctor)->first_name ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($order->items as $item)
                                                <span class="badge bg-light text-dark border">
                                                    {{ optional($item->medicine)->medicine_name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-success">{{ number_format($order->total_cost, 2) }} ETB</span></td>
                                    <td>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($order->status == 'paid')
                                            <span class="badge bg-info text-dark">Paid</span>
                                        @elseif($order->status == 'dispensed')
                                            <span class="badge bg-success">Dispensed</span>
                                        @else
                                            <span class="badge bg-danger">Cancelled</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($order->status == 'pending')
                                            <form method="POST" action="{{ route('cashier.medication.pay', $order->id) }}" class="d-inline">
                                                @csrf
                                                <button class="btn btn-sm btn-success" onclick="return confirm('Confirm payment collected?')">
                                                    Collect Payment
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('cashier.medication.receipt', $order->id) }}" class="btn btn-sm btn-info">
                                                Receipt
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No medication orders found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <div class="card-footer">
                {{ $orders->links() }}
            </div>

        </div>

    </div>

</x-layout>
