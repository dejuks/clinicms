<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            {{-- HEADER --}}
            <div class="card-header bg-primary text-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        Doctor Orders
                    </h4>

                    {{-- SEARCH --}}
                    <form method="GET"
                          action="{{ route('doctor.orders.index') }}"
                          class="d-flex gap-2">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search patient, doctor, date..."
                            value="{{ request('search') }}"
                            style="width:280px"
                        >

                        <button class="btn btn-light">

                            Search

                        </button>

                        <a href="{{ route('doctor.orders.index') }}"
                           class="btn btn-warning">

                            Reset

                        </a>

                    </form>

                </div>

            </div>


            {{-- TABLE --}}
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Patient</th>

                            <th>Order Date</th>

                            <th>Doctor</th>

                            <th>Nurse</th>

                            <th>Status</th>

                            <th width="120">Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                <td>

                                    {{ optional($order->encounter->patient)->first_name }}
                                    {{ optional($order->encounter->patient)->last_name }}

                                </td>

                                <td>

                                    {{ $order->order_date }}

                                </td>

                                <td>

                                    Dr.
                                    {{ optional($order->doctor)->first_name }}

                                </td>

                                <td>

                                    {{ optional($order->nurse)->first_name ?? '-' }}

                                </td>

                                <td>

                                    @if($order->status == 'completed')

                                        <span class="badge bg-success">

                                            Completed

                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">

                                            Pending

                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <a href="{{ route('doctor.orders.show',$order->id) }}"
                                       class="btn btn-sm btn-info">
                                        View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center py-4 text-muted">

                                    No orders found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- PAGINATION --}}
            <div class="card-footer">

                {{ $orders->links() }}

            </div>

        </div>

    </div>

</x-layout>
