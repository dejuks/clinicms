@php
    $mine = $m->user_id === auth()->id();
    $system = $m->user_id === null;
    $roleColors = ['doctor' => '#0d6efd', 'nurse' => '#198754', 'laboratory' => '#6f42c1', 'cashier' => '#fd7e14'];
    $role = optional(optional($m->user)->role)->name;
@endphp

@if($system)
    <div class="chat-system" data-id="{{ $m->id }}">
        <span>{{ $m->body }} &middot; {{ $m->created_at->timezone('Africa/Addis_Ababa')->format('d M H:i') }}</span>
    </div>
@else
    <div class="chat-row {{ $mine ? 'mine' : 'theirs' }}" data-id="{{ $m->id }}">
        <div class="chat-bubble">
            @unless($mine)
                <div class="chat-author" style="color: {{ $roleColors[$role] ?? '#555' }}">
                    {{ $m->user?->first_name }} {{ $m->user?->last_name }}
                    <small class="text-muted">({{ $role === 'laboratory' ? 'Lab' : ucfirst((string) $role) }})</small>
                </div>
            @endunless

            @if($m->labRequest)
                <div class="chat-ref">
                    <i class="fa fa-flask"></i>
                    Lab request #{{ $m->labRequest?->id }}
                    @if($m->patient) &middot; {{ $m->patient?->first_name }} {{ $m->patient?->middle_name }} {{ $m->patient?->last_name }} @endif
                    &middot; <span class="badge bg-secondary">{{ ucfirst($m->labRequest?->status) }}</span>
                    <div class="chat-ref-items">
                        @foreach($m->labRequest?->items as $item)
                            <div>
                                <strong>{{ optional($item->labTest)->name }}:</strong>
                                {{ \Illuminate\Support\Str::limit(optional($item->laboratoryResult)->result ?? $item->result ?? 'no result yet', 120) }}
                            </div>
                        @endforeach
                    </div>
                </div>
            @elseif($m->patient)
                <div class="chat-ref">
                    <i class="fa fa-user"></i>
                    {{ $m->patient?->first_name }} {{ $m->patient?->middle_name }} {{ $m->patient?->last_name }} ({{ $m->patient?->patient_code }})
                </div>
            @endif

            @if(filled($m->body))
                <div class="chat-text">{!! nl2br(e($m->body)) !!}</div>
            @endif

            @foreach($m->attachments as $a)
                @if($a->isImage())
                    <a href="{{ route('chat.attachment', [$a, 'inline' => 1]) }}" target="_blank">
                        <img src="{{ route('chat.attachment', [$a, 'inline' => 1]) }}" class="chat-img" alt="{{ $a->original_name }}">
                    </a>
                @else
                    <a class="chat-file" href="{{ route('chat.attachment', $a) }}">
                        <i class="fa {{ $a->mime_type === 'application/pdf' ? 'fa-file-pdf-o' : 'fa-file-o' }}"></i>
                        {{ $a->original_name }} <small>({{ $a->humanSize() }})</small>
                    </a>
                @endif
            @endforeach

            <div class="chat-time">{{ $m->created_at->timezone('Africa/Addis_Ababa')->format('d M H:i') }}</div>
        </div>
    </div>
@endif
