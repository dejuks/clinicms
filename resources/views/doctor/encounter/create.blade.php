<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header">

                <h4>

                    Create Encounter

                </h4>

            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="{{ route(
'doctor.encounters.store'
) }}"
                >

                    @csrf

                    <div class="mb-3">

                        <label>

                            Patient

                        </label>

                        <select
                            name="patient_id"
                            class="form-control"
                            required
                        >

                            @foreach(
                            $patients as $patient
                            )

                                <option
                                    value="{{ $patient->id }}"
                                >

                                    {{ $patient->first_name }}

                                    {{ $patient->middle_name }}

                                    —

                                    {{ $patient->patient_code }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>

                            Visit Date

                        </label>

                        <input
                            type="datetime-local"
                            name="visit_date"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label>

                            Chief Complaint

                        </label>

                        <textarea
                            name="chief_complaint"
                            class="form-control"
                        ></textarea>

                    </div>

                    <button
                        class="btn btn-primary"
                    >

                        Continue →

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
