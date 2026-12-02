<x-layout>

    <div class="container-fluid mt-3">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">🩺 Nurse Assessment</h4>
                <small class="text-muted">
                    Patient: {{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}
                </small>
            </div>

            <a href="{{ route('nurse.patients') }}" class="btn btn-outline-secondary">
                ← Back
            </a>

        </div>

        <!-- FORM -->
        <form method="POST" action="{{ route('nurse.assessment.store', $patient->id) }}">
            @csrf

            <div class="row">

                <!-- LEFT -->
                <div class="col-md-6">

                    <div class="card shadow-sm border-0">
                        <div class="card-body">

                            <h6 class="mb-3 text-primary">🧪 Vital Signs</h6>

                            <label class="form-label">🌡 Temperature (°C)</label>
                            <input type="text" name="temperature" class="form-control mb-2" placeholder="36.5">

                            <label class="form-label">❤️ Blood Pressure</label>
                            <input type="text" name="blood_pressure" class="form-control mb-2" placeholder="120/80">

                            <label class="form-label">💓 Pulse (bpm)</label>
                            <input type="text" name="pulse" class="form-control mb-2" placeholder="72">

                            <label class="form-label">🌬 Respiratory Rate</label>
                            <input type="text" name="respiratory_rate" class="form-control mb-2" placeholder="breaths/min">

                            <label class="form-label">🫁 Oxygen Saturation</label>
                            <input type="text" name="oxygen_saturation" class="form-control mb-2" placeholder="98%">

                        </div>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="col-md-6">

                    <div class="card shadow-sm border-0">
                        <div class="card-body">

                            <h6 class="mb-3 text-success">📊 Clinical Notes</h6>

                            <label class="form-label">🤒 Symptoms</label>
                            <textarea name="symptoms" class="form-control mb-2" rows="3"
                                      placeholder="Patient symptoms..."></textarea>

                            <label class="form-label">📝 Notes</label>
                            <textarea name="notes" class="form-control mb-3" rows="4"
                                      placeholder="Nurse observations..."></textarea>

                            <button type="submit" class="btn btn-primary w-100">
                                💾 Save Assessment
                            </button>

                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>

</x-layout>
