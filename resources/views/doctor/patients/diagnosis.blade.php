{{-- resources/views/doctor/patients/diagnosis.blade.php --}}

<x-layout>

    <div class="container-fluid mt-3">

        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <h4 class="mb-4">
                    👨‍⚕️ Add Diagnosis
                </h4>

                <form method="POST"
                      action="{{ route('doctor.diagnosis.store', $record->id) }}">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Diagnosis
                        </label>

                        <textarea name="diagnosis"
                                  class="form-control"
                                  rows="3"
                                  required></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Treatment
                        </label>

                        <textarea name="treatment"
                                  class="form-control"
                                  rows="3"></textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Doctor Notes
                        </label>

                        <textarea name="doctor_notes"
                                  class="form-control"
                                  rows="3"></textarea>

                    </div>

                    <button class="btn btn-primary">

                        💾 Save Diagnosis

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
