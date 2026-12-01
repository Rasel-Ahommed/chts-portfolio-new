@extends('admin.layouts.app')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-primary p-3 fs-4"><i class="bx bx-group"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Total Subscribers')</span>
                        <h4 class="mb-0">{{ number_format($totalSubscribers) }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-success p-3 fs-4"><i class="bx bx-user-plus"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Today')</span>
                        <h4 class="mb-0">{{ $todaySubscribers }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-info p-3 fs-4"><i class="bx bx-calendar-week"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Last 7 Days')</span>
                        <h4 class="mb-0">{{ $weekSubscribers }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-warning p-3 fs-4"><i class="bx bx-calendar"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('This Month')</span>
                        <h4 class="mb-0">{{ $monthSubscribers }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <x-search-form key-search="yes" date-search="yes" search-name="search" search-label="Email" search-placeholder="Search by email" />
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">{{ __($pageTitle) }}</h5>
                    @if ($subscribers->total())
                        <a href="{{ route('admin.subscriber.export', request()->only('search', 'date')) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bx bx-download me-1"></i> @lang('Export CSV')
                        </a>
                    @endif
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>@lang('Email')</th>
                                <th>@lang('IP Address')</th>
                                <th>@lang('Subscribed At')</th>
                                <th class="text-end">@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subscribers as $subscriber)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="avatar-initial rounded-circle bg-label-primary subscriber-avatar">{{ mb_strtoupper(mb_substr($subscriber->email, 0, 1)) }}</span>
                                            <a href="mailto:{{ $subscriber->email }}" class="fw-medium text-body">{{ $subscriber->email }}</a>
                                        </div>
                                    </td>
                                    <td>{{ $subscriber->ip ?: __('N/A') }}</td>
                                    <td>
                                        {{ showDateTime($subscriber->created_at) }}
                                        <br>
                                        <small class="text-muted">{{ diffForHumans($subscriber->created_at) }}</small>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger confirmationBtn"
                                            data-question="@lang('Are you sure to remove this subscriber?')"
                                            data-action="{{ route('admin.subscriber.delete', $subscriber->id) }}">
                                            <i class="bx bx-trash"></i> @lang('Remove')
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <img src="{{ getImage('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                        <p class="mb-0 text-muted">@lang('No subscribers found.')</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($subscribers->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($subscribers) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('style')
    <style>
        .subscriber-avatar {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            flex-shrink: 0;
        }
    </style>
@endpush
