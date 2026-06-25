<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header">

                <h4>Edit Category</h4>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('lab-categories.update',$category->id) }}">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">

                        <label>Name</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ $category->name }}"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Icon</label>

                        <input
                            type="text"
                            name="icon"
                            value="{{ $category->icon }}"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Description</label>

                        <textarea
                            name="description"
                            class="form-control">{{ $category->description }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Sort Order</label>

                        <input
                            type="number"
                            name="sort_order"
                            value="{{ $category->sort_order }}"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <input
                            type="checkbox"
                            name="active"
                            {{ $category->active ? 'checked' : '' }}>

                        Active

                    </div>

                    <button class="btn btn-primary">

                        Update

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
