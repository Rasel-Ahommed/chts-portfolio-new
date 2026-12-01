@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>@lang('Extension')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($extensions as $extension)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ getImage(getFilePath('extensions') . '/' . $extension->image, getFileSize('extensions')) }}" alt="{{ __($extension->name) }}" class="rounded me-2" width="36" height="36">
                                            <span>{{ __($extension->name) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        {!! $extension->statusBadge !!}
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary editBtn" data-name="{{ __($extension->name) }}" data-shortcode="{{ json_encode($extension->shortcode) }}" data-action="{{ route('admin.extensions.update', $extension->id) }}">
                                            <i class="bx bx-cog"></i> @lang('Configure')
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary helpBtn" data-description="{{ __($extension->description) }}" data-support="{{ __($extension->support) }}">
                                            <i class="bx bx-help-circle"></i> @lang('Help')
                                        </button>
                                        <form action="{{ route('admin.extensions.status', $extension->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ $extension->status == \App\Constants\Status::DISABLE ? __('Are you sure to enable this extension?') : __('Are you sure to disable this extension?') }}');">
                                            @csrf
                                            @if ($extension->status == \App\Constants\Status::DISABLE)
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <i class="bx bx-show"></i> @lang('Enable')
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bx bx-hide"></i> @lang('Disable')
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Configure Modal --}}
    <div id="editModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Update Extension'): <span class="extension-name"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    @csrf
                    <div class="modal-body">
                        <label class="form-label fw-bold">@lang('Script')</label>
                        <textarea name="script" class="form-control" required rows="8" placeholder="@lang('Paste your script with proper key')">{{ old('script') }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary w-100" id="editBtn">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Help Modal --}}
    <div id="helpModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Need Help')?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body"></div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";

            $(document).on('click', '.editBtn', function() {
                var modal = $('#editModal');
                var shortcode = $(this).data('shortcode');

                modal.find('.extension-name').text($(this).data('name'));
                modal.find('form').attr('action', $(this).data('action'));

                var html = '';
                $.each(shortcode, function(key, item) {
                    html += `<div class="mb-3">
                        <label class="form-label fw-bold">${item.title}</label>
                        <input name="${key}" class="form-control" placeholder="--" value="${item.value}" required>
                    </div>`;
                });
                modal.find('.modal-body').html(html);

                modal.modal('show');
            });

            $(document).on('click', '.helpBtn', function() {
                var modal = $('#helpModal');
                var path = "{{ asset(getFilePath('extensions')) }}";
                modal.find('.modal-body').html(`<div class="mb-2">${$(this).data('description')}</div>`);
                if ($(this).data('support') != 'na') {
                    modal.find('.modal-body').append(`<img src="${path}/${$(this).data('support')}" alt="Image" class="img-fluid">`);
                }
                modal.modal('show');
            });
        })(jQuery);
    </script>
@endpush
