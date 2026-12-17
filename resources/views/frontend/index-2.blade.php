<x-layouts.app title="Omkar Industries | Band Saw & Sawmill Machinery" description="Omkar Industries manufactures vertical & horizontal band saws, portable sawmills, and woodworking machinery in Ahmedabad, India since 1977.">
	@php
		ob_start(function ($buffer) {
			$badApostrophe = "\xC3\xA2\xE2\x82\xAC\xE2\x84\xA2";

			return str_replace(
				["it{$badApostrophe}s", "Didn{$badApostrophe}t"],
				['it is', 'Did not'],
				$buffer
			);
		});
	@endphp
	<div>
		<!-- page wrapper -->
		<div class="page-wrapper" id="page">
		<h1 class="visually-hidden">Omkar Industries — Band Saw &amp; Sawmill Machinery Manufacturer in Ahmedabad</h1>

			<!-- Header Main Area -->
			<header class="site-header pbmit-header-style-1" id="masthead">
				@include('frontend.partials.header')

				<div class="pbmit-slider-area pbmit-slider-one pbmit-slider-two">
					<div class="swiper-slider" data-autoplay="true" data-autoplayspeed="3000" data-loop="true"
						data-dots="false" data-arrows="true" data-columns="1" data-margin="0" data-effect="fade">
						<div class="swiper-wrapper">
							<!-- Slide1 -->
							@php
								$s1MobileBg = $slider?->mobile_background_photo ?: $slider?->background_photo;
								$s1MobilePhoto = $slider?->mobile_photo ?: $slider?->photo;
								$s1PosterOnly = !$s1MobilePhoto && $s1MobileBg && empty($slider?->title) && empty($slider?->subtitle) && empty($slider?->description) && empty($slider?->mobile_content);
							@endphp
							<div class="swiper-slide" id="slide-1" data-swiper-autoplay="3000">
								<div class="pbmit-slider-item {{ $s1PosterOnly ? 'pbmit-poster-only' : '' }}">
									<div class="pbmit-slider-bg d-none d-lg-block"
										style="background-image: url({{ $slider?->background_photo ? \App\Support\MediaResolver::shortUrl($slider->background_photo) : '/images/slider1-01.jpg' }});">
									</div>
									<div class="pbmit-slider-bg pbmit-slider-bg-mobile d-block d-lg-none">
										@php $s1Img = ($s1MobileBg && \App\Support\MediaResolver::findFile($s1MobileBg)) ? \App\Support\MediaResolver::shortUrl($s1MobileBg) : (!$s1MobileBg ? '/images/slider1-01.jpg' : null); @endphp
										@if($s1Img)
											<img src="{{ $s1Img }}" alt="{{ $slider?->title ?: 'Slider' }}" class="pbmit-slider-bg-mobile-img" onerror="this.style.display='none'">
										@endif
									</div>
									<div class="container">
										<div class="pbmit-slider-content">
											@if($s1MobilePhoto)
												<div class="d-block d-lg-none text-center pbmit-slider-mobile-photo">
													<img src="{{ \App\Support\MediaResolver::shortUrl($s1MobilePhoto) }}"
														alt="{{ $slider?->title ?: 'Slider image' }}"
														decoding="async"
														class="img-fluid">
												</div>
											@endif
											@if(!empty($slider?->mobile_content))
												<div class="pbmit-slider-mobile-content d-block d-lg-none"
													style="{{ $slider?->description_color ? 'color: ' . $slider->description_color . ';' : '' }}">
													{!! nl2br(e($slider->mobile_content)) !!}
												</div>
											@endif
											<h5 class="pbmit-slider-subtitle transform-right transform-delay-1 {{ !empty($slider?->mobile_content) ? 'd-none d-lg-block' : '' }}"
												style="{{ $slider?->sub_title_color ? 'color: ' . $slider->sub_title_color . ';' : '' }}">
												{{ $slider?->subtitle ?: 'Forging the Future' }}
											</h5>
											<h2 class="pbmit-slider-title transform-right transform-delay-2 {{ !empty($slider?->mobile_content) ? 'd-none d-lg-block' : '' }}"
												style="{{ $slider?->main_title_color ? 'color: ' . $slider->main_title_color . ';' : '' }}">
												{!! $slider?->title ? nl2br(e($slider->title)) : 'Manufacturing <br>Your Vision' !!}
											</h2>
											<div class="d-lg-flex align-items-center justify-content-end">
												<div class="pbmit-slider-desc transform-center transform-delay-3 {{ !empty($slider?->mobile_content) ? 'd-none d-lg-block' : '' }}"
													style="{{ $slider?->description_color ? 'color: ' . $slider->description_color . ';' : '' }}">
													{!! $slider?->description ? nl2br(e($slider->description)) : 'Whether it is small-scale custom work or large-scale<br> production we build with purpose, power & precision.' !!}
												</div>
												<div class="pbmit-button ms-xl-5 ms-lg-3">
													<div class="transform-bottom transform-delay-4">
														<a href="{{ $slider?->btn_link ?: '/about-us' }}"
															class="pbmit-btn white mb-5">
															<span class="pbmit-button-content-wrapper">
																<span class="pbmit-button-icon">
																	<i
																		class="pbmit-induyst-icon pbmit-induyst-icon-next"></i>
																</span>
																<span
																	class="pbmit-button-text">{{ $slider?->btn_title ?: 'Discover More' }}</span>
															</span>
														</a>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- Slide2 -->
							@php
								$slideTwoWords = preg_split('/\s+/', trim($sliderTwo?->title ?: 'Engineering the Future'));
								$slideTwoFirstWord = array_shift($slideTwoWords) ?: 'Engineering';
								$slideTwoLastWord = count($slideTwoWords) ? array_pop($slideTwoWords) : '';
								$slideTwoMiddleWords = implode(' ', $slideTwoWords);
								$s2MobileBg = $sliderTwo?->mobile_background_photo ?: $sliderTwo?->background_photo;
								$s2MobilePhoto = $sliderTwo?->mobile_photo ?: $sliderTwo?->photo;
							@endphp
							<div class="swiper-slide" id="slide-2">
								<div class="pbmit-slider-item">
									<div class="pbmit-slider-bg d-none d-lg-block"
										style="background-image: url({{ $sliderTwo?->background_photo ? \App\Support\MediaResolver::shortUrl($sliderTwo->background_photo) : '/images/slider2-01.jpg' }});">
									</div>
									<div class="pbmit-slider-bg pbmit-slider-bg-mobile d-block d-lg-none">
										@php $s2Img = ($s2MobileBg && \App\Support\MediaResolver::findFile($s2MobileBg)) ? \App\Support\MediaResolver::shortUrl($s2MobileBg) : (!$s2MobileBg ? '/images/slider2-01.jpg' : null); @endphp
										@if($s2Img)
											<img src="{{ $s2Img }}" alt="{{ $sliderTwo?->title ?: 'Slider' }}" class="pbmit-slider-bg-mobile-img" onerror="this.style.display='none'">
										@endif
									</div>
									<div class="container">
										<div class="row">
											<div class="col-md-8 col-1">
												<div class="pbmit-slider-content">
													@if($s2MobilePhoto)
														<div class="d-block d-lg-none text-center pbmit-slider-mobile-photo">
															<img src="{{ \App\Support\MediaResolver::shortUrl($s2MobilePhoto) }}"
																alt="{{ $sliderTwo?->title ?: 'Slider image' }}"
																loading="lazy" decoding="async"
																class="img-fluid">
														</div>
													@endif
													@if(!empty($sliderTwo?->mobile_content))
														<div class="pbmit-slider-mobile-content d-block d-lg-none"
															style="{{ $sliderTwo?->description_color ? 'color: ' . $sliderTwo->description_color . ';' : '' }}">
															{!! nl2br(e($sliderTwo->mobile_content)) !!}
														</div>
													@endif
													<h5 class="pbmit-slider-subtitle transform-right-1 transform-delay-1 {{ !empty($sliderTwo?->mobile_content) ? 'd-none d-lg-block' : '' }}"
														style="{{ $sliderTwo?->sub_title_color ? 'color: ' . $sliderTwo->sub_title_color . ';' : '' }}">
														<span>{{ $sliderTwo?->subtitle ?: 'Forging the Future' }}</span>
													</h5>
													<h2 class="pbmit-slider-title transform-left transform-delay-2 {{ !empty($sliderTwo?->mobile_content) ? 'd-none d-lg-block' : '' }}"
														style="{{ $sliderTwo?->main_title_color ? 'color: ' . $sliderTwo->main_title_color . ';' : '' }}">
														<span class="first">{{ $slideTwoFirstWord }}</span>
														<span class="second">{{ $slideTwoMiddleWords }}
															<span
																class="pbmit-global-color">{{ $slideTwoLastWord }}</span>
														</span>
													</h2>
													<p class="pbmit-slider-desc {{ !empty($sliderTwo?->mobile_content) ? 'd-none d-lg-block' : '' }}"
														style="{{ $sliderTwo?->description_color ? 'color: ' . $sliderTwo->description_color . ';' : '' }}">
														<span>{!! $sliderTwo?->description ? nl2br(e($sliderTwo->description)) : 'Whether it is small-scale custom work or large scale production <br> we build with purpose, power and precision.' !!}</span>
													</p>
													<div class="pbmit-button d-flex align-items-center">
														<div class="transform-bottom transform-delay-4">
															<a href="{{ $sliderTwo?->btn_link ?: '/about-us' }}"
																class="pbmit-btn white"
																aria-label="{{ ($sliderTwo?->btn_title ?: 'Discover More') . ' - ' . ($sliderTwo?->title ?: 'Omkar Industries') }}">
																<span class="pbmit-button-content-wrapper">
																	<span class="pbmit-button-icon">
																		<i
																			class="pbmit-induyst-icon pbmit-induyst-icon-next"></i>
																	</span>
																	<span
																		class="pbmit-button-text">{{ $sliderTwo?->btn_title ?: 'Discover More' }}</span>
																</span>
																<span class="visually-hidden"> {{ $sliderTwo?->title ?: 'about Omkar Industries' }}</span>
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- Slide3 -->
							@php
								$slideThreeWords = preg_split('/\s+/', trim($sliderThree?->title ?: 'Constructing the Industry'));
								$slideThreeFirstWord = array_shift($slideThreeWords) ?: 'Constructing';
								$slideThreeLastWord = count($slideThreeWords) ? array_pop($slideThreeWords) : '';
								$slideThreeMiddleWords = implode(' ', $slideThreeWords);
								$s3MobileBg = $sliderThree?->mobile_background_photo ?: $sliderThree?->background_photo;
								$s3MobilePhoto = $sliderThree?->mobile_photo ?: $sliderThree?->photo;
							@endphp
							<div class="swiper-slide" id="slide-3">
								<div class="pbmit-slider-item">
									<div class="pbmit-slider-bg d-none d-lg-block"
										style="background-image: url({{ $sliderThree?->background_photo ? \App\Support\MediaResolver::shortUrl($sliderThree->background_photo) : '/images/slider2-03.jpg' }});">
									</div>
									<div class="pbmit-slider-bg pbmit-slider-bg-mobile d-block d-lg-none">
										@php $s3Img = ($s3MobileBg && \App\Support\MediaResolver::findFile($s3MobileBg)) ? \App\Support\MediaResolver::shortUrl($s3MobileBg) : (!$s3MobileBg ? '/images/slider2-03.jpg' : null); @endphp
										@if($s3Img)
											<img src="{{ $s3Img }}" alt="{{ $sliderThree?->title ?: 'Slider' }}" class="pbmit-slider-bg-mobile-img" onerror="this.style.display='none'">
										@endif
									</div>
									@if($sliderThree?->photo)
										<img src="{{ \App\Support\MediaResolver::shortUrl($sliderThree->photo) }}"
											alt="{{ $sliderThree->title ?: 'Slider image' }}"
											loading="lazy" decoding="async"
											class="d-none d-lg-block position-absolute"
											style="right: 3%; top: 50%; transform: translateY(-50%); width: 32%; height: 68%; object-fit: contain; object-position: center; background: transparent; z-index: 1; pointer-events: none;">
									@endif
									<div class="container position-relative" style="z-index: 2;">
										<div class="row">
											<div class="col-md-9 col-lg-8 col-1">
												<div class="pbmit-slider-content">
													@if($s3MobilePhoto)
														<div class="d-block d-lg-none text-center pbmit-slider-mobile-photo">
															<img src="{{ \App\Support\MediaResolver::shortUrl($s3MobilePhoto) }}"
																alt="{{ $sliderThree?->title ?: 'Slider image' }}"
																loading="lazy" decoding="async"
																class="img-fluid">
														</div>
													@endif
													@if(!empty($sliderThree?->mobile_content))
														<div class="pbmit-slider-mobile-content d-block d-lg-none"
															style="{{ $sliderThree?->description_color ? 'color: ' . $sliderThree->description_color . ';' : '' }}">
															{!! nl2br(e($sliderThree->mobile_content)) !!}
														</div>
													@endif
													<h5 class="pbmit-slider-subtitle transform-right-1 transform-delay-1 {{ !empty($sliderThree?->mobile_content) ? 'd-none d-lg-block' : '' }}"
														style="{{ $sliderThree?->sub_title_color ? 'color: ' . $sliderThree->sub_title_color . ';' : '' }}">
														<span>{{ $sliderThree?->subtitle ?: 'Built for the Future' }}</span>
													</h5>
													<h2 class="pbmit-slider-title transform-left transform-delay-2 {{ !empty($sliderThree?->mobile_content) ? 'd-none d-lg-block' : '' }}"
														style="{{ $sliderThree?->main_title_color ? 'color: ' . $sliderThree->main_title_color . ';' : '' }}">
														<span class="first">{{ $slideThreeFirstWord }}</span>
														<span class="second">{{ $slideThreeMiddleWords }}
															<span
																class="pbmit-global-color">{{ $slideThreeLastWord }}</span>
														</span>
													</h2>
													<p class="pbmit-slider-desc {{ !empty($sliderThree?->mobile_content) ? 'd-none d-lg-block' : '' }}"
														style="{{ $sliderThree?->description_color ? 'color: ' . $sliderThree->description_color . ';' : '' }}">
														<span>{!! $sliderThree?->description ? nl2br(e($sliderThree->description)) : 'Whether it is tailored fabrication or high-volume production <br> we build with purpose, power and precision.' !!}</span>
													</p>
													<div class="pbmit-button d-flex align-items-center">
														<div class="transform-bottom transform-delay-4">
															<a href="{{ $sliderThree?->btn_link ?: '/about-us' }}"
																class="pbmit-btn white"
																aria-label="{{ ($sliderThree?->btn_title ?: 'Discover More') . ' - ' . ($sliderThree?->title ?: 'Omkar Industries') }}">
																<span class="pbmit-button-content-wrapper">
																	<span class="pbmit-button-icon">
																		<i
																			class="pbmit-induyst-icon pbmit-induyst-icon-next"></i>
																	</span>
																	<span
																		class="pbmit-button-text">{{ $sliderThree?->btn_title ?: 'Discover More' }}</span>
																</span>
																<span class="visually-hidden"> {{ $sliderThree?->title ?: 'about Omkar Industries' }}</span>
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>

							{{-- Slide 4 onwards - Layout 2 and Layout 3 repeat --}}
							@foreach($extraSliders as $key => $item)
								@php
									$slideNo = $key + 4;
									$isLayoutThree = $key % 2 == 1;

									$words = preg_split('/\s+/', trim($item?->title ?: 'Engineering the Future'));
									$firstWord = array_shift($words) ?: 'Engineering';
									$lastWord = count($words) ? array_pop($words) : '';
									$middleWords = implode(' ', $words);
									$extraMobileBg = $item?->mobile_background_photo ?: $item?->background_photo;
									$extraMobilePhoto = $item?->mobile_photo ?: $item?->photo;
								@endphp

								<div class="swiper-slide" id="slide-{{ $slideNo }}">
									@php
										$extraPosterOnly = !$extraMobilePhoto && $extraMobileBg && empty($item->title) && empty($item->subtitle) && empty($item->description) && empty($item->mobile_content) && empty($item->btn_title);
									@endphp
									<div class="pbmit-slider-item {{ $extraPosterOnly ? 'pbmit-poster-only' : '' }}">
										<div class="pbmit-slider-bg d-none d-lg-block"
											style="background-image: url({{ $item?->background_photo ? \App\Support\MediaResolver::shortUrl($item->background_photo) : '/images/slider2-01.jpg' }});">
										</div>
										<div class="pbmit-slider-bg pbmit-slider-bg-mobile d-block d-lg-none">
											@php $extraImg = ($extraMobileBg && \App\Support\MediaResolver::findFile($extraMobileBg)) ? \App\Support\MediaResolver::shortUrl($extraMobileBg) : (!$extraMobileBg ? '/images/slider2-01.jpg' : null); @endphp
											@if($extraImg)
												<img src="{{ $extraImg }}" alt="{{ $item->title ?: 'Slider' }}" class="pbmit-slider-bg-mobile-img" onerror="this.style.display='none'">
											@endif
										</div>

										@if($isLayoutThree && $item?->photo)
											<img src="{{ \App\Support\MediaResolver::shortUrl($item->photo) }}"
												alt="{{ $item->title ?: 'Slider image' }}"
												loading="lazy" decoding="async"
												class="d-none d-lg-block position-absolute"
												style="right: 3%; top: 50%; transform: translateY(-50%); width: 32%; height: 68%; object-fit: contain; object-position: center; background: transparent; z-index: 1; pointer-events: none;">
										@endif

										<div class="container position-relative" style="z-index: 2;">
											<div class="row">
												<div
													class="{{ $isLayoutThree ? 'col-md-9 col-lg-8 col-1' : 'col-md-8 col-1' }}">
													<div class="pbmit-slider-content">
														@if($extraMobilePhoto)
															<div class="d-block d-lg-none text-center pbmit-slider-mobile-photo">
																<img src="{{ \App\Support\MediaResolver::shortUrl($extraMobilePhoto) }}"
																	alt="{{ $item?->title ?: 'Slider image' }}" class="img-fluid"
																	loading="lazy" decoding="async">
															</div>
														@endif
														@if(!empty($item?->mobile_content))
															<div class="pbmit-slider-mobile-content d-block d-lg-none"
																style="{{ $item?->description_color ? 'color: ' . $item->description_color . ';' : '' }}">
																{!! nl2br(e($item->mobile_content)) !!}
															</div>
														@endif

														{{-- Subtitle --}}
														@if(!empty($item?->subtitle))
															<h5 class="pbmit-slider-subtitle transform-right-1 transform-delay-1 {{ !empty($item?->mobile_content) ? 'd-none d-lg-block' : '' }}"
																style="{{ $item?->sub_title_color ? 'color: ' . $item->sub_title_color . ';' : '' }}">
																<span>{{ $item->subtitle }}</span>
															</h5>
														@endif

														{{-- Title --}}
														@if(!empty($item?->title))
															<h2 class="pbmit-slider-title transform-left transform-delay-2 {{ !empty($item?->mobile_content) ? 'd-none d-lg-block' : '' }}"
																style="{{ $item?->main_title_color ? 'color: ' . $item->main_title_color . ';' : '' }}">
																<span class="first">{{ $firstWord }}</span>
																<span class="second">
																	{{ $middleWords }}
																	@if($lastWord)
																		<span class="pbmit-global-color">{{ $lastWord }}</span>
																	@endif
																</span>
															</h2>
														@endif

														{{-- Description --}}
														@if(!empty($item?->description))
															<p class="pbmit-slider-desc {{ !empty($item?->mobile_content) ? 'd-none d-lg-block' : '' }}"
																style="{{ $item?->description_color ? 'color: ' . $item->description_color . ';' : '' }}">
																<span>{!! nl2br(e($item->description)) !!}</span>
															</p>
														@endif

														{{-- Button --}}
														@if(!empty($item?->btn_title))
															<div class="pbmit-button d-flex align-items-center">
																<div class="transform-bottom transform-delay-4">
																	<a href="{{ $item?->btn_link ?: '#' }}"
																		class="pbmit-btn white">
																		<span class="pbmit-button-content-wrapper">
																			<span class="pbmit-button-icon">
																				<i
																					class="pbmit-induyst-icon pbmit-induyst-icon-next"></i>
																			</span>
																			<span class="pbmit-button-text">
																				{{ $item->btn_title }}
																			</span>
																		</span>
																	</a>
																</div>
															</div>
														@endif

													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							@endforeach
						</div>
					</div>
				</div>
			</header>
			<!-- Header Main Area End Here -->

			<!-- page content -->
			<div class="page-content">

				<!-- Service Start -->
				<section class="section-xxl fade-section">
					<div class="container">
						<div class="d-md-flex justify-content-between">
							<div class="pbmit-heading-subheading">
								<h4 class="pbmit-subtitle">Our Services</h4>
								<h2 class="pbmit-title">We create personalized <br class="d-inline"> manufacturing plans
								</h2>
							</div>

						</div>
						<div class="row">
							@php
								$gridSetting = \App\Models\GeneralSetting::first()->product_grid_columns ?? 3;
								$gridClass = $gridSetting == 2 ? 'col-md-6 col-lg-6' : ($gridSetting == 4 ? 'col-md-6 col-lg-3' : 'col-md-6 col-lg-4');
							@endphp
							@foreach($products as $product)
								@php
									$isParent = \App\Models\Product::where('parent_id', $product->id)->exists();
									$productUrl = route('product-details', ['slug' => $product->slug]);
								@endphp
								<div class="{{ $gridClass }} mb-3">
									<article class="pbmit-service-style-1">
										<div class="pbminfotech-post-item">
											<div class="pbmit-box-content-wrap">
												<div class="pbmit-image-wrap">
													<div class="pbmit-featured-img-wrapper">
														<div class="pbmit-featured-wrapper">
															@php $defaultSettings = \App\Models\GeneralSetting::first(); @endphp
															<img src="{{ ($product->image && file_exists(public_path('storage/' . $product->image))) ? \App\Support\MediaResolver::shortUrl($product->image) : ($defaultSettings && $defaultSettings->default_product_image ? \App\Support\MediaResolver::shortUrl($defaultSettings->default_product_image) : '/images/service-01.jpg') }}"
																class="img-fluid w-100"
																style="aspect-ratio: 770/520; object-fit: contain; background-color: #ffffff;"
																alt="{{ $product->title }}" loading="lazy" decoding="async">
														</div>
													</div>
													<a class="pbmit-link" href="{{ $productUrl }}" aria-label="View {{ $product->title }}"></a>
												</div>
												<div class="pbmit-service-content-wrap">
													<h3 class="pbmit-service-title">
														<a href="{{ $productUrl }}">{{ $product->title }}</a>
													</h3>
													<div class="pbmit-service-description">
														<p>{!! \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($product->short_description ?? $product->content ?? 'Discover our premium quality product designed for excellence and reliability.')), 85) !!}
														</p>
													</div>
													<div class="pbmit-service-btn-wrapper">
														<div class="pbmit-service-btn">
															<a class="pbmit-button-inner" href="{{ $productUrl }}">
																<span class="pbmit-button-text">View More</span>
																<i class="pbmit-base-icon-right-arrow"></i>
															</a>
														</div>
													</div>
													<a class="pbmit-link" href="{{ $productUrl }}" aria-label="View {{ $product->title }}"></a>
												</div>
											</div>
										</div>
									</article>
								</div>
							@endforeach
						</div>

						@include('frontend.partials.india-presence-banner')

						<div class="pbmit-bottom-text text-center mt-3 pt-md-2 mb-3">
							Latest solutions, and decades of experience. &nbsp; <a
								href="{{ url('our-product/other-product-page') }}"><u>Explore Other Products</u></a>
						</div>


					</div>
				</section>
				<!-- Service End -->

				<!-- About Start -->
				<section class="about-section-one pbmit-bg-color-blackish" data-aos="fade-up" data-aos-duration="800">
					<div class="container-fluid p-0">
						<div class="row g-0">
							<div class="col-md-4">
								<div class="about-one-left-bg" @if(isset($aboutUs) && $aboutUs->photo)
								style="background-image: url('{{ \App\Support\MediaResolver::shortUrl($aboutUs->photo) }}');" @endif>
								</div>
							</div>
							<div class="col-md-8">
								<div class="about-one-right-box">
									<div class="row align-items-center">
										<div class="col-md-7 left-col">
											<div class="pe-3">
												<div class="pbmit-heading-subheading">
													<h4 class="pbmit-subtitle">
														{{ $aboutUs->subtitle ?? 'Why Choose us' }}
													</h4>
													<h2 class="pbmit-title">
														{{ $aboutUs->title ?? 'We are leader In Industrial market since 1995' }}
													</h2>
													<div class="pbmit-heading-desc">
														{!! $aboutUs->description ?? 'Induyst a full-service manufacturing company with 15 years of experience serving industries such as automotive.' !!}
													</div>
												</div>

											</div>
										</div>
										<div class="col-md-5 right-col">
											<div class="ihbox-style-area">
												<div class="row pbminfotech-gap-40px g-0">
													<article class="pbmit-miconheading-style-1 col-md-12">
														<div class="pbmit-ihbox-style-1">
															<div class="pbmit-ihbox-box">
																<div class="pbmit-ihbox-icon">
																	<div
																		class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
																		<svg xmlns="http://www.w3.org/2000/svg"
																			data-name="Layer 1" viewBox="0 0 512 512">
																			<path
																				d="M96.81,372.885a46.429,46.429,0,0,0-46.38,46.37A45.537,45.537,0,0,0,51,426.5a46.372,46.372,0,0,0,91.61,0,45.537,45.537,0,0,0,.57-7.24A46.421,46.421,0,0,0,96.81,372.885Zm0,57.49a11.115,11.115,0,1,1,11.11-11.12A11.135,11.135,0,0,1,96.81,430.375Zm142.01-27.61a31.435,31.435,0,1,0,31.44,31.43A31.466,31.466,0,0,0,238.82,402.765Zm0,37.47a6.035,6.035,0,1,1,6.04-6.04A6.047,6.047,0,0,1,238.82,440.235ZM505,412.205H491.616V326.311a16.289,16.289,0,0,0-16.271-16.271H386.2a16.289,16.289,0,0,0-16.271,16.271v85.894H356.09V194.7a7,7,0,0,0-7-7H328.82V53.365a7,7,0,0,0-7-7h-27.3a7,7,0,0,0-7,7v152.57q-8.13-14.085-16.26-28.18l-10.95-18.96c-15.37-26.61-41.82-41.88-72.57-41.88H63.9a7,7,0,0,0-7,7v27.27a7,7,0,0,0,7,7H76.17v142.33H58.65a41.277,41.277,0,0,0-37.52,23.13L4.49,356.675A40.6,40.6,0,0,0,0,375.575v52.33a7,7,0,0,0,7.01,7H38.49a59.819,59.819,0,0,1-2.04-14c-.01-.55-.02-1.1-.02-1.65a60.375,60.375,0,0,1,120.75,0c0,.55-.01,1.1-.02,1.65a59.819,59.819,0,0,1-2.04,14h38.27c-.01-.24-.01-.47-.01-.71a45.44,45.44,0,0,1,90.88,0c0,.24,0,.47-.01.71h3.27v7.82a7.01,7.01,0,0,0,7,7.01h27.3a5.374,5.374,0,0,0,.7-.04h.02a5.374,5.374,0,0,0,.7.04H505a7.01,7.01,0,0,0,7-7.01v-23.52A7,7,0,0,0,505,412.205Zm-78.1-88.161h7.739V337.2H426.9Zm-42.973,2.267a2.3,2.3,0,0,1,2.268-2.267h26.7V344.2a7,7,0,0,0,7,7h21.742a7,7,0,0,0,7-7V324.044h26.7a2.3,2.3,0,0,1,2.268,2.267v85.894H383.928Zm-280.488-25.8v-5.07h96.8v34.92H190.66A26.768,26.768,0,0,1,170.68,322l-8.76-8.9a40.634,40.634,0,0,0-29.96-12.58H103.44Zm184.08-15.71-4.48-4.08-55.83-50.87h0l4.578-4.584a7,7,0,0,0-9.91-9.895l-19.5,19.531a7,7,0,1,0,9.909,9.895l5.023-5.03,0,0,70.21,63.97v26.62H214.246v-34.92h.021c4.617,0,8.373-3.14,8.373-7v-13.5c0-11.31-11-20.52-24.521-20.52H103.44V151.185a7,7,0,0,1,7-7h61.54c30.74,0,57.2,15.26,72.59,41.88l42.95,74.42Zm-184.08-16.38h94.679c4.282,0,7.763,2.93,7.763,6.52v6.49H103.44Zm211.38,167.3h-13.3V60.365h13.3Zm183.17,0H328.82V201.705h13.27v217.5a7,7,0,0,0,7,7h148.9Z">
																			</path>
																		</svg>
																	</div>
																</div>
																<div class="pbmit-ihbox-contents">
																	<h2 class="pbmit-element-title">
																		We are certified company
																	</h2>
																</div>
															</div>
														</div>
													</article>
													<article class="pbmit-miconheading-style-1 col-md-12">
														<div class="pbmit-ihbox-style-1">
															<div class="pbmit-ihbox-box">
																<div class="pbmit-ihbox-icon">
																	<div
																		class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
																		<svg id="pbmit_44" viewBox="0 0 512 512"
																			xmlns="http://www.w3.org/2000/svg"
																			data-name="Layer 1">
																			<path
																				d="m490.9 465.985h-52.67a11.985 11.985 0 0 0 11.34-11.87v-33.57h-178.67v33.57a11.886 11.886 0 0 0 11.88 11.87h-201.025a5.025 5.025 0 0 0 -.54-.08 20.92 20.92 0 0 1 -18.81-20.64v-52.55h194.495v-14.01h-194.495v-168.94h268.87v12.7h14v-79.26a34.752 34.752 0 0 0 -34.72-34.72h-49.607v-20.894a7 7 0 0 0 -7-7h-114.21a7 7 0 0 0 -7 7v20.894h-49.6a34.761 34.761 0 0 0 -34.73 34.72v302.06a34.514 34.514 0 0 0 6.98 20.72h-34.283a7.008 7.008 0 0 0 -7 7v25.015a7.008 7.008 0 0 0 7 7h469.795a7 7 0 0 0 7-7v-25.01a7 7 0 0 0 -7-7.005zm-344.16-371.392h100.2v13.892h-100.2zm-63.6 27.892h227.42a20.75 20.75 0 0 1 20.72 20.72v52.56h-268.875v-52.56a20.752 20.752 0 0 1 20.73-20.72zm400.76 368.5h-455.795v-10.985h455.795zm-286.95-262.26a6.984 6.984 0 0 0 -5.2 2.31c-23.21 25.73-37.08 49.35-41.23 70.19-3.65 18.34.56 34.45 11.84 45.35 9.16 8.84 21.76 13.26 34.38 13.26 12.66 0 25.33-4.45 34.53-13.34 11.31-10.93 15.55-27.04 11.95-45.36-4.1-20.84-17.92-44.43-41.08-70.1a6.978 6.978 0 0 0 -5.195-2.31zm24.59 107.7c-12.73 12.3-36.76 12.34-49.45.08-7.85-7.59-10.56-18.84-7.83-32.54 3.29-16.55 14.55-36.37 32.69-57.62 18.07 21.19 29.28 40.96 32.53 57.49 2.685 13.7-.055 24.97-7.945 32.59zm201.33-136.95a7 7 0 0 1 7 7v15.99h-70.24v-15.99a7 7 0 0 1 7-7zm-140.09 36.99h154.91a11.894 11.894 0 0 1 11.88 11.88v33.555h-178.67v-33.56a11.894 11.894 0 0 1 11.875-11.875zm-11.88 170.08h178.67v-110.63h-178.67zm55.59-51c2.91-14.6 12.54-31.05 28.62-48.88a7.008 7.008 0 0 1 10.4 0c16.04 17.79 25.64 34.22 28.51 48.82 2.6 13.26-.52 24.95-8.78 32.94a37.217 37.217 0 0 1 -50.04.05c-8.255-7.97-11.355-19.67-8.715-32.93zm18.44 22.86c-8.63-8.34-8.68-27.35 15.38-56.35 23.97 28.92 23.86 47.93 15.2 56.3-7.885 7.61-22.745 7.63-30.585.05zm-188.945-314.43a7 7 0 0 1 7-7h25.17v-35.46a14.515 14.515 0 0 1 14.48-14.51h200.81v167.21h14.74a7.005 7.005 0 0 1 0 14.01h-46.88a7.005 7.005 0 1 1 0-14.01h14.74v-142.81a7.01 7.01 0 0 0 -7.01-7h-163.235a10.245 10.245 0 0 0 -10.24 10.23v22.34h25.15a7.005 7.005 0 0 1 0 14.01h-67.72a7 7 0 0 1 -7.005-7.01z">
																			</path>
																		</svg>
																	</div>
																</div>
																<div class="pbmit-ihbox-contents">
																	<h2 class="pbmit-element-title">
																		We are bring quality services
																	</h2>
																</div>
															</div>
														</div>
													</article>
													<article class="pbmit-miconheading-style-1 col-md-12">
														<div class="pbmit-ihbox-style-1">
															<div class="pbmit-ihbox-box">
																<div class="pbmit-ihbox-icon">
																	<div
																		class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
																		<svg enable-background="new 0 0 55 55"
																			viewBox="0 0 55 55"
																			xmlns="http://www.w3.org/2000/svg">
																			<g>
																				<path
																					d="m50.1535187 15.3581104c-.0425873-1.063612-1.0159912-1.8154945-2.0300293-1.6500244l-5.1600342.8500366c-.4799805.0799561-.8898926.3399658-1.1599121.7399902-.5857964.8461208-.1541595 1.6173592-.1000977 2.1900024l-.9099121.1099854-5.5400391-3.5299683c-1.8699951-1.1900024-4.0899677-1.6000366-6.2500019-1.1500244-.1799316.039978-.3599854.0800171-.5400391.1099854-.9399414-.539978-2.369873-1.1099854-4.25-1.0700073-2.4399414.0300293-5.869873 2.3500366-8.3199463 4.2800293-.5699463.4500122-1.1800537.8099976-1.8299561 1.0800171.0319271-.3720016.4497204-1.1984882-.1401367-2.0200195-.2698975-.3900146-.6999512-.6600342-1.1699219-.7299805l-5.0800781-.7600098c-.9516315-.1417561-1.8925376.5292797-2 1.5599976l-1.5898436 15.8699951c-.0900877.8999653.5100098 1.7099628 1.3898926 1.8900166l3.4699707.6999512c1.0235157.1860924 1.8784285-.4827881 2.0600586-1.3699951l.25-1.2199726.9499512-.1000366c.5786572-.0642395.9400043.0959702 1.0581055.1236572-1.3723965 1.7984715-.0096512 4.4487133 2.342041 4.2349262.0768681 1.4604874 1.3132629 2.6311493 2.887207 2.4882813.0795975 1.5123596 1.3820286 2.6315002 2.8745117 2.5013428.1046791 1.526577 1.4021168 2.5891304 2.8439941 2.4838867 1.2731323-.0940132 1.830862-.9668274 1.9309082-1.0482788.259222.1678619 1.0155239 1.1220093 2.4470215 1.1220093 1.5514278 0 2.8250198-1.1517181 3.0102539-2.6536865 1.9364796.8247032 3.9599476-.4703064 4.2022724-2.3971558 1.898159.8106728 3.9495773-.4358368 4.1986084-2.3918457 2.498333 1.0784531 5.0896378-1.4695778 3.9570313-4.0214252.1840553-.0278301.3814163-.0554371.578125-.1016846.1786385.5735874.0802116 1.5035267.9599609 2.0900288.4319229.2680435.9194412.3345566 1.3300781.2399902l2.7199707-.5900269c.8399658-.1799927 1.4199219-.9299927 1.3798828-1.7899799zm-35.5448017 18.3845234c-.4824219-.4160156-.5366211-1.1464844-.121582-1.6289063l.6567383-.7539082c.2011719-.2338867.4819336-.3754883.7895508-.3984375 1.0312576-.0666904 1.622797 1.1248455.9667969 1.8972187-.08741.1007195-.7495193.8636589-.6621094.7629395-.4160157.4833985-1.1469728.5366212-1.6293946.1210938zm2.4892578 1.6982422c-.0442467-.6059875.3513832-.8985558.4146729-.9985962.9066219-1.0467453.5689201-.6570053 1.30896-1.5116577.4169922-.4824219 1.1474609-.5361328 1.6298828-.1201172.476059.4094696.5413189 1.1270332.1293945 1.6159058l-1.4541016 1.6829224c-.0004883 0-.0004883.0004883-.0004883.0004883-.0002441.0003662-.0004883.0007324-.0007324.0010986-.6771756.7841606-1.952013.3429832-2.0275879-.670044zm4.125 3.5551758c-1.0467072.061367-1.620512-1.1367683-.9626465-1.9041138.087307-.1008148 1.5389767-1.7770348 1.4484863-1.6725464.0870228-.101059 1.1011829-1.2787933 1.0141602-1.1777344.6713352-.7805099 1.9518623-.349369 2.027832.6689453.020752.2774658-.0700684.5410156-.2329102.762146l-2.5166016 2.9146118v.0004883c-.0114746.0133057-.0187988.0289307-.0299072.0424194-.197998.209839-.458374.3441773-.748413.3657838zm1.637207 1.4111328c-.0216064-.2896729.0727539-.5668945.2508545-.7936401.7163219-.7984009 2.6492767-3.0787621 3.4351807-3.9944458.4130764-.4790878 1.142046-.5427742 1.6298828-.1201172.4829102.4155273.5371094 1.1469727.121582 1.6289063l-3.409668 3.9482422c-.6731529.7821845-1.9519882.3476867-2.027832-.6689454zm4.7290039.7719727-.4685059-.3927002 1.9902344-2.3044434.6838379.5769043c.1848145.236145.2976074.5213623.3222656.8277588.1146718 1.3993339-1.5302581 2.1296997-2.527832 1.2924805zm12.6035175-7.1967774c-10.8812847-9.278183.1281815.1001549-7.6157227-6.4785175-.315918-.2680664-.7895527-.2280273-1.0571308.0883789s-.2280273.7895508.0883789 1.0571289c8.8823566 7.5539646 5.9149952 5.0312443 6.5375996 5.5614643.5099831.5856819.4981766 1.4287033.0112305 1.9985962-.5483398.6430664-1.5180664.7211914-2.1645508.1689453-11.0197411-9.3404732-1.2310295-1.048008-7.9917011-6.7622089-.3164063-.2666016-.7895508-.2255859-1.0566406.0908203-.288435.3422394-.1624641.8439178.090332 1.0576172l6.901125 5.838686c.5286255.5926132.5060921 1.4357147.0202637 2.0045776-.5209961.6123047-1.5375977.6982422-2.1645527.1733398-.3078918-.2650032-1.6885815-1.4598198-1.8415527-1.59375.738308-2.3065376-1.747036-4.334095-3.8671875-3.0934448-.6011734-1.66745-2.5201283-2.2103291-3.9069824-1.3262329-.5689011-1.5469303-2.2843266-2.1249027-3.6396484-1.4684467-.5849323-1.8183861-2.7997255-2.4262867-4.2327881-1.201416-1.2993298-.7258282-2.4529095-.3970547-2.739624-.3998413l1.0599365-5.2699585 1.1400146-5.4100342c1.0999756-.3299561 2.1300049-.8699951 3.0600586-1.5999756 3.1499023-2.5 5.8598633-3.9400024 7.4099121-3.960022.8441315-.027173 1.3647785.1098719 1.7099609.1700439-1.6298828.4400024-2.7799072.8800049-3.4199219 1.3099976-.9299316.6099854-2.3300781 2.289978-4.1400146 4.9899902-1.2976246 1.9466858.0712948 4.5232792 2.4100342 4.5899658 1.2800293 0 3.7800293-.4199829 6.3999023-3.1699829 1.3574352-.0830212 2.233078-.4284229 2.3331299-.4512939 3.5471058 3.010479 13.2991886 11.2881489 12.6741962 10.758606.3046875.2653809.4904785.6331196.5212402 1.038393.1030503 1.3691254-1.5261726 2.1523323-2.5292969 1.2885742zm2.7067872-3.7036152c-13.8032951-11.7071762-12.8095779-10.901907-13.0159931-10.9706421-.1895409-.0475292-.3444595-.0552711-.5200195.0199585-.0100098.0100098-.0299072.0100098-.039917.0200195-.7600098.3800049-2.0700684.5100098-2.5100098.5300293-.2000732 0-.380127.0899658-.5200195.2399902-2.3100586 2.5199585-4.4300537 2.8999634-5.4799805 2.8999634-1.0953083-.0320415-1.8473034-1.2593288-1.1800537-2.2599487 1.6300049-2.4200439 2.9799805-4.0800171 3.7199707-4.5700073.4700928-.3099976 1.8699951-.960022 5.960083-1.8000488 1.7700195-.3699951 3.5899677-.0299683 5.1298847.9500122 6.0075417 3.7484837 5.7781563 3.8366261 6.2600098 3.7800293l1.3000488-.1500244 2.2399902 11.0400391c-.3077354.0595474-.8874245.177618-1.3439941.2706298z">
																				</path>
																			</g>
																		</svg>
																	</div>
																</div>
																<div class="pbmit-ihbox-contents">
																	<h2 class="pbmit-element-title">
																		Engineering project study & solution
																	</h2>
																</div>
															</div>
														</div>
													</article>
												</div>
											</div>
										</div>
									</div>
									<div class="list-group-wrap">
										<ul class="list-group">
											<li class="list-group-item">
												<span class="pbmit-icon-list-icon">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-check"></i>
												</span>
												<span class="pbmit-icon-list-text">24/7 Support at Any Time</span>
											</li>
											<li class="list-group-item">
												<span class="pbmit-icon-list-icon">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-check"></i>
												</span>
												<span class="pbmit-icon-list-text">Cost-Effectiveness </span>
											</li>
											<li class="list-group-item">
												<span class="pbmit-icon-list-icon">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-check"></i>
												</span>
												<span class="pbmit-icon-list-text">Guarantees to Count On</span>
											</li>

											<li class="list-group-item">
												<a href="/about-us" class="pbmit-btn pbmit-btn-sm"
													style="margin-top: 0;">
													<span class="pbmit-button-content-wrapper">
														<span class="pbmit-button-icon">
															<i class="pbmit-induyst-icon pbmit-induyst-icon-next"></i>
														</span>
														<span class="pbmit-button-text">Discover More</span>
													</span>
												</a>
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
				<!-- About End -->

				<!-- Fid Start -->
				<section class="section-lgt fade-section">
					<div class="container">
						<div class="row">
							<div class="col-md-6 col-xl-4">
								<div class="pbminfotech-ele-fid pbminfotech-ele-fid-style-2">
									<div class="pbmit-fld-contents">
										<div class="pbmit-fld-wrap">
											<div class="pbmit-fid-inner">
												<span class="pbmit-fid-before"></span>
												<span class="pbmit-number-rotate numinate"
													data-appear-animation="animateDigits" data-from="0" data-to="1997"
													data-interval="5" data-before="" data-before-style="" data-after=""
													data-after-style="">1997</span>
												<span class="pbmit-fid"><span></span></span>
											</div>
											<h2 class="pbmit-fid-title"></h2>
											<div class="pbmit-heading-desc">
												Established with over 28+ years.
											</div>
										</div>
									</div>
									<div class="pbmit-progressbar">
										<div class="pbmit-progress-wrapper">
											<div class="pbmit-progress-bar" data-max="92">1</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-xl-4 mt-md-0 mt-4">
								<div class="pbminfotech-ele-fid pbminfotech-ele-fid-style-2">
									<div class="pbmit-fld-contents">
										<div class="pbmit-fld-wrap">
											<div class="pbmit-fid-inner">
												<span class="pbmit-fid-before">₹</span>
												<span class="pbmit-number-rotate numinate"
													data-appear-animation="animateDigits" data-from="0" data-to="85"
													data-interval="5" data-before="" data-before-style="" data-after=""
													data-after-style="">85</span>
												<span class="pbmit-fid"><span>L+</span></span>
											</div>
											<h2 class="pbmit-fid-title"></h2>
											<div class="pbmit-heading-desc">
												Annual turnover reflecting our consistent growth.
											</div>
										</div>
									</div>
									<div class="pbmit-progressbar">
										<div class="pbmit-progress-wrapper">
											<div class="pbmit-progress-bar" data-max="92">1</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-6 col-xl-4 mt-xl-0 mt-md-5 mt-4">
								<div class="pbminfotech-ele-fid pbminfotech-ele-fid-style-2">
									<div class="pbmit-fld-contents">
										<div class="pbmit-fld-wrap">
											<div class="pbmit-fid-inner">
												<span class="pbmit-fid-before"></span>
												<span class="pbmit-number-rotate numinate"
													data-appear-animation="animateDigits" data-from="0" data-to="6"
													data-interval="5" data-before="" data-before-style="" data-after=""
													data-after-style="">6</span>
												<span class="pbmit-fid"><span>+</span></span>
											</div>
											<h2 class="pbmit-fid-title"></h2>
											<div class="pbmit-heading-desc">
												Manufacturing premium wood processing machines for customers.
											</div>
										</div>
									</div>
									<div class="pbmit-progressbar">
										<div class="pbmit-progress-wrapper">
											<div class="pbmit-progress-bar" data-max="92">1</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
				<!-- Fid End -->

				@if($exhibition)
					<!-- Exhibition Start -->
					<style>
						.exhibition-card {
							transition: all 0.4s ease;
						}
						.exhibition-card:hover {
							transform: translateY(-5px);
							box-shadow: 0 30px 60px rgba(0,0,0,0.1) !important;
						}
						.exhibition-icon-box {
							transition: all 0.3s ease;
						}
						.exhibition-card:hover .exhibition-icon-box {
							background-color: #e59a59 !important;
						}
						.exhibition-card:hover .exhibition-icon-box svg {
							stroke: #fff !important;
						}
						.exhibition-image-col {
							position: relative;
						}
						.exhibition-image-col::after {
							content: '';
							position: absolute;
							top: 0; left: 0; right: 0; bottom: 0;
							background: linear-gradient(to right, rgba(0,0,0,0) 50%, rgba(255,255,255,1) 100%);
							pointer-events: none;
						}
					</style>
					<section class="section-md fade-section" style="padding-bottom: 0;">
						<div class="container">
							<div class="row g-0 exhibition-card"
								style="background-color: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 40px rgba(0,0,0,0.06); border: 1px solid rgba(220, 203, 237, 0.4); position: relative;">
								<div class="col-md-5 p-0 exhibition-image-col">
									<div
										style="height: 100%; min-height: 450px; background-image: url('{{ $exhibition->image ? \App\Support\MediaResolver::shortUrl($exhibition->image) : '/images/slider2-01.jpg' }}'); background-size: cover; background-position: center;">
									</div>
								</div>
								<div class="col-md-7 d-flex flex-column justify-content-center" style="padding: 60px 50px;">
									<div style="margin-bottom: 15px;">
										<span style="background-color: #fff3e6; color: #d58542; padding: 6px 16px; border-radius: 30px; font-weight: 700; font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase; border: 1px solid #faebd7;">Upcoming Event</span>
									</div>
									<h2 class="pbmit-title mb-5"
										style="font-size: 42px; font-weight: 800; line-height: 1.2; color: #111;">
										{{ $exhibition->title ?? 'We create personalized industry solutions' }}
									</h2>

									<div class="exhibition-details mt-4">
										<div class="d-flex align-items-center mb-4 pb-2">
											<div class="icon-box exhibition-icon-box d-flex align-items-center justify-content-center"
												style="width: 85px; height: 85px; background-color: #faebd7; border-radius: 16px; margin-right: 25px; flex-shrink: 0;">
												<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#e59a59" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><circle cx="8" cy="14" r="1"></circle><circle cx="12" cy="14" r="1"></circle><circle cx="16" cy="14" r="1"></circle><circle cx="8" cy="18" r="1"></circle><circle cx="12" cy="18" r="1"></circle><circle cx="16" cy="18" r="1"></circle></svg>
											</div>
											<div>
												<h4
													style="font-size: 24px; font-weight: 700; margin-bottom: 5px; color: #111;">
													Date</h4>
												<p style="margin: 0; color: #444; font-size: 18px;">
													{{ $exhibition->scheduled_period }}
												</p>
											</div>
										</div>

										<div class="d-flex align-items-center mb-4 pb-2">
											<div class="icon-box exhibition-icon-box d-flex align-items-center justify-content-center"
												style="width: 85px; height: 85px; background-color: #faebd7; border-radius: 16px; margin-right: 25px; flex-shrink: 0;">
												<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#e59a59" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21C12 21 5 14 5 9A7 7 0 0 1 19 9C19 14 12 21 12 21Z"></path><circle cx="12" cy="9" r="2.5"></circle><ellipse cx="12" cy="23" rx="6" ry="1.5"></ellipse></svg>
											</div>
											<div>
												<h4
													style="font-size: 24px; font-weight: 700; margin-bottom: 5px; color: #111;">
													Event Venue</h4>
												<p style="margin: 0; color: #444; font-size: 18px;">{{ $exhibition->venue }}
												</p>
											</div>
										</div>

										<div class="d-flex align-items-center">
											<div class="icon-box exhibition-icon-box d-flex align-items-center justify-content-center"
												style="width: 85px; height: 85px; background-color: #faebd7; border-radius: 16px; margin-right: 25px; flex-shrink: 0;">
												<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#e59a59" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v10l8 4 10-5V6l-9-4L3 7z"></path><path d="M11 21V11l10-5"></path><path d="M3 7l8 4 10-5"></path><path d="M12 15l4-2v-3l-4 2v3z"></path></svg>
											</div>
											<div>
												<h4
													style="font-size: 24px; font-weight: 700; margin-bottom: 5px; color: #111;">
													Exhibition Space</h4>
												<p style="margin: 0; color: #444; font-size: 18px;">{{ $exhibition->space }}
												</p>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- Exhibition End -->
				@endif

				<!-- Ihbox Start -->
				<section class="section-md fade-section">
					<div class="container">
						<div class="pbmit-heading-subheading text-center">
							<h4 class="pbmit-subtitle">Working Process</h4>
							<h2 class="pbmit-title">We create personalized <br> industry solutions</h2>
						</div>
						<div class="swiper-slider ihbox-style-10-slider" data-autoplay="false" data-loop="true"
							data-dots="false" data-arrows="false" data-columns="4" data-margin="0" data-effect="slide">
							<div class="swiper-wrapper">
								<!-- Slide1 -->
								<article class="pbmit-miconheading-style-10 swiper-slide">
									<div class="pbmit-ihbox-style-10">
										<div class="pbmit-ihbox-box">
											<span class="pbmit-box-number">01</span>
											<div class="pbmit-ihbox-icon">
												<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
													<svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"
														data-name="Layer 1">
														<path
															d="m490.9 465.985h-52.67a11.985 11.985 0 0 0 11.34-11.87v-33.57h-178.67v33.57a11.886 11.886 0 0 0 11.88 11.87h-201.025a5.025 5.025 0 0 0 -.54-.08 20.92 20.92 0 0 1 -18.81-20.64v-52.55h194.495v-14.01h-194.495v-168.94h268.87v12.7h14v-79.26a34.752 34.752 0 0 0 -34.72-34.72h-49.607v-20.894a7 7 0 0 0 -7-7h-114.21a7 7 0 0 0 -7 7v20.894h-49.6a34.761 34.761 0 0 0 -34.73 34.72v302.06a34.514 34.514 0 0 0 6.98 20.72h-34.283a7.008 7.008 0 0 0 -7 7v25.015a7.008 7.008 0 0 0 7 7h469.795a7 7 0 0 0 7-7v-25.01a7 7 0 0 0 -7-7.005zm-344.16-371.392h100.2v13.892h-100.2zm-63.6 27.892h227.42a20.75 20.75 0 0 1 20.72 20.72v52.56h-268.875v-52.56a20.752 20.752 0 0 1 20.73-20.72zm400.76 368.5h-455.795v-10.985h455.795zm-286.95-262.26a6.984 6.984 0 0 0 -5.2 2.31c-23.21 25.73-37.08 49.35-41.23 70.19-3.65 18.34.56 34.45 11.84 45.35 9.16 8.84 21.76 13.26 34.38 13.26 12.66 0 25.33-4.45 34.53-13.34 11.31-10.93 15.55-27.04 11.95-45.36-4.1-20.84-17.92-44.43-41.08-70.1a6.978 6.978 0 0 0 -5.195-2.31zm24.59 107.7c-12.73 12.3-36.76 12.34-49.45.08-7.85-7.59-10.56-18.84-7.83-32.54 3.29-16.55 14.55-36.37 32.69-57.62 18.07 21.19 29.28 40.96 32.53 57.49 2.685 13.7-.055 24.97-7.945 32.59zm201.33-136.95a7 7 0 0 1 7 7v15.99h-70.24v-15.99a7 7 0 0 1 7-7zm-140.09 36.99h154.91a11.894 11.894 0 0 1 11.88 11.88v33.555h-178.67v-33.56a11.894 11.894 0 0 1 11.875-11.875zm-11.88 170.08h178.67v-110.63h-178.67zm55.59-51c2.91-14.6 12.54-31.05 28.62-48.88a7.008 7.008 0 0 1 10.4 0c16.04 17.79 25.64 34.22 28.51 48.82 2.6 13.26-.52 24.95-8.78 32.94a37.217 37.217 0 0 1 -50.04.05c-8.255-7.97-11.355-19.67-8.715-32.93zm18.44 22.86c-8.63-8.34-8.68-27.35 15.38-56.35 23.97 28.92 23.86 47.93 15.2 56.3-7.885 7.61-22.745 7.63-30.585.05zm-188.945-314.43a7 7 0 0 1 7-7h25.17v-35.46a14.515 14.515 0 0 1 14.48-14.51h200.81v167.21h14.74a7.005 7.005 0 0 1 0 14.01h-46.88a7.005 7.005 0 1 1 0-14.01h14.74v-142.81a7.01 7.01 0 0 0 -7.01-7h-163.235a10.245 10.245 0 0 0 -10.24 10.23v22.34h25.15a7.005 7.005 0 0 1 0 14.01h-67.72a7 7 0 0 1 -7.005-7.01z" />
													</svg>
												</div>
											</div>
											<h2 class="pbmit-element-title">
												Material Selection & Preparation
											</h2>
											<div class="pbmit-heading-desc">Premium raw materials are carefully selected
												to ensure durability and consistent machine performance.</div>
										</div>
									</div>
								</article>
								<!-- Slide2 -->
								<article class="pbmit-miconheading-style-10 swiper-slide">
									<div class="pbmit-ihbox-style-10">
										<div class="pbmit-ihbox-box">
											<span class="pbmit-box-number">02</span>
											<div class="pbmit-ihbox-icon">
												<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
													<svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"
														data-name="Layer 1">
														<path
															d="m464.466 169.1h-13v-22.091a6.574 6.574 0 0 0 -6.565-6.574h-184.913a6.568 6.568 0 0 0 -6.564 6.574v97.191l13.129 5.457v-13.519h171.785v24.262.087s0 .057 0 .086v44.7.086s0 .057 0 .086v44.7.086s0 .057 0 .087v44.682.086s0 .057 0 .086v44.7.086s0 .057 0 .087v13.891h-85.18v-154.057l-147.975-61.51a3.033 3.033 0 0 1 -.544-.225l-23.285-9.678v225.465h-152.298v-333.293l81.916 34.042.047.019.619.253.038.019 89.193 37.062v30.319l13.131 5.458v-40.157a6.574 6.574 0 0 0 -4.042-6.067l-35.843-14.893-6.125-87.037a9.893 9.893 0 0 0 7.672-9.63v-15.212a9.9 9.9 0 0 0 -9.885-9.884h-50.219a9.9 9.9 0 0 0 -9.884 9.884v15.212a9.9 9.9 0 0 0 9.143 9.856l-6.574 59.437-83.229-34.586a6.573 6.573 0 0 0 -9.088 6.068v349.7a6.567 6.567 0 0 0 6.565 6.565h422.409a6.572 6.572 0 0 0 6.565-6.565v-13.981h31.473v13.98a6.567 6.567 0 1 0 13.133 0v-259.8a31.645 31.645 0 0 0 -31.605-31.6zm-345.666-111.041h43.729v8.722h-43.729zm9.228 21.851h26.811l5.711 81.147-39.678-16.486zm178.025 374.021v-112.179h-77.593v112.179h-13.13v-118.743a6.56 6.56 0 0 1 6.565-6.565h90.732a6.565 6.565 0 0 1 6.564 6.565v118.743zm145.415-155.131v-31.74h31.473v31.74zm31.473 13.133v31.74h-31.473v-31.74zm-31.473-58.006v-31.743h31.473v31.739zm0 102.879h31.473v31.712h-31.473zm13-174.573a18.5 18.5 0 0 1 18.473 18.467v8.347h-31.473v-26.818zm-26.128 3.22v13.129h-171.787v-13.133zm13.13 247.938v-31.74h31.473v31.74z">
														</path>
													</svg>
												</div>
											</div>
											<h2 class="pbmit-element-title">
												Precision Manufacturing
											</h2>
											<div class="pbmit-heading-desc">Advanced machining processes deliver
												accurate components with exceptional dimensional precision.</div>
										</div>
									</div>
								</article>
								<!-- Slide3 -->
								<article class="pbmit-miconheading-style-10 swiper-slide">
									<div class="pbmit-ihbox-style-10">
										<div class="pbmit-ihbox-box">
											<span class="pbmit-box-number">03</span>
											<div class="pbmit-ihbox-icon">
												<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
													<svg xmlns="http://www.w3.org/2000/svg" data-name="Layer 1"
														viewBox="0 0 512 512">
														<path
															d="M96.81,372.885a46.429,46.429,0,0,0-46.38,46.37A45.537,45.537,0,0,0,51,426.5a46.372,46.372,0,0,0,91.61,0,45.537,45.537,0,0,0,.57-7.24A46.421,46.421,0,0,0,96.81,372.885Zm0,57.49a11.115,11.115,0,1,1,11.11-11.12A11.135,11.135,0,0,1,96.81,430.375Zm142.01-27.61a31.435,31.435,0,1,0,31.44,31.43A31.466,31.466,0,0,0,238.82,402.765Zm0,37.47a6.035,6.035,0,1,1,6.04-6.04A6.047,6.047,0,0,1,238.82,440.235ZM505,412.205H491.616V326.311a16.289,16.289,0,0,0-16.271-16.271H386.2a16.289,16.289,0,0,0-16.271,16.271v85.894H356.09V194.7a7,7,0,0,0-7-7H328.82V53.365a7,7,0,0,0-7-7h-27.3a7,7,0,0,0-7,7v152.57q-8.13-14.085-16.26-28.18l-10.95-18.96c-15.37-26.61-41.82-41.88-72.57-41.88H63.9a7,7,0,0,0-7,7v27.27a7,7,0,0,0,7,7H76.17v142.33H58.65a41.277,41.277,0,0,0-37.52,23.13L4.49,356.675A40.6,40.6,0,0,0,0,375.575v52.33a7,7,0,0,0,7.01,7H38.49a59.819,59.819,0,0,1-2.04-14c-.01-.55-.02-1.1-.02-1.65a60.375,60.375,0,0,1,120.75,0c0,.55-.01,1.1-.02,1.65a59.819,59.819,0,0,1-2.04,14h38.27c-.01-.24-.01-.47-.01-.71a45.44,45.44,0,0,1,90.88,0c0,.24,0,.47-.01.71h3.27v7.82a7.01,7.01,0,0,0,7,7.01h27.3a5.374,5.374,0,0,0,.7-.04h.02a5.374,5.374,0,0,0,.7.04H505a7.01,7.01,0,0,0,7-7.01v-23.52A7,7,0,0,0,505,412.205Zm-78.1-88.161h7.739V337.2H426.9Zm-42.973,2.267a2.3,2.3,0,0,1,2.268-2.267h26.7V344.2a7,7,0,0,0,7,7h21.742a7,7,0,0,0,7-7V324.044h26.7a2.3,2.3,0,0,1,2.268,2.267v85.894H383.928Zm-280.488-25.8v-5.07h96.8v34.92H190.66A26.768,26.768,0,0,1,170.68,322l-8.76-8.9a40.634,40.634,0,0,0-29.96-12.58H103.44Zm184.08-15.71-4.48-4.08-55.83-50.87h0l4.578-4.584a7,7,0,0,0-9.91-9.895l-19.5,19.531a7,7,0,1,0,9.909,9.895l5.023-5.03,0,0,70.21,63.97v26.62H214.246v-34.92h.021c4.617,0,8.373-3.14,8.373-7v-13.5c0-11.31-11-20.52-24.521-20.52H103.44V151.185a7,7,0,0,1,7-7h61.54c30.74,0,57.2,15.26,72.59,41.88l42.95,74.42Zm-184.08-16.38h94.679c4.282,0,7.763,2.93,7.763,6.52v6.49H103.44Zm211.38,167.3h-13.3V60.365h13.3Zm183.17,0H328.82V201.705h13.27v217.5a7,7,0,0,0,7,7h148.9Z">
														</path>
													</svg>
												</div>
											</div>
											<h2 class="pbmit-element-title">
												Quality Testing & Inspection
											</h2>
											<div class="pbmit-heading-desc">Every machine undergoes rigorous quality
												checks before reaching our customers.</div>
										</div>
									</div>
								</article>
								<!-- Slide4 -->
								<article class="pbmit-miconheading-style-10 swiper-slide">
									<div class="pbmit-ihbox-style-10">
										<div class="pbmit-ihbox-box">
											<span class="pbmit-box-number">04</span>
											<div class="pbmit-ihbox-icon">
												<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
													<svg enable-background="new 0 0 55 55" viewBox="0 0 55 55"
														xmlns="http://www.w3.org/2000/svg">
														<g>
															<path
																d="m50.1535187 15.3581104c-.0425873-1.063612-1.0159912-1.8154945-2.0300293-1.6500244l-5.1600342.8500366c-.4799805.0799561-.8898926.3399658-1.1599121.7399902-.5857964.8461208-.1541595 1.6173592-.1000977 2.1900024l-.9099121.1099854-5.5400391-3.5299683c-1.8699951-1.1900024-4.0899677-1.6000366-6.2500019-1.1500244-.1799316.039978-.3599854.0800171-.5400391.1099854-.9399414-.539978-2.369873-1.1099854-4.25-1.0700073-2.4399414.0300293-5.869873 2.3500366-8.3199463 4.2800293-.5699463.4500122-1.1800537.8099976-1.8299561 1.0800171.0319271-.3720016.4497204-1.1984882-.1401367-2.0200195-.2698975-.3900146-.6999512-.6600342-1.1699219-.7299805l-5.0800781-.7600098c-.9516315-.1417561-1.8925376.5292797-2 1.5599976l-1.5898436 15.8699951c-.0900877.8999653.5100098 1.7099628 1.3898926 1.8900166l3.4699707.6999512c1.0235157.1860924 1.8784285-.4827881 2.0600586-1.3699951l.25-1.2199726.9499512-.1000366c.5786572-.0642395.9400043.0959702 1.0581055.1236572-1.3723965 1.7984715-.0096512 4.4487133 2.342041 4.2349262.0768681 1.4604874 1.3132629 2.6311493 2.887207 2.4882813.0795975 1.5123596 1.3820286 2.6315002 2.8745117 2.5013428.1046791 1.526577 1.4021168 2.5891304 2.8439941 2.4838867 1.2731323-.0940132 1.830862-.9668274 1.9309082-1.0482788.259222.1678619 1.0155239 1.1220093 2.4470215 1.1220093 1.5514278 0 2.8250198-1.1517181 3.0102539-2.6536865 1.9364796.8247032 3.9599476-.4703064 4.2022724-2.3971558 1.898159.8106728 3.9495773-.4358368 4.1986084-2.3918457 2.498333 1.0784531 5.0896378-1.4695778 3.9570313-4.0214252.1840553-.0278301.3814163-.0554371.578125-.1016846.1786385.5735874.0802116 1.5035267.9599609 2.0900288.4319229.2680435.9194412.3345566 1.3300781.2399902l2.7199707-.5900269c.8399658-.1799927 1.4199219-.9299927 1.3798828-1.7899799zm-35.5448017 18.3845234c-.4824219-.4160156-.5366211-1.1464844-.121582-1.6289063l.6567383-.7539082c.2011719-.2338867.4819336-.3754883.7895508-.3984375 1.0312576-.0666904 1.622797 1.1248455.9667969 1.8972187-.08741.1007195-.7495193.8636589-.6621094.7629395-.4160157.4833985-1.1469728.5366212-1.6293946.1210938zm2.4892578 1.6982422c-.0442467-.6059875.3513832-.8985558.4146729-.9985962.9066219-1.0467453.5689201-.6570053 1.30896-1.5116577.4169922-.4824219 1.1474609-.5361328 1.6298828-.1201172.476059.4094696.5413189 1.1270332.1293945 1.6159058l-1.4541016 1.6829224c-.0004883 0-.0004883.0004883-.0004883.0004883-.0002441.0003662-.0004883.0007324-.0007324.0010986-.6771756.7841606-1.952013.3429832-2.0275879-.670044zm4.125 3.5551758c-1.0467072.061367-1.620512-1.1367683-.9626465-1.9041138.087307-.1008148 1.5389767-1.7770348 1.4484863-1.6725464.0870228-.101059 1.1011829-1.2787933 1.0141602-1.1777344.6713352-.7805099 1.9518623-.349369 2.027832.6689453.020752.2774658-.0700684.5410156-.2329102.762146l-2.5166016 2.9146118v.0004883c-.0114746.0133057-.0187988.0289307-.0299072.0424194-.197998.209839-.458374.3441773-.748413.3657838zm1.637207 1.4111328c-.0216064-.2896729.0727539-.5668945.2508545-.7936401.7163219-.7984009 2.6492767-3.0787621 3.4351807-3.9944458.4130764-.4790878 1.142046-.5427742 1.6298828-.1201172.4829102.4155273.5371094 1.1469727.121582 1.6289063l-3.409668 3.9482422c-.6731529.7821845-1.9519882.3476867-2.027832-.6689454zm4.7290039.7719727-.4685059-.3927002 1.9902344-2.3044434.6838379.5769043c.1848145.236145.2976074.5213623.3222656.8277588.1146718 1.3993339-1.5302581 2.1296997-2.527832 1.2924805zm12.6035175-7.1967774c-10.8812847-9.278183.1281815.1001549-7.6157227-6.4785175-.315918-.2680664-.7895527-.2280273-1.0571308.0883789s-.2280273.7895508.0883789 1.0571289c8.8823566 7.5539646 5.9149952 5.0312443 6.5375996 5.5614643.5099831.5856819.4981766 1.4287033.0112305 1.9985962-.5483398.6430664-1.5180664.7211914-2.1645508.1689453-11.0197411-9.3404732-1.2310295-1.048008-7.9917011-6.7622089-.3164063-.2666016-.7895508-.2255859-1.0566406.0908203-.288435.3422394-.1624641.8439178.090332 1.0576172l6.901125 5.838686c.5286255.5926132.5060921 1.4357147.0202637 2.0045776-.5209961.6123047-1.5375977.6982422-2.1645527.1733398-.3078918-.2650032-1.6885815-1.4598198-1.8415527-1.59375.738308-2.3065376-1.747036-4.334095-3.8671875-3.0934448-.6011734-1.66745-2.5201283-2.2103291-3.9069824-1.3262329-.5689011-1.5469303-2.2843266-2.1249027-3.6396484-1.4684467-.5849323-1.8183861-2.7997255-2.4262867-4.2327881-1.201416-1.2993298-.7258282-2.4529095-.3970547-2.739624-.3998413l1.0599365-5.2699585 1.1400146-5.4100342c1.0999756-.3299561 2.1300049-.8699951 3.0600586-1.5999756 3.1499023-2.5 5.8598633-3.9400024 7.4099121-3.960022.8441315-.027173 1.3647785.1098719 1.7099609.1700439-1.6298828.4400024-2.7799072.8800049-3.4199219 1.3099976-.9299316.6099854-2.3300781 2.289978-4.1400146 4.9899902-1.2976246 1.9466858.0712948 4.5232792 2.4100342 4.5899658 1.2800293 0 3.7800293-.4199829 6.3999023-3.1699829 1.3574352-.0830212 2.233078-.4284229 2.3331299-.4512939 3.5471058 3.010479 13.2991886 11.2881489 12.6741962 10.758606.3046875.2653809.4904785.6331196.5212402 1.038393.1030503 1.3691254-1.5261726 2.1523323-2.5292969 1.2885742zm2.7067872-3.7036152c-13.8032951-11.7071762-12.8095779-10.901907-13.0159931-10.9706421-.1895409-.0475292-.3444595-.0552711-.5200195.0199585-.0100098.0100098-.0299072.0100098-.039917.0200195-.7600098.3800049-2.0700684.5100098-2.5100098.5300293-.2000732 0-.380127.0899658-.5200195.2399902-2.3100586 2.5199585-4.4300537 2.8999634-5.4799805 2.8999634-1.0953083-.0320415-1.8473034-1.2593288-1.1800537-2.2599487 1.6300049-2.4200439 2.9799805-4.0800171 3.7199707-4.5700073.4700928-.3099976 1.8699951-.960022 5.960083-1.8000488 1.7700195-.3699951 3.5899677-.0299683 5.1298847.9500122 6.0075417 3.7484837 5.7781563 3.8366261 6.2600098 3.7800293l1.3000488-.1500244 2.2399902 11.0400391c-.3077354.0595474-.8874245.177618-1.3439941.2706298z">
															</path>
														</g>
													</svg>
												</div>
											</div>
											<h2 class="pbmit-element-title">
												Delivery & Customer Support
											</h2>
											<div class="pbmit-heading-desc">Timely delivery and dedicated support ensure
												complete customer satisfaction.</div>
										</div>
									</div>
								</article>
							</div>
						</div>
					</div>
				</section>
				<!-- Ihbox End -->

				<!-- Testimonial Start -->
				<section class="testimonial-section-one pbmit-bg-color-blackish" data-aos="zoom-in"
					data-aos-duration="800">
					<div class="container-fluid p-0">
						<div class="video-play-bg">
							<div class="pbmit-icon-wrapper">
								<a href="https://www.youtube.com/watch?v=IWUbHtNdKlU"
									class="pbmit-video-play-btn pbmin-lightbox-video">
									<svg aria-hidden="true" class="e-font-icon-svg e-fas-play" viewBox="0 0 448 512"
										xmlns="http://www.w3.org/2000/svg">
										<path
											d="M424.4 214.7L72.4 6.6C43.8-10.3 0 6.1 0 47.9V464c0 37.5 40.7 60.1 72.4 41.3l352-208c31.4-18.5 31.5-64.1 0-82.6z">
										</path>
									</svg>
								</a>
							</div>
						</div>
						<div class="testimonial-area">
							<div class="row g-0 align-items-center">
								<div class="col-md-12 col-xl-4 left-col">
									<div class="pbmit-heading-subheading">
										<h4 class="pbmit-subtitle">Welcome to our site</h4>
									</div>
									<div class="pbminfotech-ele-fid-style-3">
										<div class="pbmit-fld-contents">
											<div class="pbmit-fid-icon">
												<div class="pbmit-fid-icon-wrapper pbmit-icon-type-icon">
													<svg enable-background="new 0 0 55 55" viewBox="0 0 55 55"
														xmlns="http://www.w3.org/2000/svg">
														<g>
															<path
																d="m29.1335468 10.5195313c-8.7938538-.9580631-15.9299316 5.9284649-15.9299316 14.2200317 0 4.25 1.869873 8.2600098 5.1398926 10.9899902 2.0400391 1.6900024 3.2800293 4.0200195 3.4899902 6.4799805-.9099121.0900269-1.6199951.8699951-1.6199951 1.8000488v2.4599609c0 1 .8199463 1.8200073 1.8199463 1.8200073h.880127l.8898926 1.75c.4699707.9000244 1.3900146 1.460022 2.4000244 1.460022h2.5899658c1.0200195 0 1.9400635-.5599976 2.4000244-1.460022l.9000225-1.75h.8699951c1 0 1.8199463-.8200073 1.8199463-1.8200073v-2.4599609c0-.9300537-.6999512-1.7000122-1.5998535-1.8000488.2099609-2.4599609 1.4399414-4.7799683 3.4699707-6.4699707 3.8199463-3.1900024 5.6899414-8.0400391 5.0200195-13-.8701172-6.3699951-6.1501465-11.5100098-12.5400372-12.2200317zm.7199707 38.830017c-.1999512.4000244-.6099854.6500244-1.0600586.6500244h-2.5899658c-.4499512 0-.8599854-.25-1.0599365-.6500244l-.5500488-1.0599976h5.8100586zm5.8399639-14.7700195c-2.3699951 1.9800415-3.7999249 4.7200317-4.0198956 7.6100464h-8.3400878c-.2099609-2.9000244-1.6499023-5.6400146-4.0200195-7.6199951-2.9299316-2.4400024-4.6098633-6.0200195-4.6098633-9.8300171 0-7.4488621 6.4384766-13.6078138 14.2598877-12.7200317 5.7200909.6300049 10.4400616 5.2200317 11.2200909 10.9200439.6098632 4.4400024-1.0700684 8.789978-4.4901124 11.6399536z">
															</path>
															<path
																d="m27.5035419 16.9095459c-4.3399658 0-7.8599854 3.5200195-7.8599854 7.8599854 0 4.3400269 3.5200195 7.8600464 7.8599854 7.8600464s7.8499737-3.5200195 7.8499737-7.8600464c0-4.3399659-3.5100078-7.8599854-7.8499737-7.8599854zm3.0499268 6.5700073-3.6398926 3.6400146c-.275486.2948036-.7858067.2937374-1.0600586 0l-1.4100342-1.4100342c-.289917-.289978-.289917-.7699585 0-1.0599976.2900391-.289978.7700195-.289978 1.0600586 0l.8800049.8800049 3.1099854-3.1099854c.289917-.289978.7698975-.289978 1.0599365 0 .3000488.2899782.3000488.7700197 0 1.0599977z">
															</path>
															<path
																d="m27.5000019 7.4515991c.4140625 0 .75-.3359375.75-.75v-2.4511719c0-.4140625-.3359375-.75-.75-.75s-.75.3359375-.75.75v2.4511719c0 .4140625.3359375.75.75.75z">
															</path>
															<path
																d="m16.2714863 10.593689c.2445164.3354998.713129.4087811 1.0478516.1660156.3349609-.2436523.4091797-.7124023.1660156-1.0478516l-1.440918-1.9833984c-.2436523-.3334961-.7114258-.4086914-1.0478516-.1660156-.3349609.2436523-.4091797.7124023-.1660156 1.0478516z">
															</path>
															<path
																d="m10.5459003 18.4745483-2.331543-.7573242c-.3945313-.1274414-.8173828.0878906-.9453125.4814453-.1279297.394043.0878906.8173828.4814453.9453125 2.4485273.7817211 2.3529682.7939453 2.5634766.7939453.850441 0 1.0403567-1.200592.2319336-1.4633789z">
															</path>
															<path
																d="m10.0820332 29.6430054-2.331543.7573242c-.8078146.2625904-.6189566 1.4633789.2319336 1.4633789.2201662 0 .1981926-.0388012 2.5634766-.7939453.3935547-.1279297.609375-.5512695.4814453-.9453125-.128418-.3935547-.5493164-.6088867-.9453125-.4814453z">
															</path>
															<path
																d="m47.2490234 30.4003296-2.3320313-.7573242c-.3916016-.1259766-.8168945.0878906-.9448242.4819336-.1279297.3935547.0878906.8168945.4819336.9448242l2.3320313.7573242c.3898964.1266537.8157921-.0844307.9448242-.4819336.1279297-.3935547-.0878906-.8168945-.4819336-.9448242z">
															</path>
															<path
																d="m44.9169922 19.9013062 2.3320313-.7573242c.394043-.1279297.6098633-.5512695.4819336-.9448242-.128418-.3945313-.5527344-.6108398-.9448242-.4819336l-2.3320313.7573242c-.394043.1279297-.6098633.5512695-.4819336.9448242.1290779.3976268.5550575.6085472.9448242.4819336z">
															</path>
															<path
																d="m38.7280273 10.593689 1.4414063-1.9833984c.2431641-.3349609.1689453-.8041992-.1660156-1.0478516-.3364258-.2441406-.8041992-.1699219-1.0478516.1660156l-1.4414062 1.9833984c-.2431641.3349609-.1689453.8041992.1660156 1.0478516.334629.2426977.8038101.1696463 1.0478515-.1660156z">
															</path>
														</g>
													</svg>
												</div>
											</div>
											<div class="pbmit-fld-wrap">
												<div class="pbmit-fid-inner">
													<span class="pbmit-fid-before"></span>
													<span class="pbmit-number-rotate numinate"
														data-appear-animation="animateDigits" data-from="0"
														data-to="2500" data-interval="100" data-before=""
														data-before-style="" data-after=""
														data-after-style="">2500</span>
													<span class="pbmit-fid"><sup>+</sup></span>
												</div>
												<h2 class="pbmit-fid-title"></h2>
												<div class="pbmit-heading-desc">Trusted customers around the world</div>
											</div>
										</div>
									</div>
								
								</div>
								<div class="col-md-12 col-xl-8">
									<div class="right-box">
										<div class="row">
											<div class="col-md-12 col-lg-4">
												<div class="pbmit-heading-subheading">
													<h4 class="pbmit-subtitle">our Testimonials</h4>
												</div>
												<div class="pbmit-ihbox-style-8 pt-5">
													<div class="pbmit-ihbox-box">
														<div class="pbmit-ihbox-icon">
															<div
																class="pbmit-ihbox-icon-wrapper pbmit-ihbox-icon-type-image">
																<img src="/images/ratting.png"
																	alt="" loading="lazy" decoding="async">
															</div>
														</div>
														<div class="pbmit-ihbox-contents">
															<h2 class="pbmit-element-title">4.9</h2>
															<div class="pbmit-heading-desc">Star Customer Review</div>
														</div>
													</div>
												</div>
											</div>
											<div class="col-md-12 col-lg-8">
												<div class="swiper-slider" data-autoplay="true"
													data-autoplayspeed="2000" data-loop="false" data-dots="true"
													data-arrows="false" data-columns="1" data-margin="30"
													data-effect="slide">
													<div class="swiper-wrapper">
														@foreach($testimonials as $index => $testimonial)
															<article class="pbmit-testimonial-style-2 swiper-slide">
																<div class="pbminfotech-post-item">
																	<blockquote class="pbminfotech-testimonial-text">
																		<p>{{ $testimonial->content }}</p>
																	</blockquote>
																	<div class="pbminfotech-box-author">
																		<div class="pbmit-featured-img-wrapper">
																			<div class="pbmit-featured-wrapper">
																				@if($testimonial->image && file_exists(public_path('storage/' . $testimonial->image)))
																					<img src="{{ \App\Support\MediaResolver::shortUrl($testimonial->image) }}"
																						class="img-fluid"
																						alt="{{ $testimonial->name }}" loading="lazy" decoding="async">
																				@else
																					<img src="{{ asset('frontend/images/homepage-1/testimonial/testimonial-img-0' . (($index % 3) + 1) . '.jpg') }}"
																						class="img-fluid"
																						alt="{{ $testimonial->name }}" loading="lazy" decoding="async">
																				@endif
																			</div>
																		</div>
																		<div class="pbmit-auther-content">
																			<h3 class="pbminfotech-box-title">
																				{{ $testimonial->name }}
																			</h3>
																			<div class="pbminfotech-testimonial-detail">
																				{{ $testimonial->designation }}
																			</div>
																		</div>
																	</div>
																</div>
															</article>
														@endforeach
													</div>
												</div>
											</div>
										</div>
									</div>
									
								</div>
								<div class="col-12" style="padding-top: 50px;">
									<style>
										.pbmit-partner-marquee-wrap {
											width: 100%;
											overflow: hidden;
											position: relative;
											padding: 15px 0;
										}
										.pbmit-partner-marquee-track {
											display: flex;
											width: max-content;
											user-select: none;
											animation: pbmitPartnerScroll 45s linear infinite;
										}
										.pbmit-partner-marquee-wrap:hover .pbmit-partner-marquee-track {
											animation-play-state: paused;
										}
										@keyframes pbmitPartnerScroll {
											0% {
												transform: translateX(0);
											}
											100% {
												transform: translateX(-50%);
											}
										}
										.pbmit-partner-marquee-set {
											display: flex;
											align-items: center;
											gap: 55px;
											padding-right: 55px;
											flex-shrink: 0;
										}
										.pbmit-partner-logo-item {
											flex: 0 0 auto;
											display: flex;
											align-items: center;
											justify-content: center;
											height: 95px;
											background: transparent !important;
											transition: transform 0.3s ease;
										}
										.pbmit-partner-logo-item:hover {
											transform: scale(1.06);
										}
										.pbmit-partner-logo-img {
											height: 80px;
											max-height: 80px;
											width: auto;
											max-width: 180px;
											object-fit: contain;
											display: block;
											background-color: transparent !important;
										}
										@media (max-width: 768px) {
											.pbmit-partner-marquee-set {
												gap: 30px;
												padding-right: 30px;
											}
											.pbmit-partner-marquee-track {
												animation-duration: 25s;
											}
											.pbmit-partner-logo-img {
												height: 60px;
												max-height: 60px;
												max-width: 140px;
											}
											.pbmit-partner-logo-item {
												height: 75px;
											}
										}
									</style>
									@php
										$partnerCount = count($partners);
										// Repeat inside each set so that each set has at least 20 logos (exceeds 3500px, filling any screen)
										$repeatPerSet = $partnerCount > 0 ? max(1, (int)ceil(20 / $partnerCount)) : 1;
									@endphp
									<div class="pbmit-partner-marquee-wrap">
										<div class="pbmit-partner-marquee-track">
											{{-- Set A --}}
											<div class="pbmit-partner-marquee-set">
												@for ($r = 0; $r < $repeatPerSet; $r++)
													@foreach($partners as $partner)
														<div class="pbmit-partner-logo-item">
															<img src="{{ asset('frontend/images/partner_logos/' . $partner->getFilename()) }}"
																alt="Partner Logo"
																class="pbmit-partner-logo-img" loading="lazy" decoding="async">
														</div>
													@endforeach
												@endfor
											</div>

											{{-- Set B (Clone for 100% seamless, gap-free infinite loop) --}}
											<div class="pbmit-partner-marquee-set" aria-hidden="true">
												@for ($r = 0; $r < $repeatPerSet; $r++)
													@foreach($partners as $partner)
														<div class="pbmit-partner-logo-item">
															<img src="{{ asset('frontend/images/partner_logos/' . $partner->getFilename()) }}"
																alt="Partner Logo"
																class="pbmit-partner-logo-img" loading="lazy" decoding="async">
														</div>
													@endforeach
												@endfor
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
				<!-- Testimonial end -->

				<!-- Accordion Start -->
				<section class="accordion-section-one pbmit-bg-color-light fade-section">
					<div class="container-fluid p-0">
						<div class="row g-0">
							<div class="col-md-4 first-col">
								<div class="accordion-img"
									style="background-image: url('{{ (isset($faqSection) && $faqSection->photo) ? \App\Support\MediaResolver::shortUrl($faqSection->photo) : '/images/accordion-img.jpg' }}');">
								</div>
							</div>
							<div class="col-md-8 second-col">
								<div class="accordion-one-right-box">
									<div class="row">
										<div class="col-md-12 col-xl-6 left-col">
											<div class="pbmit-heading-subheading">
												<h4 class="pbmit-subtitle">
													{{ $faqSection->subtitle ?? 'To know more about us' }}
												</h4>
												<h2 class="pbmit-title">
													{{ $faqSection->title ?? 'What would you like to know?' }}
												</h2>
												<div class="pbmit-heading-desc">
													{!! $faqSection->description ?? 'Didnâ€™t find the answer you were looking for? Please ask to our customer service department.' !!}
												</div>
											</div>
											<div class="pbmit-ihbox-style-3">
												<div class="pbmit-ihbox-box">
													<div class="pbmit-ihbox-icon">
														<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
															<svg enable-background="new 0 0 55 55" viewBox="0 0 55 55"
																xmlns="http://www.w3.org/2000/svg">
																<g>
																	<path
																		d="m21.5697021 34.1262817h-10.8833007c-.4140625 0-.75.3359375-.75.75s.3359375.75.75.75h10.8833008c.4140625 0 .75-.3359375.75-.75s-.3359376-.75-.7500001-.75z">
																	</path>
																	<path
																		d="m35.8450928 5.949584c-7.5899658 0-13.9299316 4.5800171-15.3999023 10.6500254v.0003052h-13.2402344c-2.0678711 0-3.75 1.6826172-3.75 3.75v18.5996094c0 2.0673828 1.6821289 3.75 3.75 3.75h1.8500977v4.5898438c0 1.5756874 1.9022541 2.3462677 2.9897461 1.2412109l5.840332-5.8310547h16.9897461c2.0678711 0 3.75-1.6826172 3.75-3.75v-6.5498657c.1015434-.0175934.7044411-.071701 1.880249-.3800659.5100098-.1300049 1.0699463-.0100098 1.4899902.3200073l3.1700439 2.4799805c1.1029778.8540573 2.7600098.1029053 2.7600098-1.3499756v-4.9899902c0-.4300537.1499023-.8300171.4099121-1.1200562 2.1000977-2.3299561 3.2099609-5.1199951 3.2099609-8.0799561 0-7.3500376-7.0499267-13.3300181-15.6999511-13.3300181zm-.75 20.0100107v-.289978c0-.4100342.3300781-.75.75-.75.4100342 0 .75.3399658.75.75v.289978c0 .4099731-.3399658.75-.75.75-.4199219 0-.75-.3400268-.75-.75zm1.5-5.4600219v2.2999878c0 .4200439-.3399658.75-.75.75-.4199219 0-.75-.3299561-.75-.75v-2.9899902c0-.4099731.3300781-.75.75-.75 1.5700684 0 2.8500977-1.2799683 2.8500977-2.8499756s-1.2800293-2.8500376-2.8500977-2.8500376-2.8499756 1.2800293-2.8499756 2.8500376c0 .4099731-.3399658.75-.75.75-.4200439 0-.75-.3400269-.75-.75 0-2.4000254 1.9500732-4.3500376 4.3499756-4.3500376 2.4000244 0 4.3500977 1.9500122 4.3500977 4.3500376-.0000001 2.1400146-1.5600587 3.9299926-3.6000977 4.289978zm-1.7202149 20.6999511h-17.2998047c-.1987305 0-.3891602.0791016-.5297852.21875l-6.0649414 6.0556641c-.1568232.1576195-.425293.0514565-.425293-.1845703v-5.3398438c0-.4140625-.3359375-.75-.75-.75h-2.6000975c-1.2407227 0-2.25-1.0097656-2.25-2.25v-18.5996093c0-1.2402344 1.0092773-2.25 2.25-2.25h12.9802246c-.1881084 1.8314857.0571899 3.7361622.8199463 5.5697021h-10.3199463c-.4101563 0-.75.3399658-.75.75 0 .4099731.3398438.75.75.75h11.0599365c.8099365 1.3999634 1.9100342 2.6699829 3.2299805 3.7299805.0001221.000061.0001221.000061.0001221.0001221h-14.2902833c-.4140625 0-.75.3359375-.75.75s.3359375.75.75.75h16.4904785c3.1530914 1.7924309 6.9823875 2.4523354 9.9494629 2.1698608v6.3799438c0 1.2402344-1.0092773 2.25-2.25 2.25z">
																	</path>
																</g>
															</svg>
														</div>
													</div>
													<div class="pbmit-ihbox-contents">
														<div class="pbmit-heading-desc">Ask Questions</div>
														<h2 class="pbmit-element-title">
															<a class="pbmit-button-inner"
																href="tel:{{ $faqSection->btn_title ?? '+1-234-567-89' }}">
																<span class="pbmit-button-content-wrapper">
																	<span
																		class="pbmit-button-text">{{ $faqSection->btn_title ?? '+1-234-567-89' }}</span>
																</span>
															</a>
														</h2>
														<h4 class="pbmit-element-subtitle">
															<a class="pbmit-button-inner"
																href="mailto:{{ $faqSection->btn_link ?? 'info@example.com' }}">
																<span class="pbmit-button-content-wrapper">
																	<span class="pbmit-button-text">
																		{{ $faqSection->btn_link ?? 'info@example.com'
																		}}
																	</span>
																</span>
															</a>
														</h4>
													</div>
												</div>
											</div>
										</div>
										<div class="col-md-12 col-xl-6">
											<style>
												.accordion-body p {
													font-size: 14px !important;
													line-height: 24px !important;
													margin-bottom: 0;
												}
											</style>
											<div class="accordion" id="accordionExample1">
												@foreach($faqs as $index => $faq)
													<div class="accordion-item {{ $index == 0 ? 'active' : '' }}"
														id="headingOne{{ $index }}">
														<h2 class="accordion-header">
															<button
																class="accordion-button {{ $index == 0 ? '' : 'collapsed' }}"
																type="button" data-bs-toggle="collapse"
																data-bs-target="#collapseOne{{ $index }}"
																aria-expanded="{{ $index == 0 ? 'true' : 'false' }}"
																aria-controls="collapseOne{{ $index }}">
																<span class="pbmit-accordion-title"
																	style="font-size: 16px;">
																	{{ sprintf('%02d', $index + 1) }}. {{ $faq->question }}
																</span>
																<span class="pbmit-accordion-icon">
																	<span class="pbmit-accordion-icon-opened">
																		<svg aria-hidden="true"
																			class="e-font-icon-svg e-fas-minus"
																			viewBox="0 0 448 512"
																			xmlns="http://www.w3.org/2000/svg">
																			<path
																				d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
																			</path>
																		</svg>
																	</span>
																	<span class="pbmit-accordion-icon-closed">
																		<svg aria-hidden="true"
																			class="e-font-icon-svg e-fas-plus"
																			viewBox="0 0 448 512"
																			xmlns="http://www.w3.org/2000/svg">
																			<path
																				d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
																			</path>
																		</svg>
																	</span>
																</span>
															</button>
														</h2>
														<div id="collapseOne{{ $index }}"
															class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
															aria-labelledby="headingOne{{ $index }}"
															data-bs-parent="#accordionExample1">
															<div class="accordion-body"
																style="font-size: 14px; line-height: 24px;">
																{!! $faq->answer !!}
															</div>
														</div>
													</div>
												@endforeach
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
				<!-- Accordion Start -->

				<!-- Blog start -->
				<section class="section-md blog-section-two">
					<div class="container">
						<div class="pbmit-heading-subheading text-center">
							<h4 class="pbmit-subtitle">Fresh News</h4>
							<h2 class="pbmit-title">Articles & blog posts with <br> useful information</h2>
						</div>
						<div class="swiper-slider" data-autoplay="false" data-loop="false" data-dots="true"
							data-arrows="false" data-columns="3" data-margin="30" data-effect="slide">
							<div class="swiper-wrapper">
								@foreach($blogs as $blog)
									<article class="pbmit-blog-style-1 swiper-slide">
										<div class="post-item">
											<div class="pbminfotech-box-content">
												<div class="pbmit-featured-container">
													<div class="pbmit-featured-container-inner">
														<div class="pbmit-featured-img-wrapper">
															<div class="pbmit-featured-wrapper">
																@if($blog->image && file_exists(public_path('storage/' . $blog->image)))
																	<img src="{{ \App\Support\MediaResolver::shortUrl($blog->image) }}"
																		class="img-fluid" alt="{{ $blog->title }}" loading="lazy" decoding="async">
																@else
																	<img src="/images/homepage-2/blog/blog-img-01.jpg"
																		class="img-fluid" alt="{{ $blog->title }}" loading="lazy" decoding="async">
																@endif
															</div>
															<a class="pbmit-link"
																href="{{ route('frontend.blog-single-details', ['slug' => $blog->slug]) }}"
																aria-label="Read {{ $blog->title }}"></a>
														</div>
														<div class="pbmit-meta-date-wrapper pbmit-meta-line">
															<span class="pbmit-post-date">
																<span
																	class="pbmit-date">{{ $blog->date ? $blog->date->format('d') : '' }}</span>
																<span
																	class="pbmit-month">{{ $blog->date ? $blog->date->format('M') : '' }}</span>
															</span>
														</div>
														<div class="pbmit-meta-wraper"
															style="position: relative; transform: none; width: 100%; margin-top: 15px; bottom: auto;">
															<div class="pbmit-meta-author pbmit-meta-line">
																<span class="pbmit-post-author">Admin</span>
															</div>
															<div class="pbmit-meta-category-wrapper pbmit-meta-line">
																<span class="pbmit-meta-category">
																	<a href="/blog-classic" rel="category tag">News</a>
																</span>
															</div>
															<div class="pbmit-meta-comment-wrapper pbmit-meta-line">
																<span class="pbmit-meta-comments">0<span
																		class="pbmit-comment-text">Comment</span></span>
															</div>
														</div>
													</div>
													<div class="pbmit-content-wrapper">
														<h3 class="pbmit-post-title"
															style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 60px;">
															<a
																href="{{ route('frontend.blog-single-details', ['slug' => $blog->slug]) }}">{{ $blog->title }}</a>
														</h3>
														<div class="pbminfotech-box-desc"
															style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
															{!! Str::limit(strip_tags($blog->description), 100) !!}
														</div>
														<div class="pbmit-blog-btn">
															<a class="pbmit-button-inner"
																href="{{ route('frontend.blog-single-details', ['slug' => $blog->slug]) }}"
																aria-label="Read more about {{ $blog->title }}">
																<span class="pbmit-button-text">Read More</span>
																<span class="visually-hidden"> about {{ $blog->title }}</span>
																<span class="pbmit-button-icon">
																	<i class="pbmit-base-icon-right-arrow"></i>
																</span>
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									</article>
								@endforeach
							</div>
						</div>
					</div>
				</section>
				<!-- Blog End -->

			</div>
			<!-- page content End -->

			@include('frontend.partials.footer')

			<!-- JS
		============================================ -->
			<!-- jQuery JS -->

			<!-- Popper JS -->

			<!-- Bootstrap JS -->

			<!-- jquery Waypoints JS -->

			<!-- jquery Appear JS -->

			<!-- Numinate JS -->

			<!-- Slick JS -->

			<!-- Magnific JS -->

			<!-- Circle Progress JS -->

			<!-- countdown JS -->

			<!-- AOS -->

			<!-- GSAP -->

			<!-- Scroll Trigger -->

			<!-- Split Text -->

			<!-- Theia Sticky Sidebar JS -->

			<!-- GSAP Animation -->

			<!-- Welcome Popup Modal -->
			@if(isset($welcomePopup) && $welcomePopup->is_active)
			<div class="modal fade" id="welcomePopupModal" tabindex="-1" aria-hidden="true">
				<div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 900px;">
					<div class="modal-content shadow-lg border-0" style="border-radius: 20px; overflow: hidden; background-color: #ffffff;">
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="position: absolute; right: 20px; top: 20px; z-index: 10; background-color: rgba(255,255,255,0.9); border-radius: 50%; padding: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); transition: all 0.3s ease;"></button>
						<div class="row g-0">
							<!-- Left Side Image -->
							<div class="col-md-5 d-none d-md-block" style="background: url('{{ $welcomePopup->image ? \App\Support\MediaResolver::shortUrl($welcomePopup->image) : '/images/slider-01.jpg' }}') center/cover no-repeat; min-height: 450px;">
							</div>
							
							<!-- Right Side Content -->
							<div class="col-md-7 d-flex align-items-center position-relative">
								<div class="card-body" style="padding: 3rem 4rem 3rem 3rem;">
									@if($welcomePopup->subtitle)
										<div class="d-flex align-items-center mb-3">
											<span style="height: 2px; width: 30px; background-color: #f7a51c; display: inline-block; margin-right: 10px;"></span>
											<h6 class="fw-bold text-uppercase mb-0" style="color: #f7a51c; font-size: 0.85rem; letter-spacing: 1.5px;">{{ $welcomePopup->subtitle }}</h6>
										</div>
									@endif
									
									@if($welcomePopup->title)
										<h2 class="mb-4 fw-bolder" style="color: #121b22; font-size: 2.5rem; line-height: 1.2; text-transform: capitalize;">{{ $welcomePopup->title }}</h2>
									@endif
									
									@if($welcomePopup->content)
										<div class="text-muted mb-5" style="font-size: 1.05rem; line-height: 1.7;">
											{!! $welcomePopup->content !!}
										</div>
									@endif
									
									@if($welcomePopup->button_text && $welcomePopup->button_link)
										<a href="{{ $welcomePopup->button_link }}" class="pbmit-btn">
											<span class="pbmit-button-content-wrapper">
												<span class="pbmit-button-icon">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-next"></i>
												</span>
												<span class="pbmit-button-text">{{ $welcomePopup->button_text }}</span>
											</span>
										</a>
									@endif
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			
			<style>
				#welcomePopupModal {
					z-index: 999999 !important;
				}
				.modal-backdrop {
					z-index: 999998 !important;
				}
				#welcomePopupModal .btn-close:hover {
					background-color: #f7a51c !important;
					transform: rotate(90deg);
				}
				#welcomePopupModal .modal-content {
					animation: popupFadeIn 0.5s ease-out forwards;
				}
				@keyframes popupFadeIn {
					from { opacity: 0; transform: translateY(20px) scale(0.95); }
					to { opacity: 1; transform: translateY(0) scale(1); }
				}
			</style>
			
			<script>
				document.addEventListener("DOMContentLoaded", function() {
					if (!sessionStorage.getItem('omkar_welcome_popup_shown')) {
						setTimeout(function() {
							var welcomeModal = new bootstrap.Modal(document.getElementById('welcomePopupModal'));
							welcomeModal.show();
							sessionStorage.setItem('omkar_welcome_popup_shown', 'true');
						}, 15000); // 15 seconds delay
					}
				});
			</script>
			@endif
			
		</div>
		@php
			ob_end_flush();
		@endphp
</x-layouts.app>