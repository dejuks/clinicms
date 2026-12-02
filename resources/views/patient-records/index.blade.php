<x-layout>

    <div class="container-fluid mt-3">

        <div class="d-flex justify-content-between mb-3">
            <div>
                <h4>🩺 Patient History</h4>
                <small>{{ $patient->first_name }} {{ $patient->middle_name }} {{ $patient->last_name }}</small>
            </div>

            <a href="{{ route('nurse.assessment.create', $patient->id) }}"
               class="btn btn-primary">
                ➕ Add Record
            </a>
        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <table class="table table-hover">

                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Role</th>
                        <th>Vitals</th>
                        <th>Action</th>
                    </tr>
                    </thead>

                    <tbody>

                    @foreach($records as $r)

                        <tr>
                            <td>{{ $r->created_at->format('d M Y') }}</td>

                            <td>
                            <span class="badge bg-secondary">
                                {{ ucfirst($r->role) }}
                            </span>
                            </td>

                            <td>
                                🌡 {{ $r->temperature }} |
                                ❤️ {{ $r->blood_pressure }} |
                                💓 {{ $r->pulse }} |
                                RR {{ $r->respiratory_rate ?: '-' }} |
                                SpO2 {{ $r->oxygen_saturation ?: '-' }}
                            </td>

                            <td>
                                <a href="{{ route('patient.records.show', $r->id) }}"
                                   class="btn btn-sm btn-outline-primary">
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
