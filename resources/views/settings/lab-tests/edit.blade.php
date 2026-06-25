<x-layout>

    <div class="container py-4">

        <div class="card">

            <div class="card-header">

                <h4>Edit Lab Test</h4>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('lab-tests.update',$test->id) }}">

                    @csrf
                    @method('PUT')


                    <input type="text"
                           name="name"
                           value="{{ $test->name }}"
                           class="form-control mb-3">


                    <select name="lab_category_id"
                            class="form-control mb-3">

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ $test->lab_category_id == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>


                    <select name="service_id"
                            class="form-control mb-3">

                        @foreach($services as $service)

                            <option value="{{ $service->id }}"
                                {{ $test->service_id == $service->id ? 'selected' : '' }}>

                                {{ $service->name }}

                            </option>

                        @endforeach

                    </select>


                    <textarea name="description"
                              class="form-control mb-3">

{{ $test->description }}

</textarea>


                    <input type="number"
                           name="sort_order"
                           value="{{ $test->sort_order }}"
                           class="form-control mb-3">


                    <label>

                        <input type="checkbox"
                               name="active"
                            {{ $test->active ? 'checked' : '' }}>

                        Active

                    </label>


                    <br><br>

                    <button class="btn btn-success">

                        Update

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
