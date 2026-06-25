<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <div class="card-header bg-warning">

                <h4>Edit Profile</h4>

            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="{{ route('profile.update') }}"
                >

                    @csrf
                    @method('PUT')


                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>First Name</label>

                            <input
                                type="text"
                                name="first_name"
                                value="{{ old('first_name',$user->first_name) }}"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>Last Name</label>

                            <input
                                type="text"
                                name="last_name"
                                value="{{ old('last_name',$user->last_name) }}"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>Username</label>

                            <input
                                type="text" readonly
                                name="username"
                                value="{{ old('username',$user->username) }}"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>Email</label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email',$user->email) }}"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>Phone</label>

                            <input
                                type="text"
                                name="phone"
                                value="{{ old('phone',$user->phone) }}"
                                class="form-control"
                            >

                        </div>


                        <div class="col-md-6 mb-3">

                            <label>New Password</label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                            >

                            <small>

                                Leave empty if no change

                            </small>

                        </div>

                    </div>


                    <button class="btn btn-success">

                        Update Profile

                    </button>

                    <a
                        href="{{ route('profile') }}"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    </div>

</x-layout>
