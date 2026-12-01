@extends('admin.layouts.app')
@section('content')
    @include('admin.notification.top_bar')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Subject')</th>
                                <th>@lang('Email')</th>
                                <th>@lang('SMS')</th>
                                <th>@lang('Push')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($templates as $template)
                            <tr>
                                <td><span class="fw-medium">{{ __($template->name) }}</span></td>
                                <td>{{ __($template->subject) }}</td>
                                <td>
                                    @if($template->email_status == Status::ENABLE)
                                        <span class="badge bg-label-success">@lang('Enabled')</span>
                                    @else
                                        <span class="badge bg-label-secondary">@lang('Disabled')</span>
                                    @endif
                                </td>
                                <td>
                                    @if($template->sms_status == Status::ENABLE)
                                        <span class="badge bg-label-success">@lang('Enabled')</span>
                                    @else
                                        <span class="badge bg-label-secondary">@lang('Disabled')</span>
                                    @endif
                                </td>
                                <td>
                                    @if($template->push_status == Status::ENABLE)
                                        <span class="badge bg-label-success">@lang('Enabled')</span>
                                    @else
                                        <span class="badge bg-label-secondary">@lang('Disabled')</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.setting.notification.template.edit', ['email',$template->id]) }}" class="btn btn-outline-primary"><i class="bx bx-envelope"></i> @lang('Email')</a>
                                        <a href="{{ route('admin.setting.notification.template.edit', ['sms',$template->id]) }}" class="btn btn-outline-primary"><i class="bx bx-mobile"></i> @lang('SMS')</a>
                                        <a href="{{ route('admin.setting.notification.template.edit', ['push',$template->id]) }}" class="btn btn-outline-primary"><i class="bx bx-bell"></i> @lang('Push')</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <img src="{{ asset('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                    <p class="mb-0 text-muted">@lang('No notification template found.')</p>
                                </td>
                            </tr>
                        @endforelse

                        </tbody>
                    </table><!-- table end -->
                </div>
            </div><!-- card end -->
        </div>
    </div>
@endsection
