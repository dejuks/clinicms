<x-layout>

    <div class="container py-4">

        <div class="row justify-content-center">

            <div class="col-lg-9">

                <div class="card shadow border-0 rounded-4">

                    <div class="card-header
bg-primary text-white">

                        <h4 class="mb-0">

                            👨‍⚕️ Clinical Diagnosis

                        </h4>

                    </div>

                    <div class="card-body p-4">

                        <div class="mb-4">

                            <h5>

                                {{ $encounter->patient?->first_name }}

                                {{ $encounter->patient?->middle_name }} {{ $encounter->patient?->last_name }}

                            </h5>

                            <small class="text-muted">

                                Encounter ID:

                                {{ $encounter->id }}

                            </small>

                        </div>

                        <form

                            method="POST"

                            action="{{ route(

'doctor.diagnosis.store',

$encounter->id

) }}"

                        >

                            @csrf

                            <div class="mb-4">

                                <label class="form-label fw-bold">

                                    Primary Diagnosis

                                </label>

                                <textarea

                                    name="diagnosis"

                                    rows="4"

                                    class="form-control"

                                    required

                                >{{ old('diagnosis') }}</textarea>

                            </div>

                            <div class="mb-4">

                                <label class="form-label fw-bold">

                                    Treatment Plan

                                </label>

                                <textarea

                                    name="treatment"

                                    rows="5"

                                    class="form-control"

                                >

{{ old('treatment') }}

</textarea>

                            </div>

                            <div class="mb-4">

                                <label class="form-label fw-bold">

                                    Doctor Notes

                                </label>

                                <textarea

                                    name="notes"

                                    rows="5"

                                    class="form-control"

                                >

{{ old('notes') }}

</textarea>

                            </div>

                            <div class="d-flex
justify-content-end gap-2">

                                <a

                                    href="{{ route(

'doctor.patients.history',

$encounter->patient_id

) }}"

                                    class="btn btn-light"

                                >

                                    Cancel

                                </a>

                                <button
                                    class="btn btn-success">

                                    💾 Save Diagnosis

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
