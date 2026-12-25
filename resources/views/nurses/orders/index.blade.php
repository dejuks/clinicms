<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            {{-- HEADER --}}
            <div class="card-header bg-primary text-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        Nurse Assigned Orders
                    </h4>

                    {{-- SEARCH --}}
                    <form method="GET"
                          action="{{ route('nurse.orders.index') }}"
                          class="d-flex gap-2">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search patient or date..."
                            value="{{ request('search') }}"
                            style="width:280px"
                        >

                        <button class="btn btn-light">
                            Search
                        </button>

                        <a href="{{ route('nurse.orders.index') }}"
                           class="btn btn-warning">
                            Reset
                        </a>

                    </form>

                </div>

            </div>


            {{-- SUCCESS --}}
            @if(session('success'))
                <div class="alert alert-success m-3">
                    {{ session('success') }}
                </div>
            @endif


            {{-- ERROR --}}
            @if(session('error'))
                <div class="alert alert-danger m-3">
                    {{ session('error') }}
                </div>
            @endif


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
                            <th>Payment</th>
                            <th>Order Status</th>
                            <th width="300">Action</th>
                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                {{-- NUMBER --}}
                                <td>
                                    {{ $orders->firstItem() + $loop->index }}
                                </td>


                                {{-- PATIENT --}}
                                <td>
                                    {{ optional($order->encounter?->patient)->first_name }}
                                    {{ optional($order->encounter?->patient)->middle_name }}
                                </td>


                                {{-- DATE --}}
                                <td>
                                    {{ $order->order_date }}
                                </td>


                                {{-- DOCTOR --}}
                                <td>
                                    Dr.
                                    {{ optional($order->doctor)->first_name }}
                                </td>


                                {{-- PAYMENT STATUS --}}
                                <td>

                                    @if($order->payment_status == 'paid')

                                        <span class="badge bg-success">
                                            Paid
                                        </span>

                                    @elseif($order->payment_status == 'partial')

                                        <span class="badge bg-warning text-dark">
                                            Partial
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            Unpaid
                                        </span>

                                    @endif

                                </td>


                                {{-- ORDER STATUS --}}
                                <td>

                                    @if($order->status == 'completed')

                                        <span class="badge bg-success">
                                            Completed
                                        </span>

                                    @elseif($order->status == 'in_progress')

                                        <span class="badge bg-info">
                                            In Progress
                                        </span>

                                    @elseif($order->status == 'assigned')

                                        <span class="badge bg-primary">
                                            Assigned
                                        </span>

                                    @elseif($order->status == 'pending')

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Unknown
                                        </span>

                                    @endif

                                </td>


                                {{-- ACTIONS --}}
                                <td>

                                    <div class="d-flex flex-wrap gap-2">

                                        {{-- VIEW BUTTON --}}
                                        <a href="{{ route('nurse.orders.show',$order->id) }}"
                                           class="btn btn-info btn-sm">

                                            View

                                        </a>


                                        {{-- IF NOT PAID --}}
                                        @if($order->payment_status != 'paid')

                                            <button
                                                class="btn btn-secondary btn-sm"
                                                disabled>

                                                Waiting Payment

                                            </button>


                                            {{-- START BUTTON --}}
                                        @elseif(in_array($order->status, ['pending','assigned']))

                                            <form method="POST"
                                                  action="{{ route('nurse.orders.start',$order->id) }}">

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-warning btn-sm">

                                                    Start Order

                                                </button>

                                            </form>


                                            {{-- COMPLETE BUTTON --}}
                                        @elseif($order->status == 'in_progress')

                                            <form method="POST"
                                                  action="{{ route('nurse.orders.complete',$order->id) }}">

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-success btn-sm">

                                                    Complete

                                                </button>

                                            </form>


                                            {{-- DONE --}}
                                        @elseif($order->status == 'completed')

                                            <button
                                                class="btn btn-success btn-sm"
                                                disabled>

                                                Done

                                            </button>

                                        @endif

                                    </div>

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

                {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</x-layout>
