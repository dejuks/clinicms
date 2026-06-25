<x-layout>

    <div class="container py-4">

        <div class="card">

            <div class="card-header">

                <h4>Create Lab Test</h4>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('lab-tests.store') }}">

                    @csrf


                    <input type="text"
                           name="name"
                           class="form-control mb-3"
                           placeholder="Test Name">


                    <select name="lab_category_id"
                            class="form-control mb-3">

                        <option value="">

                            Select Category

                        </option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}">

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>


                    <select name="service_id"
                            class="form-control mb-3">

                        <option value="">

                            Select Service

                        </option>

                        @foreach($services as $service)

                            <option value="{{ $service->id }}">

                                {{ $service->name }}
                                - {{ $service->price }} ETB

                            </option>

                        @endforeach

                    </select>


                    <textarea name="description"
                              class="form-control mb-3"
                              placeholder="Description"></textarea>


                    <input type="number"
                           name="sort_order"
                           class="form-control mb-3"
                           placeholder="Sort Order">


                    <label>

                        <input type="checkbox"
                               name="active">

                        Active

                    </label>


                    <br><br>

                    <button class="btn btn-primary">

                        Save

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
