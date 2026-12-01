@extends('admin.layouts.app')

@section('content')
    <div class="row mb-none-30">
        <div class="col-xl-12">
            <div class="card">
                <form action="{{ route('admin.users.notification.single', $user->id) }}" class="notificationForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="via" value="email">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="row g-3 mb-3">
                                    @if (gs('en'))
                                    <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                                        <div class="notification-via d-flex align-items-center gap-3 p-3 border rounded h-100 border-primary bg-label-primary" data-method="email" role="button">
                                            <span class="avatar-initial rounded bg-label-primary p-2 fs-4"><i class="bx bx-envelope"></i></span>
                                            <h6 class="mb-0">@lang('Send Via Email')</h6>
                                        </div>
                                    </div>
                                    @endif
                                    @if (gs('sn'))
                                    <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                                        <div class="notification-via d-flex align-items-center gap-3 p-3 border rounded h-100" data-method="sms" role="button">
                                            <span class="avatar-initial rounded bg-label-success p-2 fs-4"><i class="bx bx-mobile"></i></span>
                                            <h6 class="mb-0">@lang('Send Via SMS')</h6>
                                        </div>
                                    </div>
                                    @endif
                                    @if (gs('pn'))
                                    <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-4 col-sm-6">
                                        <div class="notification-via d-flex align-items-center gap-3 p-3 border rounded h-100" data-method="push" role="button">
                                            <span class="avatar-initial rounded bg-label-warning p-2 fs-4"><i class="bx bx-bell"></i></span>
                                            <h6 class="mb-0">@lang('Send Via Firebase')</h6>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3 col-md-12 subject-wrapper">
                                <label class="form-label">@lang('Subject') </label>
                                <input type="text" class="form-control" placeholder="@lang('Subject / Title')" name="subject">
                            </div>
                            <div class="mb-3 col-md-12 push-notification-file d-none">
                                <label class="form-label">@lang('Image (optional)') </label>
                                <input type="file" class="form-control" accept=".png,.jpg,.jpeg" name="image">
                                <small class="mt-3 text-muted"> @lang('Supported Files'):<b>@lang('.png, .jpg, .jpeg')</b> </small>
                            </div>
                            <div class="mb-3 col-md-12">
                                <label class="form-label">@lang('Message') </label>
                                <textarea name="message" rows="10" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn w-100 btn-primary">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
@push('style')
    <style>
        .notification-via {
            cursor: pointer;
        }
    </style>
@endpush
@push('script')
    <script>
        (function($) {
            "use strict"

            $('.notification-via').on('click',function () {
                $('.notification-via').removeClass('border-primary bg-label-primary');
                $(this).addClass('border-primary bg-label-primary');
                $('[name=via]').val($(this).data('method'));

                if($(this).data('method') == 'push'){
                    $('.push-notification-file').removeClass('d-none');
                }else{
                    $('.push-notification-file').addClass('d-none');
                    $('.push-notification-file [type=file]').val('');
                }

                if($(this).data('method') == 'push' || $(this).data('method') == 'email'){
                    $('.subject-wrapper').removeClass('d-none');
                }else{
                    $('.subject-wrapper').addClass('d-none')
                }
                $('.subject-wrapper').find('input').val('');
            });

        })(jQuery);
    </script>
@endpush
