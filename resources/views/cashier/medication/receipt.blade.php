<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 mx-auto" style="max-width:750px;">

            <div class="card-body p-5">

                <div class="text-center mb-4">
                    <h3 class="fw-bold">Niyana Medium Clinic</h3>
                    <p class="text-muted mb-1">MEDICATION PAYMENT RECEIPT</p>
                    <small>{{ now()->format('d M Y H:i') }}</small>
                </div>

                <hr>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Patient</strong>
                        <p>
                            {{ $medicationRequest->patient?->first_name }}
                            {{ $medicationRequest->patient?->middle_name }} {{ $medicationRequest->patient?->last_name }}
                            <br>
                            <small class="text-muted">Card: {{ $medicationRequest->patient?->patient_code }}</small>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <strong>Doctor</strong>
                        <p>Dr. {{ optional($medicationRequest->doctor)->first_name ?? '-' }}</p>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Medicine</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($medicationRequest->items as $item)
                            <tr>
                                <td>{{ optional($item->medicine)->medicine_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end">{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Grand Total</th>
                            <th class="text-end">{{ number_format($medicationRequest->total_cost, 2) }} ETB</th>
                        </tr>
                    </tfoot>
                </table>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <strong>Cashier</strong>
                        <p>{{ optional($medicationRequest->cashier)->first_name ?? '-' }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <strong>Paid At</strong>
                        <p>{{ optional($medicationRequest->paid_at)->format('d M Y H:i') ?? '-' }}</p>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
                    <a href="{{ route('cashier.medication.index') }}" class="btn btn-outline-secondary">Back</a>
                </div>

            </div>

        </div>

    </div>

</x-layout>
