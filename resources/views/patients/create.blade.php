<x-layout>

    <div class="container-fluid mt-3">

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- HEADER -->
        <div class="card shadow border-0 mb-3">
            <div class="card-body d-flex justify-content-between align-items-center py-2">
                <div>
                    <h5 class="mb-0 fw-bold text-primary">
                        🏥 Patient Registration
                    </h5>

                    <small class="text-muted">
                        Quick registration form
                    </small>
                </div>

                <span class="badge bg-primary">
                FAST ENTRY
            </span>
            </div>
        </div>

        <!-- FORM -->
        <form action="{{ route('patients.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <!-- LEFT -->
                <div class="col-md-4">

                    <div class="card shadow border-0 h-100">
                        <div class="card-body">

                            <h6 class="text-primary mb-3">
                                👤 Personal
                            </h6>

                            <!-- FIRST NAME -->
                            <input type="text"
                                   name="first_name"
                                   value="{{ old('first_name') }}"
                                   class="form-control form-control-sm mb-2 @error('first_name') is-invalid @enderror"
                                   placeholder="First Name"
                                   required>

                            @error('first_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <!-- MIDDLE -->
                            <input type="text"
                                   name="middle_name"
                                   value="{{ old('middle_name') }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Middle Name">

                            <!-- LAST NAME -->
                            <input type="text"
                                   name="last_name"
                                   value="{{ old('last_name') }}"
                                   class="form-control form-control-sm mb-2 @error('last_name') is-invalid @enderror"
                                   placeholder="Last Name"
                                   required>

                            @error('last_name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <!-- GENDER -->
                            <select name="gender"
                                    class="form-control form-select-sm mb-2 @error('gender') is-invalid @enderror"
                                    required>

                                <option value="">Gender</option>

                                <option value="Male"
                                    {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                    Male
                                </option>

                                <option value="Female"
                                    {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                    Female
                                </option>

                            </select>

                            @error('gender')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror

                            <!-- DOB -->

                            <!-- AGE -->
                            <input type="number"
                                   name="age"
                                   min="0" max="130"
                                   value="{{ old('age') }}"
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
                                   value="{{ old('phone') }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Phone">

                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Email">

                            <textarea name="address"
                                      rows="3"
                                      class="form-control form-control-sm mb-2"
                                      placeholder="Address">{{ old('address') }}</textarea>

                            <h6 class="text-danger mt-2 mb-2">
                                🚨 Emergency
                            </h6>

                            <input type="text"
                                   name="emergency_contact_name"
                                   value="{{ old('emergency_contact_name') }}"
                                   class="form-control form-control-sm mb-2"
                                   placeholder="Contact Name">

                            <input type="text"
                                   name="emergency_contact_phone"
                                   value="{{ old('emergency_contact_phone') }}"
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
                                        💡 Registration invoice auto-generated
                                    </small>
                                </div>

                                <div class="alert alert-light border py-2">
                                    <small>
                                        💳 Payment created automatically
                                    </small>
                                </div>

                            </div>

                            <div class="d-grid gap-2 mt-3">

                                <button type="submit"
                                        class="btn btn-success btn-sm">
                                    💾 Save Patient
                                </button>

                                <a href="{{ url()->previous() }}"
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
