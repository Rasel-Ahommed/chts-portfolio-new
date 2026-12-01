@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-end mb-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPageModal">
                    <i class="bx bx-plus"></i> @lang('Add New')
                </button>
            </div>

            <div class="card">
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Slug')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pData as $data)
                                <tr>
                                    <td>{{ __($data->name) }}</td>
                                    <td>{{ __($data->slug) }}</td>
                                    <td>
                                        <a href="{{ route('admin.frontend.manage.section', $data->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bx bx-pencil"></i> @lang('Edit')
                                        </a>
                                        <a href="{{ route('admin.frontend.manage.pages.seo', $data->id) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bx bx-search-alt"></i> @lang('SEO')
                                        </a>
                                        @if ($data->is_default == \App\Constants\Status::NO)
                                            <button type="button" class="btn btn-sm btn-outline-danger confirmationBtn"
                                                data-question="@lang('Are you sure to remove this page?')"
                                                data-action="{{ route('admin.frontend.manage.pages.delete', $data->id) }}">
                                                <i class="bx bx-trash"></i> @lang('Delete')
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Page Modal --}}
    <div id="addPageModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Add New Page')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.frontend.manage.pages.save') }}" method="POST" class="pageForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label">@lang('Page Name')</label>
                                <a href="javascript:void(0)" class="buildSlug">
                                    <small><i class="bx bx-link"></i> @lang('Make Slug')</small>
                                </a>
                            </div>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <label class="form-label">@lang('Slug')</label>
                                <span class="slug-verification"></span>
                            </div>
                            <input type="text" class="form-control" name="slug" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('script')
    <script>
        (function ($) {
            "use strict";

            $('.buildSlug').on('click', function () {
                var closestForm = $(this).closest('form');
                var title = closestForm.find('[name=name]').val();
                closestForm.find('[name=slug]').val(title);
                closestForm.find('[name=slug]').trigger('input');
            });

            $('[name=slug]').on('input', function () {
                var closestForm = $(this).closest('form');
                closestForm.find('[type=submit]').addClass('disabled');
                var slug = $(this).val().toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
                $(this).val(slug);
                var verification = closestForm.find('.slug-verification');
                if (slug) {
                    verification.html('<small class="text-info"><i class="bx bx-loader-alt bx-spin"></i> @lang('Checking')</small>');
                    $.get("{{ route('admin.frontend.manage.pages.check.slug') }}", {slug: slug}, function (response) {
                        if (!response.exists) {
                            verification.html('<small class="text-success"><i class="bx bx-check"></i> @lang('Available')</small>');
                            closestForm.find('[type=submit]').removeClass('disabled');
                        } else {
                            verification.html('<small class="text-danger"><i class="bx bx-x"></i> @lang('Slug already exists')</small>');
                        }
                    });
                } else {
                    verification.html('');
                }
            });

            $('.pageForm').on('submit', function (e) {
                if ($(this).find('[type=submit]').hasClass('disabled')) {
                    e.preventDefault();
                }
            });
        })(jQuery);
    </script>
@endpush
