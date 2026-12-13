<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 mx-auto" style="max-width:750px;">

            <div class="card-body p-5">

                <div class="text-center mb-4">
                    <h3 class="fw-bold">Niyana Medium Clinic</h3>
                    <p class="text-muted mb-1">COUNTER SERVICE RECEIPT</p>
                    <small>{{ optional($invoice->paid_at)->format('d M Y H:i') ?? $invoice->created_at->format('d M Y H:i') }}</small>
                </div>

                <hr>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Invoice #</strong>
                        <p>{{ $invoice->invoice_number }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <strong>Customer</strong>
                        <p>{{ $invoice->walk_in_name ?: 'Walk-in' }}</p>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Service</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td>{{ optional($item->service)->name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end">{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Grand Total</th>
                            <th class="text-end">{{ number_format($invoice->total_amount, 2) }} ETB</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="row mt-4">
                    <div class="col-md-4">
                        <strong>Payment Method</strong>
                        <p>{{ $invoice->payment_method ? ucfirst($invoice->payment_method) : '-' }}</p>
                    </div>
                    <div class="col-md-4">
                        <strong>Amount Received</strong>
                        <p>{{ number_format($invoice->paid_amount, 2) }}</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <strong>Change Given</strong>
                        <p>{{ number_format(max($invoice->paid_amount - $invoice->total_amount, 0), 2) }}</p>
                    </div>
                </div>

                @if ($invoice->reference)
                    <div class="row">
                        <div class="col-12">
                            <strong>Transaction Reference</strong>
                            <p>{{ $invoice->reference }}</p>
                        </div>
                    </div>
                @endif

                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
                    <a href="{{ route('cashier.quick-services.index') }}" class="btn btn-outline-secondary">Back</a>
                </div>

            </div>

        </div>

    </div>

</x-layout>
