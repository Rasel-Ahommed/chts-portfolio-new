@extends('admin.layouts.app')
@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="alert alert-warning mb-0">
                @lang('The SEO setting is optional for this page. If you don\'t configure SEO here, the global SEO contents will work for this page, which you can configure from') <a href="{{ route('admin.seo') }}">@lang('Settings > SEO Configuration')</a>.
            </div>
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="mb-0">@lang('SEO Configuration for') {{ __($page->name) }} @lang('Page')</h5>
                    <a href="{{ route('admin.frontend.manage.pages') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i> @lang('Back')
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.frontend.manage.pages.seo.update', $page->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-3 mb-4">
                                <label class="form-label d-block">@lang('SEO Image')</label>
                                @php $seoImage = isset($page->seo_content->image) ? $page->seo_content->image : null; @endphp
                                <x-image-uploader name="image" id="image" :image="$seoImage ? getImage(getFilePath('seo') . '/' . $seoImage, getFileSize('seo')) : null" />
                            </div>

                            <div class="col-md-9 ps-4">
                                <div class="mb-3">
                                    <label for="keywords" class="form-label">@lang('Meta Keywords')</label>
                                    <small class="text-muted d-block mb-1">@lang('Separate multiple keywords by') <code>,</code> (@lang('comma')) @lang('or') <code>@lang('enter')</code> @lang('key')</small>
                                    <select name="keywords[]" id="keywords" class="form-control select2-auto-tokenize" multiple="multiple">
                                        @if (isset($page->seo_content->keywords) && $page->seo_content->keywords)
                                            @foreach ($page->seo_content->keywords as $option)
                                                <option value="{{ $option }}" selected>{{ __($option) }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="meta_robots" class="form-label">@lang('Meta Robots') <small class="text-muted">(@lang('optional'))</small></label>
                                    <input type="text" class="form-control" id="meta_robots" name="meta_robots" value="{{ isset($page->seo_content->meta_robots) ? $page->seo_content->meta_robots : '' }}" placeholder="e.g. noindex, follow">
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">@lang('Meta Description')</label>
                                    <textarea class="form-control" id="description" name="description" rows="3">{{ isset($page->seo_content->description) ? $page->seo_content->description : '' }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="social_title" class="form-label">@lang('Social Title')</label>
                                    <input type="text" class="form-control" id="social_title" name="social_title" value="{{ isset($page->seo_content->social_title) ? $page->seo_content->social_title : '' }}">
                                </div>

                                <div class="mb-3">
                                    <label for="social_description" class="form-label">@lang('Social Description')</label>
                                    <textarea class="form-control" id="social_description" name="social_description" rows="3">{{ isset($page->seo_content->social_description) ? $page->seo_content->social_description : '' }}</textarea>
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
