<x-layout>

    <div class="container-fluid py-4">

        @if(session('success'))

            <div class="alert alert-success shadow-sm rounded-3 border-0">

                <i class="fa fa-circle-check me-2"></i>{{ session('success') }}

            </div>

        @endif

        <form
            method="POST"
            action="{{ route(
'laboratorist.lab.save',
$labRequest->id
) }}"
        >

            @csrf

            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">

                <div class="card-header bg-white border-0 py-4 px-4">

                    <h4 class="fw-bold text-dark mb-0">

                        🧪 Laboratory Result Entry

                    </h4>

                    <p class="mb-0 mt-1"><strong>{{ $labRequest->patient?->first_name }} {{ $labRequest->patient?->middle_name }} {{ $labRequest->patient?->last_name }}</strong> &middot; Age: {{ $labRequest->patient?->age ?? '-' }} &middot; Sex: {{ $labRequest->patient?->gender ?? '-' }} &middot; {{ $labRequest->patient?->patient_code }}</p>
                    <p class="text-muted small mb-0 mt-1">Enter and review test results below</p>

                    <a href="{{ route('chat.index', array_filter(['new' => 1, 'patients' => [$labRequest->patient_id], 'lab_request' => $labRequest->id, 'users' => $labRequest->doctor_id ? [$labRequest->doctor_id] : null])) }}"
                       class="btn btn-outline-primary btn-sm mt-2">
                        <i class="fa fa-comments"></i> Discuss with doctor
                    </a>

                </div>

                <div class="card-body p-4 pt-0">

                    <div class="table-responsive">

                        <table
                            class="table table-hover align-middle mb-0"
                        >

                            <thead>

                            <tr class="text-uppercase text-muted small border-bottom">

                                <th class="fw-semibold py-3">#</th>

                                <th class="fw-semibold py-3">Test</th>

                                <th class="fw-semibold py-3">Result</th>

                                <th class="fw-semibold py-3">Unit</th>

                                <th class="fw-semibold py-3">Range</th>

                                <th class="fw-semibold py-3">Remarks</th>

                                <th class="fw-semibold py-3">Status</th>

                            </tr>

                            </thead>

                            <tbody>

@foreach($labRequest->items as $item)

    @php
        $existing = $item->laboratoryResult;
    @endphp

    <tr>

        <td width="50">

            <span class="fw-semibold text-muted">
                {{ $loop->iteration }}
            </span>

        </td>

        <td width="200">

            <span class="fw-bold text-dark">

                <i class="fa fa-vial text-primary me-1"></i>
                {{ $item->labTest?->name }}

            </span>

        </td>

        {{-- RESULT --}}
        <td style="min-width:250px;">

            <textarea
                class="form-control auto-expand rounded-3"
                name="results[{{ $item->id }}]"
                rows="5"
                placeholder="Enter laboratory result..."
            >{{ old('results.'.$item->id, $existing?->result) }}</textarea>

        </td>

        {{-- UNIT --}}
        <td width="150">

            <input
                type="text"
                class="form-control rounded-3"
                name="units[{{ $item->id }}]"
                value="{{ old('units.'.$item->id, $existing?->unit) }}"
                placeholder="Unit"
            >

        </td>

        {{-- RANGE --}}
        <td width="180">

            <input
                type="text"
                class="form-control rounded-3"
                name="ranges[{{ $item->id }}]"
                value="{{ old('ranges.'.$item->id, $existing?->reference_range) }}"
                placeholder="Reference Range"
            >

        </td>

        {{-- REMARKS --}}
        <td width="200">

            <textarea
                class="form-control rounded-3"
                name="remarks[{{ $item->id }}]"
                rows="3"
                placeholder="Remarks"
            >{{ old('remarks.'.$item->id, $existing?->remarks) }}</textarea>

        </td>

        {{-- STATUS --}}
        <td width="120">

            @if($existing)

                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">

                    <i class="fa fa-check-circle me-1"></i>Completed

                </span>

            @else

                <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">

                    <i class="fa fa-clock me-1"></i>Pending

                </span>

            @endif

        </td>

    </tr>

@endforeach

</tbody>

                        </table>

                    </div>

                </div>

                <div class="card-footer bg-white border-0 px-4 pb-4">

                    <button
                        class="btn btn-success rounded-pill px-4 py-2 fw-semibold shadow-sm"
                    >

                        💾 Save Results

                    </button>

                </div>

            </div>

        </form>

    </div>

</x-layout>