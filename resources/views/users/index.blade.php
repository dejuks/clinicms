<x-layout>

    <div class="container-fluid py-4">

        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="fw-bold text-dark mb-1">
                    User Management
                </h3>

                <p class="text-muted mb-0">
                    Manage clinic system users and permissions
                </p>
            </div>

            <a href="{{ route('users.create') }}"
               class="btn btn-primary px-4 py-2 rounded-pill shadow-sm">

                <i class="fa fa-plus-circle me-2"></i>
                Create User
            </a>

        </div>

        <!-- Success Alert -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4">
                <i class="fa fa-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Card -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Card Header -->
            <div class="card-header bg-white border-0 py-3 px-4">

                <div class="row align-items-center">

                    <div class="col-md-6">
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="fa fa-users text-primary me-2"></i>
                            Users List
                        </h5>
                    </div>

                    <div class="col-md-6">

                        <div class="input-group">

                            <span class="input-group-text bg-light border-0">
                                <i class="fa fa-search text-muted"></i>
                            </span>

                            <input type="text"
                                   class="form-control border-0 bg-light"
                                   placeholder="Search users...">

                        </div>

                    </div>

                </div>

            </div>

            <!-- Table -->
            <div class="table-responsive">

                <table class="table align-middle table-hover table-bordered mb-0">

                    <thead class="table-light">

                    <tr>
                        <th>#</th>
                        <th class="ps-4">User</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Actions</th>
                    </tr>

                    </thead>

                    <tbody>

                    @forelse($users as $user)

                        <tr>
                            <td>{{$user->id}}</td>

                            <!-- User -->
                            <td class="ps-4">

                                {{$user->first_name}} {{$user->last_name}}

                            </td>

                            <!-- Email -->
                            <td>

                                <span class="text-muted">

                                    {{ $user->email }}

                                </span>

                            </td>

                            <!-- Username -->
                            <td>
                                    {{ $user->username }}

                            </td>

                            <!-- Role -->
                            <td>

                                <span class="badge bg-light text-primary px-3 py-2 rounded-pill">

                                    {{ $user->role?->name ?? 'N/A' }}

                                </span>

                            </td>

                            <!-- Status -->
                            <td>

                                @if($user->status)

                                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">

                                        <i class="fa fa-circle small me-1"></i>
                                        Active

                                    </span>

                                @else

                                    <span class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill">

                                        <i class="fa fa-circle small me-1"></i>
                                        Inactive

                                    </span>

                                @endif

                            </td>

                            <!-- Actions -->
                            <td class="text-center pe-4">

                                <div class="btn-group">

                                    <!-- Edit -->
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="btn btn-light border">

                                        <i class="fa fa-pencil text-warning"></i>

                                    </a>

                                    <!-- Toggle -->
                                    <form action="{{ route('users.toggleStatus', $user->id) }}"
                                          method="POST">

                                        @csrf
                                        @method('PATCH')

                                        <button class="btn btn-light border">

                                            <i class="fa fa-toggle-on text-secondary"></i>

                                        </button>

                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('users.destroy', $user->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this user?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-light border">

                                            <i class="fa fa-trash text-danger"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <div class="py-4">

                                    <i class="fa fa-users fa-3x text-muted mb-3"></i>

                                    <h5 class="fw-bold text-dark">
                                        No Users Found
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Start by creating your first user
                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Footer -->
            <div class="card-footer bg-white border-0 py-3 px-4">

                <div class="d-flex justify-content-end">

                    {{ $users->links() }}

                </div>

            </div>

        </div>

    </div>

</x-layout>
