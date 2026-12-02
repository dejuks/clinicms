<x-layout>
    <div class="content">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0"><i class="fa fa-bell-o"></i> My Notifications</h4>
                <small class="text-muted">{{ $unreadTotal }} unread</small>
            </div>
            <div class="d-flex">
                @if($unreadTotal)
                    <form method="POST" action="{{ route('notifications.readAll') }}" class="mr-2 me-2">
                        @csrf
                        <button class="btn btn-primary btn-sm"><i class="fa fa-check"></i> Mark all as read</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('notifications.clearRead') }}"
                      onsubmit="return confirm('Delete all READ notifications? Unread ones are kept.');">
                    @csrf
                    <button class="btn btn-outline-danger btn-sm"><i class="fa fa-trash"></i> Delete read</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <a class="nav-link {{ request('filter') !== 'unread' ? 'active' : '' }}" href="{{ route('notifications.index') }}">All</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('filter') === 'unread' ? 'active' : '' }}" href="{{ route('notifications.index', ['filter' => 'unread']) }}">
                    Unread <span class="badge bg-danger badge-danger">{{ $unreadTotal }}</span>
                </a>
            </li>
        </ul>

        <div class="card">
            <div class="list-group list-group-flush">
                @forelse($notifications as $notification)
                    <a href="{{ route('notifications.read', $notification->id) }}"
                       class="list-group-item list-group-item-action notification-item {{ $notification->is_read ? 'read' : 'unread' }}">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $notification->title }}</strong>
                            <small class="text-muted">
                                {{ $notification->created_at->timezone('Africa/Addis_Ababa')->format('d M Y H:i') }}
                                ({{ $notification->created_at->diffForHumans() }})
                            </small>
                        </div>
                        <div class="text-muted">{{ \App\Support\NotificationLink::text($notification) }}</div>
                        @unless($notification->is_read)
                            <small class="text-primary">New - click to open</small>
                        @endunless
                    </a>
                @empty
                    <div class="list-group-item text-center text-muted py-4">No notifications.</div>
                @endforelse
            </div>
        </div>

        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
    </div>
</x-layout>
