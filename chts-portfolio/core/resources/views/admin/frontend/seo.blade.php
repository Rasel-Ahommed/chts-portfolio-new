@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <h5 class="card-header">@lang('SEO Configuration')</h5>
                <div class="card-body">
                    <form id="seoForm" action="{{ route('admin.frontend.seo.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <label class="form-label d-block">@lang('SEO Image')</label>
                                @php $seoImage = isset($seo->data_values->image) ? $seo->data_values->image : null; @endphp
                                <x-image-uploader name="image" id="image" :image="$seoImage ? getImage(getFilePath('seo') . '/' . $seoImage, getFileSize('seo')) : null" />
                            </div>

                            <div class="col-md-9 ps-4">
                                <div class="mb-3">
                                    <label for="keywords" class="form-label">@lang('Meta Keywords')</label>
                                    <small class="text-muted d-block mb-1">@lang('Separate multiple keywords by') <code>,</code> (@lang('comma')) @lang('or') <code>@lang('enter')</code> @lang('key')</small>
                                    <select name="keywords[]" id="keywords" class="form-control select2-auto-tokenize" multiple="multiple" required>
                                        @if (isset($seo->data_values->keywords) && $seo->data_values->keywords)
                                            @foreach ($seo->data_values->keywords as $option)
                                                <option value="{{ $option }}" selected>{{ __($option) }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="meta_robots" class="form-label">@lang('Meta Robots') <small class="text-muted">(@lang('optional'))</small></label>
                                    <input type="text" class="form-control" id="meta_robots" name="meta_robots" value="{{ isset($seo->data_values->meta_robots) ? $seo->data_values->meta_robots : '' }}" placeholder="e.g. noindex, follow">
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">@lang('Meta Description')</label>
                                    <textarea class="form-control" id="description" name="description" rows="3">{{ isset($seo->data_values->description) ? $seo->data_values->description : '' }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="social_title" class="form-label">@lang('Social Title')</label>
                                    <input type="text" class="form-control" id="social_title" name="social_title" value="{{ isset($seo->data_values->social_title) ? $seo->data_values->social_title : '' }}">
                                </div>

                                <div class="mb-3">
                                    <label for="social_description" class="form-label">@lang('Social Description')</label>
                                    <textarea class="form-control" id="social_description" name="social_description" rows="3">{{ isset($seo->data_values->social_description) ? $seo->data_values->social_description : '' }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">@lang('Submit')</button>
                            </div>
                        </div>

                    </form>
                </div>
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
        (function($) {
            "use strict";
            $('.select2-auto-tokenize').each(function() {
                if (!$(this).parent().hasClass('position-relative')) {
                    $(this).wrap('<div class="position-relative"></div>');
                }
                $(this).select2({
                    tags: true,
                    tokenSeparators: [','],
                    dropdownParent: $(this).parent()
                });
            });
        })(jQuery);
    </script>
@endpush
