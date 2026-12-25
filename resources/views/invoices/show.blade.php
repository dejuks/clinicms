<x-layout>

    <div class="container-fluid mt-3">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="fw-bold mb-0">📄 Invoice Details</h4>
                <small class="text-muted">Full invoice information</small>
            </div>

            <div>

                <a href="{{ route('invoices.pay', $invoice->id) }}"
                   class="btn btn-success">

                    💳 Payment
                </a>

                <button onclick="window.print()"
                        class="btn btn-primary">

                    🖨️ Print
                </button>

                <a href="{{ route('patients.index') }}"
                   class="btn btn-outline-secondary">

                    ← Back
                </a>

            </div>

        </div>

        @php
            $items = $invoice->items ?? collect();

            $subtotal = $items->sum('total');
            $discount = $invoice->discount ?? 0;
            $tax = $invoice->tax ?? ($subtotal * 0.15);
            $grandTotal = ($subtotal + $tax) - $discount;
        @endphp

        <div class="row">

            <!-- LEFT -->
            <div class="col-md-8">

                <!-- INVOICE CARD -->
                <div class="card shadow border-0">

                    <div class="card-header bg-primary text-white">

                        <div class="d-flex justify-content-between">

                            <div>
                                <h5 class="mb-0">Invoice #{{ $invoice->invoice_number }}</h5>
                                <small>Status:
                                    <span class="badge
                                    @if($invoice->payment_status == 'Paid') bg-success
                                    @elseif($invoice->payment_status == 'Partial') bg-warning
                                    @else bg-danger @endif">

                                    {{ $invoice->payment_status }}
                                </span>
                                </small>
                            </div>

                            <div class="text-end">
                                <small>Created</small><br>
                                <strong>{{ $invoice->created_at->format('d M Y') }}</strong>
                            </div>

                        </div>

                    </div>

                    <div class="card-body">

                        <!-- PATIENT INFO -->
                        <div class="mb-4">

                            <h6 class="fw-bold">👤 Patient Information</h6>

                            <p class="mb-1">
                                <strong>Name:</strong>
                                {{ $invoice->patient?->first_name ?? '' }}
                                {{ $invoice->patient?->middle_name ?? '' }} {{ $invoice->patient?->last_name ?? '' }}
                            </p>

                            <p class="mb-0">
                                <strong>Patient ID:</strong>
                                {{ $invoice->patient?->patient_code ?? '-' }}
                            </p>

                        </div>

                        <!-- ITEMS -->
                        <div class="table-responsive">

                            <table class="table table-bordered">

                                <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Service</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                                </thead>

                                <tbody>

                                @forelse($items as $key => $item)

                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->service?->name ?? 'N/A' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>ETB {{ number_format($item->unit_price, 2) }}</td>
                                        <td class="fw-bold text-success">
                                            ETB {{ number_format($item->total, 2) }}
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No items found
                                        </td>
                                    </tr>
                                @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="col-md-4">

                <!-- SUMMARY -->
                <div class="card shadow border-0">

                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">💰 Payment Summary</h5>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between">
                            <span>Subtotal</span>
                            <strong>ETB {{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>Tax</span>
                            <strong>ETB {{ number_format($tax, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <span>Discount</span>
                            <strong class="text-danger">
                                - ETB {{ number_format($discount, 2) }}
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <h5>Total</h5>
                            <h4 class="text-success">
                                ETB {{ number_format($grandTotal, 2) }}
                            </h4>
                        </div>

                        <hr>

                        <div class="text-center">

                            <p class="mb-1">Payment Status</p>

                            <span class="badge fs-6
                            @if($invoice->payment_status == 'Paid') bg-success
                            @elseif($invoice->payment_status == 'Partial') bg-warning
                            @else bg-danger @endif">

                            {{ $invoice->payment_status }}
                        </span>

                        </div>

                    </div>

                </div>

                <!-- PAYMENT INFO -->
                @if($invoice->payment_status != 'Paid')

                    <div class="alert alert-warning mt-3 text-center">

                        ⚠️ This invoice is not fully paid

                        <div class="mt-2">
                            <a href="{{ route('invoices.pay', $invoice->id) }}"
                               class="btn btn-success btn-sm">

                                Pay Now
                            </a>
                        </div>

                    </div>

                @else

                    <div class="alert alert-success mt-3 text-center">

                        ✅ Invoice Fully Paid

                        <br>

                        <small>
                            Paid on {{ $invoice->paid_at ?? 'N/A' }}
                        </small>

                    </div>

                @endif

            </div>

        </div>

    </div>

</x-layout>
