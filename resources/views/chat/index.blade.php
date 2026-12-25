<x-layout>
    @include('chat.partials.assets')

    @php
        $me = auth()->id();
        $roleLabels = ['doctor' => 'Doctors', 'nurse' => 'Nurses', 'laboratory' => 'Laboratory', 'cashier' => 'Cashier'];
    @endphp

    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0"><i class="fa fa-comments"></i> Messages</h4>
                <small class="text-muted">Chat with doctors, nurses, the laboratory and cashier about your patients</small>
            </div>
            <button type="button" class="btn btn-primary" onclick="document.getElementById('new-chat').classList.toggle('d-none')">
                <i class="fa fa-plus"></i> New conversation
            </button>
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

        {{-- NEW CONVERSATION --}}
        <div id="new-chat" class="card mb-4 {{ ($openNew || $errors->any() || $conversations->isEmpty()) ? '' : 'd-none' }}">
            <div class="card-header bg-white">
                <strong>New conversation</strong>
                <small class="text-muted">- choose one person for a private chat, or several for a group chat</small>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('chat.store') }}" enctype="multipart/form-data">
                    @csrf

                    @if($prefillLab)
                        <input type="hidden" name="lab_request_id" value="{{ $prefillLab->id }}">
                        <div class="alert alert-info py-2">
                            <i class="fa fa-flask"></i>
                            About lab request #{{ $prefillLab->id }}:
                            {{ $prefillLab->items->map(fn ($i) => optional($i->labTest)->name)->filter()->implode(', ') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <label class="font-weight-bold fw-bold">1. Who? <span class="text-danger">*</span></label>
                            @forelse($users as $role => $group)
                                <div class="mb-2">
                                    <div class="text-muted small">{{ $roleLabels[$role] ?? ucfirst($role) }}</div>
                                    @foreach($group as $u)
                                        <label class="mr-3 me-3">
                                            <input type="checkbox" name="users[]" value="{{ $u->id }}"
                                                {{ in_array($u->id, old('users', $prefillUsers)) ? 'checked' : '' }}>
                                            {{ $u->first_name }} {{ $u->last_name }}
                                        </label>
                                    @endforeach
                                </div>
                            @empty
                                <div class="text-muted">No other doctor, nurse or lab accounts found.</div>
                            @endforelse

                            <label class="font-weight-bold fw-bold mt-2">Group name <small class="text-muted">(optional)</small></label>
                            <input type="text" name="title" class="form-control" maxlength="150"
                                   value="{{ old('title') }}" placeholder="e.g. Ward round 3 Dec, Malaria cases">
                        </div>

                        <div class="col-md-6">
                            <label class="font-weight-bold fw-bold">2. About which patient(s)?</label>
                            <div class="patient-picker position-relative" data-name="patients[]">
                                <input type="text" class="form-control pp-input" placeholder="Search patient name, code or phone...">
                                <div class="pp-results"></div>
                                <div class="pp-chips mt-2">
                                    @foreach($prefillPatients as $p)
                                        <span class="chat-chip">
                                            {{ $p->first_name }} {{ $p->middle_name }} {{ $p->last_name }} - {{ $p->patient_code }}
                                            <span class="rm">&times;</span>
                                            <input type="hidden" name="patients[]" value="{{ $p->id }}">
                                        </span>
                                    @endforeach
                                </div>
                            </div>

                            <label class="font-weight-bold fw-bold mt-3">3. Message</label>
                            <textarea name="body" rows="3" class="form-control" placeholder="Write a message...">{{ old('body') }}</textarea>

                            <label class="mt-2 small text-muted">Attach files (images, PDF, Word, Excel - up to 5 files, 10 MB each)</label>
                            <input type="file" name="files[]" multiple class="form-control"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt">
                        </div>
                    </div>

                    <div class="text-right text-end mt-3">
                        <button class="btn btn-primary"><i class="fa fa-paper-plane"></i> Start conversation</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- INBOX --}}
        <div class="card">
            <div class="card-header bg-white">
                <form method="GET" action="{{ route('chat.index') }}" class="d-flex">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 me-2"
                           placeholder="Search by patient, person or group name...">
                    <button class="btn btn-outline-primary"><i class="fa fa-search"></i></button>
                </form>
            </div>

            <div class="list-group list-group-flush chat-list">
                @forelse($conversations as $c)
                    @php
                        $unread = $c->unreadFor($me);
                        $last = $c->latestMessage;
                    @endphp
                    <a href="{{ route('chat.show', $c) }}" class="list-group-item list-group-item-action {{ $unread ? 'unread' : '' }}">
                        <div class="d-flex justify-content-between">
                            <div>
                                <span class="chat-title">
                                    <i class="fa {{ $c->type === 'group' ? 'fa-users' : 'fa-user' }} text-muted"></i>
                                    {{ $c->displayTitle($me) }}
                                </span>
                                @if($c->type === 'group')
                                    <small class="text-muted">({{ $c->participants->count() }} members)</small>
                                @endif
                            </div>
                            <div class="text-right text-end">
                                <small class="text-muted">
                                    {{ optional($c->last_message_at ?? $c->created_at)->timezone('Africa/Addis_Ababa')->format('d M H:i') }}
                                </small>
                                @if($unread)
                                    <span class="badge bg-primary badge-primary ml-1 ms-1">{{ $unread }}</span>
                                @endif
                            </div>
                        </div>

                        @if($c->patients->isNotEmpty())
                            <div>
                                @foreach($c->patients->take(4) as $p)
                                    <span class="chat-chip"><i class="fa fa-user"></i> {{ $p->first_name }} {{ $p->middle_name }} {{ $p->last_name }}</span>
                                @endforeach
                                @if($c->patients->count() > 4)
                                    <span class="chat-chip">+{{ $c->patients->count() - 4 }}</span>
                                @endif
                            </div>
                        @endif

                        <div class="chat-preview">
                            @if($last)
                                @if($last->user)
                                    <strong>{{ $last->user_id === $me ? 'You' : $last->user?->first_name }}:</strong>
                                @endif
                                {{ \Illuminate\Support\Str::limit($last->body ?: ($last->lab_request_id ? 'shared a lab result' : 'sent a file'), 90) }}
                            @else
                                No messages yet
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="list-group-item text-center text-muted py-4">
                        No conversations yet. Click <strong>New conversation</strong> to start one.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="mt-3">
            {{ $conversations->links() }}
        </div>
    </div>
</x-layout>
