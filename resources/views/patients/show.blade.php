
<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            {{-- PROFILE HEADER --}}
            <div class="bg-primary text-white p-4">

                <div class="row align-items-center">

                    <div class="col-md-2 text-center">

                        <div
                            class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center mx-auto"
                            style="width:120px;height:120px;font-size:48px;font-weight:bold;"
                        >
                            {{ strtoupper(substr($patient->first_name,0,1)) }}
                        </div>

                    </div>

                    <div class="col-md-7">

                        <h2 class="fw-bold mb-1">

                            {{ $patient->first_name }}
                            {{ $patient->middle_name }} {{ $patient->last_name }}

                        </h2>

                        <p class="mb-2 opacity-75">

                            Patient Code:
                            {{ $patient->patient_code }}

                        </p>

                        <span class="badge bg-success px-3 py-2">

                            Active Patient

                        </span>

                    </div>

                    <div class="col-md-3 text-md-end">

                        <a
                            href="{{ route('patients.edit',$patient->id) }}"
                            class="btn btn-light me-2"
                        >
                            ✏ Edit
                        </a>

                        <a
                            href="{{ route('patients.index') }}"
                            class="btn btn-outline-light"
                        >
                            ← Back
                        </a>

                    </div>

                </div>

            </div>

            <div class="card-body p-4">

                <div class="row g-4">

                    {{-- BASIC INFORMATION --}}
                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-header bg-light">

                                <h5 class="mb-0">

                                    👤 Personal Information

                                </h5>

                            </div>

                            <div class="card-body">

                                <table class="table table-borderless">

                                    <tr>
                                        <th width="35%">Full Name</th>
                                        <td>
                                            {{ $patient->first_name }}
                                            {{ $patient->middle_name }} {{ $patient->last_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Gender</th>
                                        <td>{{ $patient->gender }}</td>
                                    </tr>

                                    <tr>
                                        <th>Age</th>
                                        <td>{{ $patient->age ?? 'N/A' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Patient Code</th>
                                        <td>{{ $patient->patient_code }}</td>
                                    </tr>

                                </table>

                            </div>

                        </div>

                    </div>

                    {{-- CONTACT INFORMATION --}}
                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-header bg-light">

                                <h5 class="mb-0">

                                    📞 Contact Information

                                </h5>

                            </div>

                            <div class="card-body">

                                <table class="table table-borderless">

                                    <tr>
                                        <th width="35%">Phone</th>
                                        <td>{{ $patient->phone ?? 'N/A' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $patient->email ?? 'N/A' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Address</th>
                                        <td>{{ $patient->address ?? 'N/A' }}</td>
                                    </tr>

                                </table>

                            </div>

                        </div>

                    </div>

                    {{-- REGISTRATION --}}
                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4">

                            <div class="card-header bg-light">

                                <h5 class="mb-0">

                                    📅 Registration Details

                                </h5>

                            </div>

                            <div class="card-body">

                                <table class="table table-borderless">

                                    <tr>
                                        <th width="35%">Registered</th>
                                        <td>
                                            {{ $patient->created_at->format('d M Y') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Time</th>
                                        <td>
                                            {{ $patient->created_at->format('h:i A') }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        </td>
                                    </tr>

                                </table>

                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>

</x-layout>
