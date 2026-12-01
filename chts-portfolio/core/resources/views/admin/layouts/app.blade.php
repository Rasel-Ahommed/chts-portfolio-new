@extends('admin.layouts.master')
@section('panel')
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo w-100 mb-3">
                    <a href="{{ route('admin.dashboard') }}" class="app-brand-link w-100">
                        <span class="app-brand-logo demo w-100">
                            <img src="{{ siteLogo() }}" alt="{{ gs('site_name') }}" height="28">
                        </span>
                    </a>

                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
                        <i class="bx bx-chevron-left bx-sm align-middle"></i>
                    </a>
                </div>

                <div class="menu-inner-shadow"></div>

                <ul class="menu-inner py-1">
                    @php $sidenav = file_get_contents(resource_path('views/admin/partials/sidenav.json')); @endphp
                    @include('admin.partials.sidenav')
                </ul>
            </aside>
            <div class="layout-page">
                @include('admin.partials.topnav')
                @php
                    $searchIndex = file_exists(resource_path('views/admin/partials/search.json'))
                        ? file_get_contents(resource_path('views/admin/partials/search.json'))
                        : '{}';
                    $adminRoutes = [];
                    foreach (\Illuminate\Support\Facades\Route::getRoutes() as $route) {
                        $name = $route->getName();
                        if ($name && str_starts_with($name, 'admin.')) {
                            $adminRoutes[] = [$name => url($route->uri())];
                        }
                    }
                @endphp
                <script>
                    window.sidenav = @json(json_decode($sidenav, true));
                    window.searchIndex = @json(json_decode($searchIndex, true));
                    window.routes = @json($adminRoutes);
                </script>

                <div class="admin-spotlight" id="adminSpotlight" aria-hidden="true">
                    <div class="admin-spotlight__dialog" role="dialog" aria-modal="true" aria-label="@lang('Admin spotlight search')">
                        <div class="card border-0 shadow-sm overflow-hidden">
                            <div class="card-body p-0">
                                <div class="admin-spotlight__head border-bottom px-3 py-3">
                                    <div class="spotlight-input-wrap d-flex align-items-center gap-2">
                                        <i class="bx bx-search fs-4 lh-0 text-muted"></i>
                                        <input type="search" class="form-control border-0 shadow-none p-0" id="adminSpotlightInput" name="admin_spotlight_search"
                                               autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false"
                                               placeholder="@lang('Search settings, menus, and admin pages')">
                                    </div>
                                </div>
                                <div class="admin-spotlight__results">
                                    <ul class="list-group list-group-flush" id="adminSpotlightResults"></ul>
                                </div>
                                <div class="admin-spotlight__footer border-top px-3 py-2 d-flex flex-wrap gap-3 justify-content-between text-muted small">
                                    <span><i class="bx bx-mouse"></i> @lang('click to open')</span>
                                    <span><kbd>Ctrl</kbd> <span class="mx-1">+</span> <kbd>K</kbd> @lang('to search')</span>
                                    <span><kbd>ESC</kbd> @lang('to close')</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
@endsection

@push('style')
    <style>
        .admin-search-launcher {
            position: relative;
            min-width: min(100%, 460px);
        }

        .admin-search-launcher .form-control {
            cursor: pointer;
            padding-left: 0.75rem;
        }

        .admin-search-launcher .bx-search {
            color: #697a8d;
        }

        .admin-spotlight {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: block;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            background: rgba(67, 89, 113, 0.28);
            backdrop-filter: blur(1px);
            padding: 20px;
            transition: opacity .24s ease, visibility .24s ease, backdrop-filter .24s ease;
        }

        .admin-spotlight.show {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .admin-spotlight__dialog {
            width: min(740px, 100%);
            margin: 8vh auto 0;
            transform: translateY(28px) scale(.96);
            opacity: 0;
            transition: transform .28s cubic-bezier(.22, 1, .36, 1), opacity .22s ease;
        }

        .admin-spotlight.show .admin-spotlight__dialog {
            transform: translateY(0) scale(1);
            opacity: 1;
        }

        .admin-spotlight__results {
            max-height: min(56vh, 560px);
            overflow-y: auto;
        }

        .admin-spotlight__head .form-control::placeholder {
            color: #a1acb8;
        }

        .search-list-link {
            color: #566a7f;
            border-radius: 0.75rem;
            transition: background-color .18s ease, color .18s ease, box-shadow .18s ease, transform .18s ease;
        }

        .search-list-link * {
            transition: color .18s ease, background-color .18s ease, border-color .18s ease, transform .18s ease;
        }

        .search-list-link:hover,
        .list-group-item.active .search-list-link {
            background: linear-gradient(135deg, #696cff 0%, #5f61ff 100%);
            color: #fff !important;
            box-shadow: 0 8px 18px rgba(105, 108, 255, 0.22);
            transform: translateY(-1px);
        }

        .search-list-link:hover .search-title,
        .search-list-link:hover .search-subtitle,
        .list-group-item.active .search-list-link .search-title,
        .list-group-item.active .search-list-link .search-subtitle {
            color: #fff !important;
        }

        .search-item-icon {
            width: 42px;
            height: 42px;
            color: #696cff;
            flex: 0 0 42px;
        }

        .search-item-arrow {
            font-size: 1.1rem;
        }

        .search-subtitle {
            line-height: 1.3;
        }

        .admin-spotlight__footer kbd {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 6px;
            border-radius: 4px;
            background: #f5f5f9;
            border: 1px solid #d9dee3;
            color: #566a7f;
            font-size: 10px;
            font-weight: 700;
            box-shadow: none;
        }

        .app-brand-logo img{
            width: 130px;
            height: auto;
        }
    </style>
@endpush
