<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-white">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h4 class="fw-bold mb-1">

                            📝 Create Doctor Order Sheet

                        </h4>

                        <small class="text-muted">

                            Physician narrative clinical orders

                        </small>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="{{ route('doctor.orders.store') }}"
                >

                    @csrf

                    {{-- Patient Search --}}

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            Patient

                        </label>

                        <select
                            name="patient_id"
                            class="form-select patient-search"
                            required
                        >

                            <option value="">

                                Search Patient...

                            </option>

                            @foreach($patients as $patient)

                                <option
                                    value="{{ $patient->id }}"
                                >

                                    {{ $patient->first_name }}

                                    {{ $patient->last_name }}

                                    —

                                    Card:
                                    {{ $patient->patient_code }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Order Date --}}

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            Order Date

                        </label>

                        <input
                            type="date"
                            name="order_date"
                            value="{{ now()->format('Y-m-d') }}"
                            class="form-control"
                            required
                        >

                    </div>

                    {{-- Order Text --}}

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            Doctor Orders

                        </label>

                        <textarea
                            name="order_text"
                            rows="10"
                            class="form-control"
                            placeholder="Example:

CBC

IV RL 1L stat

Paracetamol 500mg TID × 5 days

Monitor BP q4hr

Bed Rest"
                            required
                        >{{ old('order_text') }}</textarea>

                    </div>

                    {{-- Nurse --}}

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            Nurse Name

                        </label>

                        <input
                            type="text"
                            name="nurse_name"
                            class="form-control"
                            placeholder="Optional"
                        >

                    </div>

                    <div class="d-flex justify-content-end gap-2">

                        <a
                            href="{{ route('doctor.orders.index') }}"
                            class="btn btn-light"
                        >

                            Cancel

                        </a>

                        <button
                            class="btn btn-success px-4"
                        >

                            💾 Save Order Sheet

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    {{-- SELECT2 SEARCHABLE DROPDOWN --}}

    <link
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet"
    />

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>

        $('.patient-search').select2({

            placeholder:'Search patient by name or card number',

            allowClear:true,

            width:'100%'

        });

    </script>

</x-layout>
