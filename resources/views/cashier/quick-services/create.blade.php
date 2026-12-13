<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow rounded-4">

            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-1">🧾 Quick / Counter Service Sale</h4>
                        <small class="text-muted">No patient card and no doctor visit needed - collect payment and done.</small>
                    </div>
                    <a href="{{ route('cashier.quick-services.index') }}" class="btn btn-outline-secondary btn-sm">
                        View Sales
                    </a>
                </div>
            </div>

            <div class="card-body">

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($services->isEmpty())
                    <div class="alert alert-warning mb-0">
                        No quick / counter services are set up yet. Ask an admin to add them under
                        Medicine &amp; Services, category "quick_service".
                    </div>
                @else

                    <form method="POST" action="{{ route('cashier.quick-services.store') }}" id="quick-service-form">
                        @csrf

                        <div class="mb-3" style="max-width:420px;">
                            <label class="form-label">Walk-in name (optional)</label>
                            <input type="text" name="walk_in_name" value="{{ old('walk_in_name') }}"
                                   class="form-control" placeholder="e.g. Alumaa, or leave blank">
                        </div>

                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Service</th>
                                    <th class="text-end">Price</th>
                                    <th style="width:140px;">Quantity</th>
                                    <th class="text-end">Line Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($services as $service)
                                    <tr>
                                        <td>{{ $service->name }}</td>
                                        <td class="text-end">{{ number_format($service->price, 2) }}</td>
                                        <td>
                                            <input type="number" min="0" step="1"
                                                   class="form-control form-control-sm qty-input"
                                                   name="qty[{{ $service->id }}]"
                                                   data-price="{{ $service->price }}"
                                                   value="{{ old('qty.' . $service->id, 0) }}">
                                        </td>
                                        <td class="text-end line-total" data-id="{{ $service->id }}">0.00</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total Due</th>
                                    <th class="text-end" id="grand-total">0.00</th>
                                </tr>
                            </tfoot>
                        </table>

                        <hr>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select" id="payment-method" required>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                    <option value="telebirr" {{ old('payment_method') == 'telebirr' ? 'selected' : '' }}>Telebirr</option>
                                    <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3" id="reference-field" style="display:none;">
                                <label class="form-label">Transaction Reference</label>
                                <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                                       class="form-control">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Amount Received</label>
                                <input type="number" step="0.01" min="0" name="amount_paid" id="amount-paid"
                                       value="{{ old('amount_paid') }}" class="form-control" required>
                            </div>
                        </div>

                        <div class="alert alert-info" id="change-box">
                            Change Due: <strong id="change-due">0.00</strong>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-check"></i> Record Sale & Collect Payment
                        </button>

                    </form>

                @endif

            </div>

        </div>

    </div>

    <script>
        (function () {
            const qtyInputs = document.querySelectorAll('.qty-input');
            const grandTotalEl = document.getElementById('grand-total');
            const amountPaidEl = document.getElementById('amount-paid');
            const changeDueEl = document.getElementById('change-due');
            const changeBox = document.getElementById('change-box');
            const paymentMethod = document.getElementById('payment-method');
            const referenceField = document.getElementById('reference-field');

            function recalc() {
                let total = 0;
                qtyInputs.forEach(function (input) {
                    const price = parseFloat(input.dataset.price) || 0;
                    const qty = parseInt(input.value) || 0;
                    const lineTotal = price * qty;
                    total += lineTotal;
                    const lineEl = document.querySelector('.line-total[data-id="' + input.name.match(/\d+/)[0] + '"]');
                    if (lineEl) {
                        lineEl.textContent = lineTotal.toFixed(2);
                    }
                });
                grandTotalEl.textContent = total.toFixed(2);
                updateChange(total);
            }

            function updateChange(total) {
                const paid = parseFloat(amountPaidEl.value) || 0;
                const change = paid - total;
                changeDueEl.textContent = Math.max(change, 0).toFixed(2);
                changeBox.classList.remove('alert-info', 'alert-warning');
                changeBox.classList.add(change < 0 ? 'alert-warning' : 'alert-info');
            }

            function toggleReference() {
                referenceField.style.display = paymentMethod.value === 'cash' ? 'none' : 'block';
            }

            qtyInputs.forEach(function (input) {
                input.addEventListener('input', recalc);
            });
            amountPaidEl.addEventListener('input', function () {
                updateChange(parseFloat(grandTotalEl.textContent) || 0);
            });
            paymentMethod.addEventListener('change', toggleReference);

            recalc();
            toggleReference();
        })();
    </script>

</x-layout>
