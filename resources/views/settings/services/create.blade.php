<x-layout>

    <div class="container py-4">

        <div class="card">

            <div class="card-header">

                <h4>Create Service</h4>

            </div>

            <div class="card-body">

                <form method="POST"
                      action="{{ route('services.store') }}">

                    @csrf

                    <input type="text"
                           name="name"
                           class="form-control mb-3"
                           placeholder="Service name">


                    <select name="category"
                            class="form-control mb-3">

                        <option>registration</option>
                        <option>laboratory</option>
                        <option>pharmacy</option>
                        <option>consultation</option>
                        <option>radiology</option>
                        <option>procedure</option>
                        <option value="quick_service">quick_service (counter service, no card needed)</option>
                        <option>other</option>

                    </select>

                    {{-- who does this counter service: they get a notification and see it on "Quick Services" --}}
                    <div id="served-by-box" class="mb-3">
                        <label class="small fw-bold mb-1">Done by (for quick / counter services)</label>
                        <select name="served_by" class="form-control">
                            <option value="">Guess from the name</option>
                            <option value="nurse" {{ old('served_by')=='nurse'?'selected':'' }}>Nurse</option>
                            <option value="laboratory" {{ old('served_by')=='laboratory'?'selected':'' }}>Laboratory</option>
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
                           step="0.01"
                           name="price"
                           class="form-control mb-3"
                           placeholder="Price">


                    <textarea name="description"
                              class="form-control mb-3"
                              placeholder="Description"></textarea>


                    <label>

                        <input type="checkbox"
                               name="is_active">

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
