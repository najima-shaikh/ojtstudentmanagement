<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      x-data="{
          dark: localStorage.getItem('sms_dark') === 'true',
          mobileMenu: false,
          lightbox: null,
          detailModal: null,
          admissionPopup: false,
          scrolled: false,
          scrollProgress: 0,
          showTopBtn: false,
          initSite() {
              const parallaxEls = document.querySelectorAll('[data-parallax]');
              const floatEls = document.querySelectorAll('[data-parallax-y]');
              let ticking = false;

              const renderScroll = () => {
                  const y = window.scrollY || 0;
                  const vh = window.innerHeight || 800;
                  this.scrolled = y > 36;
                  this.showTopBtn = y > 460;
                  const docH = document.documentElement.scrollHeight - vh;
                  this.scrollProgress = docH > 0 ? Math.min(100, (y / docH) * 100) : 0;

                  // Subtle hero/section background parallax
                  parallaxEls.forEach(el => {
                      const speed = parseFloat(el.dataset.parallax || '0.16');
                      const baseScale = parseFloat(el.dataset.scale || '1');
                      el.style.transform = `translate3d(0, ${(y * speed).toFixed(1)}px, 0) scale(${baseScale})`;
                  });

                  // Subtle depth parallax for editorial frames & portraits
                  floatEls.forEach(el => {
                      const rect = el.getBoundingClientRect();
                      const progress = (rect.top + rect.height * 0.5 - vh * 0.5) / vh;
                      const range = parseFloat(el.dataset.parallaxY || '24');
                      const offset = Math.max(-range, Math.min(range, progress * range));
                      el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
                  });

                  ticking = false;
              };

              window.addEventListener('scroll', () => {
                  if (!ticking) {
                      window.requestAnimationFrame(renderScroll);
                      ticking = true;
                  }
              }, { passive: true });
              renderScroll();

              // Editorial scroll reveal observer
              const io = new IntersectionObserver((entries) => {
                  entries.forEach(entry => {
                      if (entry.isIntersecting) {
                          entry.target.classList.add('is-visible');
                          if (entry.target.dataset.count) {
                              this.animateCount(entry.target);
                          }
                          io.unobserve(entry.target);
                      }
                  });
              }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
              document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right, .reveal-line, [data-count]').forEach(el => io.observe(el));

              if (!sessionStorage.getItem('sms_admission_popup_seen')) {
                  setTimeout(() => {
                      this.admissionPopup = true;
                      sessionStorage.setItem('sms_admission_popup_seen', '1');
                  }, 1800);
              }
          },
          animateCount(el) {
              const target = parseInt(el.dataset.count, 10) || 0;
              const suffix = el.dataset.suffix || '';
              const duration = 1200;
              const start = performance.now();
              const tick = (now) => {
                  const p = Math.min(1, (now - start) / duration);
                  const eased = 1 - Math.pow(1 - p, 3);
                  el.textContent = Math.floor(target * eased) + suffix;
                  if (p < 1) requestAnimationFrame(tick);
                  else el.textContent = target + suffix;
              };
              requestAnimationFrame(tick);
          },
          copyInfo(text, label) {
              navigator.clipboard?.writeText(text);
              window.Swal?.fire({
                  toast: true,
                  position: 'top-end',
                  icon: 'success',
                  title: label + ' copied!',
                  text: text,
                  showConfirmButton: false,
                  timer: 2600,
                  timerProgressBar: true,
              });
          }
      }"
      x-init="initSite()"
      :class="{ 'dark': dark }"
      class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $schoolName = $settings['school_name'] ?? 'Chandneshwar Vidyalaya, Chandanapuri Sangamner';
        $schoolCode = $settings['school_code'] ?? 'EPHS-510';
        $schoolAddress = $settings['school_address'] ?? 'Chandanapuri, Maharashtra';
        $schoolPhone = $settings['school_phone'] ?? '+91 98765 43210';
        $schoolEmail = $settings['school_email'] ?? 'info@chandneshwar.edu';
        $principalName = $settings['principal_name'] ?? 'Ashok Changdev Khemnar';
    @endphp
    <title>{{ $schoolName }} — Excellence in Education (Class 5th to 10th)</title>
    <meta name="description" content="{{ $schoolName }} ({{ $schoolCode }}), {{ $schoolAddress }}. Modern school management portal and quality education for Classes 5th to 10th with smart classrooms, academics, sports, and online admissions.">
    <meta name="keywords" content="Chandneshwar Vidyalaya, Chandanapuri, Sangamner school, Class 5th to 10th, Maharashtra school, online admission, student portal, {{ $schoolCode }}">
    <meta name="author" content="{{ $schoolName }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#991B1B">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $schoolName }}">
    <meta property="og:title" content="{{ $schoolName }} — Excellence in Education (Class 5th to 10th)">
    <meta property="og:description" content="Official school website & digital portal of {{ $schoolName }} for Classes 5th to 10th — academics, admissions, notices, gallery, and portals.">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/campus-hero-chandneshwar.jpg') }}">
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $schoolName }}">
    <meta name="twitter:description" content="Quality education for Classes 5th to 10th in {{ $schoolAddress }}.">
    <meta name="twitter:image" content="{{ asset('images/campus-hero-chandneshwar.jpg') }}">
    <!-- Structured Data (Schema.org School) -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "School",
        "name": "{{ $schoolName }}",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/school-logo.png') }}",
        "image": "{{ asset('images/campus-hero-chandneshwar.jpg') }}",
        "telephone": "{{ $schoolPhone }}",
        "email": "{{ $schoolEmail }}",
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ $schoolAddress }}",
            "addressLocality": "Sangamner",
            "addressRegion": "Maharashtra",
            "addressCountry": "IN"
        }
    }
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,400;0,700;0,900;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        .font-serif-academic { font-family: 'Merriweather', Georgia, serif; }

        /* Authentic School Logo Color System */
        .bg-brand-ink { background-color: #171313; }
        .bg-brand-crimson { background-color: #991B1B; }
        .bg-brand-crimson-dark { background-color: #7F1D1D; }
        .bg-brand-emerald { background-color: #0A5C39; }
        .bg-brand-ivory { background-color: #FAF8F4; }
        .bg-brand-parchment { background-color: #F3EFE7; }
        .text-brand-ink { color: #171313; }
        .text-brand-crimson { color: #991B1B; }
        .text-brand-emerald { color: #0A5C39; }
        .text-brand-gold { color: #D99B26; }
        .border-brand-crimson { border-color: #991B1B; }
        .border-brand-emerald { border-color: #0A5C39; }
        .border-brand-gold { border-color: #D99B26; }

        /* Full-Bleed Hero Video — Zoomed clean to hide YouTube chrome & controls */
        .hero-video-wrap {
            will-change: transform;
        }
        .hero-video-frame {
            position: absolute;
            top: 50%;
            left: 50%;
            width: max(112vw, 198vh);
            height: max(63vw, 112vh);
            min-width: 112%;
            min-height: 112%;
            transform: translate(-50%, -50%) scale(1.16);
            pointer-events: none;
            border: 0;
        }
        .hero-scrim {
            background:
                linear-gradient(180deg, rgba(23, 19, 19, 0.28) 0%, rgba(23, 19, 19, 0.14) 36%, rgba(23, 19, 19, 0.72) 78%, rgba(23, 19, 19, 0.90) 100%),
                linear-gradient(95deg, rgba(23, 19, 19, 0.76) 0%, rgba(23, 19, 19, 0.36) 52%, rgba(23, 19, 19, 0.10) 100%);
        }

        /* Fixed Parallax Callout Band */
        .parallax-band {
            background-attachment: fixed;
            background-position: center;
            background-size: cover;
        }
        @media (max-width: 1024px) {
            .parallax-band { background-attachment: scroll; }
        }

        /* Subtle Academic Nav Underline */
        .edu-nav-link {
            position: relative;
            padding: 0.45rem 0.1rem;
        }
        .edu-nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 0;
            height: 2.5px;
            background-color: #991B1B;
            transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .dark .edu-nav-link::after { background-color: #D99B26; }
        .edu-nav-link:hover::after { width: 100%; }

        /* Subtle Editorial Entrance & Scroll Reveals */
        @keyframes heroRise {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .hero-enter-1 { animation: heroRise 0.8s cubic-bezier(0.22, 1, 0.36, 1) 0.10s both; }
        .hero-enter-2 { animation: heroRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.24s both; }
        .hero-enter-3 { animation: heroRise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.38s both; }

        .reveal-up {
            opacity: 0;
            transform: translateY(26px);
            transition: opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1), transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-28px);
            transition: opacity 0.78s cubic-bezier(0.22, 1, 0.36, 1), transform 0.78s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-right {
            opacity: 0;
            transform: translateX(28px);
            transition: opacity 0.78s cubic-bezier(0.22, 1, 0.36, 1), transform 0.78s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-up.is-visible,
        .reveal-left.is-visible,
        .reveal-right.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
        .reveal-line {
            width: 0;
            transition: width 0.85s cubic-bezier(0.22, 1, 0.36, 1) 0.15s;
        }
        .reveal-line.is-visible {
            width: 2.75rem;
        }
        .reveal-delay-1 { transition-delay: 90ms; }
        .reveal-delay-2 { transition-delay: 180ms; }
        .reveal-delay-3 { transition-delay: 270ms; }

        @media (prefers-reduced-motion: reduce) {
            .reveal-up, .reveal-left, .reveal-right { opacity: 1; transform: none; transition: none; }
            .hero-enter-1, .hero-enter-2, .hero-enter-3 { animation: none; }
            .parallax-band { background-attachment: scroll; }
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-[#1E1A1A] dark:bg-[#121010] dark:text-stone-100 antialiased overflow-x-hidden">

    <!-- Subtle Scroll Progress Line (Logo Crimson → Gold → Emerald) -->
    <div class="fixed top-0 left-0 z-[60] h-[3px] bg-gradient-to-r from-[#991B1B] via-[#D99B26] to-[#0A5C39] transition-all duration-150"
         :style="`width: ${scrollProgress}%`"></div>

    <!-- 1. TOP INSTITUTIONAL UTILITY BAR -->
    <div class="bg-brand-ink text-stone-200 text-[11px] font-medium border-b border-white/10">
        <div class="w-full pl-2 sm:pl-3 lg:pl-4 pr-4 sm:pr-6 lg:pr-8 h-9 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4 truncate">
                <button type="button" @click="copyInfo(@js($schoolPhone), 'Phone number')" class="inline-flex items-center gap-1.5 hover:text-[#F5C55B] transition whitespace-nowrap">
                    <i data-lucide="phone" class="w-3 h-3 text-[#D99B26]"></i>
                    <span>{{ $schoolPhone }}</span>
                </button>
                <span class="hidden sm:inline text-white/20">|</span>
                <button type="button" @click="copyInfo(@js($schoolEmail), 'Email address')" class="hidden sm:inline-flex items-center gap-1.5 hover:text-[#F5C55B] transition whitespace-nowrap">
                    <i data-lucide="mail" class="w-3 h-3 text-[#D99B26]"></i>
                    <span>{{ $schoolEmail }}</span>
                </button>
                <span class="hidden lg:inline text-white/20">|</span>
                <span class="hidden lg:inline-flex items-center gap-1.5 text-stone-400 truncate">
                    <i data-lucide="map-pin" class="w-3 h-3 text-[#D99B26]"></i>
                    <span>{{ $schoolAddress }}</span>
                </span>
            </div>

            <div class="flex items-center gap-3 shrink-0 uppercase tracking-wider text-[10px] font-bold">
                <button type="button" @click="admissionPopup = true" class="hidden md:inline-flex items-center gap-1.5 text-[#F5C55B] hover:text-white transition whitespace-nowrap">
                    Admissions 2026–27
                </button>
                @auth
                    <span class="hidden md:inline text-white/20">|</span>
                    <a href="{{ route('dashboard') }}" class="text-emerald-400 hover:text-emerald-300 whitespace-nowrap">Dashboard</a>
                @else
                    <span class="hidden md:inline text-white/20">|</span>
                    <a href="{{ route('login.student') }}" class="hover:text-[#F5C55B] transition whitespace-nowrap">Student Portal</a>
                    <span class="text-white/20">|</span>
                    <a href="{{ route('login.staff') }}" class="hidden sm:inline hover:text-[#F5C55B] transition whitespace-nowrap">Staff Portal</a>
                    <span class="hidden sm:inline text-white/20">|</span>
                    <a href="{{ route('login.admin') }}" class="hover:text-[#F5C55B] transition whitespace-nowrap">Admin</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- 2. CLEAN ACADEMIC WHITE HEADER (Logo Left-0) -->
    <header :class="scrolled ? 'shadow-md border-stone-200 dark:border-stone-800' : 'border-stone-200/80 dark:border-stone-800'"
            class="sticky top-0 z-40 bg-white/95 dark:bg-[#171313]/95 backdrop-blur-md border-b transition-all duration-200">
        <div class="w-full pl-2 sm:pl-3 lg:pl-4 pr-4 sm:pr-6 lg:pr-8 h-[84px] flex items-center justify-between gap-4">
            <!-- School Logo & Full Name -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0 shrink xl:shrink-0 group">
                <img src="{{ asset('images/school-logo.png') }}"
                     alt="{{ $schoolName }} Logo"
                     class="h-12 sm:h-16 w-auto object-contain shrink-0 transition-transform duration-300 group-hover:scale-105">
                <div class="min-w-0">
                    <div class="font-serif-academic font-bold text-[12px] sm:text-[14px] 2xl:text-[15.5px] leading-tight text-[#171313] dark:text-white truncate sm:whitespace-normal xl:whitespace-nowrap">{{ $schoolName }}</div>
                    <div class="text-[9.5px] sm:text-[10px] font-bold uppercase tracking-[0.12em] text-[#991B1B] dark:text-[#F5C55B] truncate mt-0.5">Classes 5th to 10th · Code: {{ $schoolCode }}</div>
                </div>
            </a>

            <!-- Clean Navigation -->
            <nav class="hidden xl:flex items-center gap-4 2xl:gap-6 text-[12px] 2xl:text-[13px] font-bold uppercase tracking-[0.05em] text-stone-700 dark:text-stone-200 shrink-0">
                <a href="#home" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">Home</a>
                <a href="#about" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">About</a>
                <a href="#facilities" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">Facilities</a>
                <a href="#academics" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">Academics</a>
                <a href="#gallery" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">Gallery</a>
                <a href="#school-video" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">Video</a>
                <a href="#notices" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">Notices</a>
                <a href="#contact" class="edu-nav-link hover:text-[#991B1B] dark:hover:text-[#F5C55B] transition whitespace-nowrap">Contact</a>
            </nav>

            <!-- Action Controls -->
            <div class="flex items-center gap-2.5 shrink-0">
                <button @click="dark = !dark; localStorage.setItem('sms_dark', dark)"
                        class="w-9 h-9 border border-stone-200 dark:border-stone-700 text-stone-600 dark:text-stone-300 hover:bg-stone-100 dark:hover:bg-stone-800 flex items-center justify-center transition" title="Toggle Theme">
                    <i data-lucide="moon" x-show="!dark" class="w-4 h-4"></i>
                    <i data-lucide="sun" x-show="dark" class="w-4 h-4 text-[#D99B26]" x-cloak></i>
                </button>

                <a href="{{ route('public.admission') }}"
                   class="hidden sm:inline-flex items-center px-4 py-2.5 border-2 border-[#991B1B] text-[#991B1B] dark:text-[#F5C55B] dark:border-[#D99B26] hover:bg-[#991B1B] hover:text-white text-xs font-bold uppercase tracking-wider transition whitespace-nowrap">
                    Apply Now
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-brand-crimson hover:bg-brand-crimson-dark text-white text-xs font-bold uppercase tracking-wider transition whitespace-nowrap">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-brand-crimson hover:bg-brand-crimson-dark text-white text-xs font-bold uppercase tracking-wider transition whitespace-nowrap">
                        <span>Sign In</span>
                    </a>
                @endauth

                <button @click="mobileMenu = !mobileMenu" class="xl:hidden w-9 h-9 border border-stone-200 dark:border-stone-700 flex items-center justify-center">
                    <i data-lucide="menu" x-show="!mobileMenu" class="w-5 h-5"></i>
                    <i data-lucide="x" x-show="mobileMenu" class="w-5 h-5" x-cloak></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenu" x-transition x-cloak @click.away="mobileMenu = false" class="xl:hidden border-t border-stone-200 dark:border-stone-800 bg-white dark:bg-[#171313] px-5 py-4 space-y-1 text-sm font-bold uppercase tracking-wide shadow-xl">
            <a @click="mobileMenu = false" href="#home" class="block py-2.5 border-b border-stone-100 dark:border-stone-800">Home</a>
            <a @click="mobileMenu = false" href="#about" class="block py-2.5 border-b border-stone-100 dark:border-stone-800">About</a>
            <a @click="mobileMenu = false" href="#facilities" class="block py-2.5 border-b border-stone-100 dark:border-stone-800">Facilities</a>
            <a @click="mobileMenu = false" href="#academics" class="block py-2.5 border-b border-stone-100 dark:border-stone-800">Academics</a>
            <a @click="mobileMenu = false" href="#gallery" class="block py-2.5 border-b border-stone-100 dark:border-stone-800">Gallery</a>
            <a @click="mobileMenu = false" href="#school-video" class="block py-2.5 border-b border-stone-100 dark:border-stone-800">Video</a>
            <a @click="mobileMenu = false" href="#notices" class="block py-2.5 border-b border-stone-100 dark:border-stone-800">Notices</a>
            <a @click="mobileMenu = false" href="#contact" class="block py-2.5">Contact</a>
            <div class="grid grid-cols-2 gap-2 pt-3">
                <a href="{{ route('login.student') }}" class="py-2.5 text-center text-xs bg-brand-ivory dark:bg-stone-800 text-brand-crimson dark:text-[#F5C55B] font-bold">Student Portal</a>
                <a href="{{ route('login.staff') }}" class="py-2.5 text-center text-xs bg-brand-ivory dark:bg-stone-800 text-brand-emerald dark:text-emerald-400 font-bold">Staff Portal</a>
            </div>
            <a href="{{ route('public.admission') }}" class="block py-3 text-center text-xs bg-brand-crimson text-white font-bold mt-2">Online Admission Form</a>
        </div>
    </header>

    <!-- 3. FULL-HEIGHT CINEMA VIDEO HERO (Zero Controls / Zero Buttons / Subtle Parallax) -->
    <section id="home" class="relative h-[70vh] min-h-[460px] sm:h-[82vh] sm:min-h-[580px] lg:h-[90vh] flex items-end overflow-hidden bg-brand-ink">
        <div class="hero-video-wrap absolute inset-0 overflow-hidden" data-parallax="0.16" data-scale="1.05">
            @if(file_exists(public_path('videos/hero-campus.mp4')))
                <!-- Local HTML5 Video: Instant poster paint, zero controls, smooth background streaming -->
                <video autoplay muted loop playsinline preload="metadata"
                       poster="{{ asset('images/campus-hero-chandneshwar.jpg') }}"
                       class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none select-none">
                    <source src="{{ asset('videos/hero-campus.mp4') }}?v={{ filemtime(public_path('videos/hero-campus.mp4')) }}" type="video/mp4">
                </video>
            @else
                <!-- Direct YouTube Background Video (drop MP4 at public/videos/hero-campus.mp4 for guaranteed zero browser overlay) -->
                <iframe
                    class="hero-video-frame"
                    src="https://www.youtube-nocookie.com/embed/Oer07F5XhU4?autoplay=1&mute=1&loop=1&playlist=Oer07F5XhU4&start=14&controls=0&rel=0&modestbranding=1&playsinline=1&iv_load_policy=3&disablekb=1&fs=0&cc_load_policy=0"
                    title="{{ $schoolName }} Campus Video"
                    allow="autoplay; encrypted-media"
                    referrerpolicy="strict-origin-when-cross-origin"
                    tabindex="-1">
                </iframe>
            @endif
            <!-- Invisible Interaction Shield: blocks hover/click/play-pause popups over the video -->
            <div class="absolute inset-0 z-[2] bg-transparent pointer-events-auto" aria-hidden="true"></div>
        </div>

        <!-- Clean Documentary Gradient Scrim (no AI grids or neon glows) -->
        <div class="absolute inset-0 z-[3] hero-scrim pointer-events-none"></div>

        <!-- Clean Academic Hero Typography -->
        <div class="relative z-10 w-full max-w-[1380px] mx-auto px-5 sm:px-8 lg:px-12 pb-16 sm:pb-20 lg:pb-24">
            <div class="max-w-3xl space-y-5 text-white">
                <div class="hero-enter-1 flex items-center gap-3 text-[11px] sm:text-xs font-bold uppercase tracking-[0.24em] text-[#F5C55B]">
                    <span class="w-10 h-[2px] bg-[#D99B26]"></span>
                    <span>Excellence · Discipline · Innovation</span>
                </div>

                <h1 class="hero-enter-2 font-serif-academic text-3xl sm:text-5xl lg:text-[3.6rem] font-bold leading-[1.16] tracking-tight text-white drop-shadow-[0_4px_18px_rgba(0,0,0,0.45)]">
                    Empowering Students with
                    <span class="text-[#F5C55B]">Academic Excellence</span>
                    &amp; Strong Values
                </h1>

                <p class="hero-enter-3 border-l-[3px] border-[#0F7A4D] pl-5 text-base sm:text-lg text-stone-100/95 leading-relaxed max-w-2xl font-normal">
                    A nurturing, disciplined, and modern learning community for Classes 5th to 10th — combining smart classrooms, laboratories, sports, and a unified digital school management portal.
                </p>
            </div>
        </div>
    </section>

    <!-- 4. HERITAGE CRIMSON STATISTICS STRIP (Logo Red + Gold Rule) -->
    <section class="relative z-20 bg-brand-crimson text-white border-t-4 border-[#D99B26] shadow-lg">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-white/15">
                <div class="py-8 px-4 sm:px-6 text-center reveal-up">
                    <div class="font-serif-academic text-3xl sm:text-4xl font-bold tabular-nums text-white" data-count="{{ $stats['students'] }}" data-suffix="+">{{ $stats['students'] }}+</div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#FDE68A] mt-2">Active Students</div>
                </div>
                <div class="py-8 px-4 sm:px-6 text-center reveal-up reveal-delay-1">
                    <div class="font-serif-academic text-3xl sm:text-4xl font-bold tabular-nums text-white" data-count="{{ $stats['teachers'] }}" data-suffix="+">{{ $stats['teachers'] }}+</div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#FDE68A] mt-2">Qualified Faculty</div>
                </div>
                <div class="py-8 px-4 sm:px-6 text-center reveal-up reveal-delay-2">
                    <div class="font-serif-academic text-3xl sm:text-4xl font-bold tabular-nums text-white" data-count="{{ $stats['classes'] }}">{{ $stats['classes'] }}</div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#FDE68A] mt-2">Classes (5th–10th)</div>
                </div>
                <div class="py-8 px-4 sm:px-6 text-center reveal-up reveal-delay-3">
                    <div class="font-serif-academic text-3xl sm:text-4xl font-bold tabular-nums text-white" data-count="{{ $stats['subjects'] }}">{{ $stats['subjects'] }}</div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#FDE68A] mt-2">Core Subjects</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. ABOUT & PRINCIPAL'S MESSAGE (Parallax Depth Portrait) -->
    <section id="about" class="py-20 lg:py-28 bg-white dark:bg-[#121010] overflow-x-clip">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                <!-- Portrait with subtle opposing parallax frame -->
                <div class="lg:col-span-5 reveal-left">
                    <div class="relative mx-auto max-w-md">
                        <div data-parallax-y="22" class="absolute -bottom-5 -right-5 w-full h-full border-2 border-[#0A5C39] bg-brand-ivory dark:bg-stone-900 hidden sm:block will-change-transform"></div>
                        <div data-parallax-y="-12" class="relative bg-stone-100 overflow-hidden shadow-xl will-change-transform">
                            <img src="{{ asset('images/principal.png') }}"
                                 alt="{{ $principalName }} — Principal"
                                 loading="lazy" decoding="async"
                                 class="w-full h-[380px] sm:h-[460px] object-cover object-center transition-transform duration-700 hover:scale-[1.03]">
                            <div class="bg-brand-ink px-6 py-5 text-white border-t-4 border-[#991B1B]">
                                <div class="font-serif-academic text-lg font-bold">{{ $principalName }}</div>
                                <div class="text-[11px] uppercase tracking-[0.16em] text-[#F5C55B] font-bold mt-1">Principal · {{ $schoolName }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Institutional Narrative -->
                <div class="lg:col-span-7 space-y-6 reveal-right">
                    <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-crimson dark:text-[#F5C55B]">
                        <span class="reveal-line h-[2px] bg-[#D99B26]"></span>
                        About Our Institution
                    </div>
                    <h2 class="font-serif-academic text-3xl sm:text-4xl font-bold text-[#171313] dark:text-white leading-snug">
                        Building Strong Foundations for Lifelong Success
                    </h2>
                    <p class="text-stone-600 dark:text-stone-300 leading-relaxed text-[15px] sm:text-base">
                        At <strong>{{ $schoolName }}</strong>, we believe education extends far beyond textbooks. From Class 5th to Class 10th, our mission is to foster intellectual curiosity, moral integrity, discipline, and leadership within a safe, supportive campus.
                    </p>
                    <blockquote class="font-serif-academic border-l-4 border-[#991B1B] bg-brand-ivory dark:bg-stone-900 px-6 py-5 text-stone-700 dark:text-stone-200 italic text-[15px] leading-relaxed">
                        “Every child carries unique potential. Through dedicated mentoring, modern smart classrooms, and close partnership with parents, we prepare our students not just for board examinations, but for life.”
                    </blockquote>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        @php
                            $pillars = [
                                ['check-circle-2', 'Value-Based Education', 'Character, discipline & social responsibility.', 'text-brand-crimson bg-red-50 dark:bg-red-950/40'],
                                ['monitor-play', 'Smart Classrooms & Labs', 'Interactive digital & practical learning.', 'text-brand-emerald bg-emerald-50 dark:bg-emerald-950/40'],
                                ['trophy', 'Sports & House Spirit', 'Cricket, Kabaddi, Kho-Kho, Athletics & Yoga.', 'text-amber-700 bg-amber-50 dark:bg-amber-950/40'],
                                ['shield-check', 'Digital Parent Connect', 'Live attendance, report cards & fee receipts.', 'text-brand-ink dark:text-stone-200 bg-stone-100 dark:bg-stone-800'],
                            ];
                        @endphp
                        @foreach($pillars as [$icon, $title, $desc, $colorCls])
                            <div class="p-4 border border-stone-200 dark:border-stone-800 hover:border-[#991B1B] dark:hover:border-[#D99B26] transition-all duration-300 flex items-start gap-3.5 bg-white dark:bg-stone-900/70 hover:-translate-y-0.5 hover:shadow-md">
                                <div class="w-10 h-10 {{ $colorCls }} flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <div class="font-bold text-sm text-[#171313] dark:text-white">{{ $title }}</div>
                                    <div class="text-xs text-stone-500 dark:text-stone-400 mt-0.5">{{ $desc }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. CAMPUS FACILITIES (100% Real School Photographs — Zero AI Images) -->
    <section id="facilities" class="py-20 lg:py-28 bg-brand-ivory dark:bg-[#171414] border-y border-stone-200 dark:border-stone-800">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12 reveal-up">
                <div>
                    <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-emerald dark:text-emerald-400 mb-2">
                        <span class="reveal-line h-[2px] bg-[#0A5C39]"></span> Campus Facilities
                    </div>
                    <h2 class="font-serif-academic text-3xl sm:text-4xl font-bold text-[#171313] dark:text-white">
                        Modern Infrastructure for Complete Learning
                    </h2>
                </div>
                <p class="text-sm text-stone-600 dark:text-stone-400 max-w-md">
                    Purpose-built academic, digital, reading, and cultural spaces designed to help every student thrive.
                </p>
            </div>

            @php
                $facilities = [
                    ['img' => 'images/gallery/school-03.png', 'title' => 'School Campus & Courtyard', 'tag' => 'Campus', 'accent' => 'border-b-[#991B1B]', 'desc' => 'Bright, spacious campus environment supporting focused learning, teamwork, and student discipline.'],
                    ['img' => 'images/gallery/school-05.png', 'title' => 'Morning Assembly Grounds', 'tag' => 'Community', 'accent' => 'border-b-[#0A5C39]', 'desc' => 'Daily gatherings that build confidence, shared values, leadership, and a strong sense of belonging.'],
                    ['img' => 'images/gallery/school-06.png', 'title' => 'Eco & Nature Initiatives', 'tag' => 'Environment', 'accent' => 'border-b-[#D99B26]', 'desc' => 'Tree plantation and green campus drives instilling responsibility toward nature and society.'],
                    ['img' => 'images/gallery/school-07.png', 'title' => 'Cultural & Arts Programs', 'tag' => 'Co-Curricular', 'accent' => 'border-b-[#991B1B]', 'desc' => 'Traditional processions, music, speech, and festival programs celebrating heritage and creativity.'],
                    ['img' => 'images/gallery/school-08.png', 'title' => 'Academic Building', 'tag' => 'Academics', 'accent' => 'border-b-[#0A5C39]', 'desc' => 'Well-maintained academic wing serving Classes 5th to 10th with structured daily timetables.'],
                    ['img' => 'images/gallery/school-01.png', 'title' => 'Student Activities & NSS', 'tag' => 'Leadership', 'accent' => 'border-b-[#D99B26]', 'desc' => 'Community service rallies and group programs fostering civic duty and active citizenship.'],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-7">
                @foreach($facilities as $idx => $fac)
                    <article class="reveal-up {{ $idx % 3 === 1 ? 'reveal-delay-1' : ($idx % 3 === 2 ? 'reveal-delay-2' : '') }} group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 border-b-4 {{ $fac['accent'] }} shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col hover:-translate-y-1">
                        <div class="relative h-56 overflow-hidden bg-stone-200">
                            <img src="{{ asset($fac['img']) }}" alt="{{ $fac['title'] }}" class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105" loading="lazy">
                        </div>
                        <div class="p-6 flex-1 flex flex-col">
                            <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-crimson dark:text-[#F5C55B]">{{ $fac['tag'] }}</span>
                            <h3 class="font-serif-academic font-bold text-lg text-[#171313] dark:text-white mt-1.5">{{ $fac['title'] }}</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-stone-600 dark:text-stone-400">{{ $fac['desc'] }}</p>
                            <div class="mt-auto pt-5 text-[11px] font-bold uppercase tracking-wider text-brand-emerald dark:text-emerald-400 inline-flex items-center gap-1.5">
                                Learn. Explore. Excel. <i data-lucide="arrow-right" class="w-3.5 h-3.5 text-[#D99B26] group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 7. ACADEMIC PROGRAMMES (Underline Editorial Tabs) -->
    <section id="academics" class="py-20 lg:py-28 bg-white dark:bg-[#121010]" x-data="{ activeClass: {{ $classes->first()?->id ?? 0 }} }">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal-up">
                <div>
                    <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-crimson dark:text-[#F5C55B] mb-2">
                        <span class="reveal-line h-[2px] bg-[#D99B26]"></span> Academic Programmes
                    </div>
                    <h2 class="font-serif-academic text-3xl sm:text-4xl font-bold text-[#171313] dark:text-white">
                        Classes 5th to 10th Curriculum
                    </h2>
                </div>
                <p class="text-sm text-stone-500 max-w-md">Select a class to inspect its active divisions and curriculum subjects directly from our database.</p>
            </div>

            <div class="flex flex-wrap gap-6 border-b border-stone-200 dark:border-stone-800 mb-8 reveal-up">
                @foreach($classes as $cls)
                    <button @click="activeClass = {{ $cls->id }}"
                            :class="activeClass === {{ $cls->id }} ? 'text-[#991B1B] dark:text-[#F5C55B] border-[#991B1B] dark:border-[#D99B26]' : 'text-stone-500 border-transparent hover:text-[#171313] dark:hover:text-white'"
                            class="pb-3.5 -mb-px border-b-[3px] text-sm font-bold uppercase tracking-wider transition">
                        {{ $cls->name }}
                    </button>
                @endforeach
            </div>

            @foreach($classes as $cls)
                <div x-show="activeClass === {{ $cls->id }}"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-cloak
                     class="bg-brand-ivory dark:bg-stone-900 border border-stone-200 dark:border-stone-800 p-7 sm:p-10">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-4 space-y-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-brand-emerald text-white text-[11px] font-bold uppercase tracking-wider">
                                {{ $cls->divisions_count }} Divisions (A, B, C)
                            </span>
                            <h3 class="font-serif-academic text-3xl font-bold text-[#171313] dark:text-white">{{ $cls->name }}</h3>
                            <p class="text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                                Comprehensive syllabus with unit tests, terminal examinations, practical evaluations, homework tracking, and official PDF report cards.
                            </p>
                            <a href="{{ route('public.admission') }}" class="inline-flex items-center gap-2 px-5 py-3 bg-brand-crimson hover:bg-brand-crimson-dark text-white text-xs font-bold uppercase tracking-wider transition">
                                Apply for {{ $cls->name }} <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3.5">
                            @forelse($cls->subjects as $sub)
                                <div class="bg-white dark:bg-stone-950 border border-stone-200 dark:border-stone-800 border-l-4 border-l-[#991B1B] p-4 flex items-center gap-3 hover:shadow-md hover:-translate-y-0.5 transition">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-[#171313] dark:text-white truncate">{{ $sub->name }}</div>
                                        <div class="text-[11px] text-stone-500 uppercase mt-0.5">{{ $sub->code }} · {{ $sub->category }}</div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-stone-500">Subjects will be published soon.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- 8. CAMPUS PHOTO GALLERY -->
    <section id="gallery" class="py-20 lg:py-28 bg-brand-ink text-white" x-data="{ currentSlide: 0, totalSlides: 10 }" x-init="setInterval(() => currentSlide = (currentSlide + 1) % totalSlides, 5200)">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 reveal-up">
                <div>
                    <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-[#F5C55B] mb-2">
                        <span class="reveal-line h-[2px] bg-[#D99B26]"></span> Photo Gallery
                    </div>
                    <h2 class="font-serif-academic text-3xl sm:text-4xl font-bold">Life at {{ $schoolName }}</h2>
                </div>
                <p class="text-sm text-stone-300">School memories, activities, and campus life</p>
            </div>

            @php
                $gallery = [
                    ['src' => 'images/gallery/school-01.png', 'caption' => 'National Service Scheme Welcome Rally'],
                    ['src' => 'images/gallery/school-02.png', 'caption' => 'Students Taking Part in a Community Activity'],
                    ['src' => 'images/gallery/school-03.png', 'caption' => 'Students Gathered at the School Campus'],
                    ['src' => 'images/gallery/school-04.png', 'caption' => 'Addressing Students at a School Assembly'],
                    ['src' => 'images/gallery/school-05.png', 'caption' => 'Students Gathered for a School Assembly'],
                    ['src' => 'images/gallery/school-06.png', 'caption' => 'School Tree Plantation Activity'],
                    ['src' => 'images/gallery/school-07.png', 'caption' => 'Students in a Cultural Procession'],
                    ['src' => 'images/gallery/school-08.png', 'caption' => 'Students Assemble Outside the School'],
                    ['src' => 'images/gallery/school-09.png', 'caption' => 'Students Gathered for a School Address'],
                    ['src' => 'images/gallery/school-11.png', 'caption' => 'Students at a School Event'],
                ];
            @endphp

            <div class="relative aspect-[4/3] sm:aspect-[16/8] overflow-hidden bg-black/40 border border-white/15">
                @foreach($gallery as $index => $g)
                    <button type="button"
                            x-show="currentSlide === {{ $index }}"
                            x-transition.opacity.duration.600ms
                            @click="lightbox = { src: '{{ asset($g['src']) }}', caption: '{{ $g['caption'] }}' }"
                            aria-label="View full-size photo: {{ $g['caption'] }}"
                            class="group absolute inset-0 block h-full w-full overflow-hidden text-left focus:outline-none">
                        <img src="{{ asset($g['src']) }}" alt="{{ $g['caption'] }}" class="absolute inset-0 h-full w-full object-cover object-center transition-transform duration-700 group-hover:scale-105" loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#171313]/90 via-transparent to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-6 sm:p-9">
                            <div>
                                <div class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#F5C55B]">Chandneshwar Vidyalaya</div>
                                <div class="mt-1 font-serif-academic text-lg font-bold text-white sm:text-2xl">{{ $g['caption'] }}</div>
                            </div>
                            <span class="hidden h-11 w-11 shrink-0 items-center justify-center bg-white text-[#171313] group-hover:bg-[#991B1B] group-hover:text-white transition sm:flex">
                                <i data-lucide="maximize-2" class="h-5 w-5"></i>
                            </span>
                        </div>
                    </button>
                @endforeach

                <button type="button" @click="currentSlide = (currentSlide - 1 + totalSlides) % totalSlides" aria-label="Previous photo"
                        class="absolute left-3 top-1/2 -translate-y-1/2 flex h-11 w-11 items-center justify-center bg-[#171313]/80 hover:bg-[#991B1B] text-white border border-white/25 transition sm:left-5">
                    <i data-lucide="chevron-left" class="h-6 w-6"></i>
                </button>
                <button type="button" @click="currentSlide = (currentSlide + 1) % totalSlides" aria-label="Next photo"
                        class="absolute right-3 top-1/2 -translate-y-1/2 flex h-11 w-11 items-center justify-center bg-[#171313]/80 hover:bg-[#991B1B] text-white border border-white/25 transition sm:right-5">
                    <i data-lucide="chevron-right" class="h-6 w-6"></i>
                </button>
            </div>

            <div class="mt-5 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    @foreach($gallery as $index => $g)
                        <button type="button" @click="currentSlide = {{ $index }}"
                                :class="currentSlide === {{ $index }} ? 'w-8 bg-[#D99B26]' : 'w-2 bg-white/30 hover:bg-white/60'"
                                class="h-1.5 transition-all duration-300" aria-label="Show photo {{ $index + 1 }}"></button>
                    @endforeach
                </div>
                <div class="text-xs font-bold tabular-nums text-stone-300">
                    <span x-text="String(currentSlide + 1).padStart(2, '0')"></span> / {{ str_pad((string) count($gallery), 2, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>
    </section>

    <!-- SCHOOL VIDEO -->
    <section id="school-video" class="py-20 lg:py-28 bg-white dark:bg-[#121010] overflow-x-clip">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-4 reveal-left space-y-4">
                    <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-crimson dark:text-[#F5C55B]">
                        <span class="reveal-line h-[2px] bg-[#D99B26]"></span> School Video
                    </div>
                    <h2 class="font-serif-academic text-3xl sm:text-4xl font-bold text-[#171313] dark:text-white leading-snug">Experience {{ $schoolName }}</h2>
                    <p class="text-stone-600 dark:text-stone-300 leading-relaxed text-sm sm:text-base">
                        Discover our campus, learning environment, and student community through an official school video.
                    </p>
                </div>
                <div class="lg:col-span-8 reveal-right">
                    <div data-parallax-y="16" class="relative w-full overflow-hidden border-4 border-white dark:border-stone-800 shadow-2xl bg-black will-change-transform" style="aspect-ratio: 16 / 9;">
                        <iframe
                            class="absolute inset-0 h-full w-full"
                            src="https://www.youtube-nocookie.com/embed/Oer07F5XhU4?start=14&rel=0&modestbranding=1"
                            title="{{ $schoolName }} School Video"
                            loading="lazy"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MID-PAGE PARALLAX ADMISSIONS BAND (Kept Exact Structure & Effect — Logo Palette Tint) -->
    <section class="relative parallax-band py-28 overflow-hidden"
             style="background-image: linear-gradient(120deg, rgba(23,19,19,0.88), rgba(127,29,29,0.78)), url('{{ asset('images/campus-hero-chandneshwar.jpg') }}');">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white reveal-up space-y-6">
            <div class="text-xs font-bold uppercase tracking-[0.24em] text-[#F5C55B]">
                Admissions Open 2026–27
            </div>
            <h2 class="font-serif-academic text-3xl sm:text-5xl font-bold leading-tight">
                Shape Your Child’s Future at {{ $schoolName }}
            </h2>
            <p class="text-stone-100/90 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
                Simple online admission workflow for Classes 5th to 10th with instant application tracking, digital student records, and connected portals.
            </p>
            <div class="flex flex-wrap justify-center gap-3.5 pt-2">
                <a href="{{ route('public.admission') }}" class="px-8 py-4 bg-white hover:bg-[#D99B26] text-[#171313] hover:text-white font-bold text-xs uppercase tracking-[0.14em] shadow-lg transition">
                    Start Online Admission
                </a>
                <button type="button" @click="admissionPopup = true" class="px-7 py-4 border-2 border-white/85 hover:bg-white hover:text-[#171313] text-white font-bold text-xs uppercase tracking-[0.14em] transition">
                    View Admission Details
                </button>
            </div>
        </div>
    </section>

    <!-- 9. NEWS, NOTICES, EVENTS & HOUSE STANDINGS (Logo Tri-Color Accents) -->
    <section id="notices" class="py-20 lg:py-28 bg-brand-ivory dark:bg-[#171414] border-b border-stone-200 dark:border-stone-800">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-12 reveal-up">
                <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-crimson dark:text-[#F5C55B] mb-2">
                    <span class="reveal-line h-[2px] bg-[#D99B26]"></span> News &amp; Events
                </div>
                <h2 class="font-serif-academic text-3xl sm:text-4xl font-bold text-[#171313] dark:text-white">
                    Latest Announcements &amp; School Calendar
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
                <!-- Announcements -->
                <div class="reveal-up bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 border-t-4 border-t-[#991B1B] p-7 shadow-sm hover:shadow-lg transition">
                    <h3 class="font-serif-academic text-base font-bold text-[#171313] dark:text-white mb-5 flex items-center gap-2.5">
                        <i data-lucide="megaphone" class="w-4 h-4 text-[#991B1B]"></i> Announcements
                    </h3>
                    <div class="space-y-3.5">
                        @forelse($announcements as $ann)
                            <button type="button"
                                    @click="detailModal = { tag: 'Announcement', title: @js($ann->title), body: @js($ann->content), meta: @js($ann->published_at?->format('d M Y') ?? 'School Notice') }"
                                    class="w-full text-left pb-3.5 border-b border-stone-100 dark:border-stone-800 last:border-0 hover:translate-x-1 transition">
                                <h4 class="font-bold text-sm text-[#171313] dark:text-white">{{ $ann->title }}</h4>
                                <p class="text-xs text-stone-600 dark:text-stone-400 mt-1 line-clamp-2">{{ \Illuminate\Support\Str::limit($ann->content, 110) }}</p>
                                <span class="inline-block mt-1.5 text-[11px] font-bold text-[#991B1B] dark:text-[#F5C55B] uppercase tracking-wider">Read more →</span>
                            </button>
                        @empty
                            <p class="text-xs text-stone-500">No announcements at the moment.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="reveal-up reveal-delay-1 bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 border-t-4 border-t-[#D99B26] p-7 shadow-sm hover:shadow-lg transition">
                    <h3 class="font-serif-academic text-base font-bold text-[#171313] dark:text-white mb-5 flex items-center gap-2.5">
                        <i data-lucide="calendar-days" class="w-4 h-4 text-[#D99B26]"></i> Upcoming Events
                    </h3>
                    <div class="space-y-3.5">
                        @forelse($upcomingEvents as $ev)
                            <button type="button"
                                    @click="detailModal = { tag: 'Upcoming Event', title: @js($ev->title), body: @js($ev->description ?? 'Join us on campus for this school event.'), meta: @js($ev->start_date->format('d M Y') . ' · ' . ($ev->venue ?? 'School Campus')) }"
                                    class="w-full text-left flex items-center gap-3.5 pb-3 border-b border-stone-100 dark:border-stone-800 last:border-0 hover:translate-x-1 transition">
                                <div class="w-12 h-12 bg-brand-crimson text-white flex flex-col items-center justify-center shrink-0">
                                    <span class="text-sm font-extrabold leading-none">{{ $ev->start_date->format('d') }}</span>
                                    <span class="text-[9px] uppercase font-bold text-[#FDE68A] mt-0.5">{{ $ev->start_date->format('M') }}</span>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-sm truncate text-[#171313] dark:text-white">{{ $ev->title }}</div>
                                    <div class="text-xs text-stone-500">{{ $ev->venue ?? 'School Campus' }}</div>
                                </div>
                            </button>
                        @empty
                            <p class="text-xs text-stone-500">No upcoming events scheduled.</p>
                        @endforelse
                    </div>
                </div>

                <!-- House Points -->
                <div class="reveal-up reveal-delay-2 bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 border-t-4 border-t-[#0A5C39] p-7 shadow-sm hover:shadow-lg transition">
                    <h3 class="font-serif-academic text-base font-bold text-[#171313] dark:text-white mb-5 flex items-center gap-2.5">
                        <i data-lucide="shield" class="w-4 h-4 text-[#0A5C39]"></i> House Standings
                    </h3>
                    <div class="space-y-3">
                        @foreach($houses as $idx => $h)
                            <div class="flex items-center justify-between p-3 bg-brand-ivory dark:bg-stone-800/60 border-l-4" style="border-left-color: {{ $h->color_code }}">
                                <div>
                                    <div class="font-bold text-sm text-[#171313] dark:text-white">{{ $h->name }}</div>
                                    <div class="text-[11px] text-stone-500">{{ $h->motto }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-serif-academic font-bold text-base text-brand-crimson dark:text-[#F5C55B]">{{ $h->points }}</div>
                                    <div class="text-[10px] font-bold uppercase text-stone-400">Rank #{{ $idx + 1 }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10. PARENT TESTIMONIALS -->
    <section class="py-20 lg:py-24 bg-white dark:bg-[#121010]">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12 reveal-up">
                <div class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.2em] text-brand-emerald dark:text-emerald-400 mb-2">
                    <span class="w-8 h-[2px] bg-[#D99B26]"></span> Testimonials <span class="w-8 h-[2px] bg-[#D99B26]"></span>
                </div>
                <h2 class="font-serif-academic text-3xl sm:text-4xl font-bold text-[#171313] dark:text-white">What Parents Say About Us</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @php
                    $reviews = [
                        ['name' => 'Ramesh Sharma', 'role' => 'Parent — Class 8th', 'quote' => 'The teachers give personal attention to every child. Tracking attendance, homework, and report cards on the Parent Portal has made everything effortless.'],
                        ['name' => 'Sunita Deshmukh', 'role' => 'Parent — Class 6th', 'quote' => 'A wonderful balance of strong academics, discipline, and co-curricular activities. My daughter looks forward to coming to school every single day.'],
                        ['name' => 'Mahesh Kulkarni', 'role' => 'Parent — Class 10th', 'quote' => 'The smart classrooms, computer lab, and supportive faculty gave our son tremendous confidence ahead of his board examinations.'],
                    ];
                @endphp
                @foreach($reviews as $idx => $rev)
                    <div class="reveal-up {{ $idx === 1 ? 'reveal-delay-1' : ($idx === 2 ? 'reveal-delay-2' : '') }} p-7 bg-brand-ivory dark:bg-stone-900 border border-stone-200 dark:border-stone-800 border-t-4 border-t-[#991B1B] flex flex-col justify-between hover:shadow-lg transition">
                        <div>
                            <div class="flex gap-1 text-[#D99B26] mb-4">
                                @for($s = 0; $s < 5; $s++)
                                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                @endfor
                            </div>
                            <p class="font-serif-academic text-[14px] text-stone-700 dark:text-stone-300 leading-relaxed italic">“{{ $rev['quote'] }}”</p>
                        </div>
                        <div class="mt-6 pt-4 border-t border-stone-200 dark:border-stone-800 flex items-center gap-3">
                            <div class="w-10 h-10 bg-brand-emerald text-white flex items-center justify-center font-bold text-xs">
                                {{ strtoupper(substr($rev['name'], 0, 2)) }}
                            </div>
                            <div>
                                <div class="font-bold text-sm text-[#171313] dark:text-white">{{ $rev['name'] }}</div>
                                <div class="text-xs text-stone-500">{{ $rev['role'] }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 11. UNIFIED SCHOOL PORTAL GATEWAY (Logo Motto Ribbon Emerald) -->
    <section class="py-16 bg-brand-emerald text-white border-t-4 border-[#D99B26]">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 reveal-up">
                <div class="max-w-xl space-y-2">
                    <h2 class="font-serif-academic text-2xl sm:text-3xl font-bold">Access the Unified School Portal</h2>
                    <p class="text-sm text-emerald-100">
                        Separate secure login portals for Students, Staff (Teachers, Accountant &amp; Librarians), and the School Admin.
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('login.student') }}" class="px-6 py-3.5 bg-white hover:bg-[#F5C55B] text-[#171313] font-bold text-xs uppercase tracking-wider transition">
                        Student Login
                    </a>
                    <a href="{{ route('login.staff') }}" class="px-6 py-3.5 bg-[#991B1B] hover:bg-[#7F1D1D] text-white font-bold text-xs uppercase tracking-wider transition">
                        Staff Login
                    </a>
                    <a href="{{ route('login.admin') }}" class="px-6 py-3.5 border-2 border-white hover:bg-white hover:text-[#0A5C39] text-white font-bold text-xs uppercase tracking-wider transition">
                        Admin Login
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 12. HERITAGE FOOTER -->
    <footer id="contact" class="bg-brand-ink text-stone-300 pt-16 pb-8 border-t border-white/10">
        <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-10 border-b border-white/10">
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/school-logo.png') }}"
                             alt="{{ $schoolName }} Logo"
                             class="h-16 w-auto object-contain shrink-0">
                        <div class="font-serif-academic text-lg font-bold text-white leading-snug">{{ $schoolName }}</div>
                    </div>
                    <p class="text-xs text-stone-300/85 max-w-md leading-relaxed">
                        Empowering young minds from Class 5th to Class 10th with academic excellence, character, sports, and modern digital administration.
                    </p>
                    <div class="space-y-2 text-xs text-stone-200 pt-1">
                        <p class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-[#D99B26]"></i> {{ $schoolAddress }}</p>
                        <button type="button" @click="copyInfo(@js($schoolPhone), 'Phone number')" class="flex items-center gap-2 hover:text-[#F5C55B] transition"><i data-lucide="phone" class="w-4 h-4 text-[#D99B26]"></i> {{ $schoolPhone }}</button>
                        <button type="button" @click="copyInfo(@js($schoolEmail), 'Email address')" class="flex items-center gap-2 hover:text-[#F5C55B] transition"><i data-lucide="mail" class="w-4 h-4 text-[#D99B26]"></i> {{ $schoolEmail }}</button>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#F5C55B] mb-4">Useful Links</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="#about" class="hover:text-white transition">About Us</a></li>
                        <li><a href="#academics" class="hover:text-white transition">Academics (5th–10th)</a></li>
                        <li><a href="#facilities" class="hover:text-white transition">Campus Facilities</a></li>
                        <li><a href="#gallery" class="hover:text-white transition">Photo Gallery</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#F5C55B] mb-4">Login Portals</h4>
                    <ul class="space-y-2.5 text-xs">
                        <li><a href="{{ route('login.student') }}" class="hover:text-white transition">Student Login (/studentlogin)</a></li>
                        <li><a href="{{ route('login.staff') }}" class="hover:text-white transition">Staff Login (/stafflogin)</a></li>
                        <li><a href="{{ route('login.admin') }}" class="hover:text-white transition">Admin Login (/adminlogin)</a></li>
                        <li><a href="{{ route('public.admission') }}" class="hover:text-white transition">Online Admission</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-stone-400">
                <span>&copy; {{ date('Y') }} {{ $schoolName }}. All Rights Reserved.</span>
                <span>विद्या विनयेन शोभते · {{ $schoolCode }}</span>
            </div>
        </div>
    </footer>

    <!-- Floating Back-to-Top Button -->
    <button type="button"
            x-show="showTopBtn"
            x-transition
            x-cloak
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Scroll to top"
            class="fixed bottom-6 right-6 z-40 w-11 h-11 bg-brand-crimson hover:bg-brand-emerald text-white shadow-xl flex items-center justify-center transition">
        <i data-lucide="arrow-up" class="w-5 h-5"></i>
    </button>

    <!-- POP-UP 1: Admissions Welcome Modal -->
    <div x-show="admissionPopup"
         x-transition.opacity
         x-cloak
         @click="admissionPopup = false"
         @keydown.escape.window="admissionPopup = false"
         class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.stop
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="relative max-w-lg w-full overflow-hidden bg-white dark:bg-stone-900 shadow-2xl border-t-4 border-[#991B1B]">
            <div class="relative h-40 overflow-hidden">
                <img src="{{ asset('images/campus-hero-chandneshwar.jpg') }}" alt="Admissions Open" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-[#171313] via-[#171313]/55 to-transparent"></div>
                <button type="button" @click="admissionPopup = false" class="absolute top-3 right-3 w-8 h-8 bg-black/50 text-white hover:bg-[#991B1B] flex items-center justify-center transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
                <div class="absolute bottom-4 left-6 text-white">
                    <span class="px-2.5 py-0.5 bg-[#D99B26] text-[#171313] text-[10px] font-bold uppercase tracking-wider">Now Open</span>
                    <h3 class="font-serif-academic text-xl font-bold mt-1.5">Admissions Open 2026–27</h3>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <p class="text-sm text-stone-600 dark:text-stone-300 leading-relaxed">
                    Welcome to <strong>{{ $schoolName }}</strong>! Online applications are now open for <strong>Classes 5th to 10th</strong>. Submit your form in under 2 minutes.
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    <a href="{{ route('public.admission') }}" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 bg-brand-crimson hover:bg-brand-crimson-dark text-white text-xs font-bold uppercase tracking-wider transition">
                        Apply Online Now <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <button type="button" @click="admissionPopup = false" class="px-5 py-3 border border-stone-300 dark:border-stone-700 text-xs font-bold uppercase tracking-wider text-stone-600 dark:text-stone-300 hover:bg-stone-50 dark:hover:bg-stone-800 transition">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- POP-UP 2: Notice / Event Detail Modal -->
    <div x-show="detailModal"
         x-transition.opacity
         x-cloak
         @click="detailModal = null"
         @keydown.escape.window="detailModal = null"
         class="fixed inset-0 z-50 bg-black/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.stop class="max-w-md w-full bg-white dark:bg-stone-900 shadow-2xl border-t-4 border-[#0A5C39] p-7 space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span x-text="detailModal?.tag" class="px-2.5 py-0.5 bg-brand-ivory text-brand-crimson text-[10px] font-bold uppercase tracking-wider"></span>
                    <h3 x-text="detailModal?.title" class="font-serif-academic text-xl font-bold text-[#171313] dark:text-white mt-2"></h3>
                </div>
                <button type="button" @click="detailModal = null" class="p-1.5 hover:bg-stone-100 dark:hover:bg-stone-800 text-stone-500">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <p x-text="detailModal?.meta" class="text-xs font-semibold text-stone-400"></p>
            <p x-text="detailModal?.body" class="text-sm text-stone-600 dark:text-stone-300 leading-relaxed"></p>
            <div class="pt-2 flex justify-end">
                <button type="button" @click="detailModal = null" class="px-5 py-2.5 bg-brand-crimson text-white text-xs font-bold uppercase tracking-wider">Close</button>
            </div>
        </div>
    </div>

    <!-- POP-UP 3: Gallery Lightbox Modal -->
    <div x-show="lightbox" x-transition.opacity x-cloak @click="lightbox = null" @keydown.escape.window="lightbox = null"
         class="fixed inset-0 z-50 bg-black/90 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative max-w-4xl w-full" @click.stop>
            <button @click="lightbox = null" class="absolute -top-10 right-0 text-white hover:text-[#F5C55B] text-xs font-bold uppercase tracking-wider inline-flex items-center gap-1">
                <i data-lucide="x" class="w-4 h-4"></i> Close
            </button>
            <img :src="lightbox?.src" :alt="lightbox?.caption" class="w-full max-h-[80vh] object-contain shadow-2xl">
            <p x-text="lightbox?.caption" class="text-center text-sm text-stone-200 mt-3 font-medium"></p>
        </div>
    </div>

</body>
</html>
