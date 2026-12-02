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
        <li class="nav-item dropdown d-none d-sm-block">

            <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">

                <i class="fa fa-bell-o"></i>

                <span class="badge badge-pill bg-danger float-right">
                    {{ $unreadNotifications ?? 0 }}
                </span>

            </a>

            <div class="dropdown-menu notifications">

                <div class="topnav-dropdown-header">
                    <span>Notifications</span>
                </div>

                <div class="drop-scroll">

                    @forelse($headerNotifications as $notification)

                        <a href="{{ route('notifications.read', $notification->id) }}"
                           class="dropdown-item border-bottom py-2 notification-item
              {{ $notification->is_read ? 'read' : 'unread' }}"
                           data-id="{{ $notification->id }}">

                            <div>
                                <strong>
                                    {{ $notification->title }}
                                </strong>
                            </div>

                            <small class="text-muted">
                                {{ $notification->message }}
                            </small>

                            <br>

                            <small class="text-secondary">
                                {{ $notification->created_at->diffForHumans() }}
                            </small>

                        </a>

                    @empty

                        <div class="dropdown-item text-center text-muted py-3">
                            No notifications
                        </div>

                    @endforelse

                </div>

                <div class="dropdown-footer text-center">
                    <a href="{{ route('notifications.index') }}">
                        View All
                    </a>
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
        <li class="nav-item dropdown has-arrow">

            <a href="#" class="dropdown-toggle nav-link user-link" data-toggle="dropdown">

                <span class="user-img">

                    <img class="rounded-circle"
                         src="{{ asset('assets/img/user.jpg') }}"
                         width="30"
                         alt="User">

                    <span class="status online"></span>

                </span>

                <span>{{ auth()->user()->username }}</span>

            </a>

            <div class="dropdown-menu dropdown-menu-right">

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
