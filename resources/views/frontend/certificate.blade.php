<x-layouts.app>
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
									<h1 class="pbmit-tbar-title"> Certificates</h1>
								</div>
							</div>
							<div class="pbmit-breadcrumb">
								<div class="pbmit-breadcrumb-inner">
									<span>
										<a title="" href="{{ route('frontend.home') }}"
											class="home"><span>Home</span></a>
									</span>
									<span class="sep"></span>
									<span><span class="post-root post post-post current-item">
											Certificates</span></span>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- Title Bar End-->

			<div class="page-content">

				<!-- Certificates Grid Col 3 -->
				<section class="section-md">
					<div class="container">
						<div class="pbmit-heading-subheading text-center">
							<h4 class="pbmit-subtitle">Certificates</h4>
							<h2 class="pbmit-title">Our World-Class <br> Industry Certifications</h2>
						</div>
						<div class="row pbmit-element-posts-wrapper">
							<article class="col-md-6 col-lg-4 mb-4">
								<div
									style="background: #fff; border: 1px solid #eaeaea; border-radius: 15px; padding: 15px; height: 100%; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
									<div style="border-radius: 10px; overflow: hidden; margin-bottom: 20px;">
										<img src="{{ asset('frontend/images/portfolio/portfolio-01.jpg') }}"
											class="img-fluid w-100" alt="Certificate 1"
											style="object-fit: cover; border-radius: 10px;" loading="lazy" decoding="async">
									</div>
									<div class="pbmit-ihbox-contents">
										<h2 class="pbmit-element-title" style="font-size: 22px; margin-bottom: 5px;">
											ISO 9001
										</h2>
										<div class="pbmit-heading-desc" style="color: #666;">Quality Management Standard
										</div>
									</div>
								</div>
							</article>
							<article class="col-md-6 col-lg-4 mb-4">
								<div
									style="background: #fff; border: 1px solid #eaeaea; border-radius: 15px; padding: 15px; height: 100%; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
									<div style="border-radius: 10px; overflow: hidden; margin-bottom: 20px;">
										<img src="{{ asset('frontend/images/portfolio/portfolio-02.jpg') }}"
											class="img-fluid w-100" alt="Certificate 2"
											style="object-fit: cover; border-radius: 10px;" loading="lazy" decoding="async">
									</div>
									<div class="pbmit-ihbox-contents">
										<h2 class="pbmit-element-title" style="font-size: 22px; margin-bottom: 5px;">
											ISO 14001
										</h2>
										<div class="pbmit-heading-desc" style="color: #666;">Environmental Management
										</div>
									</div>
								</div>
							</article>
							<article class="col-md-6 col-lg-4 mb-4">
								<div
									style="background: #fff; border: 1px solid #eaeaea; border-radius: 15px; padding: 15px; height: 100%; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
									<div style="border-radius: 10px; overflow: hidden; margin-bottom: 20px;">
										<img src="{{ asset('frontend/images/portfolio/portfolio-03.jpg') }}"
											class="img-fluid w-100" alt="Certificate 3"
											style="object-fit: cover; border-radius: 10px;" loading="lazy" decoding="async">
									</div>
									<div class="pbmit-ihbox-contents">
										<h2 class="pbmit-element-title" style="font-size: 22px; margin-bottom: 5px;">
											ISO 45001
										</h2>
										<div class="pbmit-heading-desc" style="color: #666;">Health & Safety
											Certification</div>
									</div>
								</div>
							</article>
							<article class="col-md-6 col-lg-4 mb-4">
								<div
									style="background: #fff; border: 1px solid #eaeaea; border-radius: 15px; padding: 15px; height: 100%; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
									<div style="border-radius: 10px; overflow: hidden; margin-bottom: 20px;">
										<img src="{{ asset('frontend/images/portfolio/portfolio-04.jpg') }}"
											class="img-fluid w-100" alt="Certificate 4"
											style="object-fit: cover; border-radius: 10px;" loading="lazy" decoding="async">
									</div>
									<div class="pbmit-ihbox-contents">
										<h2 class="pbmit-element-title" style="font-size: 22px; margin-bottom: 5px;">
											CE Mark
										</h2>
										<div class="pbmit-heading-desc" style="color: #666;">European Conformity</div>
									</div>
								</div>
							</article>
							<article class="col-md-6 col-lg-4 mb-4">
								<div
									style="background: #fff; border: 1px solid #eaeaea; border-radius: 15px; padding: 15px; height: 100%; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
									<div style="border-radius: 10px; overflow: hidden; margin-bottom: 20px;">
										<img src="{{ asset('frontend/images/portfolio/portfolio-05.jpg') }}"
											class="img-fluid w-100" alt="Certificate 5"
											style="object-fit: cover; border-radius: 10px;" loading="lazy" decoding="async">
									</div>
									<div class="pbmit-ihbox-contents">
										<h2 class="pbmit-element-title" style="font-size: 22px; margin-bottom: 5px;">
											Global Award
										</h2>
										<div class="pbmit-heading-desc" style="color: #666;">Excellence in Engineering
										</div>
									</div>
								</div>
							</article>
							<article class="col-md-6 col-lg-4 mb-4">
								<div
									style="background: #fff; border: 1px solid #eaeaea; border-radius: 15px; padding: 15px; height: 100%; text-align: center; box-shadow: 0 5px 15px rgba(0,0,0,0.03);">
									<div style="border-radius: 10px; overflow: hidden; margin-bottom: 20px;">
										<img src="{{ asset('frontend/images/portfolio/portfolio-06.jpg') }}"
											class="img-fluid w-100" alt="Certificate 6"
											style="object-fit: cover; border-radius: 10px;" loading="lazy" decoding="async">
									</div>
									<div class="pbmit-ihbox-contents">
										<h2 class="pbmit-element-title" style="font-size: 22px; margin-bottom: 5px;">
											Industry Leader
										</h2>
										<div class="pbmit-heading-desc" style="color: #666;">Innovation & Technology
										</div>
									</div>
								</div>
							</article>
						</div>
					</div>
				</section>
				<!-- Certificates Grid Col 3 End -->

			</div>

			@include('frontend.partials.footer')

		</div>
</x-layouts.app>