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

                    {{-- who does this counter service: they get a notification and see it on "Quick Services" --}}
                    <div id="served-by-box" class="mb-3">
                        <label class="small fw-bold mb-1">Done by (for quick / counter services)</label>
                        <select name="served_by" class="form-control">
                            <option value="">Guess from the name</option>
                            <option value="nurse" {{ $service->served_by=='nurse'?'selected':'' }}>Nurse</option>
                            <option value="laboratory" {{ $service->served_by=='laboratory'?'selected':'' }}>Laboratory</option>
                        </select>
                        <small class="text-muted">When the cashier sells this service, these staff are notified and see it on their "Quick Services" list.</small>
                    </div>
                    <script>
                        (function () {
                            var cat = document.querySelector('select[name="category"]'), box = document.getElementById('served-by-box');
                            function t() { box.style.display = (cat.value === 'quick_service') ? '' : 'none'; }
                            cat.addEventListener('change', t); t();
                        })();
                    </script>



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
