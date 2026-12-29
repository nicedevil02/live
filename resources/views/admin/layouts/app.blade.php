<!DOCTYPE html>
<html lang="fa" dir="rtl" x-data="adminThemeHandler()" :class="{ 'dark': darkMode }" @talalive-toggle-sidebar.window="mobileMenu = Boolean($event.detail && $event.detail.open)">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'پنل مدیریت') - طلالایو</title>

    <script>
        // منطق اجبار به حالت روشن در اولین بازدید و جداکردن از سیستم‌عامل
        (function() {
            // اگر برای اولین بار وارد پنل شده، تم را روی لایت ست کن
            if (!localStorage.getItem('admin_panel_initialized')) {
                localStorage.setItem('admin_panel_theme', 'light');
                localStorage.setItem('admin_panel_initialized', 'true');
            }

            const theme = localStorage.getItem('admin_panel_theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Favicons & App Icons (Cache-Busted v=2) -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192x192.png') }}?v=2">
    <link rel="manifest" href="{{ asset('manifest.json') }}?v=2">
    <meta name="theme-color" content="#141312">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="طلالایو">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('fonts/vazirmatn.css') }}">
    <script defer src="{{ asset('vendor/alpinejs.min.js') }}"></script>
    <script defer src="{{ asset('vendor/lucide.min.js') }}"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Vazirmatn', sans-serif; }
        .sidebar-transition { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .admin-shell-height { height: 100vh; height: 100dvh; }

        html.dark { color-scheme: dark; }
        html:not(.dark) { color-scheme: light; }

        .dark input:not([type="checkbox"]):not([type="radio"]),
        .dark select,
        .dark textarea {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
        }

        .dark input::placeholder,
        .dark textarea::placeholder {
            color: #94a3b8 !important;
            -webkit-text-fill-color: #94a3b8 !important;
        }

        .dark input:-webkit-autofill,
        .dark input:-webkit-autofill:hover,
        .dark input:-webkit-autofill:focus,
        .dark input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #0d0c0b inset !important;
            box-shadow: 0 0 0 1000px #0d0c0b inset !important;
            -webkit-text-fill-color: #ffffff !important;
            color: #ffffff !important;
        }
    </style>
    @stack('styles')
</head>
<body class="tl-admin font-sans antialiased transition-colors duration-300">

    <div class="flex admin-shell-height overflow-hidden">
        {{-- Mobile Overlay --}}
        <div x-show="mobileMenu"
             x-cloak
             @click="mobileMenu = false"
             class="fixed inset-0 z-40 bg-black/60 backdrop-blur-md lg:hidden"
             x-transition:enter="transition opacity-0 duration-300"
             x-transition:leave="transition opacity-0 duration-200">
        </div>

        {{-- Sidebar --}}
        <aside
            x-cloak
            class="tl-admin-sidebar fixed inset-y-0 right-0 z-50 w-72 max-w-[86vw] flex flex-col border-l sidebar-transition lg:static lg:translate-x-0"
            :class="mobileMenu ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'"
        >
            <div class="flex h-16 items-center justify-between px-6 border-b border-slate-200/80 dark:border-white/10">
                <div class="flex items-center gap-2.5">
                    <div class="relative p-1 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-300 shadow-md shadow-amber-500/20">
                        <img src="{{ asset('images/logo.png') }}?v=2" class="h-8 w-8 object-contain rounded-xl bg-white dark:bg-stone-900 p-0.5" alt="Logo">
                    </div>
                    <div>
                        <h2 class="text-base font-black text-slate-900 dark:text-white leading-tight">طلالایو</h2>
                        <p class="text-[10px] font-bold text-amber-600 dark:text-amber-400">سامانه تابلوی زنده طلا</p>
                    </div>
                </div>
                <button @click="mobileMenu = false" class="lg:hidden text-slate-400 hover:text-rose-500 p-1.5 rounded-xl transition-colors cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto p-4 space-y-1.5">
                @php
                    $links = [
                        ['r' => 'admin.dashboard', 'l' => 'داشبورد مدیریت', 'i' => 'layout-dashboard', 'tour' => 'dashboard'],
                        ['r' => 'admin.shop-profile', 'l' => 'اطلاعات فروشگاه و QR', 'i' => 'store', 'tour' => 'shop-profile'],
                        ['r' => 'admin.products.index', 'l' => 'ویترین طلا (اسلایدر)', 'i' => 'gem', 'tour' => 'products'],
                        ['r' => 'admin.display-control', 'l' => 'تنظیمات پوسته و نمایش', 'i' => 'sliders-horizontal', 'tour' => 'display-control'],
                        ['r' => 'admin.formulas', 'l' => 'فرمول‌های محاسبه', 'i' => 'variable', 'tour' => 'formulas'],
                        ['r' => 'admin.devices.index', 'l' => 'تلویزیون‌های من', 'i' => 'tv', 'tour' => 'devices'],
                        ['r' => 'admin.subscription.index', 'l' => 'خرید و تمدید اشتراک', 'i' => 'crown', 'tour' => 'subscription'],
                        ['r' => 'admin.api.index', 'l' => 'وب‌سرویس (API)', 'i' => 'code'],
                        ['r' => 'admin.transactions.index', 'l' => 'تراکنش‌ها و مالی', 'i' => 'wallet', 'super_only' => true],
                        ['r' => 'admin.users.index', 'l' => 'مدیریت کاربران', 'i' => 'users', 'super_only' => true],
                        ['r' => 'admin.sms-status', 'l' => 'درگاه پیامک (IPPanel)', 'i' => 'message-square', 'super_only' => true],
                        ['r' => 'admin.notifications', 'l' => 'ربات بله و تلگرام', 'i' => 'send', 'super_only' => true],
                        ['r' => 'admin.sources', 'l' => 'منابع دریافت API', 'i' => 'rss', 'super_only' => true],
                        ['r' => 'admin.api.admin', 'l' => 'مدیریت وب‌سرویس', 'i' => 'key', 'super_only' => true],
                        ['r' => 'admin.analytics.index', 'l' => 'آمار و بازدید سایت', 'i' => 'bar-chart-3', 'super_only' => true],
                        ['r' => 'admin.logs', 'l' => 'گزارشات سیستم', 'i' => 'file-text', 'super_only' => true],
                    ];
                @endphp
                @foreach($links as $link)
                    @if(!isset($link['super_only']) || auth()->user()->is_super_admin)
                        <a href="{{ route($link['r']) }}"
                           @if(!empty($link['tour'])) data-tour-id="{{ $link['tour'] }}" @endif
                           class="flex items-center gap-3 px-4 py-3 rounded-2xl text-xs sm:text-sm font-bold transition-all
                                  {{ request()->routeIs($link['r'] . '*') ? 'tl-admin-nav-active' : 'tl-admin-nav-item' }}">
                            <i data-lucide="{{ $link['i'] }}" class="w-5 h-5 shrink-0"></i>
                            <span>{{ $link['l'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <div class="p-4 border-t border-slate-200/80 dark:border-white/10">
                <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-100/80 dark:bg-stone-900/70 border border-slate-200/60 dark:border-white/5">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-10 w-10 rounded-2xl bg-gradient-to-tr from-amber-500 to-amber-600 flex items-center justify-center text-slate-950 font-black text-sm shadow-md shadow-amber-500/25 shrink-0">
                            {{ mb_substr(auth()->user()->name, 0, 1, 'UTF-8') }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs sm:text-sm font-bold truncate text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                            <p class="text-[10px] font-black uppercase tracking-wider text-amber-600 dark:text-amber-400">
                                {{ auth()->user()->is_super_admin ? 'مدیر ارشد سامانه' : 'گالری طلا' }}
                            </p>
                        </div>
                    </div>
                    <span class="text-[10px] font-mono font-bold text-slate-400 dark:text-stone-500 self-end select-none">v2.1.4</span>
                </div>
            </div>
        </aside>

        {{-- Main Area --}}
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            @if(session('impersonator_id'))
                <div class="bg-gradient-to-r from-amber-600 via-orange-600 to-amber-700 text-white px-4 py-2.5 flex flex-wrap items-center justify-between gap-2 text-xs font-bold shadow-md z-40 border-b border-amber-500/30">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-base shrink-0 animate-pulse">🛡️</span>
                        <span class="truncate">شما هم‌اکنون در حال مدیریت و بررسی پنل «{{ auth()->user()->name }}» (@{{ auth()->user()->username }}) هستید.</span>
                    </div>
                    <form method="POST" action="{{ route('admin.impersonate.leave') }}" class="m-0 shrink-0">
                        @csrf
                        <button type="submit" class="px-3.5 py-1.5 bg-white text-slate-950 rounded-xl hover:bg-amber-100 transition-colors shadow-sm font-black flex items-center gap-1.5 cursor-pointer text-xs">
                            <span>بازگشت به پنل سوپرادمین</span>
                            <span>&larr;</span>
                        </button>
                    </form>
                </div>
            @endif

            @include('partials.special-offer-bar', ['offerContext' => 'admin'])

            <header class="tl-admin-header h-16 shrink-0 flex items-center justify-between gap-2 px-3 sm:px-4 lg:px-8 border-b z-30">
                <div class="flex items-center gap-2 sm:gap-4 min-w-0">
                    <button @click="mobileMenu = true" class="lg:hidden p-2 rounded-xl bg-slate-100 dark:bg-stone-800 text-slate-600 dark:text-stone-300 shrink-0 cursor-pointer">
                        <i data-lucide="menu" class="w-5 h-5 sm:w-6 sm:h-6"></i>
                    </button>
                    <h1 class="text-xs sm:text-sm font-black text-slate-900 dark:text-white truncate min-w-0">@yield('title', 'داشبورد')</h1>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    {{-- دکمه راهنما و آموزش پنل و اتصال تلویزیون --}}
                    <button onclick="window.openTalaliveGuide && window.openTalaliveGuide('panel')"
                            type="button"
                            class="inline-flex items-center gap-1 sm:gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl border border-amber-500/35 bg-amber-500/10 hover:bg-amber-500/20 text-amber-700 dark:text-amber-300 text-[11px] sm:text-xs font-black transition-all cursor-pointer shadow-xs whitespace-nowrap"
                            title="آموزش بخش‌های پنل و راهنمای اتصال تلویزیون">
                        <span>🎓</span>
                        <span class="hidden md:inline">راهنما و آموزش</span>
                        <span class="inline md:hidden">راهنما</span>
                    </button>

                    {{-- دکمه نصب اپلیکیشن PWA --}}
                    <button onclick="triggerPwaInstall()"
                            type="button"
                            id="header-pwa-btn"
                            class="inline-flex items-center gap-1 sm:gap-1.5 px-2 sm:px-3 py-1.5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 text-xs font-black transition-all cursor-pointer shadow-xs"
                            title="نصب وب‌اپلیکیشن طلالایو روی دستگاه">
                        <span>📱</span>
                        <span class="hidden sm:inline">نصب اپلیکیشن</span>
                    </button>

                    <button @click="toggleTheme()"
                            class="tl-neu-btn p-2 sm:p-2.5 rounded-xl transition-all shadow-xs flex items-center justify-center cursor-pointer"
                            title="تغییر تم تاریک / روشن">
                        <i x-show="!darkMode" data-lucide="moon" class="w-4 h-4 sm:w-5 sm:h-5 text-slate-600"></i>
                        <i x-show="darkMode" data-lucide="sun" class="w-4 h-4 sm:w-5 sm:h-5 text-amber-400"></i>
                    </button>

                    <div class="hidden sm:block h-8 w-px bg-slate-200 dark:bg-stone-800 mx-0.5"></div>

                    <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
                        @csrf
                        <button class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-xl text-[11px] sm:text-xs font-black text-rose-600 dark:text-rose-400 bg-rose-50 dark:bg-rose-500/10 hover:bg-rose-100 dark:hover:bg-rose-500/20 transition-colors border border-rose-200 dark:border-rose-900/30 whitespace-nowrap cursor-pointer">
                            خروج
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 pb-24 lg:p-8 lg:pb-8">
                @yield('content')
            </main>

            {{-- نوار ناوبری سریع موبایل (پاک و دست‌یافتنی در پایین صفحه) --}}
            <nav aria-label="ناوبری سریع موبایل"
                 class="lg:hidden fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/90 dark:border-stone-800 bg-white/95 dark:bg-stone-950/95 backdrop-blur-xl shadow-[0_-8px_24px_-6px_rgba(15,23,42,0.1)] pb-[env(safe-area-inset-bottom)]">
                <div class="grid grid-cols-5 h-16 px-1">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] rounded-xl text-[10px] font-bold transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-amber-700 dark:text-amber-400' : 'text-slate-600 dark:text-stone-400 hover:text-slate-900 dark:hover:text-white' }}">
                        <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                        <span>داشبورد</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}"
                       class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] rounded-xl text-[10px] font-bold transition-colors {{ request()->routeIs('admin.products.*') ? 'text-amber-700 dark:text-amber-400' : 'text-slate-600 dark:text-stone-400 hover:text-slate-900 dark:hover:text-white' }}">
                        <i data-lucide="gem" class="w-5 h-5"></i>
                        <span>ویترین</span>
                    </a>
                    <a href="{{ route('admin.display-control') }}"
                       class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] rounded-xl text-[10px] font-bold transition-colors {{ request()->routeIs('admin.display-control') ? 'text-amber-700 dark:text-amber-400' : 'text-slate-600 dark:text-stone-400 hover:text-slate-900 dark:hover:text-white' }}">
                        <i data-lucide="sliders-horizontal" class="w-5 h-5"></i>
                        <span>تابلو</span>
                    </a>
                    <a href="{{ route('admin.devices.index') }}"
                       class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] rounded-xl text-[10px] font-bold transition-colors {{ request()->routeIs('admin.devices.*') ? 'text-amber-700 dark:text-amber-400' : 'text-slate-600 dark:text-stone-400 hover:text-slate-900 dark:hover:text-white' }}">
                        <i data-lucide="tv" class="w-5 h-5"></i>
                        <span>تلویزیون</span>
                    </a>
                    <button type="button"
                            @click="mobileMenu = true"
                            class="flex flex-col items-center justify-center gap-0.5 min-h-[48px] rounded-xl text-[10px] font-bold text-slate-600 dark:text-stone-400 hover:text-slate-900 dark:hover:text-white transition-colors cursor-pointer"
                            aria-label="باز کردن منوی کامل">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                        <span>منو</span>
                    </button>
                </div>
            </nav>
        </div>
    </div>

    <script>
        function adminThemeHandler() {
            return {
                darkMode: document.documentElement.classList.contains('dark'),
                mobileMenu: false,
                toggleTheme() {
                    this.darkMode = !this.darkMode;
                    if (this.darkMode) {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('admin_panel_theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('admin_panel_theme', 'light');
                    }
                }
            }
        }
    </script>
    @stack('scripts')
    <script>
        function renderLucideIcons() {
            if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
                lucide.createIcons();
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderLucideIcons);
        } else {
            renderLucideIcons();
        }
        window.addEventListener('alpine:initialized', renderLucideIcons);
    </script>

    {{-- کانتینر اعلان‌های غیرمسدودکننده سراسری پنل --}}
    <div id="admin-toast-container"
         role="status"
         aria-live="polite"
         class="fixed bottom-20 left-4 lg:bottom-6 lg:left-6 z-[90] flex flex-col gap-2 max-w-sm w-[calc(100vw-2rem)] sm:w-auto pointer-events-none"></div>

    <script>
        window.showAdminToast = function(message, type = 'success', duration = 4200) {
            const container = document.getElementById('admin-toast-container');
            if (!container || !message) return;

            const palette = {
                success: {
                    box: 'bg-white dark:bg-stone-900 border-emerald-500/50 text-slate-900 dark:text-stone-100',
                    badge: 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300',
                    icon: '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>'
                },
                error: {
                    box: 'bg-white dark:bg-stone-900 border-rose-500/50 text-slate-900 dark:text-stone-100',
                    badge: 'bg-rose-500/15 text-rose-700 dark:text-rose-300',
                    icon: '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'
                },
                info: {
                    box: 'bg-white dark:bg-stone-900 border-amber-500/50 text-slate-900 dark:text-stone-100',
                    badge: 'bg-amber-500/15 text-amber-800 dark:text-amber-300',
                    icon: '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>'
                }
            };
            const theme = palette[type] || palette.info;

            const toast = document.createElement('div');
            toast.className = 'pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-2xl border shadow-xl backdrop-blur-xl transition-all duration-300 opacity-0 translate-y-2 ' + theme.box;

            const badge = document.createElement('span');
            badge.className = 'w-7 h-7 rounded-xl flex items-center justify-center shrink-0 ' + theme.badge;
            badge.innerHTML = theme.icon;

            const textEl = document.createElement('span');
            textEl.className = 'text-xs sm:text-sm font-bold leading-relaxed flex-1';
            textEl.textContent = String(message);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.setAttribute('aria-label', 'بستن اعلان');
            closeBtn.className = 'min-w-[32px] min-h-[32px] rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-700 dark:hover:text-white cursor-pointer shrink-0';
            closeBtn.innerHTML = '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';

            let timerId = null;
            const dismiss = () => {
                if (timerId) clearTimeout(timerId);
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 250);
            };
            closeBtn.addEventListener('click', dismiss);

            toast.appendChild(badge);
            toast.appendChild(textEl);
            toast.appendChild(closeBtn);
            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('opacity-0', 'translate-y-2');
            });
            timerId = setTimeout(dismiss, duration);
        };
    </script>

    {{-- مودال جامع خوش‌آمدگویی، آموزش پنل و اتصال تلویزیون + تور نوری منوها --}}
    @include('admin.partials.onboarding-guide')

    {{-- اعلان هوشمند و زیبا برای نصب وب‌اپلیکیشن PWA ویژه پنل حساب کاربری --}}
    <div id="pwa-install-toast"
         style="display: none;"
         class="fixed bottom-20 left-4 lg:bottom-4 lg:left-4 z-[70] max-w-md w-[calc(100vw-32px)] sm:w-auto bg-white/95 dark:bg-slate-900/95 border-2 border-amber-500/80 rounded-3xl p-4 sm:p-5 shadow-2xl backdrop-blur-2xl transition-all duration-300">
        
        <div class="flex items-start gap-3.5">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-yellow-600 flex items-center justify-center text-slate-950 text-2xl shadow-lg shadow-amber-500/30 shrink-0">
                📱
            </div>

            <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between gap-2">
                    <h4 class="text-sm font-black text-slate-900 dark:text-white">نصب وب‌اپلیکیشن طلالایو (PWA)</h4>
                    <button onclick="dismissPwaToast(1)" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1 text-lg leading-none cursor-pointer" title="بستن">&times;</button>
                </div>
                <p class="text-xs text-slate-600 dark:text-slate-300 mt-1 leading-relaxed">
                    برای دسترسی سریع‌تر، کارکرد روان‌تر و مدیریت آسان تابلوی طلا بدون نیاز به باز کردن مرورگر، اپلیکیشن طلالایو را به صفحه اصلی خود اضافه کنید.
                </p>

                {{-- راهنمای مخصوص iOS در مرورگر Safari --}}
                <div id="pwa-ios-guide" style="display: none;" class="mt-2.5 p-2 rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-500/20 text-[11px] text-amber-800 dark:text-amber-300 leading-normal">
                    <span>در مرورگر Safari دکمه <strong>Share (⎋)</strong> را بزنید و گزینه <strong>«Add to Home Screen» (➕)</strong> را انتخاب فرمایید.</span>
                </div>

                <div class="flex items-center gap-2 mt-3.5">
                    <button id="pwa-install-btn" onclick="triggerPwaInstall()" type="button" class="flex-1 py-2 px-4 rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-black text-xs shadow-md shadow-amber-500/20 transition-all cursor-pointer flex items-center justify-center gap-1.5">
                        <span>نصب مستقیم اپلیکیشن</span>
                        <span>↓</span>
                    </button>
                    <button onclick="dismissPwaToast(3)" type="button" class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs transition-colors cursor-pointer">
                        <span>بعداً</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            let deferredInstallPrompt = null;
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            // اگر قبلاً در حالت PWA باز شده، نیازی به نمایش اعلان نیست
            if (isStandalone) {
                const headerBtn = document.getElementById('header-pwa-btn');
                if (headerBtn) headerBtn.style.display = 'none';
                return;
            }

            const isIos = /iphone|ipad|ipod/.test(navigator.userAgent.toLowerCase()) && !window.MSStream;

            window.addEventListener('beforeinstallprompt', function(e) {
                e.preventDefault();
                deferredInstallPrompt = e;
                showPwaToast();
            });

            function showPwaToast() {
                if (window.__TALALIVE_SHOW_ONBOARDING || window.__TALALIVE_GUIDE_ACTIVE) {
                    return;
                }
                const dismissedUntil = localStorage.getItem('talalive_pwa_dismissed_until');
                if (dismissedUntil && Date.now() < parseInt(dismissedUntil, 10)) {
                    return;
                }
                const toast = document.getElementById('pwa-install-toast');
                if (toast) {
                    toast.style.display = 'block';
                    if (isIos) {
                        const iosGuide = document.getElementById('pwa-ios-guide');
                        if (iosGuide) iosGuide.style.display = 'block';
                        const installBtn = document.getElementById('pwa-install-btn');
                        if (installBtn) installBtn.style.display = 'none';
                    }
                }
            }

            window.triggerPwaInstall = function() {
                if (deferredInstallPrompt) {
                    deferredInstallPrompt.prompt();
                    deferredInstallPrompt.userChoice.then(function(choice) {
                        if (choice.outcome === 'accepted') {
                            dismissPwaToast(30);
                        }
                        deferredInstallPrompt = null;
                    });
                } else if (isIos) {
                    const toast = document.getElementById('pwa-install-toast');
                    if (toast) toast.style.display = 'block';
                    const iosGuide = document.getElementById('pwa-ios-guide');
                    if (iosGuide) iosGuide.style.display = 'block';
                } else {
                    window.location.href = '/app';
                }
            };

            window.dismissPwaToast = function(days) {
                const toast = document.getElementById('pwa-install-toast');
                if (toast) {
                    toast.style.opacity = '0';
                    setTimeout(function() { toast.style.display = 'none'; toast.style.opacity = '1'; }, 300);
                }
                const expire = Date.now() + (days * 24 * 60 * 60 * 1000);
                localStorage.setItem('talalive_pwa_dismissed_until', expire.toString());
            };

            // نمایش خودکار اعلان بعد از ۱.۲ ثانیه در صورتی که کاربر قبلاً آن را رد نکرده باشد
            setTimeout(showPwaToast, 1200);

            // ثبت Service Worker
            if ('serviceWorker' in navigator) {
                window.addEventListener('load', function() {
                    navigator.serviceWorker.register('/sw.js').catch(function(err) {
                        console.warn('Admin PWA ServiceWorker registration failed:', err);
                    });
                });
            }
        })();
    </script>
    @include('partials.special-offer-modal')
    @include('partials.analytics-tracker', ['analyticsScope' => 'admin'])
</body>
</html>
