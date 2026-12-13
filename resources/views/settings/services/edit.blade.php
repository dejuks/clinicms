<x-layout>

    <div class="container py-4">

        <div class="card">

            <div class="card-header">

                <h4>Edit Service</h4>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('services.update',$service->id) }}">

                    @csrf
                    @method('PUT')

                    <input type="text"
                           name="name"
                           value="{{ $service->name }}"
                           class="form-control mb-3">


                    <select name="category"
                            class="form-control mb-3">

                        <option value="registration"
                            {{ $service->category=='registration'?'selected':'' }}>
                            registration
                        </option>

                        <option value="laboratory"
                            {{ $service->category=='laboratory'?'selected':'' }}>
                            laboratory
                        </option>

                        <option value="pharmacy"
                            {{ $service->category=='pharmacy'?'selected':'' }}>
                            pharmacy
                        </option>

                        <option value="consultation"
                            {{ $service->category=='consultation'?'selected':'' }}>
                            consultation
                        </option>

                        <option value="radiology"
                            {{ $service->category=='radiology'?'selected':'' }}>
                            radiology
                        </option>

                        <option value="procedure"
                            {{ $service->category=='procedure'?'selected':'' }}>
                            procedure
                        </option>

                        <option value="quick_service"
                            {{ $service->category=='quick_service'?'selected':'' }}>
                            quick_service (counter service, no card needed)
                        </option>

                        <option value="other"
                            {{ $service->category=='other'?'selected':'' }}>
                            other
                        </option>

                    </select>


                    <input type="number"
                           name="price"
                           value="{{ $service->price }}"
                           class="form-control mb-3">


                    <textarea name="description"
                              class="form-control mb-3">{{ $service->description }}</textarea>


                    <label>

                        <input type="checkbox"
                               name="is_active"
                            {{ $service->is_active ? 'checked' : '' }}>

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
