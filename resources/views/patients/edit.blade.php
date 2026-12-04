<x-layout>

    <div class="container-fluid mt-3">

        <!-- ========================= -->
        <!-- HEADER -->
        <!-- ========================= -->
        <div class="card shadow border-0 mb-3">
            <div class="card-body d-flex justify-content-between align-items-center py-2">

                <div>
                    <h5 class="mb-0 fw-bold text-primary">
                        🏥 Edit Patient
                    </h5>

                    <small class="text-muted">
                        Update patient information
                    </small>
                </div>

                <span class="badge bg-primary">
                UPDATE MODE
            </span>

            </div>
        </div>

        <!-- ========================= -->
        <!-- FORM -->
        <!-- ========================= -->
        <form method="POST" action="{{ route('patients.update', $patient->id) }}">
            @csrf
            @method('PUT')

            <div class="row g-3">

                <!-- LEFT -->
                <div class="col-md-4">

                    <div class="card shadow border-0 h-100">
                        <div class="card-body">

                            <h6 class="text-primary mb-3">
                                👤 Personal
                            </h6>

                            <input type="text"
                                   name="first_name"
                                   value="{{ old('first_name', $patient->first_name) }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="First Name"
                                   required>

                            <input type="text"
                                   name="middle_name"
                                   value="{{ old('middle_name', $patient->middle_name) }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Middle Name">

                            <input type="text"
                                   name="last_name"
                                   value="{{ old('last_name', $patient->last_name) }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Last Name"
                                   required>

                            <select name="gender"
                                    class="form-control form-select-sm mb-2"
                                    required>

                                <option value="">Gender</option>

                                <option value="Male"
                                    {{ old('gender', $patient->gender) == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>

                                <option value="Female"
                                    {{ old('gender', $patient->gender) == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>

                            </select>

                            <input type="number"
                                   name="age"
                                   min="0" max="130"
                                   value="{{ old('age', $patient->age) }}"
                                   class="form-control form-control-sm"
                                   placeholder="Age">

                        </div>
                    </div>

                </div>

                <!-- MIDDLE -->
                <div class="col-md-4">

                    <div class="card shadow border-0 h-100">
                        <div class="card-body">

                            <h6 class="text-success mb-3">
                                📞 Contact
                            </h6>

                            <input type="text"
                                   name="phone"
                                   value="{{ old('phone', $patient->phone) }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Phone">

                            <input type="email"
                                   name="email"
                                   value="{{ old('email', $patient->email) }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Email">

                            <textarea name="address"
                                      rows="3"
                                      class="form-control form-control-sm mb-2"
                                      placeholder="Address">{{ old('address', $patient->address) }}</textarea>

                            <h6 class="text-danger mt-2 mb-2">
                                🚨 Emergency
                            </h6>

                            <input type="text"
                                   name="emergency_contact_name"
                                   value="{{ old('emergency_contact_name', $patient->emergency_contact_name) }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Contact Name">

                            <input type="text"
                                   name="emergency_contact_phone"
                                   value="{{ old('emergency_contact_phone', $patient->emergency_contact_phone) }}"
                                   class="form-control form-control-sm"
                                   placeholder="Contact Phone">

                        </div>
                    </div>

                </div>

                <!-- RIGHT -->
                <div class="col-md-4">

                    <div class="card shadow border-0 h-100">
                        <div class="card-body d-flex flex-column justify-content-between">

                            <div>

                                <h6 class="text-warning mb-3">
                                    ⚡ Actions
                                </h6>

                                <div class="alert alert-light border py-2">
                                    <small>
                                        🧾 Patient code: {{ $patient->patient_code }}
                                    </small>
                                </div>

                                <div class="alert alert-light border py-2">
                                    <small>
                                        🕒 Registered: {{ $patient->created_at->format('d M Y') }}
                                    </small>
                                </div>

                            </div>

                            <div class="d-grid gap-2 mt-3">

                                <button type="submit"
                                        class="btn btn-primary btn-sm">
                                    💾 Update Patient
                                </button>

                                <a href="{{ route('patients.index') }}"
                                   class="btn btn-outline-secondary btn-sm">
                                    ← Cancel
                                </a>

                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>

</x-layout>
