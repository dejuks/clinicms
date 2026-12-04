<x-layout>

    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-1 text-primary">💊 Medication / Prescription Form</h3>
                    <small class="text-muted">Niyana Medium Clinic</small>
                </div>
                <span class="badge bg-primary fs-6 px-3 py-2">{{ now()->format('d-M-Y') }}</span>
            </div>
        </div>

        {{-- PATIENT INFO --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-3">
                        <small class="text-muted">Patient Name</small>
                        <div class="fw-bold fs-5">
                            {{ optional($encounter->patient)->first_name }}
                            {{ optional($encounter->patient)->middle_name }} {{ optional($encounter->patient)->last_name }}
                        </div>
                    </div>
                    <div class="col-md-2">
                        <small class="text-muted">Age</small>
                        <div class="fw-bold">{{ optional($encounter->patient)->age ?? '-' }}</div>
                    </div>
                    <div class="col-md-2">
                        <small class="text-muted">Gender</small>
                        <div class="fw-bold">{{ optional($encounter->patient)->gender ?? '-' }}</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Card No</small>
                        <div class="fw-bold">{{ optional($encounter->patient)->patient_code ?? '-' }}</div>
                    </div>
                    <div class="col-md-2">
                        <small class="text-muted">Encounter</small>
                        <div class="fw-bold">#{{ $encounter->id }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ERRORS --}}
        @if($errors->any())
            <div class="alert alert-danger rounded-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('doctor.medication.store', $encounter->id) }}" id="medForm">
            @csrf

            {{-- ITEMS --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-light border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Prescribed Medicines</h5>
                    <button type="button" class="btn btn-sm btn-success" id="addRowBtn">+ Add Medicine</button>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle" id="medTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width:220px">Medicine</th>
                                    <th>Dosage</th>
                                    <th>Frequency</th>
                                    <th>Duration</th>
                                    <th style="width:100px">Qty</th>
                                    <th style="width:120px">Unit Price</th>
                                    <th style="width:120px">Line Total</th>
                                    <th>Instructions</th>
                                    <th width="40"></th>
                                </tr>
                            </thead>
                            <tbody id="medTableBody">
                                {{-- rows injected by JS, template below --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- NOTE + TOTAL --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Doctor Note</label>
                            <textarea name="doctor_note" class="form-control" rows="2">{{ old('doctor_note') }}</textarea>
                        </div>
                        <div class="col-md-4 text-end">
                            <h5 class="fw-bold text-success mb-1">💰 Total Cost</h5>
                            <div class="fs-3 fw-bold" id="grandTotal">0.00 ETB</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-success px-4" id="submitBtn" disabled>
                    💊 Send to Cashier
                </button>
            </div>

        </form>

    </div>

    {{-- HIDDEN ROW TEMPLATE --}}
    <template id="rowTemplate">
        <tr class="med-row">
            <td>
                <select name="medicine_id[]" class="form-control medicine-select" required>
                    <option value="">-- Select Medicine --</option>
                    @foreach($medicines as $medicine)
                        <option value="{{ $medicine->id }}"
                            data-price="{{ $medicine->selling_price }}"
                            data-stock="{{ $medicine->stock_quantity }}">
                            {{ $medicine->medicine_name }}
                            ({{ $medicine->stock_quantity }} in stock - {{ number_format($medicine->selling_price, 2) }} ETB)
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="text" name="dosage[]" class="form-control" placeholder="e.g. 500mg"></td>
            <td><input type="text" name="frequency[]" class="form-control" placeholder="e.g. 3x/day"></td>
            <td><input type="text" name="duration[]" class="form-control" placeholder="e.g. 5 days"></td>
            <td><input type="number" name="quantity[]" class="form-control qty-input" min="1" value="1" required></td>
            <td><input type="text" class="form-control unit-price-display" value="0.00" readonly></td>
            <td><input type="text" class="form-control line-total-display" value="0.00" readonly></td>
            <td><input type="text" name="instructions[]" class="form-control" placeholder="Take after meal..."></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row">&times;</button>
            </td>
        </tr>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const tbody = document.getElementById('medTableBody');
            const template = document.getElementById('rowTemplate');
            const addBtn = document.getElementById('addRowBtn');
            const grandTotalEl = document.getElementById('grandTotal');
            const submitBtn = document.getElementById('submitBtn');

            function calculateTotals() {

                let grandTotal = 0;

                document.querySelectorAll('.med-row').forEach(function (row) {

                    const select = row.querySelector('.medicine-select');
                    const qtyInput = row.querySelector('.qty-input');
                    const priceDisplay = row.querySelector('.unit-price-display');
                    const lineTotalDisplay = row.querySelector('.line-total-display');

                    const selectedOption = select.options[select.selectedIndex];
                    const price = selectedOption ? parseFloat(selectedOption.dataset.price || 0) : 0;
                    const qty = parseFloat(qtyInput.value || 0);

                    const lineTotal = price * qty;

                    priceDisplay.value = price.toFixed(2);
                    lineTotalDisplay.value = lineTotal.toFixed(2);

                    grandTotal += lineTotal;
                });

                grandTotalEl.textContent = grandTotal.toFixed(2) + ' ETB';

                submitBtn.disabled = document.querySelectorAll('.med-row').length === 0;
            }

            function addRow() {
                const clone = template.content.cloneNode(true);
                tbody.appendChild(clone);

                const newRow = tbody.lastElementChild;

                newRow.querySelector('.medicine-select').addEventListener('change', calculateTotals);
                newRow.querySelector('.qty-input').addEventListener('input', calculateTotals);
                newRow.querySelector('.remove-row').addEventListener('click', function () {
                    newRow.remove();
                    calculateTotals();
                });

                calculateTotals();
            }

            addBtn.addEventListener('click', addRow);

            // start with one row
            addRow();
        });
    </script>

</x-layout>
