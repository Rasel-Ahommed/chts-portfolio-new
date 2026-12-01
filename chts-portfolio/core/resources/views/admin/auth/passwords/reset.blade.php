@extends('admin.layouts.master')
@section('panel')
    <!-- Content -->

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
                        <h4 class="mb-2">@lang('Set New Password')</h4>
                        <p class="mb-4">@lang('Choose a new password for your admin account')</p>

                        <form id="formAuthentication"
                              class="mb-3"
                              action="{{ route('admin.password.change') }}"
                              method="POST">
                            @csrf
                            <input type="hidden"
                                   name="email"
                                   value="{{ $email }}">
                            <input type="hidden"
                                   name="token"
                                   value="{{ $token }}">
                            <div class="mb-3 form-password-toggle">
                                <label class="form-label"
                                       for="password">@lang('New Password')</label>
                                <div class="input-group input-group-merge">
                                    <input type="password"
                                           id="password"
                                           class="form-control"
                                           name="password"
                                           placeholder=".........." />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>
                            <div class="mb-3 form-password-toggle">
                                <label class="form-label"
                                       for="password_confirmation">@lang('Confirm Password')</label>
                                <div class="input-group input-group-merge">
                                    <input type="password"
                                           id="password_confirmation"
                                           class="form-control"
                                           name="password_confirmation"
                                           placeholder=".........." />
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                            </div>
                            <button class="btn btn-primary d-grid w-100"
                                    type="submit">@lang('Change Password')</button>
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

    <!-- / Content -->
@endsection



@push('style-lib')
    <link rel="stylesheet"
          href="{{ asset('assets/admin/css/auth.css') }}">
@endpush
