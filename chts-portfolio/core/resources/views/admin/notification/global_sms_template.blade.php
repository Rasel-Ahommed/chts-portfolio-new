@extends('admin.layouts.app')
@section('content')
    @include('admin.notification.top_bar')
    <div class="row">
        @include('admin.notification.global_template_nav')
        @include('admin.notification.global_shortcodes')

        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">@lang('Global SMS Template')</h5>
                <div class="card-body">
                    <form action="{{ route('admin.setting.notification.global.sms.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">@lang('SMS Sent From') </label>
                                    <input class="form-control" placeholder="@lang('SMS Sent From')" name="sms_from" value="{{ gs('sms_from') }}" required>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">@lang('SMS Body') </label>
                                    <textarea class="form-control" rows="4" placeholder="@lang('SMS Body')" name="sms_template" required>{{ gs('sms_template') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn w-100 btn-primary">@lang('Submit')</button>
                    </form>
                </div>
            </div><!-- card end -->
        </div>

    </div>
@endsection
