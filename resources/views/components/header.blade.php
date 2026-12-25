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

        // ---------------------------------------------------------------------------
        // NEW NOTIFICATION ALERT: pop-up + flashing tab title (checked every 10 seconds, no sound)
        // ---------------------------------------------------------------------------
        var lastId = {{ (int) (\App\Models\Notification::where('user_id', auth()->id())->max('id') ?? 0) }};

        // ---------- notification sound (public/assets/sounds/notification.mp3) ----------
        // plays: once right after login if there are unread notifications (only once, however many),
        // and once for every batch of NEW notifications while the user is logged in.
        var notifSound = new Audio(@json(asset('assets/sounds/notification.mp3')));
        notifSound.preload = 'auto';
        notifSound.volume = 1.0;
        var soundPending = false;

        function playNotifSound() {
            try {
                notifSound.pause();
                notifSound.currentTime = 0;
                var p = notifSound.play();
                if (p && p.catch) {
                    // the browser blocks sound until the user clicks the page once: play it at that first click
                    p.catch(function () { soundPending = true; });
                }
            } catch (e) { soundPending = true; }
        }
        function playPendingSound() {
            if (soundPending) { soundPending = false; playNotifSound(); }
        }
        ['click', 'keydown', 'touchstart'].forEach(function (ev) {
            document.addEventListener(ev, playPendingSound, { passive: true });
        });

        @if(session()->pull('notif_login_sound', false) && ($unreadNotifications ?? 0) > 0)
            // first page after login, with unread notifications: sound once
            window.addEventListener('load', playNotifSound);
        @endif
        // pop-up in the corner
        function showToast(n) {
            var box = document.getElementById('notif-toasts');
            if (!box) {
                box = document.createElement('div');
                box.id = 'notif-toasts';
                box.style.cssText = 'position:fixed;right:18px;bottom:18px;z-index:99999;display:flex;flex-direction:column;gap:10px;max-width:360px;';
                document.body.appendChild(box);
            }
            var a = document.createElement('a');
            a.href = n.url;
            a.style.cssText = 'display:block;background:#fff;border-left:6px solid #dc3545;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,.18);padding:12px 14px;color:#1f2937;text-decoration:none;font-size:14px;';
            var title = document.createElement('div');
            title.style.cssText = 'font-weight:700;margin-bottom:3px;';
            title.textContent = '🔔 ' + n.title;
            var text = document.createElement('div');
            text.style.cssText = 'color:#4b5563;font-size:13px;';
            text.textContent = n.text;
            a.appendChild(title); a.appendChild(text);
            box.appendChild(a);
            setTimeout(function () { a.remove(); }, 20000);
        }

        // flashing tab title until the page is looked at
        var baseTitle = document.title, flashTimer = null;
        function flashTitle(count) {
            if (flashTimer) return;
            var on = false;
            flashTimer = setInterval(function () {
                document.title = (on = !on) ? '🔔 (' + count + ') New notification' : baseTitle;
            }, 1000);
        }
        function stopFlash() { if (flashTimer) { clearInterval(flashTimer); flashTimer = null; document.title = baseTitle; } }
        document.addEventListener('visibilitychange', function () { if (!document.hidden) setTimeout(stopFlash, 4000); });
        document.addEventListener('click', stopFlash);

        function checkNotifications() {
            fetch(@json(route('notifications.unread')) + '?after=' + lastId, { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (d) {
                    var b = document.getElementById('notif-badge');
                    if (b) {
                        b.textContent = d.count > 99 ? '99+' : d.count;
                        b.style.display = d.count ? '' : 'none';
                    }
                    if (d.new && d.new.length && d.latest_id > lastId) {
                        playNotifSound(); // once per batch, however many arrived
                        d.new.slice().reverse().forEach(function (n) { showToast(n); });
                        flashTitle(d.count);
                        // Android app (Flutter): also show a phone notification for each new one
                        if (window.flutter_inappwebview && window.flutter_inappwebview.callHandler) {
                            d.new.forEach(function (n) {
                                window.flutter_inappwebview.callHandler('notify', n.title || 'Niyana Clinic', n.text || '', n.url || '');
                            });
                        }
                    }
                    if (d.latest_id > lastId) lastId = d.latest_id;
                })
                .catch(function () {});
        }
        setInterval(checkNotifications, 10000);
    })();
</script>
