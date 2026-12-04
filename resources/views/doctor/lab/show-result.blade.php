<x-layout>
    @php
        $p = $labRequest->patient;
        $tz = 'Africa/Addis_Ababa';
        $total = $labRequest->items->count();
        $done = $labRequest->items->filter(fn ($i) => $i->laboratoryResult)->count();
        $pct = $total ? round($done / $total * 100) : 0;
        $resultDate = $labRequest->completed_at
            ?? $labRequest->items->map(fn ($i) => optional($i->laboratoryResult)->result_date)->filter()->max();
        $initials = strtoupper(mb_substr((string) $p->first_name, 0, 1) . mb_substr((string) ($p->middle_name ?: $p->last_name), 0, 1));
        $state = $done >= $total && $total > 0 ? 'done' : ($done > 0 ? 'partial' : 'waiting');


        // "WBC,16.85 LYM#3.02 MCHC.41.4 RBC 3.83 HGB=10.8" -> [['WBC','16.85'], ['LYM#','3.02'], ...]
        // Only for panels (2 or more name + value pairs); a single result like "Negative" stays as it is.
        $pairs = function ($text) {
            $tokens = preg_split('/[\s;]+/', trim((string) $text), -1, PREG_SPLIT_NO_EMPTY);
            $out = [];
            for ($i = 0; $i < count($tokens); $i++) {
                $t = $tokens[$i];
                if (preg_match('/^([A-Za-z][A-Za-z0-9#%\-\/]*?)\s*[,=:]\s*(\S+)$/', $t, $m)          // WBC,16.85  HGB=10.8
                    || preg_match('/^([A-Za-z][A-Za-z#%\-\/]*?)\.?(\d[\d\.,]*\S*)$/', $t, $m)) {    // LYM#3.02  MCHC.41.4
                    $out[] = [$m[1], $m[2]];
                } elseif (preg_match('/^[A-Za-z][A-Za-z0-9#%\-\/]*$/', $t) && isset($tokens[$i + 2]) && in_array($tokens[$i + 1], ['=', ':', ','], true)) {
                    $out[] = [$t, $tokens[$i + 2]];                                                     // HGB = 10.8
                    $i += 2;
                } elseif (preg_match('/^[A-Za-z][A-Za-z0-9#%\-\/]*[,=:]?$/', $t) && isset($tokens[$i + 1]) && preg_match('/^[\d<>]/', $tokens[$i + 1])) {
                    $out[] = [rtrim($t, ',=:'), $tokens[$i + 1]];                                       // RBC 3.83
                    $i++;
                } else {
                    return null;                                                                         // free text: keep as typed
                }
            }
            return count($out) >= 2 ? $out : null;
        };

        $palette = ['#2563eb', '#7c3aed', '#0891b2', '#16a34a', '#d97706', '#db2777', '#4f46e5', '#0d9488'];
        $catColor = function ($name) use ($palette) {
            return $palette[abs(crc32((string) $name)) % count($palette)];
        };
    @endphp

    <style>
        .lr-wrap { padding: 18px 22px; }
        .lr-hero { background: linear-gradient(120deg, #0b84f3 0%, #1aa0ff 55%, #45c1ff 100%); border-radius: 16px; color: #fff; padding: 22px 24px; position: relative; overflow: hidden; }
        .lr-hero::after { content: ""; position: absolute; right: -60px; top: -60px; width: 220px; height: 220px; border-radius: 50%; background: rgba(255,255,255,.10); }
        .lr-avatar { width: 64px; height: 64px; border-radius: 50%; background: rgba(255,255,255,.22); border: 2px solid rgba(255,255,255,.55); display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: 700; flex-shrink: 0; }
        .lr-name { font-size: 22px; font-weight: 700; margin: 0; line-height: 1.2; }
        .lr-chip { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.18); border-radius: 20px; padding: 4px 12px; font-size: 13px; margin: 6px 6px 0 0; color: #fff; text-decoration: none; }
        .lr-chip:hover { color: #fff; background: rgba(255,255,255,.28); }
        .lr-status { background: #fff; border-radius: 12px; padding: 12px 16px; min-width: 230px; color: #333; position: relative; z-index: 1; }
        .lr-status .lr-state { font-weight: 700; font-size: 15px; }
        .lr-progress { height: 8px; border-radius: 8px; background: #e9eef5; overflow: hidden; margin-top: 8px; }
        .lr-progress > div { height: 100%; border-radius: 8px; }
        .lr-btn { border-radius: 20px; padding: 6px 14px; font-size: 13px; }
        .lr-meta { margin-top: 18px; }
        .lr-meta .lr-card { background: #fff; border: 1px solid #edf0f5; border-radius: 12px; padding: 12px 14px; height: 100%; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
        .lr-meta .lr-label { color: #8a94a6; font-size: 11.5px; text-transform: uppercase; letter-spacing: .05em; }
        .lr-meta .lr-value { font-weight: 600; font-size: 15px; color: #1f2937; margin-top: 2px; }
        .lr-meta .lr-icon { width: 34px; height: 34px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; margin-right: 10px; font-size: 15px; }
        .lr-section-title { font-weight: 700; color: #1f2937; margin: 26px 0 12px; display: flex; align-items: center; gap: 10px; }
        .lr-section-title .count { background: #eef4ff; color: #2563eb; border-radius: 12px; padding: 2px 10px; font-size: 12px; }
        .lr-test { background: #fff; border: 1px solid #edf0f5; border-left: 5px solid #2563eb; border-radius: 12px; padding: 14px 16px; margin-bottom: 12px; box-shadow: 0 1px 2px rgba(16,24,40,.04); }
        .lr-test.pending { border-left-color: #f59e0b; background: #fffdf7; }
        .lr-test-name { font-weight: 700; font-size: 16px; color: #111827; }
        .lr-cat { font-size: 11.5px; font-weight: 600; border-radius: 10px; padding: 2px 9px; margin-left: 8px; }
        .lr-result { font-size: 16px; font-weight: 600; color: #111827; white-space: pre-line; margin-top: 6px; }
        .lr-extra { font-size: 12.5px; color: #6b7280; margin-top: 8px; }
        .lr-extra span { margin-right: 16px; }
        .lr-pending { display: inline-flex; align-items: center; gap: 6px; color: #b45309; background: #fef3c7; border-radius: 14px; padding: 3px 12px; font-size: 13px; font-weight: 600; margin-top: 6px; }
        .lr-table-wrap { background: #fff; border: 1px solid #edf0f5; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(16,24,40,.05); }
        .lr-table thead th { background: #f6f8fc; color: #374151; font-size: 14px; font-weight: 600; border-bottom: 1px solid #e6eaf2 !important; border-top: 0 !important; padding: 12px 14px; white-space: nowrap; }
        .lr-table td { padding: 12px 14px; vertical-align: top; border-top: 1px solid #f0f2f7; color: #212529; font-size: 14px; font-weight: 400; }
        .lr-table tbody tr:nth-child(even) td { background: #fbfcfe; }
        .lr-table tbody tr:hover td { background: #f3f7ff; }
        .lr-table .lr-num { color: #6c757d; font-weight: 400; }
        .lr-table .lr-test-name { font-size: 14px; font-weight: 400; color: #212529; }
        .lr-table .lr-result { white-space: pre-line; font-size: 14px; font-weight: 400; color: #212529; }
        .lr-table .lr-cat { margin-left: 0; }
        .lr-table .lr-pending { margin-top: 0; }
        .lr-row-pending td { background: #fffcf3 !important; }
        .lr-note { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 12px 16px; color: #374151; margin-top: 14px; }
        @media print {
            .sidebar, .header, .no-print { display: none !important; }
            .page-wrapper { margin: 0 !important; padding: 0 !important; }
            body { background: #fff !important; }
            .lr-hero { background: #fff !important; color: #000 !important; border: 1px solid #999; }
            .lr-hero .lr-chip, .lr-avatar { color: #000 !important; background: #fff !important; border: 1px solid #999; }
            .lr-meta .lr-card, .lr-table-wrap { box-shadow: none; }
            .lr-table tr { break-inside: avoid; }
        }
    </style>

    <div class="lr-wrap">

        {{-- ============ PATIENT BANNER ============ --}}
        <div class="lr-hero d-flex flex-wrap justify-content-between align-items-center" style="gap: 18px;">
            <div class="d-flex align-items-center" style="gap: 16px; position: relative; z-index: 1;">
                <div class="lr-avatar">{{ $initials ?: '?' }}</div>
                <div>
                    <div style="font-size: 12.5px; opacity: .85;">🧪 Laboratory Result Report &middot; Request #{{ $labRequest->id }}</div>
                    <p class="lr-name">{{ $p->first_name }} {{ $p->middle_name }} {{ $p->last_name }}</p>
                    <div>
                        <span class="lr-chip"><i class="fa fa-id-card-o"></i> {{ $p->patient_code }}</span>
                        <span class="lr-chip"><i class="fa fa-birthday-cake"></i> {{ $p->age !== null ? $p->age . ' yrs' : 'Age -' }}</span>
                        <span class="lr-chip"><i class="fa {{ $p->gender === 'Female' ? 'fa-venus' : 'fa-mars' }}"></i> {{ $p->gender ?? '-' }}</span>
                        @if($p->phone)
                            <a class="lr-chip" href="tel:{{ preg_replace('/[^0-9+]/', '', $p->phone) }}"><i class="fa fa-phone"></i> {{ $p->phone }}</a>
                        @endif
                        @if($p->address)
                            <span class="lr-chip"><i class="fa fa-map-marker"></i> {{ $p->address }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="lr-status">
                @php
                    $stateText = ['done' => 'All results ready', 'partial' => 'Partly ready', 'waiting' => 'Waiting for results'][$state];
                    $stateColor = ['done' => '#16a34a', 'partial' => '#f59e0b', 'waiting' => '#94a3b8'][$state];
                @endphp
                <div class="d-flex justify-content-between align-items-center">
                    <span class="lr-state" style="color: {{ $stateColor }};">
                        <i class="fa {{ $state === 'done' ? 'fa-check-circle' : 'fa-hourglass-half' }}"></i> {{ $stateText }}
                    </span>
                    <span style="font-weight: 700;">{{ $done }}/{{ $total }}</span>
                </div>
                <div class="lr-progress"><div style="width: {{ $pct }}%; background: {{ $stateColor }};"></div></div>
                <div class="d-flex flex-wrap mt-3 no-print" style="gap: 6px;">
                    <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-secondary lr-btn">
                        <i class="fa fa-print"></i> Print
                    </button>
                    <a href="{{ route('chat.index', array_filter(['new' => 1, 'patients' => [$labRequest->patient_id], 'lab_request' => $labRequest->id, 'users' => $labRequest->laboratorist_id ? [$labRequest->laboratorist_id] : null])) }}"
                       class="btn btn-sm btn-primary lr-btn">
                        <i class="fa fa-comments"></i> Discuss
                    </a>
                    <a href="{{ route('doctor.lab.results') }}" class="btn btn-sm btn-light lr-btn">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>

        {{-- ============ REQUEST DETAILS ============ --}}
        <div class="row lr-meta">
            <div class="col-md-4 mb-3">
                <div class="lr-card d-flex align-items-center">
                    <span class="lr-icon" style="background: #eef4ff; color: #2563eb;"><i class="fa fa-user-md"></i></span>
                    <div>
                        <div class="lr-label">Requested by</div>
                        <div class="lr-value">Dr. {{ optional($labRequest->doctor)->first_name }} {{ optional($labRequest->doctor)->last_name }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="lr-card d-flex align-items-center">
                    <span class="lr-icon" style="background: #f3e8ff; color: #7c3aed;"><i class="fa fa-calendar"></i></span>
                    <div>
                        <div class="lr-label">Requested</div>
                        <div class="lr-value">{{ ($labRequest->requested_at ?? $labRequest->created_at)?->timezone($tz)->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="lr-card d-flex align-items-center">
                    <span class="lr-icon" style="background: #dcfce7; color: #16a34a;"><i class="fa fa-flask"></i></span>
                    <div>
                        <div class="lr-label">Result date</div>
                        <div class="lr-value">{{ $resultDate ? \Carbon\Carbon::parse($resultDate)->timezone($tz)->format('d M Y, H:i') : 'Not yet' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($labRequest->doctor_note)
            <div class="lr-note"><strong><i class="fa fa-sticky-note-o"></i> Doctor's note:</strong> {{ $labRequest->doctor_note }}</div>
        @endif

        {{-- ============ RESULTS ============ --}}
        <div class="lr-section-title">
            <i class="fa fa-list-alt" style="color: #2563eb;"></i> Test results
            <span class="count">{{ $total }} {{ \Illuminate\Support\Str::plural('test', $total) }}</span>
        </div>

        <div class="lr-table-wrap">
            <div class="table-responsive">
                <table class="table lr-table mb-0">
                    <thead>
                        <tr>
                            <th style="width: 48px;">#</th>
                            <th style="width: 16%;">Test</th>
                            <th style="width: 14%;">Category</th>
                            <th>Result</th>
                            <th style="width: 9%;">Unit</th>
                            <th style="width: 13%;">Reference range</th>
                            <th style="width: 14%;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($labRequest->items as $item)
                            @php
                                $result = $item->laboratoryResult;
                                $cat = optional(optional($item->labTest)->category)->name;
                                $color = $catColor($cat);
                            @endphp
                            <tr class="{{ $result ? '' : 'lr-row-pending' }}">
                                <td class="lr-num" style="box-shadow: inset 4px 0 0 {{ $result ? $color : '#f59e0b' }};">{{ $loop->iteration }}</td>
                                <td class="lr-test-name">{{ optional($item->labTest)->name }}</td>
                                <td>
                                    @if($cat)
                                        <span class="lr-cat" style="background: {{ $color }}1a; color: {{ $color }};">{{ $cat }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($result)
                                        @php $values = $pairs($result->result); @endphp
                                        @if($values)
                                            <div class="lr-result" style="white-space: normal;">@foreach($values as [$name, $value])<div>✔️ {{ $name }} = {{ $value }}</div>@endforeach</div>
                                        @else
                                            <span class="lr-result">{{ $result->result }}</span>
                                        @endif
                                    @else
                                        <span class="lr-pending"><i class="fa fa-hourglass-half"></i> Pending</span>
                                    @endif
                                </td>
                                <td>{{ $result?->unit ?: '-' }}</td>
                                <td>{{ $result?->reference_range ?: '-' }}</td>
                                <td class="text-muted">{{ $result?->remarks ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
