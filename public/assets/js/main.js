/**
 * FIXS CONSTRUCTION - MAIN JAVASCRIPT (60fps Animations & Interactive Engine)
 * PT. Frosta Inti Kreasi
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Initialize GSAP & ScrollTrigger Animations
    if (typeof gsap !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Hero Content Animation
        gsap.from('.hero-content > *', {
            y: 40,
            opacity: 0,
            duration: 0.9,
            stagger: 0.15,
            ease: 'power3.out'
        });

        // Section Headers Reveal
        gsap.utils.toArray('.section-header').forEach((header) => {
            gsap.from(header, {
                scrollTrigger: {
                    trigger: header,
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                },
                y: 35,
                opacity: 0,
                duration: 0.8,
                ease: 'power2.out'
            });
        });

        // Service Cards Stagger Reveal
        if (document.querySelectorAll('.service-card').length > 0) {
            gsap.from('.service-card', {
                scrollTrigger: {
                    trigger: '.services-grid',
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                },
                y: 50,
                opacity: 0,
                duration: 0.8,
                stagger: 0.15,
                ease: 'power2.out'
            });
        }

        // Project Items Stagger Reveal
        if (document.querySelectorAll('.project-item').length > 0) {
            gsap.from('.project-item', {
                scrollTrigger: {
                    trigger: '.projects-grid',
                    start: 'top 85%',
                    toggleActions: 'play none none none'
                },
                scale: 0.92,
                opacity: 0,
                duration: 0.7,
                stagger: 0.12,
                ease: 'power2.out'
            });
        }

        // Animated Skill Progress Bars
        const progressBars = document.querySelectorAll('.skill-progress-fill');
        progressBars.forEach((bar) => {
            const targetWidth = bar.getAttribute('data-percentage') || '90%';
            ScrollTrigger.create({
                trigger: bar,
                start: 'top 90%',
                onEnter: () => {
                    bar.style.width = targetWidth;
                }
            });
        });

        // Counter Numbers Animation
        const statCounters = document.querySelectorAll('.stat-counter');
        statCounters.forEach((counter) => {
            const targetValue = parseInt(counter.getAttribute('data-target') || counter.innerText, 10);
            if (!isNaN(targetValue)) {
                counter.innerText = '0';
                ScrollTrigger.create({
                    trigger: counter,
                    start: 'top 85%',
                    onEnter: () => {
                        gsap.to(counter, {
                            innerText: targetValue,
                            duration: 1.8,
                            snap: { innerText: 1 },
                            ease: 'power1.out'
                        });
                    }
                });
            }
        });
    }

    // 2. Mobile Drawer Navigation Toggle
    const mobileToggle = document.querySelector('.mobile-toggle');
    const mobileDrawer = document.querySelector('.mobile-drawer');
    const mobileOverlay = document.querySelector('.mobile-overlay');
    const mobileClose = document.querySelector('.mobile-close');

    function openMobileMenu() {
        if (mobileDrawer) mobileDrawer.classList.add('active');
        if (mobileOverlay) mobileOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeMobileMenu() {
        if (mobileDrawer) mobileDrawer.classList.remove('active');
        if (mobileOverlay) mobileOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (mobileToggle) mobileToggle.addEventListener('click', openMobileMenu);
    if (mobileClose) mobileClose.addEventListener('click', closeMobileMenu);
    if (mobileOverlay) mobileOverlay.addEventListener('click', closeMobileMenu);

    // Mobile Accordion for Nested Submenus
    const mobileSubmenuToggles = document.querySelectorAll('.mobile-submenu-toggle');
    mobileSubmenuToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            const parent = toggle.closest('.mobile-nav-item');
            const submenu = parent.querySelector('.mobile-submenu');
            if (submenu) {
                submenu.classList.toggle('active');
                toggle.classList.toggle('rotated');
            }
        });
    });

    // 3. AJAX Contact Form Submission
    const contactForm = document.getElementById('ajaxContactForm');
    const formAlert = document.getElementById('formAlert');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;

            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim Pesan...';

            const formData = new FormData(contactForm);

            try {
                const response = await fetch('/contact/send', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    formAlert.className = 'alert alert-success';
                    formAlert.innerHTML = '<i class="fas fa-check-circle"></i> ' + (result.message || 'Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
                    formAlert.style.display = 'block';
                    contactForm.reset();
                } else {
                    formAlert.className = 'alert alert-danger';
                    formAlert.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + (result.message || 'Mohon periksa kembali formulir input Anda.');
                    formAlert.style.display = 'block';
                }
            } catch (error) {
                formAlert.className = 'alert alert-danger';
                formAlert.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Terjadi kendala saat mengirim pesan. Silakan hubungi kami via telepon atau email.';
                formAlert.style.display = 'block';
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            }
        });
    }
});

