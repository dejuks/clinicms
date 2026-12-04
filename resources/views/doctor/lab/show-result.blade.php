<x-layout>

    <div class="container py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-white">

                <div class="d-flex justify-content-between">

                    <div>

                        <h4>

                            🧪 Laboratory Result Report

                        </h4>

                    </div>

                    <div>

<span class="badge bg-success">

Completed

</span>

                    </div>

                </div>

            </div>

            <div class="card-body">

                <div class="row mb-4">

                    <div class="col-md-4">

                        Patient:

                        <strong>

                            {{ $labRequest->patient->first_name }}

                            {{ $labRequest->patient->middle_name }} {{ $labRequest->patient->last_name }}
                            <small class="text-muted d-block">Age: {{ $labRequest->patient->age ?? '-' }} &middot; Sex: {{ $labRequest->patient->gender ?? '-' }} &middot; {{ $labRequest->patient->patient_code }}{{ $labRequest->patient->phone ? ' · ' . $labRequest->patient->phone : '' }}</small>

                        </strong>

                    </div>

                    <div class="col-md-4">

                        Card:

                        <strong>

                            {{ $labRequest->patient->patient_code }}

                        </strong>

                    </div>

                    <div class="col-md-4">

                        Date:

                        <strong>

                            {{ $labRequest->completed_at?->format('d M Y') }}

                        </strong>

                    </div>

                </div>

                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>

                            <th>Test</th>

                            <th>Result</th>

                            <th>Unit</th>

                            <th>Reference Range</th>

                            <th>Remarks</th>

                        </tr>

                        </thead>

                        <tbody>

                        @foreach($labRequest->items as $item)

                            @php
                                $result =
                                $item->laboratoryResult;
                            @endphp

                            <tr>

                                <td>

                                    {{ $loop->iteration }}

                                </td>

                                <td>

                                    {{ $item->labTest->name }}

                                </td>

                                <td>

                                    <strong>

                                        {{ $result?->result ?? '-' }}

                                    </strong>

                                </td>

                                <td>

                                    {{ $result?->unit ?? '-' }}

                                </td>

                                <td>

                                    {{ $result?->reference_range ?? '-' }}

                                </td>

                                <td>

                                    {{ $result?->remarks ?? '-' }}

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-layout>
