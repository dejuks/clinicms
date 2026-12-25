<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-1">💊 Pharmacy - Medication Orders</h4>
                        <small class="text-muted">Paid orders ready for dispensing</small>
                    </div>
                    <span class="badge bg-primary px-3 py-2">{{ $orders->total() }} Orders</span>
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('pharmacy.medication.index') }}">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control"
                                   placeholder="Search patient..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid (pending dispense)</option>
                                <option value="dispensed" {{ request('status') == 'dispensed' ? 'selected' : '' }}>Dispensed</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100">Search</button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('pharmacy.medication.index') }}" class="btn btn-secondary w-100">Reset</a>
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
                                                    {{ optional($item->medicine)->medicine_name }} x{{ $item->quantity }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-success">{{ number_format($order->total_cost, 2) }} ETB</span></td>
                                    <td>
                                        @if($order->status == 'paid')
                                            <span class="badge bg-info text-dark">Paid - Ready</span>
                                        @else
                                            <span class="badge bg-success">Dispensed</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('pharmacy.medication.show', $order->id) }}" class="btn btn-sm btn-info">
                                            View
                                        </a>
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
