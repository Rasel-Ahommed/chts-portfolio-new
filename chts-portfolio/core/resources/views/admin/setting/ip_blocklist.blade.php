@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <h5 class="card-header">@lang('IP Blocklist')</h5>
                <div class="card-body">
                    <div class="row align-items-center mb-3">
                        <div>
                            <div class="alert alert-primary mb-0">
                                <strong>@lang('Your current IP'):</strong> {{ $currentIp }}
                                @if ($currentIpBlocked)
                                    <span class="badge bg-danger ms-2">@lang('Blocked')</span>
                                @else
                                    <span class="badge bg-primary ms-2">@lang('Not blocked')</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.setting.ip.blocklist.store') }}" class="row g-3">
                        @csrf
                        <div class="col-md-5">
                            <label for="ip_address" class="form-label">@lang('IP Address')</label>
                            <input type="text" class="form-control" id="ip_address" name="ip_address" value="{{ old('ip_address') }}" placeholder="192.168.1.10" required>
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
                                <th>@lang('IP Address')</th>
                                <th>@lang('Reason')</th>
                                <th>@lang('Added')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blockedIps as $ip)
                                <tr>
                                    <td>
                                        <strong>{{ $ip->ip_address }}</strong>
                                        @if ($ip->ip_address === $currentIp)
                                            <span class="badge bg-warning text-dark ms-2">@lang('Current IP')</span>
                                        @endif
                                    </td>
                                    <td>{{ $ip->reason ?: '--' }}</td>
                                    <td>{{ diffForHumans($ip->created_at) }}</td>
                                    <td>
                                        <form action="{{ route('admin.setting.ip.blocklist.delete', $ip->id) }}" method="POST" class="d-inline" onsubmit="return confirm('@lang('Are you sure to remove this IP from the blocklist?')');">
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
                                        <p class="mb-0 text-muted">@lang('No blocked IPs yet')</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($blockedIps->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($blockedIps) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
