@props([
    'title' => 'Omkar – Industry & Factory HTML Template',
    'description' => 'Omkar Industries — Leading manufacturer and exporter of woodworking machinery, vertical & horizontal band saws, and sawmill equipment since 1977 in Ahmedabad, India.'
])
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
    <meta name="description" content="{{ $description }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/images/omkar-logo.png') }}">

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

    <!-- JS Bundle (Single deferred file for non-blocking page load) -->
    <script defer src="{{ $frontendAsset('frontend/js/bundle.min.js') }}"></script>

    @stack('page-js')
</body>
</html>
