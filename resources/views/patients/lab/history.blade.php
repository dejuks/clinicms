<x-layout>

    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="card border-0 shadow rounded-4 mb-4">

            <div class="card-body">

                <h4 class="fw-bold mb-1">

                    🧪 Paid Laboratory Requests

                </h4>

                <small class="text-muted">

                    Patient:
                    {{ $patient->first_name }}
                    {{ $patient->middle_name }} {{ $patient->last_name }}

                </small>

            </div>

        </div>

        {{-- TABLE --}}
        <div class="card border-0 shadow rounded-4">

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        class="table table-hover align-middle"
                    >

                        <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Date</th>

                            <th>Doctor</th>

                            <th>Laboratory Tests</th>

                            <th>Total</th>

                            <th>Status</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                <td>

                                    {{ $order->created_at
                                        ->format('d M Y')
                                    }}

                                </td>

                                <td>

                                    Dr.
                                    {{ $order->doctor?->first_name }}

                                </td>

                                <td>

                                    <div
                                        class="d-flex flex-wrap gap-1"
                                    >

                                        @foreach(
                                            $order->items
                                            as $item
                                        )

                                            <span
                                                class="badge
                                            bg-light
                                            text-dark
                                            border"
                                            >

                                            {{
                                            $item
                                            ->labTest
                                            ->name
                                            }}

                                        </span>

                                        @endforeach

                                    </div>

                                </td>

                                <td>

                                    <strong
                                        class="text-success"
                                    >

                                        {{
                                        number_format(
                                        $order->total_cost,
                                        2
                                        )
                                        }}

                                        ETB

                                    </strong>

                                </td>

                                <td>

                                <span
                                    class="badge
                                    bg-success"
                                >

                                    Paid

                                </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div
                                        class="text-center py-5"
                                    >

                                        No paid laboratory
                                        requests found.

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="mt-3">

                    {{ $orders->links() }}

                </div>

            </div>

        </div>

    </div>

</x-layout>
