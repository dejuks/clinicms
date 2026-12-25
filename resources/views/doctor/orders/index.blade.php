<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-primary text-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        <i class="fa fa-file-medical me-2"></i>
                        Doctor Orders Management
                    </h4>

                    <form
                        method="GET"
                        action="{{ route('doctor.orders.index') }}"
                        class="d-flex gap-2">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search patient, doctor..."
                            value="{{ request('search') }}"
                            style="width:300px">

                        <button class="btn btn-light">
                            Search
                        </button>

                        <a
                            href="{{ route('doctor.orders.index') }}"
                            class="btn btn-warning">

                            Reset

                        </a>

                    </form>

                </div>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle mb-0">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Patient</th>

                            <th>Order Date</th>

                            <th>Doctor</th>

                            <th>Nurse</th>

                            <th>Amount</th>

                            <th>Paid</th>

                            <th>Balance</th>

                            <th>Payment</th>

                            <th>Status</th>

                            <th width="220">
                                Actions
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>

                                    <strong>

                                        {{ optional($order->encounter?->patient)->first_name }}
                                        {{ optional($order->encounter?->patient)->middle_name }}
                                        {{ optional($order->encounter?->patient)->last_name }}
                                        <small class="text-muted d-block">{{ optional($order->encounter?->patient)->patient_code }}{{ optional($order->encounter?->patient)->phone ? ' · ' . optional($order->encounter?->patient)->phone : '' }}</small>

                                    </strong>

                                </td>

                                <td>

                                    {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}

                                </td>

                                <td>

                                    Dr.
                                    {{ optional($order->doctor)->first_name }}

                                </td>

                                <td>

                                    {{ optional($order->nurse)->first_name ?? '-' }}

                                </td>

                                <td>

                                    {{ number_format($order->amount ?? 0,2) }}
                                    ETB

                                </td>

                                <td>

                                    {{ number_format($order->paid_amount ?? 0,2) }}
                                    ETB

                                </td>

                                <td>

                                    {{ number_format($order->balance ?? 0,2) }}
                                    ETB

                                </td>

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

                                <td>

                                    @if($order->status == 'completed')

                                        <span class="badge bg-success">
                                            Completed
                                        </span>

                                    @elseif($order->status == 'assigned')

                                        <span class="badge bg-info">
                                            Assigned
                                        </span>

                                    @elseif($order->status == 'in_progress')

                                        <span class="badge bg-primary">
                                            In Progress
                                        </span>

                                    @elseif($order->status == 'cancelled')

                                        <span class="badge bg-danger">
                                            Cancelled
                                        </span>

                                    @else

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @endif

                                </td>

                                <td>

                                    <div class="btn-group">

                                        <a
                                            href="{{ route('doctor.orders.show',$order->id) }}"
                                            class="btn btn-info btn-sm">

                                            <i class="fa fa-eye"></i>

                                        </a>

                                        <a
                                            href="{{ route('doctor.orders.edit',$order->id) }}"
                                            class="btn btn-warning btn-sm">

                                            <i class="fa fa-edit"></i>

                                        </a>

                                        <form
                                            action="{{ route('doctor.orders.destroy',$order->id) }}"
                                            method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this order?')">

                                                <i class="fa fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="11"
                                    class="text-center py-5">

                                    No Orders Found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="card-footer">

                {{ $orders->links() }}

            </div>

        </div>

    </div>

</x-layout>