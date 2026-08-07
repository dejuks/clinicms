<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h4>Medicine Categories</h4>

                <a href="{{ route('medicine-categories.create') }}" class="btn btn-primary">
                    Add Category
                </a>

            </div>

            <div class="card-body">

                <form method="GET" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control"
                                   placeholder="Search..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary">Search</button>
                        </div>
                    </div>
                </form>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Medicines</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->medicines_count }}</td>
                                <td>
                                    <a href="{{ route('medicine-categories.edit', $category->id) }}"
                                       class="btn btn-sm btn-warning">Edit</a>

                                    <form method="POST"
                                          action="{{ route('medicine-categories.destroy', $category->id) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Delete this category?')"
                                                class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No categories found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                {{ $categories->links() }}

            </div>

        </div>

    </div>

</x-layout>
