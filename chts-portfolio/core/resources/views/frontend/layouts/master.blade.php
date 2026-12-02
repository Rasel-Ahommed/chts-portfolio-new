<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @if (!in_array(request()->getHost(), ['localhost', '127.0.0.1']))
        {{-- Google tag (GTM-MV4J7WLX) with Consent Mode v2. Skipped on localhost so local testing doesn't count as visits.
             When the cookie banner is enabled (Admin → Cookie), analytics only loads after the visitor clicks "Accept". --}}
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('consent', 'default', {
                ad_storage: 'denied',
                ad_user_data: 'denied',
                ad_personalization: 'denied',
                analytics_storage: 'denied'
            });

            window.chtsLoadAnalytics = function () {
                if (window.chtsAnalyticsLoaded) return;
                window.chtsAnalyticsLoaded = true;
                gtag('consent', 'update', { analytics_storage: 'granted' });
                var tag = document.createElement('script');
                tag.async = true;
                tag.src = 'https://www.googletagmanager.com/gtm.js?id=GTM-MV4J7WLX';
                document.head.appendChild(tag);
                gtag('js', new Date());
            };

            (function () {
                var consentRequired = @json($cookieConsentRequired ?? false);
                var cookies = '; ' + document.cookie;
                var granted = cookies.indexOf('; chts_cookie_consent=granted') !== -1 || cookies.indexOf('; chts_cookie_accepted=1') !== -1;
                if (!consentRequired || granted) {
                    window.chtsLoadAnalytics();
                }
            })();
        </script>
    @endif
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ !empty($pageTitle) ? __($pageTitle) . ' | ' . gs('site_name') : gs('site_name') . ' | ' . __('Custom Software, AI Automation & Web Development') }}</title>
    @include('frontend.partials.seo')
    @stack('meta')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/main.css') }}?v={{ @filemtime('assets/frontend/css/main.css') }}">
    @stack('style-lib')
    @stack('style')
    <style>
        /* Hide the page scrollbar on the frontend; scrolling (wheel, touch, keyboard) still works */
        html,
        body,
        #smooth-wrapper {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar,
        #smooth-wrapper::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }
    </style>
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

    <script src="{{ asset('assets/frontend/js/main.js') }}?v={{ @filemtime('assets/frontend/js/main.js') }}"></script>
    <script>
        // Mobile: the browser address bar showing/hiding changes the window height while scrolling.
        // Without this, every such change re-measures all pinned sections and makes the page jump.
        if (window.ScrollTrigger) {
            ScrollTrigger.config({ ignoreMobileResize: true });

            // Phones/tablets: let GSAP drive touch scrolling so scroll-linked effects (the projects
            // "folding" slider) move in the same frame as the page instead of lagging behind and shaking.
            // isTouch === 1 means touch-only devices; laptops/desktops keep native scrolling.
            if (ScrollTrigger.isTouch === 1) {
                ScrollTrigger.normalizeScroll(true);
            }
        }
    </script>
    <style>
        @media (max-width: 767px) {
            /* Projects slider: the floating round thumbnail overlaps the slide image on phones */
            .snap-slider-thumbs {
                display: none !important;
            }
        }
    </style>

    <script>
        // Lock page scrolling while the full-screen menu (.hamenu) is open
        (function() {
            "use strict";
            var menu = document.querySelector('.hamenu');
            if (!menu) return;

            var setLocked = function(locked) {
                document.documentElement.classList.toggle('menu-scroll-lock', locked);
                var smoother = window.ScrollSmoother && ScrollSmoother.get();
                if (smoother) smoother.paused(locked);
            };

            new MutationObserver(function() {
                setLocked(menu.classList.contains('open'));
            }).observe(menu, { attributes: true, attributeFilter: ['class'] });
        })();
    </script>
    <style>
        html.menu-scroll-lock,
        html.menu-scroll-lock body {
            overflow: hidden !important;
            overscroll-behavior: none;
        }

        .hamenu {
            overscroll-behavior: contain;
        }
    </style>
    @include('frontend.partials.cookie')
    @include('partials.notify')
    @stack('script-lib')
    @stack('script')
</body>

</html>
