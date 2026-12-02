@php
    // Priority: page-level SEO ($seoContents: Manage Pages → SEO, or a blog post) → global SEO (Admin → SEO) → defaults
    $pageSeo = $seoContents ?? null;
    $globalSeo = $seo ?? null;

    $pick = function ($key) use ($pageSeo, $globalSeo) {
        $value = $pageSeo->$key ?? null;
        if (filled($value)) {
            return $value;
        }
        $value = $globalSeo->$key ?? null;
        return filled($value) ? $value : null;
    };

    $siteTitle = !empty($pageTitle) ? __($pageTitle) . ' | ' . gs('site_name') : gs('site_name') . ' | ' . __('Custom Software, AI Automation & Web Development');
    $metaDescription = $pick('description') ?: 'Classical Hunter Tech Solutions — custom software, web development and digital services that help your business grow.';
    $metaKeywords = array_filter((array) ($pick('keywords') ?: []));
    $metaRobots = $pick('meta_robots') ?: 'index, follow, max-image-preview:large';
    $socialTitle = ($pageSeo->social_title ?? null) ?: ($pageSeo->title ?? null) ?: ($globalSeo->social_title ?? null) ?: $siteTitle;
    $socialDescription = ($pageSeo->social_description ?? null) ?: ($pageSeo->description ?? null) ?: ($globalSeo->social_description ?? null) ?: $metaDescription;

    $seoImageUrl = function ($image) {
        if (!filled($image)) {
            return null;
        }
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }
        $path = getFilePath('seo') . '/' . $image;
        return file_exists($path) ? asset($path) : null;
    };
    $socialImage = $seoImageUrl($pageSeo->image ?? null) ?: $seoImageUrl($globalSeo->image ?? null) ?: siteLogo();
    $ogType = ($pageSeo->og_type ?? null) ?: 'website';
@endphp

<meta name="description" content="{{ $metaDescription }}">
@if (count($metaKeywords))
    <meta name="keywords" content="{{ implode(', ', $metaKeywords) }}">
@endif
<meta name="robots" content="{{ $metaRobots }}">
<link rel="canonical" href="{{ url()->current() }}">

{{-- Favicon (Admin → Settings → Logo & Favicon) --}}
<link rel="icon" type="image/png" href="{{ siteFavicon() }}">
<link rel="apple-touch-icon" href="{{ siteFavicon() }}">
<meta name="msapplication-TileImage" content="{{ siteFavicon() }}">

{{-- Search engines --}}
<meta itemprop="name" content="{{ $socialTitle }}">
<meta itemprop="description" content="{{ $socialDescription }}">
<meta itemprop="image" content="{{ $socialImage }}">

{{-- Open Graph (Facebook, LinkedIn, WhatsApp) --}}
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ gs('site_name') }}">
<meta property="og:title" content="{{ $socialTitle }}">
<meta property="og:description" content="{{ $socialDescription }}">
<meta property="og:image" content="{{ $socialImage }}">
<meta property="og:url" content="{{ url()->current() }}">

{{-- Twitter / X --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $socialTitle }}">
<meta name="twitter:description" content="{{ $socialDescription }}">
<meta name="twitter:image" content="{{ $socialImage }}">

{{-- Structured data (JSON-LD) for rich results --}}
@php
    $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => gs('site_name'),
        'alternateName' => 'CHTS',
        'url' => route('home'),
        'logo' => siteLogo(),
        'email' => 'contact@chtsltd.com',
        'telephone' => '+8801791433064',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '7/2, Road no 12, Kallyanpur',
            'addressLocality' => 'Dhaka',
            'postalCode' => '1207',
            'addressCountry' => 'BD',
        ],
        'sameAs' => [
            'https://www.facebook.com/ClassicalHunterTechSolutions',
            'https://www.linkedin.com/company/classical-hunter-tech-solutions/',
            'https://www.instagram.com/ClassicalHunterTechSolutions',
        ],
    ];
    $website = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => gs('site_name'),
        'url' => route('home'),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($organization, $jsonFlags) !!}</script>
<script type="application/ld+json">{!! json_encode($website, $jsonFlags) !!}</script>
@if ($ogType === 'article')
    @php
        $article = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => mb_substr($pageSeo->title ?? $socialTitle, 0, 110),
            'description' => $metaDescription,
            'image' => [$socialImage],
            'datePublished' => $pageSeo->published_time ?? null,
            'dateModified' => $pageSeo->modified_time ?? null,
            'articleSection' => $pageSeo->section ?? null,
            'keywords' => implode(', ', $metaKeywords),
            'author' => ['@type' => 'Person', 'name' => $pageSeo->author ?? gs('site_name')],
            'publisher' => ['@type' => 'Organization', 'name' => gs('site_name'), 'logo' => ['@type' => 'ImageObject', 'url' => siteLogo()]],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
        ];
        $breadcrumb = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $pageSeo->title ?? $socialTitle, 'item' => url()->current()],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode(array_filter($article, fn ($v) => $v !== null && $v !== ''), $jsonFlags) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumb, $jsonFlags) !!}</script>
@endif

