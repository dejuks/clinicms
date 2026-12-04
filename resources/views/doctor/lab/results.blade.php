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
                    $active = collect(request()->only(['search', 'period', 'from', 'to', 'status', 'test', 'gender']))->filter(fn ($v) => filled($v));
                @endphp
                <form method="GET" action="{{ route('doctor.lab.results') }}" class="mb-3 p-3 rounded-3" style="background: #f7f9fc; border: 1px solid #edf0f5;">
                    <div class="row g-2 align-items-end">
                        <div class="col-lg-4 col-md-6 mb-2">
                            <label class="small text-muted mb-1">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                   placeholder="Name, phone, card no., request #, test">
                        </div>
                        <div class="col-lg-2 col-md-3 col-6 mb-2">
                            <label class="small text-muted mb-1">From</label>
                            <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                        </div>
                        <div class="col-lg-2 col-md-3 col-6 mb-2">
                            <label class="small text-muted mb-1">To</label>
                            <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-2">
                            <label class="small text-muted mb-1">Test</label>
                            <select name="test" class="form-control form-select">
                                <option value="">All tests</option>
                                @foreach($tests as $t)
                                    <option value="{{ $t->id }}" @selected(request('test') == $t->id)>{{ $t->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-2">
                            <label class="small text-muted mb-1">Status</label>
                            <select name="status" class="form-control form-select">
                                <option value="">All</option>
                                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                                <option value="partial" @selected(request('status') === 'partial')>Partial (some results)</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-2">
                            <label class="small text-muted mb-1">Sex</label>
                            <select name="gender" class="form-control form-select">
                                <option value="">All</option>
                                <option value="Male" @selected(request('gender') === 'Male')>Male</option>
                                <option value="Female" @selected(request('gender') === 'Female')>Female</option>
                            </select>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6 mb-2">
                            <label class="small text-muted mb-1">Sort</label>
                            <select name="sort" class="form-control form-select">
                                <option value="newest" @selected(request('sort') !== 'oldest')>Newest first</option>
                                <option value="oldest" @selected(request('sort') === 'oldest')>Oldest first</option>
                            </select>
                        </div>
                        <div class="col-lg-8 col-md-12 mb-2 d-flex flex-wrap align-items-end" style="gap: 6px;">
                            @foreach($periods as $key => $label)
                                <a href="{{ route('doctor.lab.results', array_merge(request()->except(['period', 'from', 'to', 'page']), ['period' => $key])) }}"
                                   class="btn btn-sm {{ request('period') === $key ? 'btn-primary' : 'btn-outline-primary' }}">{{ $label }}</a>
                            @endforeach
                            <input type="hidden" name="period" value="{{ request('from') || request('to') ? '' : request('period') }}">
                            <button class="btn btn-primary btn-sm ms-auto ml-auto"><i class="fa fa-search"></i> Search</button>
                            <a href="{{ route('doctor.lab.results') }}" class="btn btn-secondary btn-sm">Reset</a>
                        </div>
                    </div>

                    @if($active->isNotEmpty())
                        <div class="small text-muted mt-1">
                            Showing {{ $requests->total() }} {{ \Illuminate\Support\Str::plural('result', $requests->total()) }}
                            @if(request('search')) &middot; search "<strong>{{ request('search') }}</strong>" @endif
                            @if(request('period') && isset($periods[request('period')]) && ! request('from') && ! request('to')) &middot; {{ $periods[request('period')] }} @endif
                            @if(request('from') || request('to')) &middot; {{ request('from') ?: '...' }} to {{ request('to') ?: '...' }} @endif
                            @if(request('test')) &middot; test {{ optional($tests->firstWhere('id', (int) request('test')))->name }} @endif
                            @if(request('status')) &middot; {{ request('status') }} @endif
                            @if(request('gender')) &middot; {{ request('gender') }} @endif
                        </div>
                    @endif
                </form>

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



</x-layout>
