@extends('admin.layouts.app')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h5 class="mb-1">@lang('Welcome back'), {{ auth('admin')->user()->name }} 👋</h5>
                        <p class="mb-0 text-muted">{{ gs('site_name') }} &middot; {{ now()->format('l, d M Y') }}</p>
                    </div>
                    <a href="{{ route('admin.setting.general') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bx bx-cog"></i> @lang('General Settings')
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.subscriber.index') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-primary p-3 fs-4"><i class="bx bx-envelope"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Newsletter Subscribers')</span>
                        <h4 class="mb-0">{{ number_format($totalSubscribers) }} @if ($todaySubscribers)<small class="text-success fs-6">+{{ $todaySubscribers }} @lang('today')</small>@endif</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.contact.unread') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-warning p-3 fs-4"><i class="bx bx-message-dots"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Unread Messages')</span>
                        <h4 class="mb-0">{{ $unreadContacts }} <small class="text-muted fs-6">/ {{ $totalContacts }}</small></h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.blog.published') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-success p-3 fs-4"><i class="bx bx-news"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Published Blogs')</span>
                        <h4 class="mb-0">{{ $publishedBlogs }}</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.blog.index') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-info p-3 fs-4"><i class="bx bx-show"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Total Blog Views')</span>
                        <h4 class="mb-0">{{ number_format($totalBlogViews) }}</h4>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-primary p-3 fs-4"><i class="bx bx-file"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Total Pages')</span>
                        <h4 class="mb-0">{{ $totalPages }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-success p-3 fs-4"><i class="bx bx-plug"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Active Extensions')</span>
                        <h4 class="mb-0">{{ $activeExtensions }} <small class="text-muted fs-6">/ {{ $totalExtensions }}</small></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-warning p-3 fs-4"><i class="bx bx-bell"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Unread Notifications')</span>
                        <h4 class="mb-0">{{ $unreadNotifications }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-info p-3 fs-4"><i class="bx bx-user"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Admin Accounts')</span>
                        <h4 class="mb-0">{{ $totalAdmins }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-5">
            <div class="card h-100">
                <h5 class="card-header">@lang('Extensions Overview')</h5>
                <div class="card-body">
                    @if ($totalExtensions > 0)
                        <div id="extensionsChart"></div>
                    @else
                        <p class="text-muted text-center mb-0 py-5">@lang('No extensions found')</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card h-100">
                <h5 class="card-header">@lang('Quick Links')</h5>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <a href="{{ route('admin.frontend.manage.pages') }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100">
                                <span class="avatar-initial rounded bg-label-primary p-2"><i class="bx bx-file-blank"></i></span>
                                <div>
                                    <h6 class="mb-0">@lang('Manage Pages')</h6>
                                    <small class="text-muted">@lang('Create and edit static pages')</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('admin.frontend.index') }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100">
                                <span class="avatar-initial rounded bg-label-success p-2"><i class="bx bx-layout"></i></span>
                                <div>
                                    <h6 class="mb-0">@lang('Manage Frontend')</h6>
                                    <small class="text-muted">@lang('Edit homepage sections')</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('admin.extensions.index') }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100">
                                <span class="avatar-initial rounded bg-label-warning p-2"><i class="bx bx-plug"></i></span>
                                <div>
                                    <h6 class="mb-0">@lang('Extensions')</h6>
                                    <small class="text-muted">@lang('Configure third-party scripts')</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a href="{{ route('admin.seo') }}" class="d-flex align-items-center gap-3 p-3 border rounded text-body text-decoration-none h-100">
                                <span class="avatar-initial rounded bg-label-info p-2"><i class="bx bx-search-alt"></i></span>
                                <div>
                                    <h6 class="mb-0">@lang('SEO Configuration')</h6>
                                    <small class="text-muted">@lang('Meta tags and social sharing')</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">@lang('Latest Subscribers')</h5>
                    <a href="{{ route('admin.subscriber.index') }}" class="btn btn-sm btn-outline-primary">@lang('View All')</a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                            @forelse ($latestSubscribers as $subscriber)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="avatar-initial rounded-circle bg-label-primary d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">{{ mb_strtoupper(mb_substr($subscriber->email, 0, 1)) }}</span>
                                            <span class="text-truncate" style="max-width: 220px;">{{ $subscriber->email }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted text-end text-nowrap">{{ diffForHumans($subscriber->created_at) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center py-4">@lang('No subscribers yet')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0">@lang('Recent Notifications')</h5>
                    <a href="{{ route('admin.notifications') }}" class="btn btn-sm btn-outline-primary">@lang('View All')</a>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <tbody>
                            @forelse ($recentNotifications as $notification)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.notification.read', $notification->id) }}" class="text-body text-decoration-none">
                                            {{ __($notification->title) }}
                                        </a>
                                    </td>
                                    <td class="text-muted text-end">{{ diffForHumans($notification->created_at) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center py-4">@lang('No notifications yet')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@if ($totalExtensions > 0)
    @push('script')
        <script>
            (function () {
                "use strict";
                var el = document.querySelector('#extensionsChart');
                var chart = new ApexCharts(el, {
                    chart: { type: 'donut', height: 260 },
                    labels: ['@lang('Active')', '@lang('Inactive')'],
                    series: [{{ $activeExtensions }}, {{ $totalExtensions - $activeExtensions }}],
                    colors: ['#71dd37', '#d9dee3'],
                    legend: { position: 'bottom' },
                    dataLabels: { enabled: true },
                });
                chart.render();
            })();
        </script>
    @endpush
@endif
