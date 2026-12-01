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
                        <h4 class="mb-2">@lang('Forgot Password?') 🔒</h4>
                        <p class="mb-4">@lang("Enter your admin email and we'll send you a verification code to reset your password")</p>

                        <form id="formAuthentication"
                              class="mb-3"
                              action="{{ route('admin.password.reset') }}"
                              method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email"
                                       class="form-label">@lang('Email')</label>
                                <input type="email"
                                       class="form-control"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="@lang('Enter your email')"
                                       autofocus />
                            </div>
                            <button class="btn btn-primary d-grid w-100"
                                    type="submit">@lang('Send Code')</button>
                        </form>

                        <div class="text-center">
                            <a href="{{ route('admin.login') }}"
                               class="d-flex align-items-center justify-content-center">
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
    <link rel="stylesheet"
          href="{{ asset('assets/admin/css/auth.css') }}">
@endpush
