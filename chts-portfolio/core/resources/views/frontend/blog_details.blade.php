@extends('frontend.layouts.master')

@php
    $shareUrl = urlencode(route('blog.details', $blog->slug));
    $shareTitle = urlencode($blog->title);
@endphp

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $seoContents->title }}">
    <meta property="og:description" content="{{ $seoContents->description }}">
    <meta property="og:image" content="{{ $seoContents->image }}">
    <meta property="og:url" content="{{ route('blog.details', $blog->slug) }}">
    <meta property="article:published_time" content="{{ $blog->published_at->toIso8601String() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoContents->title }}">
    <meta name="twitter:description" content="{{ $seoContents->description }}">
    <meta name="twitter:image" content="{{ $seoContents->image }}">
@endpush

@section('content')
    <div class="pg-hero mb-140px">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pt-20px hero-animate">
                        <div class="mil-breadcrumbs butn-bord-sm mb-15px">
                            <a href="{{ route('home') }}" title="@lang('Home')">Home</a><a href="{{ route('blog') }}" title="@lang('Blog')">Blog</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div>
                        <h1 class="fs-80 hero-animate text-center blog-title">{{ $blog->title }}</h1>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div>
                        <div class="info d-flex flex-wrap mt-40px align-items-center hero-animate blog-meta">
                            <div class="left-info">
                                <div class="d-flex flex-wrap align-items-center">
                                    <div class="author-info">
                                        <div class="d-flex align-items-center">
                                            <div class="blog-author-avatar">{{ mb_strtoupper(mb_substr($blog->author ?: 'C', 0, 1)) }}</div>
                                            <div class="ml-20px">
                                                <span class="opacity-7 mb-5px">@lang('Author')</span>
                                                <h6 class="fs-18">{{ $blog->author ?: __('CHTS Team') }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="date ml-50px">
                                        <div>
                                            <span class="opacity-7 mb-5px">@lang('Published')</span>
                                            <h6 class="fs-18">{{ showDateTime($blog->published_at, 'F j, Y') }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="right-info ml-auto">
                                <div>
                                    <span class="fz-18 mr-10px"><i class="far fa-clock"></i></span>
                                    <span class="opacity-7">{{ $blog->read_time }} @lang('min read')</span>
                                    <span class="fz-18 ml-20px mr-10px"><i class="far fa-eye"></i></span>
                                    <span class="opacity-7">{{ number_format($blog->views) }} @lang('views')</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl mb-80px">
        <div class="o-hidden border-radius-100px h-700px hero-animate blog-cover">
            <div class="bg-img background-position-center h-800px" style="background-image: url('{{ $blog->image_url }}');" data-speed="0.5" data-lag="0" role="img" aria-label="{{ $blog->title }}"></div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="main-post hero-animate">
                    <article class="post">
                        @if ($blog->short_description)
                            <p class="blog-lead">{{ $blog->short_description }}</p>
                        @endif

                        <div class="single-post-text blog-content">
                            @php echo \App\Lib\HtmlSanitizer::clean($blog->description) @endphp
                        </div>

                        <div class="post-text-bottom info-area mt-50px pt-50px">
                            <div class="cats d-flex align-items-center mb-20px">
                                <div class="mil-text">
                                    @lang('Posted in'): <a href="{{ route('blog', ['category' => $blog->category?->slug]) }}" rel="category tag">{{ $blog->category?->name }}</a>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-3">
                                @if ($blog->tags)
                                    <div class="tags d-flex align-items-center">
                                        <div class="mil-text">
                                            @lang('Tags'):
                                            @foreach ((array) $blog->tags as $tag)
                                                <a href="{{ route('blog', ['tag' => $tag]) }}" rel="tag">{{ $tag }}</a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                                <div class="ml-auto">
                                    <div class="social-share mil-share share-icon d-flex align-items-center">
                                        <div class="mil-text">@lang('Share'):</div>
                                        <div>
                                            <a class="share-btn share-btn-facebook" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" title="@lang('Share on Facebook')"><i class="icon fab fa-facebook"></i></a>
                                            <a class="share-btn share-btn-twitter" href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener noreferrer" title="@lang('Share on X')"><i class="icon fab fa-twitter"></i></a>
                                            <a class="share-btn share-btn-linkedin" href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener noreferrer" title="@lang('Share on LinkedIn')"><i class="icon fab fa-linkedin"></i></a>
                                            <a class="share-btn share-btn-whatsapp" href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener noreferrer" title="@lang('Share on WhatsApp')"><i class="icon fab fa-whatsapp"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>

                    @if ($previousBlog || $nextBlog)
                        <div class="info-area mt-50px pt-50px">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    @if ($previousBlog)
                                        <a href="{{ route('blog.details', $previousBlog->slug) }}" class="blog-nav">
                                            <span class="text-uppercase fs-14 opacity-7"><i class="fas fa-arrow-left mr-10px"></i>@lang('Previous Post')</span>
                                            <span class="h6 d-block mt-10px">{{ $previousBlog->title }}</span>
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-6 text-md-end">
                                    @if ($nextBlog)
                                        <a href="{{ route('blog.details', $nextBlog->slug) }}" class="blog-nav">
                                            <span class="text-uppercase fs-14 opacity-7">@lang('Next Post')<i class="fas fa-arrow-right ml-10px"></i></span>
                                            <span class="h6 d-block mt-10px">{{ $nextBlog->title }}</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if ($relatedBlogs->count())
        <div class="container mt-140px mb-60px">
            <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-60px">
                <div>
                    <div class="h6 mil-suptitle text-uppercase mb-15px"><span>@lang('Keep Reading')</span></div>
                    <h2 class="mil-title">@lang('Related articles')</h2>
                </div>
                <a href="{{ route('blog', ['category' => $blog->category?->slug]) }}" class="butn-bord-sm">@lang('More in') {{ $blog->category?->name }}</a>
            </div>
            <div class="blog-style2 attr-text-false">
                <div class="row">
                    @foreach ($relatedBlogs as $related)
                        <div class="col-md-6 col-lg-4" data-ui-animate data-delay="0.2">
                            <div class="item mb-80px">
                                <div class="fit-img h-350px border-radius-30px mb-30px o-hidden">
                                    <a href="{{ route('blog.details', $related->slug) }}">
                                        <img decoding="async" loading="lazy" src="{{ $related->image_url }}" alt="{{ $related->title }}" width="1200" height="800" />
                                    </a>
                                </div>
                                <div class="text">
                                    <div class="info fs-13 mb-20px d-flex align-items-center">
                                        <span class="opacity-7">{{ $related->category?->name }}</span>
                                        <span class="mr-15px ml-15px opacity-7">|</span>
                                        <span class="fs-14 opacity-7">{{ showDateTime($related->published_at, 'F j, Y') }}</span>
                                    </div>
                                    <div class="h5">
                                        <a href="{{ route('blog.details', $related->slug) }}" class="blog-card-title" title="{{ $related->title }}">{{ $related->title }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        <div class="mb-140px"></div>
    @endif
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
        .blog-title {
            word-break: break-word;
        }

        .blog-meta {
            row-gap: 20px;
        }

        .blog-author-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #ddf160;
            color: #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .blog-lead {
            font-size: 20px;
            line-height: 1.7;
            opacity: .85;
            margin-bottom: 40px;
        }

        .blog-content {
            word-break: break-word;
        }

        .blog-content img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            margin: 20px 0;
        }

        .blog-content ul,
        .blog-content ol {
            padding-left: 22px;
            margin-bottom: 20px;
        }

        .blog-content ul {
            list-style: disc;
        }

        .blog-content ol {
            list-style: decimal;
        }

        .blog-content a {
            text-decoration: underline;
        }

        .blog-content table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .blog-content th,
        .blog-content td {
            border: 1px solid #96969666;
            padding: 10px;
        }

        .blog-nav {
            display: block;
            transition: opacity .3s;
        }

        .blog-nav:hover {
            opacity: .75;
        }

        @media (max-width: 767px) {
            .blog-cover {
                height: 320px !important;
                border-radius: 30px !important;
            }

            .blog-meta .date {
                margin-left: 0 !important;
                margin-top: 20px;
            }
        }
    </style>
@endpush
