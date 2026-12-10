@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'PT. Frosta Inti Kreasi') . ' - Solusi Konstruksi & Infrastruktur')

@section('page_css')
<link rel="stylesheet" href="{{ asset('assets/css/fixs-home.css') }}">
@endsection

@section('content')
<div data-elementor-type="wp-page" data-elementor-id="105" class="elementor elementor-105" data-elementor-post-type="page">
						<section class="elementor-section elementor-top-section elementor-element elementor-element-5b33ad1e elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="5b33ad1e" data-element_type="section" data-settings='{"background_background":"classic"}'>
<!-- Full-Width Background Slider with 3 Transition Slides -->
<div class="hero-bg-slider-wrapper">
    <div class="hero-bg-slide slide-1 active" style="background-image: url('/assets/images/futuristic-building-with-sunset-sun-reflecting-on-metal-closeup-e1652075136812.jpg');"></div>
    <div class="hero-bg-slide slide-2" style="background-image: url('/assets/images/modern-architecture-national-museum-of-qatar-futuristic-building-exterior-city-architectural-desert-e1652164666859.jpg');"></div>
    <div class="hero-bg-slide slide-3" style="background-image: url('/assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236-1536x1024.jpg');"></div>
    <div class="hero-bg-overlay"></div>
    <!-- Slide Pagination Dots -->
    <div class="hero-slider-dots">
        <span class="hero-dot active" data-index="0"></span>
        <span class="hero-dot" data-index="1"></span>
        <span class="hero-dot" data-index="2"></span>
    </div>
</div>
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-24b3a9d6" data-id="24b3a9d6" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-19f121bd elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="19f121bd" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-50782d2" data-id="50782d2" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-516861da elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-heading" data-id="516861da" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":100}' data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">/01</h1>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-71d399df" data-id="71d399df" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5e5d1d99 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="5e5d1d99" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":200}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_1_6aa17baa2fa91"><div class="heading-section-title  display-inline-block"><h1 class="heading-title">{{ $pageSections['hero_title'] ?? 'Konstruksi Berkualitas dengan Hasil Terbaik' }}</h1></div><div class="heading-section-description"><p>{{ $pageSections['hero_description'] ?? 'Kami menyediakan layanan konstruksi profesional dengan material terbaik dan teknik modern untuk memastikan hasil yang kokoh dan tahan lama.' }}</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-5de5251a animated-slow  elementor-widget elementor-widget-jkit_dual_button" data-id="5de5251a" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":300}' data-widget_type="jkit_dual_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-dual-button jeg_module_105_2_6aa17baa32a33"><div class="jkit-dual-button-wrapper"><a href="{{ route('contact') }}" class="jkit-dual-btn jkit-dual-button-one icon-position-after">GET A QUOTE<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a><a href="{{ route('about') }}" class="jkit-dual-btn jkit-dual-button-two">LEARN MORE</a></div></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-34cb0a39" data-id="34cb0a39" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
				<div class="elementor-element elementor-element-32b6b0fc animated-slow elementor-widget elementor-widget-image" data-id="32b6b0fc" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="image.default">
				<div class="elementor-widget-container">
					<img decoding="async" width="1702" height="2560" src="/assets/images/header-main-scaled.jpg" class="attachment-full size-full wp-image-212" alt="Hero Excavator Construction Image">
				</div>
				</div>
			</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-f7b8fd1 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="f7b8fd1" data-element_type="section" data-settings='{"background_background":"classic"}'>
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-34fb95d3 animated-slow " data-id="34fb95d3" data-element_type="column" data-settings='{"animation":"fadeInLeft"}'>
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-3624d3cd elementor-widget elementor-widget-image" data-id="3624d3cd" data-element_type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img loading="lazy" decoding="async" width="1280" height="1920" src="/assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535.jpg" class="attachment-full size-full wp-image-30" alt="" srcset="/assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535.jpg 1280w, /assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535-200x300.jpg 200w, /assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535-683x1024.jpg 683w, /assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535-768x1152.jpg 768w, /assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535-1024x1536.jpg 1024w" sizes="(max-width: 1280px) 100vw, 1280px">															</div>
				</div>
				<div class="elementor-element elementor-element-6af27efa elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="6af27efa" data-element_type="widget" data-widget_type="divider.default">
				<div class="elementor-widget-container">
							<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-6aa2f9a0" data-id="6aa2f9a0" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-33c91307 animated-slow jkit-equal-height-disable  elementor-widget elementor-widget-jkit_icon_box" data-id="33c91307" data-element_type="widget" data-settings='{"_animation":"fadeInUp","_animation_delay":100}' data-widget_type="jkit_icon_box.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-icon-box icon-position- elementor-animation- jeg_module_105_3_6aa17baa38ebf"><div class="jkit-icon-box-wrapper hover-from-left"><div class="icon-box icon-box-header elementor-animation-float"><div class="icon style-color"><i aria-hidden="true" class="jki jki-award-solid"></i></div></div><div class="icon-box icon-box-body">
                <h3 class="title">BEST QUALITY</h3><p class="icon-box-description">Kami menghadirkan produk dengan kualitas terbaik, menggunakan bahan pilihan dan proses produksi yang ketat untuk memastikan ketahanan dan keunggulan</p>
            </div>
            
            </div></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-top-column elementor-element elementor-element-1609654e" data-id="1609654e" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5509bf51 animated-slow jkit-equal-height-disable  elementor-widget elementor-widget-jkit_icon_box" data-id="5509bf51" data-element_type="widget" data-settings='{"_animation":"fadeInUp","_animation_delay":200}' data-widget_type="jkit_icon_box.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-icon-box icon-position- elementor-animation- jeg_module_105_4_6aa17baa39a5b"><div class="jkit-icon-box-wrapper hover-from-left"><div class="icon-box icon-box-header elementor-animation-float"><div class="icon style-color"><i aria-hidden="true" class="jki jki-award-line"></i></div></div><div class="icon-box icon-box-body">
                <h3 class="title">PROFESSIONAL</h3><p class="icon-box-description">Tim kami terdiri dari tenaga ahli berpengalaman yang siap memberikan solusi terbaik dengan layanan profesional di setiap proyek.</p>
            </div>
            
            </div></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-646e9e93 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="646e9e93" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-5b1a56fa" data-id="5b1a56fa" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-6c9d998b elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_fun_fact" data-id="6c9d998b" data-element_type="widget" data-settings='{"_animation":"fadeInUp","_animation_delay":100}' data-widget_type="jkit_fun_fact.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-fun-fact align-center hover-from-left elementor-animation- jeg_module_105_5_6aa17baa3c29d"><div class="fun-fact-inner">
            <div class="content">
                <div class="number-wrapper"><span class="prefix"></span>
        <span class="number" data-value="100" data-animation-duration="3500">0</span>
        <span class="suffix"></span><sup class="super">+</sup></div>
                <h2 class="title">CLIENTS</h2>
            </div>
        </div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-62da7468 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_fun_fact" data-id="62da7468" data-element_type="widget" data-settings='{"_animation":"fadeInUp","_animation_delay":200}' data-widget_type="jkit_fun_fact.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-fun-fact align-center hover-from-left elementor-animation- jeg_module_105_6_6aa17baa3ca94"><div class="fun-fact-inner">
            <div class="content">
                <div class="number-wrapper"><span class="prefix"></span>
        <span class="number" data-value="241" data-animation-duration="3500">0</span>
        <span class="suffix"></span><sup class="super">+</sup></div>
                <h2 class="title">PROJECT COMPLETE</h2>
            </div>
        </div></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-7a0719c4" data-id="7a0719c4" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-48f6b409 animated-slow elementor-section-boxed elementor-section-height-default elementor-section-height-default " data-id="48f6b409" data-element_type="section" data-settings='{"animation":"fadeInRight","animation_delay":300}'>
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-158b89d6" data-id="158b89d6" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-66de9cc elementor-widget__width-auto elementor-widget elementor-widget-heading" data-id="66de9cc" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">/02</h1>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-22421855" data-id="22421855" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-6dc0676d elementor-widget__width-auto elementor-widget elementor-widget-jkit_heading" data-id="6dc0676d" data-element_type="widget" data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_7_6aa17baa3d439"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">WELCOME TO FIXS CONSTRUCTION</h2></div><div class="heading-section-description"><p>PT. Frosta Inti Kreasi (FIXS) adalah mitra terpercaya dalam solusi konstruksi dan infrastruktur. Kami menyediakan layanan profesional mulai dari konsultasi, pembangunan dan perbaikan jalan, pembuatan saluran dan drainase, pemasangan panel beton &amp; road barrier, hingga pekerjaan tanah dan urugan.</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-4c160f56 elementor-widget elementor-widget-jkit_button" data-id="4c160f56" data-element_type="widget" data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_8_6aa17baa3f8bf"><a href="{{ route('about') }}" class="jkit-button-wrapper">ABOUT US<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-236e7ef9 elementor-section-full_width elementor-section-height-default elementor-section-height-default" data-id="236e7ef9" data-element_type="section" data-settings='{"background_background":"classic"}'>
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-1a3b69f4" data-id="1a3b69f4" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-5d30f96f elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="5d30f96f" data-element_type="widget" data-settings='{"_animation":"fadeInUp"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align-center align-tablet-center align-mobile-center jeg_module_105_9_6aa17baa40419"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">OUR BEST SERVICES</h2></div><div class="heading-section-description"><p>Kami menghadirkan solusi konstruksi terbaik dengan kualitas tinggi, ketepatan waktu, dan hasil yang memuaskan untuk setiap proyek Anda.</p></div></div>				</div>
				</div>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-6970b453 elementor-section-full_width elementor-section-height-default elementor-section-height-default" data-id="6970b453" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-33112d1b" data-id="33112d1b" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-603f22d5 animated-slow jkit-equal-height-disable  elementor-widget elementor-widget-jkit_icon_box" data-id="603f22d5" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="jkit_icon_box.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-icon-box icon-position- elementor-animation- jeg_module_105_10_6aa17baa411ca"><div class="jkit-icon-box-wrapper hover-from-left hover-gradient"><div class="icon-box icon-box-header elementor-animation-"><div class="icon style-color"><i aria-hidden="true" class="jki jki-Consultancy-light"></i></div></div><div class="icon-box icon-box-body">
                <h3 class="title">Konsultasi</h3><p class="icon-box-description">Memberikan layanan konsultasi profesional untuk perencanaan proyek, pemilihan material terbaik, serta solusi konstruksi yang efisien dan berkualitas.</p><div class="icon-box-button ">
                <div class="btn-wrapper icon-position-after">
                    <a href="" class="icon-box-link" aria-label="LEARN MORE">LEARN MORE<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a>
                </div>
            </div>
            </div>
            
            </div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-4ee8eb12 animated-slow jkit-equal-height-disable  elementor-widget elementor-widget-jkit_icon_box" data-id="4ee8eb12" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":200}' data-widget_type="jkit_icon_box.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-icon-box icon-position- elementor-animation- jeg_module_105_11_6aa17baa4206a"><div class="jkit-icon-box-wrapper hover-from-left hover-gradient"><div class="icon-box icon-box-header elementor-animation-"><div class="icon style-color"><i aria-hidden="true" class="jki jki-pipe-light"></i></div></div><div class="icon-box icon-box-body">
                <h3 class="title">Pembuatan Saluran dan Drainase</h3><p class="icon-box-description">Instalasi U-Ditch precast serta pekerjaan gorong-gorong untuk sistem drainase yang optimal dan tahan lama.</p><div class="icon-box-button ">
                <div class="btn-wrapper icon-position-after">
                    <a href="" class="icon-box-link" aria-label="LEARN MORE">LEARN MORE<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a>
                </div>
            </div>
            </div>
            
            </div></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-65061842" data-id="65061842" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-734f5933 animated-slow jkit-equal-height-disable  elementor-widget elementor-widget-jkit_icon_box" data-id="734f5933" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="jkit_icon_box.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-icon-box icon-position- elementor-animation- jeg_module_105_12_6aa17baa42e01"><div class="jkit-icon-box-wrapper hover-from-left hover-gradient"><div class="icon-box icon-box-header elementor-animation-"><div class="icon style-color"><i aria-hidden="true" class="jki jki-road-solid"></i></div></div><div class="icon-box icon-box-body">
                <h3 class="title">Pembangunan &amp; Perbaikan Jalan</h3><p class="icon-box-description">Melayani pembangunan jalan dengan material berkualitas seperti batu split, paving block K300, dan kanstin beton untuk hasil yang kokoh dan tahan lama.</p><div class="icon-box-button ">
                <div class="btn-wrapper icon-position-after">
                    <a href="" class="icon-box-link" aria-label="LEARN MORE">LEARN MORE<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a>
                </div>
            </div>
            </div>
            
            </div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-4ffedbe2 animated-slow jkit-equal-height-disable  elementor-widget elementor-widget-jkit_icon_box" data-id="4ffedbe2" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":200}' data-widget_type="jkit_icon_box.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-icon-box icon-position- elementor-animation- jeg_module_105_13_6aa17baa43c5d"><div class="jkit-icon-box-wrapper hover-from-left hover-gradient"><div class="icon-box icon-box-header elementor-animation-"><div class="icon style-color"><i aria-hidden="true" class="jki jki-brickwall-light"></i></div></div><div class="icon-box icon-box-body">
                <h3 class="title">Pemasangan Panel Beton &amp; Road Barrier</h3><p class="icon-box-description">Penyediaan dan pemasangan panel beton polos sebagai pagar pembatas dan road barrier precast untuk keamanan infrastruktur jalan.</p><div class="icon-box-button ">
                <div class="btn-wrapper icon-position-after">
                    <a href="" class="icon-box-link" aria-label="LEARN MORE">LEARN MORE<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a>
                </div>
            </div>
            </div>
            
            </div></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<div class="elementor-element elementor-element-20d0a146 elementor-widget__width-auto elementor-widget elementor-widget-text-editor" data-id="20d0a146" data-element_type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>View More Services</p>								</div>
				</div>
				<div class="elementor-element elementor-element-78e5f09b elementor-widget__width-auto elementor-widget elementor-widget-jkit_button" data-id="78e5f09b" data-element_type="widget" data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_14_6aa17baa453af"><a href="{{ route('services') }}" class="jkit-button-wrapper">Click Here <i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-6d88a19a elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="6d88a19a" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-79863eb0" data-id="79863eb0" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-196d2f55 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="196d2f55" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-38701709" data-id="38701709" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-409d7180 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-heading" data-id="409d7180" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">/03</h1>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-52e1dae6" data-id="52e1dae6" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-6e015555 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="6e015555" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":200}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_15_6aa17baa45f1a"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">OUR PROJECTS</h2></div><div class="heading-section-description"><p>Lihat portofolio kami yang berisi hasil konstruksi unggulan dan profesional.</p></div></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-7f23982c" data-id="7f23982c" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-387d3a7 animated-slow  elementor-widget elementor-widget-jkit_button" data-id="387d3a7" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":300}' data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_16_6aa17baa469d9"><a href="" class="jkit-button-wrapper">VIEW MORE<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-3b5604e7 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="3b5604e7" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-7b224da8" data-id="7b224da8" data-element_type="column" data-settings='{"background_background":"classic"}'>
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-230432e9 animated-slow elementor-widget-divider--view-line  elementor-widget elementor-widget-divider" data-id="230432e9" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":100}' data-widget_type="divider.default">
				<div class="elementor-widget-container">
							<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-477d43e3 elementor-icon-list--layout-inline elementor-align-left elementor-list-item-link-full_width  elementor-widget elementor-widget-icon-list" data-id="477d43e3" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":200}' data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items elementor-inline-items">
							<li class="elementor-icon-list-item elementor-inline-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>						</span>
										<span class="elementor-icon-list-text">Tangerang, Indonesia</span>
									</li>
						</ul>
						</div>
				</div>
				<div class="elementor-element elementor-element-5abf73f7 animated-slow  elementor-widget elementor-widget-image" data-id="5abf73f7" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img loading="lazy" decoding="async" width="1919" height="1278" src="/assets/images/49328-modern-home-e1652148410425.jpg" class="attachment-full size-full wp-image-75" alt="" srcset="/assets/images/49328-modern-home-e1652148410425.jpg 1919w, /assets/images/49328-modern-home-e1652148410425-300x200.jpg 300w, /assets/images/49328-modern-home-e1652148410425-1024x682.jpg 1024w, /assets/images/49328-modern-home-e1652148410425-768x511.jpg 768w, /assets/images/49328-modern-home-e1652148410425-1536x1023.jpg 1536w" sizes="(max-width: 1919px) 100vw, 1919px">															</div>
				</div>
				<div class="elementor-element elementor-element-5ac1afc2 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="5ac1afc2" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_17_6aa17baa475ac"><h4 class="heading-section-subtitle  style-color">INFRASTRUCTURE DEVELOPMENT</h4><div class="heading-section-title  display-inline-block"><h3 class="heading-title">Bridge &amp; Road Construction</h3></div><div class="heading-section-description"><p>Pembangunan jalan dan jembatan berkualitas tinggi untuk mendukung konektivitas yang lebih baik.</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-111a31be elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_button" data-id="111a31be" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_18_6aa17baa48083"><a href="{{ route('services') }}" class="jkit-button-wrapper">VIEW PROJECT<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
				<div class="elementor-element elementor-element-18e99e04 animated-slow elementor-widget-divider--view-line  elementor-widget elementor-widget-divider" data-id="18e99e04" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":200}' data-widget_type="divider.default">
				<div class="elementor-widget-container">
							<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-628e446 elementor-icon-list--layout-inline elementor-align-left animated-slow elementor-list-item-link-full_width  elementor-widget elementor-widget-icon-list" data-id="628e446" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":100}' data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items elementor-inline-items">
							<li class="elementor-icon-list-item elementor-inline-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>						</span>
										<span class="elementor-icon-list-text">Lebak, Indonesia</span>
									</li>
						</ul>
						</div>
				</div>
				<div class="elementor-element elementor-element-254328e4 animated-slow  elementor-widget elementor-widget-image" data-id="254328e4" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img loading="lazy" decoding="async" width="1920" height="1280" src="/assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236.jpg" class="attachment-full size-full wp-image-79" alt="" srcset="/assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236.jpg 1920w, /assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236-300x200.jpg 300w, /assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236-1024x683.jpg 1024w, /assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236-768x512.jpg 768w, /assets/images/contemporary-design-living-houses-modern-luxury-apartments-buildings-e1652152622236-1536x1024.jpg 1536w" sizes="(max-width: 1920px) 100vw, 1920px">															</div>
				</div>
				<div class="elementor-element elementor-element-36242f03 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="36242f03" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_19_6aa17baa48c60"><h4 class="heading-section-subtitle  style-color">INDUSTRIAL FACILITIES</h4><div class="heading-section-title  display-inline-block"><h3 class="heading-title">Manufacturing Plant Construction</h3></div><div class="heading-section-description"><p>industri dengan standar keamanan dan efisiensi tinggi untuk mendukung operasional bisnis.</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-69c245b5 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_button" data-id="69c245b5" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_20_6aa17baa49715"><a href="{{ route('services') }}" class="jkit-button-wrapper">VIEW PROJECT<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-22088bf9" data-id="22088bf9" data-element_type="column" data-settings='{"background_background":"classic"}'>
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-32d380e0 animated-slow  elementor-widget elementor-widget-image" data-id="32d380e0" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img loading="lazy" decoding="async" width="1920" height="1280" src="/assets/images/stylish-composition-of-modern-interior-design-with-rattan-commode-e1652150381900.jpg" class="attachment-full size-full wp-image-84" alt="" srcset="/assets/images/stylish-composition-of-modern-interior-design-with-rattan-commode-e1652150381900.jpg 1920w, /assets/images/stylish-composition-of-modern-interior-design-with-rattan-commode-e1652150381900-300x200.jpg 300w, /assets/images/stylish-composition-of-modern-interior-design-with-rattan-commode-e1652150381900-1024x683.jpg 1024w, /assets/images/stylish-composition-of-modern-interior-design-with-rattan-commode-e1652150381900-768x512.jpg 768w, /assets/images/stylish-composition-of-modern-interior-design-with-rattan-commode-e1652150381900-1536x1024.jpg 1536w" sizes="(max-width: 1920px) 100vw, 1920px">															</div>
				</div>
				<div class="elementor-element elementor-element-2367ed58 animated-slow elementor-widget-divider--view-line  elementor-widget elementor-widget-divider" data-id="2367ed58" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":100}' data-widget_type="divider.default">
				<div class="elementor-widget-container">
							<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-120037ca elementor-icon-list--layout-inline elementor-align-right animated-slow elementor-list-item-link-full_width  elementor-widget elementor-widget-icon-list" data-id="120037ca" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":200}' data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items elementor-inline-items">
							<li class="elementor-icon-list-item elementor-inline-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>						</span>
										<span class="elementor-icon-list-text">Bogor, Indonesia</span>
									</li>
						</ul>
						</div>
				</div>
				<div class="elementor-element elementor-element-69bdeeca elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="69bdeeca" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_21_6aa17baa4a300"><h4 class="heading-section-subtitle  style-color">COMMERCIAL BUILDINGS</h4><div class="heading-section-title  display-inline-block"><h3 class="heading-title">Modern Office Tower</h3></div><div class="heading-section-description"><p> Gedung perkantoran dengan desain inovatif dan fasilitas lengkap untuk kenyamanan bekerja.</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-608328d0 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_button" data-id="608328d0" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_22_6aa17baa4ad1e"><a href="{{ route('services') }}" class="jkit-button-wrapper">VIEW PROJECT<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
				<div class="elementor-element elementor-element-15f9badf animated-slow  elementor-widget elementor-widget-image" data-id="15f9badf" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img loading="lazy" decoding="async" width="720" height="480" src="/assets/images/Untitled-2-2.jpg" class="attachment-full size-full wp-image-431" alt="" srcset="/assets/images/Untitled-2-2.jpg 720w, /assets/images/Untitled-2-2-300x200.jpg 300w" sizes="(max-width: 720px) 100vw, 720px">															</div>
				</div>
				<div class="elementor-element elementor-element-2545f201 animated-slow elementor-widget-divider--view-line  elementor-widget elementor-widget-divider" data-id="2545f201" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":100}' data-widget_type="divider.default">
				<div class="elementor-widget-container">
							<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
						</div>
				</div>
				<div class="elementor-element elementor-element-386bd7b4 elementor-icon-list--layout-inline elementor-align-right animated-slow elementor-list-item-link-full_width  elementor-widget elementor-widget-icon-list" data-id="386bd7b4" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":200}' data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items elementor-inline-items">
							<li class="elementor-icon-list-item elementor-inline-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>						</span>
										<span class="elementor-icon-list-text">Jakbar, Indonesia</span>
									</li>
						</ul>
						</div>
				</div>
				<div class="elementor-element elementor-element-210c6c4d elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="210c6c4d" data-element_type="widget" data-settings='{"_animation":"fadeInRight"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_23_6aa17baa4b81c"><h4 class="heading-section-subtitle  style-color">RESIDENTIAL DEVELOPMENT</h4><div class="heading-section-title  display-inline-block"><h3 class="heading-title"> Smart Housing Complex</h3></div><div class="heading-section-description"><p>perumahan modern yang mengutamakan kenyamanan dan efisiensi energi.</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-64b44880 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_button" data-id="64b44880" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_24_6aa17baa4c225"><a href="{{ route('services') }}" class="jkit-button-wrapper">VIEW PROJECT<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-54334f76 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="54334f76" data-element_type="section" data-settings='{"background_background":"classic"}'>
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-41cf46d2" data-id="41cf46d2" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-44efc289 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="44efc289" data-element_type="widget" data-settings='{"_animation":"fadeInUp"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align-center align-tablet-center align-mobile-center jeg_module_105_25_6aa17baa4cd18"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">OUR CLIENT TESTIMONIALS</h2></div><div class="heading-section-description"><p>Kami sangat puas dengan hasil konstruksi yang diberikan. Tim yang profesional, kualitas tinggi, dan pengerjaan tepat waktu.</p></div></div>				</div>
				</div>
				<div class="fixs-testimonial-layout-container">
					<!-- Left: Testimonials Slider -->
					<div class="fixs-testimonial-slider-column animated-slow elementor-invisible" data-settings='{"_animation":"fadeInLeft","_animation_delay":200}'>
						<div class="fixs-testimonial-card-wrapper">
							<div class="fixs-testimonial-slides-box">
								<!-- Slide 1: Dina Ayu Lestari (Matching reference image) -->
								<div class="fixs-testimonial-slide active" data-slide="0">
									<div class="fixs-test-quote-text">
										<p>Tim Fixs sangat profesional dan detail dalam pengerjaan. Setiap tahapan dikomunikasikan dengan baik, sehingga proyek berjalan lancar tanpa hambatan.</p>
									</div>
									<div class="fixs-test-rating-stars">
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-half-solid"></i>
									</div>
									<div class="fixs-test-author-row">
										<div class="fixs-test-avatar">
											<img loading="lazy" decoding="async" width="150" height="150" src="/assets/images/dinaayulestari-150x150.jpg" alt="Dina Ayu Lestari">
										</div>
										<div class="fixs-test-author-info">
											<h4 class="fixs-test-author-name">DINA AYU LESTARI</h4>
											<span class="fixs-test-author-role">Manajer Proyek</span>
										</div>
									</div>
								</div>

								<!-- Slide 2: Ahmad Syahrul -->
								<div class="fixs-testimonial-slide" data-slide="1">
									<div class="fixs-test-quote-text">
										<p>Kerja sama dengan Fixs benar-benar memuaskan. Hasil konstruksi yang kokoh dan profesional membuat proyek saya selesai tepat waktu dengan kualitas terbaik.</p>
									</div>
									<div class="fixs-test-rating-stars">
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
									</div>
									<div class="fixs-test-author-row">
										<div class="fixs-test-avatar">
											<img loading="lazy" decoding="async" width="150" height="150" src="/assets/images/ahmadsyahrul-150x150.jpg" alt="Ahmad Syahrul">
										</div>
										<div class="fixs-test-author-info">
											<h4 class="fixs-test-author-name">AHMAD SYAHRUL</h4>
											<span class="fixs-test-author-role">Pengusaha</span>
										</div>
									</div>
								</div>

								<!-- Slide 3: Yoga Saputra -->
								<div class="fixs-testimonial-slide" data-slide="2">
									<div class="fixs-test-quote-text">
										<p>Fixs benar-benar memahami kebutuhan konstruksi lapangan. Koordinasi dan manajemen proyeknya sangat rapi dan efektif.</p>
									</div>
									<div class="fixs-test-rating-stars">
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-solid"></i>
										<i aria-hidden="true" class="jki jki-star-half-solid"></i>
									</div>
									<div class="fixs-test-author-row">
										<div class="fixs-test-avatar">
											<img loading="lazy" decoding="async" width="150" height="150" src="/assets/images/yoga-150x150.jpg" alt="Yoga Saputra">
										</div>
										<div class="fixs-test-author-info">
											<h4 class="fixs-test-author-name">YOGA SAPUTRA</h4>
											<span class="fixs-test-author-role">Supervisor Lapangan</span>
										</div>
									</div>
								</div>
							</div>

							<!-- Slider Navigation Controls -->
							<div class="fixs-test-nav-controls">
								<div class="fixs-test-dots">
									<button type="button" class="fixs-test-dot active" data-go="0" aria-label="Slide 1"></button>
									<button type="button" class="fixs-test-dot" data-go="1" aria-label="Slide 2"></button>
									<button type="button" class="fixs-test-dot" data-go="2" aria-label="Slide 3"></button>
								</div>
								<div class="fixs-test-arrows">
									<button type="button" class="fixs-test-arrow fixs-test-prev" aria-label="Previous Testimonial">
										<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
									</button>
									<button type="button" class="fixs-test-arrow fixs-test-next" aria-label="Next Testimonial">
										<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
									</button>
								</div>
							</div>
						</div>
					</div>

					<!-- Right: Crane Building Image -->
					<div class="fixs-testimonial-image-column animated-slow elementor-invisible" data-settings='{"_animation":"fadeInRight","_animation_delay":200}'>
						<div class="fixs-test-image-frame">
							<img loading="lazy" decoding="async" src="/assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535-768x1152.jpg" srcset="/assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535-768x1152.jpg 768w, /assets/images/construction-crane-is-involved-in-construction-of-a-new-multi-st-e1652247091535.jpg 1024w" sizes="(max-width: 768px) 100vw, 550px" alt="Construction Crane" class="fixs-test-crane-img">
						</div>
					</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-4c3ecf3a elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="4c3ecf3a" data-element_type="section" data-settings='{"background_background":"classic"}'>
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-408505a7" data-id="408505a7" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-503a0888 elementor-widget elementor-widget-jkit_client_logo" data-id="503a0888" data-element_type="widget" data-widget_type="jkit_client_logo.default">
				<div class="elementor-widget-container">
					<div class="fixs-client-logos-marquee-wrapper">
						<div class="fixs-client-logos-track">
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/kalimantan-barat.png" class="fixs-client-logo-img" alt="Provinsi Kalimantan Barat">
							</div>
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/Jawa-Tengah.png" class="fixs-client-logo-img" alt="Provinsi Jawa Tengah">
							</div>
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/bnpb.png" class="fixs-client-logo-img" alt="BNPB">
							</div>
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/RSUD-Bobong.png" class="fixs-client-logo-img" alt="RSUD Bobong">
							</div>
							<!-- Duplicated set for seamless loop -->
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/kalimantan-barat.png" class="fixs-client-logo-img" alt="Provinsi Kalimantan Barat">
							</div>
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/Jawa-Tengah.png" class="fixs-client-logo-img" alt="Provinsi Jawa Tengah">
							</div>
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/bnpb.png" class="fixs-client-logo-img" alt="BNPB">
							</div>
							<div class="fixs-client-logo-item">
								<img loading="lazy" decoding="async" width="450" height="175" src="/assets/images/RSUD-Bobong.png" class="fixs-client-logo-img" alt="RSUD Bobong">
							</div>
						</div>
					</div>
				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-6567a68c elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="6567a68c" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-4f1e60b3 animated-slow " data-id="4f1e60b3" data-element_type="column" data-settings='{"animation":"fadeInLeft"}'>
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-d721e91 elementor-widget elementor-widget-image" data-id="d721e91" data-element_type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img loading="lazy" decoding="async" width="481" height="720" src="/assets/images/Untitled-2.jpg" class="attachment-full size-full wp-image-429" alt="" srcset="/assets/images/Untitled-2.jpg 481w, /assets/images/Untitled-2-200x300.jpg 200w" sizes="(max-width: 481px) 100vw, 481px">															</div>
				</div>
				<div class="elementor-element elementor-element-63f3cd70 elementor-widget-divider--view-line elementor-widget elementor-widget-divider" data-id="63f3cd70" data-element_type="widget" data-widget_type="divider.default">
				<div class="elementor-widget-container">
							<div class="elementor-divider">
			<span class="elementor-divider-separator">
						</span>
		</div>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-104dc6d5" data-id="104dc6d5" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-654d5029 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="654d5029" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-5866edf0" data-id="5866edf0" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-3d607fec elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-heading" data-id="3d607fec" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h1 class="elementor-heading-title elementor-size-default">/04</h1>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-227c736c" data-id="227c736c" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-4f9e7e6d elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="4f9e7e6d" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":100}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile- jeg_module_105_28_6aa17baa572f3"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">WE ARE BEST CONSTRUCTION</h2></div><div class="heading-section-description"><p>Kami menyediakan layanan konstruksi berkualitas tinggi dengan tim profesional dan material terbaik untuk hasil yang optimal.</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-5e6571e0 animated-slow elementor-invisible elementor-widget elementor-widget-jkit_progress_bar" data-id="5e6571e0" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":200}' data-widget_type="jkit_progress_bar.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-progress-bar jeg_module_105_29_6aa17baa593ff"><div class="progress-group tooltip-box">
            <div class="progress-skill-bar"><div class="skill-bar-content"><span class="skill-title">Konstruksi Beton Precast</span><span class="number-percentage" data-value="90">90%</span></div>
                <div class="skill-bar">
                    <div class="skill-track" style="width: 90%;"></div>
                </div></div>
        </div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-266a1c49 animated-slow elementor-invisible elementor-widget elementor-widget-jkit_progress_bar" data-id="266a1c49" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":300}' data-widget_type="jkit_progress_bar.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-progress-bar jeg_module_105_30_6aa17baa59bf9"><div class="progress-group tooltip-box">
            <div class="progress-skill-bar"><div class="skill-bar-content"><span class="skill-title">Konstruksi Jalan &amp; Jembatan</span><span class="number-percentage" data-value="85">85%</span></div>
                <div class="skill-bar">
                    <div class="skill-track" style="width: 85%;"></div>
                </div></div>
        </div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-785d0363 animated-slow elementor-invisible elementor-widget elementor-widget-jkit_progress_bar" data-id="785d0363" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":400}' data-widget_type="jkit_progress_bar.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-progress-bar jeg_module_105_31_6aa17baa5a3ea"><div class="progress-group tooltip-box">
            <div class="progress-skill-bar"><div class="skill-bar-content"><span class="skill-title">Bangunan Komersial &amp; Industri</span><span class="number-percentage" data-value="89">89%</span></div>
                <div class="skill-bar">
                    <div class="skill-track" style="width: 89%;"></div>
                </div></div>
        </div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-6a236b58 animated-slow elementor-invisible elementor-widget elementor-widget-jkit_progress_bar" data-id="6a236b58" data-element_type="widget" data-settings='{"_animation":"fadeInLeft","_animation_delay":400}' data-widget_type="jkit_progress_bar.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-progress-bar jeg_module_105_32_6aa17baa5abc9"><div class="progress-group tooltip-box">
            <div class="progress-skill-bar"><div class="skill-bar-content"><span class="skill-title">Konstruksi Perumahan</span><span class="number-percentage" data-value="80">80%</span></div>
                <div class="skill-bar">
                    <div class="skill-track" style="width: 80%;"></div>
                </div></div>
        </div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-78989a0d animated-slow  elementor-widget elementor-widget-jkit_button" data-id="78989a0d" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":600}' data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_33_6aa17baa5b46e"><a href="https://fixs.co.id/portfolio/" class="jkit-button-wrapper">VIEW PORTFOLIO<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-5f3a030d elementor-section-boxed elementor-section-height-default elementor-section-height-default fixs-cta-parallax-section" data-id="5f3a030d" data-element_type="section" data-settings='{"background_background":"classic"}'>
							<!-- Parallax Background Layer -->
							<div class="fixs-cta-parallax-bg" style="background-image: url('{{ asset('assets/images/construction-of-building-e1652088418707.jpg') }}');"></div>
							<div class="elementor-background-overlay fixs-cta-parallax-overlay"></div>
							<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-74e521ee" data-id="74e521ee" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-162626f8 elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="162626f8" data-element_type="widget" data-settings='{"_animation":"fadeInLeft"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet-center align-mobile-center jeg_module_105_34_6aa17baa5bfdc"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">SCHEDULE AN APPOINTMENT TODAY!</h2></div><h3 class="heading-section-subtitle  style-color">CALL : (+62) 81 2345 6789</h3></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-7758969c" data-id="7758969c" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-64a57b06 animated-slow  elementor-widget elementor-widget-jkit_button" data-id="64a57b06" data-element_type="widget" data-settings='{"_animation":"fadeInRight","_animation_delay":200}' data-widget_type="jkit_button.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-button  icon-position-after jeg_module_105_35_6aa17baa5c99f"><a href="{{ route('contact') }}" class="jkit-button-wrapper">GET A QUOTE<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-61c9f76f elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="61c9f76f" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-4712996d" data-id="4712996d" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-429ad07c elementor-widget__width-auto animated-slow  elementor-widget elementor-widget-jkit_heading" data-id="429ad07c" data-element_type="widget" data-settings='{"_animation":"fadeInUp"}' data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align-center align-tablet-center align-mobile-center jeg_module_105_36_6aa17baa5d4f8"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">LATEST BLOG &amp; ARTICLES</h2></div><div class="heading-section-description"><p>Dapatkan informasi terbaru, wawasan, dan tips terbaik tentang dunia konstruksi dan beton precast.</p></div></div>				</div>
				</div>
				<div class="elementor-element elementor-element-546a8100 animated-slow  elementor-widget elementor-widget-jkit_post_block" data-id="546a8100" data-element_type="widget" data-settings='{"_animation":"fadeInUp","_animation_delay":200}' data-widget_type="jkit_post_block.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-postblock postblock-type-2 jkit-pagination-disable post-element jeg_module_105_37_6aa17baa6bbc4" data-id="jeg_module_105_37_6aa17baa6bbc4" data-settings='{"post_type":"post","number_post":{"unit":"px","size":2,"sizes":[]},"post_offset":0,"unique_content":"disable","include_post":"","exclude_post":"","include_category":"","exclude_category":"","include_author":"","include_tag":"","exclude_tag":"","sort_by":"latest","pagination_mode":"disable","pagination_loadmore_text":"Load More","pagination_loading_text":"Loading...","pagination_number_post":{"unit":"px","size":3,"sizes":[]},"pagination_scroll_limit":0,"pagination_icon":{"value":"","library":""},"pagination_icon_position":"before","st_category_position":"center","sg_content_postblock_type":"type-2","sg_content_element_order":"title,meta,excerpt,read","sg_content_breakpoint":"tablet","sg_content_title_html_tag":"h3","sg_content_category_enable":"yes","sg_content_excerpt_enable":"yes","sg_content_excerpt_length":{"unit":"px","size":20,"sizes":[]},"sg_content_excerpt_more":"...","sg_content_readmore_enable":"yes","sg_content_readmore_icon":{"value":"jki jki-arrow-up-right-line","library":"jkiticon"},"sg_content_readmore_icon_position":"after","sg_content_readmore_text":"Read More","sg_content_comment_enable":"","sg_content_comment_icon":{"value":"fas fa-comment","library":"fa-solid"},"sg_content_comment_icon_position":"before","sg_content_meta_enable":"yes","sg_content_meta_author_enable":"","sg_content_meta_author_by_text":"by","sg_content_meta_author_icon":{"value":"fas fa-user","library":"fa-solid"},"sg_content_meta_author_icon_position":"before","sg_content_meta_date_enable":"yes","sg_content_meta_date_type":"published","sg_content_meta_date_format":"default","sg_content_meta_date_format_custom":"F j, Y","sg_content_meta_date_icon":{"value":"fas fa-calendar-alt","library":"fa-solid"},"sg_content_meta_date_icon_position":"before","sg_content_image_size_imagesize_size":"large","paged":1,"class":"jkit_post_block"}'><div class="jkit-block-container"><div class="jkit-posts jkit-ajax-flag">
            <article class="jkit-post post-254 post type-post status-publish format-standard has-post-thumbnail hentry category-instalasi category-paving-block-instalasi">
                    <div class="jkit-thumb"><a aria-label="Conblock Trotoar Nyaman dan Tahan Lama" href="https://fixs.co.id/2025/03/23/conblock-trotoar-nyaman-dan-tahan-lama/"><div class="thumbnail-container ">
            <img loading="lazy" decoding="async" width="800" height="450" src="/assets/images/pemasangan-pavingblock-kota-1024x576.jpg" class="attachment-large size-large wp-post-image" alt="" srcset="/assets/images/pemasangan-pavingblock-kota-1024x576.jpg 1024w, /assets/images/pemasangan-pavingblock-kota-300x169.jpg 300w, /assets/images/pemasangan-pavingblock-kota-768x432.jpg 768w, /assets/images/pemasangan-pavingblock-kota-1536x864.jpg 1536w, /assets/images/pemasangan-pavingblock-kota-2048x1153.jpg 2048w" sizes="auto, (max-width: 800px) 100vw, 800px">
        </div></a></div>
                    <div class="jkit-postblock-content"><div class="jkit-post-category "><span><a href="https://fixs.co.id/category/instalasi/" class="category-instalasi">Instalasi</a></span></div><h3 class="jkit-post-title">
							<a href="https://fixs.co.id/2025/03/23/conblock-trotoar-nyaman-dan-tahan-lama/">Conblock Trotoar Nyaman dan Tahan Lama</a>
						</h3><div class="jkit-post-meta"><div class="jkit-meta-date icon-position-before"><svg aria-hidden="true" class="e-font-icon-svg e-fas-calendar-alt" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M0 464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V192H0v272zm320-196c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zm0 128c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zM192 268c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zm0 128c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zM64 268c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12H76c-6.6 0-12-5.4-12-12v-40zm0 128c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12H76c-6.6 0-12-5.4-12-12v-40zM400 64h-48V16c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16v48H160V16c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16v48H48C21.5 64 0 85.5 0 112v48h448v-48c0-26.5-21.5-48-48-48z"></path></svg>March 23, 2025</div></div><div class="jkit-post-excerpt"><p>Conblock merupakan pilihan tepat untuk pembuatan trotoar dan area pedestrian. Tekstur yang tidak licin dan ketahanan yang kuat menjadikan conblock...</p></div><div class="jkit-post-meta-bottom">
							<div class="jkit-meta-readmore icon-position-after">
                <a title="Conblock Trotoar Nyaman dan Tahan Lama" href="https://fixs.co.id/2025/03/23/conblock-trotoar-nyaman-dan-tahan-lama/" class="jkit-readmore">Read More<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a>
            </div>
						</div></div>
                </article><article class="jkit-post post-251 post type-post status-publish format-standard has-post-thumbnail hentry category-panel-beton">
                    <div class="jkit-thumb"><a aria-label="Panel Beton Dinding Pembatas Jalan yang Kokoh" href="https://fixs.co.id/2025/03/23/panel-beton-dinding-pembatas-jalan-yang-kokoh/"><div class="thumbnail-container ">
            <img loading="lazy" decoding="async" width="800" height="449" src="/assets/images/panel-beton.jpg" class="attachment-large size-large wp-post-image" alt="" srcset="/assets/images/panel-beton.jpg 800w, /assets/images/panel-beton-300x168.jpg 300w, /assets/images/panel-beton-768x431.jpg 768w" sizes="auto, (max-width: 800px) 100vw, 800px">
        </div></a></div>
                    <div class="jkit-postblock-content"><div class="jkit-post-category "><span><a href="https://fixs.co.id/category/instalasi/panel-beton/" class="category-panel-beton">Panel Beton</a></span></div><h3 class="jkit-post-title">
							<a href="https://fixs.co.id/2025/03/23/panel-beton-dinding-pembatas-jalan-yang-kokoh/">Panel Beton Dinding Pembatas Jalan yang Kokoh</a>
						</h3><div class="jkit-post-meta"><div class="jkit-meta-date icon-position-before"><svg aria-hidden="true" class="e-font-icon-svg e-fas-calendar-alt" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M0 464c0 26.5 21.5 48 48 48h352c26.5 0 48-21.5 48-48V192H0v272zm320-196c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zm0 128c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zM192 268c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zm0 128c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12h-40c-6.6 0-12-5.4-12-12v-40zM64 268c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12H76c-6.6 0-12-5.4-12-12v-40zm0 128c0-6.6 5.4-12 12-12h40c6.6 0 12 5.4 12 12v40c0 6.6-5.4 12-12 12H76c-6.6 0-12-5.4-12-12v-40zM400 64h-48V16c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16v48H160V16c0-8.8-7.2-16-16-16h-32c-8.8 0-16 7.2-16 16v48H48C21.5 64 0 85.5 0 112v48h448v-48c0-26.5-21.5-48-48-48z"></path></svg>March 23, 2025</div></div><div class="jkit-post-excerpt"><p>Image : https://www.hargapavingblock.id/2021/07/cara-pemasangan-pagar-panel-beton.html Panel beton dinding pembatas sangat diperlukan untuk memisahkan jalur lalu lintas dan meningkatkan keamanan jalan tol. Terbuat...</p></div><div class="jkit-post-meta-bottom">
							<div class="jkit-meta-readmore icon-position-after">
                <a title="Panel Beton Dinding Pembatas Jalan yang Kokoh" href="https://fixs.co.id/2025/03/23/panel-beton-dinding-pembatas-jalan-yang-kokoh/" class="jkit-readmore">Read More<i aria-hidden="true" class="jki jki-arrow-up-right-line"></i></a>
            </div>
						</div></div>
                </article>
        </div></div></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				</div>
@endsection
