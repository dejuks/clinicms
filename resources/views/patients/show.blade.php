<x-layout>

    <div class="container-fluid mt-3">

        <!-- ========================= -->
        <!-- HEADER -->
        <!-- ========================= -->
        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h4 class="mb-0">Patient Details</h4>
                <small class="text-muted">Complete patient information overview</small>
            </div>

            <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                ← Back
            </a>

        </div>

        <!-- ========================= -->
        <!-- MAIN CARD -->
        <!-- ========================= -->
        <div class="card shadow-sm border-0">

            <div class="card-body">

                <div class="row g-4">

                    <!-- ========================= -->
                    <!-- LEFT PANEL -->
                    <!-- ========================= -->
                    <div class="col-md-6">

                        <div class="p-3 border rounded h-100">

                            <h6 class="mb-3 text-muted">Basic Information</h6>

                            <div class="mb-3">
                                <small class="text-muted">Patient Code</small>
                                <div class="fw-semibold">
                                    {{ $patient->patient_code }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted">Full Name</small>
                                <div class="fw-semibold">
                                    {{ $patient->first_name }} {{ $patient->last_name }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted">Gender</small>
                                <div class="fw-semibold">
                                    {{ $patient->gender }}
                                </div>
                            </div>

                            <div class="mb-0">
                                <small class="text-muted">Age</small>
                                <div class="fw-semibold">
                                    {{ $patient->age ?? 'N/A' }}
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- ========================= -->
                    <!-- RIGHT PANEL -->
                    <!-- ========================= -->
                    <div class="col-md-6">

                        <div class="p-3 border rounded h-100">

                            <h6 class="mb-3 text-muted">Contact Information</h6>

                            <div class="mb-3">
                                <small class="text-muted">Phone Number</small>
                                <div class="fw-semibold">
                                    {{ $patient->phone ?? 'N/A' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted">Email</small>
                                <div class="fw-semibold">
                                    {{ $patient->email ?? 'N/A' }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted">Address</small>
                                <div class="fw-semibold">
                                    {{ $patient->address ?? 'N/A' }}
                                </div>
                            </div>

                            <div class="mb-0">
                                <small class="text-muted">Registered Date</small>
                                <div class="fw-semibold">
                                    {{ $patient->created_at->format('d M Y') }}
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- ========================= -->
                <!-- FOOTER ACTION BAR -->
                <!-- ========================= -->
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">

                    <div class="text-muted small">
                        Patient status: Active
                    </div>

                    <div class="d-flex gap-2">

                        <a href="{{ route('patients.edit', $patient->id) }}"
                           class="btn btn-outline-secondary btn-sm">
                            ✏ Edit
                        </a>

                        <a href="{{ route('patients.index') }}"
                           class="btn btn-outline-secondary btn-sm">
                            ← Back
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
