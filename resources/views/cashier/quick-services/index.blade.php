<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-1">🧾 Quick / Counter Services</h4>
                        <small class="text-muted">Sales made without a patient card or doctor visit</small>
                    </div>
                    <a href="{{ route('cashier.quick-services.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> New Sale
                    </a>
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('cashier.quick-services.index') }}" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control" placeholder="Search walk-in name or invoice #">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-secondary w-100">Search</button>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Invoice #</th>
                            <th>Walk-in</th>
                            <th>Services</th>
                            <th class="text-end">Amount</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->walk_in_name ?: '-' }}</td>
                                <td>
                                    {{ $invoice->items->map(fn ($item) => optional($item->service)->name)->filter()->join(', ') }}
                                </td>
                                <td class="text-end">{{ number_format($invoice->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $invoice->payment_status == 'Paid' ? 'success' : 'warning' }}">
                                        {{ $invoice->payment_status }}
                                    </span>
                                    @if ($invoice->payment_method)
                                        <small class="text-muted d-block">{{ ucfirst($invoice->payment_method) }}</small>
                                    @endif
                                </td>
                                <td>{{ $invoice->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('cashier.quick-services.receipt', $invoice->id) }}"
                                       class="btn btn-sm btn-outline-primary">Receipt</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No quick-service sales yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white border-0">
                {{ $invoices->links() }}
            </div>

        </div>

    </div>

</x-layout>
