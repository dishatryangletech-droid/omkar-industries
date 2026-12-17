@props([
    'title' => 'Omkar Industries | Band Saw & Sawmill Machinery',
    'description' => 'Omkar Industries manufactures vertical & horizontal band saws, portable sawmills, and woodworking machinery in Ahmedabad, India since 1977.',
    'canonical' => null,
    'ogType' => 'website',
    'ogImage' => null,
])
<!doctype html>
<html class="no-js" lang="en">
<head>
    @php
        $frontendAsset = function ($path) {
            $version = file_exists(public_path($path)) ? filemtime(public_path($path)) : time();

            return asset($path) . '?v=' . $version;
        };

        $pageTitle = \Illuminate\Support\Str::limit(trim(strip_tags((string) ($title ?: 'Omkar Industries | Band Saw & Sawmill Machinery'))), 60, '');
        $metaDescription = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $description))), 155, '');
        $canonicalUrl = $canonical ?: url()->current();
        $ogImageUrl = $ogImage ?: url('/images/omkar-logo2.png');
        if (!str_starts_with($ogImageUrl, 'http')) {
            $ogImageUrl = url($ogImageUrl);
        }

        $seoGeneral = \App\Models\GeneralSetting::first();
        $seoFooter = \Illuminate\Support\Facades\DB::table('footer_settings')->first();
        $socialSameAs = array_values(array_filter([
            $seoFooter->facebook_link ?? null,
            $seoFooter->twitter_link ?? null,
            $seoFooter->linkedin_link ?? null,
            $seoFooter->instagram_link ?? null,
            $seoFooter->youtube_link ?? null,
        ]));

        $orgSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                array_filter([
                    '@type' => ['Organization', 'LocalBusiness'],
                    '@id' => url('/') . '#organization',
                    'name' => 'Omkar Industries',
                    'url' => url('/'),
                    'logo' => url('/images/omkar-logo2.png'),
                    'image' => url('/images/omkar-logo2.png'),
                    'foundingDate' => '1977',
                    'telephone' => $seoGeneral->contact_phone ?? null,
                    'email' => $seoGeneral->contact_email ?? null,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Plot No.2, Durga Estate, Saijpur Bogha, Naroda Road',
                        'addressLocality' => 'Ahmedabad',
                        'addressRegion' => 'Gujarat',
                        'addressCountry' => 'IN',
                    ],
                    'sameAs' => !empty($socialSameAs) ? $socialSameAs : null,
                ]),
            ],
        ];
    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="canonical" href="{{ $canonicalUrl }}">

    <!-- Open Graph & Twitter Meta -->
    <meta property="og:site_name" content="Omkar Industries">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    <!-- Site-wide Organization + LocalBusiness JSON-LD -->
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="/images/omkar-logo.png">

    <!-- Preload Single CSS & JS Bundles -->
    <link rel="preload" as="style" href="{{ $frontendAsset('frontend/css/bundle.min.css') }}">
    <link rel="preload" as="script" href="{{ $frontendAsset('frontend/js/bundle.min.js') }}">

    <!-- Preload Critical Icon Fonts -->
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/fontawesome-webfont3e6e.woff2?v=4.7.0') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/pbminfotech-base-icons18ad.woff2?36447812') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/pbmit-induyst-icon/pbmit_induyst276a.woff2?024c340dade4b77d852613c2495e25fb') }}" crossorigin>
    
    <!-- CSS Bundle (Single combined & minified stylesheet) -->
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/bundle.min.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/google-fonts.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/themify-icons.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/magnific-popup.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/aos.css') }}" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/google-fonts.css') }}">
        <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/themify-icons.css') }}">
        <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/aos.css') }}">
    </noscript>
    @stack('page-css')

    @php
        $pageNamePart = trim(explode('-', $title ?? '')[0]);
        $pageBanner = \App\Models\PageBanner::where('page_name', 'like', '%' . $pageNamePart . '%')->first();
    @endphp
    @if($pageBanner && $pageBanner->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($pageBanner->image))
        <style>
            .pbmit-title-bar-wrapper {
                background-image: url('{{ \App\Support\MediaResolver::shortUrl($pageBanner->image) }}') !important;
            }
        </style>
    @endif
    @if($pageBanner && $pageBanner->title)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var titleEl = document.querySelector('.pbmit-tbar-title');
                if (titleEl) {
                    titleEl.textContent = "{{ $pageBanner->title }}";
                }
            });
        </script>
    @endif
</head>
<body>

    {{ $slot }}

    <!-- JS Bundle (Single deferred file for non-blocking page load) -->
    <script defer src="{{ $frontendAsset('frontend/js/bundle.min.js') }}"></script>

    @stack('page-js')
</body>
</html>
