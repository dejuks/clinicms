<x-layout>

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-1">Quick / Counter Service Sale</h4>
                <small class="text-muted">No patient card and no doctor visit needed — pick a service, set the quantity, collect payment.</small>
            </div>
            <a href="{{ route('cashier.quick-services.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-list"></i> View Sales
            </a>
        </div>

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
                No quick / counter services are set up yet. Ask an admin to add one from
                <strong>Settings &rarr; Services</strong> (category: "quick_service").
            </div>
        @else

            <form method="POST" action="{{ route('cashier.quick-services.store') }}" id="quick-service-form">
                @csrf
                <div id="cart-inputs"></div>

                <div class="row g-4">

                    {{-- LEFT: pick services --}}
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-white border-0 pt-4 px-4">
                                <h6 class="fw-bold mb-0">1. Add Services</h6>
                            </div>
                            <div class="card-body px-4 pb-4">

                                <label class="form-label small text-muted">Customer / walk-in name (optional)</label>
                                <input type="text" name="walk_in_name" value="{{ old('walk_in_name') }}"
                                       class="form-control mb-4" placeholder="e.g. Alumaa, or leave blank">

                                <label class="form-label small text-muted">Services</label>
                                <div class="dropdown mb-4">
                                    <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button"
                                            id="service-picker-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                                            aria-expanded="false">
                                        <i class="fa fa-list-ul"></i> Check one or more services…
                                    </button>
                                    <div class="dropdown-menu p-3 shadow" style="width:100%; max-height:360px; overflow-y:auto;" aria-labelledby="service-picker-btn">
                                        @foreach ($services as $service)
                                            <div class="d-flex align-items-center justify-content-between py-2 border-bottom service-picker-row">
                                                <div class="form-check flex-grow-1 mb-0">
                                                    <input class="form-check-input service-check" type="checkbox"
                                                           id="svc-{{ $service->id }}"
                                                           data-id="{{ $service->id }}"
                                                           data-name="{{ $service->name }}"
                                                           data-price="{{ $service->price }}">
                                                    <label class="form-check-label" for="svc-{{ $service->id }}">
                                                        {{ $service->name }}
                                                        <div class="small text-muted">{{ number_format($service->price, 2) }} ETB</div>
                                                    </label>
                                                </div>
                                                <input type="number" min="1" step="1" value="1"
                                                       class="form-control form-control-sm service-qty-input ms-2"
                                                       style="width:70px;" data-id="{{ $service->id }}" disabled>
                                            </div>
                                        @endforeach
                                        <button type="button" id="add-selected-btn" class="btn btn-primary w-100 mt-3">
                                            <i class="fa fa-plus"></i> Add Selected
                                        </button>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table align-middle mb-0">
                                        <thead>
                                            <tr class="text-muted small text-uppercase">
                                                <th>Service</th>
                                                <th class="text-center" style="width:110px;">Qty</th>
                                                <th class="text-end" style="width:120px;">Line Total</th>
                                                <th style="width:40px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="cart-body">
                                            <tr id="cart-empty-row">
                                                <td colspan="4" class="text-center text-muted py-4">
                                                    No services added yet
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: payment --}}
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4" style="position:sticky; top:1rem;">
                            <div class="card-header bg-white border-0 pt-4 px-4">
                                <h6 class="fw-bold mb-0">2. Collect Payment</h6>
                            </div>
                            <div class="card-body px-4 pb-4">

                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <span class="text-muted">Total Due</span>
                                    <span class="fs-4 fw-bold text-primary" id="grand-total">0.00</span>
                                </div>

                                <div class="mt-4">
                                    <label class="form-label small text-muted">Payment Method</label>
                                    <select name="payment_method" id="payment-method" class="form-select mb-3" required>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="telebirr" {{ old('payment_method') == 'telebirr' ? 'selected' : '' }}>Telebirr</option>
                                        <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank</option>
                                    </select>

                                    <div id="reference-field" class="mb-3" style="display:none;">
                                        <label class="form-label small text-muted">Transaction Reference</label>
                                        <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                                               class="form-control">
                                    </div>

                                    <label class="form-label small text-muted">Amount Received</label>
                                    <input type="number" step="0.01" min="0" name="amount_paid" id="amount-paid"
                                           value="{{ old('amount_paid') }}" class="form-control mb-3" required>

                                    <div class="alert alert-info d-flex justify-content-between align-items-center" id="change-box">
                                        <span>Change Due</span>
                                        <strong id="change-due">0.00</strong>
                                    </div>

                                    <button type="submit" id="submit-btn" class="btn btn-primary w-100 py-2" disabled>
                                        <i class="fa fa-check"></i> Record Sale &amp; Collect Payment
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </form>

        @endif

    </div>

    <script>
        (function () {
            const addSelectedBtn = document.getElementById('add-selected-btn');
            const serviceCheckboxes = document.querySelectorAll('.service-check');
            const cartBody = document.getElementById('cart-body');
            const cartEmptyRow = document.getElementById('cart-empty-row');
            const cartInputs = document.getElementById('cart-inputs');
            const grandTotalEl = document.getElementById('grand-total');
            const amountPaidEl = document.getElementById('amount-paid');
            const changeDueEl = document.getElementById('change-due');
            const changeBox = document.getElementById('change-box');
            const paymentMethod = document.getElementById('payment-method');
            const referenceField = document.getElementById('reference-field');
            const submitBtn = document.getElementById('submit-btn');

            // id -> { name, price, qty }
            const cart = {};

            function money(n) {
                return (Math.round(n * 100) / 100).toFixed(2);
            }

            function render() {
                const ids = Object.keys(cart);
                cartBody.innerHTML = '';
                cartInputs.innerHTML = '';

                if (ids.length === 0) {
                    cartBody.appendChild(cartEmptyRow);
                    submitBtn.disabled = true;
                } else {
                    submitBtn.disabled = false;
                }

                let total = 0;

                ids.forEach(function (id) {
                    const item = cart[id];
                    const lineTotal = item.price * item.qty;
                    total += lineTotal;

                    const row = document.createElement('tr');
                    row.innerHTML =
                        '<td>' + item.name + '<div class="small text-muted">' + money(item.price) + ' each</div></td>' +
                        '<td class="text-center">' +
                            '<input type="number" min="1" step="1" class="form-control form-control-sm text-center cart-qty" style="width:70px; margin:0 auto;" data-id="' + id + '" value="' + item.qty + '">' +
                        '</td>' +
                        '<td class="text-end">' + money(lineTotal) + '</td>' +
                        '<td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-btn" data-id="' + id + '"><i class="fa fa-trash"></i></button></td>';
                    cartBody.appendChild(row);

                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'qty[' + id + ']';
                    hidden.value = item.qty;
                    cartInputs.appendChild(hidden);
                });

                grandTotalEl.textContent = money(total);
                updateChange(total);

                cartBody.querySelectorAll('.cart-qty').forEach(function (input) {
                    input.addEventListener('input', function () {
                        const id = this.dataset.id;
                        const qty = parseInt(this.value) || 0;
                        if (qty <= 0) {
                            delete cart[id];
                        } else {
                            cart[id].qty = qty;
                        }
                        render();
                    });
                });

                cartBody.querySelectorAll('.remove-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        delete cart[this.dataset.id];
                        render();
                    });
                });
            }

            function updateChange(total) {
                const paid = parseFloat(amountPaidEl.value) || 0;
                const change = paid - total;
                changeDueEl.textContent = money(Math.max(change, 0));
                changeBox.classList.remove('alert-info', 'alert-warning');
                changeBox.classList.add(change < 0 ? 'alert-warning' : 'alert-info');
            }

            function toggleReference() {
                referenceField.style.display = paymentMethod.value === 'cash' ? 'none' : 'block';
            }

            serviceCheckboxes.forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    const row = this.closest('.service-picker-row');
                    const qtyField = row.querySelector('.service-qty-input');
                    qtyField.disabled = !this.checked;
                    if (this.checked) {
                        qtyField.focus();
                    }
                });
            });

            addSelectedBtn.addEventListener('click', function () {
                let addedAny = false;

                serviceCheckboxes.forEach(function (checkbox) {
                    if (!checkbox.checked) {
                        return;
                    }

                    const id = checkbox.dataset.id;
                    const row = checkbox.closest('.service-picker-row');
                    const qty = parseInt(row.querySelector('.service-qty-input').value) || 0;

                    if (qty <= 0) {
                        return;
                    }

                    if (cart[id]) {
                        cart[id].qty += qty;
                    } else {
                        cart[id] = {
                            name: checkbox.dataset.name,
                            price: parseFloat(checkbox.dataset.price),
                            qty: qty,
                        };
                    }

                    addedAny = true;

                    // reset this row so it's ready for the next sale
                    checkbox.checked = false;
                    row.querySelector('.service-qty-input').value = 1;
                    row.querySelector('.service-qty-input').disabled = true;
                });

                if (addedAny) {
                    render();
                }
            });

            amountPaidEl.addEventListener('input', function () {
                const total = parseFloat(grandTotalEl.textContent) || 0;
                updateChange(total);
            });

            paymentMethod.addEventListener('change', toggleReference);

            toggleReference();
            render();
        })();
    </script>

</x-layout>
