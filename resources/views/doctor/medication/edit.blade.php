<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-1 text-primary">💊 Edit Medication Request MED-{{ $medicationRequest->id }}</h3>
                    <small class="text-muted">Niyana Medium Clinic</small>
                </div>
                <span class="badge bg-primary fs-6 px-3 py-2">{{ now()->format('d-M-Y') }}</span>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-danger rounded-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('doctor.medication.update', $medicationRequest->id) }}" id="medForm">
            @csrf
            @method('PUT')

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
                            <tbody id="medTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Doctor Note</label>
                            <textarea name="doctor_note" class="form-control" rows="2">{{ old('doctor_note', $medicationRequest->doctor_note) }}</textarea>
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
                <button type="submit" class="btn btn-success px-4" id="submitBtn" disabled>Update Request</button>
            </div>

        </form>

    </div>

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
            <td><input type="text" name="dosage[]" class="form-control row-dosage" placeholder="e.g. 500mg"></td>
            <td><input type="text" name="frequency[]" class="form-control row-frequency" placeholder="e.g. 3x/day"></td>
            <td><input type="text" name="duration[]" class="form-control row-duration" placeholder="e.g. 5 days"></td>
            <td><input type="number" name="quantity[]" class="form-control qty-input" min="1" value="1" required></td>
            <td><input type="text" class="form-control unit-price-display" value="0.00" readonly></td>
            <td><input type="text" class="form-control line-total-display" value="0.00" readonly></td>
            <td><input type="text" name="instructions[]" class="form-control row-instructions" placeholder="Take after meal..."></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger remove-row">&times;</button>
            </td>
        </tr>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const existingItems = @json($medicationRequest->items->map(function ($item) {
                return [
                    'medicine_id' => $item->medicine_id,
                    'dosage' => $item->dosage,
                    'frequency' => $item->frequency,
                    'duration' => $item->duration,
                    'quantity' => $item->quantity,
                    'instructions' => $item->instructions,
                ];
            }));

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

            function addRow(prefill) {
                const clone = template.content.cloneNode(true);
                tbody.appendChild(clone);

                const newRow = tbody.lastElementChild;

                if (prefill) {
                    newRow.querySelector('.medicine-select').value = prefill.medicine_id;
                    newRow.querySelector('.row-dosage').value = prefill.dosage || '';
                    newRow.querySelector('.row-frequency').value = prefill.frequency || '';
                    newRow.querySelector('.row-duration').value = prefill.duration || '';
                    newRow.querySelector('.qty-input').value = prefill.quantity || 1;
                    newRow.querySelector('.row-instructions').value = prefill.instructions || '';
                }

                newRow.querySelector('.medicine-select').addEventListener('change', calculateTotals);
                newRow.querySelector('.qty-input').addEventListener('input', calculateTotals);
                newRow.querySelector('.remove-row').addEventListener('click', function () {
                    newRow.remove();
                    calculateTotals();
                });

                calculateTotals();
            }

            addBtn.addEventListener('click', function () { addRow(null); });

            if (existingItems.length > 0) {
                existingItems.forEach(function (item) { addRow(item); });
            } else {
                addRow(null);
            }
        });
    </script>

</x-layout>
