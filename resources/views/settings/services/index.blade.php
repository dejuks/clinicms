<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header d-flex justify-content-between">

                <h4>Services</h4>

                <a href="{{ route('services.create') }}"
                   class="btn btn-primary">

                    Add Service

                </a>

            </div>

            <div class="card-body">

                <form method="GET" class="mb-3">

                    <div class="row">

                        <div class="col-md-4">

                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   placeholder="Search service..."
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
                        <th>Price</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($services as $service)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $service->name }}</td>

                            <td>{{ ucfirst($service->category) }}</td>

                            <td>{{ $service->price }}</td>

                            <td>

                                @if($service->is_active)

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

                                <a href="{{ route('services.edit',$service->id) }}"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form method="POST"
                                      action="{{ route('services.destroy',$service->id) }}"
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

                {{ $services->links() }}

            </div>

        </div>

    </div>

</x-layout>
