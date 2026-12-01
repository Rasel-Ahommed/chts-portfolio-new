@extends('admin.layouts.app')

@php
    use App\Constants\Status;
    $blog = $blog ?? null;
    $selectedTags = old('tags', $blog?->tags ? (array) $blog->tags : []);
    $selectedKeywords = old('meta_keywords', $blog?->meta_keywords ? (array) $blog->meta_keywords : []);
    $statusValue = old('status', $blog?->status ?? Status::BLOG_PUBLISHED);
    $publishedAt = old('published_at', $blog?->published_at?->format('Y-m-d\TH:i'));
@endphp

@section('content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="mb-1">{{ __($pageTitle) }}</h4>
            <p class="text-muted mb-0">
                @if ($blog)
                    @lang('Last updated') {{ diffForHumans($blog->updated_at) }}
                @else
                    @lang('Write and publish a new article for your blog.')
                @endif
            </p>
        </div>
        <div class="d-flex gap-2">
            @if ($blog && $blog->status == Status::BLOG_PUBLISHED)
                <a href="{{ route('blog.details', $blog->slug) }}" target="_blank" class="btn btn-outline-info">
                    <i class="bx bx-link-external me-1"></i> @lang('View on Site')
                </a>
            @endif
            <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> @lang('Back')
            </a>
        </div>
    </div>

    <form action="{{ route('admin.blog.store', $blog?->id) }}" method="POST" enctype="multipart/form-data" id="blogForm">
        @csrf
        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">@lang('Content')</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold">@lang('Title')</label>
                            <input type="text" name="title" id="title" class="form-control form-control-lg" value="{{ old('title', $blog?->title) }}" maxlength="255" placeholder="@lang('Enter an engaging title')" required>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label for="slug" class="form-label fw-semibold">@lang('Slug')</label>
                                <small class="slug-status"></small>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text text-muted">{{ url('blog') }}/</span>
                                <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $blog?->slug) }}" maxlength="255" placeholder="@lang('auto-generated-from-title')">
                            </div>
                            <small class="text-muted">@lang('Leave empty to generate it from the title. Only letters, numbers and hyphens are kept.')</small>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label for="short_description" class="form-label fw-semibold">@lang('Short Description')</label>
                                <small class="text-muted"><span class="char-count" data-for="short_description">0</span>/500</small>
                            </div>
                            <textarea name="short_description" id="short_description" class="form-control" rows="3" maxlength="500" placeholder="@lang('A short summary shown on blog cards and in search results')" required>{{ old('short_description', $blog?->short_description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">@lang('Blog Content') <span class="text-danger">*</span></label>
                            <textarea name="description" id="blogDescription" rows="18" class="form-control">{{ old('description', $blog?->description) }}</textarea>
                        </div>

                        <div>
                            <label class="form-label fw-semibold">@lang('Tags')</label>
                            <select name="tags[]" class="form-select select2-tags" multiple data-placeholder="@lang('Type a tag and press Enter')">
                                @foreach ($selectedTags as $tag)
                                    <option value="{{ $tag }}" selected>{{ $tag }}</option>
                                @endforeach
                            </select>
                            <small class="text-muted">@lang('Up to 15 tags.')</small>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">@lang('SEO Settings')</h5>
                        <small class="text-muted">@lang('Optional — falls back to title and short description')</small>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label for="meta_title" class="form-label fw-semibold">@lang('Meta Title')</label>
                                <small class="text-muted"><span class="char-count" data-for="meta_title">0</span>/60 @lang('recommended')</small>
                            </div>
                            <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $blog?->meta_title) }}" maxlength="255">
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label for="meta_description" class="form-label fw-semibold">@lang('Meta Description')</label>
                                <small class="text-muted"><span class="char-count" data-for="meta_description">0</span>/160 @lang('recommended')</small>
                            </div>
                            <textarea name="meta_description" id="meta_description" class="form-control" rows="3" maxlength="500">{{ old('meta_description', $blog?->meta_description) }}</textarea>
                        </div>
                        <div>
                            <label class="form-label fw-semibold">@lang('Meta Keywords')</label>
                            <select name="meta_keywords[]" class="form-select select2-tags" multiple data-placeholder="@lang('Type a keyword and press Enter')">
                                @foreach ($selectedKeywords as $keyword)
                                    <option value="{{ $keyword }}" selected>{{ $keyword }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card mb-4 publish-card">
                    <div class="card-header">
                        <h5 class="mb-0">@lang('Publish')</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">@lang('Status')</label>
                            <div class="d-flex gap-2">
                                <input type="radio" class="btn-check" name="status" id="statusPublished" value="{{ Status::BLOG_PUBLISHED }}" @checked($statusValue == Status::BLOG_PUBLISHED)>
                                <label class="btn btn-outline-success flex-fill" for="statusPublished"><i class="bx bx-send me-1"></i> @lang('Published')</label>
                                <input type="radio" class="btn-check" name="status" id="statusDraft" value="{{ Status::BLOG_DRAFT }}" @checked($statusValue == Status::BLOG_DRAFT)>
                                <label class="btn btn-outline-secondary flex-fill" for="statusDraft"><i class="bx bx-edit me-1"></i> @lang('Draft')</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="published_at" class="form-label fw-semibold">@lang('Publish Date')</label>
                            <input type="datetime-local" name="published_at" id="published_at" class="form-control" value="{{ $publishedAt }}">
                            <small class="text-muted">@lang('Empty = publish now. A future date schedules the post.')</small>
                        </div>
                        <div class="mb-4">
                            <label for="author" class="form-label fw-semibold">@lang('Author')</label>
                            <input type="text" name="author" id="author" class="form-control" value="{{ old('author', $blog?->author ?? auth('admin')->user()->name) }}" maxlength="40">
                        </div>
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_pinned" id="is_pinned" value="{{ Status::YES }}" @checked(old('is_pinned', $blog?->is_pinned) == Status::YES)>
                            <label class="form-check-label fw-semibold" for="is_pinned"><i class="bx bx-pin"></i> @lang('Pin to top')</label>
                            <small class="text-muted d-block">@lang('Pinned posts always show first on the blog page and home page.')</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 submit-btn">
                            <i class="bx bx-save me-1"></i> {{ $blog ? __('Update Blog') : __('Save Blog') }}
                        </button>
                    </div>
                    @if ($blog)
                        <div class="card-footer border-top small text-muted d-flex justify-content-between">
                            <span><i class="bx bx-show"></i> {{ number_format($blog->views) }} @lang('views')</span>
                            <span><i class="bx bx-time-five"></i> {{ $blog->read_time }} @lang('min read')</span>
                        </div>
                    @endif
                </div>

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">@lang('Category') <span class="text-danger">*</span></h5>
                        <a href="{{ route('admin.blog.category.index') }}" class="small"><i class="bx bx-cog"></i> @lang('Manage')</a>
                    </div>
                    <div class="card-body">
                        @if ($categories->count())
                            <select name="blog_category_id" class="form-select" required>
                                <option value="" disabled @selected(!old('blog_category_id', $blog?->blog_category_id))>@lang('Select a category')</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('blog_category_id', $blog?->blog_category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        @else
                            <div class="alert alert-warning mb-0">
                                @lang('No category found.') <a href="{{ route('admin.blog.category.index') }}">@lang('Create a category first')</a>.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">@lang('Featured Image') @if (!$blog)<span class="text-danger">*</span>@endif</h5>
                    </div>
                    <div class="card-body">
                        <x-image-uploader name="image" id="blogImage" :image="$blog ? $blog->image_url : null" :height="220"
                            help="{{ __('Recommended size') . ': ' . getFileSize('blog') . 'px. JPG or PNG, max 4MB.' }}" />
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('style-lib')
    <link href="{{ asset('assets/global/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/select2-bs5-theme.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/nicedit-bs5-theme.css') }}" rel="stylesheet">
@endpush

@push('style')
    <style>
        @media (min-width: 1200px) {
            .publish-card {
                position: sticky;
                top: 90px;
                z-index: 2;
            }
        }

        #blogForm .nicEdit-main {
            min-height: 420px;
        }
    </style>
@endpush

@push('script')
    <script src="{{ asset('assets/global/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/nicEdit.js') }}"></script>
    <script>
        (function($) {
            "use strict";

            bkLib.onDomLoaded(function() {
                new nicEditor({ fullPanel: true }).panelInstance('blogDescription', { hasPanel: true });
            });

            $('.select2-tags').each(function() {
                $(this).select2({
                    tags: true,
                    tokenSeparators: [','],
                    width: '100%',
                    placeholder: $(this).data('placeholder'),
                    dropdownParent: $(this).parent()
                });
            });

            $('.char-count').each(function() {
                var counter = $(this);
                var field = $('#' + counter.data('for'));
                var update = function() {
                    counter.text(field.val().length);
                };
                field.on('input', update);
                update();
            });

            var slugInput = $('#slug');
            var slugTouched = slugInput.val().length > 0;
            var slugTimer = null;

            var makeSlug = function(text) {
                return text.toString().toLowerCase().trim()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/[\s_-]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            };

            var checkSlug = function() {
                clearTimeout(slugTimer);
                var value = slugInput.val();
                if (!value) {
                    $('.slug-status').html('');
                    return;
                }
                slugTimer = setTimeout(function() {
                    $.get('{{ route('admin.blog.check.slug', $blog?->id) }}', { slug: value }, function(response) {
                        if (response.exists) {
                            $('.slug-status').html('<span class="text-warning"><i class="bx bx-error"></i> @lang('Already used, a number will be added')</span>');
                        } else {
                            $('.slug-status').html('<span class="text-success"><i class="bx bx-check"></i> @lang('Available')</span>');
                        }
                    });
                }, 400);
            };

            $('#title').on('input', function() {
                if (!slugTouched) {
                    slugInput.val(makeSlug($(this).val()));
                    checkSlug();
                }
            });

            slugInput.on('input', function() {
                slugTouched = $(this).val().length > 0;
                checkSlug();
            }).on('blur', function() {
                $(this).val(makeSlug($(this).val()));
            });

            $('#blogForm').on('submit', function() {
                var editor = nicEditors.findEditor('blogDescription');
                if (editor) {
                    editor.saveContent();
                }
                $(this).find('.submit-btn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> @lang('Saving...')');
            });
        })(jQuery);
    </script>
@endpush
