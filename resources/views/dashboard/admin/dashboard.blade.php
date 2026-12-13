<x-layout>
    @php
        $fmt = fn ($n) => number_format((float) $n, 2);
        $num = fn ($n) => number_format((int) $n);
        $periods = ['today' => 'Today', 'week' => 'This week', 'month' => 'This month', 'year' => 'This year', 'all' => 'All time'];
        $roleLabels = ['admin' => 'Admin', 'doctor' => 'Doctor', 'nurse' => 'Nurse', 'laboratory' => 'Laboratory', 'cashier' => 'Cashier', 'pharmacy' => 'Pharmacy'];
    @endphp

    <style>
        .kpi { border: 1px solid #e6e9ef; border-radius: 10px; padding: 14px 16px; background: #fff; height: 100%; }
        .kpi .kpi-label { color: #6c757d; font-size: 13px; }
        .kpi .kpi-value { font-size: 26px; font-weight: 700; line-height: 1.2; }
        .kpi .kpi-sub { font-size: 12px; color: #6c757d; }
        .kpi-row td { padding: 3px 0; font-size: 14px; }
        .period-btn.active { background: #009efb; color: #fff; border-color: #009efb; }
        .section-title { font-weight: 600; margin: 22px 0 10px; }
        .table-sm td, .table-sm th { padding: .35rem .5rem; }
    </style>

    <div class="content">

        {{-- HEADER + PERIOD FILTER --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
            <div>
                <h4 class="page-title mb-0">Admin Dashboard</h4>
                <small class="text-muted">All modules &middot; <strong>{{ $label }}</strong></small>
            </div>
            <div class="mt-2">
                @foreach($periods as $key => $name)
                    <a href="{{ route('admin.dashboard', ['period' => $key]) }}"
                       class="btn btn-sm btn-outline-primary period-btn {{ $period === $key ? 'active' : '' }}">{{ $name }}</a>
                @endforeach
            </div>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex flex-wrap align-items-end mb-3" style="gap: 8px;">
            <input type="hidden" name="period" value="custom">
            <div>
                <label class="small text-muted mb-0">From</label>
                <input type="date" name="from" class="form-control form-control-sm"
                       value="{{ request('from', $from ? \Carbon\Carbon::parse($from)->timezone('Africa/Addis_Ababa')->toDateString() : '') }}">
            </div>
            <div>
                <label class="small text-muted mb-0">To</label>
                <input type="date" name="to" class="form-control form-control-sm"
                       value="{{ request('to', $to ? \Carbon\Carbon::parse($to)->timezone('Africa/Addis_Ababa')->toDateString() : '') }}">
            </div>
            <button class="btn btn-sm {{ $period === 'custom' ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="fa fa-calendar"></i> Custom range
            </button>

            <div class="ml-auto ms-auto d-flex align-items-end" style="gap: 6px;">
                <div>
                    <label class="small text-muted mb-0">Year</label>
                    <select class="form-control form-control-sm" onchange="location.href='{{ route('admin.dashboard') }}?period=year&year=' + this.value">
                        @foreach($years as $y)
                            <option value="{{ $y }}" @selected($y == $chartYear)>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </form>

        {{-- TOP KPIs --}}
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="kpi">
                    <div class="kpi-label"><i class="fa fa-user-plus text-primary"></i> New patients</div>
                    <div class="kpi-value">{{ $num($patients['new']) }}</div>
                    <div class="kpi-sub">Male {{ $num($patients['male']) }} &middot; Female {{ $num($patients['female']) }} &middot; Total ever {{ $num($patients['total']) }}</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="kpi">
                    <div class="kpi-label"><i class="fa fa-stethoscope text-info"></i> Doctor visits</div>
                    <div class="kpi-value">{{ $num($visits['doctor']) }}</div>
                    <div class="kpi-sub">{{ $num($visits['diagnoses']) }} diagnoses &middot; {{ $num($visits['nurse']) }} nurse assessments</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="kpi">
                    <div class="kpi-label"><i class="fa fa-money text-success"></i> Money collected</div>
                    <div class="kpi-value text-success">{{ $fmt($money['paid_total']) }} <small style="font-size: 13px;">ETB</small></div>
                    <div class="kpi-sub">card, quick services, lab, orders{{ $hasMedication ? ', pharmacy' : '' }}</div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="kpi">
                    <div class="kpi-label"><i class="fa fa-clock-o text-warning"></i> Not yet paid</div>
                    <div class="kpi-value text-warning">{{ $fmt($money['unpaid_total']) }} <small style="font-size: 13px;">ETB</small></div>
                    <div class="kpi-sub">requests still waiting for payment</div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- MONEY BY SOURCE --}}
            <div class="col-lg-4 mb-3">
                <div class="kpi">
                    <div class="fw-bold font-weight-bold mb-2"><i class="fa fa-money"></i> Money by source</div>
                    <table class="w-100 kpi-row">
                        <tr class="text-muted small"><td></td><td class="text-right text-end">Paid</td><td class="text-right text-end">Unpaid</td></tr>
                        <tr><td>Card / registration</td><td class="text-right text-end text-success">{{ $fmt($money['paid']['card']) }}</td><td class="text-right text-end text-warning">{{ $fmt($money['unpaid']['card']) }}</td></tr>
                        <tr><td>Quick / counter services</td><td class="text-right text-end text-success">{{ $fmt($money['paid']['quick_service']) }}</td><td class="text-right text-end text-warning">{{ $fmt($money['unpaid']['quick_service']) }}</td></tr>
                        <tr><td>Laboratory</td><td class="text-right text-end text-success">{{ $fmt($money['paid']['lab']) }}</td><td class="text-right text-end text-warning">{{ $fmt($money['unpaid']['lab']) }}</td></tr>
                        <tr><td>Orders / procedures</td><td class="text-right text-end text-success">{{ $fmt($money['paid']['orders']) }}</td><td class="text-right text-end text-warning">{{ $fmt($money['unpaid']['orders']) }}</td></tr>
                        @if($hasMedication)
                            <tr><td>Pharmacy</td><td class="text-right text-end text-success">{{ $fmt($money['paid']['medication']) }}</td><td class="text-right text-end text-warning">{{ $fmt($money['unpaid']['medication']) }}</td></tr>
                        @endif
                        <tr class="border-top fw-bold font-weight-bold">
                            <td>Total (ETB)</td>
                            <td class="text-right text-end text-success">{{ $fmt($money['paid_total']) }}</td>
                            <td class="text-right text-end text-warning">{{ $fmt($money['unpaid_total']) }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- VISITS / QUEUE --}}
            <div class="col-lg-4 mb-3">
                <div class="kpi">
                    <div class="fw-bold font-weight-bold mb-2"><i class="fa fa-users"></i> Visits &amp; registration</div>
                    <table class="w-100 kpi-row">
                        <tr><td>New registrations (card opened)</td><td class="text-right text-end">{{ $num($visits['registration']) }}</td></tr>
                        <tr><td>Free activations (within 15 days)</td><td class="text-right text-end">{{ $num($visits['free']) }}</td></tr>
                        <tr><td>Paid reactivations</td><td class="text-right text-end">{{ $num($visits['reactivation']) }}</td></tr>
                        <tr><td>Nurse assessments</td><td class="text-right text-end">{{ $num($visits['nurse']) }}</td></tr>
                        <tr><td>Doctor visits</td><td class="text-right text-end">{{ $num($visits['doctor']) }}</td></tr>
                        <tr><td>Diagnoses written</td><td class="text-right text-end">{{ $num($visits['diagnoses']) }}</td></tr>
                        <tr><td>Orders (injections, procedures...)</td><td class="text-right text-end">{{ $num($orders['total']) }} <small class="text-muted">({{ $num($orders['completed']) }} done)</small></td></tr>
                        @if($medication)
                            <tr><td>Medication requests</td><td class="text-right text-end">{{ $num($medication['total']) }} <small class="text-muted">({{ $num($medication['dispensed']) }} dispensed)</small></td></tr>
                        @endif
                    </table>
                </div>
            </div>

            {{-- LAB --}}
            <div class="col-lg-4 mb-3">
                <div class="kpi">
                    <div class="fw-bold font-weight-bold mb-2"><i class="fa fa-flask"></i> Laboratory</div>
                    <table class="w-100 kpi-row">
                        <tr><td>Lab requests</td><td class="text-right text-end">{{ $num($lab['requests']) }} <small class="text-muted">({{ $num($lab['tests']) }} tests)</small></td></tr>
                        <tr><td><span class="text-warning">●</span> Waiting for payment</td><td class="text-right text-end">{{ $num($lab['unpaid']) }}</td></tr>
                        <tr><td><span class="text-info">●</span> Paid, not started</td><td class="text-right text-end">{{ $num($lab['paid_waiting']) }}</td></tr>
                        <tr><td><span class="text-primary">●</span> Partly sent</td><td class="text-right text-end">{{ $num($lab['partial']) }}</td></tr>
                        <tr><td><span class="text-success">●</span> Completed</td><td class="text-right text-end">{{ $num($lab['completed']) }}</td></tr>
                        <tr><td><span class="text-secondary">●</span> Cancelled</td><td class="text-right text-end">{{ $num($lab['cancelled']) }}</td></tr>
                    </table>
                    @if($lab['top']->isNotEmpty())
                        <div class="small text-muted mt-2">Most requested tests</div>
                        <div>
                            @foreach($lab['top'] as $t)
                                <span class="badge bg-light badge-light border text-dark mb-1">{{ $t->name }} <strong>{{ $num($t->n) }}</strong></span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- MONTH BY MONTH --}}
        <div class="kpi mb-3">
            <div class="d-flex justify-content-between">
                <div class="fw-bold font-weight-bold"><i class="fa fa-bar-chart"></i> Month by month - {{ $chartYear }}</div>
                <small class="text-muted">change the year above</small>
            </div>
            <div style="height: 300px;"><canvas id="monthlyChart"></canvas></div>

            <div class="table-responsive mt-3">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Month</th>
                            <th class="text-right text-end">New patients</th>
                            <th class="text-right text-end">Doctor visits</th>
                            <th class="text-right text-end">Lab requests</th>
                            <th class="text-right text-end">Money collected (ETB)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthly as $m)
                            <tr>
                                <td>{{ $m['month'] }} {{ $chartYear }}</td>
                                <td class="text-right text-end">{{ $num($m['patients']) }}</td>
                                <td class="text-right text-end">{{ $num($m['visits']) }}</td>
                                <td class="text-right text-end">{{ $num($m['lab']) }}</td>
                                <td class="text-right text-end">{{ $fmt($m['revenue']) }}</td>
                            </tr>
                        @endforeach
                        <tr class="fw-bold font-weight-bold">
                            <td>Total {{ $chartYear }}</td>
                            <td class="text-right text-end">{{ $num(collect($monthly)->sum('patients')) }}</td>
                            <td class="text-right text-end">{{ $num(collect($monthly)->sum('visits')) }}</td>
                            <td class="text-right text-end">{{ $num(collect($monthly)->sum('lab')) }}</td>
                            <td class="text-right text-end">{{ $fmt(collect($monthly)->sum('revenue')) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row">
            {{-- YEAR BY YEAR --}}
            <div class="col-lg-5 mb-3">
                <div class="kpi">
                    <div class="fw-bold font-weight-bold mb-2"><i class="fa fa-calendar"></i> Year by year</div>
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Year</th>
                                <th class="text-right text-end">Patients</th>
                                <th class="text-right text-end">Visits</th>
                                <th class="text-right text-end">Lab</th>
                                <th class="text-right text-end">ETB</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($yearly as $y)
                                <tr>
                                    <td><a href="{{ route('admin.dashboard', ['period' => 'year', 'year' => $y['year']]) }}">{{ $y['year'] }}</a></td>
                                    <td class="text-right text-end">{{ $num($y['patients']) }}</td>
                                    <td class="text-right text-end">{{ $num($y['visits']) }}</td>
                                    <td class="text-right text-end">{{ $num($y['lab']) }}</td>
                                    <td class="text-right text-end">{{ $fmt($y['revenue']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- STAFF ACTIVITY --}}
            <div class="col-lg-7 mb-3">
                <div class="kpi">
                    <div class="fw-bold font-weight-bold mb-2"><i class="fa fa-id-badge"></i> Staff activity - {{ $label }}</div>
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr><th>Staff</th><th>Role</th><th>Work done</th></tr>
                        </thead>
                        <tbody>
                            @foreach($staff as $u)
                                <tr>
                                    <td>
                                        {{ $u->first_name }} {{ $u->last_name }}
                                        <small class="text-muted">({{ $u->username }})</small>
                                        @unless($u->status)
                                            <span class="badge bg-secondary badge-secondary">inactive</span>
                                        @endunless
                                    </td>
                                    <td>{{ $roleLabels[$u->role] ?? $u->role }}</td>
                                    <td>
                                        @forelse($u->work as $what => $n)
                                            <span class="badge bg-light badge-light border text-dark">{{ $what }}: <strong>{{ $num($n) }}</strong></span>
                                        @empty
                                            <span class="text-muted small">-</span>
                                        @endforelse
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    (function () {
        var rows = @json($monthly);
        var el = document.getElementById('monthlyChart');
        if (!el || typeof Chart === 'undefined') return;

        new Chart(el.getContext('2d'), {
            type: 'bar',
            data: {
                labels: rows.map(function (r) { return r.month; }),
                datasets: [
                    { label: 'New patients', data: rows.map(function (r) { return r.patients; }), backgroundColor: 'rgba(0,158,251,.65)', yAxisID: 'count' },
                    { label: 'Doctor visits', data: rows.map(function (r) { return r.visits; }), backgroundColor: 'rgba(85,206,99,.65)', yAxisID: 'count' },
                    { label: 'Lab requests', data: rows.map(function (r) { return r.lab; }), backgroundColor: 'rgba(255,188,53,.75)', yAxisID: 'count' },
                    { label: 'Money collected (ETB)', data: rows.map(function (r) { return r.revenue; }), type: 'line', fill: false, lineTension: 0,
                      borderColor: 'rgba(220,53,69,1)', backgroundColor: 'rgba(220,53,69,1)', yAxisID: 'money' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                tooltips: { mode: 'index', intersect: false },
                scales: {
                    yAxes: [
                        { id: 'count', position: 'left', ticks: { beginAtZero: true, precision: 0 }, scaleLabel: { display: true, labelString: 'Count' } },
                        { id: 'money', position: 'right', ticks: { beginAtZero: true }, gridLines: { drawOnChartArea: false }, scaleLabel: { display: true, labelString: 'ETB' } }
                    ]
                }
            }
        });
    })();
    </script>
    @endpush
</x-layout>
