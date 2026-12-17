<x-layouts.app title="Contact Omkar Industries | Ahmedabad" description="Contact Omkar Industries at Plot No.2, Durga Estate, Saijpur Bogha, Naroda Road, Ahmedabad for machinery inquiries.">
@push('schema')
	@include('frontend.partials.breadcrumb-schema', ['items' => [
		['name' => 'Home', 'url' => route('frontend.home')],
		['name' => 'Contact Us', 'url' => url()->current()],
	]])
@endpush
@push('page-css')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
	section.contact-iframe-section {
		width: 100% !important;
		display: block !important;
		clear: both !important;
	}
	section.contact-iframe-section .contact-map-wrapper {
		width: 100% !important;
		max-width: 100% !important;
		display: block !important;
		overflow: hidden !important;
		position: relative !important;
		border-radius: 0 !important;
	}
	section.contact-iframe-section #omkar-contact-map,
	section.contact-iframe-section .mapouter,
	section.contact-iframe-section .gmap_canvas,
	section.contact-iframe-section .gmap_iframe,
	section.contact-iframe-section iframe {
		width: 100% !important;
		max-width: 100% !important;
		min-width: 100% !important;
		height: 450px !important;
		display: block !important;
		border: 0 !important;
		border-radius: 0 !important;
	}
	#omkar-contact-map img {
		max-width: none !important;
	}
	.omkar-map-card {
		position: absolute;
		top: 14px;
		left: 14px;
		z-index: 1000;
		background: #ffffff;
		border-radius: 8px;
		padding: 10px 14px;
		box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
		max-width: 280px;
	}
	.omkar-map-card h6 {
		margin: 0 0 4px;
		font-size: 14px;
		font-weight: 700;
		color: #1e293b;
	}
	.omkar-map-card p {
		margin: 0 0 8px;
		font-size: 12px;
		line-height: 1.4;
		color: #475569;
	}
	.omkar-map-card a {
		display: inline-block;
		font-size: 12px;
		font-weight: 600;
		color: #1a73e8;
		text-decoration: none;
	}
	.omkar-map-card a:hover {
		text-decoration: underline;
	}
	@media (max-width: 767px) {
		section.contact-iframe-section #omkar-contact-map,
		section.contact-iframe-section .mapouter,
		section.contact-iframe-section .gmap_canvas,
		section.contact-iframe-section .gmap_iframe,
		section.contact-iframe-section iframe {
			height: 340px !important;
		}
		.omkar-map-card {
			max-width: 210px;
			padding: 8px 10px;
		}
	}
</style>
@endpush
<div>
	<!-- Page Wrapper -->
	<div class="page-wrapper">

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
								<h1 class="pbmit-tbar-title"> Contact Us</h1>
							</div>
						</div>
						<div class="pbmit-breadcrumb">
							<div class="pbmit-breadcrumb-inner">
								<span>
									<a title="" href="{{ route('frontend.home') }}" class="home"><span>Home</span></a>
								</span>
								<span class="sep"></span>
								<span><span class="post-root post post-post current-item"> Contact Us</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<!-- Contact Us Content -->
		<div class="page-content">

			<!-- Contact Form -->
			<section class="contact-us-section fade-section">
				<div class="container">
					<div class="row align-items-center">
						<div class="col-md-12 col-xl-6">
							<div class="pbmit-heading-subheading">
								<h4 class="pbmit-subtitle">Contact us</h4>
								<h2 class="pbmit-title">Have a project in mind? Get in touch!</h2>
							</div>
						</div>
						<div class="col-md-12 col-xl-6 fid-style-3-wrap pbmit-dark-fid">
							<div class="pbminfotech-ele-fid-style-3">
								<div class="pbmit-fld-contents">
									<div class="pbmit-fid-icon">
										<div class="pbmit-fid-icon-wrapper pbmit-icon-type-icon">
											<svg id="Layer_1" enable-background="new 0 0 55 55" viewBox="0 0 55 55"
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
												data-appear-animation="animateDigits" data-from="0" data-to="2500"
												data-interval="100" data-before="" data-before-style="" data-after=""
												data-after-style="">2500</span>
											<span class="pbmit-fid"><sup>+</sup></span>
										</div>
										<h2 class="pbmit-fid-title"></h2>
										<div class="pbmit-heading-desc">Trusted customers around the world</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row pt-3">
						<div class="col-md-6 full-width-1200">
							@if(session('success'))
								<div class="alert alert-success alert-dismissible fade show" role="alert">
									{{ session('success') }}
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
							@endif
							@if($errors->any())
								<div class="alert alert-danger alert-dismissible fade show" role="alert">
									<ul class="mb-0 ps-3">
										@foreach($errors->all() as $error)
											<li>{{ $error }}</li>
										@endforeach
									</ul>
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
							@endif
							<form class="contact-form left-box" method="post" id="contact-form"
								action="{{ route('frontend.contact-us.submit') }}">
								@csrf
								<div class="row">
									<div class="col-md-6">
										<input type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Full Name *" name="name"
											value="{{ old('name') }}" minlength="2" maxlength="120" required>
									</div>
									<div class="col-md-6">
										<input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Your Email *" name="email"
											value="{{ old('email') }}" maxlength="255" required>
									</div>
									<div class="col-md-6">
										<input type="tel" class="form-control @error('phone') is-invalid @enderror" placeholder="Your Phone *"
											name="phone" value="{{ old('phone') }}" pattern="[0-9+\-\s()]{7,20}" maxlength="20"
											title="Enter a valid phone number (7 to 20 digits)" required>
									</div>
									<div class="col-md-6">
										<input type="text" class="form-control @error('subject') is-invalid @enderror" placeholder="Subject *" name="subject"
											value="{{ old('subject') }}" minlength="2" maxlength="200" required>
									</div>
									<div class="col-md-12">
										<textarea name="message" cols="40" rows="10" class="form-control @error('message') is-invalid @enderror"
											placeholder="Comment *" minlength="5" maxlength="3000" required>{{ old('message') }}</textarea>
									</div>
									<div class="col-md-12">
										@include('partials.math-captcha', ['captchaKey' => 'contact'])
									</div>
									<div class="col-md-12">
										<div class="form-check">
											<input class="form-check-input" type="checkbox">
											<label class="form-check-label">Save my name, email, and website in this
												browser for the next time I comment.</label>
										</div>
									</div>
								</div>
								<button class="pbmit-btn">
									<span class="form-btn-loader d-none">
										<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 100">
											<circle fill="#fff" stroke="#fff" stroke-width="15" r="15" cx="40" cy="50">
												<animate attributeName="opacity" calcMode="spline" dur="2"
													values="1;0;1;" keySplines=".5 0 .5 1;.5 0 .5 1"
													repeatCount="indefinite" begin="-.4"></animate>
											</circle>
											<circle fill="#fff" stroke="#fff" stroke-width="15" r="15" cx="100" cy="50">
												<animate attributeName="opacity" calcMode="spline" dur="2"
													values="1;0;1;" keySplines=".5 0 .5 1;.5 0 .5 1"
													repeatCount="indefinite" begin="-.2"></animate>
											</circle>
											<circle fill="#fff" stroke="#fff" stroke-width="15" r="15" cx="160" cy="50">
												<animate attributeName="opacity" calcMode="spline" dur="2"
													values="1;0;1;" keySplines=".5 0 .5 1;.5 0 .5 1"
													repeatCount="indefinite" begin="0"></animate>
											</circle>
										</svg>
									</span>
									<span class="pbmit-button-content-wrapper">
										<span class="pbmit-button-icon">
											<i class="pbmit-induyst-icon pbmit-induyst-icon-next"></i>
										</span>
										<span class="pbmit-button-text">Send a Message</span>
									</span>
								</button>
								<div class="col-md-12 col-lg-12 message-status mt-3"></div>
							</form>
						</div>
						<div class="col-md-6 full-width-1200">
							<div class="contact-form-right-box pbmit-bg-color-secondary">
								<div class="row pbminfotech-gap-20px">
									<article class="pbmit-miconheading-style-7 col-md-6">
										<div class="pbmit-ihbox-style-7">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-ihbox-wrap">
													<div class="pbmit-ihbox-icon">
														<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
															<svg id="pbmit_06" enable-background="new 0 0 100 100"
																viewBox="0 0 100 100"
																xmlns="http://www.w3.org/2000/svg">
																<path
																	d="m10.5916214 14.8561211c-1.8151474 0-3.4553409.6123381-4.8112335 1.6183224l40.6111831 38.9053859c1.902626 1.8151512 4.854969 1.8151512 6.7575951 0l40.8298836-39.1240768c-1.2902832-.8747683-2.8430023-1.3996325-4.5269318-1.3996325z">
																</path>
																<path
																	d="m97.5 77.095993v-54.1919899c0-1.3777599-.3717728-2.668047-1.0059814-3.8052483l-32.2571488 30.9012414 32.2352753 30.9012489c.6342087-1.137207 1.0278549-2.4274902 1.0278549-3.8052521z">
																</path>
																<path
																	d="m55.7734795 58.1134834c-1.6839333 1.6183281-3.8489876 2.4274902-5.9921722 2.4274902s-4.3301125-.8091621-5.9921722-2.4274902l-5.7297401-5.4891815-32.2790071 30.9012489c1.3558927 1.0059891 2.9960861 1.6183319 4.8112335 1.6183319h78.8604965c1.6839294 0 3.2366486-.5248642 4.5269318-1.3996353l-32.4758339-31.1199379z">
																</path>
																<path
																	d="m2.5000014 22.9040031v54.1701241c0 1.2684174.3280377 2.4493484.8310313 3.4990768l31.9509659-30.5732079-31.9290959-30.5950717c-.5248614 1.0715923-.8529013 2.252533-.8529013 3.4990787z">
																</path>
															</svg>
														</div>
													</div>
													<h2 class="pbmit-element-title">
														Mail us 24/7
													</h2>
												</div>
												<div class="pbmit-ihbox-contents">
													<div class="pbmit-heading-desc">
														<a href="mailto:{{ $generalSetting->contact_email ?? '' }}"
															style="color: inherit;">{{ $generalSetting->contact_email ??
															'info@omkar-industries.com' }}</a>
													</div>
												</div>
											</div>
										</div>
									</article>
									<article class="pbmit-miconheading-style-7 col-md-6">
										<div class="pbmit-ihbox-style-7">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-ihbox-wrap">
													<div class="pbmit-ihbox-icon">
														<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
															<svg clip-rule="evenodd" fill-rule="evenodd" height="512"
																stroke-linejoin="round" stroke-miterlimit="2"
																viewBox="0 0 24 24" width="512"
																xmlns="http://www.w3.org/2000/svg">
																<g id="Icon">
																	<path
																		d="m12 1.25c-3.723 0-6.75 3.054-6.75 6.821 0 1.276.562 2.859 1.38 4.438 1.801 3.477 4.801 6.979 4.801 6.979.142.166.35.262.569.262s.427-.096.569-.262c0 0 3-3.502 4.801-6.979.818-1.579 1.38-3.162 1.38-4.438 0-3.767-3.027-6.821-6.75-6.821zm0 4c-1.518 0-2.75 1.232-2.75 2.75s1.232 2.75 2.75 2.75 2.75-1.232 2.75-2.75-1.232-2.75-2.75-2.75z">
																	</path>
																	<path
																		d="m16.784 17.377c.813.244 1.483.546 1.946.9.3.228.52.451.52.723 0 .16-.091.305-.219.45-.212.239-.527.454-.917.654-1.378.705-3.606 1.146-6.114 1.146s-4.736-.441-6.114-1.146c-.39-.2-.705-.415-.917-.654-.128-.145-.219-.29-.219-.45 0-.272.22-.495.52-.723.463-.354 1.133-.656 1.946-.9.396-.119.621-.538.502-.934-.119-.397-.538-.622-.934-.503-1.238.373-2.2.884-2.778 1.449-.508.495-.756 1.049-.756 1.611 0 .702.397 1.402 1.204 1.986 1.416 1.024 4.26 1.764 7.546 1.764s6.13-.74 7.546-1.764c.807-.584 1.204-1.284 1.204-1.986 0-.562-.248-1.116-.756-1.611-.578-.565-1.54-1.076-2.778-1.449-.396-.119-.815.106-.934.503-.119.396.106.815.502.934z">
																	</path>
																</g>
															</svg>
														</div>
													</div>
													<h2 class="pbmit-element-title">
														Our Location
													</h2>
												</div>
												<div class="pbmit-ihbox-contents">
													<div class="pbmit-heading-desc">
														{!! nl2br(e($generalSetting->contact_address ?? 'Your Address Here')) !!}
													</div>
												</div>
											</div>
										</div>
									</article>
									<article class="pbmit-miconheading-style-7 col-md-6">
										<div class="pbmit-ihbox-style-7">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-ihbox-wrap">
													<div class="pbmit-ihbox-icon">
														<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
															<svg id="Layer_3" height="512" viewBox="0 0 32 32"
																width="512" xmlns="http://www.w3.org/2000/svg"
																data-name="Layer 3">
																<path
																	d="m29.393 23.36c-.874-.733-6-3.979-6.852-3.83-.4.071-.706.412-1.525 1.389a11.687 11.687 0 0 1 -1.244 1.347 10.757 10.757 0 0 1 -2.374-.88 14.7 14.7 0 0 1 -6.784-6.786 10.757 10.757 0 0 1 -.88-2.374 11.687 11.687 0 0 1 1.347-1.244c.976-.819 1.318-1.123 1.389-1.525.149-.854-3.1-5.978-3.83-6.852-.306-.362-.584-.605-.94-.605-1.032 0-5.7 5.772-5.7 6.52 0 .061.1 6.07 7.689 13.791 7.721 7.589 13.73 7.689 13.791 7.689.748 0 6.52-4.668 6.52-5.7 0-.356-.243-.634-.607-.94z">
																</path>
																<path
																	d="m23 15h2a8.009 8.009 0 0 0 -8-8v2a6.006 6.006 0 0 1 6 6z">
																</path>
																<path
																	d="m28 15h2a13.015 13.015 0 0 0 -13-13v2a11.013 11.013 0 0 1 11 11z">
																</path>
															</svg>
														</div>
													</div>
													<h2 class="pbmit-element-title">
														Call US 24/7
													</h2>
												</div>
												<div class="pbmit-ihbox-contents">
													<div class="pbmit-heading-desc">
														{!! nl2br(e($generalSetting->contact_phone ?? 'Your Phone Here')) !!}
													</div>
												</div>
											</div>
										</div>
									</article>
									<article class="pbmit-miconheading-style-7 col-md-6">
										<div class="pbmit-ihbox-style-7">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-ihbox-wrap">
													<div class="pbmit-ihbox-icon">
														<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
															<svg version="1.1" id="pbmit_003"
																xmlns="http://www.w3.org/2000/svg"
																xmlns:xlink="http://www.w3.org/1999/xlink" x="0px"
																y="0px" width="484.951px" height="484.951px"
																viewBox="0 0 484.951 484.951"
																style="enable-background:new 0 0 484.951 484.951;"
																xml:space="preserve">
																<g>
																	<g id="_x31_5_38_">
																		<g>
																			<path
																				d="M118.505,115.332h6.938c10.544,0,19.091-8.55,19.091-19.091V43.558V23.852c0-10.541-8.547-19.09-19.091-19.09h-6.938 c-10.543,0-19.09,8.549-19.09,19.09v19.707v52.682C99.415,106.782,107.962,115.332,118.505,115.332z">
																			</path>
																			<path
																				d="M363.373,114.859h6.938c10.543,0,19.09-8.549,19.09-19.091v-57.21v-15.18c0-10.54-8.547-19.089-19.09-19.089h-6.938 c-10.545,0-19.092,8.549-19.092,19.089v15.18v57.209C344.283,106.31,352.83,114.859,363.373,114.859z">
																			</path>
																			<path
																				d="M453.916,43.558H404.92v57.209c0,19.084-15.525,29.61-34.607,29.61h-6.938c-19.084,0-34.609-15.526-34.609-34.61V43.558 H160.053V96.24c0,19.084-15.525,34.61-34.609,34.61h-6.938c-19.083,0-34.608-15.526-34.608-34.61V43.558H31.036 C13.923,43.558,0,57.481,0,74.595v375.03c0,17.114,13.923,31.037,31.036,31.037h422.88c17.113,0,31.035-13.923,31.035-31.037 V74.595C484.953,57.482,471.029,43.558,453.916,43.558z M453.916,449.625H31.037l-0.001-283.213h422.886l0.016,283.212 C453.936,449.624,453.93,449.625,453.916,449.625z">
																			</path>
																			<path
																				d="M258.498,261.41h55.727c2.209,0,4-1.791,4-4v-48.255c0-2.209-1.791-4-4-4h-55.727c-2.209,0-4,1.791-4,4v48.255 C254.498,259.619,256.289,261.41,258.498,261.41z">
																			</path>
																			<path
																				d="M349.443,261.41h55.727c2.209,0,4-1.791,4-4v-48.255c0-2.209-1.791-4-4-4h-55.727c-2.209,0-4,1.791-4,4v48.255 C345.443,259.619,347.234,261.41,349.443,261.41z">
																			</path>
																			<path
																				d="M76.611,340.41h55.726c2.209,0,4-1.791,4-4v-48.256c0-2.209-1.791-4-4-4H76.611c-2.209,0-4,1.791-4,4v48.256 C72.611,338.619,74.402,340.41,76.611,340.41z">
																			</path>
																			<path
																				d="M167.555,340.41h55.726c2.209,0,4-1.791,4-4v-48.256c0-2.209-1.791-4-4-4h-55.726c-2.209,0-4,1.791-4,4v48.256 C163.555,338.619,165.346,340.41,167.555,340.41z">
																			</path>
																			<path
																				d="M258.499,340.41h55.726c2.209,0,4-1.791,4-4v-48.256c0-2.209-1.791-4-4-4h-55.726c-2.209,0-4,1.791-4,4v48.256 C254.499,338.619,256.29,340.41,258.499,340.41z">
																			</path>
																			<path
																				d="M349.443,340.41h55.727c2.209,0,4-1.791,4-4v-48.256c0-2.209-1.791-4-4-4h-55.727c-2.209,0-4,1.791-4,4v48.256 C345.443,338.619,347.234,340.41,349.443,340.41z">
																			</path>
																			<path
																				d="M132.337,363.154H76.612c-2.209,0-4,1.791-4,4v48.256c0,2.209,1.791,4,4,4h55.726c2.209,0,4-1.791,4-4v-48.256 C136.337,364.945,134.546,363.154,132.337,363.154z">
																			</path>
																			<path
																				d="M223.282,363.154h-55.726c-2.209,0-4,1.791-4,4v48.256c0,2.209,1.791,4,4,4h55.726c2.209,0,4-1.791,4-4v-48.256 C227.282,364.945,225.491,363.154,223.282,363.154z">
																			</path>
																			<path
																				d="M314.227,363.154H258.5c-2.209,0-4,1.791-4,4v48.256c0,2.209,1.791,4,4,4h55.727c2.209,0,4-1.791,4-4v-48.256 C318.227,364.945,316.436,363.154,314.227,363.154z">
																			</path>
																			<path
																				d="M405.17,363.154h-55.727c-2.209,0-4,1.791-4,4v48.256c0,2.209,1.791,4,4,4h55.727c2.209,0,4-1.791,4-4v-48.256 C409.17,364.945,407.379,363.154,405.17,363.154z">
																			</path>
																		</g>
																	</g>
																</g>
															</svg>
														</div>
													</div>
													<h2 class="pbmit-element-title">
														Working Days
													</h2>
												</div>
												<div class="pbmit-ihbox-contents">
													<div class="pbmit-heading-desc">
														{!! nl2br(e($generalSetting->working_days ?? 'Mon to Fri - 09am to 06pm')) !!}
													</div>
												</div>
											</div>
										</div>
									</article>
								</div>
								<div class="pbmit-social-links-bg pbmit-bg-color-global">
									<div class="row align-items-center">
										<div class="col-md-6">
											<h6 class="pbmit-heading-title">Connect with social media :</h6>
										</div>
										<div class="col-md-6 text-md-end text-center">
											<ul class="pbmit-social-links">
												@if($footerSetting && $footerSetting->facebook_link)
													<li class="pbmit-social-li pbmit-social-facebook">
														<a title="Facebook" href="{{ $footerSetting->facebook_link }}"
															target="_blank">
															<span><i class="pbmit-base-icon-facebook-f"></i></span>
														</a>
													</li>
												@endif
												@if($footerSetting && $footerSetting->twitter_link)
													<li class="pbmit-social-li pbmit-social-twitter">
														<a title="Twitter" href="{{ $footerSetting->twitter_link }}"
															target="_blank">
															<span><i class="pbmit-base-icon-twitter-2"></i></span>
														</a>
													</li>
												@endif
												@if($footerSetting && $footerSetting->linkedin_link)
													<li class="pbmit-social-li pbmit-social-linkedin">
														<a title="LinkedIn" href="{{ $footerSetting->linkedin_link }}"
															target="_blank">
															<span><i class="pbmit-base-icon-linkedin-in"></i></span>
														</a>
													</li>
												@endif
												@if($footerSetting && $footerSetting->instagram_link)
													<li class="pbmit-social-li pbmit-social-instagram">
														<a title="Instagram" href="{{ $footerSetting->instagram_link }}"
															target="_blank">
															<span><i class="pbmit-base-icon-instagram"></i></span>
														</a>
													</li>
												@endif
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- Contact Form End -->

			@if(isset($countryContacts) && $countryContacts->count() > 0)
			<!-- Global Presence / Country Contacts Section Start -->
			<style>
				.country-contact-card {
					position: relative;
					background: #ffffff;
					border: 1px solid #e8ecf2 !important;
					border-radius: 16px !important;
					box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
					transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
					overflow: hidden;
					display: flex;
					flex-direction: column;
				}
				.country-contact-card::before {
					content: '';
					position: absolute;
					top: 0;
					left: 0;
					right: 0;
					height: 3px;
					background: linear-gradient(90deg, #d48806 0%, #f5c05c 100%);
					opacity: 0.85;
					transition: height 0.3s ease;
				}
				.country-contact-card:hover {
					transform: translateY(-6px);
					box-shadow: 0 16px 36px rgba(212, 136, 6, 0.12) !important;
					border-color: #ffd77c !important;
				}
				.country-contact-card:hover::before {
					height: 4px;
				}
				.country-icon-circle {
					width: 42px;
					height: 42px;
					min-width: 42px;
					border-radius: 50%;
					display: flex;
					align-items: center;
					justify-content: center;
					font-size: 16px;
				}
				.country-contact-card a:hover {
					color: #d48806 !important;
				}
			</style>
			<section class="country-contacts-section py-5">
				<div class="container">
					<div class="row text-center mb-5">
						<div class="col-12">
							<div class="pbmit-heading-subheading text-center">
								<h4 class="pbmit-subtitle">Global Presence</h4>
								<h2 class="pbmit-title">Our International Offices & Contacts</h2>
							</div>
						</div>
					</div>
					<div class="row g-4 justify-content-center">
						@foreach($countryContacts as $contact)
							<div class="col-md-6 col-lg-4 d-flex">
								<div class="country-contact-card w-100 p-4">
									
									<!-- Country Header (Logo & Name) -->
									<div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
										<div class="d-flex align-items-center">
											@if($contact->logo)
												<div class="me-3 rounded-2 border overflow-hidden d-flex align-items-center justify-content-center bg-white shadow-sm"
													 style="width: 56px; height: 40px; min-width: 56px; border-color: #e2e8f0 !important; padding: 2px;">
													<img src="{{ \App\Support\MediaResolver::shortUrl($contact->logo) }}" alt="{{ $contact->country_name }}"
														 style="max-height: 100%; max-width: 100%; object-fit: contain;" loading="lazy" decoding="async">
												</div>
											@else
												<div class="me-3 rounded-circle d-flex align-items-center justify-content-center"
													 style="width: 46px; height: 46px; min-width: 46px; background: #fff8e8; color: #d48806; border: 1px solid #ffe6a6;">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-location-1" style="font-size: 20px;"></i>
												</div>
											@endif
											<div>
												<h4 class="mb-0 fw-bold" style="font-size: 1.25rem; color: #1e293b;">{{ $contact->country_name }}</h4>
												<span style="font-size: 12px; color: #64748b; font-weight: 500;">Branch Office</span>
											</div>
										</div>
										<span class="badge" style="background: rgba(212, 136, 6, 0.12); color: #d48806; font-size: 11px; padding: 5px 10px; border-radius: 20px; font-weight: 600;">
											Active
										</span>
									</div>

									<!-- Info items in card body -->
									<div class="card-info-body flex-grow-1">
										@if($contact->address)
											<div class="d-flex mb-3">
												<div class="country-icon-circle me-3" style="background: #fff8e6; color: #d48806;">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-location-1"></i>
												</div>
												<div class="pt-1">
													<span class="d-block text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px; color: #94a3b8;">Address</span>
													<div style="color: #334155; font-size: 14px; line-height: 1.5; font-weight: 500;">
														{!! nl2br(e($contact->address)) !!}
													</div>
												</div>
											</div>
										@endif

										@if($contact->phone)
											<div class="d-flex mb-3">
												<div class="country-icon-circle me-3" style="background: #eff6ff; color: #0284c7;">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-telephone"></i>
												</div>
												<div class="pt-1">
													<span class="d-block text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px; color: #94a3b8;">Phone</span>
													<a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}" class="fw-semibold text-decoration-none" style="color: #1e293b; font-size: 15px; transition: color 0.2s;">
														{{ $contact->phone }}
													</a>
												</div>
											</div>
										@endif

										@if($contact->email)
											<div class="d-flex">
												<div class="country-icon-circle me-3" style="background: #f0fdf4; color: #16a34a;">
													<i class="pbmit-induyst-icon pbmit-induyst-icon-mail"></i>
												</div>
												<div class="pt-1">
													<span class="d-block text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px; color: #94a3b8;">Email</span>
													<a href="mailto:{{ $contact->email }}" class="fw-medium text-decoration-none text-break" style="color: #1e293b; font-size: 14px; transition: color 0.2s;">
														{{ $contact->email }}
													</a>
												</div>
											</div>
										@endif
									</div>

								</div>
							</div>
						@endforeach
					</div>
				</div>
			</section>
			<!-- Global Presence / Country Contacts Section End -->
			@endif

			<!-- Iframe -->
			<section class="contact-iframe-section section-lgb">
				<div class="container-fluid px-0">
					<div class="contact-map-wrapper">
						@if($generalSetting && $generalSetting->map_iframe)
							{!! $generalSetting->map_iframe !!}
						@else
							@php
								$rawAddress = strip_tags($generalSetting->contact_address ?? '');
								$cleanAddress = trim(preg_replace('/\s+/', ' ', $rawAddress));
								$mapQuery = urlencode('Omkar Industries, ' . $cleanAddress);
							@endphp
							<div id="omkar-contact-map" style="width: 100%; height: 450px;"></div>
							<div class="omkar-map-card">
								<h6>Omkar Industries</h6>
								@if($cleanAddress !== '')
									<p>{{ $cleanAddress }}</p>
								@endif
								<a href="https://www.google.com/maps/search/?api=1&query={{ $mapQuery }}" target="_blank" rel="noopener noreferrer">
									Open in Google Maps &rarr;
								</a>
							</div>
						@endif
					</div>
				</div>
			</section>
			<!-- Iframe End-->

		</div>
		<!-- Contact Us Content End -->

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

		<!-- Form Validator -->

		<!-- Scripts JS -->
	</div>
@push('page-js')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
	document.addEventListener('DOMContentLoaded', function () {
		var mapEl = document.getElementById('omkar-contact-map');
		if (!mapEl || typeof L === 'undefined') return;

		var defaultLat = 23.0685;
		var defaultLng = 72.6480;

		var map = L.map(mapEl, {
			center: [defaultLat, defaultLng],
			zoom: 16,
			scrollWheelZoom: false,
			zoomControl: false
		});

		L.control.zoom({ position: 'topright' }).addTo(map);

		L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
			maxZoom: 20,
			attribution: '&copy; Google Maps'
		}).addTo(map);

		var marker = L.marker([defaultLat, defaultLng]).addTo(map);
		marker.bindPopup('<strong>Omkar Industries</strong>');

		var addressQuery = @json($cleanAddress ?? '');
		if (addressQuery) {
			fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(addressQuery))
				.then(function (r) { return r.json(); })
				.then(function (results) {
					if (Array.isArray(results) && results.length > 0) {
						var lat = parseFloat(results[0].lat);
						var lon = parseFloat(results[0].lon);
						if (!Number.isNaN(lat) && !Number.isNaN(lon)) {
							map.setView([lat, lon], 16);
							marker.setLatLng([lat, lon]);
						}
					}
				})
				.catch(function () {});
		}

		window.addEventListener('resize', function () {
			map.invalidateSize();
		});
		setTimeout(function () {
			map.invalidateSize();
		}, 250);
	});
</script>
@endpush
</x-layouts.app>

