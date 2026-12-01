@php
    $isEdit = $mode === 'edit';
    $modalId = $isEdit ? 'elementEditModal' : 'elementAddModal';
    $title = $isEdit ? __('Update') . ' ' . __($section->name) . ' ' . __('Item') : __('Add New') . ' ' . __($section->name) . ' ' . __('Item');
    $buttonText = $isEdit ? __('Update Changes') : __('Save Item');
    $currentData = $isEdit && isset($data) ? (array) ($data->data_values ?? []) : [];
    $currentImages = [];

    if (isset($section->element->images) && is_object($section->element->images)) {
        foreach ($section->element->images as $imgKey => $imgMeta) {
            $imageValue = data_get($currentData, $imgKey);
            $currentImages[$imgKey] = $imageValue ? frontendImage($key, $imageValue, data_get($imgMeta, 'size')) : null;
        }
    }
@endphp

<div id="{{ $modalId }}" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-1">{{ $title }}</h5>
                    <small class="text-muted">@lang('Use this form to manage repeatable frontend items.')</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="@lang('Close')"></button>
            </div>

            <form action="{{ $action }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="type" value="element">
                @if ($isEdit)
                    <input type="hidden" name="id" value="{{ $data->id ?? '' }}">
                @endif

                <div class="modal-body">
                    <div class="row g-4">
                        @if (isset($section->element))
                            @php $elementSchema = (array) $section->element; @endphp

                            @if (!empty($elementSchema['images'] ?? []))
                                @foreach ($elementSchema['images'] as $imgKey => $imgMeta)
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">{{ __(keyToTitle($imgKey)) }}</label>
                                        <x-image-uploader
                                            class="w-100"
                                            name="image_input[{{ $imgKey }}]"
                                            id="{{ $modalId }}-image-{{ $imgKey }}"
                                            :image="$isEdit && !empty($currentImages[$imgKey]) ? $currentImages[$imgKey] : null"
                                            :size="160"
                                        />
                                        @if (data_get($imgMeta, 'size'))
                                            <small class="text-muted d-block mt-2">@lang('Recommended size'): {{ data_get($imgMeta, 'size') }}</small>
                                        @endif
                                    </div>
                                @endforeach
                            @endif

                            @foreach ($elementSchema as $field => $definition)
                                @continue(in_array($field, ['modal', 'seo', 'images'], true))

                                @php
                                    $value = $isEdit ? data_get($currentData, $field, '') : '';
                                @endphp

                                @if ($definition === 'textarea-nic')
                                    <div class="col-12">
                                        <label for="{{ $modalId }}-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                        <textarea id="{{ $modalId }}-{{ $field }}" name="{{ $field }}" rows="6" class="form-control nicEdit">{!! $value !!}</textarea>
                                    </div>
                                @elseif($definition === 'textarea')
                                    <div class="col-12">
                                        <label for="{{ $modalId }}-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                        <textarea id="{{ $modalId }}-{{ $field }}" name="{{ $field }}" rows="4" class="form-control">{{ $value }}</textarea>
                                    </div>
                                @elseif($definition === 'icon')
                                    @php
                                        $iconPreview = filled($value)
                                            ? (str_contains($value, '<i') ? $value : '<i class="' . $value . '"></i>')
                                            : '<i class="bx bx-star"></i>';
                                    @endphp
                                    <div class="col-12">
                                        <label for="{{ $modalId }}-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-label-primary" data-icon-preview="{{ $modalId . '-' . $field }}">
                                                {!! $iconPreview !!}
                                            </span>
                                            <input
                                                type="text"
                                                class="form-control iconPicker"
                                                id="{{ $modalId }}-{{ $field }}"
                                                name="{{ $field }}"
                                                value="{{ $value }}"
                                                data-icon-sync="{{ $modalId . '-' . $field }}"
                                                placeholder="bx bx-star"
                                            >
                                        </div>
                                        <small class="text-muted">@lang('Select an icon using the picker or enter the icon HTML directly.')</small>
                                    </div>
                                @elseif($field === 'select' && is_object($definition))
                                    @php $selectName = $definition->name ?? 'select'; @endphp
                                    <div class="col-12">
                                        <label for="{{ $modalId }}-{{ $selectName }}" class="form-label fw-semibold">{{ __(keyToTitle($selectName)) }}</label>
                                        <select id="{{ $modalId }}-{{ $selectName }}" name="{{ $selectName }}" class="form-select">
                                            @foreach (($definition->options ?? []) as $optionKey => $optionValue)
                                                <option value="{{ $optionKey }}" @selected($value == $optionKey)>{{ __($optionValue) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @else
                                    <div class="col-12">
                                        <label for="{{ $modalId }}-{{ $field }}" class="form-label fw-semibold">{{ __(keyToTitle($field)) }}</label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="{{ $modalId }}-{{ $field }}"
                                            name="{{ $field }}"
                                            value="{{ $value }}"
                                        >
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i> {{ $buttonText }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
