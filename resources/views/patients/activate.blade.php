<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <div class="card-header bg-success text-white">

                <h4>

                    Free Patient Activation

                </h4>

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>

                        <th>Patient Name</th>

                        <td>

                            {{ $patient->first_name }}

                            {{ $patient->middle_name }} {{ $patient->last_name }}

                        </td>

                    </tr>

                    <tr>

                        <th>Patient Code</th>

                        <td>

                            {{ $patient->patient_code }}

                        </td>

                    </tr>

                    <tr>

                        <th>Status</th>

                        <td>

                            Returned within 15 days

                        </td>

                    </tr>

                    <tr>

                        <th>Payment</th>

                        <td>

                            FREE

                        </td>

                    </tr>

                </table>


                <form method="POST"
                      action="{{ route('patients.activate.submit',$patient->id) }}">

                    @csrf

                    <button class="btn btn-success">

                        Activate Patient

                    </button>

                    <a href="{{ route('patients.index') }}"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

</x-layout>
