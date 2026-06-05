<x-layout>

    <div class="container mt-4">

        <!-- HEADER CARD -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold text-primary">👤 Create New User</h3>
                    <small class="text-muted">Add system users like Doctor, Nurse, Cashier, etc.</small>
                </div>
                <span class="badge bg-primary p-2">Hospital System</span>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="card shadow border-0">
            <div class="card-body p-4">

                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" name="first_name" class="form-control form-control-lg" placeholder="Enter first name">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text" name="last_name" class="form-control form-control-lg" placeholder="Enter last name">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="user@hospital.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="username">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-control form-select-lg">
                                <option value="">Select gender</option>
                                <option value="Male">👨 Male</option>
                                <option value="Female">👩 Female</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role_id" class="form-control form-select-lg">
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <!-- BUTTONS -->
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-lg">
                            ← Back
                        </a>

                        <button type="submit" class="btn btn-success btn-lg px-5 shadow-sm">
                            💾 Save User
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

</x-layout>
