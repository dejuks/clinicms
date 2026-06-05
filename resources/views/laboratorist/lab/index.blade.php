<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0">

            <div class="card-header">

                <h4>

                    🧪 Incoming Paid Laboratory Requests

                </h4>

            </div>

            <div class="card-body">

                <table class="table table-hover">

                    <thead>

                    <tr>

                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Tests</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($orders as $order)

                        <tr>

                            <td>

                                {{ $order->patient->first_name }}
                                {{ $order->patient->last_name }}

                            </td>

                            <td>

                                Dr.
                                {{ $order->doctor->first_name }}

                            </td>

                            <td>

                                @foreach($order->items as $item)

                                    <span class="badge bg-light text-dark">

{{ $item->labTest->name }}

</span>

                                @endforeach

                            </td>

                            <td>

<span class="badge bg-success">

Paid

</span>

                            </td>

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

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-layout>
