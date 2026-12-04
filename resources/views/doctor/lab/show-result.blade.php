<x-layout>
    @php
        $p = $labRequest->patient;
        $tz = 'Africa/Addis_Ababa';
        $total = $labRequest->items->count();
        $done = $labRequest->items->filter(fn ($i) => $i->laboratoryResult)->count();
        $resultDate = $labRequest->completed_at
            ?? $labRequest->items->map(fn ($i) => optional($i->laboratoryResult)->result_date)->filter()->max();
    @endphp

    <style>
        .lab-report .info-label { color: #6c757d; font-size: 12px; text-transform: uppercase; letter-spacing: .03em; }
        .lab-report .info-value { font-weight: 600; font-size: 15px; }
        .lab-report .result-text { white-space: pre-line; font-weight: 600; }
        @media print {
            .sidebar, .header, .no-print { display: none !important; }
            .page-wrapper { margin: 0 !important; padding: 0 !important; }
            .lab-report { box-shadow: none !important; border: 0 !important; }
            body { background: #fff !important; }
        }
    </style>

    <div class="container-fluid py-3">

        <div class="card shadow-sm border-0 rounded-4 lab-report">

            {{-- HEADER --}}
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                <div>
                    <h4 class="mb-0">🧪 Laboratory Result Report</h4>
                    <small class="text-muted">Lab request #{{ $labRequest->id }}</small>
                </div>

                <div class="d-flex align-items-center flex-wrap" style="gap: 6px;">
                    @if($done >= $total && $total > 0)
                        <span class="badge bg-success">Completed</span>
                    @elseif($done > 0)
                        <span class="badge bg-warning text-dark">Partial - {{ $done }} of {{ $total }} tests</span>
                    @else
                        <span class="badge bg-secondary">Waiting for results</span>
                    @endif

                    <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print">
                        <i class="fa fa-print"></i> Print
                    </button>
                    <a href="{{ route('chat.index', array_filter(['new' => 1, 'patients' => [$labRequest->patient_id], 'lab_request' => $labRequest->id, 'users' => $labRequest->laboratorist_id ? [$labRequest->laboratorist_id] : null])) }}"
                       class="btn btn-sm btn-outline-primary no-print">
                        <i class="fa fa-comments"></i> Discuss with lab
                    </a>
                    <a href="{{ route('doctor.lab.results') }}" class="btn btn-sm btn-light no-print">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>

            <div class="card-body">

                {{-- PATIENT + REQUEST INFO (each item once) --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4 col-lg-3">
                        <div class="info-label">Patient</div>
                        <div class="info-value">{{ $p->first_name }} {{ $p->middle_name }} {{ $p->last_name }}</div>
                    </div>
                    <div class="col-6 col-md-2 col-lg-2">
                        <div class="info-label">Card No.</div>
                        <div class="info-value">{{ $p->patient_code }}</div>
                    </div>
                    <div class="col-3 col-md-1">
                        <div class="info-label">Age</div>
                        <div class="info-value">{{ $p->age ?? '-' }}</div>
                    </div>
                    <div class="col-3 col-md-1">
                        <div class="info-label">Sex</div>
                        <div class="info-value">{{ $p->gender ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="info-label">Phone</div>
                        <div class="info-value">
                            @if($p->phone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $p->phone) }}">{{ $p->phone }}</a>
                            @else
                                -
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-2 col-lg-3">
                        <div class="info-label">Address</div>
                        <div class="info-value">{{ $p->address ?: '-' }}</div>
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <div class="info-label">Requested by</div>
                        <div class="info-value">Dr. {{ optional($labRequest->doctor)->first_name }} {{ optional($labRequest->doctor)->last_name }}</div>
                    </div>
                    <div class="col-6 col-md-2 col-lg-2">
                        <div class="info-label">Requested</div>
                        <div class="info-value">{{ ($labRequest->requested_at ?? $labRequest->created_at)?->timezone($tz)->format('d M Y H:i') }}</div>
                    </div>
                    <div class="col-6 col-md-2 col-lg-2">
                        <div class="info-label">Result date</div>
                        <div class="info-value">{{ $resultDate ? \Carbon\Carbon::parse($resultDate)->timezone($tz)->format('d M Y H:i') : '-' }}</div>
                    </div>
                    @if($labRequest->doctor_note)
                        <div class="col-md-4 col-lg-5">
                            <div class="info-label">Doctor's note</div>
                            <div>{{ $labRequest->doctor_note }}</div>
                        </div>
                    @endif
                </div>

                {{-- RESULTS --}}
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th style="width: 18%;">Test</th>
                                <th>Result</th>
                                <th style="width: 10%;">Unit</th>
                                <th style="width: 14%;">Reference range</th>
                                <th style="width: 16%;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($labRequest->items as $item)
                                @php $result = $item->laboratoryResult; @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ optional($item->labTest)->name }}
                                        @if(optional(optional($item->labTest)->category)->name)
                                            <small class="text-muted d-block">{{ $item->labTest->category->name }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($result)
                                            <span class="result-text">{{ $result->result }}</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @endif
                                    </td>
                                    <td>{{ $result?->unit ?: '-' }}</td>
                                    <td>{{ $result?->reference_range ?: '-' }}</td>
                                    <td>{{ $result?->remarks ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layout>
