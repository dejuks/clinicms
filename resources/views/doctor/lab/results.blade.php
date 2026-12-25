<x-layout>

    <div class="container-fluid py-4">

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-white d-flex justify-content-between align-items-center">

                <h4>🧪 Laboratory Results</h4>

                <span class="badge bg-light text-dark border">{{ $requests->total() }} {{ \Illuminate\Support\Str::plural('result', $requests->total()) }}</span>

            </div>

            <div class="card-body">

                {{-- FILTERS (server side: searches all results, not only this page) --}}
                @php
                    $periods = ['today' => 'Today', 'yesterday' => 'Yesterday', 'week' => 'This week', 'month' => 'This month'];
                    $advanced = collect(request()->only(['from', 'to', 'test', 'status', 'gender']))->filter(fn ($v) => filled($v))->isNotEmpty()
                        || request('sort') === 'oldest';
                    $testName = optional($tests->firstWhere('id', (int) request('test')))->name;
                    $chips = array_filter([
                        'search' => request('search') ? '"' . request('search') . '"' : null,
                        'period' => request('period') && isset($periods[request('period')]) && ! request('from') && ! request('to') ? $periods[request('period')] : null,
                        'from' => request('from') ? 'From ' . \Carbon\Carbon::parse(request('from'))->format('d M Y') : null,
                        'to' => request('to') ? 'To ' . \Carbon\Carbon::parse(request('to'))->format('d M Y') : null,
                        'test' => $testName ? 'Test: ' . $testName : null,
                        'status' => request('status') ? ucfirst(request('status')) : null,
                        'gender' => request('gender') ?: null,
                        'sort' => request('sort') === 'oldest' ? 'Oldest first' : null,
                    ]);
                @endphp

                <style>
                    .lf-bar { background: #f7f9fc; border: 1px solid #e9edf4; border-radius: 14px; padding: 10px; }
                    .lf-search { position: relative; flex: 1 1 280px; min-width: 220px; }
                    .lf-search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9aa3b2; }
                    .lf-search input { border-radius: 22px; padding-left: 38px; height: 40px; border: 1px solid #dfe5ee; background: #fff; }
                    .lf-search input:focus { border-color: #009efb; box-shadow: 0 0 0 3px rgba(0,158,251,.12); }
                    .lf-pill { border-radius: 20px; padding: 6px 14px; font-size: 13px; border: 1px solid #dfe5ee; background: #fff; color: #4b5563; text-decoration: none; white-space: nowrap; }
                    .lf-pill:hover { border-color: #009efb; color: #009efb; text-decoration: none; }
                    .lf-pill.active { background: #009efb; border-color: #009efb; color: #fff; }
                    .lf-btn { border-radius: 20px; height: 40px; padding: 0 16px; font-size: 14px; white-space: nowrap; }
                    .lf-more { display: none; border-top: 1px dashed #dfe5ee; margin-top: 10px; padding-top: 10px; }
                    .lf-more.open { display: block; }
                    .lf-more label { font-size: 12px; color: #6b7280; margin-bottom: 3px; }
                    .lf-more .form-control { border-radius: 10px; height: 36px; font-size: 14px; }
                    .lf-chip { display: inline-flex; align-items: center; gap: 6px; background: #e8f5ff; color: #0369a1; border-radius: 16px; padding: 3px 6px 3px 12px; font-size: 12.5px; margin: 6px 6px 0 0; }
                    .lf-chip a { color: #0369a1; text-decoration: none; font-weight: 700; padding: 0 6px; border-radius: 50%; }
                    .lf-chip a:hover { background: #cde9ff; }
                </style>

                <form method="GET" action="{{ route('doctor.lab.results') }}" class="mb-3" id="lab-filter">
                    <div class="lf-bar">
                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                            <div class="lf-search">
                                <i class="fa fa-search"></i>
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                       placeholder="Search name, phone, card no., request #, test...">
                            </div>

                            @foreach($periods as $key => $label)
                                <a href="{{ route('doctor.lab.results', array_merge(request()->except(['period', 'from', 'to', 'page']), request('period') === $key ? [] : ['period' => $key])) }}"
                                   class="lf-pill {{ request('period') === $key && ! request('from') && ! request('to') ? 'active' : '' }}">{{ $label }}</a>
                            @endforeach

                            <button type="button" class="btn btn-outline-secondary lf-btn" id="lf-more-btn">
                                <i class="fa fa-sliders"></i> Filters
                                @php $advCount = collect(request()->only(['from', 'to', 'test', 'status', 'gender']))->filter(fn ($v) => filled($v))->count() + (request('sort') === 'oldest' ? 1 : 0); @endphp
                                @if($advCount)<span style="background:#009efb;color:#fff;border-radius:10px;padding:1px 7px;font-size:11px;margin-left:4px;">{{ $advCount }}</span>@endif
                            </button>
                            <button class="btn btn-primary lf-btn"><i class="fa fa-search"></i> Search</button>
                        </div>

                        {{-- more filters (folded) --}}
                        <div class="lf-more {{ $advanced ? 'open' : '' }}" id="lf-more">
                            <div class="row">
                                <div class="col-6 col-md-2 mb-2">
                                    <label>From</label>
                                    <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label>To</label>
                                    <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label>Test</label>
                                    <select name="test" class="form-control form-select">
                                        <option value="">All tests</option>
                                        @foreach($tests as $t)
                                            <option value="{{ $t->id }}" @selected(request('test') == $t->id)>{{ $t->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label>Status</label>
                                    <select name="status" class="form-control form-select">
                                        <option value="">All</option>
                                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                                        <option value="partial" @selected(request('status') === 'partial')>Partial</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label>Sex</label>
                                    <select name="gender" class="form-control form-select">
                                        <option value="">All</option>
                                        <option value="Male" @selected(request('gender') === 'Male')>Male</option>
                                        <option value="Female" @selected(request('gender') === 'Female')>Female</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2 mb-2">
                                    <label>Sort</label>
                                    <select name="sort" class="form-control form-select">
                                        <option value="newest" @selected(request('sort') !== 'oldest')>Newest first</option>
                                        <option value="oldest" @selected(request('sort') === 'oldest')>Oldest first</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="period" value="{{ request('from') || request('to') ? '' : request('period') }}">

                    {{-- active filters: click x to remove one --}}
                    @if($chips)
                        <div class="d-flex flex-wrap align-items-center mt-1">
                            <small class="text-muted me-2 mr-2 mt-1">{{ $requests->total() }} {{ \Illuminate\Support\Str::plural('result', $requests->total()) }} for</small>
                            @foreach($chips as $key => $label)
                                <span class="lf-chip">{{ $label }}
                                    <a href="{{ route('doctor.lab.results', request()->except([$key, 'page'])) }}" title="Remove">&times;</a>
                                </span>
                            @endforeach
                            <a href="{{ route('doctor.lab.results') }}" class="small ms-2 ml-2 mt-1">Clear all</a>
                        </div>
                    @endif
                </form>

                <script>
                    document.getElementById('lf-more-btn').addEventListener('click', function () {
                        document.getElementById('lf-more').classList.toggle('open');
                    });
                </script>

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
                                    {{ $request->patient?->first_name }}
                                    {{ $request->patient?->middle_name }} {{ $request->patient?->last_name }}
                                    <small class="text-muted d-block">{{ optional($request->patient)->patient_code }}{{ optional($request->patient)->phone ? ' · ' . optional($request->patient)->phone : '' }}</small>
                                </td>
                                <td>{{ $request->patient?->age ?? '-' }}</td>
                                <td>{{ $request->patient?->gender ?? '-' }}</td>

                                <td>
                                    @foreach($request->items as $item)
                                        <span class="badge bg-light text-dark border">
                                            {{ $item->labTest?->name }}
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



</x-layout>
