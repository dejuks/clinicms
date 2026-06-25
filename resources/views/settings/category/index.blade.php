<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header d-flex justify-content-between">

                <h4>Lab Categories</h4>

                <a href="{{ route('lab-categories.create') }}"
                   class="btn btn-primary">

                    Add Category

                </a>

            </div>


            <div class="card-body">

                <form method="GET" class="mb-3">

                    <div class="row">

                        <div class="col-md-4">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search..."
                                value="{{ request('search') }}"
                            >

                        </div>

                        <div class="col-md-2">

                            <button class="btn btn-primary">

                                Search

                            </button>

                        </div>

                    </div>

                </form>


                @if(session('success'))

                    <div class="alert alert-success">

                        {{ session('success') }}

                    </div>

                @endif


                <table class="table table-bordered">

                    <thead>

                    <tr>

                        <th>#</th>
                        <th>Name</th>
                        <th>Icon</th>
                        <th>Status</th>
                        <th>Sort</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($categories as $category)

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ $category->name }}

                            </td>

                            <td>

                                {{ $category->icon }}

                            </td>

                            <td>

                                @if($category->active)

                                    <span class="badge bg-success">

                                    Active

                                </span>

                                @else

                                    <span class="badge bg-danger">

                                    Disabled

                                </span>

                                @endif

                            </td>

                            <td>

                                {{ $category->sort_order }}

                            </td>

                            <td>

                                <a href="{{ route('lab-categories.edit',$category->id) }}"
                                   class="btn btn-sm btn-warning">

                                    Edit

                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('lab-categories.destroy',$category->id) }}"
                                    class="d-inline">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Delete?')"
                                        class="btn btn-sm btn-danger">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>


                {{ $categories->links() }}

            </div>

        </div>

    </div>

</x-layout>
