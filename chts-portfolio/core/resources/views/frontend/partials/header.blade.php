@php
    $menuPages = [
        'home' => ['label' => 'Home', 'active' => ['home']],
        'work' => ['label' => 'Works', 'active' => ['work']],
        'team' => ['label' => 'Team', 'active' => ['team']],
        'blog' => ['label' => 'Blog', 'active' => ['blog', 'blog.details']],
        'contact' => ['label' => 'Contact', 'active' => ['contact']],
    ];
@endphp
    <div class="navbar navbar-expand-lg">
        <div data-elementor-type="wp-post" data-elementor-id="4709" class="elementor elementor-4709">
            <div class="elementor-element elementor-element-821cde4 e-flex e-con-boxed e-con e-parent" data-id="821cde4"
                data-element_type="container" data-e-type="container">
                <div class="e-con-inner">
                    <div class="elementor-element elementor-element-298f076 e-con-full e-flex e-con e-child"
                        data-id="298f076" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-40794e4 elementor-widget__width-initial elementor-widget elementor-widget-mivon-header-logo"
                            data-id="40794e4" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-header-logo.default">
                            <div class="elementor-widget-container">
                                <a href="{{ route('home') }}" class="logo">
                                    <img data-lazyloaded="1"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        loading="lazy" data-src="{{ asset('assets/frontend/images/brand/logo-light.png') }}" alt="Logo"
                                        class="logo-light">
                                    <img data-lazyloaded="1"
                                        src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                        loading="lazy" data-src="{{ asset('assets/frontend/images/brand/logo-dark.png') }}" alt="Logo"
                                        class="logo-dark">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-5551037 e-con-full e-flex e-con e-child"
                        data-id="5551037" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-bbdf95c elementor-widget elementor-widget-mivon-header-menu"
                            data-id="bbdf95c" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-header-menu.default">
                            <div class="elementor-widget-container">
                                <div class="navbar-expand-lg">
                                    <div class="collapse navbar-collapse justify-content-center">
                                        <ul id="menu-top-menu" class="navbar-nav">
                                            @foreach ($menuPages as $routeName => $menuPage)
                                                <li class="menu-item nav-item @if (request()->routeIs(...$menuPage['active'])) current-menu-item mil-current @endif">
                                                    <a class="nav-link @if (request()->routeIs(...$menuPage['active'])) mil-active @endif" href="{{ route($routeName) }}"><span
                                                            class="rolling-text">{{ __($menuPage['label']) }}</span></a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-f7bf8e3 e-con-full e-flex e-con e-child"
                        data-id="f7bf8e3" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-5091ce5 elementor-widget elementor-widget-mivon-header-menu-btn"
                            data-id="5091ce5" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-header-menu-btn.default">
                            <div class="elementor-widget-container">
                                <div class="topnav ml-auto">
                                    <div class="menu-icon navbar-menu-btn cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100"
                                            height="100" viewBox="0 0 50 50">
                                            <path
                                                d="M 3 9 A 1.0001 1.0001 0 1 0 3 11 L 47 11 A 1.0001 1.0001 0 1 0 47 9 L 3 9 z M 3 24 A 1.0001 1.0001 0 1 0 3 26 L 47 26 A 1.0001 1.0001 0 1 0 47 24 L 3 24 z M 3 39 A 1.0001 1.0001 0 1 0 3 41 L 47 41 A 1.0001 1.0001 0 1 0 47 39 L 3 39 z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="hamenu">
                                    <div class="close-menu cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100"
                                            height="100" viewBox="0 0 50 50">
                                            <path
                                                d="M 9.15625 6.3125 L 6.3125 9.15625 L 22.15625 25 L 6.21875 40.96875 L 9.03125 43.78125 L 25 27.84375 L 40.9375 43.78125 L 43.78125 40.9375 L 27.84375 25 L 43.6875 9.15625 L 40.84375 6.3125 L 25 22.15625 Z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div class="d-flex">
                                        <div class="menu-links">
                                            <ul id="menu-top-menu-1" class="main-menu rest">
                                                @foreach ($menuPages as $routeName => $menuPage)
                                                    <li class="menu-item @if (request()->routeIs(...$menuPage['active'])) current-menu-item mil-current @endif">
                                                        <a class="link dmenu" href="{{ route($routeName) }}"><span class="fill-text"
                                                                data-text="{{ __($menuPage['label']) }}">{{ __($menuPage['label']) }}</span></a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="cont-info md-hide">
                                            <div class="trans">
                                                <div class="mil-text">
                                                    <div>
                                                        Elevate your digital presence with us — dynamic and impactful
                                                        systems that take your business to the next level.</div>
                                                </div>
                                                <div class="fit-img h-250px o-hidden mt-30px">
                                                    <img data-lazyloaded="1"
                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjAwIiBoZWlnaHQ9IjEyMDAiIHZpZXdCb3g9IjAgMCAxMjAwIDEyMDAiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHN0eWxlPSJmaWxsOiNjZmQ0ZGI7ZmlsbC1vcGFjaXR5OiAwLjE7Ii8+PC9zdmc+"
                                                        loading="lazy" data-src="{{ asset('assets/frontend/images/02.png') }}" alt=""
                                                        width="1200" height="1200" />
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-7">
                                                        <div class="item mt-30px">
                                                            <div class="fs-14 text-uppercase opacity-7 mb-20px">
                                                                <span>
                                                                    Office 1 </span>
                                                            </div>
                                                            <div class="h6">
                                                                <div>
                                                                    7/2, Road no 12, Kallyanpur, Dhaka, Dhaka,
                                                                    Bangladesh 1207<br />
                                                                    <a href="tel:+8801791433064"
                                                                        target="_blank">+88-01791433064</a><br />
                                                                    <a
                                                                        href="mailto:contact@chtsltd.com">contact@chtsltd.com</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5">
                                                        <div class="item mt-30px text-align-right">
                                                            <ul class="rest">
                                                                <li class="hover-this cursor-pointer mb-10px">
                                                                    <a target="_blank"
                                                                        href="https://www.facebook.com/ClassicalHunterTechSolutions"
                                                                        class="hover-anim"> <span>
                                                                            Facebook </span>
                                                                    </a>
                                                                </li>
                                                                <li class="hover-this cursor-pointer mb-10px">
                                                                    <a target="_blank"
                                                                        href="https://wa.me/12345678900"
                                                                        class="hover-anim"> <span>
                                                                            WhatsApp </span>
                                                                    </a>
                                                                </li>
                                                                <li class="hover-this cursor-pointer mb-10px">
                                                                    <a target="_blank"
                                                                        href="https://www.linkedin.com/company/classical-hunter-tech-solutions"
                                                                        class="hover-anim"> <span>
                                                                            LinkedIn </span>
                                                                    </a>
                                                                </li>
                                                                <li class="hover-this cursor-pointer mb-10px">
                                                                    <a target="_blank"
                                                                        href="https://www.instagram.com/ClassicalHunterTechSolutions"
                                                                        class="hover-anim"> <span>
                                                                            Instagram </span>
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
