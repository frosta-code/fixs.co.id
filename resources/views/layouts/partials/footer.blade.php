<div data-elementor-type="footer" data-elementor-id="116" class="elementor elementor-116 elementor-location-footer" data-elementor-post-type="elementor_library">
					<section class="elementor-section elementor-top-section elementor-element elementor-element-5c9afdac elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="5c9afdac" data-element_type="section" data-settings='{"background_background":"classic"}'>
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-2462595d" data-id="2462595d" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-2dc5a144 elementor-widget__width-auto elementor-widget elementor-widget-jkit_heading" data-id="2dc5a144" data-element_type="widget" data-widget_type="jkit_heading.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-heading  align- align-tablet- align-mobile-center jeg_module_105_38_6aa17baa7de41"><div class="heading-section-title  display-inline-block"><h2 class="heading-title">SUBSCRIBE AND GET MORE INFORMATION</h2></div><div class="heading-section-description"><p>Tetap terhubung dengan <strong data-start="171" data-end="185" data-is-only-node="">fixs.co.id</strong> untuk mendapatkan update terbaru tentang layanan konstruksi, proyek, dan penawaran spesial kami.</p></div></div>				</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-273a2776" data-id="273a2776" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-6c27f6ee elementor-widget elementor-widget-jkit_mailchimp" data-id="6c27f6ee" data-element_type="widget" data-widget_type="jkit_mailchimp.default">
				<div class="elementor-widget-container">
					<div class="jeg-elementor-kit jkit-mailchimp style-inline jeg_module_105_39_6aa17baa8173a"><form method="POST" action="{{ route('newsletter.subscribe') }}" class="jkit-mailchimp-form" onsubmit="event.preventDefault(); const form = this; const btn = form.querySelector('button'); btn.innerText='Subscribing...'; fetch(form.action, {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json', 'Content-Type': 'application/json'}, body: JSON.stringify({email: form.querySelector('input[type=email]').value})}).then(res => res.json()).then(data => { alert(data.message || 'Terima kasih telah berlangganan!'); form.reset(); btn.innerText='SUBSCRIBE'; }).catch(e => { alert('Gagal mengirim langganan.'); btn.innerText='SUBSCRIBE'; });">
    <div class="jkit-mailchimp-message"></div>
    <div class="jkit-form-wrapper">
        <div class="jkit-input-wrapper">
            <input type="email" name="email" class="jkit-input" placeholder="Your Email Address" required>
        </div>
        <button type="submit" class="jkit-mailchimp-btn">SUBSCRIBE</button>
    </div>
</form></div>				</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-top-section elementor-element elementor-element-7968eee5 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="7968eee5" data-element_type="section" data-settings='{"background_background":"classic"}'>
							<div class="elementor-background-overlay"></div>
							<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-59bbd0c2" data-id="59bbd0c2" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<section class="elementor-section elementor-inner-section elementor-element elementor-element-669464e8 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="669464e8" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-4aed3787" data-id="4aed3787" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-475a287e elementor-widget elementor-widget-heading" data-id="475a287e" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default">QUICK LINKS</h3>				</div>
				</div>
				<div class="elementor-element elementor-element-703223eb elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="703223eb" data-element_type="widget" data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<a href="{{ route('home') }}">

											<span class="elementor-icon-list-text">HOME</span>
											</a>
									</li>
								<li class="elementor-icon-list-item">
											<a href="{{ route('services') }}">

											<span class="elementor-icon-list-text">SERVICES</span>
											</a>
									</li>
								<li class="elementor-icon-list-item">
											<a href="{{ route('about') }}">

											<span class="elementor-icon-list-text">ABOUT</span>
											</a>
									</li>
								<li class="elementor-icon-list-item">
											<a href="{{ route('contact') }}">

											<span class="elementor-icon-list-text">CONTACT</span>
											</a>
									</li>
						</ul>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-c427dff" data-id="c427dff" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-62a4b66d elementor-widget elementor-widget-image" data-id="62a4b66d" data-element_type="widget" data-widget_type="image.default">
				<div class="elementor-widget-container">
															<img width="1549" height="280" src="{{ asset('assets/images/FIXs-Landscape-Logo-White-web.png') }}" class="attachment-full size-full wp-image-112" alt="" decoding="async" srcset="{{ asset('assets/images/FIXs-Landscape-Logo-White-web.png') }} 1549w, {{ asset('assets/images/FIXs-Landscape-Logo-White-web-300x54.png') }} 300w, {{ asset('assets/images/FIXs-Landscape-Logo-White-web-1024x185.png') }} 1024w, {{ asset('assets/images/FIXs-Landscape-Logo-White-web-768x139.png') }} 768w, {{ asset('assets/images/FIXs-Landscape-Logo-White-web-1536x278.png') }} 1536w" sizes="(max-width: 1549px) 100vw, 1549px">															</div>
				</div>
				<div class="elementor-element elementor-element-54f9abd7 elementor-widget elementor-widget-text-editor" data-id="54f9abd7" data-element_type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>Fixs.co.id – Solusi Konstruksi Terpercaya</p>								</div>
				</div>
				<div class="elementor-element elementor-element-6c83245a elementor-icon-list--layout-inline elementor-align-center elementor-mobile-align-left elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="6c83245a" data-element_type="widget" data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items elementor-inline-items">
							<li class="elementor-icon-list-item elementor-inline-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-map-marker-alt" viewbox="0 0 384 512" xmlns="http://www.w3.org/2000/svg"><path d="M172.268 501.67C26.97 291.031 0 269.413 0 192 0 85.961 85.961 0 192 0s192 85.961 192 192c0 77.413-26.97 99.031-172.268 309.67-9.535 13.774-29.93 13.773-39.464 0zM192 272c44.183 0 80-35.817 80-80s-35.817-80-80-80-80 35.817-80 80 35.817 80 80 80z"></path></svg>						</span>
										<span class="elementor-icon-list-text">Palma One, Jl. HR Rasuna Said X-2 No. 4, Kuningan, Jakarta Selatan 12950.</span>
									</li>
								<li class="elementor-icon-list-item elementor-inline-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-phone-alt" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"></path></svg>						</span>
										<span class="elementor-icon-list-text">{{ $siteSettings['site_phone'] ?? '(021) 7579 - 2500' }}</span>
									</li>
								<li class="elementor-icon-list-item elementor-inline-item">
											<span class="elementor-icon-list-icon">
							<svg aria-hidden="true" class="e-font-icon-svg e-fas-envelope" viewbox="0 0 512 512" xmlns="http://www.w3.org/2000/svg"><path d="M502.3 190.8c3.9-3.1 9.7-.2 9.7 4.7V400c0 26.5-21.5 48-48 48H48c-26.5 0-48-21.5-48-48V195.6c0-5 5.7-7.8 9.7-4.7 22.4 17.4 52.1 39.5 154.1 113.6 21.1 15.4 56.7 47.8 92.2 47.6 35.7.3 72-32.8 92.3-47.6 102-74.1 131.6-96.3 154-113.7zM256 320c23.2.4 56.6-29.2 73.4-41.4 132.7-96.3 142.8-104.7 173.4-128.7 5.8-4.5 9.2-11.5 9.2-18.9v-19c0-26.5-21.5-48-48-48H48C21.5 64 0 85.5 0 112v19c0 7.4 3.4 14.3 9.2 18.9 30.6 23.9 40.7 32.4 173.4 128.7 16.8 12.2 50.2 41.8 73.4 41.4z"></path></svg>						</span>
										<span class="elementor-icon-list-text">{{ $siteSettings['site_email'] ?? 'support@fixs.co.id' }}</span>
									</li>
						</ul>
						</div>
				</div>
					</div>
		</div>
				<div class="elementor-column elementor-col-33 elementor-inner-column elementor-element elementor-element-5e4041cd" data-id="5e4041cd" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-1cd137f8 elementor-widget elementor-widget-heading" data-id="1cd137f8" data-element_type="widget" data-widget_type="heading.default">
				<div class="elementor-widget-container">
					<h3 class="elementor-heading-title elementor-size-default">OTHER PAGES</h3>				</div>
				</div>
				<div class="elementor-element elementor-element-26f1704c elementor-align-right elementor-mobile-align-left elementor-icon-list--layout-traditional elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="26f1704c" data-element_type="widget" data-widget_type="icon-list.default">
				<div class="elementor-widget-container">
							<ul class="elementor-icon-list-items">
							<li class="elementor-icon-list-item">
											<a href="{{ route('blog') }}">

											<span class="elementor-icon-list-text">BLOG</span>
											</a>
									</li>
								<li class="elementor-icon-list-item">
											<a href="{{ route('blog.single-post') }}">

											<span class="elementor-icon-list-text">SINGLE POST</span>
											</a>
									</li>
						</ul>
						</div>
				</div>
					</div>
		</div>
					</div>
		</section>
				<section class="elementor-section elementor-inner-section elementor-element elementor-element-62484d35 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="62484d35" data-element_type="section">
						<div class="elementor-container elementor-column-gap-no">
					<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-34b4d269" data-id="34b4d269" data-element_type="column">
			<div class="elementor-widget-wrap elementor-element-populated">
						<div class="elementor-element elementor-element-1ea506f2 elementor-widget elementor-widget-text-editor" data-id="1ea506f2" data-element_type="widget" data-widget_type="text-editor.default">
				<div class="elementor-widget-container">
									<p>Copyright © 2025 PT. Frosta Inti Kreasi, All rights reserved.</p>								</div>
				</div>
					</div>
		</div>
					</div>
		</section>
					</div>
		</div>
					</div>
		</section>
				</div>