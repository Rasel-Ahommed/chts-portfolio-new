@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">@lang('GDPR Cookie')</h5>
                <form method="POST" action="{{ route('admin.setting.cookie') }}">
                    @csrf
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label d-block">@lang('Status')</label>
                            <div class="form-check form-switch m-0">
                                <input type="hidden" name="status" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" id="status" name="status" value="1" @checked((bool) old('status', $cookie->data_values->status ?? false))>
                                <label class="form-check-label" for="status">@lang('Enable the cookie consent banner')</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="short_desc" class="form-label">@lang('Short Description')</label>
                            <textarea class="form-control" id="short_desc" rows="5" name="short_desc" required>{{ old('short_desc', $cookie->data_values->short_desc ?? '') }}</textarea>
                            <small class="text-muted">@lang('Shown on the cookie consent banner itself.')</small>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">@lang('Description')</label>
                            <textarea class="form-control nicEdit" id="description" rows="10" name="description">{!! old('description', $cookie->data_values->description ?? '') !!}</textarea>
                            <small class="text-muted">@lang('Full cookie policy content, shown on the cookie policy page.')</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('style-lib')
    <link href="{{ asset('assets/global/css/nicedit-bs5-theme.css') }}" rel="stylesheet">
@endpush

@push('script')
    <script src="{{ asset('assets/global/js/nicEdit.js') }}"></script>
    <script>
        (function ($) {
            "use strict";

            bkLib.onDomLoaded(function () {
                $('.nicEdit').each(function (index) {
                    $(this).attr('id', 'nicEditor' + index);
                    new nicEditor({ fullPanel: true }).panelInstance('nicEditor' + index, { hasPanel: true });
                });
            });

            $(document).on('mouseover', '.nicEdit-main, .nicEdit-panelContain', function () {
                $('.nicEdit-main').focus();
            });
        })(jQuery);
    </script>
@endpush
