<x-layouts.app title="Machine & Factory Gallery | Omkar Industries" description="View photos of Omkar Industries manufacturing facilities, band saw machines, and exhibition showcases in Ahmedabad.">
@push('schema')
	@include('frontend.partials.breadcrumb-schema', ['items' => [
		['name' => 'Home', 'url' => route('frontend.home')],
		['name' => 'Gallery', 'url' => url()->current()],
	]])
@endpush
@push('page-css')
    <link rel="stylesheet" href="{{ asset('frontend/css/fancybox.css') }}" />
    <style>
        .pbmit-sortable-list-ul li a.pbmit-sortable-link {
            border: 1px solid #b7b3b37a;
            transition: all 0.3s ease;
        }
        .pbmit-sortable-list-ul li a.pbmit-sortable-link:hover {
            border-color: var(--pbmit-global-color);
            color: var(--pbmit-global-color);
        }
        .pbmit-sortable-list-ul li a.pbmit-sortable-link.pbmit-selected {
            border-color: var(--pbmit-global-color);
            color: var(--pbmit-white-color);
        }
        .pbmit-gallery-img-box {
            position: relative;
            background-color: #f4f6f9 !important;
            border-radius: 10px;
            height: 300px;
            overflow: hidden;
        }
        .gallery-lazy-loader {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(90deg, #f0f2f5 25%, #e4e7ec 50%, #f0f2f5 75%);
            background-size: 200% 100%;
            animation: galleryShimmer 1.4s infinite linear;
            z-index: 1;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .gallery-lazy-loader .spinner-border {
            width: 1.75rem;
            height: 1.75rem;
            color: var(--pbmit-global-color, #febd17);
            border-width: 0.2em;
        }
        .pbmit-gallery-img-box.is-loaded {
            background-color: #ffffff !important;
        }
        .pbmit-gallery-img-box.is-loaded .gallery-lazy-loader {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
        .gallery-lazy-img {
            position: relative;
            z-index: 2;
            opacity: 0;
            transition: opacity 0.35s ease;
        }
        .pbmit-gallery-img-box.is-loaded .gallery-lazy-img {
            opacity: 1;
        }
        .pbmit-portfolio-style-1 .pbmit-link {
            z-index: 10 !important;
            cursor: pointer;
        }
        @keyframes galleryShimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        @media (max-width: 767px) {
            section.pbmit-sortable-yes .pbmit-sortable-list {
                margin-bottom: 20px !important;
            }
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 8px !important;
                padding: 0 !important;
                margin: 0 auto !important;
                width: 100% !important;
            }
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul li,
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul li:first-child,
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul li:not(:first-child) {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                min-width: 0 !important;
                display: flex !important;
            }
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul li::before {
                display: none !important;
                content: none !important;
                margin: 0 !important;
            }
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul li a.pbmit-sortable-link,
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul li:first-child a.pbmit-sortable-link,
            section.pbmit-sortable-yes .pbmit-sortable-list .pbmit-sortable-list-ul li:not(:first-child) a.pbmit-sortable-link {
                width: 100% !important;
                min-width: 0 !important;
                max-width: none !important;
                margin: 0 !important;
                box-sizing: border-box !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                text-align: center !important;
                padding: 10px 8px !important;
                font-size: 13px !important;
                line-height: 1.25 !important;
                border-radius: 8px !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .pbmit-element-posts-wrapper {
                --bs-gutter-x: 10px;
                margin-left: -5px !important;
                margin-right: -5px !important;
            }
            .pbmit-element-posts-wrapper > article.pbmit-portfolio-style-1 {
                padding-left: 5px !important;
                padding-right: 5px !important;
                margin-bottom: 10px !important;
            }
            .pbmit-gallery-img-box {
                height: 140px !important;
                border-radius: 8px !important;
            }
            .pbmit-gallery-img-box img.gallery-lazy-img {
                height: 140px !important;
                object-fit: cover !important;
            }
            .pbmit-portfolio-style-1 .pbmit-link {
                border-radius: 8px !important;
            }
        }
    </style>
@endpush
	<div>
		<!-- Page Wrapper -->
		<div class="page-wrapper" id="page">

			<!-- Header Main Area -->
			<header class="site-header pbmit-header-style-1" id="masthead">
				@include('frontend.partials.header')
			</header>
			<!-- Header Main Area End Here -->

			<!-- Title Bar -->
			<div class="pbmit-title-bar-wrapper">
				<div class="container">
					<div class="pbmit-title-bar-content">
						<div class="pbmit-title-bar-content-inner">
							<div class="pbmit-tbar">
								<div class="pbmit-tbar-inner container">
									<h1 class="pbmit-tbar-title"> Gallery</h1>
								</div>
							</div>
							<div class="pbmit-breadcrumb">
								<div class="pbmit-breadcrumb-inner">
									<span>
										<a title="" href="{{ route('frontend.home') }}" class="home"><span>Home</span></a>
									</span>
									<span class="sep"></span>
									<span><span class="post-root post post-post current-item"> Gallery</span></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Title Bar End-->

			<!-- Page Content -->
			<div class="page-content">
				<!-- Portfolio Sortable Col 3 Start -->
				<section class="section-lg pbmit-sortable-yes pbmit-element-portfolio-style-1">
					<div class="container">
						<div class="pbmit-heading-subheading text-center">
							<h4 class="pbmit-subtitle">OUR GALLERY</h4>
							<h2 class="pbmit-title">Our Work & Facilities</h2>
							<div class="pbmit-heading-desc col-sm-8 col-md-6 mx-auto mb-4">
								Take a look at our manufacturing facilities, machinery, and successful projects delivered to our clients.
							</div>
						</div>
						@php
							$defaultGallery = $galleries ? $galleries->firstWhere('is_default', true) : null;
							$defaultSortby = $defaultGallery ? \Illuminate\Support\Str::slug($defaultGallery->tab_name) : '*';
						@endphp
						<div class="pbmit-sortable-list">
							<ul class="pbmit-sortable-list-ul">
								<li><a href="#" class="pbmit-sortable-link {{ $defaultSortby === '*' ? 'pbmit-selected' : '' }}" data-sortby="*">All</a></li>
								@if($galleries && $galleries->count() > 0)
									@foreach($galleries as $gallery)
										@php $tabSlug = \Illuminate\Support\Str::slug($gallery->tab_name); @endphp
										<li><a href="#" class="pbmit-sortable-link {{ $defaultSortby === $tabSlug ? 'pbmit-selected' : '' }}"
												data-sortby="{{ $tabSlug }}">{{ $gallery->tab_name }}</a>
										</li>
									@endforeach
								@endif
							</ul>
						</div>
						<div class="row pbmit-element-posts-wrapper">
							@if($galleries && $galleries->count() > 0)
								@foreach($galleries as $gallery)
									@php
										$tabSlug = \Illuminate\Support\Str::slug($gallery->tab_name);
										$isInitialVisible = ($defaultSortby === '*' || $defaultSortby === $tabSlug);
									@endphp
									@if(is_array($gallery->images) || is_object($gallery->images))
										@foreach($gallery->images as $image)
											<article
												class="pbmit-ele pbmit-portfolio-style-1 col-6 col-md-6 col-lg-4 {{ $tabSlug }}"
												@if(!$isInitialVisible) style="display: none;" @endif>
												<div class="pbminfotech-post-content">
													<div class="pbminfotech-post-warpper">
														<div class="pbmit-featured-img-wrapper">
															<div class="pbmit-featured-wrapper pbmit-gallery-img-box">
																<div class="gallery-lazy-loader">
																	<div class="spinner-border" role="status">
																		<span class="visually-hidden">Loading...</span>
																	</div>
																</div>
																<img
																	@if($isInitialVisible)
																		src="{{ \App\Support\MediaResolver::shortUrl($image) }}"
																	@else
																		src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
																		data-src="{{ \App\Support\MediaResolver::shortUrl($image) }}"
																	@endif
																	class="img-fluid gallery-lazy-img"
																	alt="{{ $gallery->tab_name }}"
																	style="height: 300px; width: 100%; object-fit: contain;"
																	loading="lazy" decoding="async">
															</div>
														</div>
														<a class="pbmit-link" style="border:1px solid #b7b3b37a; border-radius: 10px;"
															href="{{ \App\Support\MediaResolver::shortUrl($image) }}" data-fancybox="gallery" data-caption="{{ $gallery->tab_name }}" aria-label="View {{ $gallery->tab_name }} image"></a>
													</div>
												</div>
											</article>
										@endforeach
									@endif
								@endforeach
							@else
								<div class="col-12 text-center">
									<p>No gallery images found.</p>
								</div>
							@endif
						</div>
					</div>
				</section>
				<!-- Portfolio Sortable Col 3 End -->
			</div>
			<!-- Page Content End -->

			<!-- Footer -->
			<footer class="site-footer pbmit-bg-color-blackish">
				@include('frontend.partials.footer')
			</footer>
			<!-- Footer End -->

		</div>
		<!-- Page Wrapper End -->
	</div>
@push('page-js')
    <script src="{{ asset('frontend/js/fancybox.umd.js') }}"></script>
    <script>
        (function() {
            function initGalleryFancybox() {
                if (typeof Fancybox !== 'undefined') {
                    Fancybox.bind('[data-fancybox="gallery"]', {
                        Toolbar: {
                            display: {
                                left: ["infobar"],
                                middle: [
                                    "zoomIn",
                                    "zoomOut",
                                    "toggle1:1",
                                    "rotateCCW",
                                    "rotateCW",
                                ],
                                right: ["slideshow", "thumbs", "close"],
                            },
                        },
                    });
                }
            }

            function markBoxLoaded(img) {
                var box = img.closest('.pbmit-gallery-img-box');
                if (box) {
                    box.classList.add('is-loaded');
                }
            }

            function bindLazyImage(img) {
                if (img.dataset.lazyBound) return;
                img.dataset.lazyBound = '1';

                if (img.complete && img.naturalWidth > 0 && !img.getAttribute('data-src')) {
                    markBoxLoaded(img);
                    return;
                }

                img.addEventListener('load', function() {
                    if (!img.getAttribute('data-src')) {
                        markBoxLoaded(img);
                        if (window.jQuery) {
                            var $boxes = jQuery('.pbmit-element-posts-wrapper');
                            if ($boxes.data('isotope')) {
                                $boxes.isotope('layout');
                            }
                        }
                    }
                });
                img.addEventListener('error', function() {
                    markBoxLoaded(img);
                });
            }

            function loadTabImages(sortby) {
                var selector = (!sortby || sortby === '*') ? '.pbmit-ele img.gallery-lazy-img' : '.' + sortby + ' img.gallery-lazy-img';
                var imgs = document.querySelectorAll(selector);
                imgs.forEach(function(img) {
                    bindLazyImage(img);
                    var dataSrc = img.getAttribute('data-src');
                    if (dataSrc) {
                        img.removeAttribute('data-src');
                        img.setAttribute('src', dataSrc);
                    } else if (img.complete && img.naturalWidth > 0) {
                        markBoxLoaded(img);
                    }
                });
            }

            function applyDefaultTabFilter() {
                if (!window.jQuery) return;
                var $activeLink = jQuery('.pbmit-sortable-list a.pbmit-selected');
                var sortby = $activeLink.length ? $activeLink.data('sortby') : '*';
                loadTabImages(sortby);

                if ($activeLink.length && sortby !== '*') {
                    var selector = '.' + sortby;
                    var $boxes = jQuery('.pbmit-element-posts-wrapper');
                    if ($boxes.data('isotope')) {
                        $boxes.isotope({
                            filter: selector,
                            itemSelector: '.pbmit-ele',
                            animationEngine: 'best-available'
                        });
                    } else {
                        $activeLink.trigger('click');
                    }
                }
            }

            function initGalleryPage() {
                initGalleryFancybox();
                document.querySelectorAll('img.gallery-lazy-img').forEach(bindLazyImage);

                if (window.jQuery) {
                    jQuery('.pbmit-sortable-list').on('click', 'a.pbmit-sortable-link', function() {
                        var sortby = jQuery(this).data('sortby');
                        loadTabImages(sortby);
                    });
                    setTimeout(applyDefaultTabFilter, 120);
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initGalleryPage);
            } else {
                initGalleryPage();
            }
            window.addEventListener('load', function() {
                initGalleryFancybox();
                setTimeout(applyDefaultTabFilter, 120);
            });
        })();
    </script>
@endpush
</x-layouts.app>

