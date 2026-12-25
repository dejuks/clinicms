<x-layout>
    <style>
        .qw-tabs .btn { border-radius: 20px; margin-right: 6px; }
        .qw-card { border: 0; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .qw-row td { vertical-align: middle; }
        .qw-row.qw-hit { background: #fff7d6 !important; outline: 2px solid #f0b400; }
        .qw-svc { display: inline-block; background: #eef5ff; color: #0b5ed7; border-radius: 14px; padding: 3px 10px; margin: 2px 3px 2px 0; font-size: 13px; }
        .qw-svc.done { background: #e9f7ef; color: #198754; text-decoration: line-through; }
        .qw-time { font-weight: 600; }
        .qw-wait { font-size: 12px; color: #c0392b; }
    </style>

    <div class="content">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0"><i class="fa fa-bolt text-warning"></i> Quick / Counter Services</h4>
                <small class="text-muted">
                    Paid at the cashier, no patient card.
                    @if($role === 'admin') Nurse and laboratory work. @else Services for the {{ $role === 'laboratory' ? 'laboratory' : 'nurse' }}. @endif
                    Oldest first, so the first customer is served first.
                </small>
            </div>
            <form method="GET" class="d-flex mt-2 mt-md-0" style="gap:6px">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Name or invoice #">
                <button class="btn btn-sm btn-primary"><i class="fa fa-search"></i></button>
            </form>
        </div>

        @if(session('success'))
            <div class="alert alert-success py-2"><i class="fa fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        <div class="qw-tabs mb-3">
            @foreach(['waiting' => 'Waiting', 'done' => 'Done (30 days)', 'all' => 'All'] as $key => $label)
                <a href="{{ route('quick-work.index', array_filter(['tab' => $key, 'search' => request('search')])) }}"
                   class="btn btn-sm {{ $tab === $key ? 'btn-primary' : 'btn-outline-primary' }}">
                    {{ $label }}
                    @if($key === 'waiting' && $tab === 'waiting')
                        <span class="badge bg-light text-dark ms-1">{{ $waitingCount }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="card qw-card">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Paid at</th>
                        <th>Customer</th>
                        <th>Services</th>
                        <th>Invoice</th>
                        <th>Cashier</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($invoices as $i => $inv)
                        @php
                            $paid = ($inv->paid_at ?? $inv->created_at)->copy()->timezone('Africa/Addis_Ababa');
                            $doneItem = $inv->items->whereNotNull('done_at')->sortByDesc('done_at')->first();
                        @endphp
                        <tr class="qw-row {{ (int) request('invoice') === $inv->id ? 'qw-hit' : '' }}" id="inv-{{ $inv->id }}">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <div class="qw-time">{{ $paid->format('d M H:i') }}</div>
                                @if($inv->my_waiting)
                                    <div class="qw-wait"><i class="fa fa-clock-o"></i> waiting {{ $paid->diffForHumans(null, true) }}</div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $inv->walk_in_name ?: 'Walk-in customer' }}</td>
                            <td>
                                @foreach($inv->items as $item)
                                    <span class="qw-svc {{ $item->done_at ? 'done' : '' }}">
                                        {{ $item->service?->name }}@if($item->quantity > 1) &times;{{ $item->quantity }}@endif
                                        @if($role === 'admin')<small>({{ $item->service?->servedByRole() === 'laboratory' ? 'Lab' : 'Nurse' }})</small>@endif
                                    </span>
                                @endforeach
                            </td>
                            <td><small>{{ $inv->invoice_number }}</small></td>
                            <td><small>{{ optional($inv->paidBy)->first_name ?? '-' }}</small></td>
                            <td>
                                @if($inv->my_waiting)
                                    <span class="badge bg-warning text-dark">Waiting</span>
                                @else
                                    <span class="badge bg-success">Done</span>
                                    @if($doneItem)
                                        <div><small class="text-muted">
                                            {{ $doneItem->done_at->copy()->timezone('Africa/Addis_Ababa')->format('d M H:i') }}
                                            @if($doneItem->doneBy) &middot; {{ $doneItem->doneBy?->first_name }} @endif
                                        </small></div>
                                    @endif
                                @endif
                            </td>
                            <td class="text-end">
                                @if($inv->my_waiting)
                                    <form method="POST" action="{{ route('quick-work.done', $inv->id) }}"
                                          onsubmit="return confirm('Mark as done for {{ addslashes($inv->walk_in_name ?: 'Walk-in customer') }}?')">
                                        @csrf
                                        <button class="btn btn-sm btn-success"><i class="fa fa-check"></i> Done</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="fa fa-smile-o fa-2x d-block mb-2"></i>
                                {{ $tab === 'waiting' ? 'Nothing waiting. New paid quick services appear here (and you get a notification).' : 'No quick services found.' }}
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(request('invoice'))
        @push('scripts')
            <script>
                (function () { var r = document.getElementById('inv-{{ (int) request('invoice') }}'); if (r) r.scrollIntoView({block: 'center'}); })();
            </script>
        @endpush
    @endif
</x-layout>
