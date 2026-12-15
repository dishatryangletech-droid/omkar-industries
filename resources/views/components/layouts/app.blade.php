@props(['title' => 'Omkar – Industry & Factory HTML Template'])
<!doctype html>
<html class="no-js" lang="en">
<head>
    @php
        $frontendAsset = function ($path) {
            $version = file_exists(public_path($path)) ? filemtime(public_path($path)) : time();

            return asset($path) . '?v=' . $version;
        };
    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>{{ $title ?? 'Omkar - Industry & Factory HTML Template' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/omkar-logo.png') }}">

    <!-- Preload Critical Icon Fonts -->
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/fontawesome-webfont3e6e.woff2?v=4.7.0') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/pbminfotech-base-icons18ad.woff2?36447812') }}" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="{{ asset('frontend/fonts/pbmit-induyst-icon/pbmit_induyst276a.woff2?024c340dade4b77d852613c2495e25fb') }}" crossorigin>
    
    <!-- CSS -->
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/google-fonts.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/fonts/pbmit-induyst-icon/pbmit_induyst.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/pbminfotech-base-icons.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/themify-icons.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/swiper.min.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/magnific-popup.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/aos.css') }}" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/shortcode.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/base.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/responsive.css') }}">
    @livewireStyles
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/custom-slider.css') }}">
    <link rel="stylesheet" href="{{ $frontendAsset('frontend/css/slide1-fix.css') }}">
    <noscript>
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
                background-image: url('{{ route('uploads.public', ['path' => $pageBanner->image]) }}') !important;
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

    <!-- JS (deferred for non-blocking page load) -->
    <script defer src="{{ $frontendAsset('frontend/js/jquery.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/popper.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/bootstrap.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/jquery.waypoints.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/jquery.appear.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/numinate.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/swiper.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/circle-progress.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/jquery.countdown.min.js') }}"></script> 
    <script defer src="{{ $frontendAsset('frontend/js/masonry.pkgd.min.js') }}"></script> 
    <script defer src="{{ $frontendAsset('frontend/js/aos.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/gsap.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/ScrollTrigger.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/SplitText.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/isotope.pkgd.min.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/theia-sticky-sidebar.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/gsap-animation.js') }}"></script>
    <script defer src="{{ $frontendAsset('frontend/js/scripts.js') }}"></script>

    @livewireScripts
    @stack('page-js')
</body>
</html>
