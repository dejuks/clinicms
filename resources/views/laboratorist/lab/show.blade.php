<x-layout>

    <div class="container-fluid py-4">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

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

            <div class="card shadow border-0 rounded-4">

                <div class="card-header bg-white">

                    <h4>

                        🧪 Laboratory Result Entry

                    </h4>

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table
                            class="table table-bordered align-middle"
                        >

                            <thead class="table-light">

                            <tr>

                                <th>#</th>

                                <th>Test</th>

                                <th>Result</th>

                                <th>Unit</th>

                                <th>Range</th>

                                <th>Remarks</th>

                                <th>Status</th>

                            </tr>

                            </thead>

                            <tbody>

                            @foreach($labRequest->items as $item)

                                @php
                                    $existing = $item->laboratoryResult;
                                @endphp

                                <tr>

                                    <td>

                                        {{ $loop->iteration }}

                                    </td>

                                    <td>

                                        <strong>

                                            {{ $item->labTest->name }}

                                        </strong>

                                    </td>

                                    <td>

                                        <input
                                            type="text"
                                            class="form-control"

                                            name="results[{{ $item->id }}]"

                                            value="{{ old(
'results.'.$item->id,
$existing?->result
) }}"

                                            placeholder="Result"
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="text"
                                            class="form-control"

                                            name="units[{{ $item->id }}]"

                                            value="{{ old(
'units.'.$item->id,
$existing?->unit
) }}"

                                            placeholder="Unit"
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="text"
                                            class="form-control"

                                            name="ranges[{{ $item->id }}]"

                                            value="{{ old(
'ranges.'.$item->id,
$existing?->reference_range
) }}"

                                            placeholder="Range"
                                        >

                                    </td>

                                    <td>

                                        <input
                                            type="text"
                                            class="form-control"

                                            name="remarks[{{ $item->id }}]"

                                            value="{{ old(
'remarks.'.$item->id,
$existing?->remarks
) }}"

                                            placeholder="Remarks"
                                        >

                                    </td>

                                    <td>

                                        @if($existing)

                                            <span class="badge bg-success">

Completed

</span>

                                        @else

                                            <span class="badge bg-warning text-dark">

Pending

</span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

                <div class="card-footer bg-white">

                    <button
                        class="btn btn-success"
                    >

                        💾 Save Results

                    </button>

                </div>

            </div>

        </form>

    </div>

</x-layout>
