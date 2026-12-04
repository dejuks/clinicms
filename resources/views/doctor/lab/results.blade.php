<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">

                <h4>🧪 Laboratory Results</h4>

                <input
                    type="text"
                    id="searchInput"
                    class="form-control w-25"
                    placeholder="Search patient, test, date..."
                >

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover" id="labResultsTable">

                        <thead class="table-light">
                        <tr>
                            <th>Patient</th>
                            <th>Age</th>
                            <th>Sex</th>
                            <th>Tests</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>

                        @forelse($requests as $request)

                            <tr>

                                <td>
                                    {{ $request->patient->first_name }}
                                    {{ $request->patient->middle_name }} {{ $request->patient->last_name }}
                                    <small class="text-muted d-block">{{ optional($request->patient)->patient_code }}{{ optional($request->patient)->phone ? ' · ' . optional($request->patient)->phone : '' }}</small>
                                </td>
                                <td>{{ $request->patient->age ?? '-' }}</td>
                                <td>{{ $request->patient->gender ?? '-' }}</td>

                                <td>
                                    @foreach($request->items as $item)
                                        <span class="badge bg-light text-dark border">
                                            {{ $item->labTest->name }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    {{ ($request->completed_at ?? $request->updated_at)?->timezone('Africa/Addis_Ababa')->format('d M Y') }}
                                </td>

                                <td>
                                    @if($request->status === 'processing')
                                        <span class="badge bg-warning text-dark">
                                            Partial - {{ $request->laboratoryResults->count() }} of {{ $request->items->count() }}
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Completed
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('doctor.lab.result.show', $request->id) }}"
                                       class="btn btn-primary btn-sm">
                                        View Result
                                    </a>

                                    <a href="{{ route('chat.index', array_filter(['new' => 1, 'patients' => [$request->patient_id], 'lab_request' => $request->id, 'users' => $request->laboratorist_id ? [$request->laboratorist_id] : null])) }}"
                                       class="btn btn-outline-primary btn-sm" title="Discuss this result with the laboratory">
                                        <i class="fa fa-comments"></i> Discuss
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7">
                                    No completed laboratory results.
                                </td>
                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

                {{ $requests->links() }}

            </div>

        </div>

    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {

            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#labResultsTable tbody tr');

            rows.forEach(function(row) {

                let text = row.textContent.toLowerCase();

                if (text.indexOf(filter) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }

            });

        });
    </script>

</x-layout>
