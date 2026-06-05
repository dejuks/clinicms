<x-layout>

    <div class="container-fluid py-4">

        <div class="card border-0 shadow rounded-4">

            {{-- HEADER --}}
            <div class="card-header bg-white border-0 py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h4 class="fw-bold mb-1">
                            💰 Laboratory Orders
                        </h4>

                        <small class="text-muted">
                            Doctor laboratory payment requests
                        </small>

                    </div>

                    <span class="badge bg-primary px-3 py-2">

                    {{ $orders->total() }} Orders

                </span>

                </div>

            </div>

            {{-- BODY --}}
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover align-middle table-bordered">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Patient</th>

                            <th>Doctor</th>

                            <th>Requested Tests</th>

                            <th>Total Cost</th>

                            <th>Status</th>

                            <th class="text-center">
                                Action
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                {{-- SERIAL NUMBER --}}
                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                {{-- PATIENT --}}
                                <td>

                                    <div class="fw-semibold">

                                        {{ $order->patient->first_name }}
                                        {{ $order->patient->last_name }}

                                    </div>

                                    <small class="text-muted">

                                        Card:
                                        {{ $order->patient->patient_code }}

                                    </small>

                                </td>

                                {{-- DOCTOR --}}
                                <td>

                                <span class="fw-medium">

                                    Dr.
                                    {{ $order->doctor->first_name }}

                                </span>

                                </td>

                                {{-- TESTS --}}
                                <td>

                                    <div class="d-flex flex-wrap gap-1">

                                        @foreach($order->items as $item)

                                            <span
                                                class="badge rounded-pill bg-light text-dark border"
                                            >

                                            {{ $item->labTest->name }}

                                        </span>

                                        @endforeach

                                    </div>

                                </td>

                                {{-- TOTAL --}}
                                <td>

                                <span
                                    class="fw-bold text-success fs-6"
                                >

                                    {{ number_format(
                                        $order->total_cost,
                                        2
                                    ) }}

                                    ETB

                                </span>

                                </td>

                                {{-- STATUS --}}
                                <td>

                                    @if($order->status=='pending')

                                        <span
                                            class="badge bg-warning text-dark px-3 py-2"
                                        >
                                        Pending
                                    </span>

                                    @elseif($order->status=='paid')

                                        <span
                                            class="badge bg-success px-3 py-2"
                                        >
                                        Paid
                                    </span>

                                    @endif

                                </td>

                                {{-- ACTION --}}
                                <td class="text-center">

                                    @if($order->status=='pending')

                                        <form
                                            method="POST"
                                            action="{{ route(
                                            'cashier.lab.pay',
                                            $order->id
                                        ) }}"
                                        >

                                            @csrf

                                            <button
                                                class="btn btn-success btn-sm rounded-pill px-3"
                                            >

                                                💵 Collect Payment

                                            </button>

                                        </form>

                                    @elseif($order->status=='paid')

                                        <a
                                            href="{{ route(
                                            'cashier.lab.receipt',
                                            $order->id
                                        ) }}"
                                            class="btn btn-primary btn-sm"
                                        >

                                            🧾 View Receipt

                                        </a>

                                    @else

                                        <button
                                            class="btn btn-light btn-sm rounded-pill"
                                            disabled
                                        >

                                            Completed

                                        </button>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7">

                                    <div class="text-center py-5">

                                        <h6 class="text-muted">

                                            No laboratory orders found.

                                        </h6>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                {{-- PAGINATION --}}
                <div class="mt-3">

                    {{ $orders->links() }}

                </div>

            </div>

        </div>

    </div>

</x-layout>
