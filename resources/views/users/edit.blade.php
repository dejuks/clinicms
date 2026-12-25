<x-layout>

    <div class="container mt-4">

        <!-- HEADER -->
        <div class="card shadow-lg border-0 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="mb-0 fw-bold text-warning">✏️ Edit User</h3>
                    <small class="text-muted">Update user information and role</small>
                </div>
                <span class="badge bg-warning text-dark p-2">Update Mode</span>
            </div>
        </div>

        <!-- FORM -->
        <div class="card shadow border-0">
            <div class="card-body p-4">

                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text"
                                   name="first_name"
                                   value="{{ $user->first_name }}"
                                   class="form-control form-control-lg">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Last Name</label>
                            <input type="text"
                                   name="last_name"
                                   value="{{ $user->last_name }}"
                                   class="form-control form-control-lg">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email"
                                   name="email"
                                   value="{{ $user->email }}"
                                   class="form-control form-control-lg">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text"
                                   name="username"
                                   value="{{ $user->username }}"
                                   class="form-control form-control-lg">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Gender</label>
                            <select name="gender" class="form-control form-select-lg">
                                <option value="Male" {{ $user->gender == 'Male' ? 'selected' : '' }}>👨 Male</option>
                                <option value="Female" {{ $user->gender == 'Female' ? 'selected' : '' }}>👩 Female</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role</label>
                            <select name="role_id" class="form-control form-select-lg">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ $user->role_id == $role->id ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">New Password (optional)</label>
                            <input type="password"
                                   name="password"
                                   autocomplete="new-password"
                                   class="form-control form-control-lg @error('password') is-invalid @enderror"
                                   placeholder="Leave blank to keep current password">
                            <small class="text-muted">Only fill if you want to change password (at least 6 characters)</small>
                            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="mt-4 d-flex justify-content-between">

                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-lg">
                            ← Cancel
                        </a>

                        <button type="submit" class="btn btn-warning btn-lg px-5 shadow-sm">
                            💾 Update User
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</x-layout>
