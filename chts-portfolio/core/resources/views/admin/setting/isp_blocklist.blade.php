@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header">@lang('ISP Blocklist')</h5>
                <div class="card-body">
                    <div class="alert alert-warning">
                        @lang('Blocking by ISP can affect real users who share the same provider or use a corporate VPN. Use exact ISP / organization names carefully.')
                    </div>

                    <div class="row align-items-center mb-3">
                        <div>
                            <div class="alert alert-primary mb-0">
                                <strong>@lang('Your current ISP'):</strong>
                                {{ $currentIsp['isp'] ?? '--' }}
                                @if (!empty($currentIsp['org']))
                                    <br>
                                    <strong>@lang('Organization'):</strong> {{ $currentIsp['org'] }}
                                @endif
                                @if ($currentIspBlocked)
                                    <span class="badge bg-danger ms-2">@lang('Blocked')</span>
                                @else
                                    <span class="badge bg-primary ms-2">@lang('Not blocked')</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.setting.isp.blocklist.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-5">
                            <label for="isp_name" class="form-label">@lang('ISP / Organization Name')</label>
                            <input type="text" class="form-control" id="isp_name" name="isp_name" value="{{ old('isp_name') }}" placeholder="Microsoft Corporation" required>
                        </div>
                        <div class="col-md-5">
                            <label for="reason" class="form-label">@lang('Reason') <small class="text-muted">(@lang('Optional'))</small></label>
                            <input type="text" class="form-control" id="reason" name="reason" value="{{ old('reason') }}" placeholder="@lang('Optional note for this block')">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">@lang('Add')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>@lang('ISP / Organization')</th>
                                <th>@lang('Reason')</th>
                                <th>@lang('Added')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blockedIsps as $isp)
                                <tr>
                                    <td>
                                        <strong>{{ $isp->isp_name }}</strong>
                                        @if (!empty($currentIsp) && in_array(mb_strtolower($isp->isp_name), array_filter([
                                            mb_strtolower(trim($currentIsp['isp'] ?? '')),
                                            mb_strtolower(trim($currentIsp['org'] ?? '')),
                                        ]), true))
                                            <span class="badge bg-warning text-dark ms-2">@lang('Current ISP')</span>
                                        @endif
                                    </td>
                                    <td>{{ $isp->reason ?: '--' }}</td>
                                    <td>{{ diffForHumans($isp->created_at) }}</td>
                                    <td>
                                        <form action="{{ route('admin.setting.isp.blocklist.delete', $isp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('@lang('Are you sure to remove this ISP from the blocklist?')');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bx bx-trash"></i> @lang('Remove')
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4">
                                        <img src="{{ asset('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                        <p class="mb-0 text-muted">@lang('No blocked ISPs yet')</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($blockedIsps->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($blockedIsps) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
