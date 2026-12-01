@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <h5 class="mb-0">{{ __($pageTitle) }}</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <form method="GET" class="d-flex gap-2">
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="@lang('Search category')">
                            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bx bx-search"></i></button>
                        </form>
                        <button type="button" class="btn btn-sm btn-primary categoryBtn" data-action="{{ route('admin.blog.category.store') }}" data-title="@lang('Add New Category')">
                            <i class="bx bx-plus me-1"></i> @lang('Add New')
                        </button>
                    </div>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>@lang('Name')</th>
                                <th>@lang('Slug')</th>
                                <th>@lang('Blogs')</th>
                                <th>@lang('Status')</th>
                                <th class="text-end">@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td class="fw-medium">{{ $category->name }}</td>
                                    <td><code>{{ $category->slug }}</code></td>
                                    <td>
                                        <a href="{{ route('admin.blog.index', ['blog_category_id' => $category->id]) }}" class="badge bg-label-primary">{{ $category->blogs_count }}</a>
                                    </td>
                                    <td>@php echo $category->statusBadge @endphp</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary categoryBtn"
                                                data-action="{{ route('admin.blog.category.store', $category->id) }}"
                                                data-title="@lang('Edit Category')"
                                                data-name="{{ $category->name }}">
                                                <i class="bx bx-edit-alt"></i> @lang('Edit')
                                            </button>
                                            @if ($category->status == \App\Constants\Status::ENABLE)
                                                <button type="button" class="btn btn-sm btn-outline-warning confirmationBtn"
                                                    data-question="@lang('Are you sure to disable this category? Its blogs stay visible.')"
                                                    data-action="{{ route('admin.blog.category.status', $category->id) }}">
                                                    <i class="bx bx-hide"></i> @lang('Disable')
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-sm btn-outline-success confirmationBtn"
                                                    data-question="@lang('Are you sure to enable this category?')"
                                                    data-action="{{ route('admin.blog.category.status', $category->id) }}">
                                                    <i class="bx bx-show"></i> @lang('Enable')
                                                </button>
                                            @endif
                                            <button type="button" class="btn btn-sm btn-outline-danger confirmationBtn"
                                                data-question="@lang('Are you sure to delete this category?')"
                                                data-action="{{ route('admin.blog.category.delete', $category->id) }}"
                                                @disabled($category->blogs_count)
                                                title="{{ $category->blogs_count ? __('Categories with blogs can not be deleted') : __('Delete') }}">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="{{ getImage('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                        <p class="mb-0 text-muted">@lang('No category found.')</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($categories->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($categories) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="categoryName" class="form-label fw-semibold">@lang('Name')</label>
                        <input type="text" name="name" id="categoryName" class="form-control" maxlength="40" required>
                        <small class="text-muted">@lang('The URL slug is generated automatically.')</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">@lang('Cancel')</button>
                        <button type="submit" class="btn btn-primary">@lang('Save')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";

            $('.categoryBtn').on('click', function() {
                var modal = $('#categoryModal');
                var data = $(this).data();
                modal.find('.modal-title').text(data.title);
                modal.find('form').attr('action', data.action);
                modal.find('[name=name]').val(data.name || '');
                modal.modal('show');
            });

            $('#categoryModal').on('shown.bs.modal', function() {
                $(this).find('[name=name]').trigger('focus');
            });
        })(jQuery);
    </script>
@endpush
