@php
    $sideBarLinks = json_decode($sidenav);
@endphp

@foreach ($sideBarLinks as $key => $data)
    @if (isset($data->header))
        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ __($data->header) }}</span>
        </li>
    @endif

    @if (isset($data->submenu))
        <li class="menu-item {{ isset($data->menu_active) ? menuActive($data->menu_active, true) : '' }}">
            <a href="javascript:void(0);"
               class="menu-link menu-toggle">
                <i class="menu-icon tf-icons {{ $data->icon ?? '' }}"></i>
                <div>{{ isset($data->title) ? __($data->title) : '' }}</div>
            </a>
            <ul class="menu-sub">
                @foreach ($data->submenu as $menu)
                    @php
                        $submenuParams = null;
                        if (isset($menu->params)) {
                            foreach ($menu->params as $paramVal) {
                                $submenuParams[] = array_values((array) $paramVal)[0];
                            }
                        }
                    @endphp
                    <li class="menu-item {{ isset($menu->menu_active) ? menuActive($menu->menu_active) : '' }}">
                        <a href="{{ isset($menu->route_name) ? route($menu->route_name, $submenuParams) : 'javascript:void(0);' }}"
                           class="menu-link">
                            <div>{{ __($menu->title) }}</div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
    @elseif (isset($data->route_name))
        @php
            $mainParams = null;
            if (isset($data->params)) {
                foreach ($data->params as $paramVal) {
                    $mainParams[] = array_values((array) $paramVal)[0];
                }
            }
        @endphp
        <li class="menu-item {{ isset($data->menu_active) ? menuActive($data->menu_active) : '' }}">
            <a href="{{ route($data->route_name, $mainParams) }}"
               class="menu-link">
                <i class="menu-icon tf-icons {{ $data->icon ?? '' }}"></i>
                <div>{{ isset($data->title) ? __($data->title) : '' }}</div>
            </a>
        </li>
    @endif
@endforeach
