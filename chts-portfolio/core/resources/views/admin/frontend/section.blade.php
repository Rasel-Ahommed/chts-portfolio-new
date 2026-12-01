@extends('admin.layouts.app')

@section('content')
    @php
        $contentSchema = $section->content ?? null;
        $elementSchema = $section->element ?? null;
        $hasElement = isset($section->element) && is_object($section->element);
        $contentValues = $content?->data_values ?? null;
    @endphp

    <div class="row g-4">
        @if ($contentSchema)
        <div class="col-12">
            <div class="card h-100 shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="mb-1">{{ __($section->name) }}</h5>
                        <small class="text-muted">@lang('Update the main content block for this section.')</small>
                    </div>
                    <a href="{{ route('admin.frontend.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bx bx-arrow-back me-1"></i> @lang('Back')
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.frontend.sections.content', $key) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="type" value="content">

                            @php
                                $contentSchema = (array) $contentSchema;
                                $imageFields = $contentSchema['images'] ?? [];
                            @endphp

                            @if (!empty($imageFields))
                                <div class="row g-4 mb-1">
                                    @foreach ($imageFields as $imgKey => $imgMeta)
                                        @php
                                            $currentImage = data_get($contentValues, $imgKey);
                                            $imageSize = data_get($imgMeta, 'size');
                                        @endphp
                                        <div class="col-md-6 col-xl-4">
                                            <div class="mb-2">
                                                <label class="form-label fw-semibold">{{ __(keyToTitle($imgKey)) }}</label>
                                            </div>
                                            <x-image-uploader
                                                class="w-100"
                                                name="image_input[{{ $imgKey }}]"
                                                id="content-image-{{ $imgKey }}"
                                                :image="$currentImage ? frontendImage($key, $currentImage, $imageSize) : null"
                                                :height="250"
                                            />
                                            @if ($imageSize)
                                                <small class="text-muted d-block mt-2">@lang('Recommended size'): {{ $imageSize }}</small>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="row g-4 mt-1">
                                @foreach ($contentSchema as $field => $definition)
                                    @continue($field === 'images')
                                    @continue(in_array($field, ['modal', 'seo'], true))

                                    @php
                                        $value = data_get($contentValues, $field, '');
                                    @endphp

                                    @if ($definition === 'textarea-nic')
                                        <div class="col-12">
                                            <label for="content-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <textarea id="content-{{ $field }}" name="{{ $field }}" rows="10" class="form-control nicEdit">{!! $value !!}</textarea>
                                        </div>
                                    @elseif($definition === 'textarea')
                                        <div class="col-12">
                                            <label for="content-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <textarea id="content-{{ $field }}" name="{{ $field }}" rows="5" class="form-control">{{ $value }}</textarea>
                                        </div>
                                    @elseif($definition === 'icon')
                                        @php
                                            $iconPreview = filled($value)
                                                ? (str_contains($value, '<i') ? $value : '<i class="' . $value . '"></i>')
                                                : '<i class="bx bx-star"></i>';
                                        @endphp
                                        <div class="col-12">
                                            <label for="content-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-label-primary" data-icon-preview="content-{{ $field }}">
                                                    {!! $iconPreview !!}
                                                </span>
                                                <input
                                                    type="text"
                                                    class="form-control iconPicker"
                                                    id="content-{{ $field }}"
                                                    name="{{ $field }}"
                                                    value="{{ $value }}"
                                                    data-icon-sync="content-{{ $field }}"
                                                    placeholder="bx bx-star"
                                                >
                                            </div>
                                            <small class="text-muted">@lang('Select an icon using the picker or enter the icon HTML directly.')</small>
                                        </div>
                                    @elseif($field === 'select' && is_object($definition))
                                        @php $selectName = $definition->name ?? 'select'; @endphp
                                        <div class="col-12">
                                            <label for="content-{{ $selectName }}" class="form-label fw-semibold">{{ __(keyToTitle($selectName)) }}</label>
                                            <select id="content-{{ $selectName }}" name="{{ $selectName }}" class="form-select">
                                                @foreach (($definition->options ?? []) as $optionKey => $optionValue)
                                                    <option value="{{ $optionKey }}" @selected($value == $optionKey)>{{ __($optionValue) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @else
                                        <div class="col-12">
                                            <label for="content-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="content-{{ $field }}"
                                                name="{{ $field }}"
                                                value="{{ $value }}"
                                            >
                                        </div>
                                    @endif
                                @endforeach
                            </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bx bx-save me-1"></i> @lang('Save Changes')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

    </div>
    @if ($hasElement)
        <div class="mt-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="mb-1">@lang('Section Items')</h5>
                        <small class="text-muted">@lang('Manage repeatable cards, rows, or blocks for this section.')</small>
                    </div>

                    @if (!empty($section->element->modal))
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#elementAddModal">
                            <i class="bx bx-plus me-1"></i> @lang('Add New')
                        </button>
                    @else
                        <a href="{{ frontendSectionElementRoute($key) }}" class="btn btn-primary btn-sm">
                            <i class="bx bx-plus me-1"></i> @lang('Add New')
                        </a>
                    @endif
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive text-nowrap">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>@lang('SL')</th>
                                    <th>@lang('Preview')</th>
                                    <th>@lang('Details')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($elements as $data)
                                    @php
                                        $rowValues = (array) ($data->data_values ?? []);
                                        $previewIcon = data_get($rowValues, 'icon');
                                        $previewTitle = data_get($rowValues, 'title') ?: data_get($rowValues, 'heading') ?: data_get($rowValues, 'name');
                                        $previewDescription = data_get($rowValues, 'description') ?: data_get($rowValues, 'subheading');
                                        $images = [];
                                        if (isset($section->element->images) && is_object($section->element->images)) {
                                            foreach ($section->element->images as $imgKey => $imgMeta) {
                                                $imageValue = data_get($rowValues, $imgKey);
                                                $images[$imgKey] = $imageValue ? frontendImage($key, $imageValue, data_get($imgMeta, 'size')) : null;
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($previewIcon)
                                                <span class="avatar avatar-sm rounded-circle bg-label-primary">
                                                    <i class="{{ $previewIcon }} fs-5"></i>
                                                </span>
                                            @elseif(!empty($images))
                                                @php $firstImage = collect($images)->first(fn ($image) => filled($image)); @endphp
                                                @if ($firstImage)
                                                    <img src="{{ $firstImage }}" alt="preview" class="rounded" width="42" height="42">
                                                @else
                                                    <span class="avatar avatar-sm rounded-circle bg-label-secondary">
                                                        <i class="bx bx-layer fs-5"></i>
                                                    </span>
                                                @endif
                                            @else
                                                <span class="avatar avatar-sm rounded-circle bg-label-secondary">
                                                    <i class="bx bx-layer fs-5"></i>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $previewTitle ?: __('Untitled Item') }}</div>
                                            @if ($previewDescription)
                                                <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit(strip_tags($previewDescription), 60) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                                @if (!empty($section->element->modal))
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline-primary btn-sm edit-element-btn"
                                                        data-id="{{ $data->id }}"
                                                        data-values='@json($rowValues)'
                                                        data-images='@json($images)'
                                                    >
                                                        <i class="bx bx-pencil me-1"></i> @lang('Edit')
                                                    </button>
                                                @else
                                                    <a href="{{ frontendSectionElementRoute($key, $data->id) }}" class="btn btn-outline-primary btn-sm">
                                                        <i class="bx bx-pencil me-1"></i> @lang('Edit')
                                                    </a>
                                                @endif

                                                <button type="button" class="btn btn-outline-danger btn-sm confirmationBtn"
                                                    data-question="@lang('Are you sure to remove this item?')"
                                                    data-action="{{ route('admin.frontend.remove', $data->id) }}">
                                                    <i class="bx bx-trash me-1"></i> @lang('Delete')
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bx bx-folder-open fs-1 d-block mb-2"></i>
                                                @lang('No items added yet')
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($hasElement && !empty($section->element->modal))
        @include('admin.frontend.partials.element-modal', ['section' => $section, 'key' => $key, 'action' => route('admin.frontend.sections.content', $key), 'mode' => 'add', 'data' => null])
        @include('admin.frontend.partials.element-modal', ['section' => $section, 'key' => $key, 'action' => route('admin.frontend.sections.content', $key), 'mode' => 'edit', 'data' => null])
    @endif

    <x-confirmation-modal />
@endsection

@push('style')
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/admin/css/fontawesome-iconpicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/nicedit-bs5-theme.css') }}" rel="stylesheet">
    <style>
        .iconpicker-popover.popover.fade:not(.show) {
            opacity: 1 !important;
        }

        .iconpicker-popover.popover {
            z-index: 20000 !important;
        }

        .modal .iconpicker-popover.popover {
            z-index: 20000 !important;
        }

        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .image-uploader-frame {
            max-width: 100%;
        }
    </style>
@endpush

@push('script')
    <script src="{{ asset('assets/admin/js/fontawesome-iconpicker.js') }}"></script>
    <script src="{{ asset('assets/global/js/nicEdit.js') }}"></script>
    <script>
        (function ($) {
            "use strict";

            $('.iconPicker').iconpicker({
                container: document.body
            }).on('iconpickerSelected', function (e) {
                var value = '<i class="' + e.iconpickerValue + '"></i>';
                $(this).val(value).trigger('input');
            });

            var nicEditorSeq = 0;

            function initNicEditField(el) {
                var $el = $(el);
                if ($el.data('nicInitialized')) {
                    return;
                }
                $el.attr('id', 'nicEditor' + nicEditorSeq++);
                new nicEditor({ fullPanel: true }).panelInstance($el.attr('id'), { hasPanel: true });
                $el.data('nicInitialized', true);
            }

            function initModalNicEditors(modal) {
                modal.find('.nicEdit').each(function () {
                    initNicEditField(this);
                });
            }

            bkLib.onDomLoaded(function () {
                $('.nicEdit').not('#elementAddModal .nicEdit, #elementEditModal .nicEdit').each(function () {
                    initNicEditField(this);
                });
            });

            $('#elementAddModal').on('shown.bs.modal', function () {
                initModalNicEditors($(this));
            });

            $('#elementEditModal').on('shown.bs.modal', function () {
                initModalNicEditors($(this));
            });

            $(document).on('mouseover', '.nicEdit-main, .nicEdit-panelContain', function () {
                $('.nicEdit-main').focus();
            });

            function resetModal(modal) {
                modal.find('form')[0].reset();
                modal.find('input[name=id]').val('');
                modal.find('.image-uploader-frame').each(function () {
                    $(this).removeClass('has-image').css('background-image', '');
                });
                modal.find('[data-icon-preview]').html('<i class="bx bx-star"></i>');
                modal.find('textarea.nicEdit').each(function () {
                    var editor = nicEditors.findEditor(this.id);
                    if (editor) {
                        editor.setContent('');
                    }
                });
            }

            function fillModal(modal, values, images) {
                if (values) {
                    $.each(values, function (name, value) {
                        var field = modal.find('[name="' + name + '"]');
                        if (field.length) {
                            if (field.hasClass('nicEdit')) {
                                var editor = nicEditors.findEditor(field.attr('id'));
                                if (editor) {
                                    editor.setContent(value || '');
                                } else {
                                    field.val(value);
                                }
                            } else {
                                field.val(value).trigger('input');
                            }
                        }
                    });
                }

                if (images) {
                    $.each(images, function (name, url) {
                        if (!url) {
                            return;
                        }
                        var frame = modal.find('[name="image_input[' + name + ']"]').closest('.image-uploader-frame');
                        frame.css('background-image', 'url(' + url + ')').addClass('has-image');
                    });
                }
            }

            $(document).on('click', '.edit-element-btn', function () {
                var modal = $('#elementEditModal');
                resetModal(modal);
                modal.find('input[name=id]').val($(this).data('id'));
                fillModal(modal, $(this).data('values'), $(this).data('images'));
                bootstrap.Modal.getOrCreateInstance(modal[0]).show();
            });

            $(document).on('input', '[data-icon-sync]', function () {
                var target = $(this).data('icon-sync');
                var value = $(this).val() || '<i class="bx bx-star"></i>';
                if (value.indexOf('<i') !== 0) {
                    value = '<i class="' + value + '"></i>';
                }
                $('[data-icon-preview="' + target + '"]').html(value);
            });

            $('#elementAddModal').on('hidden.bs.modal', function () {
                resetModal($(this));
            });

            $('#elementEditModal').on('hidden.bs.modal', function () {
                resetModal($(this));
            });

            $('#elementAddModal').on('shown.bs.modal', function () {
                $(document).off('focusin.modal');
            });

            $('#elementEditModal').on('shown.bs.modal', function () {
                $(document).off('focusin.modal');
            });
        })(jQuery);
    </script>
@endpush
