<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Medication Request MED-{{ $medicationRequest->id }}</h4>
                <span class="badge
                    @if($medicationRequest->status == 'dispensed') bg-success
                    @elseif($medicationRequest->status == 'paid') bg-info text-dark
                    @elseif($medicationRequest->status == 'cancelled') bg-danger
                    @else bg-warning text-dark @endif fs-6">
                    {{ ucfirst($medicationRequest->status) }}
                </span>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row mb-4">
                    <div class="col-md-3">
                        <small class="text-muted">Patient</small>
                        <div class="fw-bold">
                            {{ optional($medicationRequest->patient)->first_name }}
                            {{ optional($medicationRequest->patient)->middle_name }} {{ optional($medicationRequest->patient)->last_name }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Prescribed By</small>
                        <div class="fw-bold">Dr. {{ optional($medicationRequest->doctor)->first_name ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Paid To</small>
                        <div class="fw-bold">{{ optional($medicationRequest->cashier)->first_name ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Dispensed By</small>
                        <div class="fw-bold">{{ optional($medicationRequest->pharmacist)->first_name ?? '-' }}</div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Medicine</th>
                                <th>Dosage</th>
                                <th>Frequency</th>
                                <th>Duration</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Total</th>
                                <th>Instructions</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($medicationRequest->items as $item)
                                <tr>
                                    <td>{{ optional($item->medicine)->medicine_name }}</td>
                                    <td>{{ $item->dosage ?? '-' }}</td>
                                    <td>{{ $item->frequency ?? '-' }}</td>
                                    <td>{{ $item->duration ?? '-' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ number_format($item->total, 2) }}</td>
                                    <td>{{ $item->instructions ?? '-' }}</td>
                                    <td>
                                        <span class="badge
                                            @if($item->status == 'dispensed') bg-success
                                            @elseif($item->status == 'out_of_stock') bg-danger
                                            @else bg-warning text-dark @endif">
                                            {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-end">Grand Total</th>
                                <th colspan="3">{{ number_format($medicationRequest->total_cost, 2) }} ETB</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @if($medicationRequest->doctor_note)
                    <div class="mt-3">
                        <strong>Doctor Note:</strong>
                        <p>{{ $medicationRequest->doctor_note }}</p>
                    </div>
                @endif

                @if($medicationRequest->pharmacist_note)
                    <div class="mt-3">
                        <strong>Pharmacist Note:</strong>
                        <p>{{ $medicationRequest->pharmacist_note }}</p>
                    </div>
                @endif

                <div class="mt-3">
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Back</a>
                </div>

            </div>

        </div>

    </div>

</x-layout>
