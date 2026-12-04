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

        {{-- SOUND ON / OFF for new notifications --}}
        <li class="nav-item d-none d-sm-block">
            <a href="#" class="nav-link" id="notif-sound-toggle" title="Notification sound">
                <i class="fa fa-volume-up" id="notif-sound-icon"></i>
            </a>
        </li>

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
        // NEW NOTIFICATION ALERT: loud alarm sound + pop-up + flashing tab title
        // (checked every 10 seconds; browsers allow sound only after one click on the page)
        // ---------------------------------------------------------------------------
        var lastId = {{ (int) (\App\Models\Notification::where('user_id', auth()->id())->max('id') ?? 0) }};
        var audioCtx = null;
        var soundOn = true;
        try { soundOn = localStorage.getItem('nmc-notif-sound') !== 'off'; } catch (e) {}

        function unlockAudio() {
            try {
                if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                if (audioCtx.state === 'suspended') audioCtx.resume();
            } catch (e) {}
        }
        ['click', 'keydown', 'touchstart'].forEach(function (ev) {
            document.addEventListener(ev, unlockAudio, { passive: true });
        });

        function playAlarm() {
            if (!soundOn || !audioCtx || audioCtx.state !== 'running') return false;
            var t = audioCtx.currentTime + 0.05;
            // compressor + full gain = as loud as the device volume allows
            var comp = audioCtx.createDynamicsCompressor();
            comp.threshold.value = -6; comp.knee.value = 0; comp.ratio.value = 20;
            comp.connect(audioCtx.destination);
            // two rounds of six sharp high/low beeps (about 2.5 seconds)
            for (var round = 0; round < 2; round++) {
                for (var i = 0; i < 6; i++) {
                    var start = t + round * 1.4 + i * 0.2;
                    var osc = audioCtx.createOscillator();
                    var gain = audioCtx.createGain();
                    osc.type = 'square';
                    osc.frequency.value = i % 2 ? 1319 : 988;
                    gain.gain.setValueAtTime(0.0001, start);
                    gain.gain.exponentialRampToValueAtTime(1.0, start + 0.01);
                    gain.gain.setValueAtTime(1.0, start + 0.14);
                    gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.17);
                    osc.connect(gain); gain.connect(comp);
                    osc.start(start); osc.stop(start + 0.18);
                }
            }
            return true;
        }

        function setSoundIcon() {
            var icon = document.getElementById('notif-sound-icon');
            if (icon) icon.className = soundOn ? 'fa fa-volume-up' : 'fa fa-volume-off';
            var link = document.getElementById('notif-sound-toggle');
            if (link) link.title = soundOn ? 'Notification sound ON (click to turn off)' : 'Notification sound OFF (click to turn on)';
        }
        setSoundIcon();
        var toggle = document.getElementById('notif-sound-toggle');
        if (toggle) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                soundOn = !soundOn;
                try { localStorage.setItem('nmc-notif-sound', soundOn ? 'on' : 'off'); } catch (err) {}
                setSoundIcon();
                if (soundOn) { unlockAudio(); setTimeout(playAlarm, 100); } // test beep
            });
        }

        // pop-up in the corner
        function showToast(n, soundPlayed) {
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
            if (!soundPlayed && soundOn) {
                var hint = document.createElement('div');
                hint.style.cssText = 'color:#b45309;font-size:12px;margin-top:6px;';
                hint.textContent = 'Click anywhere on the page once to turn on the alarm sound.';
                a.appendChild(hint);
            }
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
                        var played = playAlarm();
                        d.new.slice().reverse().forEach(function (n) { showToast(n, played); });
                        flashTitle(d.count);
                    }
                    if (d.latest_id > lastId) lastId = d.latest_id;
                })
                .catch(function () {});
        }
        setInterval(checkNotifications, 10000);
    })();
</script>
