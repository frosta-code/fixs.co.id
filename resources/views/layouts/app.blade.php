<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($siteSettings['site_name'] ?? 'PT. Frosta Inti Kreasi') . ' - Solusi Konstruksi & Infrastruktur')</title>
    <meta name="description" content="@yield('meta_description', 'Kontraktor umum terpercaya di bidang infrastruktur jalan, saluran drainase, panel beton precast, dan konstruksi modern.')">

    <!-- Favicon -->
    <link rel="icon" href="{{ isset($siteSettings['site_icon']) ? asset(ltrim($siteSettings['site_icon'], '/')) : asset('assets/images/cropped-FIXs-Square-Icon-BLACK-web-32x32.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('assets/images/cropped-FIXs-Square-Icon-BLACK-web-180x180.png') }}">

    <!-- Google Fonts: Oswald & Noto Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Oswald:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome & TinySlider CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/tiny-slider.css">

    <!-- Authentic Elementor Core CSS Bundle -->
    <link rel="stylesheet" href="{{ asset('assets/css/fixs-core.css') }}">

    <!-- Page Specific CSS -->
    @yield('page_css')

    <!-- Unified Global Header & Footer Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/fixs-global-header-footer.css') }}">

    <!-- Clean Overrides & Hero Full-Width Slider Styling -->
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: 'Noto Sans', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #111417;
            color: #68707a;
            overflow-x: hidden;
        }
        
        /* ==========================================================================
           NESTED NAVBAR INDICATOR (">") & DROPDOWN STYLES
           ========================================================================== */
        .nav-sub-arrow {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: monospace, sans-serif;
            font-size: 13px;
            font-weight: 700;
            margin-left: 7px;
            color: #fcb900;
            line-height: 1;
            transition: transform 0.3s ease, color 0.3s ease;
        }

        /* Desktop Dropdown Behavior & Styling */
        @media (min-width: 1025px) {
            .jkit-menu li.menu-item-has-children {
                position: relative;
            }
            .jkit-menu li.menu-item-has-children > a {
                display: inline-flex;
                align-items: center;
            }
            .jkit-menu > li.menu-item-has-children:hover > a > .nav-sub-arrow {
                transform: rotate(90deg);
                color: #ff9000;
            }
            .jkit-menu .sub-menu li.menu-item-has-children:hover > a > .nav-sub-arrow {
                transform: translateX(4px);
                color: #ff9000;
            }
            .jkit-menu li.menu-item-has-children > .sub-menu {
                display: block;
                position: absolute;
                top: 100%;
                left: 0;
                min-width: 220px;
                background-color: #171a1d;
                border-top: 3px solid #fcb900;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
                border-radius: 0 0 6px 6px;
                padding: 10px 0;
                margin: 0;
                list-style: none;
                opacity: 0;
                visibility: hidden;
                transform: translateY(12px);
                transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.3s;
                z-index: 9999;
                pointer-events: none;
            }
            .jkit-menu li.menu-item-has-children:hover > .sub-menu {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
                pointer-events: auto;
            }
            .jkit-menu .sub-menu li {
                display: block;
                width: 100%;
                position: relative;
            }
            .jkit-menu .sub-menu li > a {
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                padding: 10px 22px !important;
                color: #d1d5db !important;
                font-size: 14px !important;
                font-weight: 500 !important;
                text-transform: capitalize !important;
                transition: all 0.25s ease !important;
                background: transparent !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.04) !important;
            }
            .jkit-menu .sub-menu li:last-child > a {
                border-bottom: none !important;
            }
            .jkit-menu .sub-menu li > a:hover,
            .jkit-menu .sub-menu li.current-menu-item > a {
                color: #ffffff !important;
                background-color: rgba(252, 185, 0, 0.12) !important;
                padding-left: 26px !important;
            }
            /* Multi-level flyout sub-menu */
            .jkit-menu .sub-menu li.menu-item-has-children > .sub-menu {
                top: 0;
                left: 100%;
                border-top: none;
                border-left: 3px solid #fcb900;
                border-radius: 0 6px 6px 6px;
            }
        }

        /* Mobile off-canvas drawer toggle */
        @media (max-width: 1024px) {
            .jkit-nav-menu .jkit-menu-wrapper.active {
                left: 0 !important;
            }
            .jkit-overlay.active {
                opacity: 1 !important;
                visibility: visible !important;
            }
            .jkit-menu li.menu-item-has-children > a {
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
            }
            .jkit-menu li.menu-item-has-children > a .nav-sub-arrow {
                font-size: 14px;
                width: 28px;
                height: 28px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 4px;
                background: rgba(255, 255, 255, 0.08);
                color: #fcb900;
                border: 1px solid rgba(255, 255, 255, 0.12);
                transition: transform 0.3s ease;
            }
            .jkit-menu li.menu-item-has-children > .sub-menu {
                display: none;
                padding-left: 15px !important;
                background: rgba(0, 0, 0, 0.2) !important;
            }
            .jkit-menu li.menu-item-has-children > .sub-menu.dropdown-open {
                display: block !important;
            }
        }

        /* Hero Full-Width 3-Slide Carousel Styling */
        .elementor-105 .elementor-element.elementor-element-5b33ad1e {
            position: relative !important;
            background: transparent !important;
            overflow: hidden !important;
        }
        .hero-bg-slider-wrapper {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        .hero-bg-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 0;
            transform: scale(1.08);
            transition: opacity 1.8s cubic-bezier(0.4, 0, 0.2, 1), transform 6s ease-out;
            will-change: opacity, transform;
        }
        .hero-bg-slide.active {
            opacity: 1;
            transform: scale(1);
        }
        .hero-bg-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(17, 20, 23, 0.75) 0%, rgba(17, 20, 23, 0.88) 100%);
            z-index: 1;
        }
        .elementor-105 .elementor-element.elementor-element-5b33ad1e > .elementor-container {
            position: relative;
            z-index: 2;
        }
        
        /* Slider Navigation Dots */
        .hero-slider-dots {
            position: absolute;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 10;
        }
        .hero-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.35);
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }
        .hero-dot.active {
            background: #fcb900;
            width: 32px;
            border-radius: 6px;
            border-color: #fcb900;
        }

        /* ==========================================================================
           CUSTOM CURSOR & CLICK EFFECTS
           ========================================================================== */
        @media (min-width: 1025px) {
            body, a, button, input, textarea, select, [role="button"] {
                cursor: default;
            }
        }

        .custom-cursor-dot {
            position: fixed;
            top: 0;
            left: 0;
            width: 8px;
            height: 8px;
            background-color: #ff9000;
            border-radius: 50%;
            pointer-events: none;
            z-index: 999999;
            transform: translate(-50%, -50%);
            transition: transform 0.15s ease, background-color 0.2s ease, width 0.2s ease, height 0.2s ease;
            will-change: left, top, transform;
            opacity: 0;
        }

        .custom-cursor-ring {
            position: fixed;
            top: 0;
            left: 0;
            width: 38px;
            height: 38px;
            border: 2px solid rgba(255, 144, 0, 0.75);
            background-color: rgba(255, 144, 0, 0.05);
            border-radius: 50%;
            pointer-events: none;
            z-index: 999998;
            transform: translate(-50%, -50%);
            transition: width 0.25s cubic-bezier(0.16, 1, 0.3, 1), 
                        height 0.25s cubic-bezier(0.16, 1, 0.3, 1), 
                        border-color 0.2s ease, 
                        background-color 0.2s ease,
                        transform 0.15s ease,
                        backdrop-filter 0.2s ease;
            will-change: left, top, transform;
            opacity: 0;
        }

        /* Cursor Hover States */
        .custom-cursor-ring.cursor-hover {
            width: 58px;
            height: 58px;
            border-color: #ff9000;
            background-color: rgba(255, 144, 0, 0.18);
            backdrop-filter: blur(2px);
        }

        .custom-cursor-dot.cursor-hover {
            transform: translate(-50%, -50%) scale(1.5);
            background-color: #ffffff;
            box-shadow: 0 0 12px rgba(255, 144, 0, 0.9);
        }

        /* Cursor MouseDown / Active State */
        .custom-cursor-ring.cursor-down {
            transform: translate(-50%, -50%) scale(0.75);
            border-color: #ffffff;
            background-color: rgba(255, 144, 0, 0.35);
        }

        .custom-cursor-dot.cursor-down {
            transform: translate(-50%, -50%) scale(0.6);
        }

        /* Dynamic Click Ripple Wave Effect */
        .click-ripple {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 999997;
            transform: translate(-50%, -50%);
            border: 2px solid #ff9000;
            background: radial-gradient(circle, rgba(255, 144, 0, 0.4) 0%, rgba(255, 144, 0, 0) 70%);
            animation: clickRippleAnim 0.6s cubic-bezier(0.1, 0.8, 0.3, 1) forwards;
        }

        .click-spark {
            position: fixed;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background-color: #ffb833;
            box-shadow: 0 0 6px #ff9000;
            pointer-events: none;
            z-index: 999997;
            transform: translate(-50%, -50%);
            animation: sparkAnim 0.55s cubic-bezier(0.1, 0.8, 0.3, 1) forwards;
        }

        @keyframes clickRippleAnim {
            0% {
                width: 6px;
                height: 6px;
                opacity: 1;
                border-width: 3px;
            }
            100% {
                width: 90px;
                height: 90px;
                opacity: 0;
                border-width: 1px;
            }
        }

        @keyframes sparkAnim {
            0% {
                opacity: 1;
                transform: translate(-50%, -50%) translate(0, 0) scale(1);
            }
            100% {
                opacity: 0;
                transform: translate(-50%, -50%) translate(var(--tx), var(--ty)) scale(0.2);
            }
        }

        /* ==========================================================================
           MULTI-LANGUAGE SWITCHER (TOP-RIGHT UNDER OPERATIONAL HOURS - ORANGE & WHITE)
           ========================================================================== */
        .lang-switch-header-item {
            margin-top: 8px !important;
            display: flex !important;
            justify-content: flex-end !important;
        }
        .lang-switch-box {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #ff9000;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid #ff9000;
            box-shadow: 0 4px 14px rgba(255, 144, 0, 0.35);
            transition: all 0.3s ease;
        }
        .lang-switch-box:hover {
            background: #e68200;
            border-color: #e68200;
            box-shadow: 0 6px 18px rgba(255, 144, 0, 0.45);
            transform: translateY(-1px);
        }
        .lang-switch-icon {
            color: #ffffff;
            font-size: 11px;
            display: flex;
            align-items: center;
        }
        .lang-pill-group {
            display: inline-flex;
            align-items: center;
            gap: 3px;
        }
        .lang-btn-opt {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-family: 'Noto Sans', sans-serif;
            font-size: 11px;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.85) !important;
            text-decoration: none !important;
            padding: 2px 7px;
            border-radius: 12px;
            transition: all 0.25s ease;
            line-height: 1.2;
        }
        .lang-btn-opt:hover {
            color: #ffffff !important;
            background: rgba(0, 0, 0, 0.15);
        }
        .lang-btn-opt.active {
            color: #ffffff !important;
            background: rgba(0, 0, 0, 0.28) !important;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.25);
            font-weight: 800;
        }
        .lang-flag {
            font-size: 12px;
            line-height: 1;
        }
        .lang-sep {
            color: rgba(255, 255, 255, 0.45);
            font-size: 10px;
            user-select: none;
        }

        /* ==========================================================================
           FLOATING WIDGETS: SCROLL PROGRESS (BOTTOM-LEFT) & WHATSAPP (BOTTOM-RIGHT)
           ========================================================================== */
        /* Floating Scroll Progress (Bottom-Left) */
        .floating-scroll-widget {
            position: fixed;
            bottom: 30px;
            left: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(23, 26, 29, 0.90);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 998;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px) scale(0.9);
            transition: opacity 0.35s cubic-bezier(0.4, 0, 0.2, 1), transform 0.35s cubic-bezier(0.4, 0, 0.2, 1), visibility 0.35s, border-color 0.3s, box-shadow 0.3s;
        }
        .floating-scroll-widget.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
        }
        .floating-scroll-widget:hover {
            transform: translateY(-4px) scale(1.08);
            border-color: #fcb900;
            box-shadow: 0 14px 34px rgba(252, 185, 0, 0.35);
        }
        .floating-scroll-widget .progress-ring {
            position: absolute;
            top: 0;
            left: 0;
            transform: rotate(-90deg);
        }
        .floating-scroll-widget .progress-ring__circle {
            stroke-dasharray: 131.95;
            stroke-dashoffset: 131.95;
            transition: stroke-dashoffset 0.12s ease-out;
        }
        .floating-scroll-widget .progress-content {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
        }
        .floating-scroll-widget .progress-percent {
            font-family: 'Oswald', sans-serif;
            font-size: 11px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: 0.5px;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .floating-scroll-widget .progress-arrow {
            position: absolute;
            font-size: 14px;
            color: #fcb900;
            opacity: 0;
            transform: translateY(6px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .floating-scroll-widget:hover .progress-percent {
            opacity: 0;
            transform: translateY(-6px);
        }
        .floating-scroll-widget:hover .progress-arrow {
            opacity: 1;
            transform: translateY(0);
        }

        /* Floating WhatsApp Button (Bottom-Right) */
        .floating-whatsapp-widget {
            position: fixed;
            bottom: 30px;
            right: 30px;
            height: 52px;
            display: flex;
            align-items: center;
            text-decoration: none;
            z-index: 998;
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .floating-whatsapp-widget:hover {
            transform: translateY(-4px) scale(1.05);
        }
        .floating-whatsapp-widget .whatsapp-btn-inner {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 52px;
            padding: 0 18px 0 14px;
            border-radius: 26px;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            box-shadow: 0 10px 25px rgba(37, 211, 102, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }
        .floating-whatsapp-widget .whatsapp-icon {
            font-size: 26px;
            color: #ffffff;
        }
        .floating-whatsapp-widget .whatsapp-label {
            font-family: 'Noto Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: #ffffff;
            white-space: nowrap;
        }
        .floating-whatsapp-widget .whatsapp-pulse-ring {
            position: absolute;
            inset: -3px;
            border-radius: 29px;
            background: rgba(37, 211, 102, 0.5);
            z-index: 1;
            animation: waPulse 2.2s infinite cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }
        @keyframes waPulse {
            0% {
                transform: scale(0.96);
                opacity: 0.8;
            }
            70% {
                transform: scale(1.18, 1.35);
                opacity: 0;
            }
            100% {
                transform: scale(1.18, 1.35);
                opacity: 0;
            }
        }

        /* Tooltip Styles */
        .floating-tooltip {
            position: absolute;
            bottom: calc(100% + 12px);
            background: #111417;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.12);
            transition: opacity 0.25s ease, transform 0.25s ease, visibility 0.25s;
        }
        .left-tooltip {
            left: 0;
            transform: translateY(6px);
        }
        .right-tooltip {
            right: 0;
            transform: translateY(6px);
        }
        .floating-scroll-widget:hover .left-tooltip,
        .floating-whatsapp-widget:hover .right-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        @media (max-width: 767px) {
            .floating-scroll-widget {
                bottom: 20px;
                left: 16px;
                width: 44px;
                height: 44px;
            }
            .floating-whatsapp-widget {
                bottom: 20px;
                right: 16px;
                height: 48px;
            }
            .floating-whatsapp-widget .whatsapp-btn-inner {
                height: 48px;
                width: 48px;
                padding: 0;
                justify-content: center;
                border-radius: 50%;
            }
            .floating-whatsapp-widget .whatsapp-label {
                display: none;
            }
            .floating-whatsapp-widget .whatsapp-pulse-ring {
                border-radius: 50%;
            }
        }

        /* ==========================================================================
           SCHEDULE AN APPOINTMENT: PARALLAX BACKGROUND SECTION (ORANGE CTA)
           ========================================================================== */
        .fixs-cta-parallax-section {
            position: relative !important;
            overflow: hidden !important;
            padding: 85px 0 85px 0 !important;
            background-color: #111417 !important;
        }
        .fixs-cta-parallax-bg {
            position: absolute !important;
            top: -25% !important;
            left: 0 !important;
            width: 100% !important;
            height: 150% !important;
            background-size: cover !important;
            background-position: center center !important;
            background-repeat: no-repeat !important;
            will-change: transform !important;
            z-index: 1 !important;
            transform: translateY(0);
        }
        .fixs-cta-parallax-overlay {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            background: linear-gradient(135deg, rgba(17, 20, 23, 0.90) 0%, rgba(17, 20, 23, 0.80) 100%) !important;
            z-index: 2 !important;
            pointer-events: none !important;
        }
        .fixs-cta-parallax-section .elementor-container {
            position: relative !important;
            z-index: 3 !important;
        }
        .fixs-cta-parallax-section .heading-title {
            color: #ffffff !important;
            font-family: 'Oswald', sans-serif !important;
            font-size: 38px !important;
            font-weight: 700 !important;
            letter-spacing: 0.5px !important;
            line-height: 1.2 !important;
            margin-bottom: 8px !important;
            text-transform: uppercase !important;
        }
        .fixs-cta-parallax-section .heading-section-subtitle,
        .fixs-cta-parallax-section .heading-section-subtitle.style-color {
            color: #ff9000 !important;
            font-family: 'Oswald', sans-serif !important;
            font-size: 26px !important;
            font-weight: 700 !important;
            letter-spacing: 1.5px !important;
            text-shadow: 0 2px 10px rgba(255, 144, 0, 0.3) !important;
        }
        .fixs-cta-parallax-section .jkit-button-wrapper {
            background-color: #ff9000 !important;
            color: #ffffff !important;
            font-family: 'Oswald', sans-serif !important;
            font-size: 16px !important;
            font-weight: 700 !important;
            letter-spacing: 1px !important;
            padding: 16px 36px !important;
            border-radius: 4px !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 10px !important;
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1) !important;
            text-transform: uppercase !important;
            border: 2px solid #ff9000 !important;
            box-shadow: 0 6px 20px rgba(255, 144, 0, 0.35) !important;
        }
        .fixs-cta-parallax-section .jkit-button-wrapper i,
        .fixs-cta-parallax-section .jkit-button-wrapper svg {
            color: #ffffff !important;
            fill: #ffffff !important;
            transition: transform 0.3s ease !important;
        }
        .fixs-cta-parallax-section .jkit-button-wrapper:hover {
            background-color: #e68200 !important;
            border-color: #e68200 !important;
            color: #ffffff !important;
            transform: translateY(-3px) !important;
            box-shadow: 0 10px 28px rgba(255, 144, 0, 0.55) !important;
        }
        .fixs-cta-parallax-section .jkit-button-wrapper:hover i {
            transform: translate(3px, -3px) !important;
        }

        /* Disable Custom Cursor on Mobile / Touch Devices */
        @media (hover: none) or (pointer: coarse) {
            .custom-cursor-dot,
            .custom-cursor-ring,
            .click-ripple,
            .click-spark {
                display: none !important;
            }
        }
    </style>
</head>
<body class="home wp-singular page-template page-template-elementor_header_footer page page-id-105 wp-embed-responsive wp-theme-hello-elementor jkit-color-scheme theme-default elementor-default elementor-template-full-width elementor-kit-18 elementor-page elementor-page-105">

    <!-- Header Section (ID 101) -->
    @include('layouts.partials.header')

    <!-- Main Content -->
    <main id="content" class="site-main">
        @yield('content')
    </main>

    <!-- Footer Section (ID 116) -->
    @include('layouts.partials.footer')

    <!-- ==========================================================================
         FLOATING WIDGETS: SCROLL PROGRESS (BOTTOM-LEFT) & WHATSAPP (BOTTOM-RIGHT)
         ========================================================================== -->
    <!-- Floating Scroll Progress Indicator (Bottom Left) -->
    <div id="floatingScrollProgress" class="floating-scroll-widget" title="Kembali ke atas" role="button" aria-label="Scroll to top">
        <svg class="progress-ring" width="50" height="50" viewBox="0 0 50 50">
            <circle class="progress-ring__circle-bg" stroke="rgba(255, 255, 255, 0.15)" stroke-width="3" fill="transparent" r="21" cx="25" cy="25"/>
            <circle class="progress-ring__circle" stroke="#fcb900" stroke-width="3.5" stroke-linecap="round" fill="transparent" r="21" cx="25" cy="25"/>
        </svg>
        <div class="progress-content">
            <span class="progress-percent" id="scrollPercentText">0%</span>
            <i class="fas fa-arrow-up progress-arrow" aria-hidden="true"></i>
        </div>
        <div class="floating-tooltip left-tooltip">Kembali ke Atas</div>
    </div>

    <!-- Floating WhatsApp CTA Button (Bottom Right) -->
    @php
        $waRaw = $siteSettings['company_whatsapp'] ?? '+628123456789';
        $waClean = preg_replace('/[^0-9]/', '', $waRaw);
        if (!str_starts_with($waClean, '62') && str_starts_with($waClean, '0')) {
            $waClean = '62' . substr($waClean, 1);
        }
        $waMsg = urlencode('Halo PT. Frosta Inti Kreasi, saya ingin berkonsultasi mengenai solusi konstruksi & infrastruktur.');
    @endphp
    <a href="https://wa.me/{{ $waClean }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer" class="floating-whatsapp-widget" aria-label="Hubungi kami via WhatsApp">
        <div class="whatsapp-pulse-ring"></div>
        <div class="whatsapp-btn-inner">
            <i class="fab fa-whatsapp whatsapp-icon" aria-hidden="true"></i>
            <span class="whatsapp-label">Chat WhatsApp</span>
        </div>
        <div class="floating-tooltip right-tooltip">Konsultasi via WhatsApp</div>
    </a>

    <!-- Custom Interactive Cursor -->
    <div class="custom-cursor-dot" id="customCursorDot"></div>
    <div class="custom-cursor-ring" id="customCursorRing"></div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ asset('assets/js/lenis.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tiny-slider/2.9.4/min/tiny-slider.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Menu Drawer Handler
            const hamburger = document.querySelector('.jkit-hamburger-menu');
            const menuWrapper = document.querySelector('.jkit-menu-wrapper');
            const overlay = document.querySelector('.jkit-overlay');
            const closeBtn = document.querySelector('.jkit-close-menu');

            function openMobileNav() {
                if (menuWrapper) menuWrapper.classList.add('active');
                if (overlay) overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileNav() {
                if (menuWrapper) menuWrapper.classList.remove('active');
                if (overlay) overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (hamburger) hamburger.addEventListener('click', openMobileNav);
            if (closeBtn) closeBtn.addEventListener('click', closeMobileNav);
            if (overlay) overlay.addEventListener('click', closeMobileNav);

            // Submenu accordion toggle for mobile
            document.querySelectorAll('.menu-item-has-children > a').forEach(function(anchor) {
                anchor.addEventListener('click', function(e) {
                    if (window.innerWidth <= 1024) {
                        e.preventDefault();
                        const subMenu = this.nextElementSibling;
                        if (subMenu && subMenu.classList.contains('sub-menu')) {
                            const isOpen = subMenu.classList.toggle('dropdown-open');
                            const arrow = this.querySelector('.nav-sub-arrow');
                            if (arrow) {
                                arrow.style.transform = isOpen ? 'rotate(90deg)' : 'rotate(0deg)';
                            }
                        }
                    }
                });
            });

            // GSAP Counter-Up animation
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
                document.querySelectorAll('.jkit-fun-fact .number').forEach(function(el) {
                    const targetVal = parseInt(el.getAttribute('data-value')) || 0;
                    gsap.fromTo(el, 
                        { innerText: 0 }, 
                        { 
                            innerText: targetVal, 
                            duration: 2, 
                            ease: 'power1.out',
                            snap: { innerText: 1 },
                            scrollTrigger: {
                                trigger: el,
                                start: 'top 85%'
                            }
                        }
                    );
                });

                // GSAP Skill Progress Bars Animation
                document.querySelectorAll('.jkit-progress-bar').forEach(function(bar) {
                    const track = bar.querySelector('.skill-bar .skill-track');
                    const numEl = bar.querySelector('.number-percentage');
                    const val = numEl ? parseInt(numEl.getAttribute('data-value')) : 80;
                    if (track) {
                        gsap.fromTo(track, { width: '0%' }, {
                            width: val + '%',
                            duration: 1.5,
                            ease: 'power2.out',
                            scrollTrigger: { trigger: bar, start: 'top 85%' }
                        });
                    }
                });
            }

            // TinySlider for Client Logos Carousel
            const clientTrack = document.querySelector('.client-track');
            if (clientTrack && typeof tns !== 'undefined') {
                try {
                    tns({
                        container: clientTrack,
                        items: 2,
                        slideBy: 1,
                        autoplay: true,
                        autoplayButtonOutput: false,
                        controls: false,
                        nav: false,
                        gutter: 30,
                        responsive: {
                            600: { items: 3 },
                            1000: { items: 4 }
                        }
                    });
                } catch(e) {}
            }

            // FIXS Testimonial 2-Column Showcase Slider Controller
            const testSlides = document.querySelectorAll('.fixs-testimonial-slide');
            const testDots = document.querySelectorAll('.fixs-test-dot');
            const testPrevBtn = document.querySelector('.fixs-test-prev');
            const testNextBtn = document.querySelector('.fixs-test-next');
            const testCardWrap = document.querySelector('.fixs-testimonial-card-wrapper');

            if (testSlides.length > 0) {
                let currentTestSlide = 0;
                const totalTestSlides = testSlides.length;
                let testSlideInterval;

                function showTestSlide(index) {
                    if (index < 0) index = totalTestSlides - 1;
                    if (index >= totalTestSlides) index = 0;

                    testSlides.forEach((slide, i) => {
                        if (i === index) {
                            slide.classList.add('active');
                        } else {
                            slide.classList.remove('active');
                        }
                    });

                    testDots.forEach((dot, i) => {
                        if (i === index) {
                            dot.classList.add('active');
                        } else {
                            dot.classList.remove('active');
                        }
                    });

                    currentTestSlide = index;
                }

                function nextTestSlide() {
                    showTestSlide(currentTestSlide + 1);
                }

                function prevTestSlide() {
                    showTestSlide(currentTestSlide - 1);
                }

                function startTestSlideShow() {
                    stopTestSlideShow();
                    testSlideInterval = setInterval(nextTestSlide, 4500);
                }

                function stopTestSlideShow() {
                    if (testSlideInterval) {
                        clearInterval(testSlideInterval);
                    }
                }

                if (testNextBtn) {
                    testNextBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        nextTestSlide();
                        startTestSlideShow();
                    });
                }

                if (testPrevBtn) {
                    testPrevBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        prevTestSlide();
                        startTestSlideShow();
                    });
                }

                testDots.forEach((dot, i) => {
                    dot.addEventListener('click', (e) => {
                        e.preventDefault();
                        showTestSlide(i);
                        startTestSlideShow();
                    });
                });

                if (testCardWrap) {
                    testCardWrap.addEventListener('mouseenter', stopTestSlideShow);
                    testCardWrap.addEventListener('mouseleave', startTestSlideShow);

                    // Touch Swipe Support
                    let touchStartX = 0;
                    let touchEndX = 0;

                    testCardWrap.addEventListener('touchstart', (e) => {
                        touchStartX = e.changedTouches[0].screenX;
                    }, { passive: true });

                    testCardWrap.addEventListener('touchend', (e) => {
                        touchEndX = e.changedTouches[0].screenX;
                        if (touchEndX < touchStartX - 40) {
                            nextTestSlide();
                            startTestSlideShow();
                        }
                        if (touchEndX > touchStartX + 40) {
                            prevTestSlide();
                            startTestSlideShow();
                        }
                    }, { passive: true });
                }

                startTestSlideShow();
            }

            // Hero 3-Slide Background Carousel Controller
            const heroSlides = document.querySelectorAll('.hero-bg-slide');
            const heroDots = document.querySelectorAll('.hero-dot');
            if (heroSlides.length > 0) {
                let currentSlide = 0;
                const totalSlides = heroSlides.length;
                let slideInterval;

                function showSlide(index) {
                    heroSlides.forEach((slide, i) => {
                        if (i === index) {
                            slide.classList.add('active');
                        } else {
                            slide.classList.remove('active');
                        }
                    });
                    heroDots.forEach((dot, i) => {
                        if (i === index) {
                            dot.classList.add('active');
                        } else {
                            dot.classList.remove('active');
                        }
                    });
                    currentSlide = index;
                }

                function nextSlide() {
                    const next = (currentSlide + 1) % totalSlides;
                    showSlide(next);
                }

                function startSlideShow() {
                    slideInterval = setInterval(nextSlide, 5000);
                }

                function resetSlideShow() {
                    clearInterval(slideInterval);
                    startSlideShow();
                }

                heroDots.forEach(dot => {
                    dot.addEventListener('click', function() {
                        const idx = parseInt(this.getAttribute('data-index'));
                        showSlide(idx);
                        resetSlideShow();
                    });
                });

                startSlideShow();
            }

            // Authentic Elementor Intro Animation Controller
            (function() {
                const animElements = document.querySelectorAll('[data-settings]');
                if (!animElements.length) return;

                const animatedItems = [];

                animElements.forEach(function(el) {
                    let settingsStr = el.getAttribute('data-settings');
                    if (!settingsStr) return;
                    try {
                        let cleanStr = settingsStr;
                        if (cleanStr.includes('&quot;') || cleanStr.includes('&#039;')) {
                            const txt = document.createElement('textarea');
                            txt.innerHTML = cleanStr;
                            cleanStr = txt.value;
                        }
                        const settings = JSON.parse(cleanStr);
                        const anim = settings._animation || settings.animation;
                        const delay = parseInt(settings._animation_delay || settings.animation_delay || 0, 10);
                        
                        if (anim) {
                            el.classList.add('elementor-invisible');
                            animatedItems.push({
                                el: el,
                                anim: anim,
                                delay: delay
                            });
                        }
                    } catch(e) {}
                });

                if ('IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(function(entries, obs) {
                        entries.forEach(function(entry) {
                            if (entry.isIntersecting) {
                                const target = entry.target;
                                const item = animatedItems.find(i => i.el === target);
                                if (item) {
                                    if (item.delay > 0) {
                                        target.style.animationDelay = item.delay + 'ms';
                                    }
                                    target.classList.remove('elementor-invisible');
                                    target.classList.add('animated');
                                    target.classList.add(item.anim);
                                    obs.unobserve(target);
                                }
                            }
                        });
                    }, {
                        threshold: 0.05,
                        rootMargin: '0px 0px -30px 0px'
                    });

                    animatedItems.forEach(function(item) {
                        observer.observe(item.el);
                    });
                } else {
                    // Fallback for older browsers
                    animatedItems.forEach(function(item) {
                        item.el.classList.remove('elementor-invisible');
                        item.el.classList.add('animated');
                        item.el.classList.add(item.anim);
                    });
                }
            })();

            // Section /04 Progress Bar Scroll Trigger
            const progressWidgets = document.querySelectorAll('.jkit-progress-bar');
            if (progressWidgets.length && 'IntersectionObserver' in window) {
                const progObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const track = entry.target.querySelector('.skill-track');
                            const num = entry.target.querySelector('.number-percentage');
                            if (track && num) {
                                const val = num.getAttribute('data-value') || '80';
                                setTimeout(() => {
                                    track.style.width = val + '%';
                                }, 200);
                            }
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.15 });

                progressWidgets.forEach(pw => {
                    const track = pw.querySelector('.skill-track');
                    if (track) track.style.width = '0%';
                    progObserver.observe(pw);
                });
            }

            // Floating Scroll Progress Controller & Scroll To Top
            (function() {
                const scrollWidget = document.getElementById('floatingScrollProgress');
                const percentText = document.getElementById('scrollPercentText');
                const progressCircle = document.querySelector('.progress-ring__circle');
                if (!scrollWidget || !percentText || !progressCircle) return;

                const radius = progressCircle.r.baseVal.value;
                const circumference = 2 * Math.PI * radius; // 131.947

                progressCircle.style.strokeDasharray = `${circumference} ${circumference}`;
                progressCircle.style.strokeDashoffset = circumference;

                function setProgress(percent) {
                    const offset = circumference - (percent / 100 * circumference);
                    progressCircle.style.strokeDashoffset = offset;
                    percentText.innerText = Math.round(percent) + '%';
                }

                function updateScroll() {
                    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                    const scrollPercent = docHeight > 0 ? (scrollTop / docHeight) * 100 : 0;
                    
                    setProgress(Math.min(100, Math.max(0, scrollPercent)));

                    if (scrollTop > 100) {
                        scrollWidget.classList.add('visible');
                    } else {
                        scrollWidget.classList.remove('visible');
                    }
                }

                window.addEventListener('scroll', updateScroll, { passive: true });
                updateScroll();

                scrollWidget.addEventListener('click', function() {
                    if (window.appLenis) {
                        window.appLenis.scrollTo(0, { duration: 1.2 });
                    } else {
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                });
            })();

            // Lenis Smooth Momentum Scrolling
            if (typeof Lenis !== 'undefined') {
                const lenis = new Lenis({
                    duration: 1.2,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    orientation: 'vertical',
                    gestureOrientation: 'vertical',
                    smoothWheel: true,
                    wheelMultiplier: 1.05,
                    touchMultiplier: 1.5,
                    infinite: false
                });
                window.appLenis = lenis;

                function lenisRaf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(lenisRaf);
                }
                requestAnimationFrame(lenisRaf);

                if (typeof ScrollTrigger !== 'undefined') {
                    lenis.on('scroll', ScrollTrigger.update);
                    gsap.ticker.add((time) => {
                        lenis.raf(time * 1000);
                    });
                    gsap.ticker.lagSmoothing(0);
                }

                // Smooth scrolling on internal hash links
                document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                    anchor.addEventListener('click', function(e) {
                        const targetId = this.getAttribute('href');
                        if (targetId && targetId !== '#') {
                            const targetEl = document.querySelector(targetId);
                            if (targetEl) {
                                e.preventDefault();
                                lenis.scrollTo(targetEl, { offset: -80, duration: 1.2 });
                            }
                        }
                    });
                });
            }

            // Custom Interactive Cursor & Click Burst Controller
            (function() {
                const dot = document.getElementById('customCursorDot');
                const ring = document.getElementById('customCursorRing');
                if (!dot || !ring) return;

                // Check if device supports fine hover/pointer (Desktop)
                if (window.matchMedia('(hover: none) or (pointer: coarse)').matches) return;

                let isCursorVisible = false;
                let mouseX = window.innerWidth / 2;
                let mouseY = window.innerHeight / 2;
                let ringX = mouseX;
                let ringY = mouseY;

                // Mouse move updates
                window.addEventListener('mousemove', function(e) {
                    mouseX = e.clientX;
                    mouseY = e.clientY;

                    if (!isCursorVisible) {
                        dot.style.opacity = '1';
                        ring.style.opacity = '1';
                        isCursorVisible = true;
                    }

                    // Dot moves instantly to pointer
                    dot.style.left = mouseX + 'px';
                    dot.style.top = mouseY + 'px';
                });

                // Smooth lerp loop for outer ring
                function renderRing() {
                    ringX += (mouseX - ringX) * 0.16;
                    ringY += (mouseY - ringY) * 0.16;

                    ring.style.left = ringX + 'px';
                    ring.style.top = ringY + 'px';

                    requestAnimationFrame(renderRing);
                }
                requestAnimationFrame(renderRing);

                // Mouse leave window
                window.addEventListener('mouseleave', function() {
                    dot.style.opacity = '0';
                    ring.style.opacity = '0';
                    isCursorVisible = false;
                });

                // Interactive elements hover state
                const hoverTargets = 'a, button, input, textarea, select, [role="button"], .hero-dot, .jkit-btn, .jkit-dual-btn, .elementor-button, .testimonial-box, .post-item, .jkit-postblock, .client-slider, .jkit-icon-box, .floating-scroll-widget, .floating-whatsapp-widget';
                
                document.addEventListener('mouseover', function(e) {
                    if (e.target.closest(hoverTargets)) {
                        ring.classList.add('cursor-hover');
                        dot.classList.add('cursor-hover');
                    }
                });

                document.addEventListener('mouseout', function(e) {
                    if (e.target.closest(hoverTargets)) {
                        ring.classList.remove('cursor-hover');
                        dot.classList.remove('cursor-hover');
                    }
                });

                // MouseDown & MouseUp tactile scaling
                window.addEventListener('mousedown', function() {
                    ring.classList.add('cursor-down');
                    dot.classList.add('cursor-down');
                });

                window.addEventListener('mouseup', function() {
                    ring.classList.remove('cursor-down');
                    dot.classList.remove('cursor-down');
                });

                // Click Ripple & Micro-Sparks Burst
                window.addEventListener('click', function(e) {
                    // Click Ripple Wave
                    const ripple = document.createElement('div');
                    ripple.className = 'click-ripple';
                    ripple.style.left = e.clientX + 'px';
                    ripple.style.top = e.clientY + 'px';
                    document.body.appendChild(ripple);

                    // Dynamic 6-point Micro Sparks
                    for (let i = 0; i < 6; i++) {
                        const spark = document.createElement('div');
                        spark.className = 'click-spark';
                        spark.style.left = e.clientX + 'px';
                        spark.style.top = e.clientY + 'px';
                        const angle = (i / 6) * 2 * Math.PI + (Math.random() * 0.4 - 0.2);
                        const distance = 20 + Math.random() * 25;
                        const tx = (Math.cos(angle) * distance).toFixed(1) + 'px';
                        const ty = (Math.sin(angle) * distance).toFixed(1) + 'px';
                        spark.style.setProperty('--tx', tx);
                        spark.style.setProperty('--ty', ty);
                        document.body.appendChild(spark);
                        setTimeout(() => spark.remove(), 550);
                    }

                    setTimeout(() => ripple.remove(), 650);
                });
            })();

            // Schedule an Appointment: GSAP ScrollTrigger Cinematic Parallax
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);
                
                document.querySelectorAll('.fixs-cta-parallax-section').forEach(function(section) {
                    const bg = section.querySelector('.fixs-cta-parallax-bg');
                    if (bg) {
                        gsap.fromTo(bg,
                            { yPercent: -18 },
                            {
                                yPercent: 18,
                                ease: 'none',
                                scrollTrigger: {
                                    trigger: section,
                                    start: 'top bottom',
                                    end: 'bottom top',
                                    scrub: true
                                }
                            }
                        );
                    }
                });
            }
        });
    </script>
    @yield('scripts')
</body>
</html>