<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 mx-auto"
             style="max-width:750px;">

            <div class="card-body p-5">

                <div class="text-center mb-4">

                    <h3 class="fw-bold">

                        Niyana Medium Clinic

                    </h3>

                    <p class="text-muted mb-1">

                        LABORATORY PAYMENT RECEIPT

                    </p>

                    <small>

                        {{ now()->format('d M Y H:i') }}

                    </small>

                </div>

                <hr>

                <div class="row mb-4">

                    <div class="col-md-6">

                        <strong>Patient</strong>

                        <p>

                            {{ $labRequest->patient?->first_name }}
                            {{ $labRequest->patient?->middle_name }} {{ $labRequest->patient?->last_name }}

                        </p>

                    </div>

                    <div class="col-md-6 text-md-end">

                        <strong>Doctor</strong>

                        <p>

                            {{ $labRequest->doctor?->name }}

                        </p>

                    </div>

                </div>

                <table class="table">

                    <thead class="table-light">

                    <tr>

                        <th>Test</th>

                        <th class="text-end">
                            Price
                        </th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($labRequest->items as $item)

                        <tr>

                            <td>

                                {{ $item->labTest?->name }}

                            </td>

                            <td class="text-end">

                                {{ number_format(
                                    $item->price,
                                    2
                                ) }}

                                ETB

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

                <div class="text-end mt-4">

                    <h4 class="fw-bold text-success">

                        TOTAL:

                        {{ number_format(
                            $labRequest->total_cost,
                            2
                        ) }}

                        ETB

                    </h4>

                </div>

                <hr>

                <div class="d-flex justify-content-between">

                <span>

                    Status:

                    <strong class="text-success">

                        PAID

                    </strong>

                </span>

                    <span>

                    Cashier:

                    {{ auth()->user()->first_name .' ' . auth()->user()->last_name }}

                </span>

                </div>

                <div class="text-center mt-5">

                    <button
                        onclick="window.print()"
                        class="btn btn-success"
                    >

                        🖨 Print Receipt

                    </button>

                </div>

            </div>

        </div>

    </div>

</x-layout>
