@extends('admin.layouts.app')
@section('content')
    @include('admin.notification.top_bar')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.setting.notification.templates') }}" class="btn btn-outline-secondary btn-sm"><i class="bx bx-arrow-back"></i> @lang('Back')</a>
    </div>
    @include('admin.notification.template.nav')
    @include('admin.notification.template.shortcodes')


    <form action="{{ route('admin.setting.notification.template.update',['push',$template->id]) }}" method="post">
        @csrf
        <div class="row">

            <div class="col-md-12">
                <div class="card mt-4">
                    <div class="card-header bg-primary">
                        <h5 class="card-title text-white mb-0">@lang('Push Notification Template')</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Notification Title')</label>
                                    <input type="text" class="form-control" placeholder="@lang('Notification Title')" name="push_title" value="{{ $template->push_title }}">
                                    <small class="text-primary"><i class="bx bx-info-circle"></i> @lang('Make the field empty if you want to use global template\'s title as notification title.')</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Status')</label>
                                    <div class="form-check form-switch mt-2">
                                        <input type="checkbox" class="form-check-input" role="switch" name="push_status" @if($template->push_status) checked @endif>
                                        <label class="form-check-label">@lang('Send Push Notify')</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Message')</label>
                                    <textarea name="push_body" rows="10" class="form-control" placeholder="@lang('Your message using short-codes')" required>{{ $template->push_body }}</textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">@lang('Submit')</button>
                    </div>
                </div>
            </div>

        </div>

    </form>
@endsection
