@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">@lang('General Setting')</h5>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.setting.general') }}" id="general-settings-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="site_name" class="form-label">@lang('Site Title')</label>
                                <input type="text" class="form-control" id="site_name" name="site_name" value="{{ old('site_name', gs('site_name')) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="cur_text" class="form-label">@lang('Currency')</label>
                                <input type="text" class="form-control" id="cur_text" name="cur_text" value="{{ old('cur_text', gs('cur_text')) }}" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="cur_sym" class="form-label">@lang('Currency Symbol')</label>
                                <input type="text" class="form-control" id="cur_sym" name="cur_sym" value="{{ old('cur_sym', gs('cur_sym')) }}" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="timezone" class="form-label">@lang('Timezone')</label>
                                <select class="form-select" id="timezone" name="timezone">
                                    @foreach ($timezones as $key => $timezone)
                                        <option value="{{ $key }}" @selected($key == $currentTimezone)>{{ __($timezone) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="paginate_number" class="form-label">@lang('Record to Display Per page')</label>
                                <select class="form-select" id="paginate_number" name="paginate_number">
                                    <option value="20" @selected(gs('paginate_number') == 20)>@lang('20 items per page')</option>
                                    <option value="50" @selected(gs('paginate_number') == 50)>@lang('50 items per page')</option>
                                    <option value="100" @selected(gs('paginate_number') == 100)>@lang('100 items per page')</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="currency_format" class="form-label">@lang('Currency Showing Format')</label>
                                <select class="form-select" id="currency_format" name="currency_format">
                                    <option value="1" @selected(gs('currency_format') == Status::CUR_BOTH)>@lang('Show Currency Text and Symbol Both')</option>
                                    <option value="2" @selected(gs('currency_format') == Status::CUR_TEXT)>@lang('Show Currency Text Only')</option>
                                    <option value="3" @selected(gs('currency_format') == Status::CUR_SYM)>@lang('Show Currency Symbol Only')</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="base_color" class="form-label">@lang('Site Base Color')</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color colorPicker" value="#{{ gs('base_color') }}" title="@lang('Pick a color')">
                                    <input type="text" class="form-control colorCode" name="base_color" value="{{ old('base_color', gs('base_color')) }}">
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="secondary_color" class="form-label">@lang('Site Secondary Color')</label>
                                <div class="input-group">
                                    <input type="color" class="form-control form-control-color colorPicker" value="#{{ gs('secondary_color') }}" title="@lang('Pick a color')">
                                    <input type="text" class="form-control colorCode" name="secondary_color" value="{{ old('secondary_color', gs('secondary_color')) }}">
                                </div>
                            </div>

                            <div class="col-12 mt-2">
                                <h6 class="mb-3">@lang('Visitor Throttle')</h6>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="visitor_request_limit" class="form-label">@lang('Requests per IP')</label>
                                <input type="number" min="1" max="100000" class="form-control" id="visitor_request_limit" name="visitor_request_limit" value="{{ old('visitor_request_limit', gs('visitor_request_limit') ?: 60) }}" required>
                                <small class="text-muted">@lang('Example: 60 means one IP can make 60 requests within the selected time window.')</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="visitor_time_minutes" class="form-label">@lang('Per Time Set (Minutes)')</label>
                                <input type="number" min="1" max="1440" class="form-control" id="visitor_time_minutes" name="visitor_time_minutes" value="{{ old('visitor_time_minutes', gs('visitor_time_minutes') ?: 1) }}" required>
                                <small class="text-muted">@lang('How long the request counter should watch the IP before resetting.')</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="visitor_lock_minutes" class="form-label">@lang('Lockout Time (Minutes)')</label>
                                <input type="number" min="1" max="1440" class="form-control" id="visitor_lock_minutes" name="visitor_lock_minutes" value="{{ old('visitor_lock_minutes', gs('visitor_lock_minutes') ?: 1) }}" required>
                                <small class="text-muted">@lang('After the limit is hit, the IP is paused for this many minutes.')</small>
                            </div>

                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary w-100" data-submit-button>
                                    <span data-submit-label>@lang('Submit')</span>
                                    <span class="d-none" data-submit-loading><span class="spinner-border spinner-border-sm me-2"></span>@lang('Saving...')</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">@lang('Configuration')</h5>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.setting.configuration') }}" id="configuration-form">
                        @csrf
                        <p class="text-muted small mb-3">@lang('Enable or disable the core system modules below.')</p>
                        @php
                            $configurationItems = [
                                ['name' => 'registration', 'title' => 'User Registration', 'description' => 'Allow new users to create accounts.'],
                                ['name' => 'force_ssl', 'title' => 'Force SSL', 'description' => 'Require secure HTTPS URLs throughout the system.'],
                                ['name' => 'agree', 'title' => 'Agree Policy', 'description' => 'Require users to accept policies during registration.'],
                                ['name' => 'secure_password', 'title' => 'Force Secure Password', 'description' => 'Require mixed-case passwords with numbers and symbols.'],
                                ['name' => 'ev', 'title' => 'Email Verification', 'description' => 'Require email verification before dashboard access.'],
                                ['name' => 'en', 'title' => 'Email Notification', 'description' => 'Allow the system to send email notifications.'],
                                ['name' => 'sv', 'title' => 'Mobile Verification', 'description' => 'Require mobile verification before dashboard access.'],
                                ['name' => 'sn', 'title' => 'SMS Notification', 'description' => 'Allow the system to send SMS notifications.'],
                                ['name' => 'pn', 'title' => 'Push Notification', 'description' => 'Allow the system to send push notifications.'],
                                ['name' => 'visitor_record', 'title' => 'Allow Visitor Record', 'description' => 'Record visitor IP, location, and browser info on site visits.'],
                            ];
                        @endphp
                        <div class="row g-3">
                            @foreach ($configurationItems as $item)
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100 d-flex align-items-start justify-content-between gap-3">
                                        <div>
                                            <label class="form-label fw-semibold mb-1" for="{{ $item['name'] }}">{{ __($item['title']) }}</label>
                                            <p class="text-muted small mb-0">{{ __($item['description']) }}</p>
                                        </div>
                                        <div class="form-check form-switch m-0">
                                            <input type="hidden" name="{{ $item['name'] }}" value="0">
                                            <input class="form-check-input" type="checkbox" role="switch" id="{{ $item['name'] }}" name="{{ $item['name'] }}" value="1" @checked((bool) old($item['name'], gs($item['name'])))>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-primary w-100" data-submit-button>
                                    <span data-submit-label>@lang('Save Configuration')</span>
                                    <span class="d-none" data-submit-loading><span class="spinner-border spinner-border-sm me-2"></span>@lang('Saving...')</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.colorPicker').on('input', function() {
                $(this).siblings('.colorCode').val($(this).val().replace(/^#/, ''));
            });
            $('.colorCode').on('input', function() {
                var value = $(this).val();
                if (/^[a-f0-9]{6}$/i.test(value)) {
                    $(this).siblings('.colorPicker').val('#' + value);
                }
            });
            $('form').on('submit', function() {
                const button = $(this).find('[data-submit-button]');
                button.prop('disabled', true);
                button.find('[data-submit-label]').addClass('d-none');
                button.find('[data-submit-loading]').removeClass('d-none');
            });
        })(jQuery);
    </script>
@endpush
