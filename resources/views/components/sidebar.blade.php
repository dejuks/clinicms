@php
    $role = getRoleName();
    $menus = config('sidebar');
@endphp

<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">

            <ul>

                @foreach($menus as $key => $menu)

                    @if($key === $role || $key === 'common')

                        <li class="menu-title">{{ $menu['title'] }}</li>

                        @foreach($menu['items'] as $item)

                            <li class="{{ isActiveRoute($item['route']) }}">
                                <a href="{{ route($item['route']) }}">
                                    <i class="{{ $item['icon'] }}"></i>
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            </li>

                        @endforeach

                    @endif

                @endforeach

            </ul>

        </div>
    </div>
</div>
