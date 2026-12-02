<x-layout>

<div class="container py-4">

    <div class="card shadow border-0">

        <div class="card-header bg-warning">

            <h4>Edit Doctor Order Sheet</h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('doctor.orders.update',$order->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Order Date</label>

                        <input
                            type="date"
                            name="order_date"
                            value="{{ $order->order_date }}"
                            class="form-control">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Assign Nurse</label>

                        <select
                            name="nurse_id"
                            class="form-control">

                            <option value="">
                                Select Nurse
                            </option>

                            @foreach($nurses as $nurse)

                                <option
                                    value="{{ $nurse->id }}"
                                    @selected(
                                        $order->nurse_id ==
                                        $nurse->id
                                    )>

                                    {{ $nurse->first_name }}
                                    {{ $nurse->last_name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-12 mb-3">

                        <label>Doctor Orders</label>

                        <textarea
                            name="order_text"
                            rows="8"
                            class="form-control">{{ $order->order_text }}</textarea>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Amount</label>

                        <input
                            type="number"
                            step="0.01"
                            name="amount"
                            value="{{ $order->amount }}"
                            class="form-control">

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>Status</label>

                        <select
                            name="status"
                            class="form-control">

                            <option value="pending" @selected($order->status === 'pending')>Pending</option>
                            <option value="assigned" @selected($order->status === 'assigned')>Assigned</option>
                            <option value="in_progress" @selected($order->status === 'in_progress')>In Progress</option>
                            <option value="completed" @selected($order->status === 'completed')>Completed</option>
                            <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>

                        </select>

                    </div>

                </div>

                <button
                    class="btn btn-success">

                    Update Order

                </button>

            </form>

        </div>

    </div>

</div>

</x-layout>