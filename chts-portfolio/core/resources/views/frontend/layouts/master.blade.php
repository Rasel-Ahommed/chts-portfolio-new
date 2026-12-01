<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __(gs('site_name')) }}@if (!empty($pageTitle))
            - {{ __($pageTitle) }}
        @endif
    </title>
    <meta name='robots' content='max-image-preview:large' />
    <meta name="description"
        content="{{ $seoContents->description ?? 'Classical Hunter Tech Solutions — custom software, web development and digital services that help your business grow.' }}" />
    @if (!empty($seoContents->keywords))
        <meta name="keywords" content="{{ implode(', ', (array) $seoContents->keywords) }}" />
    @endif
    @stack('meta')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/main.css') }}">
    <link rel="canonical" href="{{ url()->current() }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/brand/favicon-32.png') }}" sizes="32x32" />
    <link rel="icon" type="image/png" href="{{ asset('assets/frontend/images/brand/favicon-192.png') }}" sizes="192x192" />
    <link rel="apple-touch-icon" href="{{ asset('assets/frontend/images/brand/favicon-180.png') }}" />
    <meta name="msapplication-TileImage" content="{{ asset('assets/frontend/images/brand/favicon-192.png') }}" />
    @stack('style-lib')
    @stack('style')
</head>

<body
    class="theme-mivon mil-smooth-scrollbar mil-lightbox-disable elementor-default elementor-kit-3826 elementor-page elementor-page-612">
    <div class="loader-wrap">
        <svg viewBox="0 0 1000 1000" preserveAspectRatio="none">
            <path id="svg" d="M0,1005S175,995,500,995s500,5,500,5V0H0Z"></path>
        </svg>
        <div class="loader-wrap-heading">
            <div class="load-text">CHTS</div>
        </div>
    </div>
    <div class="cursor"></div>
    <div class="blur-div"></div>
    <div class="progress-wrap cursor-pointer">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    @include('frontend.partials.header')

    <div id="smooth-wrapper" class="mil-wrapper" data-smooth-scroll="1">
        <div id="smooth-content">

            @yield('content')

            @include('frontend.partials.footer')
        </div>
    </div>

    <script src="{{ asset('assets/frontend/js/main.js') }}"></script>

    @include('partials.notify')
    @stack('script-lib')
    @stack('script')
</body>

</html>
