<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">Dispense Medication - MED-{{ $medicationRequest->id }}</h4>
                <span class="badge
                    @if($medicationRequest->status == 'dispensed') bg-success
                    @else bg-info text-dark @endif fs-6">
                    {{ ucfirst($medicationRequest->status) }}
                </span>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="row mb-4">
                    <div class="col-md-4">
                        <small class="text-muted">Patient</small>
                        <div class="fw-bold">
                            {{ optional($medicationRequest->patient)->first_name }}
                            {{ optional($medicationRequest->patient)->middle_name }} {{ optional($medicationRequest->patient)->last_name }}
                            ({{ optional($medicationRequest->patient)->patient_code }})
                        </div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Prescribed By</small>
                        <div class="fw-bold">Dr. {{ optional($medicationRequest->doctor)->first_name ?? '-' }}</div>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted">Paid At</small>
                        <div class="fw-bold">{{ optional($medicationRequest->paid_at)->format('d M Y H:i') ?? '-' }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('pharmacy.medication.dispense', $medicationRequest->id) }}">
                    @csrf

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Medicine</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Duration</th>
                                    <th>Qty Needed</th>
                                    <th>In Stock</th>
                                    <th>Instructions</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medicationRequest->items as $item)
                                    <tr @if(optional($item->medicine)->stock_quantity < $item->quantity) class="table-danger" @endif>
                                        <td>{{ optional($item->medicine)->medicine_name }}</td>
                                        <td>{{ $item->dosage ?? '-' }}</td>
                                        <td>{{ $item->frequency ?? '-' }}</td>
                                        <td>{{ $item->duration ?? '-' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ optional($item->medicine)->stock_quantity ?? 0 }}</td>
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
                        </table>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pharmacist Note</label>
                        <textarea name="pharmacist_note" class="form-control" rows="2">{{ $medicationRequest->pharmacist_note }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('pharmacy.medication.index') }}" class="btn btn-outline-secondary">Back</a>

                        @if($medicationRequest->status == 'paid')
                            <button type="submit" class="btn btn-success px-4"
                                    onclick="return confirm('Confirm dispensing? This will deduct stock.')">
                                ✅ Dispense Medication
                            </button>
                        @endif
                    </div>

                </form>

            </div>

        </div>

    </div>

</x-layout>
