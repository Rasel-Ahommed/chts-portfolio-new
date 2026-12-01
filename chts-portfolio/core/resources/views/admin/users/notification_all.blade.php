@extends('admin.layouts.app')

@section('content')
    @php
        $sessionData = session('SEND_NOTIFICATION') ?? [];
        $viaName     = isset($sessionData['via']) ? $sessionData['via'] : 'email';
        $viaText     = isset($sessionData['via']) && $sessionData['via'] == 'push' ? 'Push notification ' : ucfirst($viaName);
    @endphp

    @empty(!$sessionData)
        <div class="notification-data-and-loader">
            <div class="row g-4 mb-4 justify-content-center">
                <div class="col-sm-7">
                    <div class="row g-4">
                        <div class="col-sm-6">
                            <div class="card h-100">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <span class="avatar-initial rounded bg-label-primary p-3 fs-4"><i class="bx bx-list-ul"></i></span>
                                    <div>
                                        <span class="d-block text-muted">{{ $viaText }} @lang('should be sent')</span>
                                        <h4 class="mb-0">{{ isset($sessionData['total_user']) ? $sessionData['total_user'] : '' }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card h-100">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <span class="avatar-initial rounded bg-label-success p-3 fs-4"><i class="bx bx-envelope"></i></span>
                                    <div>
                                        <span class="d-block text-muted">{{ $viaText }} @lang('has been sent')</span>
                                        <h4 class="mb-0">{{ isset($sessionData['total_sent']) ? $sessionData['total_sent'] : '' }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card h-100">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <span class="avatar-initial rounded bg-label-warning p-3 fs-4"><i class="bx bx-paper-plane"></i></span>
                                    <div>
                                        <span class="d-block text-muted">{{ $viaText }} @lang('has yet to be sent')</span>
                                        <h4 class="mb-0">{{ (isset($sessionData['total_user']) ? $sessionData['total_user'] : 0) - (isset($sessionData['total_sent']) ? $sessionData['total_sent'] : 0) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card h-100">
                                <div class="card-body d-flex align-items-center gap-3">
                                    <span class="avatar-initial rounded bg-label-info p-3 fs-4"><i class="bx bx-envelope-open"></i></span>
                                    <div>
                                        <span class="d-block text-muted">{{ $viaText }} @lang('per batch')</span>
                                        <h4 class="mb-0">{{ isset($sessionData['batch']) ? $sessionData['batch'] : '' }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body p-5 text-center">
                                    <div class="coaling-loader d-flex flex-column justify-content-center">
                                        <div class="countdown">
                                            <div class="coaling-time">
                                                <span class="coaling-time-count">{{ isset($sessionData['cooling_time']) ? $sessionData['cooling_time'] : '' }}</span>
                                            </div>
                                            <div class="svg-count">
                                                <svg viewBox="0 0 100 100">
                                                    <circle r="45" cx="50" cy="50" id="animate-circle"></circle>
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="mt-2">
                                            @lang("$viaText will be sent again with a") <span class="coaling-time-count"></span>
                                            @lang(' second delay. Avoid closing or refreshing the browser.')
                                        </p>
                                        <p class="text-primary">
                                            @lang(' ' . (isset($sessionData['total_sent']) ? $sessionData['total_sent'] : 0) . ' out of ' . (isset($sessionData['total_user']) ? $sessionData['total_user'] : 0) . ' ' . $viaName . ' were successfully transmitted')
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endempty

    <div class="row @empty(!$sessionData) d-none @endempty">
        <div class="col-xl-12">
            <div class="card">
                <form action="{{ route('admin.users.notification.all.send') }}" class="notify-form" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="via" value="{{ $viaName }}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="row g-3 mb-3">
                                    @if (gs('en'))
                                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                                            <div class="notification-via d-flex align-items-center gap-3 p-3 border rounded h-100 {{ $viaName == 'email' ? 'border-primary bg-label-primary' : '' }}" data-method="email" role="button">
                                                <span class="avatar-initial rounded bg-label-primary p-2 fs-4"><i class="bx bx-envelope"></i></span>
                                                <h6 class="mb-0">@lang('Send Via Email')</h6>
                                            </div>
                                        </div>
                                    @endif
                                    @if (gs('sn'))
                                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                                            <div class="notification-via d-flex align-items-center gap-3 p-3 border rounded h-100 {{ $viaName == 'sms' ? 'border-primary bg-label-primary' : '' }}" data-method="sms" role="button">
                                                <span class="avatar-initial rounded bg-label-success p-2 fs-4"><i class="bx bx-mobile"></i></span>
                                                <h6 class="mb-0">@lang('Send Via SMS')</h6>
                                            </div>
                                        </div>
                                    @endif
                                    @if (gs('pn'))
                                        <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                                            <div class="notification-via d-flex align-items-center gap-3 p-3 border rounded h-100 {{ $viaName == 'push' ? 'border-primary bg-label-primary' : '' }}" data-method="push" role="button">
                                                <span class="avatar-initial rounded bg-label-warning p-2 fs-4"><i class="bx bx-bell"></i></span>
                                                <h6 class="mb-0">@lang('Send Via Firebase')</h6>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Being Sent To') </label>
                                    <select class="form-select form-control select2" name="being_sent_to" required>
                                        @foreach ($notifyToUser as $key => $toUser)
                                            <option value="{{ $key }}" @selected(old('being_sent_to', (isset($sessionData['being_sent_to']) ? $sessionData['being_sent_to'] : '')) == $key)>{{ __($toUser) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="input-append">
                                </div>
                            </div>
                            <div class="mb-3 col-md-12 subject-wrapper">
                                <label class="form-label">@lang('Subject') <span class="text-danger">*</span> </label>
                                <input type="text" class="form-control" placeholder="@lang('Subject / Title')" name="subject"
                                    value="{{ old('subject', isset($sessionData['subject']) ? $sessionData['subject'] : '') }}">
                            </div>
                            <div class="mb-3 col-md-12 push-notification-file d-none">
                                <label class="form-label">@lang('Image (optional)') </label>
                                <input type="file" class="form-control" name="image" accept=".png,.jpg,.jpeg">
                                <small class="mt-3 text-muted"> @lang('Supported Files'):<b>@lang('.png, .jpg, .jpeg')</b> </small>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">@lang('Message') <span class="text-danger">*</span> </label>
                                    <textarea class="form-control" name="message" rows="10">{{ old('message', isset($sessionData['message']) ? $sessionData['message'] : '') }}</textarea>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-4 start-from-col">
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Start Form') </label>
                                            <input class="form-control" name="start" value="{{ old('start', isset($sessionData['start']) ? $sessionData['start'] : 1) }}"
                                                type="number" placeholder="@lang('Start form user id. e.g. 1')" required>
                                        </div>
                                    </div>
                                    <div class="col-md-4 per-batch-col">
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Per Batch') </label>
                                            <div class="input-group">
                                                <input class="form-control" name="batch" value="{{ old('batch', isset($sessionData['batch']) ? $sessionData['batch'] : '') }}"
                                                    type="number" placeholder="@lang('How many user')" required>
                                                <span class="input-group-text">
                                                    @lang('User')
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 cooling-period-col">
                                        <div class="mb-3">
                                            <label class="form-label">@lang('Cooling Period') </label>
                                            <div class="input-group">
                                                <input class="form-control" name="cooling_time"
                                                    value="{{ old('cooling_time', isset($sessionData['batch']) ? $sessionData['batch'] : '') }}" type="number"
                                                    placeholder="@lang('Waiting time')" required>
                                                <span class="input-group-text">
                                                    @lang('Seconds')
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button class="btn w-100 btn-primary me-2" type="submit">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@push('style-lib')
    <link href="{{ asset('assets/global/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/select2-bs5-theme.css') }}" rel="stylesheet">
@endpush

@push('script')
    <script src="{{ asset('assets/global/js/select2.min.js') }}"></script>
    <script>
        let formSubmit = false;

        (function($) {
            "use strict"

            $('.select2').each(function() {
                if (!$(this).parent().hasClass('position-relative')) {
                    $(this).wrap('<div class="position-relative"></div>');
                }
                $(this).select2({
                    dropdownParent: $(this).parent()
                });
            });

            $('select[name=being_sent_to]').on('change', function(e) {
                let methodName = $(this).val();
                if (!methodName) return;
                methodName = methodName.toUpperCase();

                if (methodName == 'SELECTEDUSERS') {
                    $('.input-append').html(`
                    <div class="mb-3" id="user_list_wrapper">
                        <label class="form-label required">@lang('Select User')</label>
                        <select name="user[]" class="form-select" id="user_list" required multiple>
                            @foreach ($allUsers as $selectableUser)
                                <option value="{{ $selectableUser->id }}">{{ $selectableUser->fullname }} ({{ $selectableUser->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    `);
                    return;
                }

                $('.input-append').empty();

            }).change();

            $('.notification-via').on('click', function() {

                $('.notification-via').removeClass('border-primary bg-label-primary');
                $(this).addClass('border-primary bg-label-primary');
                $('[name=via]').val($(this).data('method'));

                if ($(this).data('method') == 'push') {
                    $('.push-notification-file').removeClass('d-none');
                } else {
                    $('.push-notification-file').addClass('d-none');
                    $('.push-notification-file [type=file]').val('');
                }

                if ($(this).data('method') == 'push' || $(this).data('method') == 'email') {
                    $('.subject-wrapper').removeClass('d-none');
                } else {
                    $('.subject-wrapper').addClass('d-none')
                }
                $('.subject-wrapper').find('input').val('');
            });

            $(".notify-form").on("submit", function(e) {
                formSubmit = true;
            });

            @empty(!$sessionData)
                $(document).ready(function() {
                    const coalingTimeOut = setTimeout(() => {
                        let coalingTime = Number("{{ $sessionData['cooling_time'] }}");

                        $("#animate-circle").css({
                            "animation": `countdown ${coalingTime}s linear infinite forwards`
                        });

                        let $coalingCountElement = $('.coaling-time-count');

                        $coalingCountElement.text(coalingTime);

                        const coalingIntVal = setInterval(function() {
                            coalingTime--;
                            $coalingCountElement.text(coalingTime);
                            if (coalingTime <= 0) {
                                formSubmit = true;
                                $("#animate-circle").css({
                                    "animation": `unset`
                                });
                                clearInterval(coalingIntVal);
                                clearTimeout(coalingTimeOut);
                                $(".notify-form").submit();
                            }
                        }, 1000);

                    }, 1000);
                });
            @endif

        })(jQuery);

        @if (!empty(isset($sessionData)) && request()->email_sent && request()->email_sent = 'yes')
            window.addEventListener('beforeunload', function(event) {
                if (!formSubmit) {
                    event.preventDefault();
                    event.returnValue = '';
                    var confirmationMessage = 'Are you sure you want to leave this page?';
                    (event || window.event).returnValue = confirmationMessage;
                    return confirmationMessage;
                }
            });
        @endif
    </script>
@endpush


@push('style')
    <style>
        .countdown {
            position: relative;
            height: 100px;
            width: 100px;
            text-align: center;
            margin: 0 auto;
        }

        .coaling-time {
            color: #fff;
            background: #4634ff;
            border-radius: 50%;
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            z-index: 999999;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 24px;
        }

        .coaling-loader svg {
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            transform: rotateY(-180deg) rotateZ(-90deg);
            position: relative;
            z-index: 1;
        }

        .coaling-loader svg circle {
            stroke-dasharray: 314px;
            stroke-dashoffset: 0px;
            stroke-linecap: round;
            stroke-width: 6px;
            stroke: #4634ff;
            fill: transparent;

        }

        .coaling-loader .svg-count {
            width: 100px;
            height: 100px;
            position: relative;
            z-index: 1;
        }

        .coaling-time-count {
            color: #4634ff;
        }

        .notification-via {
            cursor: pointer;
        }

        @keyframes countdown {
            from {
                stroke-dashoffset: 0px;
            }

            to {
                stroke-dashoffset: 314px;
            }
        }
    </style>
@endpush
