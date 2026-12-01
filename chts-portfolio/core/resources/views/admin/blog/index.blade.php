@extends('admin.layouts.app')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.blog.index') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-primary p-3 fs-4"><i class="bx bx-news"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Total Blogs')</span>
                        <h4 class="mb-0">{{ $totalBlogs }}</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.blog.published') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-success p-3 fs-4"><i class="bx bx-check-circle"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Published')</span>
                        <h4 class="mb-0">{{ $publishedBlogs }}</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('admin.blog.draft') }}" class="card h-100 text-body">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-secondary p-3 fs-4"><i class="bx bx-edit"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Drafts')</span>
                        <h4 class="mb-0">{{ $draftBlogs }}</h4>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-info p-3 fs-4"><i class="bx bx-show"></i></span>
                    <div>
                        <span class="d-block text-muted">@lang('Total Views')</span>
                        <h4 class="mb-0">{{ number_format($totalViews) }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <x-search-form key-search="yes" date-search="yes" search-name="search" search-label="Search" search-placeholder="Title, author or category">
                        <div class="col-md-3">
                            <label class="form-label">@lang('Category')</label>
                            <select name="blog_category_id" class="form-select search-select-field">
                                <option value="">@lang('All')</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(request('blog_category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </x-search-form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="mb-0">{{ __($pageTitle) }}</h5>
                    <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
                        <i class="bx bx-plus me-1"></i> @lang('Add New Blog')
                    </a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>@lang('Blog')</th>
                                <th>@lang('Category')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Views')</th>
                                <th>@lang('Publish Date')</th>
                                <th class="text-end">@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($blogs as $blog)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="blog-thumb rounded">
                                            <div>
                                                <span class="fw-medium d-block text-truncate blog-title" title="{{ $blog->title }}">
                                                    @if ($blog->is_pinned == \App\Constants\Status::YES)
                                                        <i class="bx bxs-pin text-primary" title="@lang('Pinned to top')"></i>
                                                    @endif
                                                    {{ $blog->title }}
                                                </span>
                                                <small class="text-muted"><i class="bx bx-user"></i> {{ $blog->author ?: __('N/A') }} &middot; {{ $blog->read_time }} @lang('min read')</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $blog->category?->name ?? __('N/A') }}</td>
                                    <td>@php echo $blog->statusBadge @endphp</td>
                                    <td>{{ number_format($blog->views) }}</td>
                                    <td>
                                        @if ($blog->published_at)
                                            {{ showDateTime($blog->published_at, 'd M Y, h:i A') }}
                                            <br>
                                            <small class="text-muted">{{ diffForHumans($blog->published_at) }}</small>
                                        @else
                                            <span class="text-muted">@lang('Not published')</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                @lang('Action')
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item" href="{{ route('admin.blog.edit', $blog->id) }}">
                                                    <i class="bx bx-edit-alt me-1"></i> @lang('Edit')
                                                </a>
                                                @if ($blog->status == \App\Constants\Status::BLOG_PUBLISHED)
                                                    <a class="dropdown-item" href="{{ route('blog.details', $blog->slug) }}" target="_blank">
                                                        <i class="bx bx-link-external me-1"></i> @lang('View on Site')
                                                    </a>
                                                @endif
                                                <button type="button" class="dropdown-item confirmationBtn"
                                                    data-question="{{ $blog->status == \App\Constants\Status::BLOG_PUBLISHED ? __('Are you sure to move this blog to draft?') : __('Are you sure to publish this blog?') }}"
                                                    data-action="{{ route('admin.blog.status', $blog->id) }}">
                                                    @if ($blog->status == \App\Constants\Status::BLOG_PUBLISHED)
                                                        <i class="bx bx-hide me-1"></i> @lang('Move to Draft')
                                                    @else
                                                        <i class="bx bx-send me-1"></i> @lang('Publish')
                                                    @endif
                                                </button>
                                                <button type="button" class="dropdown-item confirmationBtn"
                                                    data-question="{{ $blog->is_pinned == \App\Constants\Status::YES ? __('Are you sure to unpin this blog?') : __('Are you sure to pin this blog to the top?') }}"
                                                    data-action="{{ route('admin.blog.pin', $blog->id) }}">
                                                    @if ($blog->is_pinned == \App\Constants\Status::YES)
                                                        <i class="bx bx-pin me-1"></i> @lang('Unpin')
                                                    @else
                                                        <i class="bx bxs-pin me-1"></i> @lang('Pin to Top')
                                                    @endif
                                                </button>
                                                <div class="dropdown-divider"></div>
                                                <button type="button" class="dropdown-item text-danger confirmationBtn"
                                                    data-question="@lang('Are you sure to delete this blog? This can not be undone.')"
                                                    data-action="{{ route('admin.blog.delete', $blog->id) }}">
                                                    <i class="bx bx-trash me-1"></i> @lang('Delete')
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <img src="{{ getImage('assets/images/empty_list.png') }}" alt="@lang('No data')" class="mb-3" style="max-width: 180px;">
                                        <p class="mb-3 text-muted">@lang('No blogs found.')</p>
                                        <a href="{{ route('admin.blog.create') }}" class="btn btn-sm btn-primary"><i class="bx bx-plus me-1"></i> @lang('Write your first blog')</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($blogs->hasPages())
                    <div class="card-footer">
                        {{ paginateLinks($blogs) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('style')
    <style>
        .blog-thumb {
            width: 72px;
            height: 48px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .blog-title {
            max-width: 340px;
        }

        .table-responsive {
            overflow: visible;
        }

        @media (max-width: 991px) {
            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
@endpush
