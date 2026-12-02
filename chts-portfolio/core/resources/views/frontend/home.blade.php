@extends('frontend.layouts.master')

@push('meta')
    {{-- Largest above-the-fold image: start downloading it before the CSS is parsed --}}
    <link rel="preload" as="image" href="{{ asset('assets/frontend/images/w1.webp') }}" fetchpriority="high">
    <link rel="preload" as="image" href="{{ asset('assets/frontend/images/hero/illustration.webp') }}">
@endpush

@section('content')
    <!-- Hero (banner-style-one, from Adixa) -->
    <div class="banner-style-one">
        <h1 class="visually-hidden">Classical Hunter Tech Solutions — custom software, AI automation, web development and network architecture</h1>
        <div class="shape"><img alt="" width="800" height="805" decoding="async"
                src="{{ asset('assets/frontend/images/hero/illustration.webp') }}" /></div>
        <div class="container">
            <div class="content">
                <div class="row align-center">
                    <div class="col-lg-12">
                        <div class="row align-center">
                            <div class="col-lg-12">
                                <h2>We craft</h2>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-8 pl-50 pl-md-15 pl-xs-15 order-lg-last">
                                <h2><img alt="" loading="lazy" width="200" height="200" decoding="async"
                                        src="{{ asset('assets/frontend/images/hero/shape.png') }}" /><strong>Digital</strong></h2>
                                <h2>Assets</h2>
                            </div>
                            <div class="col-lg-4">
                                <p>We craft innovative digital solutions, custom software, ready-made products
                                    and network architecture that drive growth.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Hero -->
    <div id="post-612" class="post-612 page type-page status-publish hentry">
        <div data-elementor-type="wp-page" data-elementor-id="612" class="elementor elementor-612">
            <div class="elementor-element elementor-element-8ad8d79 e-con e-atomic-element e-flexbox-base e-default-div e-89e29e9 mv-container-xl"
                data-id="8ad8d79" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="8ad8d79">
                <div class="elementor-element elementor-element-5b27a71 elementor-widget elementor-widget-mivon-image-intro"
                    data-id="5b27a71" data-element_type="widget" data-e-type="widget"
                    data-widget_type="mivon-image-intro.default">
                    <div class="elementor-widget-container">
                        <div class="o-hidden border-radius-80px h-700px hero-animate">
                            <div class="bg-img background-position-center h-800px"
                                style="background-image: url('{{ asset('assets/frontend/images/w1.webp') }}');" data-speed="0.5" data-lag="0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-50b2805 e-con e-atomic-element e-flexbox-base e-default-div e-5e1118a mv-container"
                data-id="50b2805" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="50b2805">
                <div class="elementor-element elementor-element-abe125b e-con e-atomic-element e-flexbox-base e-default-div e-abe125b-5dfbee5"
                    data-id="abe125b" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="abe125b">
                    <div class="elementor-element elementor-element-8c55982 e-con e-atomic-element e-flexbox-base e-default-div e-8c55982-edf4fbc"
                        data-id="8c55982" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="8c55982">
                        <div class="elementor-element elementor-element-1855f6f elementor-widget elementor-widget-mivon-subtitle"
                            data-id="1855f6f" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-subtitle.default">
                            <div class="elementor-widget-container">
                                <div class="sec-head">
                                    <div class="h6 mil-suptitle text-uppercase">
                                        <span>
                                            About CHTS </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-b085568 e-con e-atomic-element e-flexbox-base e-default-div e-b085568-66118a5"
                        data-id="b085568" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="b085568">
                        <div class="elementor-element elementor-element-b6ce13e elementor-widget__width-initial text-indent elementor-widget elementor-widget-mivon-heading"
                            data-id="b6ce13e" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="mil-title">
                                    <span>
                                        An independent software and digital agency founded in 2025 &#8211; we
                                        care about our clients, build lasting relationships, and bring real
                                        industry experience to every project. </span>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-3f4d94e e-con e-atomic-element e-flexbox-base e-default-div e-3f4d94e-01aa6c6"
                    data-id="3f4d94e" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="3f4d94e">
                    <div class="elementor-element elementor-element-8c21397 e-con e-atomic-element e-flexbox-base e-default-div e-8c21397-7a5597e"
                        data-id="8c21397" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="8c21397">
                        <div class="elementor-element elementor-element-6702f48 elementor-widget elementor-widget-mivon-heading"
                            data-id="6702f48" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-heading.default">
                            <div class="elementor-widget-container">
                                <div class="mil-title">
                                    <span>
                                        <span class="d-inline opacity-7">We believe a website isn’t just a
                                            digital presence</span> - it’s a powerful tool that tells your
                                        story. </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-85f4e95 e-con e-atomic-element e-flexbox-base e-default-div e-85f4e95-5b3c2a3"
                        data-id="85f4e95" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="85f4e95">
                        <div class="elementor-element elementor-element-abf9659 elementor-widget elementor-widget-mivon-list"
                            data-id="abf9659" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-list.default">
                            <div class="elementor-widget-container">
                                <div class="intro-style2">
                                    <ul class="rest">
                                        <li class="mb-10px">
                                            <span>
                                                Innovations </span>
                                        </li>
                                        <li class="mb-10px">
                                            <span>
                                                Excellence </span>
                                        </li>
                                        <li class="mb-10px">
                                            <span>
                                                Creativity </span>
                                        </li>
                                        <li class="mb-10px">
                                            <span>
                                                Experience </span>
                                        </li>
                                        <li class="mb-10px">
                                            <span>
                                                Passion </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-6acc249 e-con e-atomic-element e-flexbox-base e-default-div e-6acc249-246cf62"
                        data-id="6acc249" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="6acc249">
                        <div class="elementor-element elementor-element-d3edd71 elementor-widget elementor-widget-mivon-list"
                            data-id="d3edd71" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-list.default">
                            <div class="elementor-widget-container">
                                <div class="intro-style2">
                                    <ul class="rest">
                                        <li class="mb-10px">
                                            <span>
                                                Competence </span>
                                        </li>
                                        <li class="mb-10px">
                                            <span>
                                                Web design
                                            </span>
                                        </li>
                                        <li class="mb-10px">
                                            <span>
                                                Development </span>
                                        </li>
                                        <li class="mb-10px">
                                            <span>
                                                Branding </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-ebfb0ce e-con e-atomic-element e-flexbox-base e-default-div e-ebfb0ce-76b65df"
                    data-id="ebfb0ce" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="ebfb0ce">
                    <div class="elementor-element elementor-element-4285f45 e-con e-atomic-element e-flexbox-base e-default-div e-4285f45-76bb524"
                        data-id="4285f45" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="4285f45">
                        <div class="elementor-element elementor-element-788d679 elementor-widget elementor-widget-mivon-number-two"
                            data-id="788d679" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-number-two.default">
                            <div class="elementor-widget-container">
                                <div class="intro-style2" data-ui-animate data-delay="0.2">
                                    <div class="item-numb bg-light text-align-center">
                                        <div class="h2 fw-300 mb-10px">
                                            98<span class="fs-30">%</span></div>
                                        <span>
                                            Satisfied customers </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-6ee59eb e-con e-atomic-element e-flexbox-base e-default-div e-6ee59eb-ef7e780"
                        data-id="6ee59eb" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="6ee59eb">
                        <div class="elementor-element elementor-element-3b93906 elementor-widget elementor-widget-mivon-number-two"
                            data-id="3b93906" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-number-two.default">
                            <div class="elementor-widget-container">
                                <div class="intro-style2" data-ui-animate data-delay="0.3">
                                    <div class="item-numb d-flex align-items-center justify-content-center bord">
                                        <img data-lazyloaded="1"
                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI2NzgiIGhlaWdodD0iNzAyIiB2aWV3Qm94PSIwIDAgNjc4IDcwMiI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                            decoding="async" loading="lazy" data-src="{{ asset('assets/frontend/images/mshap1.png') }}"
                                            alt="" class="w-100px" width="678" height="702" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-a06c69b e-con e-atomic-element e-flexbox-base e-default-div e-a06c69b-9b0e99c"
                        data-id="a06c69b" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="a06c69b">
                        <div class="elementor-element elementor-element-4d5d457 elementor-widget elementor-widget-mivon-number-two"
                            data-id="4d5d457" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-number-two.default">
                            <div class="elementor-widget-container">
                                <div class="intro-style2" data-ui-animate data-delay="0.4">
                                    <div class="item-numb bg-light main-colorbg text-align-center">
                                        <div class="h2 fw-300 mb-10px">
                                            13+</div>
                                        <span>
                                            Active Clients </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-d757774 e-con e-atomic-element e-flexbox-base e-default-div e-d757774-b40753b"
                        data-id="d757774" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="d757774">
                        <div class="elementor-element elementor-element-e2debf7 elementor-widget elementor-widget-mivon-number-two"
                            data-id="e2debf7" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-number-two.default">
                            <div class="elementor-widget-container">
                                <div class="intro-style2" data-ui-animate data-delay="0.5">
                                    <div class="item-numb text-align-center">
                                        <div class="h2 fw-300 mb-10px">
                                            17+</div>
                                        <span>
                                            Ready team mates </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-d291233 e-con e-atomic-element e-flexbox-base e-default-div e-b6ebf91 mv-container"
                data-id="d291233" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="d291233">
                <div class="elementor-element elementor-element-f9ca212 e-con e-atomic-element e-flexbox-base e-default-div"
                    data-id="f9ca212" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="f9ca212">
                    <div class="elementor-element elementor-element-f565096 e-con e-atomic-element e-flexbox-base e-default-div sec-head bord e-f565096-53a856d"
                        data-id="f565096" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="f565096">
                        <div class="elementor-element elementor-element-8e6e6f6 e-con e-atomic-element e-flexbox-base e-default-div e-8e6e6f6-6d516ae"
                            data-id="8e6e6f6" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="8e6e6f6">
                            <div class="elementor-element elementor-element-122b81a elementor-widget elementor-widget-mivon-subtitle"
                                data-id="122b81a" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-subtitle.default">
                                <div class="elementor-widget-container">
                                    <div class="sec-head">
                                        <div class="h6 mil-suptitle text-uppercase">
                                            <span>
                                                Our capabilities </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-b111f40 e-con e-atomic-element e-flexbox-base e-default-div e-b111f40-36ef0ef"
                            data-id="b111f40" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="b111f40">
                            <div class="elementor-element elementor-element-3da0720 elementor-widget elementor-widget-mivon-buttons"
                                data-id="3da0720" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-buttons.default">
                                <div class="elementor-widget-container">
                                    <div class="">
                                        <a href="{{ route('work') }}"
                                            class="mil-btn text-uppercase fs-14 fw-500 butn-more d-flex align-items-center">
                                            <span>See Works</span>
                                            <span class="arrow-icon">
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                    </path>
                                                </svg>
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                    </path>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-b756d0c e-con e-atomic-element e-flexbox-base e-default-div e-b756d0c-2caa0ca"
                    data-id="b756d0c" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="b756d0c">
                    <div class="elementor-element elementor-element-65488d2 elementor-widget elementor-widget-mivon-services-list"
                        data-id="65488d2" data-element_type="widget" data-e-type="widget"
                        data-widget_type="mivon-services-list.default">
                        <div class="elementor-widget-container">
                            <div class="serv-style5 interactive-sec">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="glry-img pt-30px">
                                            <div id="tab-1" class="tab-img current border-radius-15px">
                                                <div class="img fit-img h-250px border-radius-10px o-hidden">
                                                    <a href="{{ route('contact') }}" aria-label="SEO Optimization - get in touch">
                                                        <img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5NTAiIGhlaWdodD0iNTMyIiB2aWV3Qm94PSIwIDAgOTUwIDUzMiI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/s4-950x532.jpg') }}" alt="SEO Optimization"
                                                            width="950" height="532" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="p-15px fs-14">
                                                        Optimize your website&#039;s structure, content, and
                                                        increase organic search rankings, and scale revenue.
                                                    </div>
                                                    <a href="{{ route('contact') }}" class="butn-arrow butn-full butn-rounded mt-15px">
                                                        <span class="text-uppercase fs-14 fw-500">Read
                                                            More<span class="visually-hidden"> about SEO Optimization</span></span>
                                                        <span class="arrow-icon">
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div id="tab-2" class="tab-img border-radius-15px">
                                                <div class="img fit-img h-250px border-radius-10px o-hidden">
                                                    <a href="{{ route('contact') }}" aria-label="Product Development - get in touch">
                                                        <img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5NTAiIGhlaWdodD0iNzQzIiB2aWV3Qm94PSIwIDAgOTUwIDc0MyI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/s3-1-950x743.jpg') }}" alt="Product Development"
                                                            width="950" height="743" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="p-15px fs-14">
                                                        Build your physical or digital product from concept to
                                                        market reality, ensuring it looks beautiful, perfectly.
                                                    </div>
                                                    <a href="{{ route('contact') }}" class="butn-arrow butn-full butn-rounded mt-15px">
                                                        <span class="text-uppercase fs-14 fw-500">Read
                                                            More<span class="visually-hidden"> about Product Development</span></span>
                                                        <span class="arrow-icon">
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div id="tab-3" class="tab-img border-radius-15px">
                                                <div class="img fit-img h-250px border-radius-10px o-hidden">
                                                    <a href="{{ route('contact') }}" aria-label="Network Architecture - get in touch">
                                                        <img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5NTAiIGhlaWdodD0iNTQwIiB2aWV3Qm94PSIwIDAgOTUwIDU0MCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/network-architecture-950x540.jpg') }}"
                                                            alt="Network Architecture" width="950" height="540" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="p-15px fs-14">
                                                        Design secure, scalable network infrastructure that
                                                        keeps your business connected, protected, and ready to
                                                        grow.</div>
                                                    <a href="{{ route('contact') }}" class="butn-arrow butn-full butn-rounded mt-15px">
                                                        <span class="text-uppercase fs-14 fw-500">Read
                                                            More<span class="visually-hidden"> about Network Architecture</span></span>
                                                        <span class="arrow-icon">
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                            <div id="tab-4" class="tab-img border-radius-15px">
                                                <div class="img fit-img h-250px border-radius-10px o-hidden">
                                                    <a href="{{ route('contact') }}" aria-label="Digital Marketing - get in touch">
                                                        <img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5NTAiIGhlaWdodD0iNjMzIiB2aWV3Qm94PSIwIDAgOTUwIDYzMyI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/4-950x633.webp') }}" alt="Digital Marketing"
                                                            width="950" height="633" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="p-15px fs-14">
                                                        Maximise your online presence with our
                                                        performance-driven digital marketing services.</div>
                                                    <a href="{{ route('contact') }}" class="butn-arrow butn-full butn-rounded mt-15px">
                                                        <span class="text-uppercase fs-14 fw-500">Read
                                                            More<span class="visually-hidden"> about Digital Marketing</span></span>
                                                        <span class="arrow-icon">
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                            <svg viewBox="0 0 24 24" fill="none"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path
                                                                    d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                                </path>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-lg-7 offset-lg-1 content">
                                        <div class="cluom mb-30px current" data-tab="tab-1">
                                            <div class="info">
                                                <div class="h2">
                                                    <a href="{{ route('contact') }}">
                                                        <span>
                                                            Web Design
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cluom mb-30px" data-tab="tab-2">
                                            <div class="info">
                                                <div class="h2">
                                                    <a href="{{ route('contact') }}">
                                                        <span>
                                                            Custom Development
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cluom mb-30px" data-tab="tab-3">
                                            <div class="info">
                                                <div class="h2">
                                                    <a href="{{ route('contact') }}">
                                                        <span>
                                                            Network Architecture </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cluom mb-30px" data-tab="tab-4">
                                            <div class="info">
                                                <div class="h2">
                                                    <a href="{{ route('contact') }}">
                                                        <span>
                                                            Digital Marketing </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-8fef06e e-con e-atomic-element e-flexbox-base e-default-div e-c4b0317"
                data-id="8fef06e" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="8fef06e">
                <div class="elementor-element elementor-element-b190ca8 elementor-widget elementor-widget-mivon-portfolio-parallax"
                    data-id="b190ca8" data-element_type="widget" data-e-type="widget"
                    data-widget_type="mivon-portfolio-parallax.default">
                    <div class="elementor-widget-container">
                        <div class="content-row full p-0 position-relative">
                            <div class="ui-snap-slider position-relative">
                                <div class="snap-slider-captions" style="display: none;">
                                    <div class="snap-slider-captions-wrapper">
                                        <div class="snap-slide-caption"></div>
                                    </div>
                                </div>
                                <div class="snap-slider-images">
                                    <div class="snap-slider-images-wrapper">
                                        <div class="snap-slide">
                                            <div class="main-img" data-overlay-dark="5">
                                                <div class="img">
                                                    <a href="https://autochat.chtsltd.com/" target="_blank"
                                                        rel="noopener">
                                                        <img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxOTIwIiBoZWlnaHQ9IjE5MjAiIHZpZXdCb3g9IjAgMCAxOTIwIDE5MjAiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHN0eWxlPSJmaWxsOiNjZmQ0ZGI7ZmlsbC1vcGFjaXR5OiAwLjE7Ii8+PC9zdmc+"
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/works/autochat.webp') }}" alt="AutoChat"
                                                            width="1920" height="1920" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="container">
                                                        <div class="row justify-content-between align-items-center">
                                                            <div class="col-lg-4">
                                                                <div>
                                                                    <div class="h2 fw-600"><a
                                                                            href="https://autochat.chtsltd.com/"
                                                                            target="_blank" rel="noopener">AutoChat</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 d-flex justify-content-end">
                                                                <div class="tags">
                                                                    <span>AI
                                                                        Agents</span><span>Automation</span><span>Inbox</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="numb mozilla-font">001</span>
                                            </div>
                                        </div>
                                        <div class="snap-slide">
                                            <div class="main-img" data-overlay-dark="5">
                                                <div class="img">
                                                    <a href="https://restaurent.demo.chtsltd.com/" target="_blank"
                                                        rel="noopener">
                                                        <img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjU0IiBoZWlnaHQ9IjEyNTQiIHZpZXdCb3g9IjAgMCAxMjU0IDEyNTQiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHN0eWxlPSJmaWxsOiNjZmQ0ZGI7ZmlsbC1vcGFjaXR5OiAwLjE7Ii8+PC9zdmc+"
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/works/dineflow.webp') }}" alt="DineFlow"
                                                            width="1254" height="1254" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="container">
                                                        <div class="row justify-content-between align-items-center">
                                                            <div class="col-lg-4">
                                                                <div>
                                                                    <div class="h2 fw-600"><a
                                                                            href="https://restaurent.demo.chtsltd.com/"
                                                                            target="_blank" rel="noopener">DineFlow</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 d-flex justify-content-end">
                                                                <div class="tags">
                                                                    <span>Restaurant</span><span>POS</span><span>Ordering</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="numb mozilla-font">002</span>
                                            </div>
                                        </div>
                                        <div class="snap-slide">
                                            <div class="main-img" data-overlay-dark="5">
                                                <div class="img">
                                                    <a href="https://pte.demo.chtsltd.com/" target="_blank"
                                                        rel="noopener">
                                                        <img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNjcyIiBoZWlnaHQ9Ijk0MSIgdmlld0JveD0iMCAwIDE2NzIgOTQxIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBzdHlsZT0iZmlsbDojY2ZkNGRiO2ZpbGwtb3BhY2l0eTogMC4xOyIvPjwvc3ZnPg=="
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/works/pte.webp') }}" alt="PTE"
                                                            width="1672" height="941" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="container">
                                                        <div class="row justify-content-between align-items-center">
                                                            <div class="col-lg-4">
                                                                <div>
                                                                    <div class="h2 fw-600"><a
                                                                            href="https://pte.demo.chtsltd.com/"
                                                                            target="_blank" rel="noopener">PTE</a></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 d-flex justify-content-end">
                                                                <div class="tags">
                                                                    <span>LMS</span><span>AI
                                                                        Trainer</span><span>IELTS</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="numb mozilla-font">003</span>
                                            </div>
                                        </div>
                                        <div class="snap-slide">
                                            <div class="main-img" data-overlay-dark="5">
                                                <div class="img">
                                                    <a href="https://www.ecom.demo.chtsltd.com/" target="_blank"
                                                        rel="noopener"><img data-lazyloaded="1"
                                                            src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjU0IiBoZWlnaHQ9IjEyNTQiIHZpZXdCb3g9IjAgMCAxMjU0IDEyNTQiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHN0eWxlPSJmaWxsOiNjZmQ0ZGI7ZmlsbC1vcGFjaXR5OiAwLjE7Ii8+PC9zdmc+"
                                                            decoding="async" loading="lazy"
                                                            data-src="{{ asset('assets/frontend/images/works/shopnest.webp') }}" alt="ShopNest"
                                                            width="1254" height="1254" />
                                                    </a>
                                                </div>
                                                <div class="cont">
                                                    <div class="container">
                                                        <div class="row justify-content-between align-items-center">
                                                            <div class="col-lg-4">
                                                                <div>
                                                                    <div class="h2 fw-600"><a
                                                                            href="https://www.ecom.demo.chtsltd.com/"
                                                                            target="_blank" rel="noopener">ShopNest</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4 d-flex justify-content-end">
                                                                <div class="tags">
                                                                    <span>E-commerce</span><span>Payments</span><span>Storefront</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="numb mozilla-font">004</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="snap-slider-thumbs">
                                    <div class="snap-slider-thumbs-wrapper">
                                        <div class="thumb-slide">
                                            <div class="thumb-slide-img fit-img">
                                                <a class="slide-link" href="https://autochat.chtsltd.com/"
                                                    target="_blank" rel="noopener"><img data-lazyloaded="1"
                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNjcyIiBoZWlnaHQ9Ijk0MSIgdmlld0JveD0iMCAwIDE2NzIgOTQxIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBzdHlsZT0iZmlsbDojY2ZkNGRiO2ZpbGwtb3BhY2l0eTogMC4xOyIvPjwvc3ZnPg=="
                                                        decoding="async" loading="lazy"
                                                        data-src="{{ asset('assets/frontend/images/works/autochat-thumb.webp') }}"
                                                        alt="Rockwell Cap" width="900" height="900" /></a>
                                            </div>
                                        </div>
                                        <div class="thumb-slide">
                                            <div class="thumb-slide-img fit-img">
                                                <a class="slide-link" href="https://restaurent.demo.chtsltd.com/"
                                                    target="_blank" rel="noopener"><img data-lazyloaded="1"
                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjU0IiBoZWlnaHQ9IjEyNTQiIHZpZXdCb3g9IjAgMCAxMjU0IDEyNTQiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHN0eWxlPSJmaWxsOiNjZmQ0ZGI7ZmlsbC1vcGFjaXR5OiAwLjE7Ii8+PC9zdmc+"
                                                        decoding="async" loading="lazy"
                                                        data-src="{{ asset('assets/frontend/images/works/dineflow.webp') }}" alt="Dexa Technology"
                                                        width="1254" height="1254" /></a>
                                            </div>
                                        </div>
                                        <div class="thumb-slide">
                                            <div class="thumb-slide-img fit-img">
                                                <a class="slide-link" href="https://pte.demo.chtsltd.com/"
                                                    target="_blank" rel="noopener"><img data-lazyloaded="1"
                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxNjcyIiBoZWlnaHQ9Ijk0MSIgdmlld0JveD0iMCAwIDE2NzIgOTQxIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBzdHlsZT0iZmlsbDojY2ZkNGRiO2ZpbGwtb3BhY2l0eTogMC4xOyIvPjwvc3ZnPg=="
                                                        decoding="async" loading="lazy"
                                                        data-src="{{ asset('assets/frontend/images/works/pte.webp') }}" alt="Inkzio Branding"
                                                        width="1672" height="941" /></a>
                                            </div>
                                        </div>
                                        <div class="thumb-slide">
                                            <div class="thumb-slide-img fit-img">
                                                <a class="slide-link" href="https://www.ecom.demo.chtsltd.com/"
                                                    target="_blank" rel="noopener"><img data-lazyloaded="1"
                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjU0IiBoZWlnaHQ9IjEyNTQiIHZpZXdCb3g9IjAgMCAxMjU0IDEyNTQiPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIHN0eWxlPSJmaWxsOiNjZmQ0ZGI7ZmlsbC1vcGFjaXR5OiAwLjE7Ii8+PC9zdmc+"
                                                        decoding="async" loading="lazy"
                                                        data-src="{{ asset('assets/frontend/images/works/shopnest.webp') }}" alt="Centrica"
                                                        width="1254" height="1254" /></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-00ab158 e-con e-atomic-element e-flexbox-base e-default-div e-a394d6c mv-container"
                data-id="00ab158" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="00ab158">
                <div class="elementor-element elementor-element-48cf8a5 e-con e-atomic-element e-flexbox-base e-default-div"
                    data-id="48cf8a5" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="48cf8a5">
                    <div class="elementor-element elementor-element-03ce39a e-con e-atomic-element e-flexbox-base e-default-div sec-head bord e-03ce39a-f81d0fb"
                        data-id="03ce39a" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="03ce39a">
                        <div class="elementor-element elementor-element-90b2d64 e-con e-atomic-element e-flexbox-base e-default-div e-90b2d64-2ed6b00"
                            data-id="90b2d64" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="90b2d64">
                            <div class="elementor-element elementor-element-b3de3e1 elementor-widget elementor-widget-mivon-subtitle"
                                data-id="b3de3e1" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-subtitle.default">
                                <div class="elementor-widget-container">
                                    <div class="sec-head">
                                        <div class="h6 mil-suptitle text-uppercase">
                                            <span>
                                                Our Team </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-73d705c e-con e-atomic-element e-flexbox-base e-default-div e-73d705c-9177ce4"
                            data-id="73d705c" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="73d705c">
                            <div class="elementor-element elementor-element-7c6cf28 elementor-widget elementor-widget-mivon-team-avatars"
                                data-id="7c6cf28" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-team-avatars.default">
                                <div class="elementor-widget-container">
                                    <div class="user-imgs">
                                        <div class="fit-img">
                                            <img data-lazyloaded="1"
                                                src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSIwIDAgMjAwIDIwMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                decoding="async" loading="lazy" data-src="{{ asset('assets/frontend/images/ceo.webp') }}"
                                                alt="CHTS team member" width="200" height="200" />
                                        </div>
                                        <div class="fit-img">
                                            <img data-lazyloaded="1"
                                                src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSIwIDAgMjAwIDIwMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                decoding="async" loading="lazy" data-src="{{ asset('assets/frontend/images/cto.webp') }}"
                                                alt="CHTS team member" width="200" height="200" />
                                        </div>
                                        <div class="fit-img">
                                            <img data-lazyloaded="1"
                                                src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyMDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSIwIDAgMjAwIDIwMCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                decoding="async" loading="lazy" data-src="{{ asset('assets/frontend/images/sr-engineer.webp') }}"
                                                alt="CHTS team member" width="200" height="200" />
                                        </div>
                                        <div class="fit-img">
                                            17+</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-235f1f6 e-con e-atomic-element e-flexbox-base e-default-div e-235f1f6-721dd45"
                    data-id="235f1f6" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="235f1f6">
                    <div class="elementor-element elementor-element-b47a363 e-con e-atomic-element e-flexbox-base e-default-div e-b47a363-9f6fd28"
                        data-id="b47a363" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="b47a363">
                        <div class="elementor-element elementor-element-7d0a34f elementor-widget__width-initial elementor-widget elementor-widget-mivon-heading"
                            data-id="7d0a34f" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-heading.default">
                            <div class="elementor-widget-container">
                                <h2 class="mil-title">
                                    <span>
                                        Meet our team behind the creative work. </span>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-ba26885 e-con e-atomic-element e-flexbox-base e-default-div e-ba26885-2148c77"
                        data-id="ba26885" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="ba26885">
                        <div class="elementor-element elementor-element-7692957 elementor-widget elementor-widget-mivon-description"
                            data-id="7692957" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-description.default">
                            <div class="elementor-widget-container">
                                <div class="mil-text">
                                    <div>
                                        <p>Each member of our team brings a unique set of skills and
                                            perspectives, blending together to forge a collective that thrives
                                            on pushing the boundaries.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-597b1c5 e-con e-atomic-element e-flexbox-base e-default-div e-597b1c5-12353c5"
                    data-id="597b1c5" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="597b1c5">
                    <div class="elementor-element elementor-element-5ed0533 e-con e-atomic-element e-flexbox-base e-default-div"
                        data-id="5ed0533" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="5ed0533">
                        <div class="elementor-element elementor-element-7928f23 e-con e-atomic-element e-div-block-base e-default-div e-7928f23-dcdd4f2 data-ui-animate"
                            data-id="7928f23" data-element_type="e-div-block" data-e-type="e-div-block"
                            data-interaction-id="7928f23">
                            <div class="elementor-element elementor-element-3f1b8f6 elementor-widget elementor-widget-mivon-buttons"
                                data-id="3f1b8f6" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-buttons.default">
                                <div class="elementor-widget-container">
                                    <div class="">
                                        <a href="{{ route('team') }}"
                                            class="mil-btn text-uppercase fs-14 fw-500 butn-arrow butn-rounded">
                                            <span>Creative Minds</span>
                                            <span class="arrow-icon">
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                    </path>
                                                </svg>
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                    </path>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-411ff0e e-con e-atomic-element e-flexbox-base e-default-div e-411ff0e-ac50f45"
                        data-id="411ff0e" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="411ff0e">
                        <div class="elementor-element elementor-element-5d54593 e-con e-atomic-element e-div-block-base e-default-div e-5d54593-613a788 data-ui-animate main-colorbg"
                            data-id="5d54593" data-element_type="e-div-block" data-e-type="e-div-block"
                            data-interaction-id="5d54593">
                            <div class="elementor-element elementor-element-bc6c6b2 elementor-view-default elementor-widget elementor-widget-icon"
                                data-id="bc6c6b2" data-element_type="widget" data-e-type="widget"
                                data-widget_type="icon.default">
                                <div class="elementor-icon-wrapper">
                                    <div class="elementor-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" fill="currentColor">
                                            <path fill="currentColor"
                                                d="M78.4,38.4c0,0-11.8,0-15.8,0c-1.6,0-4.8-0.2-7.1-0.8c-2.3-0.6-4.3-0.8-6.3-2.4c-2-1.2-3.5-3.2-4.7-4.8       c-1.2-1.6-1.6-3.6-2-5.5c-0.3-1.5-0.7-4.3-0.8-5.9c-0.2-4.3,0-17.4,0-17.4C41.8,0.8,41,0,40.2,0s-1.6,0.8-1.6,1.6c0,0,0,13.1,0,17.4       c0,1.6-0.6,4.3-0.8,5.9c-0.3,2-0.8,4-2,5.5c-1.2,2-2.8,3.6-4.7,4.8s-4,1.8-6.3,2.4c-1.9,0.5-4.7,0.6-6.7,0.8c-3.9,0.4-16.6,0-16.6,0       C0.8,38.4,0,39.2,0,40c0,0.8,0.8,1.6,1.6,1.6c0,0,12.2,0,16.6,0c1.6,0,4.8,0.3,6.7,0.8c2.3,0.6,4.3,0.8,6.3,2.4       c1.6,1.2,3.2,2.8,4.3,4.4c1.2,2,2.1,3.9,2.4,6.3c0.2,1.7,0.7,4.7,0.8,6.7c0.2,4,0,16.2,0,16.2c0,0.8,0.8,1.6,1.6,1.6       s1.6-0.8,1.6-1.6c0,0,0-12.3,0-16.2c0-1.6,0.5-5.1,0.8-6.7c0.5-2.3,0.8-4.4,2.4-6.3c1.2-1.6,2.8-3.2,4.3-4.4c2-1.2,3.9-2,6.3-2.4       c1.8-0.3,5.1-0.7,7.1-0.8c3.5-0.2,15.8,0,15.8,0c0.8,0,1.6-0.8,1.6-1.6C80,39.2,79.2,38.4,78.4,38.4C78.4,38.4,78.4,38.4,78.4,38.4z       ">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-72c7f73 e-con e-atomic-element e-div-block-base e-default-div e-72c7f73-ef23ca4"
                                data-id="72c7f73" data-element_type="e-div-block" data-e-type="e-div-block"
                                data-interaction-id="72c7f73">
                                <div class="elementor-element elementor-element-8f2ac69 opacity-7 elementor-widget elementor-widget-mivon-heading"
                                    data-id="8f2ac69" data-element_type="widget" data-e-type="widget"
                                    data-widget_type="mivon-heading.default">
                                    <div class="elementor-widget-container">
                                        <div class="mil-title">
                                            <span>
                                                Global Recognition </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-7f054d5 elementor-widget elementor-widget-mivon-heading"
                                    data-id="7f054d5" data-element_type="widget" data-e-type="widget"
                                    data-widget_type="mivon-heading.default">
                                    <div class="elementor-widget-container">
                                        <div class="mil-title">
                                            <span>
                                                We thrive to develop systems that make impact not just
                                                impressions. </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-01bfa08 e-con e-atomic-element e-flexbox-base e-default-div e-01bfa08-fbc16be"
                        data-id="01bfa08" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="01bfa08">
                        <div class="elementor-element elementor-element-67d3aab e-con e-atomic-element e-div-block-base e-default-div e-67d3aab-1c48362 data-ui-animate"
                            data-id="67d3aab" data-element_type="e-div-block" data-e-type="e-div-block"
                            data-interaction-id="67d3aab">
                            <div class="elementor-element elementor-element-71411dc e-con e-atomic-element e-div-block-base e-default-div e-71411dc-5de16cc"
                                data-id="71411dc" data-element_type="e-div-block" data-e-type="e-div-block"
                                data-interaction-id="71411dc">
                                <div class="elementor-element elementor-element-56bf5f7 opacity-7 elementor-widget elementor-widget-mivon-heading"
                                    data-id="56bf5f7" data-element_type="widget" data-e-type="widget"
                                    data-widget_type="mivon-heading.default">
                                    <div class="elementor-widget-container">
                                        <div class="mil-title">
                                            <span>
                                                (Rating) </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="elementor-element elementor-element-8f27ce6 elementor-widget elementor-widget-mivon-heading"
                                    data-id="8f27ce6" data-element_type="widget" data-e-type="widget"
                                    data-widget_type="mivon-heading.default">
                                    <div class="elementor-widget-container">
                                        <div class="mil-title">
                                            <span>
                                                4.7/5 </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-element elementor-element-2822979 e-con e-atomic-element e-div-block-base e-default-div e-2822979-0c6d234"
                                data-id="2822979" data-element_type="e-div-block" data-e-type="e-div-block"
                                data-interaction-id="2822979">
                                <div class="elementor-element elementor-element-1c04a09 opacity-7 elementor-widget elementor-widget-mivon-heading"
                                    data-id="1c04a09" data-element_type="widget" data-e-type="widget"
                                    data-widget_type="mivon-heading.default">
                                    <div class="elementor-widget-container">
                                        <div class="mil-title">
                                            <span>
                                                By <strong>13+</strong> clients world-wide </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-d2947ed e-con e-atomic-element e-flexbox-base e-default-div e-a691239 mv-container"
                data-id="d2947ed" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="d2947ed">
                <div class="elementor-element elementor-element-6cbfa84 e-con e-atomic-element e-flexbox-base e-default-div"
                    data-id="6cbfa84" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="6cbfa84">
                    <div class="elementor-element elementor-element-396f998 elementor-widget elementor-widget-mivon-testimonials-scroll"
                        data-id="396f998" data-element_type="widget" data-e-type="widget"
                        data-widget_type="mivon-testimonials-scroll.default">
                        <div class="elementor-widget-container">
                            <div class="testim-cards">
                                <div class="sec-head bord mb-60px">
                                    <div class="h6 mil-suptitle text-uppercase">
                                        <span>
                                            Testimonials </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="sec-head md-mt0 mt-60px mb-60px stack-title">
                                            <h2 class="h2 text-reval mb-15px">
                                                <span>
                                                    Trusted by <br>genius people. </span>
                                            </h2>
                                            <div class="mil-text opacity-7">
                                                <div>
                                                    <p>Don't just take our word for it, see what clients have to
                                                        say about working with us.</p>
                                                </div>
                                            </div>
                                            <a href="{{ route('contact') }}"
                                                class="text-uppercase fs-14 fw-500 butn-arrow butn-rounded mt-30px">
                                                <span>Get a quote</span>
                                                <span class="arrow-icon">
                                                    <svg viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                        </path>
                                                    </svg>
                                                    <svg viewBox="0 0 24 24" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                        </path>
                                                    </svg>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-7 offset-lg-1">
                                        <div class="cardStacking">
                                            <div class="cardStacking__cards">
                                                <div class="stackCard mb-20px">
                                                    <div class="d-flex">
                                                        <div class="info d-flex v-align-between">
                                                            <div>
                                                                <div
                                                                    class="fit-img h-150px w-200px border-radius-10px o-hidden mb-10px">
                                                                    <img data-lazyloaded="1"
                                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5MDMiIGhlaWdodD0iMTIwMCIgdmlld0JveD0iMCAwIDkwMyAxMjAwIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBzdHlsZT0iZmlsbDojY2ZkNGRiO2ZpbGwtb3BhY2l0eTogMC4xOyIvPjwvc3ZnPg=="
                                                                        decoding="async" loading="lazy"
                                                                        data-src="{{ asset('assets/frontend/images/testimonial-4.webp') }}"
                                                                        alt="Client testimonial" width="903" height="1200" />
                                                                </div>
                                                                <div class="h6 fs-18">
                                                                    <span>
                                                                        Md Zahirul Islam</span>
                                                                </div>
                                                                <div class="mil-text opacity-7 mt-5px">
                                                                    <div>
                                                                        Managing Director</div>
                                                                </div>
                                                            </div>
                                                            <a class="mt-15px" href="https://fasttrackstudy.com/"
                                                                target="_blank" rel="noopener noreferrer">
                                                                <img data-lazyloaded="1"
                                                                    src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                                    decoding="async" loading="lazy"
                                                                    data-src="{{ asset('assets/frontend/images/fasttrack_international.webp') }}"
                                                                    class="w-100px" alt="Fast Track International">
                                                            </a>
                                                        </div>
                                                        <div
                                                            class="pl-30px ml-30px line-left border-color-transparent-white-light">
                                                            <div class="h4 fw-300 mil-text-description">
                                                                <div>
                                                                    “We trusted them with our IELTS training and
                                                                    AI-powered PTE platforms. Their support was
                                                                    outstanding on both”</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="stackCard mb-20px revs">
                                                    <div class="d-flex">
                                                        <div class="info d-flex v-align-between">
                                                            <div>
                                                                <div
                                                                    class="fit-img h-150px w-200px border-radius-10px o-hidden mb-10px">
                                                                    <img data-lazyloaded="1"
                                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI5NTAiIGhlaWdodD0iNzU0IiB2aWV3Qm94PSIwIDAgOTUwIDc1NCI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgc3R5bGU9ImZpbGw6I2NmZDRkYjtmaWxsLW9wYWNpdHk6IDAuMTsiLz48L3N2Zz4="
                                                                        decoding="async" loading="lazy"
                                                                        data-src="{{ asset('assets/frontend/images/testimonial-1.webp') }}"
                                                                        alt="Client testimonial" width="950" height="754" />
                                                                </div>
                                                                <div class="h6 fs-18">
                                                                    <span>
                                                                        Mr. Chandbir </span>
                                                                </div>
                                                                <div class="mil-text opacity-7 mt-5px">
                                                                    <div>
                                                                        Chief Technology Officer</div>
                                                                </div>
                                                            </div>
                                                            <a class="mt-15px" href="https://studyabroad.com.my/"
                                                                target="_blank" rel="noopener noreferrer">
                                                                <img data-lazyloaded="1"
                                                                    src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                                    decoding="async" loading="lazy"
                                                                    data-src="{{ asset('assets/frontend/images/studyabroad.webp') }}"
                                                                    class="w-100px" alt="Study Abroad Advisory">
                                                            </a>
                                                        </div>
                                                        <div
                                                            class="pl-30px ml-30px line-left border-color-transparent-white-light">
                                                            <div class="h4 fw-300 mil-text-description">
                                                                <div>
                                                                    "Professional, responsive, and always there
                                                                    when we need them. Their 24/7 support gives
                                                                    us real peace of mind"</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="stackCard mb-20px">
                                                    <div class="d-flex">
                                                        <div class="info d-flex v-align-between">
                                                            <div>
                                                                <div
                                                                    class="fit-img h-150px w-200px border-radius-10px o-hidden mb-10px">
                                                                    <img data-lazyloaded="1"
                                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4NzAiIGhlaWdodD0iMTIwMCIgdmlld0JveD0iMCAwIDg3MCAxMjAwIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBzdHlsZT0iZmlsbDojY2ZkNGRiO2ZpbGwtb3BhY2l0eTogMC4xOyIvPjwvc3ZnPg=="
                                                                        decoding="async" loading="lazy"
                                                                        data-src="{{ asset('assets/frontend/images/testimonial-3.webp') }}"
                                                                        alt="Client testimonial" width="870" height="1200" />
                                                                </div>
                                                                <div class="h6 fs-18">
                                                                    <span>
                                                                        Mack Mahen</span>
                                                                </div>
                                                                <div class="mil-text opacity-7 mt-5px">
                                                                    <div>
                                                                        Managing Director</div>
                                                                </div>
                                                            </div>
                                                            <div class="mt-15px">
                                                                <img data-lazyloaded="1"
                                                                    src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                                    decoding="async" loading="lazy"
                                                                    data-src="{{ asset('assets/frontend/images/mm2h.webp') }}" class="w-100px"
                                                                    alt="MM2H">
                                                            </div>
                                                        </div>
                                                        <div
                                                            class="pl-30px ml-30px line-left border-color-transparent-white-light">
                                                            <div class="h4 fw-300 mil-text-description">
                                                                <div>
                                                                    "The entire process was smooth, and our new
                                                                    website turned out even better than we
                                                                    expected"</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="stackCard mb-20px">
                                                    <div class="d-flex">
                                                        <div class="info d-flex v-align-between">
                                                            <div>
                                                                <div
                                                                    class="fit-img h-150px w-200px border-radius-10px o-hidden mb-10px">
                                                                    <img data-lazyloaded="1"
                                                                        src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4NzAiIGhlaWdodD0iMTIwMCIgdmlld0JveD0iMCAwIDg3MCAxMjAwIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBzdHlsZT0iZmlsbDojY2ZkNGRiO2ZpbGwtb3BhY2l0eTogMC4xOyIvPjwvc3ZnPg=="
                                                                        decoding="async" loading="lazy"
                                                                        data-src="{{ asset('assets/frontend/images/testimonial-2.webp') }}"
                                                                        alt="Client testimonial" width="870" height="1200" />
                                                                </div>
                                                                <div class="h6 fs-18">
                                                                    <span>
                                                                        Rayhan Ahmed Sajid </span>
                                                                </div>
                                                                <div class="mil-text opacity-7 mt-5px">
                                                                    <div>
                                                                        Chief Technology Officer</div>
                                                                </div>
                                                            </div>
                                                            <a class="mt-15px" href="https://ieltspteai.com/"
                                                                target="_blank" rel="noopener noreferrer">
                                                                <img data-lazyloaded="1"
                                                                    src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                                    decoding="async" loading="lazy"
                                                                    data-src="{{ asset('assets/frontend/images/aipte.webp') }}" class="w-100px"
                                                                    alt="AI PTE">
                                                            </a>
                                                        </div>
                                                        <div
                                                            class="pl-30px ml-30px line-left border-color-transparent-white-light">
                                                            <div class="h4 fw-300 mil-text-description">
                                                                <div>
                                                                    "They’re friendly, understand what we need,
                                                                    and stay calm when problems come up under
                                                                    pressure"</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-7e2ed3f e-con e-atomic-element e-flexbox-base e-default-div e-49dce59"
                data-id="7e2ed3f" data-element_type="e-flexbox" data-e-type="e-flexbox" data-interaction-id="7e2ed3f">
                <div class="elementor-element elementor-element-21b77c6 elementor-widget elementor-widget-mivon-clients-carousel"
                    data-id="21b77c6" data-element_type="widget" data-e-type="widget"
                    data-widget_type="mivon-clients-carousel.default">
                    <div class="elementor-widget-container">
                        <div class="main-marq marq-brand with-shad">
                            <div class="slide-har st1">
                                <div class="box">
                                    <div class="item text-align-center">
                                        <a role="img" aria-label="MM2H"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/mm2h.webp') }}" alt="MM2H">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://arekta.studio/"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/arekta-studio.webp') }}" alt="Arekta Studio">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://fasttrackstudy.com/"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/fast-track-international.webp') }}"
                                                alt="Fast Track International">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://ieltspteai.com/"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/ai-pte.webp') }}" alt="AI PTE">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://studyabroad.com.my/"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/study-abroad-advisory.webp') }}"
                                                alt="Study Abroad Advisory">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://icdecorinterior.com/"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy" data-src="{{ asset('assets/frontend/images/partners/lc.webp') }}"
                                                alt="LC">
                                        </a>
                                    </div>
                                </div>
                                <div class="box">
                                    <div class="item text-align-center">
                                        <a role="img" aria-label="MM2H"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/mm2h.webp') }}" alt="MM2H">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://arekta.studio/"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/arekta-studio.webp') }}" alt="Arekta Studio">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://fasttrackstudy.com/"> <img
                                                data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/fast-track-international.webp') }}"
                                                alt="Fast Track International">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://ieltspteai.com/"> <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/ai-pte.webp') }}" alt="AI PTE">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://studyabroad.com.my/"> <img
                                                data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/study-abroad-advisory.webp') }}"
                                                alt="Study Abroad Advisory">
                                        </a>
                                    </div>
                                    <div class="item text-align-center">
                                        <a target="_blank" href="https://icdecorinterior.com/"> <img
                                                data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/partners/lc.webp') }}" alt="LC">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="elementor-element elementor-element-cb7741f e-con e-atomic-element e-flexbox-base e-default-div e-35f1965 mv-container"
                data-id="cb7741f" data-element_type="e-flexbox" data-e-type="e-flexbox"
                data-interaction-id="cb7741f">
                <div class="elementor-element elementor-element-0942963 e-con e-atomic-element e-flexbox-base e-default-div"
                    data-id="0942963" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="0942963">
                    <div class="elementor-element elementor-element-775f888 e-con e-atomic-element e-flexbox-base e-default-div sec-head bord e-775f888-07be584"
                        data-id="775f888" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="775f888">
                        <div class="elementor-element elementor-element-86a400f e-con e-atomic-element e-flexbox-base e-default-div e-86a400f-4c5fc31"
                            data-id="86a400f" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="86a400f">
                            <div class="elementor-element elementor-element-4000ce6 elementor-widget elementor-widget-mivon-subtitle"
                                data-id="4000ce6" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-subtitle.default">
                                <div class="elementor-widget-container">
                                    <div class="sec-head">
                                        <div class="h6 mil-suptitle text-uppercase">
                                            <span>
                                                Our Approach </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-3e49a4f e-con e-atomic-element e-flexbox-base e-default-div e-3e49a4f-4800df6"
                    data-id="3e49a4f" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="3e49a4f">
                    <div class="elementor-element elementor-element-d36ac60 e-con e-atomic-element e-flexbox-base e-default-div e-d36ac60-0497b76"
                        data-id="d36ac60" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="d36ac60">
                        <div class="elementor-element elementor-element-af4aacc elementor-widget elementor-widget-mivon-approach-list"
                            data-id="af4aacc" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-approach-list.default">
                            <div class="elementor-widget-container">
                                <div class="approach-style1" data-ui-animate data-delay="0.2">
                                    <div class="item sub-bg text-align-center">
                                        <div class="h5">
                                            <span>
                                                Discover &amp; Research </span>
                                        </div>
                                        <div class="mt-80px mb-80px">
                                            <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/serv-icon-1.svg') }}" class="h-100px"
                                                alt="">
                                        </div>
                                        <div class="mil-text">
                                            <div>
                                                <p>We dive deep into your brand, audience, competitors, and
                                                    goals.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-bdd1430 e-con e-atomic-element e-flexbox-base e-default-div e-bdd1430-d73e34c"
                        data-id="bdd1430" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="bdd1430">
                        <div class="elementor-element elementor-element-9e4b973 elementor-widget elementor-widget-mivon-approach-list"
                            data-id="9e4b973" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-approach-list.default">
                            <div class="elementor-widget-container">
                                <div class="approach-style1" data-ui-animate data-delay="0.3">
                                    <div class="item sub-bg text-align-center bg-light main-colorbg">
                                        <div class="h5">
                                            <span>
                                                Strategy Development </span>
                                        </div>
                                        <div class="mt-80px mb-80px">
                                            <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/serv-icon-2.svg') }}" class="h-100px"
                                                alt="">
                                        </div>
                                        <div class="mil-text">
                                            <div>
                                                <p>Using insights, we craft a custom marketing agency aligned.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-c36cb86 e-con e-atomic-element e-flexbox-base e-default-div e-c36cb86-6e4269a"
                        data-id="c36cb86" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="c36cb86">
                        <div class="elementor-element elementor-element-0ac150e elementor-widget elementor-widget-mivon-approach-list"
                            data-id="0ac150e" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-approach-list.default">
                            <div class="elementor-widget-container">
                                <div class="approach-style1" data-ui-animate data-delay="0.4">
                                    <div class="item sub-bg text-align-center">
                                        <div class="h5">
                                            <span>
                                                Creative <br>Exection </span>
                                        </div>
                                        <div class="mt-80px mb-80px">
                                            <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/serv-icon-3.svg') }}" class="h-100px"
                                                alt="">
                                        </div>
                                        <div class="mil-text">
                                            <div>
                                                <p>Our team brings ideas to life through compelling content,
                                                    design, campaigns.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="elementor-element elementor-element-b224bbb e-con e-atomic-element e-flexbox-base e-default-div e-b224bbb-3581423"
                        data-id="b224bbb" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="b224bbb">
                        <div class="elementor-element elementor-element-810778e elementor-widget elementor-widget-mivon-approach-list"
                            data-id="810778e" data-element_type="widget" data-e-type="widget"
                            data-widget_type="mivon-approach-list.default">
                            <div class="elementor-widget-container">
                                <div class="approach-style1" data-ui-animate data-delay="0.5">
                                    <div class="item sub-bg text-align-center bg-light">
                                        <div class="h5">
                                            <span>
                                                Launch &amp; <br>Activation </span>
                                        </div>
                                        <div class="mt-80px mb-80px">
                                            <img data-lazyloaded="1"
                                                src="data:image/gif;base64,R0lGODdhAQABAPAAAMPDwwAAACwAAAAAAQABAAACAkQBADs="
                                                decoding="async" loading="lazy"
                                                data-src="{{ asset('assets/frontend/images/serv-icon-4.svg') }}" class="h-100px"
                                                alt="">
                                        </div>
                                        <div class="mil-text">
                                            <div>
                                                <p>We deploy campaigns across chosen channels - social, SEO,PPC,
                                                    email.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if ($latestBlogs->count())
            <div class="elementor-element elementor-element-f28ea1a e-con e-atomic-element e-flexbox-base e-default-div e-09cfbc3 mv-container"
                data-id="f28ea1a" data-element_type="e-flexbox" data-e-type="e-flexbox"
                data-interaction-id="f28ea1a">
                <div class="elementor-element elementor-element-1ea1732 e-con e-atomic-element e-flexbox-base e-default-div"
                    data-id="1ea1732" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="1ea1732">
                    <div class="elementor-element elementor-element-bcb2b6d e-con e-atomic-element e-flexbox-base e-default-div sec-head bord e-bcb2b6d-d085c15"
                        data-id="bcb2b6d" data-element_type="e-flexbox" data-e-type="e-flexbox"
                        data-interaction-id="bcb2b6d">
                        <div class="elementor-element elementor-element-849093f e-con e-atomic-element e-flexbox-base e-default-div e-849093f-b80dbaa"
                            data-id="849093f" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="849093f">
                            <div class="elementor-element elementor-element-b5151dc elementor-widget elementor-widget-mivon-subtitle"
                                data-id="b5151dc" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-subtitle.default">
                                <div class="elementor-widget-container">
                                    <div class="sec-head">
                                        <div class="h6 mil-suptitle text-uppercase">
                                            <span>
                                                Our Blog </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-c627296 e-con e-atomic-element e-flexbox-base e-default-div e-c627296-8deea6b"
                            data-id="c627296" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="c627296">
                            <div class="elementor-element elementor-element-658bdb8 elementor-widget elementor-widget-mivon-heading"
                                data-id="658bdb8" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-heading.default">
                                <div class="elementor-widget-container">
                                    <h2 class="mil-title">
                                        <span>
                                            <span class="opacity-7 d-inline">Latest</span><br> creative
                                            thinking journals. </span>
                                    </h2>
                                </div>
                            </div>
                        </div>
                        <div class="elementor-element elementor-element-a2ba8bd e-con e-atomic-element e-flexbox-base e-default-div e-a2ba8bd-c20c381"
                            data-id="a2ba8bd" data-element_type="e-flexbox" data-e-type="e-flexbox"
                            data-interaction-id="a2ba8bd">
                            <div class="elementor-element elementor-element-26d4f7b elementor-widget elementor-widget-mivon-buttons"
                                data-id="26d4f7b" data-element_type="widget" data-e-type="widget"
                                data-widget_type="mivon-buttons.default">
                                <div class="elementor-widget-container">
                                    <div class="">
                                        <a href="{{ route('blog') }}"
                                            class="mil-btn text-uppercase fs-14 fw-500 butn-more d-flex align-items-center">
                                            <span>See More<span class="visually-hidden"> blog articles</span></span>
                                            <span class="arrow-icon">
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                    </path>
                                                </svg>
                                                <svg viewBox="0 0 24 24" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16">
                                                    </path>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="elementor-element elementor-element-0288fbf e-con e-atomic-element e-flexbox-base e-default-div"
                    data-id="0288fbf" data-element_type="e-flexbox" data-e-type="e-flexbox"
                    data-interaction-id="0288fbf">
                    <div class="elementor-element elementor-element-37ad98d elementor-widget elementor-widget-mivon-blog-carousel"
                        data-id="37ad98d" data-element_type="widget" data-e-type="widget"
                        data-widget_type="mivon-blog-carousel.default">
                        <div class="elementor-widget-container">
                            <div class="blog-style2  attr-text-false" data-ui-animate data-delay="0.2">
                                <div class="swiper-container">
                                    <div class="swiper-wrapper">
                                        @foreach ($latestBlogs as $latestBlog)
                                            <div class="swiper-slide">
                                                <article class="post">
                                                    <div class="item">
                                                        <div class="fit-img h-350px border-radius-30px o-hidden">
                                                            <a href="{{ route('blog.details', $latestBlog->slug) }}">
                                                                <img decoding="async" loading="lazy" src="{{ $latestBlog->image_url }}" alt="{{ $latestBlog->title }}" width="1200" height="800" />
                                                            </a>
                                                        </div>
                                                        <div class="text mt-30px">
                                                            <div class="info fs-14 mb-20px d-flex align-items-center">
                                                                <span class="mil-cat opacity-7">{{ $latestBlog->category?->name }}</span>
                                                                <span class="mr-15px ml-15px opacity-7">|</span>
                                                                <span class="mil-date opacity-7">{{ showDateTime($latestBlog->published_at, 'F j, Y') }}</span>
                                                            </div>
                                                            <div class="h5">
                                                                <a href="{{ route('blog.details', $latestBlog->slug) }}" class="blog-card-title" title="{{ $latestBlog->title }}">{{ $latestBlog->title }}</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </article>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="swiper-controls mt-30px">
                                        <div class="swiper-button-prev"></div>
                                        <div class="swiper-button-next"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection

@push('style')
    <style>
        /* "Innovations / Excellence / ..." values: on desktop the two lists sit side by side.
           Keep them side by side on phones too (heading full width above) instead of one long column. */
        @media (max-width: 767px) {
            .elementor .e-3f4d94e-01aa6c6 {
                flex-direction: row;
                flex-wrap: wrap;
                column-gap: 16px;
            }

            .elementor .e-8c21397-7a5597e {
                width: 100%;
            }

            .elementor .e-85f4e95-5b3c2a3,
            .elementor .e-6acc249-246cf62 {
                width: calc(50% - 8px);
            }

            .e-3f4d94e-01aa6c6 .intro-style2 li {
                white-space: nowrap;
            }
        }

        .blog-card-title {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush

@push('script')
    <script>
        (function() {
            "use strict";

            // Scroll-driven blog slider: while the blog section is on screen, vertical scrolling
            // moves the existing Swiper cards sideways. When the last card is reached, normal
            // vertical scrolling continues. Works the same in reverse. No markup or design changes.
            window.addEventListener('load', function() {
                var swiperEl = document.querySelector('.blog-style2 .swiper-container');
                if (!swiperEl || !window.gsap || !window.ScrollTrigger) return;

                var section = swiperEl.closest('.elementor-element-f28ea1a') || swiperEl;
                var trigger = null;

                // Elementor animates "transform" on containers (0.4s). Pinning moves the section with
                // transforms, so that transition makes it shake and slide when the pin starts/ends.
                // Keep the other transitions, drop only transform.
                section.style.transitionProperty = 'background, border, box-shadow';

                var getSwiper = function() {
                    return swiperEl.swiper || null;
                };

                var distance = function() {
                    var swiper = getSwiper();
                    return swiper ? Math.abs(swiper.maxTranslate() - swiper.minTranslate()) : 0;
                };

                var build = function() {
                    if (trigger) {
                        trigger.kill(true);
                        trigger = null;
                    }

                    if (!getSwiper() || distance() < 1) return; // all cards already visible

                    // Desktop only: on phones/tablets people swipe the carousel themselves,
                    // and hijacking the page scroll there feels stuck.
                    if (!window.matchMedia('(min-width: 992px)').matches) return;

                    trigger = ScrollTrigger.create({
                        trigger: section,
                        start: function() {
                            return section.offsetHeight < window.innerHeight ? 'center center' : 'top top';
                        },
                        end: function() {
                            return '+=' + distance();
                        },
                        pin: true,
                        invalidateOnRefresh: true,
                        onUpdate: function(self) {
                            var swiper = getSwiper();
                            if (!swiper) return;
                            swiper.setProgress(self.progress, 0);
                            swiper.updateActiveIndex();
                            swiper.updateSlidesClasses();
                        }
                    });

                    ScrollTrigger.refresh();
                };

                build();

                // Turn the pin on/off when crossing the desktop breakpoint (rotation, resize)
                var desktopQuery = window.matchMedia('(min-width: 992px)');
                var onBreakpoint = function() {
                    if (!desktopQuery.matches && trigger) {
                        trigger.kill(true);
                        trigger = null;
                        ScrollTrigger.refresh();
                    } else if (desktopQuery.matches && !trigger) {
                        build();
                    }
                };
                if (desktopQuery.addEventListener) {
                    desktopQuery.addEventListener('change', onBreakpoint);
                }

                // Rebuild when Swiper changes layout (3 cards on desktop, 1-2 on smaller screens)
                var swiper = getSwiper();
                if (swiper) {
                    swiper.on('breakpoint', function() {
                        setTimeout(build, 50);
                    });
                }
            });
        })();
    </script>
@endpush
