<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-white">

                <h4>

                    🧪 Laboratory Results

                </h4>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead class="table-light">

                        <tr>

                            <th>Patient</th>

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

                                    {{ $request->patient->last_name }}

                                </td>

                                <td>

                                    @foreach($request->items as $item)

                                        <span
                                            class="badge bg-light text-dark border"
                                        >

{{ $item->labTest->name }}

</span>

                                    @endforeach

                                </td>

                                <td>

                                    {{ $request->completed_at?->format('d M Y') }}

                                </td>

                                <td>

<span class="badge bg-success">

Completed

</span>

                                </td>

                                <td>

                                    <a
                                        href="{{ route(
'doctor.lab.result.show',
$request->id
) }}"
                                        class="btn btn-primary btn-sm"
                                    >

                                        View Result

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5">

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

</x-layout>
