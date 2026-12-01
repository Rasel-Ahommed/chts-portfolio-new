@extends('admin.layouts.app')

@section('content')
    @php
        $elementSchema = $section->element ?? null;
        $elementValues = $data?->data_values ?? null;
        $imageFields = is_object($elementSchema) ? ($elementSchema->images ?? null) : null;
    @endphp

    <div class="row justify-content-center">
        <div class="col-xl-10">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h4 class="mb-1">{{ $pageTitle }}</h4>
                    <p class="text-muted mb-0">@lang('Create or update a repeatable frontend item for this section.')</p>
                </div>

                <a href="{{ frontendSectionListRoute($key) }}" class="btn btn-outline-secondary">
                    <i class="bx bx-arrow-back me-1"></i> @lang('Back')
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0">@lang('Item Details')</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.frontend.sections.content', $key) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="type" value="element">
                        @if (isset($data))
                            <input type="hidden" name="id" value="{{ $data->id }}">
                        @endif

                        <div class="row g-4">
                            @if ($elementSchema)
                                @php $elementSchema = (array) $elementSchema; @endphp

                                @if (!empty($imageFields))
                                    @foreach ($imageFields as $imgKey => $imgMeta)
                                        @php
                                            $currentImage = data_get($elementValues, $imgKey);
                                            $imageSize = data_get($imgMeta, 'size');
                                        @endphp
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold">{{ __(keyToTitle($imgKey)) }}</label>
                                            <x-image-uploader
                                                class="w-100"
                                                name="image_input[{{ $imgKey }}]"
                                                id="element-image-{{ $imgKey }}"
                                                :image="$currentImage ? frontendImage($key, $currentImage, $imageSize) : null"
                                                :size="160"
                                            />
                                            @if ($imageSize)
                                                <small class="text-muted d-block mt-2">@lang('Recommended size'): {{ $imageSize }}</small>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif

                                @foreach ($elementSchema as $field => $definition)
                                    @continue(in_array($field, ['modal', 'seo', 'images'], true))

                                    @php
                                        $value = data_get($elementValues, $field, '');
                                    @endphp

                                    @if ($field === 'slug')
                                        <div class="col-12">
                                            <div class="d-flex justify-content-between">
                                                <label for="element-slug" class="form-label fw-semibold">@lang('Slug')</label>
                                                @if (is_string($definition) && $definition !== 'slug')
                                                    <a href="javascript:void(0)" class="buildSlug" data-source="{{ $definition }}">
                                                        <small><i class="bx bx-link"></i> @lang('Make Slug')</small>
                                                    </a>
                                                @endif
                                            </div>
                                            <input type="text" class="form-control" id="element-slug" name="slug" value="{{ $value }}">
                                            <div class="slug-verification mt-1"></div>
                                        </div>
                                    @elseif ($definition === 'textarea-nic')
                                        <div class="col-12">
                                            <label for="element-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <textarea id="element-{{ $field }}" name="{{ $field }}" rows="10" class="form-control nicEdit">{!! $value !!}</textarea>
                                        </div>
                                    @elseif ($definition === 'textarea')
                                        <div class="col-12">
                                            <label for="element-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <textarea id="element-{{ $field }}" name="{{ $field }}" rows="5" class="form-control">{{ $value }}</textarea>
                                        </div>
                                    @elseif($definition === 'icon')
                                        @php
                                            $iconPreview = filled($value)
                                                ? (str_contains($value, '<i') ? $value : '<i class="' . $value . '"></i>')
                                                : '<i class="bx bx-star"></i>';
                                        @endphp
                                        <div class="col-12">
                                            <label for="element-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-label-primary" data-icon-preview="element-{{ $field }}">
                                                    {!! $iconPreview !!}
                                                </span>
                                                <input
                                                    type="text"
                                                    class="form-control iconPicker"
                                                    id="element-{{ $field }}"
                                                    name="{{ $field }}"
                                                    value="{{ $value }}"
                                                    data-icon-sync="element-{{ $field }}"
                                                    placeholder="bx bx-star"
                                                >
                                            </div>
                                            <small class="text-muted">@lang('Select an icon using the picker or enter the icon HTML directly.')</small>
                                        </div>
                                    @elseif($field === 'select' && is_object($definition))
                                        @php $selectName = $definition->name ?? 'select'; @endphp
                                        <div class="col-12">
                                            <label for="element-{{ $selectName }}" class="form-label fw-semibold">{{ __(keyToTitle($selectName)) }}</label>
                                            <select id="element-{{ $selectName }}" name="{{ $selectName }}" class="form-select">
                                                @foreach (($definition->options ?? []) as $optionKey => $optionValue)
                                                    <option value="{{ $optionKey }}" @selected($value == $optionKey)>{{ __($optionValue) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @else
                                        <div class="col-12">
                                            <label for="element-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="element-{{ $field }}"
                                                name="{{ $field }}"
                                                value="{{ $value }}"
                                            >
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bx bx-save me-1"></i> @lang('Submit')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style-lib')
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/fontawesome-iconpicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/nicedit-bs5-theme.css') }}" rel="stylesheet">
    <style>
        .iconpicker-popover.popover {
            z-index: 20000 !important;
        }

        .modal .iconpicker-popover.popover {
            z-index: 20000 !important;
        }
    </style>
@endpush

@push('script')
    <script src="{{ asset('assets/admin/js/fontawesome-iconpicker.js') }}"></script>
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

            $('.iconPicker').iconpicker({
                container: document.body
            }).on('iconpickerSelected', function (e) {
                var value = `<i class="${e.iconpickerValue}"></i>`;
                $(this).val(value).trigger('input');
            });

            $(document).on('input', '[data-icon-sync]', function () {
                var target = $(this).data('icon-sync');
                var value = $(this).val() || '<i class="bx bx-star"></i>';
                if (value.indexOf('<i') !== 0) {
                    value = '<i class="' + value + '"></i>';
                }
                $('[data-icon-preview="' + target + '"]').html(value);
            });

            $('.buildSlug').on('click', function () {
                var closestForm = $(this).closest('form');
                var source = $(this).data('source');
                var title = closestForm.find('[name="' + source + '"]').val();
                closestForm.find('[name=slug]').val(title).trigger('input');
            });

            $('[name=slug]').on('input', function () {
                var closestForm = $(this).closest('form');
                var submitBtn = closestForm.find('[type=submit]');
                submitBtn.addClass('disabled');
                var slug = $(this).val().toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
                $(this).val(slug);
                var verification = closestForm.find('.slug-verification');
                if (slug) {
                    verification.html('<small class="text-info"><i class="bx bx-loader-alt bx-spin"></i> @lang('Checking')</small>');
                    var url = "{{ route('admin.frontend.sections.element.slug.check', $key) }}"
                        @if (isset($data)) + '/{{ $data->id }}' @endif;
                    $.get(url, { slug: slug }, function (response) {
                        if (!response.exists) {
                            verification.html('<small class="text-success"><i class="bx bx-check"></i> @lang('Available')</small>');
                            submitBtn.removeClass('disabled');
                        } else {
                            verification.html('<small class="text-danger"><i class="bx bx-x"></i> @lang('Slug already exists')</small>');
                        }
                    });
                } else {
                    verification.html('');
                }
            });

            $('form').on('submit', function (e) {
                if ($(this).find('[type=submit]').hasClass('disabled')) {
                    e.preventDefault();
                }
            });
        })(jQuery);
    </script>
@endpush
