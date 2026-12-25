<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0">

            <!-- HEADER -->

            <div class="card-header bg-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">

                        🧪 Incoming Laboratory Requests

                    </h4>

                    <span class="badge bg-primary">

                    {{ $orders->total() }} Records

                </span>

                </div>

            </div>


            <!-- FILTER -->

            <div class="card-body border-bottom">

                <form method="GET">

                    <div class="row">

                        <!-- SEARCH -->

                        <div class="col-md-5">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search patient or doctor..."
                                value="{{ request('search') }}"
                            >

                        </div>


                        <!-- STATUS -->

                        <div class="col-md-3">

                            <select
                                name="status"
                                class="form-control"
                            >

                                <option value="">

                                    All Status

                                </option>

                                <option
                                    value="paid"
                                    {{ request('status')=='paid' ? 'selected' : '' }}
                                >

                                    Unfilled

                                </option>

                                <option
                                    value="completed"
                                    {{ request('status')=='completed' ? 'selected' : '' }}
                                >

                                    Completed

                                </option>

                            </select>

                        </div>


                        <!-- BUTTON -->

                        <div class="col-md-2">

                            <button class="btn btn-primary w-100">

                                Search

                            </button>

                        </div>


                        <!-- RESET -->

                        <div class="col-md-2">

                            <a
                                href="{{ route('laboratorist.lab.index') }}"
                                class="btn btn-secondary w-100"
                            >

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>


            <!-- TABLE -->

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>
                            <th>Patient</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Doctor</th>
                            <th>Tests</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <!-- SERIAL -->

                                <td>

                                    {{ $orders->firstItem() + $loop->index }}

                                </td>


                                <!-- PATIENT -->

                                <td>

                                    <div class="fw-bold">

                                        {{ $order->patient?->first_name }}
                                        {{ $order->patient?->middle_name }} {{ $order->patient?->last_name }}

                                    </div>

                                    <small class="text-muted">

                                        {{ $order->patient?->patient_code }}

                                    </small>

                                </td>
                                <td>{{ $order->patient?->age ?? '-' }}</td>
                                <td>{{ $order->patient?->gender ?? '-' }}</td>


                                <!-- DOCTOR -->

                                <td>

                                    Dr.
                                    {{ $order->doctor?->first_name }}

                                </td>


                                <!-- TESTS -->

                                <td>

                                    @foreach($order->items as $item)

                                        <span
                                            class="badge bg-light text-dark border mb-1"
                                        >

                                        {{ $item->labTest?->name }}

                                    </span>

                                    @endforeach

                                </td>


                                <!-- STATUS -->

                                <td>

                                    @if($order->status == 'paid')

                                        <span class="badge bg-success">

                                        Paid/ Not Filled Result

                                    </span>

                                    @elseif($order->status == 'processing')

                                        <span class="badge bg-warning text-dark">

                                        Partly sent - {{ $order->items->filter(fn ($i) => $i->completed)->count() }} of {{ $order->items->count() }}

                                    </span>

                                    @elseif($order->status == 'completed')

                                        <span class="badge bg-info">

                                        Completed

                                    </span>

                                    @endif

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <a
                                        href="{{ route(
                                        'laboratorist.lab.show',
                                        $order->id
                                    ) }}"
                                        class="btn btn-primary btn-sm"
                                    >

                                        Open Result Form

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="text-center py-4">

                                    No laboratory requests found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>


                <!-- PAGINATION -->

                <div class="mt-3 d-flex justify-content-between align-items-center">

                    <div class="text-muted small">

                        Showing

                        {{ $orders->firstItem() }}

                        to

                        {{ $orders->lastItem() }}

                        of

                        {{ $orders->total() }}

                        results

                    </div>

                    <div>

                        {{ $orders->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
