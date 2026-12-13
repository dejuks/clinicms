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
