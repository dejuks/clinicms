<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <div class="card-header">

                <h4>

                    Doctor Orders

                </h4>

            </div>

            <div class="card-body">

                <table class="table">

                    <thead>

                    <tr>

                        <th>Patient</th>

                        <th>Date</th>

                        <th>Doctor</th>

                        <th>Nurse</th>

                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($orders as $order)

                        <tr>

                            <td>

                                {{ $order->encounter->patient->first_name }}

                                {{ $order->encounter->patient->last_name }}

                            </td>

                            <td>

                                {{ $order->order_date }}

                            </td>

                            <td>

                                Dr.

                                {{ $order->doctor->first_name }}

                            </td>

                            <td>

                                {{ optional(
                                $order->nurse
                                )->first_name }}

                            </td>

                            <td>

                                <a
                                    href="{{ route(
'doctor.orders.show',
$order->id
) }}"
                                    class="btn btn-info btn-sm"
                                >

                                    View

                                </a>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-layout>
