<x-layout>

    <div class="container py-4">

        <div class="card shadow">

            <div class="card-header">

                <h4>

                    Laboratory Requests

                </h4>

            </div>

            <div class="card-body">

                <table class="table">

                    <thead>

                    <tr>

                        <th>ID</th>

                        <th>Patient</th>

                        <th>Doctor</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                    </thead>

                    <tbody>

                    @foreach($requests as $req)

                        <tr>

                            <td>

                                {{ $req->id }}

                            </td>

                            <td>

                                {{ $req->patient->first_name }}

                                {{ $req->patient->last_name }}

                            </td>

                            <td>

                                Dr.

                                {{ $req->doctor->first_name }}

                            </td>

                            <td>

<span class="badge bg-warning">

{{ ucfirst(
$req->status
) }}

</span>

                            </td>

                            <td>

                                <a
                                    href="{{ route(
'doctor.lab.show',
$req->id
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
