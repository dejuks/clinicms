
<x-layout>

    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body d-flex justify-content-between align-items-center">

                <div>

                    <h3 class="fw-bold mb-1 text-primary">

                        🧪 Laboratory Request Form

                    </h3>

                    <small class="text-muted">

                        Niyana Medium Clinic

                    </small>

                </div>

                <span class="badge bg-primary fs-6 px-3 py-2">

                    {{ now()->format('d-M-Y') }}

                </span>

            </div>

        </div>

        {{-- PATIENT INFO --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-3">

                        <small class="text-muted">

                            Patient Name

                        </small>

                        <div class="fw-bold fs-5">

                            {{ optional($encounter->patient)->first_name }}

                            {{ optional($encounter->patient)->middle_name }} {{ optional($encounter->patient)->last_name }}

                        </div>

                    </div>

                    <div class="col-md-2">

                        <small class="text-muted">

                            Age

                        </small>

                        <div class="fw-bold">

                            {{ optional($encounter->patient)->age ?? '-' }}

                        </div>

                    </div>

                    <div class="col-md-2">

                        <small class="text-muted">

                            Gender

                        </small>

                        <div class="fw-bold">

                            {{ optional($encounter->patient)->gender ?? '-' }}

                        </div>

                    </div>

                    <div class="col-md-3">

                        <small class="text-muted">

                            Card No

                        </small>

                        <div class="fw-bold">

                            {{ optional($encounter->patient)->patient_code ?? '-' }}

                        </div>

                    </div>

                    <div class="col-md-2">

                        <small class="text-muted">

                            Encounter

                        </small>

                        <div class="fw-bold">

                            #{{ $encounter->id }}

                        </div>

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

        <form
            method="POST"
            action="{{ route('doctor.lab.store', $encounter->id) }}"
        >
            @csrf

            <input
                type="hidden"
                name="encounter_id"
                value="{{ $encounter->id }}"
            >

            @csrf
            <div class="row g-4">

                @foreach($categories as $category)

                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-header bg-light border-0">

                                <h5 class="fw-bold mb-0">

                                    {{ $category->icon }}

                                    {{ $category->name }}

                                </h5>

                            </div>

                            <div class="card-body">

                                @forelse($category->tests as $test)

                                    @php
                                        $price =
                                        optional(
                                            $test->service
                                        )->price ?? 0;
                                    @endphp

                                    <div class="form-check mb-3">

                                        <input
                                            class="form-check-input lab-test"
                                            type="checkbox"
                                            name="tests[]" 
                                            value="{{ $test->id }}"
                                            id="test{{ $test->id }}"
                                            data-price="{{ $price }}"

                                            {{
                                                in_array(
                                                    $test->id,
                                                    old(
                                                        'tests',
                                                        []
                                                    )
                                                )
                                                ? 'checked'
                                                : ''
                                            }}
                                        >

                                        <label
                                            class="form-check-label d-flex justify-content-between w-100"
                                            for="test{{ $test->id }}"
                                        >

                                            <span>

                                                {{ $test->name }}

                                            </span>

                                            {{-- <span class="badge bg-success">

                                                {{ number_format(
                                                    $price,
                                                    2
                                                ) }}

                                                ETB

                                            </span> --}}

                                        </label>

                                    </div>

                                @empty

                                    <p class="text-muted">

                                        No tests configured.

                                    </p>

                                @endforelse

                                {{-- OTHER TEST --}}
                                <input
                                    type="text"
                                    name="other[{{ $category->id }}]"
                                    class="form-control mt-3"
                                    placeholder="Other test"
                                    value="{{
                                        old(
                                            'other.'.$category->id
                                        )
                                    }}"
                                >

                                {{-- NOTES --}}
                                <textarea
                                    name="notes[{{ $category->id }}]"
                                    class="form-control mt-2"
                                    rows="2"
                                    placeholder="Additional details..."
                                >{{
                                    old(
                                        'notes.'.$category->id
                                    )
                                }}</textarea>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- TOTAL COST --}}
            <div class="card border-0 shadow-sm rounded-4 mt-4">

                <div class="card-body">

                    <div class="row align-items-center">

                        <div class="col-md-8">

                            <h5 class="fw-bold text-success">

                                💰 Total Laboratory Cost

                            </h5>

                            <small class="text-muted">

                                Auto calculated from selected tests

                            </small>

                        </div>

                        <div class="col-md-4">

                            <input
                                readonly
                                hidden
                                id="total_cost"
                                name="total_cost"
                                class="form-control form-control-lg text-end fw-bold"
                                value="0.00"
                            >
                        </div>

                    </div>

                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="d-flex justify-content-end gap-2 mt-4">

                <a
                    href="{{ url()->previous() }}"
                    class="btn btn-outline-secondary"
                >

                    Cancel

                </a>

                <button
                    type="submit"
                    class="btn btn-success px-4"
                >

                    🧪 Send to Laboratory

                </button>

            </div>

        </form>

    </div>

    <script>

        document.addEventListener(
            'DOMContentLoaded',
            function(){

                const boxes =
                    document.querySelectorAll(
                        '.lab-test'
                    );

                const totalField =
                    document.getElementById(
                        'total_cost'
                    );

                function calculateTotal(){

                    let total = 0;

                    boxes.forEach(box => {

                        if(box.checked){

                            total += parseFloat(
                                box.dataset.price || 0
                            );

                        }

                    });

                    totalField.value =
                        total.toFixed(2);

                }

                boxes.forEach(box => {

                    box.addEventListener(
                        'change',
                        calculateTotal
                    );

                });

                calculateTotal();

            }
        );

    </script>

</x-layout>

