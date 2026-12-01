@extends('admin.layouts.app')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-primary p-3 fs-4"><i class="bx bx-group"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Total Visits')</span>
                        <h4 class="mb-0">{{ $totalVisits }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-success p-3 fs-4"><i class="bx bx-user-check"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Unique Visitors')</span>
                        <h4 class="mb-0">{{ $uniqueVisitors }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-warning p-3 fs-4"><i class="bx bx-line-chart"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Visits / Day (avg)')</span>
                        <h4 class="mb-0">{{ $averagePerDay }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-info p-3 fs-4"><i class="bx bx-world"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Top Country')</span>
                        <h4 class="mb-0">{{ $topCountry ?: __('N/A') }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <x-search-form key-search="yes" date-search="yes" search-name="search" search-label="IP" search-placeholder="Search by IP">
                        <x-search-select-field name="country" :options="$countryOptions" />
                        <x-search-select-field name="city" :options="$cityOptions" />
                        <x-search-select-field name="isp" label="ISP" :options="$ispOptions" />
                        <x-search-select-field name="browser" :options="$browserOptions" />
                    </x-search-form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>@lang('IP')</th>
                                <th>@lang('Location')</th>
                                <th>@lang('ISP')</th>
                                <th>@lang('Browser / OS')</th>
                                <th>@lang('URL')</th>
                                <th>@lang('Visited')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($visitors as $visitor)
                                <tr>
                                    <td>{{ $visitor->ip }}</td>
                                    <td>
                                        <span class="fw-medium">{{ $visitor->city ?: __('N/A') }}@if($visitor->state), {{ $visitor->state }}@endif</span>
                                        <br>
                                        <small class="text-muted">{{ $visitor->country ?: __('N/A') }} @if($visitor->country_code)({{ $visitor->country_code }})@endif</small>
                                    </td>
                                    <td>{{ $visitor->isp ?: __('N/A') }}</td>
                                    <td>
                                        <span class="fw-medium">{{ $visitor->browser ?: __('N/A') }}</span>
                                        <br>
                                        <small class="text-muted">{{ $visitor->os ?: __('N/A') }}</small>
                                    </td>
                                    <td class="text-truncate" style="max-width: 220px;" title="{{ $visitor->url }}">{{ $visitor->url ?: __('N/A') }}</td>
                                    <td>
                                        {{ showDateTime($visitor->created_at) }}
                                        <br>
                                        <small class="text-muted">{{ diffForHumans($visitor->created_at) }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <img src="{{ asset('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                        <p class="mb-0 text-muted">@lang('No visitors found.')</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($visitors->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($visitors) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
