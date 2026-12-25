<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header
bg-primary text-white">

                <h4>

                    📝 Doctor Order Sheet

                </h4>

            </div>

            <div class="card-body">

                <div class="mb-4">

                    <h5>

                        Patient:

                        {{ $encounter->patient?->first_name }}

                        {{ $encounter->patient?->middle_name }} {{ $encounter->patient?->last_name }}

                    </h5>

                    <small>

                        Encounter #

                        {{ $encounter->id }}

                    </small>

                </div>

                <form
                    method="POST"
                    action="{{ route('doctor.orders.store', ['encounter' => $encounter->id]) }}"
                >     @csrf
                    <div class="mb-3">
                        <label>
                            Order Date
                        </label>

                        <input
                            type="date"
                            name="order_date"
                            value="{{ now()->format('Y-m-d') }}"
                            class="form-control"
                            required
                        >

                    </div>

                    <div class="mb-3">

                        <label>

                            Assign Nurse

                        </label>

                        <select
                            name="nurse_id"
                            class="form-control"
                        >

                            <option value="">

                                Select Nurse

                            </option>

                            @foreach($nurses as $nurse)

                                <option
                                    value="{{ $nurse->id }}"
                                >

                                    {{ $nurse->first_name }}

                                    {{ $nurse->last_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-4">

                        <label>

                            Doctor Orders

                        </label>

                        <textarea
                            name="order_text"
                            rows="10"
                            class="form-control"
                            required
                            placeholder="CBC, IV fluids, medications..."
                        ></textarea>

                    </div>

                    <button
                        class="btn btn-success"
                    >

                        Save Order Sheet

                    </button>

                </form>

            </div>

        </div>

    </div>

</x-layout>
