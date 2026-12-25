<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            <div class="card-header d-flex
justify-content-between">

                <h4>Patient Visits</h4>

                <a
                    href="{{ route(
'doctor.visits.create'
) }}"

                    class="btn btn-primary"
                >

                    New Visit

                </a>

            </div>

            <div class="card-body">

                <table class="table">

                    <thead>

                    <tr>

                        <th>Patient</th>

                        <th>Doctor</th>

                        <th>Date</th>

                        <th>Type</th>

                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                    </thead>

                    <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                    </thead>

                    <tbody>

                    @foreach($visits as $visit)

                        <tr>

                            <td>
                                {{ $visit->patient?->first_name }}
                                {{ $visit->patient?->middle_name }} {{ $visit->patient?->last_name }}
                            </td>

                            <td>
                                Dr. {{ $visit->doctor?->first_name }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $visit->visit_date
                                )->format('d M Y H:i') }}
                            </td>

                            <td>
                                {{ $visit->visit_type ?? 'General' }}
                            </td>

                            <td>

        <span class="badge bg-success">

            {{ ucfirst($visit->status) }}

        </span>

                            </td>

                            <td>

                                <a
                                    href="{{ route(
            'doctor.visits.show',
            $visit->id
        ) }}"
                                    class="btn btn-sm btn-info"
                                >

                                    View Details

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
