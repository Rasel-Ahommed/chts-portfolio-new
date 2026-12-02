@extends('frontend.layouts.master')

@php
    $sections = [
        'introduction' => 'Introduction',
        'information-we-collect' => 'Information We Collect',
        'how-we-use' => 'How We Use Your Information',
        'cookies' => 'Cookies',
        'third-parties' => 'Third-Party Services',
        'data-retention' => 'Data Retention',
        'data-security' => 'Data Security',
        'your-rights' => 'Your Rights',
        'children' => 'Children’s Privacy',
        'changes' => 'Changes to This Policy',
        'contact-us' => 'Contact Us',
    ];
@endphp

@section('content')
    <div class="pg-hero policy-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 text-center">
                    <div class="pt-20px hero-animate">
                        <div class="mil-breadcrumbs butn-bord-sm mb-15px">
                            <a href="{{ route('home') }}" title="@lang('Home')">Home</a><span>@lang('Privacy Policy')</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-10">
                    <h1 class="fs-80 hero-animate text-center">@lang('Privacy Policy')</h1>
                    <p class="hero-animate text-center opacity-7 mt-30px policy-intro">
                        @lang('Your privacy matters to us. This policy explains what information Classical Hunter Tech Solutions collects through this website, why we collect it and how we keep it safe.')
                    </p>
                    <div class="hero-animate text-center mt-30px">
                        <span class="butn-bord-sm">@lang('Last updated'): December 2, 2026</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-140px">
        <div class="row justify-content-between">
            <div class="col-lg-3 d-none d-lg-block">
                <nav class="policy-toc" aria-label="@lang('On this page')">
                    <div class="h6 text-uppercase opacity-7 mb-20px">@lang('On this page')</div>
                    <ul>
                        @foreach ($sections as $id => $title)
                            <li><a href="#{{ $id }}">{{ $title }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            </div>

            <div class="col-lg-8">
                <div class="single-post-text policy-content">
                    <section id="introduction">
                        <h4>1. Introduction</h4>
                        <p>
                            Classical Hunter Tech Solutions LTD (“CHTS”, “we”, “us” or “our”) operates this website. This Privacy Policy
                            applies to information collected when you visit our website, contact us, or subscribe to our newsletter.
                            By using this website, you agree to the practices described in this policy.
                        </p>
                    </section>

                    <section id="information-we-collect">
                        <h4>2. Information We Collect</h4>
                        <p>We only collect the information we need to respond to you and to run this website.</p>

                        <h6>Information you give us</h6>
                        <ul>
                            <li><strong>Contact form:</strong> your full name, email address, subject, optional project budget and your message.</li>
                            <li><strong>Newsletter:</strong> your email address.</li>
                        </ul>

                        <h6>Information collected automatically</h6>
                        <p>When you visit our pages, we record basic technical information to understand how our website is used and to protect it from abuse:</p>
                        <ul>
                            <li>Your IP address and the approximate location derived from it (country, region and city).</li>
                            <li>Your internet service provider (ISP).</li>
                            <li>Your browser and operating system.</li>
                            <li>The page you visited and the date and time of your visit.</li>
                        </ul>
                        <p>When you send a message or subscribe, we also store your IP address and browser details with that submission to help prevent spam.</p>
                    </section>

                    <section id="how-we-use">
                        <h4>3. How We Use Your Information</h4>
                        <ul>
                            <li>To reply to your enquiries and discuss your project.</li>
                            <li>To send you our newsletter and company updates, if you subscribed.</li>
                            <li>To understand website traffic and improve our content and services.</li>
                            <li>To detect and prevent spam, fraud and abuse of our website.</li>
                            <li>To meet our legal obligations.</li>
                        </ul>
                        <p>We do <strong>not</strong> sell, rent or trade your personal information to anyone.</p>
                    </section>

                    <section id="cookies">
                        <h4>4. Cookies</h4>
                        <p>Our website uses two kinds of cookies:</p>
                        <ul>
                            <li>
                                <strong>Essential cookies:</strong> a session cookie keeps your visit working correctly, and a security
                                cookie protects our forms against cross-site request forgery. They expire when your session ends.
                            </li>
                            <li>
                                <strong>Analytics cookies:</strong> Google Analytics (loaded through Google Tag Manager) sets cookies that
                                help us understand how visitors use our website, such as which pages are visited and how long visits last.
                                This information is aggregated and is not used to identify you personally.
                            </li>
                        </ul>
                        <p>
                            Analytics cookies are only set after you click <strong>Accept</strong> on our cookie banner. If you click
                            <strong>Decline</strong>, Google Analytics is not loaded at all. You can change your choice at any time:
                        </p>
                        <p>
                            <button type="button" class="butn-bord-sm chts-cookie-reset">@lang('Change cookie preferences')</button>
                        </p>
                        <p>
                            You can also block or delete cookies in your browser settings (our forms may not work without the
                            essential cookies), or opt out of Google Analytics with the
                            <a href="https://tools.google.com/dlpage/gaoptout" target="_blank" rel="noopener noreferrer">Google Analytics opt-out browser add-on</a>.
                        </p>
                    </section>

                    <section id="third-parties">
                        <h4>5. Third-Party Services</h4>
                        <ul>
                            <li>
                                <strong>Location lookup:</strong> to estimate a visitor’s approximate location, your IP address is sent to
                                <a href="https://ip-api.com" target="_blank" rel="noopener noreferrer">ip-api.com</a>, an IP geolocation service.
                            </li>
                            <li>
                                <strong>Website analytics:</strong> we use Google Analytics, provided by Google LLC, to measure website
                                traffic. Google processes usage data such as pages viewed, approximate location, device and browser type
                                under its own <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">privacy policy</a>.
                            </li>
                            <li>
                                <strong>Social media and messaging:</strong> our website links to Facebook, Instagram, LinkedIn, X and
                                WhatsApp. When you click these links or share buttons, you leave our website and the privacy policy of
                                that service applies.
                            </li>
                        </ul>
                    </section>

                    <section id="data-retention">
                        <h4>6. Data Retention</h4>
                        <p>
                            We keep contact messages for as long as needed to handle your enquiry and any project that follows. Newsletter
                            subscriptions are kept until you ask us to remove you. Visitor analytics are kept only as long as they are
                            useful for understanding website traffic. When information is no longer needed, we delete it.
                        </p>
                    </section>

                    <section id="data-security">
                        <h4>7. Data Security</h4>
                        <p>
                            We take reasonable technical and organisational measures to protect your information. Form submissions are
                            validated and cleaned before they are stored, our forms are protected against automated spam and request
                            forgery, and access to submitted data is limited to authorised CHTS staff. No method of transmission over the
                            internet is completely secure, but we work to protect your information and review our safeguards regularly.
                        </p>
                    </section>

                    <section id="your-rights">
                        <h4>8. Your Rights</h4>
                        <p>You can contact us at any time to:</p>
                        <ul>
                            <li>Ask what personal information we hold about you.</li>
                            <li>Correct information that is inaccurate.</li>
                            <li>Ask us to delete your information.</li>
                            <li>Unsubscribe from our newsletter.</li>
                        </ul>
                        <p>
                            Email us at <a href="mailto:contact@chtsltd.com">contact@chtsltd.com</a> and we will respond within a
                            reasonable time.
                        </p>
                    </section>

                    <section id="children">
                        <h4>9. Children’s Privacy</h4>
                        <p>
                            Our website and services are intended for businesses and adults. We do not knowingly collect personal
                            information from children under 13. If you believe a child has sent us information, please contact us and we
                            will delete it.
                        </p>
                    </section>

                    <section id="changes">
                        <h4>10. Changes to This Policy</h4>
                        <p>
                            We may update this Privacy Policy from time to time. When we do, we will change the “Last updated” date at the
                            top of this page. We encourage you to review this page occasionally.
                        </p>
                    </section>

                    <section id="contact-us">
                        <h4>11. Contact Us</h4>
                        <p>If you have any questions about this Privacy Policy or how we handle your information, please get in touch:</p>
                        <div class="policy-contact sub-bg border-radius-30px">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <span class="opacity-7 d-block mb-5px">@lang('Office')</span>
                                    <span>7/2, Road no 12, Kallyanpur, Dhaka, Bangladesh 1207</span>
                                </div>
                                <div class="col-md-4">
                                    <span class="opacity-7 d-block mb-5px">@lang('Email')</span>
                                    <a href="mailto:contact@chtsltd.com">contact@chtsltd.com</a>
                                </div>
                                <div class="col-md-4">
                                    <span class="opacity-7 d-block mb-5px">@lang('Phone')</span>
                                    <a href="tel:+8801791433064">+880 1791-433064</a>
                                </div>
                            </div>
                        </div>
                        <div class="mt-40px">
                            <a href="{{ route('contact') }}" class="butn-bord-sm">@lang('Send us a message')</a>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .policy-hero {
            margin-bottom: 100px;
        }

        @media (max-width: 991px) {
            .policy-hero {
                margin-bottom: 60px;
            }
        }

        .policy-intro {
            font-size: 18px;
            line-height: 1.7;
            max-width: 760px;
            margin-left: auto;
            margin-right: auto;
        }

        .policy-toc {
            padding-top: 10px;
        }

        .policy-toc ul {
            list-style: none;
            padding: 0;
            margin: 0;
            border-left: 1px solid #96969640;
        }

        .policy-toc li a {
            display: block;
            padding: 8px 0 8px 20px;
            margin-left: -1px;
            border-left: 1px solid transparent;
            opacity: .6;
            font-size: 15px;
            transition: opacity .3s, border-color .3s, color .3s;
        }

        .policy-toc li a:hover,
        .policy-toc li a.active {
            opacity: 1;
            color: #ddf160;
            border-left-color: #ddf160;
        }

        .policy-content section {
            scroll-margin-top: 120px;
            padding-bottom: 40px;
            margin-bottom: 40px;
            border-bottom: 1px solid #96969626;
        }

        .policy-content section:last-child {
            border-bottom: 0;
            margin-bottom: 0;
        }

        .policy-content h4 {
            margin-bottom: 20px;
        }

        .policy-content h6 {
            margin: 25px 0 12px;
        }

        .policy-content ul {
            list-style: none;
            padding: 0;
            margin: 0 0 20px;
        }

        .policy-content ul li {
            position: relative;
            padding-left: 22px;
            margin-bottom: 10px;
        }

        .policy-content ul li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 11px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #ddf160;
        }

        .policy-content p {
            margin-bottom: 15px;
        }

        .policy-content a:not(.butn-bord-sm) {
            text-decoration: underline;
        }

        .policy-contact {
            padding: 30px;
        }
    </style>
@endpush

@push('script')
    <script>
        (function() {
            "use strict";
            // Withdraw/change cookie consent: forget the choice, remove Google Analytics cookies, show the banner again
            var button = document.querySelector('.chts-cookie-reset');
            if (!button) return;
            button.addEventListener('click', function() {
                var expire = '=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/';
                var host = location.hostname.replace(/^www\./, '');
                document.cookie.split('; ').forEach(function(pair) {
                    var name = pair.split('=')[0];
                    if (name === 'chts_cookie_consent' || name === 'chts_cookie_accepted' || /^_ga|^_gid|^_gat/.test(name)) {
                        document.cookie = name + expire;
                        document.cookie = name + expire + '; domain=' + host;
                        document.cookie = name + expire + '; domain=.' + host;
                    }
                });
                location.reload();
            });
        })();
    </script>
    <script>
        (function() {
            "use strict";
            var toc = document.querySelector('.policy-toc');
            var links = document.querySelectorAll('.policy-toc a');
            if (!toc || !links.length) return;

            var offset = 120;

            // The theme scrolls with GSAP ScrollSmoother, which breaks CSS position: sticky.
            // Pin the sidebar with ScrollTrigger instead, the same way the theme pins its own sections.
            window.addEventListener('load', function() {
                if (!window.gsap || !window.ScrollTrigger) return;

                ScrollTrigger.matchMedia({
                    '(min-width: 992px)': function() {
                        ScrollTrigger.create({
                            trigger: toc,
                            start: 'top ' + offset + 'px',
                            endTrigger: '.policy-content',
                            end: function() {
                                return 'bottom ' + (offset + toc.offsetHeight) + 'px';
                            },
                            pin: true,
                            pinSpacing: false,
                            invalidateOnRefresh: true
                        });
                    }
                });

                ScrollTrigger.refresh();
            });

            links.forEach(function(link) {
                link.addEventListener('click', function(event) {
                    var target = document.querySelector(link.getAttribute('href'));
                    var smoother = window.ScrollSmoother && ScrollSmoother.get();
                    if (!target || !smoother) return;
                    event.preventDefault();
                    smoother.scrollTo(target, true, 'top ' + offset + 'px');
                    history.replaceState(null, '', link.getAttribute('href'));
                });
            });

            if (!('IntersectionObserver' in window)) return;

            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (!entry.isIntersecting) return;
                    links.forEach(function(link) {
                        link.classList.toggle('active', link.getAttribute('href') === '#' + entry.target.id);
                    });
                });
            }, { rootMargin: '-20% 0px -70% 0px' });

            document.querySelectorAll('.policy-content section').forEach(function(section) {
                observer.observe(section);
            });
        })();
    </script>
@endpush
