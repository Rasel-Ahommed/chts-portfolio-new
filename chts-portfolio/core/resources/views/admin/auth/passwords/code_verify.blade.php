@extends('admin.layouts.master')
@section('panel')
    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <div class="card">
                    <div class="card-body">
                        <!-- Logo -->
                        <div class="app-brand justify-content-center">
                            <a href="{{ route('admin.login') }}"
                               class="app-brand-link gap-2">
                                <span class="app-brand-logo demo">
                                    <img src="{{ siteFavicon() }}"
                                         alt="">
                                </span>
                                <span class="app-brand-text demo text-body fw-bolder">{{ __(gs('site_name')) }}</span>
                            </a>
                        </div>
                        <!-- /Logo -->
                        <h4 class="mb-2">@lang('Verify Code')</h4>
                        <p class="mb-4">@lang('We sent a 6-digit verification code to') <strong>{{ $email }}</strong></p>

                        <form id="formAuthentication"
                              class="mb-3"
                              action="{{ route('admin.password.verify.code') }}"
                              method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="code"
                                       class="form-label">@lang('Verification Code')</label>
                                <input type="text"
                                       class="form-control"
                                       id="code"
                                       name="code"
                                       placeholder="@lang('Enter the 6-digit code')"
                                       maxlength="6"
                                       autocomplete="off"
                                       autofocus />
                            </div>
                            <button class="btn btn-primary d-grid w-100"
                                    type="submit">@lang('Submit')</button>
                        </form>

                        <div class="d-flex flex-wrap justify-content-between">
                            <a href="{{ route('admin.password.reset') }}">@lang('Send code again')</a>
                            <a href="{{ route('admin.login') }}"
                               class="d-flex align-items-center">
                                <i class="bx bx-chevron-left scaleX-n1-rtl bx-sm"></i>
                                @lang('Back to login')
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('style-lib')
    <link rel="stylesheet"  href="{{ asset('assets/admin/css/auth.css') }}">
@endpush
