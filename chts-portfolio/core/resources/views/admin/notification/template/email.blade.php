@extends('admin.layouts.app')
@section('content')
    @include('admin.notification.top_bar')
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.setting.notification.templates') }}" class="btn btn-outline-secondary btn-sm"><i class="bx bx-arrow-back"></i> @lang('Back')</a>
    </div>
    @include('admin.notification.template.nav')
    @include('admin.notification.template.shortcodes')


    <form action="{{ route('admin.setting.notification.template.update',['email',$template->id]) }}" method="post">
        @csrf
        <div class="row">
            <div class="col-md-12">
                <div class="card mt-4">
                    <div class="card-header bg-primary">
                        <h5 class="card-title text-white mb-0">@lang('Email Template')</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Subject')</label>
                                    <input type="text" class="form-control" placeholder="@lang('Email subject')" name="subject" value="{{ $template->subject }}" required/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Status') <span class="text-danger">*</span></label>
                                    <div class="form-check form-switch mt-2">
                                        <input type="checkbox" class="form-check-input" role="switch" name="email_status" @if($template->email_status) checked @endif>
                                        <label class="form-check-label">@lang('Send Email')</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Email Sent From - Name')</label>
                                    <input type="text" class="form-control" name="email_sent_from_name" value="{{ $template->email_sent_from_name }}">
                                    <small class="text-primary"><i class="bx bx-info-circle"></i> @lang('Make the field empty if you want to use global template\'s name as email sent from name.')</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Email Sent From - Email')</label>
                                    <input type="text" class="form-control" name="email_sent_from_address" value="{{ $template->email_sent_from_address }}">
                                    <small class="text-primary"><i class="bx bx-info-circle"></i> @lang('Make the field empty if you want to use global template\'s email as email sent from.')</small>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Message') <span class="text-danger">*</span></label>
                                    <textarea name="email_body" rows="10" class="form-control" placeholder="@lang('Your message using short-codes')">{{ $template->email_body }}</textarea>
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
