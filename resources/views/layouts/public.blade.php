<!DOCTYPE html>
<html lang="fa" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" id="appThemeColorMeta" content="#f6f4ef">
    @stack('head')

    <!-- Favicons & App Icons (Cache-Busted v=2) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('icons/icon-192x192.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}?v=2">
    <link rel="manifest" href="{{ asset('manifest.json') }}?v=2">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="طلالایو">

    {{-- ضبط زودهنگام رویداد نصب PWA برای جلوگیری از دست رفتن رویداد در تمامی صفحات --}}
    <script>
        window.__pwaDeferredPrompt = null;
        window.addEventListener('beforeinstallprompt', function(e) {
            e.preventDefault();
            window.__pwaDeferredPrompt = e;
            window.dispatchEvent(new CustomEvent('talalive-pwa-ready'));
        });
    </script>

    {{-- اسکریپت اولیه تعیین تم: دیفالت روی حالت روشن است مگر اینکه کاربر قبلاً تم تاریک را انتخاب کرده باشد --}}
    <script>
        (function () {
            var savedTheme = null;
            try { savedTheme = localStorage.getItem('talalive_theme'); } catch (e) { savedTheme = null; }
            var meta = document.getElementById('appThemeColorMeta');
            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
                if (meta) meta.setAttribute('content', '#0f0e0d');
            } else {
                document.documentElement.classList.remove('dark');
                if (meta) meta.setAttribute('content', '#f6f4ef');
            }
        })();

        function toggleAppTheme() {
            var isDark = document.documentElement.classList.toggle('dark');
            var meta = document.getElementById('appThemeColorMeta');
            if (meta) meta.setAttribute('content', isDark ? '#0f0e0d' : '#f6f4ef');
            try { localStorage.setItem('talalive_theme', isDark ? 'dark' : 'light'); } catch (e) { /* استوریج مسدود است */ }
            window.dispatchEvent(new CustomEvent('talalive-theme-changed', { detail: { isDark: isDark } }));
        }
    </script>

    <title>@yield('title', 'طلالایو | تابلوی هوشمند طلافروشی و نمایشگر نرخ مغازه طلا فروشی')</title>
    <meta name="description" content="@yield('meta_description', 'سامانه ابری تابلوی هوشمند طلافروشی و نمایشگر آنلاین نرخ لحظه ای طلا و سکه برای مغازه طلا فروشی. اتصال تلویزیون بدون نیاز به کیس در سامانه طلا لایو (طلالایو).')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1')">
    <meta name="author" content="طلالایو (TalaLive)">
    <link rel="canonical" href="@yield('canonical', 'https://talalive.ir' . (request()->getPathInfo() === '/' ? '' : request()->getPathInfo()))">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'سامانه هوشمند تابلوی طلافروشی و نمایشگر طلا فروشی | طلالایو')">
    <meta property="og:description" content="@yield('meta_description', 'سامانه ابری تابلوی هوشمند نرخ لحظه ای طلا، سکه و فلزات گرانبها ویژه تلویزیون مغازه‌های طلافروشی.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="طلالایو">
    <meta property="og:image" content="@yield('og_image', asset('images/og-cover.png'))">
    <meta property="og:image:secure_url" content="@yield('og_image', asset('images/og-cover.png'))">
    <meta property="og:image:width" content="@yield('og_image_width', '1200')">
    <meta property="og:image:height" content="@yield('og_image_height', '630')">
    <meta property="og:image:type" content="@yield('og_image_type', 'image/png')">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'سامانه ابری تابلوی هوشمند نرخ لحظه‌ای طلا و سکه طلالایو')">
    <meta property="og:locale" content="fa_IR">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'سامانه هوشمند تابلوی طلافروشی و نمایشگر طلا فروشی | طلالایو')">
    <meta name="twitter:description" content="@yield('meta_description', 'نمایش آنلاین و لحظه ای نرخ طلا و مسکوکات روی تلویزیون مغازه طلافروشی و طلا فروشی بدون مینی‌کیس.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-cover.png'))">
    <meta name="twitter:image:alt" content="@yield('og_image_alt', 'سامانه ابری تابلوی هوشمند نرخ لحظه‌ای طلا و سکه طلالایو')">

    <!-- Schema.org Global Graph (Organization + WebSite) -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "Organization",
          "@@id": "https://talalive.ir/#organization",
          "name": "طلالایو",
          "alternateName": [
            "طلا لایو",
            "طلالایو",
            "Tala Live",
            "TalaLive",
            "سامانه طلا لایو",
            "سامانه ابری تابلوی هوشمند طلافروشی",
            "تابلوی طلا فروشی",
            "تابلو طلا فروشی",
            "نرم افزار تابلوی طلا فروشی",
            "تابلو انلاین طلا فروشی",
            "نمایشگر نرخ طلا فروشی",
            "اعلام نرخ لحظه ای طلا و سکه"
          ],
          "url": "https://talalive.ir",
          "logo": "https://talalive.ir/images/logo.png",
          "sameAs": @json(config('app.organization.same_as', ['https://rubika.ir/talalive'])),
          "address": {
            "@@type": "PostalAddress",
            "addressLocality": "{{ config('app.organization.address.locality', 'کبودرآهنگ') }}",
            "addressRegion": "{{ config('app.organization.address.region', 'همدان') }}",
            "streetAddress": "{{ config('app.organization.address.street', 'خیابان مطهری، پاساژ علاءالدین') }}",
            "addressCountry": "IR"
          },
          "foundingDate": "2024",
          "description": "سامانه ابری تابلوی هوشمند اعلام نرخ طلا، سکه، تتر و ویترین دیجیتال گالری‌های طلا و جواهر بدون نیاز به مینی‌کیس.",
          "contactPoint": [
            {
              "@@type": "ContactPoint",
              "telephone": "+989001114025",
              "contactType": "customer support",
              "areaServed": "IR",
              "availableLanguage": ["Persian"]
            },
            {
              "@@type": "ContactPoint",
              "telephone": "+988135229063",
              "contactType": "technical support",
              "areaServed": "IR",
              "availableLanguage": ["Persian"]
            }
          ]
        },
        {
          "@@type": "WebSite",
          "@@id": "https://talalive.ir/#website",
          "url": "https://talalive.ir",
          "name": "طلالایو",
          "alternateName": [
            "طلا لایو",
            "طلالایو",
            "Tala Live",
            "TalaLive",
            "سامانه طلا لایو",
            "سامانه ابری تابلوی هوشمند طلافروشی"
          ],
          "publisher": {
            "@@id": "https://talalive.ir/#organization"
          },
          "inLanguage": "fa-IR"
        }
      ]
    }
    </script>

    @yield('schema')

    <link rel="stylesheet" href="{{ asset('fonts/vazirmatn.css') }}">
    @vite('resources/css/app.css')
    @stack('styles')

    <!-- Alpine.js (Local) -->
    <script defer src="{{ asset('vendor/alpinejs.min.js') }}"></script>

    <style>
        html, body {
            max-width: 100%;
            overflow-x: clip;
        }
        @supports not (overflow-x: clip) {
            html, body {
                overflow-x: hidden;
            }
        }
        html { scroll-padding-top: 7.5rem; }
        body {
            font-family: var(--font-sans);
            background-color: var(--tl-bg);
            color: var(--tl-text);
        }
        html.dark { color-scheme: dark; }
        html:not(.dark) { color-scheme: light; }
        body.menu-open { overflow: hidden; }
        html.dark .theme-sun-icon { display: inline-block !important; }
        html.dark .theme-moon-icon { display: none !important; }
        html:not(.dark) .theme-sun-icon { display: none !important; }
        html:not(.dark) .theme-moon-icon { display: inline-block !important; }
        [x-cloak] { display: none !important; }

        .dark input:not([type="checkbox"]):not([type="radio"]),
        .dark select,
        .dark textarea {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
        }

        .dark input::placeholder,
        .dark textarea::placeholder {
            color: #a8a29e !important;
            -webkit-text-fill-color: #a8a29e !important;
        }
    </style>
</head>
<body class="tl-public text-stone-900 dark:text-stone-50 selection:bg-amber-500/30 selection:text-amber-900 dark:selection:text-amber-200 antialiased min-h-screen flex flex-col transition-colors duration-200" x-data="publicLayoutHandler()">

    {{-- پرش به محتوای اصلی (Skip Link) --}}
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:right-3 focus:z-[100] focus:px-4 focus:py-2.5 focus:rounded-xl focus:bg-amber-500 focus:text-stone-950 focus:text-xs focus:font-bold focus:shadow-lg">
        پرش به محتوای اصلی
    </a>

    {{-- هدر کپسولی شناور شیشه‌ای اپل (در صفحه اصلی و بالای صفحه: شفاف و یکپارچه روی هیرو) --}}
    @php $isSeamlessHero = View::hasSection('seamless_header'); @endphp
    <header class="fixed inset-x-0 z-50 pointer-events-none transition-all duration-300 {{ $isSeamlessHero ? 'tl-hdr-wrap-seamless' : 'top-1.5 sm:top-3 px-2 sm:px-4 lg:px-6' }}"
            @if($isSeamlessHero) :class="{ 'is-hdr-scrolled': !isAtHeroTop }" @endif>
        <div class="pointer-events-auto transition-all duration-300 {{ $isSeamlessHero ? 'tl-header-seamless-top' : 'max-w-7xl mx-auto rounded-2xl sm:rounded-[24px] tl-glass-capsule px-3 sm:px-5 lg:px-6' }}"
             @if($isSeamlessHero) :class="{ 'is-hdr-scrolled': !isAtHeroTop }" @endif>
            <div class="{{ $isSeamlessHero ? 'max-w-7xl mx-auto' : '' }}">
            
            {{-- ردیف ۱: نوار تیکر نرخ زنده بازار و ابزارهای سریع --}}
            @unless($isTv ?? false)
            <div class="h-10 flex items-center justify-between gap-2 sm:gap-3 text-xs select-none transition-colors duration-200"
                 :class="isScrolledDown ? 'border-b border-transparent' : 'border-b border-stone-900/10 dark:border-white/10'">
                {{-- نوار نرخ زنده لحظه‌ای --}}
                <div class="min-w-0 flex-1 overflow-x-auto snap-x scrollbar-none flex items-center tl-ticker-mask">
                    @include('partials.rate-ticker')
                </div>

                {{-- ابزارهای سریع سربرگ --}}
                <div class="flex items-center gap-2 shrink-0">
                    {{-- شماره تماس پشتیبانی --}}
                    <a href="tel:09001114025"
                       aria-label="تماس تلفنی با پشتیبانی طلالایو"
                       dir="ltr"
                       class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg hover:bg-white/60 dark:hover:bg-white/5 text-stone-700 dark:text-stone-300 hover:text-amber-800 dark:hover:text-amber-400 transition-colors text-xs font-semibold"
                       title="تماس تلفنی با پشتیبانی: ۰۹۰۰۱۱۱۴۰۲۵">
                        @include('partials.ui-icon', ['name' => 'phone', 'class' => 'w-3.5 h-3.5 text-emerald-700 dark:text-emerald-400 shrink-0'])
                        <bdi dir="ltr" class="tabular-nums">0900 111 4025</bdi>
                    </a>

                    {{-- دانلود اپ تلویزیون --}}
                    <a href="{{ route('public.app') }}" 
                       class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg tl-neu-btn text-stone-800 dark:text-stone-200 hover:text-amber-800 dark:hover:text-amber-300 text-xs font-semibold whitespace-nowrap">
                        @include('partials.ui-icon', ['name' => 'smartphone', 'class' => 'w-3.5 h-3.5 text-amber-700 dark:text-amber-400'])
                        <span>دانلود اپ تلویزیون</span>
                    </a>

                    {{-- اتصال دستگاه --}}
                    <a href="{{ route('display.tv') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg tl-glass-badge text-amber-900 dark:text-amber-300 hover:brightness-105 text-xs font-semibold transition-all whitespace-nowrap"
                       title="اتصال تلویزیون مغازه به سامانه طلالایو">
                        @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-3.5 h-3.5 text-amber-700 dark:text-amber-400'])
                        <span>اتصال دستگاه</span>
                    </a>

                    {{-- دکمه نئومورفیک تغییر تم تاریک / روشن با ناحیه لمسی ۴۸×۴۸ پیکسل (R-03) --}}
                    <button onclick="toggleAppTheme()" 
                            type="button"
                            id="themeToggleBtn"
                            aria-label="تغییر تم تاریک و روشن"
                            class="relative w-8 h-8 rounded-xl tl-neu-btn flex items-center justify-center text-stone-700 dark:text-amber-400 cursor-pointer shrink-0 after:content-[''] after:absolute after:-inset-2"
                            title="تغییر تم تاریک / روشن">
                        <svg aria-hidden="true" class="w-4 h-4 text-amber-400 theme-sun-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg aria-hidden="true" class="w-4 h-4 text-stone-700 dark:text-stone-300 theme-moon-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>
                </div>
            </div>
            @endunless

            {{-- ردیف ۲: نوار ناوبری اصلی و برند (جمع‌شونده نرم هنگام اسکرول به پایین) --}}
            <div class="tl-header-row2 h-16 sm:h-[4.25rem] flex items-center justify-between gap-3 xl:gap-5"
                 :class="isScrolledDown ? 'tl-header-row2-collapsed' : ''">
                {{-- لوگو و نام برند در گوی نئومورفیک --}}
                <a href="/" class="flex items-center gap-2.5 group shrink-0 min-w-0">
                    <span class="tl-neu-icon-orb h-9 w-9 sm:h-10 sm:w-10 rounded-xl p-1 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/logo.png') }}?v=2" width="36" height="36" loading="eager" decoding="async" class="h-full w-full object-contain" alt="طلالایو">
                    </span>
                    <div class="text-right">
                        <div class="text-base sm:text-lg font-bold text-stone-900 dark:text-stone-50 group-hover:text-amber-700 dark:group-hover:text-amber-400 transition-colors leading-tight">
                            <span>طلالایو</span><span class="hidden sm:inline"> &middot; <span class="font-semibold text-amber-700 dark:text-amber-400">TalaLive</span></span>
                        </div>
                        <p class="hidden md:block text-xs text-stone-600 dark:text-stone-400 font-medium">سامانه تابلوی هوشمند طلافروشی</p>
                    </div>
                </a>

                {{-- ریل سگمنت نئومورفیک منوی دسکتاپ (Cupertino Segmented Track) --}}
                <nav aria-label="ناوبری اصلی" class="hidden xl:flex items-center gap-1 p-1.5 rounded-2xl tl-neu-track text-xs font-semibold text-stone-700 dark:text-stone-300">
                    <a href="/" class="px-3 py-2 rounded-xl whitespace-nowrap transition-all {{ request()->is('/') ? 'tl-neu-pill-active text-amber-800 dark:text-amber-300 font-bold' : 'hover:text-amber-800 dark:hover:text-amber-300 hover:bg-white/60 dark:hover:bg-white/5' }}"{!! request()->is('/') ? ' aria-current="page"' : '' !!}>
                        صفحه اصلی
                    </a>

                    @include('partials.nav-desktop')

                    <a href="{{ route('public.contact') }}" class="px-3 py-2 rounded-xl whitespace-nowrap transition-all {{ request()->routeIs('public.contact') ? 'tl-neu-pill-active text-amber-800 dark:text-amber-300 font-bold' : 'hover:text-amber-800 dark:hover:text-amber-300 hover:bg-white/60 dark:hover:bg-white/5' }}"{!! request()->routeIs('public.contact') ? ' aria-current="page"' : '' !!}>
                        تماس
                    </a>
                </nav>

                {{-- دکمه‌های ورود نئومورفیک، ثبت‌نام شمش طلا و منوی موبایل --}}
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('admin.login') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 min-h-11 px-3.5 py-2 rounded-xl tl-neu-btn text-stone-800 dark:text-stone-100 hover:text-amber-800 dark:hover:text-amber-300 font-semibold text-xs whitespace-nowrap">
                        @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-3.5 h-3.5 text-amber-700 dark:text-amber-400'])
                        <span>ورود طلافروشان</span>
                    </a>

                    <a href="{{ route('admin.register') }}" class="tl-header-cta inline-flex items-center justify-center gap-1.5 min-h-11 px-4 py-2 rounded-xl tl-btn-bullion text-xs font-bold whitespace-nowrap shrink-0">
                        <span>ثبت‌نام<span class="hidden sm:inline"> گالری طلا</span></span>
                    </a>

                    {{-- دکمه همبرگری موبایل با ابعاد لمسی استاندارد ۴۴ پیکسل --}}
                    <button @click="toggleMobileMenu()" 
                            type="button" 
                            aria-label="منوی اصلی"
                            aria-controls="mobile-menu"
                            :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                            class="xl:hidden w-11 h-11 rounded-xl tl-neu-btn flex items-center justify-center text-stone-800 dark:text-stone-200 cursor-pointer shrink-0">
                        <svg aria-hidden="true" x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                        <svg aria-hidden="true" x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
            </div>
        </div>

        {{-- شیت شناور شیشه‌ای منوی موبایل (Apple Frosted Glass Sheet) --}}
        <div id="mobile-menu"
             x-show="mobileMenuOpen" 
             x-cloak
             @click.outside="closeMobileMenu()"
             @keydown.escape.window="closeMobileMenu()"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2 scale-[0.98]"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 -translate-y-2 scale-[0.98]"
             class="xl:hidden max-w-7xl mx-auto mt-2 pointer-events-auto rounded-2xl tl-glass-sheet px-5 py-6 space-y-6 max-h-[82dvh] overflow-y-auto">
            
            @include('partials.nav-mobile')

            <nav @click="closeMobileMenu()" aria-label="درباره و تماس" class="pt-3 border-t border-stone-300/60 dark:border-white/10 flex items-center justify-around text-xs text-stone-600 dark:text-stone-400 font-medium">
                <a href="{{ route('public.about') }}" class="hover:text-amber-700 dark:hover:text-amber-400 py-1">درباره ما</a>
                <span>&bull;</span>
                <a href="{{ route('public.contact') }}" class="hover:text-amber-700 dark:hover:text-amber-400 py-1">تماس با ما</a>
                <span>&bull;</span>
                <a href="{{ route('public.terms') }}" class="hover:text-amber-700 dark:hover:text-amber-400 py-1">قوانین</a>
                <span>&bull;</span>
                <a href="{{ route('public.privacy') }}" class="hover:text-amber-700 dark:hover:text-amber-400 py-1">حریم خصوصی</a>
            </nav>

            <div @click="closeMobileMenu()" class="pt-3 border-t border-stone-300/60 dark:border-white/10 flex flex-col gap-2.5">
                <a href="{{ route('display.tv') }}" class="w-full min-h-11 flex items-center justify-center gap-2 rounded-xl tl-glass-badge text-amber-900 dark:text-amber-300 text-xs font-semibold">
                    @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400'])
                    <span>اتصال به تلویزیون هوشمند</span>
                </a>
                <a href="{{ route('admin.login') }}" class="w-full min-h-11 flex items-center justify-center rounded-xl tl-neu-btn text-stone-800 dark:text-stone-100 text-xs font-semibold">
                    ورود طلافروشان به پنل
                </a>
                <a href="{{ route('admin.register') }}" class="w-full min-h-11 flex items-center justify-center rounded-xl tl-btn-bullion text-xs font-bold">
                    ثبت‌نام گالری طلا (۱۴ روز رایگان)
                </a>
            </div>
        </div>
    </header>

    {{-- نگهدارنده ثابت ارتفاع هدر شناور (در هیرو یکپارچه صفحه اصلی حذف می‌شود تا رنگ هیرو از y=0 شروع شود) --}}
    @unless($isSeamlessHero)
    <div class="{{ ($isTv ?? false) ? 'h-[78px] sm:h-[90px]' : 'h-[116px] sm:h-[128px]' }} pointer-events-none shrink-0" aria-hidden="true"></div>
    @endunless

    {{-- محتوای اصلی صفحه --}}
    <main id="main-content" tabindex="-1" class="flex-grow focus:outline-none">
        @yield('content')
    </main>

    {{-- فوتر جامع طلالایو هماهنگ با پالت گرم روشن/تاریک و دسترسی‌های لمسی استاندارد --}}
    <footer class="tl-site-footer border-t border-stone-300/70 dark:border-white/10 bg-[#EAE5DA]/85 dark:bg-[#11100F] text-stone-600 dark:text-stone-400 text-xs py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
            
            {{-- ستون ۱: معرفی برند و راه‌های ارتباطی --}}
            <div class="space-y-4 sm:col-span-2 md:col-span-1 lg:col-span-1">
                <div class="flex items-center gap-3">
                    <span class="tl-neu-icon-orb h-11 w-11 rounded-xl p-1.5 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/logo.png') }}?v=2" width="36" height="36" loading="lazy" decoding="async" class="h-full w-full object-contain" alt="طلالایو">
                    </span>
                    <div>
                        <div class="text-base font-bold text-stone-900 dark:text-stone-50">طلالایو &middot; TalaLive</div>
                        <p class="text-xs text-stone-600 dark:text-stone-400">سامانه ابری تابلوی هوشمند طلافروشی</p>
                    </div>
                </div>
                <p class="text-stone-700 dark:text-stone-300 text-xs leading-relaxed">
                    سامانه تخصصی طلالایو: نمایش آنلاین نرخ لحظه‌ای طلا، سکه، تتر و فلزات گرانبها روی انواع تلویزیون‌های هوشمند بدون نیاز به خرید کیس، مینی‌کامپیوتر یا دستگاه سخت‌افزاری واسط.
                </p>
                <div class="space-y-2 text-xs text-stone-600 dark:text-stone-400 border-t border-stone-300/60 dark:border-white/10 pt-3">
                    <div class="flex items-start gap-2">
                        @include('partials.ui-icon', ['name' => 'map-pin', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400 shrink-0 mt-0.5'])
                        <span>همدان، کبودرآهنگ، خیابان مطهری، پاساژ علاءالدین</span>
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <div class="flex items-center gap-1.5">
                            @include('partials.ui-icon', ['name' => 'phone', 'class' => 'w-3.5 h-3.5 text-amber-700 dark:text-amber-400 shrink-0'])
                            <a href="tel:09001114025" class="hover:text-amber-700 dark:hover:text-amber-400 tabular-nums font-semibold" dir="ltr">0900 111 4025</a>
                        </div>
                        <span class="text-stone-400">&middot;</span>
                        <div class="flex items-center gap-1.5">
                            <a href="tel:08135229063" class="hover:text-amber-700 dark:hover:text-amber-400 tabular-nums font-semibold" dir="ltr">081 3522 9063</a>
                        </div>
                    </div>
                </div>
                <div class="pt-1 space-y-2">
                    <div class="text-xs font-semibold text-stone-700 dark:text-stone-300">ارتباط در تلگرام یا روبیکا یا بله:</div>
                    <div class="flex flex-wrap items-center gap-2">
                        @include('partials.messenger-links')
                    </div>
                </div>
            </div>

            {{-- ستون ۲: سامانه‌ها و نمایشگرها --}}
            <div class="space-y-3">
                <div class="font-bold text-stone-900 dark:text-stone-100 text-sm flex items-center gap-2">
                    @include('partials.ui-icon', ['name' => 'monitor', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400'])
                    <span>سامانه‌ها و تابلوها</span>
                </div>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('public.smart-gold-board') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">تابلوی هوشمند طلافروشی</a></li>
                    <li><a href="{{ route('public.digital-rate-board') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">تابلوی دیجیتال نرخ طلا و سکه</a></li>
                    <li><a href="{{ route('public.gold-board-without-device') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">تابلو طلا بدون خرید دستگاه</a></li>
                    <li><a href="{{ route('public.online-gold-price-board') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">تابلو آنلاین قیمت لحظه‌ای طلا</a></li>
                    <li><a href="{{ route('public.gold-rate-display-system') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">سیستم اعلام نرخ طلا و ارز</a></li>
                    <li><a href="{{ route('public.silver-bullion-board') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors inline-flex items-center gap-1.5"><span>تابلوی شمش و آبشده نقره</span><span class="px-1.5 py-0.2 rounded text-[10px] font-bold bg-amber-500/15 text-amber-800 dark:text-amber-300 border border-amber-500/30 leading-tight">به‌زودی</span></a></li>
                    <li><a href="{{ route('public.demo') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">دموی آنلاین تابلوی طلا</a></li>
                    <li><a href="{{ route('public.app') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">اپلیکیشن اندروید تی‌وی و موبایل</a></li>
                </ul>
            </div>

            {{-- ستون ۳: ابزارهای محاسباتی طلا --}}
            <div class="space-y-3">
                <div class="font-bold text-stone-900 dark:text-stone-100 text-sm flex items-center gap-2">
                    @include('partials.ui-icon', ['name' => 'calculator', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400'])
                    <span>ابزارهای طلا و سکه</span>
                </div>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('public.gold-calculator') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors font-semibold text-stone-800 dark:text-stone-200">ماشین حساب جامع طلا</a></li>
                    <li><a href="{{ route('public.tools.gold-price') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">محاسبه قیمت طلا با اجرت</a></li>
                    <li><a href="{{ route('public.tools.wage-calculator') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">فرمول محاسبه اجرت ساخت طلا</a></li>
                    <li><a href="{{ route('public.tools.second-hand-gold') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">محاسبه طلای مستعمل و کم‌اجرت</a></li>
                    <li><a href="{{ route('public.tools.coin-bubble') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">محاسبه آنلاین حباب انواع سکه</a></li>
                    <li><a href="{{ route('public.tools.mesghal') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">تبدیل مظنه مثقال به گرم ۱۸</a></li>
                    <li><a href="{{ route('public.tools.melted-gold') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">محاسبه و تبدیل طلای آبشده</a></li>
                    <li><a href="{{ route('public.tools.karat-converter') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">جدول و تبدیل عیار طلا</a></li>
                    <li><a href="{{ route('public.tools.story-maker') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors font-semibold text-amber-800 dark:text-amber-300">عکس‌ساز استوری نرخ روز طلا</a></li>
                </ul>
            </div>

            {{-- ستون ۴: مقایسه‌ها و راهنماها --}}
            <div class="space-y-3">
                <div class="font-bold text-stone-900 dark:text-stone-100 text-sm flex items-center gap-2">
                    @include('partials.ui-icon', ['name' => 'scale', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400'])
                    <span>مقایسه و راهنما</span>
                </div>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('public.led-vs-smart-board') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">مقایسه تابلو LED با تلویزیون</a></li>
                    <li><a href="{{ route('public.compare.tabangohar') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">مقایسه طلالایو با تابان گوهر</a></li>
                    <li><a href="{{ route('public.compare.tgju-tv') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">مقایسه طلالایو با TGJU TV</a></li>
                    <li><a href="{{ route('public.compare.tablotala') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">مقایسه با تابلوی سنتی طلا</a></li>
                    <li><a href="{{ route('public.tv-setup-guide') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">راهنمای اتصال تلویزیون</a></li>
                    <li><a href="{{ route('public.android-tv-gold-board') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">راهنمای اندروید باکس طلافروشی</a></li>
                    <li><a href="{{ route('public.pricing') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">تعرفه‌ها و پلن‌های اشتراک</a></li>
                </ul>
            </div>

            {{-- ستون ۵: بازار شهرها، API و حقوقی --}}
            <div class="space-y-3">
                <div class="font-bold text-stone-900 dark:text-stone-100 text-sm flex items-center gap-2">
                    @include('partials.ui-icon', ['name' => 'city', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400'])
                    <span>شهرها، وب‌سرویس و قوانین</span>
                </div>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('public.cities.index') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors font-semibold text-stone-800 dark:text-stone-200">تابلو طلا در شهرهای ایران</a></li>
                    <li><a href="{{ route('public.guides') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">پایگاه دانش و مقالات طلا</a></li>
                    <li><a href="{{ route('public.widget') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">ویجت نرخ طلا برای سایت‌ها</a></li>
                    <li><a href="{{ route('public.api-docs') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">وب‌سرویس و API عمومی نرخ</a></li>
                    <li><a href="{{ route('public.about') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">درباره سامانه طلالایو</a></li>
                    <li><a href="{{ route('public.contact') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">تماس با ما و پشتیبانی</a></li>
                    <li><a href="{{ route('public.terms') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">قوانین و مقررات استفاده</a></li>
                    <li><a href="{{ route('public.privacy') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition-colors">حریم خصوصی کاربران</a></li>
                </ul>
            </div>

        </div>

        {{-- نشان‌های اعتماد الکترونیکی (اینماد و زیبال) در بخش میانی فوتر --}}
        <div id="enamad-seal" style="scroll-margin-top: 140px;" class="max-w-7xl mx-auto mt-10">
            <div class="tl-neu-card rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-right">
                <div class="space-y-1 max-w-lg">
                    <div class="flex items-center justify-center sm:justify-between gap-2 text-sm font-bold text-stone-900 dark:text-stone-50">
                        <span class="inline-flex items-center gap-2">
                            @include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-4 h-4 text-emerald-700 dark:text-emerald-400 shrink-0'])
                            <span>نمادهای اعتماد و پرداخت آنلاین</span>
                        </span>
                    </div>
                    <p class="text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                        دامنه <span class="font-semibold text-stone-800 dark:text-stone-200" dir="ltr">talalive.ir</span> دارای نماد اعتماد الکترونیکی (اینماد) و نشان پرداخت آنلاین زیبال است. برای مشاهده و استعلام گواهی رسمی روی هر نشان کلیک کنید.
                    </p>
                </div>
                <div class="shrink-0 flex flex-wrap items-center justify-center gap-3">
                    <a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=9427688&Code=3Rrn2k176TMrxAZes8MqHtBavoYrc5Qe' aria-label="نماد اعتماد الکترونیکی طلالایو" style="min-width: 116px; min-height: 116px;" class="inline-flex items-center justify-center p-2.5 rounded-2xl bg-white border border-stone-300/60 dark:border-white/10 shadow-sm hover:border-amber-500/50 transition-colors"><img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=9427688&Code=3Rrn2k176TMrxAZes8MqHtBavoYrc5Qe' alt='' width='96' height='96' style='cursor:pointer; width:96px; height:96px; object-fit:contain;' code='3Rrn2k176TMrxAZes8MqHtBavoYrc5Qe'></a>
                    <div style="min-width: 116px; min-height: 116px;" class="inline-flex items-center justify-center p-2.5 rounded-2xl bg-white border border-stone-300/60 dark:border-white/10 shadow-sm hover:border-amber-500/50 transition-colors">
                        <script src="https://zibal.ir/trust/scripts/zibal-trust-v5.js?id=aYG8a2zkIg3hFw_RtD7K4Q" integrity="sha384-jXlaiy/Bsd7yaQjn3w/hIjhgGbG6mfLE0aGbMpoIhJHqO/wcm70+ZPHftRioLPF9" crossorigin="anonymous" type="text/javascript"></script>
                    </div>
                </div>
            </div>
        </div>

        {{-- ردیف پیوندهای سریع قطب‌های بازار طلا در استان‌ها با هدف لمسی استاندارد --}}
        <div class="max-w-7xl mx-auto border-t border-stone-300/60 dark:border-white/10 mt-6 pt-6">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
                <div class="flex items-center gap-2 text-stone-800 dark:text-stone-200 font-semibold">
                    @include('partials.ui-icon', ['name' => 'map-pin', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400'])
                    <span>تابلو طلا در قطب‌های بازار زرگری ایران:</span>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-2">
                    @foreach(['tehran' => 'تهران', 'mashhad' => 'مشهد', 'isfahan' => 'اصفهان', 'tabriz' => 'تبریز', 'shiraz' => 'شیراز', 'hamedan' => 'همدان', 'yazd' => 'یزد', 'qom' => 'قم', 'ahvaz' => 'اهواز', 'rasht' => 'رشت'] as $citySlug => $cityName)
                        <a href="{{ route('public.cities.hub', $citySlug) }}" class="min-h-11 px-3.5 py-2 inline-flex items-center rounded-xl tl-neu-btn text-stone-700 dark:text-stone-300 hover:text-amber-800 dark:hover:text-amber-300 text-xs font-medium">{{ $cityName }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- حق کپی‌رایت و مالکیت معنوی --}}
        <div class="max-w-7xl mx-auto border-t border-stone-300/60 dark:border-white/10 mt-6 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-right text-xs text-stone-600 dark:text-stone-400">
            <div>
                تمامی حقوق مادی و معنوی برای سامانه ابری تابلوی طلافروشی طلالایو (TalaLive.ir) محفوظ است &copy; {{ \App\Models\User::jalaliYear() }}.
            </div>
            <div class="flex items-center gap-4 text-stone-600 dark:text-stone-400">
                <span>پشتیبانی فنی: <a href="tel:09001114025" class="hover:text-amber-700 dark:hover:text-amber-400 tabular-nums font-semibold" dir="ltr"><bdi dir="ltr">0900 111 4025</bdi></a></span>
            </div>
        </div>
    </footer>

    @stack('scripts')

    <script>
        function publicLayoutHandler() {
            return {
                mobileMenuOpen: false,
                openDropdown: null,
                isScrolledDown: false,
                isTopHero: true,
                lastScrollY: 0,

                get isAtHeroTop() {
                    return this.isTopHero && !this.mobileMenuOpen;
                },

                init() {
                    this.lastScrollY = window.scrollY || 0;
                    this.isTopHero = this.lastScrollY <= 36;
                    let ticking = false;
                    window.addEventListener('scroll', () => {
                        if (!ticking) {
                            window.requestAnimationFrame(() => {
                                const currentY = window.scrollY || 0;
                                const delta = currentY - this.lastScrollY;
                                this.isTopHero = currentY <= 36;
                                if (currentY <= 80 || this.mobileMenuOpen) {
                                    this.isScrolledDown = false;
                                    this.lastScrollY = currentY;
                                } else if (Math.abs(delta) >= 12) {
                                    if (delta > 0 && currentY > 120) {
                                        this.isScrolledDown = true;
                                        this.closeAllMenus();
                                    } else if (delta < 0) {
                                        this.isScrolledDown = false;
                                    }
                                    this.lastScrollY = currentY;
                                }
                                ticking = false;
                            });
                            ticking = true;
                        }
                    }, { passive: true });
                },

                isOpen(name) {
                    return this.openDropdown === name;
                },
                openMenu(name) {
                    this.openDropdown = name;
                },
                closeMenu(name) {
                    if (this.openDropdown === name) this.openDropdown = null;
                },
                closeAllMenus() {
                    this.openDropdown = null;
                },

                toggleMobileMenu() {
                    this.mobileMenuOpen ? this.closeMobileMenu() : this.openMobileMenu();
                },
                openMobileMenu() {
                    this.isScrolledDown = false;
                    this.mobileMenuOpen = true;
                    document.body.classList.add('menu-open');
                },
                closeMobileMenu() {
                    if (!this.mobileMenuOpen) return;
                    this.mobileMenuOpen = false;
                    document.body.classList.remove('menu-open');
                },
            };
        }
    </script>

    {{-- موتور سراسری انیمیشن‌های هوشمند: Scroll Reveal + Auto-Stagger + 3D Tilt (ES5 سازگار با تلویزیون) --}}
    <script>
        (function() {
            var reduceMotion = false;
            try {
                reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            } catch (e) {}

            function prepareAutoStagger() {
                var grids = document.querySelectorAll('main .grid');
                for (var g = 0; g < grids.length; g++) {
                    var grid = grids[g];
                    if (grid.closest && grid.closest('.tl-wc-home, .tl-vela-hero')) continue;
                    var items = grid.querySelectorAll(':scope > a, :scope > article, :scope > div.tl-neu-card, :scope > div.tl-wc-card, :scope > div.tl-wc-card-featured, :scope > div.bg-white');
                    if (items.length < 2 || items.length > 24) continue;
                    var insideUnrevealed = false;
                    if (grid.closest) {
                        var revParent = grid.closest('.tl-reveal, .tl-reveal-scale');
                        if (revParent) insideUnrevealed = true;
                    }
                    if (insideUnrevealed) continue;
                    for (var k = 0; k < items.length; k++) {
                        var item = items[k];
                        if (item.classList.contains('tl-reveal') || item.classList.contains('tl-reveal-scale')) continue;
                        if (item.querySelector('input, select, textarea')) continue;
                        item.classList.add('tl-reveal');
                        item.classList.add('tl-stagger-' + ((k % 4) + 1));
                    }
                }
            }

            function initScrollReveal() {
                prepareAutoStagger();
                var nodes = document.querySelectorAll('.tl-reveal, .tl-reveal-scale');
                if (reduceMotion || !('IntersectionObserver' in window)) {
                    for (var j = 0; j < nodes.length; j++) {
                        nodes[j].classList.add('is-revealed');
                    }
                    return;
                }
                var observer = new IntersectionObserver(function(entries, obs) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            obs.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.02,
                    rootMargin: '0px 0px -16px 0px'
                });

                var vh = window.innerHeight || document.documentElement.clientHeight || 900;
                for (var i = 0; i < nodes.length; i++) {
                    var r = nodes[i].getBoundingClientRect();
                    if (r.top < vh * 0.96 && r.bottom > 0) {
                        nodes[i].classList.add('is-revealed');
                    } else {
                        observer.observe(nodes[i]);
                    }
                }
            }

            function initGlobalTilt() {
                if (reduceMotion) return;
                var canHover = false;
                try {
                    canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
                } catch (e) {}
                var isTv = /SmartTV|SMART-TV|Tizen|Web0S|webOS|NetCast|Android TV|S905|rk3[0-9]{3}|Allwinner/i.test(navigator.userAgent || '');
                if (!canHover || isTv) return;

                var cards = document.querySelectorAll('[data-tl-tilt], a.tl-neu-card-interactive, a.tl-wc-card-link, .tl-wc-card-featured, main article.rounded-3xl');
                var maxDeg = 4.2;

                for (var i = 0; i < cards.length; i++) {
                    (function(card) {
                        if (card.dataset && card.dataset.tlTiltBound === '1') return;
                        if (card.querySelector('input, select, textarea')) return;
                        if (card.dataset) card.dataset.tlTiltBound = '1';
                        card.classList.add('tl-tilt-card');

                        var rect = null;
                        var raf = 0;
                        var nextRx = 0, nextRy = 0, gx = 50, gy = 50;

                        function flush() {
                            raf = 0;
                            card.style.setProperty('--tilt-gx', gx.toFixed(1) + '%');
                            card.style.setProperty('--tilt-gy', gy.toFixed(1) + '%');
                            card.style.transform = 'perspective(920px) rotateX(' + nextRx.toFixed(2) + 'deg) rotateY(' + nextRy.toFixed(2) + 'deg) translateY(-2px)';
                        }

                        card.addEventListener('pointerenter', function() {
                            rect = card.getBoundingClientRect();
                            card.style.transitionDelay = '0ms';
                            card.classList.add('is-tilting');
                        });

                        card.addEventListener('pointermove', function(ev) {
                            if (!rect) rect = card.getBoundingClientRect();
                            if (!rect || rect.width <= 0 || rect.height <= 0) return;
                            var px = (ev.clientX - rect.left) / rect.width;
                            var py = (ev.clientY - rect.top) / rect.height;
                            if (px < 0) px = 0; else if (px > 1) px = 1;
                            if (py < 0) py = 0; else if (py > 1) py = 1;
                            gx = px * 100;
                            gy = py * 100;
                            nextRy = (px - 0.5) * 2 * maxDeg;
                            nextRx = (0.5 - py) * 2 * maxDeg;
                            if (!raf) raf = window.requestAnimationFrame(flush);
                        });

                        card.addEventListener('pointerleave', function() {
                            rect = null;
                            if (raf) {
                                window.cancelAnimationFrame(raf);
                                raf = 0;
                            }
                            card.classList.remove('is-tilting');
                            card.style.transform = '';
                        });
                    })(cards[i]);
                }
            }

            function bootMotion() {
                initScrollReveal();
                initGlobalTilt();
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', bootMotion);
            } else {
                bootMotion();
            }
        })();
    </script>

    {{-- ثبت Service Worker برای PWA --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/sw.js?v=7').catch(function(err) {
                    console.warn('PWA registration failed:', err);
                });
            });
        }
    </script>
</body>
</html>
