<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <div class="card-header
bg-success text-white">

                <h4>

                    Order Sheet Detail

                </h4>

            </div>

            <div class="card-body">

                <h5>

                    Patient:

                    {{ $order->encounter->patient->first_name }}

                    {{ $order->encounter->patient->last_name }}

                </h5>

                <hr>

                <p>

                    <strong>Date:</strong>

                    {{ $order->order_date }}

                </p>

                <p>

                    <strong>Doctor:</strong>

                    Dr.

                    {{ $order->doctor->first_name }}

                </p>

                <p>

                    <strong>Nurse:</strong>

                    {{ optional(
                    $order->nurse
                    )->first_name }}

                </p>

                <hr>

                <h5>

                    Clinical Orders

                </h5>

                <pre>

{{ $order->order_text }}

</pre>

            </div>

        </div>

    </div>

</x-layout>
