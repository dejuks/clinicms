<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0">

            {{-- HEADER --}}
            <div class="card-header bg-primary text-white">

                <div class="d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        Laboratory Results
                    </h4>

                    {{-- SEARCH FORM --}}
                    <form method="GET"
                          action="{{ route('doctor.lab.results') }}"
                          class="d-flex gap-2">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search patient or ID..."
                            value="{{ request('search') }}"
                            style="width:250px"
                        >

                        <button class="btn btn-light">
                            Search
                        </button>

                        <a href="{{ route('doctor.lab.results') }}"
                           class="btn btn-warning">
                            Reset
                        </a>

                    </form>

                </div>

            </div>

            {{-- TABLE --}}
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead class="table-light">

                        <tr>

                            <th>ID</th>

                            <th>Patient</th>

                            <th>Doctor</th>

                            <th>Status</th>

                            <th>Total Cost</th>

                            <th>Date</th>

                            <th width="120">Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($requests as $req)

                            <tr>

                                <td>

                                    LAB-{{ $req->id }}

                                </td>

                                <td>

                                    {{ optional($req->patient)->first_name }}
                                    {{ optional($req->patient)->middle_name }} {{ optional($req->patient)->last_name }}
                                    <small class="text-muted d-block">{{ optional($req->patient)->patient_code }}{{ optional($req->patient)->phone ? ' · ' . optional($req->patient)->phone : '' }}</small>

                                </td>

                                <td>

                                    Dr.
                                    {{ optional($req->doctor)->first_name ?? '-' }}

                                </td>

                                <td>

                                    <span class="badge bg-success">

                                        {{ ucfirst($req->status) }}

                                    </span>

                                </td>

                                <td>

                                    {{ number_format($req->total_cost,2) }} ETB

                                </td>

                                <td>

                                    {{ $req->created_at->format('d M Y') }}

                                </td>

                                <td>

                                    <a href="{{ route('doctor.lab.show', $req->id) }}"
                                       class="btn btn-sm btn-info">

                                        View

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center py-4 text-muted">

                                    No laboratory results found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            {{-- PAGINATION --}}
            <div class="card-footer">

                {{ $requests->links() }}

            </div>

        </div>

    </div>

</x-layout>
