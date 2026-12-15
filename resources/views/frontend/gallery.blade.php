<x-layouts.app title="Gallery - Omkar">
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
									@php $tabSlug = \Illuminate\Support\Str::slug($gallery->tab_name); @endphp
									@if(is_array($gallery->images) || is_object($gallery->images))
										@foreach($gallery->images as $image)
											<article
												class="pbmit-ele pbmit-portfolio-style-1 col-md-6 col-lg-4 {{ $tabSlug }}"
												@if($defaultSortby !== '*' && $defaultSortby !== $tabSlug) style="display: none;" @endif>
												<div class="pbminfotech-post-content">
													<div class="pbminfotech-post-warpper">
														<div class="pbmit-featured-img-wrapper">
															<div class="pbmit-featured-wrapper" style="background-color: #fff; border-radius: 10px;">
																<img src="{{ asset('storage/' . $image) }}" class="img-fluid"
																	alt="{{ $gallery->tab_name }}"
																	style="height: 300px; width: 100%; object-fit: contain;" loading="lazy" decoding="async">
															</div>
														</div>
														<a class="pbmit-link" style="border:1px solid #b7b3b37a; border-radius: 10px;"
															href="{{ asset('storage/' . $image) }}" data-fancybox="gallery" data-caption="{{ $gallery->tab_name }}" aria-label="View {{ $gallery->tab_name }} image"></a>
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
    <script defer src="{{ asset('frontend/js/fancybox.umd.js') }}"></script>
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

            function applyDefaultTabFilter() {
                var $activeLink = jQuery('.pbmit-sortable-list a.pbmit-selected');
                if ($activeLink.length && $activeLink.data('sortby') !== '*') {
                    var selector = '.' + $activeLink.data('sortby');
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

            initGalleryFancybox();
            if (document.readyState === 'loading') {
                document.addEventListener("DOMContentLoaded", initGalleryFancybox);
            }
            window.addEventListener('load', function() {
                initGalleryFancybox();
                setTimeout(applyDefaultTabFilter, 120);
            });
            jQuery(document).ready(function() {
                setTimeout(applyDefaultTabFilter, 150);
            });
        })();
    </script>
@endpush
</x-layouts.app>

