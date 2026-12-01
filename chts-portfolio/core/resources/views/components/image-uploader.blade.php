@props([
    'name' => 'image',
    'id' => null,
    'image' => null,
    'accept' => 'image/png, image/jpeg',
    'form' => null,
    'help' => null,
    'height' => 250,
    'width' => '100%',
    'shape' => 'square',
])
@php

    $id = $id ?? 'img-upload-' . $name . '-' . uniqid();
    $hasImage = filled($image);
@endphp
<div class="image-uploader-wrapper">
    <label for="{{ $id }}"
           class="image-uploader-frame image-uploader-{{ $shape }} @if ($hasImage) has-image @endif"
           style="width: {{ $width }}px; height: {{ $height }}px; @if ($hasImage) background-image: url('{{ $image }}') @endif"
           data-preview>
        <span class="image-uploader-empty">
            <i class="bx bx-image-add"></i>
            <small>@lang('Drag & drop or click')</small>
        </span>
        <span class="image-uploader-btn">
            <i class="bx bx-cloud-upload"></i>
        </span>
        <input type="file"
               id="{{ $id }}"
               name="{{ $name }}"
               class="image-uploader-input"
               accept="{{ $accept }}"
               hidden
               @if ($form) form="{{ $form }}" @endif>
    </label>
    @if ($help)
        <small class="text-muted d-block mt-2">{{ $help }}</small>
    @endif
</div>

@once
    @push('style')
        <style>
            .image-uploader-frame {
                position: relative;
                display: flex;
                align-items: flex-end;
                justify-content: flex-end;
                background-color: #f8f8fb;
                background-size: contain;
                background-position: center;
                background-repeat: no-repeat;
                border: 1px dashed #d9dee3;
                border-radius: .75rem;
                cursor: pointer;
                transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
            }

            .image-uploader-frame:hover {
                border-color: var(--bs-primary);
                box-shadow: 0 0 0 4px rgba(105, 108, 255, .08);
            }

            .image-uploader-frame.is-dragging {
                border-color: var(--bs-primary);
                border-style: solid;
                background-color: rgba(105, 108, 255, .06);
                box-shadow: 0 0 0 4px rgba(105, 108, 255, .12);
            }

            .image-uploader-frame.image-uploader-circle {
                border-radius: 50%;
            }

            .image-uploader-empty {
                position: absolute;
                inset: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: .25rem;
                padding: .5rem;
                color: #b6bdc7;
                text-align: center;
                transition: color .2s ease;
            }

            .image-uploader-empty i {
                font-size: 26px;
                line-height: 1;
            }

            .image-uploader-empty small {
                font-size: 11px;
                line-height: 1.2;
                color: #a1a8b3;
            }

            .image-uploader-circle .image-uploader-empty small {
                display: none;
            }

            .image-uploader-frame:hover .image-uploader-empty,
            .image-uploader-frame:hover .image-uploader-empty small {
                color: var(--bs-primary);
            }

            .image-uploader-frame.has-image .image-uploader-empty {
                display: none;
            }

            .image-uploader-btn {
                position: relative;
                z-index: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                margin: 0 -6px -6px 0;
                border-radius: 50%;
                border: 2px solid #fff;
                background-color: var(--bs-primary);
                color: #fff;
                font-size: 16px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, .15);
                pointer-events: none;
            }
        </style>
    @endpush

    @push('script')
        <script>
            (function ($) {
                "use strict";

                function updatePreview(frame, file) {
                    if (!file) return;
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        frame.css('background-image', 'url(' + e.target.result + ')').addClass('has-image');
                    };
                    reader.readAsDataURL(file);
                }

                $(document).on('change', '.image-uploader-input', function () {
                    updatePreview($(this).closest('.image-uploader-frame'), this.files[0]);
                });

                $(document).on('dragover dragenter', '.image-uploader-frame', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $(this).addClass('is-dragging');
                });

                $(document).on('dragleave dragend', '.image-uploader-frame', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    $(this).removeClass('is-dragging');
                });

                $(document).on('drop', '.image-uploader-frame', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var frame = $(this).removeClass('is-dragging');
                    var files = e.originalEvent.dataTransfer.files;
                    if (files.length) {
                        var input = frame.find('.image-uploader-input')[0];
                        input.files = files;
                        updatePreview(frame, files[0]);
                    }
                });
            })(jQuery);
        </script>
    @endpush
@endonce
