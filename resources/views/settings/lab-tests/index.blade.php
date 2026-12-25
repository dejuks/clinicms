<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header d-flex justify-content-between">

                <h4>Laboratory Tests</h4>

                <a href="{{ route('lab-tests.create') }}"
                   class="btn btn-primary">

                    Add New

                </a>

            </div>

            <div class="card-body">

                <form method="GET" class="mb-3">

                    <div class="row">

                        <div class="col-md-4">

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search..."
                                   value="{{ request('search') }}">

                        </div>

                        <div class="col-md-2">

                            <button class="btn btn-dark">

                                Search

                            </button>

                        </div>

                    </div>

                </form>


                <table class="table table-bordered">

                    <thead>

                    <tr>

                        <th>#</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Service</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($tests as $test)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $test->name }}</td>

                            <td>{{ $test->category?->name }}</td>

                            <td>{{ $test->service?->name }}</td>

                            <td>{{ $test->price }} ETB</td>

                            <td>

                                @if($test->active)

                                    <span class="badge bg-success">

Active

</span>

                                @else

                                    <span class="badge bg-danger">

Inactive

</span>

                                @endif

                            </td>

                            <td>

                                <a href="{{ route('lab-tests.edit',$test->id) }}"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form method="POST"
                                      action="{{ route('lab-tests.destroy',$test->id) }}"
                                      class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

                {{ $tests->links() }}

            </div>

        </div>

    </div>

</x-layout>
