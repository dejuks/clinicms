<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">

                <h4>My Profile</h4>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-3 text-center">

                        <img
                            src="{{ asset('assets/img/user.jpg') }}"
                            class="rounded-circle mb-3"
                            width="150"
                        >

                    </div>


                    <div class="col-md-9">

                        <table class="table table-bordered">

                            <tr>
                                <th>First Name</th>
                                <td>{{ $user->first_name }}</td>
                            </tr>

                            <tr>
                                <th>Last Name</th>
                                <td>{{ $user->last_name }}</td>
                            </tr>

                            <tr>
                                <th>Username</th>
                                <td>{{ $user->username }}</td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td>{{ $user->email }}</td>
                            </tr>

                            <tr>
                                <th>Phone</th>
                                <td>{{ $user->phone }}</td>
                            </tr>

                            <tr>
                                <th>Role</th>
                                <td>

                                    <span class="badge bg-success">

                                        {{ ucfirst($user->role?->name) }}

                                    </span>

                                </td>
                            </tr>

                            <tr>
                                <th>Created</th>
                                <td>

                                    {{ $user->created_at->format('d M Y') }}

                                </td>
                            </tr>

                        </table>


                        <a
                            href="{{ route('profile.edit') }}"
                            class="btn btn-primary"
                        >
                            Edit Profile
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
