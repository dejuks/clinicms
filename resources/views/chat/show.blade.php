<x-layout>
    @include('chat.partials.assets')

    @php
        $me = auth()->id();
        $roleLabels = ['doctor' => 'Doctor', 'nurse' => 'Nurse', 'laboratory' => 'Lab', 'cashier' => 'Cashier'];
        $tz = 'Africa/Addis_Ababa';
    @endphp

    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <a href="{{ route('chat.index') }}" class="text-muted"><i class="fa fa-arrow-left"></i> Messages</a>
                <h4 class="mb-0 mt-1">
                    <i class="fa {{ $conversation->type === 'group' ? 'fa-users' : 'fa-user' }}"></i>
                    {{ $conversation->displayTitle($me) }}
                </h4>
                <small class="text-muted">
                    @foreach($conversation->participants as $u)
                        {{ $u->id === $me ? 'You' : $u->first_name . ' ' . $u->last_name }}
                        ({{ $roleLabels[optional($u->role)->name] ?? optional($u->role)->name }}){{ $loop->last ? '' : ',' }}
                    @endforeach
                </small>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="row">

            {{-- ===================== MESSAGES ===================== --}}
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">

                        <div class="chat-box" id="chat-box">
                            @forelse($messages as $m)
                                @include('chat.partials.message', ['m' => $m])
                            @empty
                                <div class="text-center text-muted py-5" id="chat-empty">No messages yet - say hello.</div>
                            @endforelse
                        </div>

                        <form id="chat-form" class="mt-3" method="POST" action="{{ route('chat.send', $conversation) }}" enctype="multipart/form-data">
                            @csrf

                            @if($conversation->patients->count() > 1)
                                <select name="patient_id" class="form-control form-select form-control-sm mb-2" style="max-width: 360px;">
                                    <option value="">About: all patients in this chat</option>
                                    @foreach($conversation->patients as $p)
                                        <option value="{{ $p->id }}">About: {{ $p->first_name }} {{ $p->middle_name }} {{ $p->last_name }} ({{ $p->patient_code }})</option>
                                    @endforeach
                                </select>
                            @endif

                            <textarea name="body" id="chat-body" rows="2" class="form-control"
                                      placeholder="Write a message... (Enter to send, Shift+Enter for a new line)"></textarea>

                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div>
                                    <label class="btn btn-outline-secondary btn-sm mb-0">
                                        <i class="fa fa-paperclip"></i> Attach files
                                        <input type="file" name="files[]" id="chat-files" multiple hidden
                                               accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt">
                                    </label>
                                    <small id="chat-file-names" class="text-muted ml-2 ms-2"></small>
                                </div>
                                <button class="btn btn-primary" id="chat-send">
                                    <i class="fa fa-paper-plane"></i> Send
                                </button>
                            </div>
                            <small class="text-danger" id="chat-error"></small>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ===================== SIDE PANEL ===================== --}}
            <div class="col-lg-4">

                {{-- PATIENT STATUS --}}
                <div class="card mb-3">
                    <div class="card-header bg-white"><strong><i class="fa fa-heartbeat"></i> Patient status</strong></div>
                    <div class="card-body">
                        @forelse($patientStatus as $s)
                            @php $p = $s['patient']; @endphp
                            <div class="pt-card">
                                <h6>
                                    {{ $p->first_name }} {{ $p->middle_name }} {{ $p->last_name }}
                                    <small class="text-muted">{{ $p->patient_code }}</small>
                                </h6>
                                <div class="lbl">{{ $p->gender }}{{ $p->age ? ', ' . $p->age . ' yrs' : '' }}{{ $p->phone ? ' · ' . $p->phone : '' }}</div>

                                <div class="mt-1">
                                    <span class="lbl">Today:</span>
                                    @if($s['visit'])
                                        <span class="badge bg-info badge-info">{{ $s['visitText'] }}</span>
                                        @if($s['visit']->queue_number) Queue #{{ $s['visit']->queue_number }} @endif
                                        &middot; arrived {{ $s['visit']->created_at->timezone($tz)->format('H:i') }}
                                    @else
                                        <span class="text-muted">no visit today</span>
                                    @endif
                                </div>

                                @if($s['record'])
                                    @php $r = $s['record']; @endphp
                                    <div class="mt-1">
                                        <span class="lbl">Vitals ({{ $r->created_at->timezone($tz)->format('d M H:i') }}):</span>
                                        {{ collect([
                                            $r->temperature ? 'T ' . $r->temperature : null,
                                            $r->blood_pressure ? 'BP ' . $r->blood_pressure : null,
                                            $r->pulse ? 'PR ' . $r->pulse : null,
                                            $r->respiratory_rate ? 'RR ' . $r->respiratory_rate : null,
                                            $r->oxygen_saturation ? 'SpO2 ' . $r->oxygen_saturation : null,
                                        ])->filter()->implode(' · ') ?: '-' }}
                                    </div>
                                    @if($r->symptoms)
                                        <div><span class="lbl">Symptoms:</span> {{ \Illuminate\Support\Str::limit($r->symptoms, 120) }}</div>
                                    @endif
                                @endif

                                @if($s['diagnosis'])
                                    <div class="mt-1">
                                        <span class="lbl">Diagnosis ({{ $s['diagnosis']->created_at->timezone($tz)->format('d M') }}):</span>
                                        {{ \Illuminate\Support\Str::limit($s['diagnosis']->diagnosis, 120) }}
                                        @if($s['diagnosis']->treatment)
                                            <div><span class="lbl">Treatment:</span> {{ \Illuminate\Support\Str::limit($s['diagnosis']->treatment, 120) }}</div>
                                        @endif
                                    </div>
                                @endif

                                @if($s['labs']->isNotEmpty())
                                    <div class="mt-1"><span class="lbl">Recent lab:</span></div>
                                    @foreach($s['labs'] as $lab)
                                        <div class="ml-2 ms-2">
                                            #{{ $lab->id }} &middot; {{ $lab->created_at->timezone($tz)->format('d M') }}
                                            <span class="badge bg-secondary badge-secondary">{{ ucfirst($lab->status) }}</span>
                                            @foreach($lab->items as $item)
                                                <div class="small">
                                                    <strong>{{ optional($item->labTest)->name }}:</strong>
                                                    {{ \Illuminate\Support\Str::limit(optional($item->laboratoryResult)->result ?? $item->result ?? '-', 80) }}
                                                </div>
                                            @endforeach
                                            <form method="POST" action="{{ route('chat.send', $conversation) }}" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="lab_request_id" value="{{ $lab->id }}">
                                                <button class="btn btn-link btn-sm p-0">share in chat</button>
                                            </form>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @empty
                            <div class="text-muted small">No patient linked yet. Add one below.</div>
                        @endforelse

                        <form method="POST" action="{{ route('chat.patients', $conversation) }}">
                            @csrf
                            <div class="patient-picker position-relative" data-name="patients[]">
                                <input type="text" class="form-control form-control-sm pp-input" placeholder="Link a patient: name, code, phone...">
                                <div class="pp-results"></div>
                                <div class="pp-chips mt-1"></div>
                            </div>
                            <button class="btn btn-outline-primary btn-sm mt-2"><i class="fa fa-link"></i> Link patient(s)</button>
                        </form>
                    </div>
                </div>

                {{-- MEMBERS --}}
                <div class="card mb-3">
                    <div class="card-header bg-white"><strong><i class="fa fa-users"></i> Members</strong></div>
                    <div class="card-body">
                        @foreach($conversation->participants as $u)
                            <div>
                                <i class="fa fa-circle" style="font-size: 8px; color: #28a745;"></i>
                                {{ $u->first_name }} {{ $u->last_name }}
                                <small class="text-muted">({{ $roleLabels[optional($u->role)->name] ?? '' }})</small>
                            </div>
                        @endforeach

                        @if($addableUsers->isNotEmpty())
                            <form method="POST" action="{{ route('chat.participants', $conversation) }}" class="mt-2">
                                @csrf
                                <select name="users[]" multiple class="form-control form-select form-control-sm" size="4">
                                    @foreach($addableUsers as $role => $group)
                                        <optgroup label="{{ $roleLabels[$role] ?? $role }}">
                                            @foreach($group as $u)
                                                <option value="{{ $u->id }}">{{ $u->first_name }} {{ $u->last_name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl to choose several.</small><br>
                                <button class="btn btn-outline-primary btn-sm mt-1"><i class="fa fa-user-plus"></i> Add to chat</button>
                            </form>
                        @endif

                        <form method="POST" action="{{ route('chat.rename', $conversation) }}" class="mt-3 d-flex">
                            @csrf
                            <input type="text" name="title" class="form-control form-control-sm mr-1 me-1" maxlength="150"
                                   value="{{ $conversation->title }}" placeholder="Group name">
                            <button class="btn btn-outline-secondary btn-sm">Save</button>
                        </form>

                        <form method="POST" action="{{ route('chat.leave', $conversation) }}" class="mt-2"
                              onsubmit="return confirm('Leave this conversation?');">
                            @csrf
                            <button class="btn btn-link text-danger btn-sm p-0"><i class="fa fa-sign-out"></i> Leave conversation</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    (function () {
        var box = document.getElementById('chat-box');
        var form = document.getElementById('chat-form');
        var body = document.getElementById('chat-body');
        var files = document.getElementById('chat-files');
        var fileNames = document.getElementById('chat-file-names');
        var errorBox = document.getElementById('chat-error');
        var sendBtn = document.getElementById('chat-send');
        var badge = document.getElementById('chat-unread-badge');
        var pollUrl = @json(route('chat.poll', $conversation));
        var lastId = {{ (int) $messages->max('id') }};
        var sending = false;

        function scrollDown() { box.scrollTop = box.scrollHeight; }
        scrollDown();

        function append(html) {
            if (!html) return;
            var empty = document.getElementById('chat-empty');
            if (empty) empty.remove();
            var tmp = document.createElement('div');
            tmp.innerHTML = html;
            Array.prototype.slice.call(tmp.children).forEach(function (el) {
                var id = parseInt(el.getAttribute('data-id') || 0, 10);
                if (id && box.querySelector('[data-id="' + id + '"]')) return; // already shown
                box.appendChild(el);
                if (id > lastId) lastId = id;
            });
            scrollDown();
        }

        files.addEventListener('change', function () {
            fileNames.textContent = Array.prototype.map.call(files.files, function (f) { return f.name; }).join(', ');
        });

        body.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : form.submit(); }
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (sending) return;
            if (!body.value.trim() && !files.files.length) return;
            sending = true; sendBtn.disabled = true; errorBox.textContent = '';

            fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form)
            })
                .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
                .then(function (res) {
                    if (!res.ok) {
                        var msg = res.d.error || res.d.message || 'Could not send the message.';
                        if (res.d.errors) msg = Object.values(res.d.errors).flat().join(' ');
                        errorBox.textContent = msg;
                        return;
                    }
                    append(res.d.html);
                    body.value = ''; files.value = ''; fileNames.textContent = '';
                })
                .catch(function () { errorBox.textContent = 'Network error - message not sent.'; })
                .finally(function () { sending = false; sendBtn.disabled = false; body.focus(); });
        });

        // new messages from the others: check every 5 seconds
        setInterval(function () {
            if (document.hidden) return;
            fetch(pollUrl + '?after=' + lastId, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    append(d.html);
                    if (badge) badge.textContent = d.unread_total;
                })
                .catch(function () {});
        }, 5000);
    })();
    </script>
    @endpush
</x-layout>
