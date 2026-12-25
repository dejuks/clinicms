<x-layout>

    <div class="container-fluid py-4">

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())

            <div class="alert alert-danger shadow-sm">

                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- PATIENT HEADER --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body bg-primary text-white">

                <div class="row align-items-center">

                    <div class="col-md-6">

                        <h3 class="fw-bold mb-1">

                            {{ $encounter->patient?->first_name }}
                            {{ $encounter->patient?->middle_name }}
                            {{ $encounter->patient?->last_name }}

                        </h3>

                        <p class="mb-0">

                            Encounter #{{ $encounter->id }}

                        </p>


                    </div>

                    <div class="col-md-6 text-md-end">
 {{-- BACK BUTTON --}}
                <a href="{{ url('doctor/patients') }}"
                   class="btn btn-sm btn-light mb-2">

                    <i class="fa fa-arrow-left"></i> Back

                </a>
                        <div>

                            Visit Date:
                            {{ $encounter->visit_date }}

                        </div>

                        <div>

                            Patient Code:
                            {{ $encounter->patient?->patient_code }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <form
            method="POST"
            action="{{ route('doctor.history.store',$encounter->id) }}"
        >

            @csrf

            {{-- TABS --}}
            <ul class="nav nav-tabs mb-4">

                <li class="nav-item">

                    <button
                        class="nav-link active"
                        data-bs-toggle="tab"
                        data-bs-target="#history"
                        type="button"
                    >
                        History
                    </button>

                </li>

                <li class="nav-item">

                    <button
                        class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#examination"
                        type="button"
                    >
                        Physical Examination
                    </button>

                </li>

                <li class="nav-item">

                    <button
                        class="nav-link"
                        data-bs-toggle="tab"
                        data-bs-target="#plan"
                        type="button"
                    >
                        Treatment Plan
                    </button>

                </li>

            </ul>

            <div class="tab-content">

                {{-- HISTORY --}}
                <div
                    class="tab-pane fade show active"
                    id="history"
                >

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-info text-white">

                            <h5 class="mb-0">

                                Clinical History

                            </h5>

                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label class="form-label">

                                    History Notes

                                </label>

                                <textarea
                                    name="history_notes"
                                    rows="6"
                                    class="form-control"
                                >{{ old(
                                    'history_notes',
                                    optional($encounter->history)->history_notes
                                ) }}</textarea>

                            </div>

                            <div>

                                <label class="form-label">

                                    Allergies

                                </label>

                                <input
                                    type="text"
                                    name="allergies"
                                    class="form-control"
                                    value="{{ old(
                                        'allergies',
                                        optional($encounter->history)->allergies
                                    ) }}"
                                >

                            </div>

                        </div>

                    </div>

                </div>

                {{-- EXAMINATION --}}
                <div
                    class="tab-pane fade"
                    id="examination"
                >

                    <div class="row">

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    General Appearance

                                </div>

                                <div class="card-body">

                                    <input
                                        type="text"
                                        name="general_appearance"
                                        class="form-control"
                                        value="{{ old(
                                            'general_appearance',
                                            optional($encounter->history)->general_appearance
                                        ) }}"
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Lymphoglandular System

                                </div>

                                <div class="card-body">

                                    <input
                                        type="text"
                                        name="lymphoglandular_system"
                                        class="form-control"
                                        value="{{ old(
                                            'lymphoglandular_system',
                                            optional($encounter->history)->lymphoglandular_system
                                        ) }}"
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Respiratory System

                                </div>

                                <div class="card-body">

                                    <textarea
                                        name="respiratory_system"
                                        rows="4"
                                        class="form-control"
                                    >{{ old(
                                        'respiratory_system',
                                        optional($encounter->history)->respiratory_system
                                    ) }}</textarea>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Cardiovascular System

                                </div>

                                <div class="card-body">

                                    <textarea
                                        name="cardiovascular_system"
                                        rows="4"
                                        class="form-control"
                                    >{{ old(
                                        'cardiovascular_system',
                                        optional($encounter->history)->cardiovascular_system
                                    ) }}</textarea>

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Abdomen & Pelvis

                                </div>

                                <div class="card-body">

                                    <input
                                        type="text"
                                        name="abdomen_pelvis"
                                        class="form-control"
                                        value="{{ old(
                                            'abdomen_pelvis',
                                            optional($encounter->history)->abdomen_pelvis
                                        ) }}"
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Genitourinary System

                                </div>

                                <div class="card-body">

                                    <input
                                        type="text"
                                        name="genitourinary_system"
                                        class="form-control"
                                        value="{{ old(
                                            'genitourinary_system',
                                            optional($encounter->history)->genitourinary_system
                                        ) }}"
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Musculoskeletal System

                                </div>

                                <div class="card-body">

                                    <input
                                        type="text"
                                        name="musculoskeletal_system"
                                        class="form-control"
                                        value="{{ old(
                                            'musculoskeletal_system',
                                            optional($encounter->history)->musculoskeletal_system
                                        ) }}"
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="col-md-6">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Integumentary System

                                </div>

                                <div class="card-body">

                                    <input
                                        type="text"
                                        name="integumentary_system"
                                        class="form-control"
                                        value="{{ old(
                                            'integumentary_system',
                                            optional($encounter->history)->integumentary_system
                                        ) }}"
                                    >

                                </div>

                            </div>

                        </div>

                        <div class="col-md-12">

                            <div class="card shadow-sm mb-4">

                                <div class="card-header bg-light">

                                    Nervous System

                                </div>

                                <div class="card-body">

                                    <input
                                        type="text"
                                        name="nervous_system"
                                        class="form-control"
                                        value="{{ old(
                                            'nervous_system',
                                            optional($encounter->history)->nervous_system
                                        ) }}"
                                    >

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- PLAN --}}
                <div
                    class="tab-pane fade"
                    id="plan"
                >

                    <div class="card border-0 shadow-sm">

                        <div class="card-header bg-success text-white">

                            <h5 class="mb-0">

                                Treatment Plan

                            </h5>

                        </div>

                        <div class="card-body">

                            <textarea
                                name="plan"
                                rows="8"
                                class="form-control"
                            >{{ old(
                                'plan',
                                optional($encounter->history)->plan
                            ) }}</textarea>

                        </div>

                    </div>

                </div>

            </div>

            {{-- STICKY FOOTER --}}
            <div
                class="card mt-4 border-0 shadow-sm"
            >

                <div class="card-body text-end">

                    <a
                        href="{{ route('doctor.history', $encounter->patient_id) }}"
                        class="btn btn-secondary"
                    >

                        Cancel

                    </a>

                    <button
                        type="submit"
                        class="btn btn-success"
                    >

                        Save Examination

                    </button>

                    <button
                        type="submit"
                        name="next"
                        value="diagnosis"
                        class="btn btn-primary"
                    >

                        Save &amp; write diagnosis

                    </button>

                </div>

            </div>

        </form>

    </div>

</x-layout>
