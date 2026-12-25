<x-layout>

    <div class="container-fluid mt-4">

        <!-- ===================== -->
        <!-- SUCCESS MESSAGE -->
        <!-- ===================== -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
                <div class="d-flex align-items-center">
                    <i class="fa fa-check-circle me-2"></i>
                    <div>{{ session('success') }}</div>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- ===================== -->
        <!-- ERROR MESSAGE -->
        <!-- ===================== -->
        @if($errors->any())
            <div class="alert alert-danger shadow-sm border-0">

                <div class="d-flex align-items-center mb-2">
                    <i class="fa fa-exclamation-triangle me-2"></i>
                    <strong>Please fix the following errors</strong>
                </div>

                <ul class="mb-0 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

        @php

            $items = $invoice->items ?? collect();

            $subtotal = $items->sum('total');

            $discount = $invoice->discount ?? 0;

            $taxRate = 15;

            $tax = ($subtotal * $taxRate) / 100;

            $grandTotal = ($subtotal + $tax) - $discount;

        @endphp

        <div class="row g-4">

            <!-- ================================================= -->
            <!-- LEFT SIDE -->
            <!-- ================================================= -->
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm overflow-hidden">

                    <!-- HEADER -->
                    <div class="bg-primary text-white p-4">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <h3 class="fw-bold mb-1">
                                    <i class="fa fa-credit-card me-2"></i>
                                    Invoice Payment
                                </h3>

                                <small class="opacity-75">
                                    Hospital Billing & Payment System
                                </small>

                            </div>

                            <div class="text-end">

                                <div class="badge bg-light text-dark px-3 py-2 fs-6">
                                    {{ $invoice->invoice_number }}
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- BODY -->
                    <div class="card-body p-4">

                        <!-- PATIENT + STATUS -->
                        <div class="row g-3 mb-4">

                            <!-- PATIENT -->
                            <div class="col-md-6">

                                <div class="border rounded-3 p-3 bg-light h-100">

                                    <div class="d-flex align-items-center">

                                        <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center me-3"
                                             style="width:60px;height:60px;">

                                            <i class="fa fa-user fa-lg text-primary"></i>

                                        </div>

                                        <div>

                                            <small class="text-muted d-block">
                                                Patient Information
                                            </small>

                                            <h5 class="fw-bold mb-1">

                                                {{ $invoice->patient?->first_name ?? '' }}
                                                {{ $invoice->patient?->middle_name ?? '' }} {{ $invoice->patient?->last_name ?? '' }}

                                            </h5>

                                            <span class="text-muted small">
                                                ID:
                                                {{ $invoice->patient?->patient_code ?? '-' }}
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- STATUS -->
                            <div class="col-md-6">

                                <div class="border rounded-3 p-3 bg-light h-100">

                                    <small class="text-muted d-block mb-1">
                                        Payment Status
                                    </small>

                                    @if($invoice->payment_status == 'Paid')

                                        <h5 class="fw-bold text-success mb-1">
                                            <i class="fa fa-check-circle me-1"></i>
                                            Paid
                                        </h5>

                                    @else

                                        <h5 class="fw-bold text-warning mb-1">
                                            <i class="fa fa-clock me-1"></i>
                                            Pending
                                        </h5>

                                    @endif

                                    <span class="text-muted small">
                                        {{ now()->format('d M Y • h:i A') }}
                                    </span>

                                </div>

                            </div>

                        </div>

                        <!-- ===================== -->
                        <!-- INVOICE ITEMS -->
                        <!-- ===================== -->
                        <div class="table-responsive">

                            <table class="table align-middle table-hover">

                                <thead class="table-light">

                                <tr>
                                    <th>#</th>
                                    <th>Service</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th class="text-end">Total</th>
                                </tr>

                                </thead>

                                <tbody>

                                @forelse($items as $key => $item)

                                    <tr>

                                        <td>
                                            {{ $key + 1 }}
                                        </td>

                                        <td>

                                            <div class="fw-semibold">
                                                {{ $item->service?->name ?? 'N/A' }}
                                            </div>

                                        </td>

                                        <td>
                                            {{ $item->quantity }}
                                        </td>

                                        <td>
                                            ETB {{ number_format($item->unit_price, 2) }}
                                        </td>

                                        <td class="text-end fw-bold text-success">
                                            ETB {{ number_format($item->total, 2) }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="5"
                                            class="text-center py-5 text-muted">

                                            <i class="fa fa-file-invoice fa-2x mb-2"></i>

                                            <div>
                                                No invoice items found
                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ================================================= -->
            <!-- RIGHT SIDE -->
            <!-- ================================================= -->
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm sticky-top"
                     style="top:20px;">

                    <div class="card-body p-4">

                        <!-- ===================== -->
                        <!-- PAYMENT SUMMARY -->
                        <!-- ===================== -->
                        <div class="mb-4">

                            <h5 class="fw-bold mb-4">
                                <i class="fa fa-chart-pie me-2 text-primary"></i>
                                Payment Summary
                            </h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal</span>
                                <strong>
                                    ETB {{ number_format($subtotal, 2) }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">
                                    VAT (15%)
                                </span>

                                <strong class="text-primary">
                                    ETB {{ number_format($tax, 2) }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">
                                    Discount
                                </span>

                                <strong class="text-danger">
                                    - ETB {{ number_format($discount, 2) }}
                                </strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">

                                <h5 class="mb-0 fw-bold">
                                    Grand Total
                                </h5>

                                <h3 class="mb-0 fw-bold text-success">
                                    ETB {{ number_format($grandTotal, 2) }}
                                </h3>

                            </div>

                        </div>

                        <!-- ===================== -->
                        <!-- IF ALREADY PAID -->
                        <!-- ===================== -->
                        @if($invoice->payment_status === 'Paid')

                            <div class="alert alert-success border-0 shadow-sm">

                                <div class="text-center">

                                    <i class="fa fa-check-circle fa-3x mb-3"></i>

                                    <h5 class="fw-bold">
                                        Invoice Already Paid
                                    </h5>

                                    <p class="small mb-4">
                                        This invoice has been fully settled.
                                    </p>

                                    <div class="d-grid gap-2">

                                        <a href="{{ route('invoices.show', $invoice->id) }}"
                                           class="btn btn-primary">

                                            <i class="fa fa-eye me-1"></i>
                                            View Invoice
                                        </a>

                                        <a href="{{ route('patients.index') }}"
                                           class="btn btn-outline-secondary">

                                            <i class="fa fa-arrow-left me-1"></i>
                                            Back
                                        </a>

                                    </div>

                                </div>

                            </div>

                        @else

                            <!-- ===================== -->
                            <!-- PAYMENT FORM -->
                            <!-- ===================== -->
                            <form action="{{ route('invoices.pay', $invoice->id) }}"
                                  method="POST">

                                @csrf

                                <!-- METHOD -->
                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        Payment Method
                                    </label>

                                    <select name="payment_method"
                                            class="form-select form-select-lg"
                                            required>

                                        <option value="">
                                            Select Method
                                        </option>

                                        <option value="Cash">
                                            💵 Cash
                                        </option>

                                        <option value="Telebirr">
                                            📲 Telebirr
                                        </option>

                                        <option value="Bank">
                                            🏦 Bank
                                        </option>

                                    </select>

                                </div>

                                <!-- AMOUNT -->
                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        Payment Amount
                                    </label>

                                    <div class="input-group input-group-lg">

                                        <span class="input-group-text">
                                            ETB
                                        </span>

                                        <input type="number"
                                               step="0.01"
                                               name="amount"
                                               value="{{ $grandTotal }}"
                                               class="form-control"
                                               required>

                                    </div>

                                </div>

                                <!-- REFERENCE -->
                                <div class="mb-4">

                                    <label class="form-label fw-semibold">
                                        Transaction Reference
                                    </label>

                                    <input type="text"
                                           name="reference"
                                           class="form-control form-control-lg"
                                           placeholder="Optional reference">

                                </div>

                                <!-- ACTIONS -->
                                <div class="d-grid gap-2">

                                    <button type="submit"
                                            class="btn btn-success btn-lg">

                                        <i class="fa fa-check-circle me-1"></i>
                                        Complete Payment

                                    </button>

                                    <a href="{{ route('patients.index') }}"
                                       class="btn btn-outline-secondary">

                                        <i class="fa fa-arrow-left me-1"></i>
                                        Back

                                    </a>

                                </div>

                            </form>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
