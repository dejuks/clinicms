<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <div class="card-header bg-primary text-white">

                <h4>Order Details</h4>

            </div>

            <div class="card-body">
                @if(session('success'))
                    <script>
                        alert("{{ session('success') }}");
                    </script>
                @endif

                @if(session('error'))
                    <script>
                        alert("{{ session('error') }}");
                    </script>
                @endif
                <table class="table table-bordered">

                    <tr>
                        <th>Patient</th>
                        <td>
                            {{ $order->encounter?->patient?->first_name }}
                            {{ $order->encounter?->patient?->middle_name }} {{ $order->encounter?->patient?->last_name }}
                        </td>
                    </tr>

                    <tr>
                        <th>Doctor</th>
                        <td>
                            Dr. {{ $order->doctor?->first_name }}
                        </td>
                    </tr>

                    <tr>
                        <th>Nurse</th>
                        <td>
                            {{ optional($order->nurse)->first_name }}
                        </td>
                    </tr>

                    <tr>
                        <th>Order Date</th>
                        <td>
                            {{ $order->order_date }}
                        </td>
                    </tr>

                    <tr>
                        <th>Order Instructions</th>
                        <td>
                            {{ $order->order_text }}
                        </td>
                    </tr>

                    <tr>
                        <th>Amount</th>
                        <td>
                            {{ number_format($order->amount,2) }} ETB
                        </td>
                    </tr>

                    <tr>
                        <th>Payment Status</th>
                        <td>

                            @if($order->payment_status == 'paid')

                                <span class="badge bg-success">

                                    Paid

                                </span>

                            @else

                                <span class="badge bg-danger">

                                    Unpaid

                                </span>

                            @endif

                        </td>
                    </tr>

                    <tr>
                        <th>Order Status</th>
                        <td>

                            {{ ucfirst($order->status) }}

                        </td>
                    </tr>

                </table>


                {{-- ACTIONS --}}

                <div class="mt-4">

                    {{-- waiting payment --}}
                    @if($order->payment_status != 'paid')

                        <button
                            class="btn btn-secondary"
                            disabled
                        >
                            Waiting Payment
                        </button>


                        {{-- start work --}}
                    @elseif($order->status == '' || $order->status == 'assigned')

                        <form method="POST"
                              action="{{ route('nurse.orders.start',$order->id) }}">

                            @csrf

                            <button class="btn btn-warning">

                                Start Order

                            </button>

                        </form>


                        {{-- complete work --}}
                    @elseif($order->status == 'in_progress')

                        <form method="POST"
                              action="{{ route('nurse.orders.complete',$order->id) }}">

                            @csrf

                            <button class="btn btn-success">

                                Mark Completed

                            </button>

                        </form>


                        {{-- finished --}}
                    @elseif($order->status == 'completed')

                        <button
                            class="btn btn-success"
                            disabled
                        >
                            Completed
                        </button>

                    @endif

                </div>

            </div>

        </div>

    </div>

</x-layout>
