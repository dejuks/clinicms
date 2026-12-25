<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <!-- HEADER -->
            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center">

                    <h4>
                        Cashier Order List
                    </h4>

                    <span class="badge bg-primary">

                        Total: {{ $orders->total() }}

                    </span>

                </div>

            </div>


            <div class="card-body">

                <!-- FILTER -->

                <form method="GET"
                      action="{{ route('cashier.orders.index') }}"
                      class="mb-4">

                    <div class="row">

                        <div class="col-md-4">

                            <input
                                type="text"
                                name="doctor"
                                class="form-control"
                                placeholder="Search by doctor..."
                                value="{{ request('doctor') }}"
                            >

                        </div>

                        <div class="col-md-2">

                            <button class="btn btn-primary w-100">

                                Search

                            </button>

                        </div>

                        <div class="col-md-2">

                            <a href="{{ route('cashier.orders.index') }}"
                               class="btn btn-secondary w-100">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>


                <!-- TABLE -->

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Patient</th>

                            <th>Date</th>

                            <th>Doctor</th>

                            <th>Nurse</th>

                            <th>Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td>

                                    {{ $orders->firstItem() + $loop->index }}

                                </td>

                                <td>

                                    {{ optional($order->encounter?->patient)->first_name }}

                                    {{ optional($order->encounter?->patient)->middle_name }} {{ optional($order->encounter?->patient)->last_name }}

                                </td>

                                <td>

                                    {{ $order->order_date }}

                                </td>

                                <td>

                                    Dr.

                                    {{ optional($order->doctor)->first_name }}

                                    {{ optional($order->doctor)->last_name }}

                                </td>

                                <td>

                                    {{ optional($order->nurse)->first_name ?? '-' }}

                                </td>

                                <td>

                                    <a
                                        href="{{ route('cashier.orders.show',$order->id) }}"
                                        class="btn btn-info btn-sm"
                                    >

                                        View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center text-muted py-4">

                                    No orders found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                <div class="mt-3">

                    {{ $orders->links('pagination::bootstrap-5') }}

                </div>

            </div>

        </div>

    </div>

</x-layout>
