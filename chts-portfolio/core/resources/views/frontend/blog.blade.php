@extends('frontend.layouts.master')

@section('content')
    <div id="post-2828" class="post-2828 page type-page status-publish hentry">
        <div data-elementor-type="wp-page" data-elementor-id="2828" class="elementor elementor-2828">
            <div class="elementor-element elementor-element-59b8421d e-flex e-con-boxed e-con e-parent" data-id="59b8421d"
                data-element_type="container" data-e-type="container">
                <div class="e-con-inner">
                    <div class="elementor-element elementor-element-138a153 e-con-full e-flex e-con e-child"
                        data-id="138a153" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-30db2da5 elementor-widget elementor-widget-mivon-intro"
                            data-id="30db2da5" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-intro.default">
                            <div class="elementor-widget-container">
                                <div class="pg-hero hero-animate">
                                    <div class="row">
                                        <div class="col-lg-3">
                                            <div class="mt-20px mt-m-0px">
                                                <div class="mil-breadcrumbs butn-bord-sm mb-15px">
                                                    <a href="{{ route('home') }}" title="@lang('Home')">Home</a><span>{{ $activeCategory ? $activeCategory->name : __('Blog') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-9">
                                            <div>
                                                <h1 class="h1">
                                                    <span>
                                                        @if ($activeCategory)
                                                            {{ $activeCategory->name }} <span class="opacity-7">insights.</span>
                                                        @else
                                                            Latest creative thinking journals.
                                                        @endif
                                                    </span>
                                                </h1>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-c7d7907 e-flex e-con-boxed e-con e-parent" data-id="c7d7907"
                data-element_type="container" data-e-type="container">
                <div class="e-con-inner">
                    <div class="elementor-element elementor-element-9013a34 e-con-full e-flex e-con e-child"
                        data-id="9013a34" data-element_type="container" data-e-type="container">
                        <div class="elementor-element elementor-element-d79f6f7 elementor-widget elementor-widget-mivon-blog-grid"
                            data-id="d79f6f7" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-blog-grid.default">
                            <div class="elementor-widget-container">
                                <div class="blog-toolbar hero-animate mb-60px">
                                    <div class="blog-cats">
                                        <a href="{{ route('blog') }}" @class(['butn-bord-sm', 'active' => !$activeCategory && !request('tag')])>@lang('All')</a>
                                        @foreach ($categories as $category)
                                            <a href="{{ route('blog', ['category' => $category->slug]) }}" @class(['butn-bord-sm', 'active' => $activeCategory?->id == $category->id])>{{ $category->name }}</a>
                                        @endforeach
                                    </div>
                                    <form action="{{ route('blog') }}" method="GET" class="blog-search" role="search">
                                        @if ($activeCategory)
                                            <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                                        @endif
                                        <input type="search" name="search" value="{{ request('search') }}" placeholder="@lang('Search articles...')" maxlength="100" aria-label="@lang('Search articles')">
                                        <button type="submit" aria-label="@lang('Search')"><i class="fas fa-search"></i></button>
                                    </form>
                                </div>

                                @if (request('search') || request('tag'))
                                    <p class="opacity-7 mb-40px">
                                        @if (request('tag'))
                                            @lang('Tagged'): <strong>#{{ request('tag') }}</strong> &middot;
                                        @endif
                                        @if (request('search'))
                                            @lang('Results for') “{{ request('search') }}” &middot;
                                        @endif
                                        {{ $blogs->total() }} @lang('article(s)') &middot; <a href="{{ route('blog') }}" class="text-decoration-underline">@lang('Clear')</a>
                                    </p>
                                @endif

                                <div class="blog-style2 hero-animate attr-text-false">
                                    <div class="row">
                                        @forelse ($blogs as $blog)
                                            <div class="col-md-6 col-lg-4" data-ui-animate data-delay="0.2">
                                                <article class="post">
                                                    <div class="item mb-80px">
                                                        <div class="fit-img h-350px border-radius-30px mb-30px o-hidden">
                                                            <a href="{{ route('blog.details', $blog->slug) }}">
                                                                <img decoding="async" loading="lazy" src="{{ $blog->image_url }}" alt="{{ $blog->title }}" width="1200" height="800" />
                                                            </a>
                                                        </div>
                                                        <div class="text">
                                                            <div class="info fs-13 mb-20px d-flex align-items-center">
                                                                <a href="{{ route('blog', ['category' => $blog->category?->slug]) }}" class="opacity-7">{{ $blog->category?->name }}</a>
                                                                <span class="mr-15px ml-15px opacity-7">|</span>
                                                                <span class="fs-14 opacity-7">{{ showDateTime($blog->published_at, 'F j, Y') }}</span>
                                                                <span class="mr-15px ml-15px opacity-7">|</span>
                                                                <span class="fs-14 opacity-7">{{ $blog->read_time }} @lang('min read')</span>
                                                            </div>
                                                            <div class="h5">
                                                                <a href="{{ route('blog.details', $blog->slug) }}" class="blog-card-title" title="{{ $blog->title }}">{{ $blog->title }}</a>
                                                            </div>
                                                            <p class="opacity-7 mt-15px blog-excerpt">{{ strLimit($blog->short_description, 120) }}</p>
                                                        </div>
                                                    </div>
                                                </article>
                                            </div>
                                        @empty
                                            <div class="col-12">
                                                <div class="blog-empty text-center">
                                                    <div class="h4 mb-15px">@lang('No articles found')</div>
                                                    <p class="opacity-7 mb-30px">
                                                        @if (request('search') || request('tag') || $activeCategory)
                                                            @lang('Try another search or browse all articles.')
                                                        @else
                                                            @lang('We are writing something great. Please check back soon.')
                                                        @endif
                                                    </p>
                                                    @if (request('search') || request('tag') || $activeCategory)
                                                        <a href="{{ route('blog') }}" class="butn-bord-sm">@lang('View all articles')</a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                                {{ $blogs->links('frontend.partials.pagination') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .blog-card-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .blog-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .blog-cats {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .blog-cats a {
            opacity: .7;
            transition: opacity .3s, background-color .3s, color .3s;
        }

        .blog-cats a:hover,
        .blog-cats a.active {
            opacity: 1;
            background-color: #ddf160;
            border-color: #ddf160;
            color: #000;
        }

        .blog-search {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #96969666;
            min-width: 260px;
        }

        .blog-search input {
            flex: 1;
            background: transparent;
            border: 0;
            outline: 0;
            color: inherit;
            padding: 8px 0;
        }

        .blog-search button {
            background: transparent;
            border: 0;
            color: inherit;
            opacity: .7;
            cursor: pointer;
        }

        .blog-excerpt {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .blog-empty {
            padding: 80px 20px;
            border: 1px dashed #96969666;
            border-radius: 30px;
            margin-bottom: 80px;
        }
    </style>
@endpush
