<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header">

                <h4>Create Category</h4>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('lab-categories.store') }}">

                    @csrf

                    <div class="mb-3">

                        <label>Name</label>

                        <input type="text"
                               name="name"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Icon</label>

                        <input type="text"
                               name="icon"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Description</label>

                        <textarea
                            name="description"
                            class="form-control"></textarea>

                    </div>

                    <div class="mb-3">

                        <label>Sort Order</label>

                        <input type="number"
                               name="sort_order"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <input type="checkbox"
                               name="active">

                        Active

                    </div>

                    <button class="btn btn-success">

                        Save

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
