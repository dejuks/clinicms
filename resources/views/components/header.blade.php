<div class="header">

    {{-- LOGO --}}
    <div class="header-left">

        <a href="{{ route('dashboard') }}" class="logo">

            <img src="{{ asset('logo.jpg') }}" width="35" height="35" alt="Logo">

            <span>Niyana</span>

        </a>

    </div>

    {{-- TOGGLE --}}
    <a id="toggle_btn" href="javascript:void(0);">
        <i class="fa fa-bars"></i>
    </a>

    <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar">
        <i class="fa fa-bars"></i>
    </a>

    {{-- RIGHT MENU --}}
    <ul class="nav user-menu float-right">

        {{-- NOTIFICATIONS --}}
        @php
            $bellCount = $unreadNotifications ?? 0;
        @endphp
        <li class="nav-item dropdown d-none d-sm-block hdr-dd">
            <a href="#" class="nav-link hdr-dd-toggle" title="Notifications">
                <i class="fa fa-bell-o"></i>
                <span class="badge badge-pill bg-danger float-right" id="notif-badge" style="{{ $bellCount ? '' : 'display:none' }}">
                    {{ $bellCount > 99 ? '99+' : $bellCount }}
                </span>
            </a>

            <div class="dropdown-menu dropdown-menu-right notifications hdr-dd-menu" style="width: 360px;">
                <div class="topnav-dropdown-header d-flex justify-content-between align-items-center px-3">
                    <span>Notifications @if($bellCount) ({{ $bellCount }} unread) @endif</span>
                    @if($bellCount)
                        <form method="POST" action="{{ route('notifications.readAll') }}" class="m-0">
                            @csrf
                            <button class="btn btn-link btn-sm p-0">Mark all as read</button>
                        </form>
                    @endif
                </div>

                <div class="drop-scroll" style="max-height: 360px; overflow-y: auto;">
                    @forelse($headerNotifications ?? [] as $notification)
                        <a href="{{ route('notifications.read', $notification->id) }}"
                           class="dropdown-item border-bottom py-2 notification-item unread"
                           style="white-space: normal;">
                            <strong>{{ $notification->title }}</strong><br>
                            <small class="text-muted">{{ \App\Support\NotificationLink::text($notification) }}</small><br>
                            <small class="text-secondary">{{ $notification->created_at->diffForHumans() }}</small>
                        </a>
                    @empty
                        <div class="dropdown-item text-center text-muted py-3">
                            No new notifications
                        </div>
                    @endforelse
                </div>

                <div class="dropdown-footer text-center py-2">
                    <a href="{{ route('notifications.index') }}">View all notifications</a>
                </div>
            </div>
        </li>

        {{-- MESSAGES --}}
        <li class="nav-item dropdown d-none d-sm-block">
            @php
                $chatEnabled = in_array(getRoleName(), \App\Models\ChatConversation::ROLES, true);
                $chatUnread = $chatEnabled ? \App\Models\ChatConversation::unreadCountFor(auth()->id()) : 0;
            @endphp
            <a href="{{ $chatEnabled ? route('chat.index') : 'javascript:void(0);' }}" class="nav-link" title="Messages">
                <i class="fa fa-comment-o"></i>
                <span class="badge badge-pill bg-danger float-right" id="chat-unread-badge">
                    {{ $chatUnread }}
                </span>
            </a>
            @if($chatEnabled)
                <script>
                    setInterval(function () {
                        if (document.hidden) return;
                        fetch(@json(route('chat.unread')), { headers: { 'Accept': 'application/json' } })
                            .then(function (r) { return r.json(); })
                            .then(function (d) { var b = document.getElementById('chat-unread-badge'); if (b) b.textContent = d.count; })
                            .catch(function () {});
                    }, 30000);
                </script>
            @endif

        </li>

        {{-- USER --}}
        <li class="nav-item dropdown has-arrow hdr-dd">

            <a href="#" class="dropdown-toggle nav-link user-link hdr-dd-toggle">

                <span class="user-img">

                    <img class="rounded-circle"
                         src="{{ asset('assets/img/user.jpg') }}"
                         width="30"
                         alt="User">

                    <span class="status online"></span>

                </span>

                <span>{{ auth()->user()->username }}</span>

            </a>

            <div class="dropdown-menu dropdown-menu-right hdr-dd-menu">

                <a class="dropdown-item" href="{{ route('profile') }}">
                    My Profile
                </a>

                <div class="dropdown-divider"></div>

                <a class="dropdown-item text-danger" href="{{ route('logout') }}">
                    <i class="fa fa-sign-out"></i> Logout
                </a>

            </div>

        </li>

    </ul>
</div>

<script>
    /* Header dropdowns (bell + user menu) without Bootstrap's data-toggle:
       the layout loads Bootstrap 4 and 5 scripts, which break each other's dropdowns. */
    (function () {
        function closeAll(except) {
            document.querySelectorAll('.hdr-dd-menu.show').forEach(function (m) {
                if (m !== except) m.classList.remove('show');
            });
        }
        document.querySelectorAll('.hdr-dd-toggle').forEach(function (t) {
            t.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var menu = t.closest('.hdr-dd').querySelector('.hdr-dd-menu');
                var open = menu.classList.contains('show');
                closeAll(menu);
                menu.classList.toggle('show', !open);
            });
        });
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.hdr-dd-menu')) closeAll(null);
        });

        // bell count refresh every 30 seconds
        setInterval(function () {
            if (document.hidden) return;
            fetch(@json(route('notifications.unread')), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    var b = document.getElementById('notif-badge');
                    if (!b) return;
                    b.textContent = d.count > 99 ? '99+' : d.count;
                    b.style.display = d.count ? '' : 'none';
                })
                .catch(function () {});
        }, 30000);
    })();
</script>
