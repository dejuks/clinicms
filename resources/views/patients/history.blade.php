<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h4>

                    Patient Activation History

                </h4>

            </div>

            <div class="card-body">

                <h5>

                    {{ $patient->first_name }}
                    {{ $patient->middle_name }} {{ $patient->last_name }}

                </h5>

                <table class="table table-bordered">

                    <thead>

                    <tr>

                        <th>Date</th>

                        <th>Type</th>

                        <th>Amount</th>

                        <th>Expires</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($patient->activations as $a)

                        <tr>

                            <td>

                                {{ $a->activated_at }}

                            </td>

                            <td>

                                {{ $a->activation_type }}

                            </td>

                            <td>

                                {{ $a->amount }} ETB

                            </td>

                            <td>

                                {{ $a->expires_at }}

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-layout>
