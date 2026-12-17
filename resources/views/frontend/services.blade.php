@php
	$catTitle = (isset($parent) ? $parent->title : 'Our Products') . ' | Omkar Industries';
	$catDesc = isset($parent) && !empty($parent->description)
		? \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($parent->description))), 155, '')
		: 'Browse vertical band saws, horizontal band saws, portable sawmills, and woodworking machinery by Omkar Industries.';
@endphp
<x-layouts.app :title="$catTitle" :description="$catDesc">
@push('schema')
	@include('frontend.partials.breadcrumb-schema', ['items' => [
		['name' => 'Home', 'url' => route('frontend.home')],
		['name' => isset($parent) ? $parent->title : 'Products', 'url' => url()->current()],
	]])
@endpush
	<div>
		<div class="page-wrapper">
			<header class="site-header pbmit-header-style-1" id="masthead">
				@include('frontend.partials.header')
			</header>

			<div class="pbmit-title-bar-wrapper">
				<div class="container">
					<div class="pbmit-title-bar-content">
						<div class="pbmit-title-bar-content-inner">
							<div class="pbmit-tbar">
								<div class="pbmit-tbar-inner container">
									<h1 class="pbmit-tbar-title">{{ isset($parent) ? $parent->title : 'Our Products' }}</h1>
								</div>
							</div>
							<div class="pbmit-breadcrumb">
								<div class="pbmit-breadcrumb-inner">
									<span>
										<a href="{{ route('frontend.home') }}" class="home"><span>Home</span></a>
									</span>
									<span class="sep"></span>
									<span><span class="post-root post post-post current-item">{{ isset($parent) ? $parent->title : 'Our Products' }}</span></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="page-content">
				<section class="section-md">
					<div class="container">
						@if(isset($products) && count($products) > 0)
							@php
								$defaultSettings = \App\Models\GeneralSetting::first();
								$gridSetting = $defaultSettings->product_grid_columns ?? 3;
								$gridClass = $gridSetting == 2 ? 'col-md-6 col-lg-6' : ($gridSetting == 4 ? 'col-md-6 col-lg-3' : 'col-md-6 col-lg-4');
							@endphp
							<div class="row pbmit-element-posts-wrapper">
								@foreach($products as $product)
									@php
										$productUrl = route('product-details', ['slug' => $product->slug]);
									@endphp
									<div class="{{ $gridClass }} mb-3">
										<article class="pbmit-service-style-1">
											<div class="pbminfotech-post-item">
												<div class="pbmit-box-content-wrap">
													<div class="pbmit-image-wrap">
														<div class="pbmit-featured-img-wrapper">
															<div class="pbmit-featured-wrapper">
																<img src="{{ ($product->image && file_exists(storage_path('app/public/' . $product->image))) ? \App\Support\MediaResolver::shortUrl($product->image) : ($defaultSettings && $defaultSettings->default_product_image ? \App\Support\MediaResolver::shortUrl($defaultSettings->default_product_image) : '/images/service-01.jpg') }}"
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
															<p>{!! \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($product->short_description ?? $product->content ?? 'Discover our premium quality product designed for excellence and reliability.')), 85) !!}</p>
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
						@else
							<div class="text-center py-5">
								<h3>No products found.</h3>
							</div>
						@endif
					</div>
				</section>
			</div>

			@include('frontend.partials.footer')
		</div>
	</div>
</x-layouts.app>
