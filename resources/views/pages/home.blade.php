@extends('layouts.public')

@section('title', 'طلالایو (طلا لایو) | سامانه ابری مدیریت تابلو و نرخ لحظه‌ای طلافروشی')
@section('meta_description', 'سامانه هوشمند و ابری طلا لایو (طلالایو): نمایش آنلاین نرخ لحظه‌ای طلا، سکه و ارز روی تلویزیون مغازه بدون مینی‌کیس در کمتر از ۳ دقیقه با تست رایگان ۱۴ روزه.')
@section('canonical', 'https://talalive.ir/')
@section('seamless_header', '1')

@section('schema')
    <script type="application/ld+json">
    {!! json_encode([
      '@' . 'context' => "https://schema.org",
      "@graph" => [
        [
          "@type" => ["SoftwareApplication", "WebApplication"],
          "@id" => "https://talalive.ir/#software",
          "name" => "طلالایو (طلا لایو) - سامانه تابلوی طلافروشی و طلا فروشی",
          "alternateName" => [
            "طلا لایو",
            "طلالایو",
            "TalaLive",
            "Tala Live",
            "سامانه طلا لایو",
            "تابلوی طلا فروشی",
            "تابلو طلا فروشی",
            "نرم افزار تابلوی طلا فروشی",
            "تابلو انلاین طلا فروشی",
            "سیستم نمایش نرخ مغازه طلا فروشی",
            "اعلام نرخ لحظه ای طلا و سکه"
          ],
          "url" => "https://talalive.ir",
          "description" => "سامانه ابری هوشمند تابلوی نرخ لحظه ای طلا، سکه و ارز ویژه تلویزیون‌ها و نمایشگرهای طلافروشی، مغازه طلا فروشی و گالری‌های طلا و جواهر سراسر کشور.",
          "applicationCategory" => "BusinessApplication",
          "operatingSystem" => "Smart TV (Samsung Tizen, LG webOS, Android TV), Web Browser, Android, Windows",
          "screenshot" => "https://talalive.ir/images/logo.png",
          "softwareVersion" => "2.5",
          "offers" => [
            "@type" => "AggregateOffer",
            "priceCurrency" => "IRR",
            "lowPrice" => "0",
            "highPrice" => "47000000",
            "offerCount" => "4"
          ],
          "featureList" => [
            "اتصال بی‌سیم به انواع تلویزیون هوشمند با اسکن بارکد",
            "بروزرسانی خودکار و لحظه‌ای نرخ طلای ۱۸ عیار، ۲۴ عیار، مظنه، انس و سکه",
            "فرمول‌ساز و تنظیم حاشیه سود اختصاصی هر طلافروشی",
            "قابلیت کارکرد آفلاین هوشمند در صورت قطعی موقت اینترنت",
            "اسلایدشو و ویترین دیجیتال طلا و جواهر در کنار نرخ‌ها",
            "پشتیبانی از تمامی برندهای تلویزیون بدون نیاز به کیس یا کابل"
          ]
        ],
        [
          "@type" => "Organization",
          "@id" => "https://talalive.ir/#organization",
          "name" => "طلالایو (طلا لایو)",
          "alternateName" => [
            "طلا لایو",
            "طلالایو",
            "Tala Live",
            "TalaLive",
            "سامانه طلا لایو"
          ],
          "url" => "https://talalive.ir",
          "logo" => "https://talalive.ir/images/logo.png",
          "sameAs" => [
            "https://rubika.ir/talalive"
          ],
          "address" => [
            "@type" => "PostalAddress",
            "addressLocality" => "کبودرآهنگ",
            "addressRegion" => "همدان",
            "streetAddress" => "خیابان مطهری، پاساژ علاءالدین",
            "addressCountry" => "IR"
          ],
          "contactPoint" => [
            [
              "@type" => "ContactPoint",
              "telephone" => "+989001114025",
              "contactType" => "customer support",
              "areaServed" => "IR",
              "availableLanguage" => ["Persian"]
            ],
            [
              "@type" => "ContactPoint",
              "telephone" => "+988135229063",
              "contactType" => "technical support",
              "areaServed" => "IR",
              "availableLanguage" => ["Persian"]
            ]
          ]
        ],
        [
          "@type" => "BreadcrumbList",
          "@id" => "https://talalive.ir/#breadcrumb",
          "itemListElement" => [
            [
              "@type" => "ListItem",
              "position" => 1,
              "name" => "صفحه اصلی",
              "item" => "https://talalive.ir"
            ],
            [
              "@type" => "ListItem",
              "position" => 2,
              "name" => "تابلوی هوشمند طلافروشی",
              "item" => "https://talalive.ir/#features"
            ]
          ]
        ],
        [
          "@type" => "FAQPage",
          "@id" => "https://talalive.ir/#faq",
          "mainEntity" => [
            [
              "@type" => "Question",
              "name" => "سامانه طلا لایو (طلالایو) چیست و چه کاربردی برای مغازه طلافروشی دارد؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "سامانه طلا لایو (طلالایو - TalaLive) پلتفرم ابری هوشمند مدیریت و نمایش آنلاین نرخ لحظه‌ای طلا، سکه و ارز ویژه تلویزیون‌های مغازه طلافروشی است که بدون نیاز به خرید مینی‌کیس، کامپیوتر یا دانگل واسط، تابلوی نرخ رسمی، فرمول‌ساز سود قانونی و ویترین دیجیتال گالری را فعال می‌کند."
              ]
            ],
            [
              "@type" => "Question",
              "name" => "آیا برای راه‌اندازی تابلوی طلالایو نیاز به خرید کامپیوتر یا دستگاه جداگانه در مغازه هست؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "خیر، هیچ نیازی به خرید مینی‌کیس، کامپیوتر یا دانگل اضافه نیست. شما می‌توانید تنها با استفاده از مرورگر وب داخلی هر نوع تلویزیون هوشمند (سامسونگ، ال‌جی، سونی، اسنوا، دوو یا اندروید تی‌وی) و اسکن یکبار QR کد، تابلوی اختصاصی طلافروشی خود را بدون سیم‌کشی راه‌اندازی کنید."
              ]
            ],
            [
              "@type" => "Question",
              "name" => "نرخ‌های طلا، سکه و ارز از چه مراجعی بروزرسانی می‌شوند؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "نرخ‌ها به صورت خودکار و لحظه‌ای از مراجع معتبر و منتخب بازار طلا و جواهر کشور، اتحادیه‌های طلا و سکه و مراجع رسمی انس جهانی دریافت می‌شوند و به صورت بلادرنگ روی تابلوی شما آپدیت می‌گردند."
              ]
            ],
            [
              "@type" => "Question",
              "name" => "در صورت قطعی موقت اینترنت در طلافروشی چه اتفاقی می‌افتد؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "طلالایو مجهز به فناوری کش هوشمند آفلاین است. در صورت قطعی اینترنت، تابلوی شما هرگز سیاه یا متوقف نمی‌شود؛ بلکه آخرین نرخ‌های دریافتی معتبر را با برچسب ساعت آخرین بروزرسانی همراه با ویترین محصولات به نمایش مداوم ادامه می‌دهد."
              ]
            ],
            [
              "@type" => "Question",
              "name" => "چگونه می‌توان فرمول سود، اجرت یا مظنه را برای طلافروشی شخصی‌سازی کرد؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "از طریق پنل مدیریت موبایل یا کامپیوتر، بخش فرمول‌ساز هوشمند در اختیارتان قرار دارد که می‌توانید درصد سود فروش، حاشیه خرید، مالیات و تخفیف‌ها را به ازای هر گرم یا نوع سکه اختصاصی‌سازی کنید تا نرخ‌ها مطابق با سیاست مالی گالری شما محاسبه و نمایش یابند."
              ]
            ],
            [
              "@type" => "Question",
              "name" => "آیا امکان نمایش تصاویر محصولات و ویترین جواهرات در کنار نرخ‌ها وجود دارد؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "بله، در پنل مدیریت می‌توانید عکس‌های باکیفیت النگو، نیم‌ست، سرویس و مدل‌های روز طلا را به همراه مشخصات و QR کد اختصاصی اینستاگرام مغازه بارگذاری کنید تا در قالب اسلایدشوی لوکس در کنار نرخ‌های زنده طلا برای مشتریان پخش شوند."
              ]
            ],
            [
              "@type" => "Question",
              "name" => "آیا اتصال تلویزیون پس از هر بار خاموش و روشن شدن مغازه قطع می‌شود؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "خیر، اطلاعات اتصال تلویزیون شما در حافظه پایدار مرورگر تلویزیون به صورت خودکار ذخیره می‌شود و با روشن شدن تلویزیون، صفحه بدون نیاز به اسکن مجدد فوراً باز شده و به تابلوی زنده شما متصل می‌گردد."
              ]
            ],
            [
              "@type" => "Question",
              "name" => "آیا تابلوی طلالایو نرخ انواع مسکوکات نظیر سکه بهار آزادی، نیم سکه و ربع سکه را پوشش می‌دهد؟",
              "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => "بله، نرخ تمامی مسکوکات شامل سکه امامی، تمام بهار آزادی، نیم سکه، ربع سکه، سکه گرمی، طلای آب‌شده و مظنه مثقال به صورت لحظه‌ای و خودکار روی تابلو طلا فروشی آپدیت و نمایش داده می‌شوند."
              ]
            ]
          ]
        ]
      ]
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
    </script>
@endsection

@section('content')
    {{-- کانتینر پویا جهت نمایش اعلان دستگاه متصل / تایمر انتقال هوشمند تلویزیون --}}
    <div id="paired-device-root" class="relative z-50"></div>

    {{-- مدیریت هوشمند اتصال تلویزیون و تابلوی جفت‌شده (ES5 سازگار با مرورگرهای قدیمی تلویزیون) --}}
    <script>
        (function() {
            function getQueryParam(name) {
                var search = window.location.search || '';
                if (search.charAt(0) === '?') search = search.substring(1);
                if (!search) return '';
                var parts = search.split('&');
                for (var i = 0; i < parts.length; i++) {
                    var kv = parts[i].split('=');
                    if (decodeURIComponent(kv[0] || '') === name) {
                        return decodeURIComponent((kv[1] || '').replace(/\+/g, ' '));
                    }
                }
                return '';
            }

            try {
                var isReset = getQueryParam('reset') === '1' || getQueryParam('disconnect') === '1';
                var isHomeParam = getQueryParam('home') === '1' || getQueryParam('skip_redirect') === '1';

                if (isReset) {
                    localStorage.removeItem('display_username');
                    localStorage.removeItem('display_token');
                    localStorage.removeItem('tv_device_token');
                    localStorage.removeItem('tv_device_username');
                    document.cookie = 'display_token=; path=/; max-age=0;';
                    try { sessionStorage.removeItem('skip_redirect'); } catch (e) {}
                    return;
                }

                if (isHomeParam) {
                    try { sessionStorage.setItem('skip_redirect', '1'); } catch (e2) {}
                }

                var savedUsername = localStorage.getItem('display_username');
                var savedToken = localStorage.getItem('display_token');
                var isTv = /SmartTV|SMART-TV|Tizen|Web0S|webOS|NetCast|HbbTV|CrKey|Android TV|GoogleTV|BRAVIA|Hisense|VIDAA|Viera|Opera TV|MIBOX|MiTV|AFT[A-Z0-9]|S905|rk3[0-9]{3}|Allwinner/i.test(navigator.userAgent || '');
                var skipRedirect = (function() {
                    try { return sessionStorage.getItem('skip_redirect') === '1'; } catch (e3) { return false; }
                })();

                if (!savedUsername || !savedToken) {
                    if (isTv && window.location.pathname === '/' && !isHomeParam && !skipRedirect) {
                        window.location.href = '/tv';
                    }
                    return;
                }

                var targetBoardUrl = '/' + encodeURIComponent(savedUsername) + '?key=' + encodeURIComponent(savedToken);
                var safeShopName = savedUsername.replace(/</g, '&lt;').replace(/>/g, '&gt;');

                // ۱. سناریوی تلویزیون: شمارش معکوس ۳ ثانیه‌ای با امکان انصراف
                if (isTv && !skipRedirect && !isHomeParam) {
                    var secondsLeft = 3;
                    var countdownTimer = null;

                    var mountTvCountdown = function() {
                        var root = document.getElementById('paired-device-root');
                        if (!root) return;

                        root.innerHTML =
                            '<div id="tv-countdown-banner" class="fixed top-4 inset-x-3 sm:inset-x-auto sm:left-1/2 sm:-translate-x-1/2 z-[100] max-w-2xl w-full mx-auto p-4 sm:p-5 rounded-2xl bg-stone-900 text-stone-50 border border-amber-500/40 shadow-xl font-sans" dir="rtl">' +
                                '<div class="flex flex-col sm:flex-row items-center justify-between gap-4">' +
                                    '<div class="flex items-center gap-3">' +
                                        '<div class="w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-500/40 flex items-center justify-center text-amber-400 shrink-0">' +
                                            '<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>' +
                                        '</div>' +
                                        '<div>' +
                                            '<div class="font-bold text-sm text-amber-300 flex items-center gap-2">' +
                                                '<span>انتقال خودکار به تابلوی طلای ' + safeShopName + '</span>' +
                                                '<span class="w-2 h-2 rounded-full bg-emerald-400"></span>' +
                                            '</div>' +
                                            '<p class="text-xs text-stone-300 mt-0.5">' +
                                                'تا <span id="tv-countdown-num" class="font-bold text-amber-400 font-mono text-sm px-1.5 py-0.5 rounded bg-stone-800 border border-stone-700 tabular-nums">' + secondsLeft + '</span> ثانیه دیگر به تابلوی زنده هدایت می‌شوید...' +
                                            '</p>' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="flex items-center gap-2 w-full sm:w-auto shrink-0 justify-end">' +
                                        '<button type="button" id="tv-cancel-redirect-btn" class="min-h-11 px-4 py-2 rounded-xl bg-stone-800 hover:bg-stone-700 text-stone-200 text-xs font-semibold border border-stone-700 transition-colors cursor-pointer">' +
                                            'انصراف و مشاهده سایت' +
                                        '</button>' +
                                        '<a href="' + targetBoardUrl + '" class="min-h-11 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-stone-950 text-xs font-bold transition-colors inline-flex items-center gap-1.5">' +
                                            '<span>ورود فوری</span>' +
                                        '</a>' +
                                    '</div>' +
                                '</div>' +
                            '</div>';

                        var cancelBtn = document.getElementById('tv-cancel-redirect-btn');
                        if (cancelBtn) {
                            cancelBtn.focus();
                            cancelBtn.addEventListener('click', function() {
                                if (countdownTimer) clearInterval(countdownTimer);
                                try { sessionStorage.setItem('skip_redirect', '1'); } catch (e4) {}
                                var banner = document.getElementById('tv-countdown-banner');
                                if (banner && banner.parentNode) {
                                    banner.parentNode.removeChild(banner);
                                }
                                mountDesktopPill();
                            });
                        }

                        countdownTimer = setInterval(function() {
                            secondsLeft--;
                            var numElem = document.getElementById('tv-countdown-num');
                            if (numElem) numElem.textContent = secondsLeft;
                            if (secondsLeft <= 0) {
                                clearInterval(countdownTimer);
                                window.location.href = targetBoardUrl;
                            }
                        }, 1000);
                    };

                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', mountTvCountdown);
                    } else {
                        mountTvCountdown();
                    }
                    return;
                }

                // ۲. سناریوی دستگاه متصل: نمایش نوار شیک و تمیز بالای صفحه
                var mountDesktopPill = function() {
                    var root = document.getElementById('paired-device-root');
                    if (!root) return;

                    root.innerHTML =
                        '<div id="paired-quick-bar" class="relative z-40 mt-[108px] sm:mt-[114px] bg-stone-100 dark:bg-stone-900 border-b border-amber-500/30 text-stone-900 dark:text-stone-100 px-4 py-2.5 transition-colors" dir="rtl">' +
                            '<div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-3 text-xs">' +
                                '<div class="flex items-center gap-2.5 font-semibold">' +
                                    '<span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>' +
                                    '<span>دستگاه به تابلوی طلا متصل است:</span>' +
                                    '<span class="px-2.5 py-0.5 rounded-md bg-amber-50 dark:bg-amber-500/10 text-amber-800 dark:text-amber-300 font-bold border border-amber-200 dark:border-amber-500/30 font-mono">' + safeShopName + '</span>' +
                                '</div>' +
                                '<div class="flex items-center gap-2">' +
                                    '<a href="' + targetBoardUrl + '" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold shadow-xs transition-colors">' +
                                        '<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="4" width="20" height="13" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/></svg>' +
                                        '<span>ورود به تابلوی فعال</span>' +
                                    '</a>' +
                                    '<button type="button" id="paired-disconnect-btn" class="px-3 py-1.5 rounded-lg bg-white dark:bg-stone-800 hover:bg-stone-200 dark:hover:bg-stone-700 text-stone-700 dark:text-stone-300 font-semibold transition-colors border border-stone-300 dark:border-stone-700 cursor-pointer" title="قطع اتصال این دستگاه">' +
                                        'قطع اتصال' +
                                    '</button>' +
                                '</div>' +
                            '</div>' +
                        '</div>';

                    var disBtn = document.getElementById('paired-disconnect-btn');
                    if (disBtn) {
                        disBtn.addEventListener('click', function() {
                            if (confirm('آیا می‌خواهید اتصال این دستگاه به تابلوی طلا قطع شود؟')) {
                                localStorage.removeItem('display_username');
                                localStorage.removeItem('display_token');
                                localStorage.removeItem('tv_device_token');
                                localStorage.removeItem('tv_device_username');
                                document.cookie = 'display_token=; path=/; max-age=0;';
                                try { sessionStorage.removeItem('skip_redirect'); } catch (e5) {}
                                var bar = document.getElementById('paired-quick-bar');
                                if (bar && bar.parentNode) bar.parentNode.removeChild(bar);
                            }
                        });
                    }
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', mountDesktopPill);
                } else {
                    mountDesktopPill();
                }

            } catch (err) {
                if (window.console && console.warn) {
                    console.warn('Paired device handler error:', err);
                }
            }
        })();
    </script>

    <div class="tl-wc-home">
        @php
            $hasReal = !empty($hasRealRates);
            $g18 = (float) ($rates['gold18'] ?? 0);
            $sp = $goldSparkline ?? ['available' => false, 'hasDelta' => false];
            $spDir = $sp['deltaDir'] ?? 'flat';
            $spColorClass = $spDir === 'up' ? 'tl-wc-emerald' : ($spDir === 'down' ? 'tl-wc-rose' : 'tl-wc-muted');
            $velaSlots = [
                ['word' => 'نرخ لحظه‌ای', 'icon' => asset('images/hero-icons/icon-coin.webp'), 'tint' => 'var(--vela-tint-0)'],
                ['word' => 'ویترین عکس', 'icon' => asset('images/hero-icons/icon-ring.webp'), 'tint' => 'var(--vela-tint-1)'],
                ['word' => 'فرمول سود', 'icon' => asset('images/hero-icons/icon-percent.webp'), 'tint' => 'var(--vela-tint-2)'],
                ['word' => 'بدون کیس', 'icon' => asset('images/hero-icons/icon-tv.webp'), 'tint' => 'var(--vela-tint-3)'],
            ];
        @endphp

        {{-- بخش ۱: هیرو پاستلی چهارحالته با آیکون‌های سه‌بعدی هم‌رنگ و نوار کرم منحنی S-Curve --}}
        <section class="tl-vela-hero" id="velaHeroRoot">
            <div class="tl-vela-panel flex flex-col justify-between">
                {{-- لایه‌های چهارگانه گرادیان پاستلی + بافت نویز آنالوگ --}}
                <div class="tl-vela-layers" aria-hidden="true">
                    <div class="tl-vela-layer tl-vela-layer-0" data-vela-layer="0"></div>
                    <div class="tl-vela-layer tl-vela-layer-1" data-vela-layer="1"></div>
                    <div class="tl-vela-layer tl-vela-layer-2" data-vela-layer="2"></div>
                    <div class="tl-vela-layer tl-vela-layer-3" data-vela-layer="3"></div>
                </div>
                <div class="tl-vela-grain" aria-hidden="true"></div>

                {{-- محتوای اصلی هیرو (با فاصله بالا برای هدر یکپارچه و شفاف) --}}
                <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-[126px] sm:pt-[142px] lg:pt-[152px] pb-20 sm:pb-24 lg:pb-24 flex-1 flex flex-col justify-between gap-10">
                    <div class="space-y-6 sm:space-y-8 my-auto">
                        <div class="space-y-1 text-right">
                            <span class="block text-sm sm:text-base font-semibold tl-vela-secondary mb-3">
                                طلالایو (طلا لایو)
                            </span>
                            <h1 class="tl-vela-headline">
                                <span class="sr-only">مدیریت ابری تابلو و نرخ لحظه‌ای طلا و سکه روی تلویزیون مغازه طلافروشی</span>
                                <span class="block tl-vela-slot-stage" aria-hidden="true">
                                    @foreach($velaSlots as $idx => $slot)
                                        <span class="tl-vela-slot {{ $idx === 0 ? 'is-active' : '' }}" data-vela-slot="{{ $idx }}">
                                            <span class="tl-vela-icon-wrap"
                                                  data-vela-icon="{{ $idx }}"
                                                  style="--icon-tint: {{ $slot['tint'] }}; --icon-mask: url('{{ $slot['icon'] }}');">
                                                <img src="{{ $slot['icon'] }}"
                                                     alt=""
                                                     width="320" height="320"
                                                     loading="eager" decoding="async"
                                                     class="tl-vela-icon-img">
                                                <span class="tl-vela-icon-tint"></span>
                                            </span>
                                            <span>{{ $slot['word'] }}</span>
                                        </span>
                                    @endforeach
                                </span>
                                <span class="block mt-1" aria-hidden="true">روی تلویزیون مغازه</span>
                            </h1>
                        </div>

                        {{-- ردیف دکمه‌ها و توضیح دوخطی --}}
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                            <div class="lg:col-span-7 space-y-3">
                                <form action="{{ route('admin.register') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 max-w-xl">
                                    <div class="flex-1" dir="ltr">
                                        <label for="heroPhoneInput" class="sr-only">شماره موبایل طلافروش</label>
                                        <input id="heroPhoneInput" type="tel" name="phone" maxlength="11" inputmode="numeric" placeholder="09xxxxxxxxx" required
                                               class="w-full min-h-12 tl-vela-input px-4 py-2.5 text-base text-center font-bold tracking-wider tabular-nums">
                                    </div>
                                    <button type="submit"
                                            class="min-h-12 px-6 py-2.5 tl-vela-btn-primary text-sm font-bold inline-flex items-center justify-center gap-2 cursor-pointer shrink-0">
                                        <span>شروع تست رایگان ۱۴ روزه</span>
                                        @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-4 h-4'])
                                    </button>
                                </form>

                                <div class="flex flex-wrap items-center gap-2.5">
                                    <a id="velaTvBtn" href="{{ route('display.tv') }}"
                                       class="min-h-11 px-5 py-2 tl-vela-btn-outline text-xs sm:text-sm font-semibold inline-flex items-center gap-2">
                                        @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-4 h-4 tl-vela-btn-icon'])
                                        <span>راه‌اندازی روی تلویزیون (/tv)</span>
                                    </a>
                                    <a href="{{ url('/demo') }}"
                                       class="min-h-11 px-5 py-2 tl-vela-btn-outline text-xs sm:text-sm font-semibold inline-flex items-center gap-2">
                                        <span>مشاهده دموی زنده</span>
                                    </a>
                                </div>
                            </div>

                            <p class="lg:col-span-5 text-sm sm:text-base tl-vela-secondary leading-[1.85] max-w-md lg:mr-auto">
                                طلالایو سامانه ابری نمایش آنلاین نرخ طلا، سکه و ویترین جواهرات است که بدون مینی‌کیس و کابل‌کشی در مرورگر تلویزیون مغازه اجرا می‌شود.
                            </p>
                        </div>
                    </div>

                    {{-- کلیدهای انتخاب مستقیم چهار حالت هیرو --}}
                    <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-semibold" role="tablist" aria-label="حالت‌های کلیدی طلالایو">
                            @foreach($velaSlots as $idx => $slot)
                                <button type="button"
                                        class="tl-vela-tab py-1 cursor-pointer {{ $idx === 0 ? 'is-active' : '' }}"
                                        data-vela-tab="{{ $idx }}"
                                        aria-selected="{{ $idx === 0 ? 'true' : 'false' }}">
                                    {{ $slot['word'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- بریدگی منحنی S-Curve قرینه RTL --}}
            <div class="tl-vela-notch-wrap">
                <svg class="tl-vela-notch-svg" viewBox="0 0 1440 62" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0 62 H1062 C1092 62 1098 54 1116 34 C1138 9 1146 1 1178 1 H1440 V62 Z" fill="currentColor" />
                </svg>
                <a href="#kpi-anchor" class="tl-vela-scroll-hint text-xs font-semibold inline-flex items-center gap-1.5">
                    <span aria-hidden="true">↓</span>
                    <span>برای جزئیات بیشتر</span>
                </a>
            </div>

            {{-- نوار کرم آمار واقعی طلالایو زیر هیرو --}}
            <div class="tl-vela-strip tl-wc-border-b px-4 sm:px-6 lg:px-8 pt-6 pb-9 sm:pt-7 sm:pb-11">
                <div class="max-w-7xl mx-auto grid grid-cols-2 lg:grid-cols-12 gap-6 lg:gap-8 items-center">
                    <div class="col-span-2 lg:col-span-3 text-right">
                        <div class="text-xl sm:text-2xl font-bold tl-vela-ink leading-snug">
                            ویترین هوشمند،<br>بدون پیچیدگی
                        </div>
                    </div>

                    <div class="col-span-2 sm:col-span-1 lg:col-span-3 text-right space-y-1">
                        <div class="flex items-baseline gap-2 flex-wrap">
                            <span class="text-3xl sm:text-4xl font-bold tl-vela-ink tabular-nums tracking-tight" dir="ltr">
                                {{ $g18 > 0 ? number_format($g18) : '---' }}
                            </span>
                            @if(!empty($sp['available']) && !empty($sp['hasDelta']))
                                <span class="text-xs font-bold tabular-nums {{ $spColorClass }}" dir="ltr">
                                    {{ $spDir === 'up' ? '▲' : ($spDir === 'down' ? '▼' : '·') }} {{ number_format(abs((float) $sp['deltaPercent']), 2) }}%
                                </span>
                            @endif
                        </div>
                        <div class="text-xs sm:text-sm tl-vela-secondary">
                            طلای ۱۸ عیار (تومان)@if(!empty($sp['available']) && !empty($sp['periodLabel'])) · {{ $sp['periodLabel'] }}@endif
                        </div>
                    </div>

                    <div class="col-span-1 lg:col-span-2 text-right space-y-1">
                        <div class="text-3xl sm:text-4xl font-bold tl-vela-ink tabular-nums tracking-tight">۰ تومان</div>
                        <div class="text-xs sm:text-sm tl-vela-secondary">هزینه سخت‌افزار</div>
                    </div>

                    <div class="col-span-1 lg:col-span-2 text-right space-y-1">
                        <div class="text-3xl sm:text-4xl font-bold tl-vela-ink tabular-nums tracking-tight">۱۴ روز</div>
                        <div class="text-xs sm:text-sm tl-vela-secondary">تست رایگان</div>
                    </div>

                    {{-- نشان خطی مینیمال تلویزیون و شمش طلا --}}
                    <div class="hidden lg:flex lg:col-span-2 justify-end tl-vela-secondary" aria-hidden="true">
                        <svg width="78" height="58" viewBox="0 0 78 58" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" style="opacity: 0.72;">
                            <rect x="6" y="6" width="66" height="40" rx="5" />
                            <path d="M29 52h20" />
                            <path d="M39 46v6" />
                            <path d="M22 31l10-9 8 7 15-14" />
                            <circle cx="55" cy="15" r="2.2" />
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        {{-- اسکریپت تک‌کلاک انیمیشن هیرو Vela (ES5 سازگار با مرورگر تلویزیون و موبایل) --}}
        <script>
            (function () {
                var root = document.getElementById('velaHeroRoot');
                if (!root) return;

                var layers = root.querySelectorAll('[data-vela-layer]');
                var slots = root.querySelectorAll('[data-vela-slot]');
                var icons = root.querySelectorAll('[data-vela-icon]');
                var tabs = root.querySelectorAll('[data-vela-tab]');
                var tvBtn = document.getElementById('velaTvBtn');
                var count = slots.length;
                if (!count) return;

                var slotMs = 2200;
                var totalMs = slotMs * count;
                var enterMs = 520;
                var iconDelayMs = 60;
                var leaveMs = 420;
                var crossMs = 780;

                var reduceMotion = false;
                try {
                    reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                } catch (e) {}

                var isLowPower = /SmartTV|SMART-TV|Tizen|Web0S|webOS|NetCast|Android TV|S905|rk3[0-9]{3}|Allwinner/i.test(navigator.userAgent || '');

                function easeOutCubic(t) {
                    var inv = 1 - t;
                    return 1 - inv * inv * inv;
                }
                function easeInCubic(t) {
                    return t * t * t;
                }
                function clamp01(v) {
                    return v < 0 ? 0 : (v > 1 ? 1 : v);
                }

                function setStatic(idx) {
                    var i;
                    for (i = 0; i < count; i++) {
                        layers[i].style.opacity = (i === idx) ? '1' : '0';
                        layers[i].style.transform = 'scale(1.06)';
                        slots[i].style.opacity = (i === idx) ? '1' : '0';
                        slots[i].style.transform = 'translate3d(0,0,0) scale(1)';
                        slots[i].style.filter = 'none';
                        if (i === idx) {
                            slots[i].classList.add('is-active');
                        } else {
                            slots[i].classList.remove('is-active');
                        }
                        if (icons[i]) {
                            icons[i].style.transform = 'translate3d(0,0,0) scale(1) rotate(0deg)';
                        }
                        if (tabs[i]) {
                            if (i === idx) {
                                tabs[i].classList.add('is-active');
                                tabs[i].setAttribute('aria-selected', 'true');
                            } else {
                                tabs[i].classList.remove('is-active');
                                tabs[i].setAttribute('aria-selected', 'false');
                            }
                        }
                    }
                    if (tvBtn) {
                        if (idx === 3) tvBtn.classList.add('is-tv-highlight');
                        else tvBtn.classList.remove('is-tv-highlight');
                    }
                }

                var elapsed = 0;
                var lastTs = 0;
                var rafId = null;

                function applyFrame(tMs) {
                    var mod = ((tMs % totalMs) + totalMs) % totalMs;
                    var activeIdx = Math.floor(mod / slotMs);
                    var prevIdx = (activeIdx - 1 + count) % count;
                    var local = mod - activeIdx * slotMs;
                    var i;

                    // Seamless 2-layer crossfade: previous stays 1 underneath while active fades 0->1
                    var inCross = (local < crossMs) && (tMs >= crossMs);
                    for (i = 0; i < count; i++) {
                        if (i === activeIdx) {
                            layers[i].style.zIndex = '1';
                            layers[i].style.opacity = (inCross ? easeOutCubic(clamp01(local / crossMs)) : 1).toFixed(3);
                        } else if (i === prevIdx && inCross) {
                            layers[i].style.zIndex = '0';
                            layers[i].style.opacity = '1';
                        } else {
                            layers[i].style.zIndex = '0';
                            layers[i].style.opacity = '0';
                        }
                        var driftX = Math.sin((tMs / 6500) + i * 1.4) * 2.0;
                        var driftY = Math.cos((tMs / 7800) + i * 1.1) * 1.4;
                        layers[i].style.transform = 'translate3d(' + driftX.toFixed(2) + '%, ' + driftY.toFixed(2) + '%, 0) scale(1.08)';
                    }

                    // Active slot enter / hold / leave + delayed glossy icon pop & idle bob
                    for (i = 0; i < count; i++) {
                        var sEl = slots[i];
                        var icEl = icons[i];
                        if (i !== activeIdx) {
                            sEl.style.opacity = '0';
                            sEl.style.pointerEvents = 'none';
                            sEl.classList.remove('is-active');
                        } else {
                            sEl.classList.add('is-active');
                            sEl.style.pointerEvents = 'auto';
                            var op = 1;
                            var tyEm = 0;
                            var sc = 1;
                            var bl = 0;

                            if (local < enterMs) {
                                var pIn = easeOutCubic(clamp01(local / enterMs));
                                op = pIn;
                                tyEm = (1 - pIn) * 0.28;
                                sc = 0.96 + pIn * 0.04;
                                bl = (1 - pIn) * 8;
                            } else if (local > slotMs - leaveMs) {
                                var pOut = easeInCubic(clamp01((local - (slotMs - leaveMs)) / leaveMs));
                                op = 1 - pOut;
                                tyEm = -0.16 * pOut;
                                sc = 1 - pOut * 0.02;
                                bl = pOut * 6;
                            }

                            sEl.style.opacity = op.toFixed(3);
                            sEl.style.transform = 'translate3d(0, ' + tyEm.toFixed(3) + 'em, 0) scale(' + sc.toFixed(3) + ')';
                            sEl.style.filter = (!isLowPower && bl > 0.15) ? ('blur(' + bl.toFixed(1) + 'px)') : 'none';

                            if (icEl) {
                                var icLocal = Math.max(0, local - iconDelayMs);
                                var icScale = 1;
                                var icRot = Math.sin(tMs / 820) * 2.4;
                                var icBob = Math.sin(tMs / 680) * 0.024;
                                if (icLocal < 420) {
                                    var ip = easeOutCubic(clamp01(icLocal / 420));
                                    icScale = 0.72 + ip * 0.28;
                                    icRot = (1 - ip) * -13 + icRot * ip;
                                }
                                icEl.style.transform = 'translate3d(0, ' + icBob.toFixed(3) + 'em, 0) scale(' + icScale.toFixed(3) + ') rotate(' + icRot.toFixed(2) + 'deg)';
                            }
                        }

                        if (tabs[i]) {
                            if (i === activeIdx) {
                                tabs[i].classList.add('is-active');
                                tabs[i].setAttribute('aria-selected', 'true');
                            } else {
                                tabs[i].classList.remove('is-active');
                                tabs[i].setAttribute('aria-selected', 'false');
                            }
                        }
                    }

                    // Contextual highlight for /tv button while "بدون کیس" holds
                    if (tvBtn) {
                        if (activeIdx === 3 && local > 180 && local < slotMs - 260) {
                            tvBtn.classList.add('is-tv-highlight');
                        } else {
                            tvBtn.classList.remove('is-tv-highlight');
                        }
                    }
                }

                // Wire clickable mood tabs
                var t;
                for (t = 0; t < tabs.length; t++) {
                    (function (tabIdx) {
                        tabs[tabIdx].addEventListener('click', function () {
                            elapsed = tabIdx * slotMs + 220;
                            if (reduceMotion) {
                                setStatic(tabIdx);
                            } else {
                                applyFrame(elapsed);
                            }
                        });
                    })(t);
                }

                if (reduceMotion) {
                    setStatic(0);
                    return;
                }

                function tick(ts) {
                    if (!lastTs) lastTs = ts;
                    if (!document.hidden) {
                        elapsed += Math.min(80, ts - lastTs);
                        applyFrame(elapsed);
                    }
                    lastTs = ts;
                    rafId = window.requestAnimationFrame(tick);
                }

                document.addEventListener('visibilitychange', function () {
                    lastTs = 0;
                });

                applyFrame(0);
                rafId = window.requestAnimationFrame(tick);
            })();
        </script>

        {{-- نوار باریک سازگاری، اینماد و کد اتصال مستقیم تلویزیون زیر هیرو --}}
        <section id="kpi-anchor" class="px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

            <div class="max-w-7xl mx-auto space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5">
                        <span class="tl-wc-muted font-medium">سازگار با تلویزیون‌های هوشمند:</span>
                        <span class="font-semibold tl-wc-secondary">Samsung Tizen</span>
                        <span class="font-semibold tl-wc-secondary">LG webOS</span>
                        <span class="font-semibold tl-wc-secondary">Android TV</span>
                        <span class="font-semibold tl-wc-secondary">اسنوا</span>
                        <span class="font-semibold tl-wc-secondary">دوو</span>
                        <span class="font-semibold tl-wc-secondary">شیائومی</span>
                    </div>
                    <a href="#enamad-seal" class="min-h-10 inline-flex items-center gap-1.5 font-semibold tl-wc-secondary hover:opacity-80 transition-opacity shrink-0">
                        @include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])
                        <span>دارای اینماد و درگاه پرداخت زیبال</span>
                    </a>
                </div>

                {{-- ویجت کد اتصال تلویزیون (فقط نمایشگرهای بزرگ دسکتاپ/تلویزیون) --}}
                <div id="homeTvCodeWidget" class="hidden lg:flex items-center justify-between gap-6 px-6 py-4 tl-wc-card">
                    <div class="flex items-center gap-3 min-w-0">
                        @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-5 h-5 tl-wc-gold shrink-0'])
                        <div class="min-w-0">
                            <div class="text-xs font-bold tl-wc-ink">با تلویزیون مغازه وارد شده‌اید؟ کد اتصال نمایشگر</div>
                            <p id="homeTvCodeHint" class="text-xs tl-wc-muted mt-0.5 leading-relaxed">
                                این کد ۶ رقمی را در پنل گوشی وارد کنید تا همین صفحه به تابلوی گالری شما تبدیل شود.
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 shrink-0">
                        <a href="{{ route('display.tv') }}"
                           class="min-h-10 px-3.5 py-2 tl-wc-btn-ghost text-xs font-semibold inline-flex items-center">
                            نمای تمام‌صفحه (/tv)
                        </a>
                        <div class="flex items-center gap-1.5" dir="ltr">
                            <span id="homeTvActivationCode" class="px-3.5 py-1.5 tl-wc-tv-code text-base font-bold tabular-nums select-all">--- ---</span>
                            <button type="button" id="homeTvRefreshBtn" title="دریافت کد جدید" aria-label="دریافت کد جدید"
                                    class="min-h-10 min-w-10 inline-flex items-center justify-center tl-wc-btn-ghost cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- بخش ۲: شاخص‌های معماری سامانه در نوار خطی تمیز --}}
        <section class="px-4 sm:px-6 lg:px-8 pb-14 sm:pb-18 tl-reveal">
            <div class="max-w-7xl mx-auto tl-wc-kpi-grid grid-cols-2 md:grid-cols-4 text-right">
                <div class="tl-wc-kpi-cell space-y-1.5">
                    <div class="text-2xl lg:text-3xl font-bold tl-wc-ink tabular-nums">۰ تومان</div>
                    <div class="text-xs font-bold tl-wc-secondary">هزینه سخت‌افزار یا مینی‌کیس</div>
                    <div class="text-xs tl-wc-muted">اجرا روی مرورگر انواع تلویزیون</div>
                </div>
                <div class="tl-wc-kpi-cell space-y-1.5">
                    <div class="text-2xl lg:text-3xl font-bold tl-wc-ink tabular-nums">۳ دقیقه</div>
                    <div class="text-xs font-bold tl-wc-secondary">زمان نصب و راه‌اندازی</div>
                    <div class="text-xs tl-wc-muted">اتصال بی‌سیم با کد ۶ رقمی یا QR</div>
                </div>
                <div class="tl-wc-kpi-cell space-y-1.5">
                    <div class="text-2xl lg:text-3xl font-bold tl-wc-ink tabular-nums">آفلاین</div>
                    <div class="text-xs font-bold tl-wc-secondary">حافظه هوشمند ضد قطعی</div>
                    <div class="text-xs tl-wc-muted">ادامه نمایش آخرین نرخ در قطعی نت</div>
                </div>
                <div class="tl-wc-kpi-cell space-y-1.5">
                    <div class="text-2xl lg:text-3xl font-bold tl-wc-ink tabular-nums">تا ۲ نمایشگر</div>
                    <div class="text-xs font-bold tl-wc-secondary">اتصال هم‌زمان در هر اشتراک</div>
                    <div class="text-xs tl-wc-muted">مدیریت یکپارچه از موبایل و دسکتاپ</div>
                </div>
            </div>
        </section>

        {{-- بخش ۳: راهنمای سریع مرورگر تلویزیون --}}
        <section class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 tl-wc-border-y">
            <div class="max-w-7xl mx-auto space-y-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 tl-reveal">
                    <div class="space-y-2 max-w-2xl">
                        <h2 class="text-2xl sm:text-3xl font-bold tl-wc-ink tracking-tight">
                            مرورگر اینترنت تلویزیون مغازه کجاست؟
                        </h2>
                        <p class="text-sm tl-wc-secondary leading-relaxed">
                            کافی است با کنترل تلویزیون مرورگر را باز کنید و آدرس <span class="font-bold tl-wc-gold" dir="ltr">talalive.ir/tv</span> را وارد کنید.
                        </p>
                    </div>
                    <a href="{{ route('public.tv-setup-guide') }}" class="min-h-11 px-4 py-2 tl-wc-btn-ghost text-xs font-semibold inline-flex items-center gap-2 shrink-0 self-start md:self-auto">
                        <span>راهنمای کامل اتصال</span>
                        @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('public.guides.show', 'samsung-tizen-gold-board') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-1 p-5 flex flex-col justify-between gap-4 group">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-bold tl-wc-ink">سامسونگ (Samsung)</span>
                                <span class="text-[11px] px-2 py-0.5 tl-wc-tag font-medium">Tizen</span>
                            </div>
                            <p class="text-xs tl-wc-secondary leading-relaxed">
                                دکمه Home روی ریموت را بزنید و برنامه Internet را باز کنید.
                            </p>
                        </div>
                        <div class="text-xs font-semibold tl-wc-gold inline-flex items-center gap-1">
                            <span>راهنمای سامسونگ</span>
                            @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                        </div>
                    </a>

                    <a href="{{ route('public.guides.show', 'lg-webos-gold-board') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-2 p-5 flex flex-col justify-between gap-4 group">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-bold tl-wc-ink">ال‌جی (LG)</span>
                                <span class="text-[11px] px-2 py-0.5 tl-wc-tag font-medium">webOS</span>
                            </div>
                            <p class="text-xs tl-wc-secondary leading-relaxed">
                                دکمه Home کنترل جادویی را بزنید و Web Browser را باز کنید.
                            </p>
                        </div>
                        <div class="text-xs font-semibold tl-wc-gold inline-flex items-center gap-1">
                            <span>راهنمای ال‌جی</span>
                            @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                        </div>
                    </a>

                    <a href="{{ route('public.android-tv-gold-board') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-3 p-5 flex flex-col justify-between gap-4 group">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-bold tl-wc-ink">سونی، اسنوا، دوو، شیائومی</span>
                                <span class="text-[11px] px-2 py-0.5 tl-wc-tag font-medium">Android TV</span>
                            </div>
                            <p class="text-xs tl-wc-secondary leading-relaxed">
                                در منوی برنامه‌ها، مرورگر Chrome یا Browser اختصاصی را باز کنید.
                            </p>
                        </div>
                        <div class="text-xs font-semibold tl-wc-gold inline-flex items-center gap-1">
                            <span>راهنمای اندروید تی‌وی</span>
                            @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                        </div>
                    </a>

                    <a href="{{ route('public.tv-setup-guide') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-4 p-5 flex flex-col justify-between gap-4 group">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-bold tl-wc-ink">انواع تلویزیون و اندروید باکس</span>
                                <span class="text-[11px] px-2 py-0.5 tl-wc-tag font-medium">HDMI</span>
                            </div>
                            <p class="text-xs tl-wc-secondary leading-relaxed">
                                با اتصال اندروید باکس یا باز کردن مرورگر، هر تلویزیونی آماده پخش است.
                            </p>
                        </div>
                        <div class="text-xs font-semibold tl-wc-gold inline-flex items-center gap-1">
                            <span>آموزش گام‌به‌گام</span>
                            @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                        </div>
                    </a>
                </div>

                {{-- نوار پشتیبانی فنی تلفنی و پیام‌رسان‌ها --}}
                <div class="tl-wc-card-subtle p-6 sm:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="space-y-1.5 text-right max-w-2xl">
                        <h3 class="text-base font-bold tl-wc-ink">
                            به راهنمایی برای تنظیم تلویزیون مغازه نیاز دارید؟
                        </h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            کارشناسان پشتیبانی فنی طلالایو به صورت تلفنی در کمتر از ۳ دقیقه تلویزیون گالری شما را به تابلوی زنده متصل می‌کنند.
                        </p>
                        <div class="pt-1 flex flex-wrap items-center gap-2">
                            <span class="text-xs tl-wc-muted">پشتیبانی در پیام‌رسان‌ها:</span>
                            @include('partials.messenger-links')
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a href="tel:09001114025" class="min-h-11 px-5 py-2.5 tl-wc-btn-primary text-xs sm:text-sm font-bold inline-flex items-center gap-2 tabular-nums" dir="ltr">
                            @include('partials.ui-icon', ['name' => 'phone', 'class' => 'w-4 h-4'])
                            <span>0900 111 4025</span>
                        </a>
                        <a href="tel:08135229063" class="min-h-11 px-4 py-2.5 tl-wc-btn-ghost text-xs sm:text-sm font-semibold inline-flex items-center tabular-nums" dir="ltr">
                            081 3522 9063
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- بخش ۴: مزایای فنی با چیدمان نامتقارن ۴ به ۸ ستون --}}
        <section id="features" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-32 tl-reveal">
                    <h2 class="text-2xl sm:text-3xl font-bold tl-wc-ink tracking-tight leading-snug">
                        چرا طلالایو جایگزین تابلوی سنتی در طلافروشی است؟
                    </h2>
                    <p class="text-sm tl-wc-secondary leading-relaxed">
                        فناوری ابری پایدار همراه با کنترل دقیق سود و ویترین دیجیتال، بدون خرید و تعمیر سخت‌افزارهای اضافی.
                    </p>
                    <div class="pt-2">
                        <a href="/silver-bullion-board" class="min-h-11 px-4 py-2 tl-wc-btn-ghost text-xs font-semibold inline-flex items-center gap-2">
                            <span>تابلو نقره و شمش</span>
                            @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div data-tl-tilt class="tl-wc-card tl-tilt-card tl-reveal tl-stagger-1 p-6 space-y-3">
                        <div class="w-10 h-10 rounded-lg tl-wc-card-subtle flex items-center justify-center tl-wc-gold">
                            @include('partials.ui-icon', ['name' => 'bolt', 'class' => 'w-5 h-5'])
                        </div>
                        <h3 class="text-base font-bold tl-wc-ink">اتصال فوری بدون کیس و سیم‌کشی</h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            دیگر نیازی به خرید مینی‌کیس، فن‌های پرسروصدا یا کابل‌کشی پشت دکور نیست. مرورگر تلویزیون هوشمند مغازه به تنهایی کافی است.
                        </p>
                    </div>

                    <div data-tl-tilt class="tl-wc-card tl-tilt-card tl-reveal tl-stagger-2 p-6 space-y-3">
                        <div class="w-10 h-10 rounded-lg tl-wc-card-subtle flex items-center justify-center tl-wc-emerald">
                            @include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-5 h-5'])
                        </div>
                        <h3 class="text-base font-bold tl-wc-ink">فناوری ضد قطعی اینترنت (آفلاین)</h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            در صورت قطعی مقطعی اینترنت، صفحه متوقف نمی‌شود؛ آخرین نرخ معتبر با ساعت بروزرسانی همراه ویترین محصولات به نمایش ادامه می‌دهد.
                        </p>
                    </div>

                    <div data-tl-tilt class="tl-wc-card tl-tilt-card tl-reveal tl-stagger-3 p-6 space-y-3">
                        <div class="w-10 h-10 rounded-lg tl-wc-card-subtle flex items-center justify-center tl-wc-gold">
                            @include('partials.ui-icon', ['name' => 'sliders', 'class' => 'w-5 h-5'])
                        </div>
                        <h3 class="text-base font-bold tl-wc-ink">فرمول‌ساز سود و اجرت شخصی</h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            از پنل موبایل، درصد سود فروش، حاشیه خرید، مالیات و نرخ‌های اختصاصی هر گرم طلا یا سکه را مطابق سیاست مالی گالری تنظیم کنید.
                        </p>
                    </div>

                    <div data-tl-tilt class="tl-wc-card tl-tilt-card tl-reveal tl-stagger-4 p-6 space-y-3">
                        <div class="w-10 h-10 rounded-lg tl-wc-card-subtle flex items-center justify-center tl-wc-ink">
                            @include('partials.ui-icon', ['name' => 'monitor', 'class' => 'w-5 h-5'])
                        </div>
                        <h3 class="text-base font-bold tl-wc-ink">پوشش تتر، نفت برنت، نقره و مظنه جهانی</h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            در کنار طلا و مسکوکات، ردیف‌های تتر، نفت برنت، انس نقره و مظنه جهانی با امکان فعال یا مخفی‌سازی مستقل در اختیار شماست.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- بخش ۵: مقایسه تابلوی هوشمند با تابلوهای روان LED --}}
        <section id="comparison" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 tl-wc-border-y tl-reveal">
            <div class="max-w-5xl mx-auto space-y-10">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <h2 class="text-2xl sm:text-3xl font-bold tl-wc-ink tracking-tight">
                            مقایسه طلالایو با تابلوهای سنتی روان LED
                        </h2>
                        <p class="text-sm tl-wc-secondary">
                            تفاوت کیفیت نمایش، نگهداری و هزینه اولیه در یک نگاه.
                        </p>
                    </div>
                    <a href="{{ route('public.led-vs-smart-board') }}" class="min-h-11 px-4 py-2 tl-wc-btn-ghost text-xs font-semibold inline-flex items-center gap-2 shrink-0 self-start sm:self-auto">
                        <span>بررسی کامل مقایسه</span>
                        @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                    </a>
                </div>

                <div class="tl-wc-table-wrap">
                    <table class="tl-wc-table w-full text-right text-xs sm:text-sm">
                        <thead class="tl-wc-ink font-bold">
                            <tr>
                                <th class="p-4 sm:p-5">ویژگی و امکانات</th>
                                <th class="p-4 sm:p-5 tl-wc-gold">سامانه ابری طلالایو (تلویزیون هوشمند)</th>
                                <th class="p-4 sm:p-5 tl-wc-muted">تابلوهای سنتی روان LED</th>
                            </tr>
                        </thead>
                        <tbody class="tl-wc-secondary">
                            <tr>
                                <td class="p-4 sm:p-5 font-bold tl-wc-ink">کیفیت و جذابیت بصری</td>
                                <td class="p-4 sm:p-5 tl-wc-emerald font-semibold">وضوح بالا 4K و خوانایی عالی در نور ویترین</td>
                                <td class="p-4 sm:p-5 tl-wc-muted">پیکسل‌های درشت و ظاهر قدیمی</td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold tl-wc-ink">اسلایدشو و ویترین جواهرات</td>
                                <td class="p-4 sm:p-5 tl-wc-emerald font-semibold">پخش تصاویر باکیفیت و QR اختصاصی گالری</td>
                                <td class="p-4 sm:p-5 tl-wc-muted">غیرممکن (فقط متن تک‌رنگ)</td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold tl-wc-ink">بروزرسانی خودکار نرخ‌ها</td>
                                <td class="p-4 sm:p-5 tl-wc-emerald font-semibold">خودکار و لحظه‌ای بدون دخالت دست</td>
                                <td class="p-4 sm:p-5 tl-wc-muted">وارد کردن دستی با کیبورد یا فلش</td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold tl-wc-ink">هزینه اولیه سخت‌افزار</td>
                                <td class="p-4 sm:p-5 tl-wc-emerald font-semibold">۰ تومان (تلویزیون موجود مغازه)</td>
                                <td class="p-4 sm:p-5 tl-wc-muted">خرید ماژول LED و قاب اختصاصی</td>
                            </tr>
                            <tr>
                                <td class="p-4 sm:p-5 font-bold tl-wc-ink">هزینه تعمیر و نگهداری</td>
                                <td class="p-4 sm:p-5 tl-wc-emerald font-semibold">صفر؛ بروزرسانی ابری خودکار</td>
                                <td class="p-4 sm:p-5 tl-wc-muted">خرابی پاور، ماژول و لامپ‌های LED</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- بخش ۶: تعرفه‌ها و اشتراک‌ها با کارت سالانه متمایز تیره --}}
        <section id="pricing" x-data="{ mobilePlan: '12m', get segIdx() { return ({ '1m': 0, '3m': 1, '6m': 2, '12m': 3 })[this.mobilePlan] ?? 3; } }" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8">
            <div class="max-w-6xl mx-auto space-y-12">
                <div class="text-center space-y-3 max-w-2xl mx-auto tl-reveal">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tl-wc-ink tracking-tight">
                        پلن‌های اشتراک طلالایو
                    </h2>
                    <p class="tl-wc-secondary text-sm leading-relaxed px-2">
                        پرداخت آنلاین از طریق درگاه زیبال با فعال‌سازی خودکار. همه گالری‌ها از <strong class="tl-wc-ink font-bold">۱۴ روز تست رایگان</strong> بدون پیش‌پرداخت برخوردارند.
                    </p>
                </div>

                {{-- نمای موبایل با نشانگر کشویی نرم (Morph Sliding Pill) --}}
                <div class="md:hidden space-y-5 tl-reveal">
                    <div class="tl-wc-seg-track max-w-md mx-auto select-none" role="tablist" aria-label="انتخاب دوره اشتراک">
                        <span class="tl-wc-seg-pill" aria-hidden="true" :style="'transform: translateX(-' + (segIdx * 100) + '%)'"></span>
                        <button type="button" role="tab" :aria-selected="mobilePlan === '1m'" @click="mobilePlan = '1m'"
                                class="tl-wc-seg-tab min-h-11 py-2 px-1 text-xs font-semibold text-center cursor-pointer"
                                :class="mobilePlan === '1m' ? 'is-active font-bold' : 'tl-wc-secondary'">۱ ماهه</button>
                        <button type="button" role="tab" :aria-selected="mobilePlan === '3m'" @click="mobilePlan = '3m'"
                                class="tl-wc-seg-tab min-h-11 py-2 px-1 text-xs font-semibold text-center cursor-pointer"
                                :class="mobilePlan === '3m' ? 'is-active font-bold' : 'tl-wc-secondary'">۳ ماهه</button>
                        <button type="button" role="tab" :aria-selected="mobilePlan === '6m'" @click="mobilePlan = '6m'"
                                class="tl-wc-seg-tab min-h-11 py-2 px-1 text-xs font-semibold text-center cursor-pointer"
                                :class="mobilePlan === '6m' ? 'is-active font-bold' : 'tl-wc-secondary'">۶ ماهه</button>
                        <button type="button" role="tab" :aria-selected="mobilePlan === '12m'" @click="mobilePlan = '12m'"
                                class="tl-wc-seg-tab min-h-11 py-2 px-1 text-xs font-bold text-center cursor-pointer"
                                :class="mobilePlan === '12m' ? 'is-active' : 'tl-wc-gold'">۱ ساله</button>
                    </div>

                    <div class="max-w-md mx-auto">
                        <div x-show="mobilePlan === '1m'" x-cloak x-transition.opacity.duration.150ms class="tl-wc-card p-6 space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-bold tl-wc-ink">اشتراک ۱ ماهه</h3>
                                    <p class="text-xs tl-wc-muted mt-0.5">بررسی اولیه امکانات</p>
                                </div>
                                <span class="px-2.5 py-1 text-[11px] font-semibold tl-wc-tag">۳۰ روز</span>
                            </div>
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-3xl font-bold tl-wc-ink tabular-nums">۶۹۰,۰۰۰</span>
                                <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                            </div>
                            <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده تلویزیون 4K</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>فرمول‌ساز حاشیه سود و مظنه</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>اسلایدشوی ویترین محصولات</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی تلفنی و تلگرام</span></li>
                            </ul>
                            <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-3 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                                {{ auth()->check() ? 'انتخاب و خرید آنلاین' : 'شروع ۱۴ روز تست رایگان' }}
                            </a>
                        </div>

                        <div x-show="mobilePlan === '3m'" x-cloak x-transition.opacity.duration.150ms class="tl-wc-card p-6 space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-bold tl-wc-ink">اشتراک ۳ ماهه</h3>
                                    <p class="text-xs tl-wc-muted mt-0.5">پلن فصلی با ثبات نرخ</p>
                                </div>
                                <span class="px-2.5 py-1 text-[11px] font-semibold tl-wc-tag">۹۰ روز</span>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-3xl font-bold tl-wc-ink tabular-nums">۱,۷۹۰,۰۰۰</span>
                                    <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                                </div>
                                <div class="text-xs tl-wc-muted mt-1 tabular-nums">ماهیانه ۵۹۶,۰۰۰ تومان</div>
                            </div>
                            <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>کلیه امکانات تابلو و فرمول‌ساز</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش آفلاین در قطعی اینترنت</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی مستقیم و بروزرسانی</span></li>
                            </ul>
                            <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-3 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                                {{ auth()->check() ? 'انتخاب و خرید آنلاین' : 'شروع ۱۴ روز تست رایگان' }}
                            </a>
                        </div>

                        <div x-show="mobilePlan === '6m'" x-cloak x-transition.opacity.duration.150ms class="tl-wc-card p-6 space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-bold tl-wc-ink">اشتراک ۶ ماهه</h3>
                                    <p class="text-xs tl-wc-muted mt-0.5">پلن نیم‌سال با تخفیف</p>
                                </div>
                                <span class="px-2.5 py-1 text-[11px] font-semibold tl-wc-tag">۱۸۰ روز</span>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-3xl font-bold tl-wc-ink tabular-nums">۲,۸۹۰,۰۰۰</span>
                                    <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                                </div>
                                <div class="text-xs tl-wc-muted mt-1 tabular-nums">ماهیانه ۴۸۱,۰۰۰ تومان</div>
                            </div>
                            <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>کلیه قابلیت‌های حرفه‌ای</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>ثبات کامل قیمت برای ۶ ماه</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی و پاسخگویی سریع</span></li>
                            </ul>
                            <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-3 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                                {{ auth()->check() ? 'انتخاب و خرید آنلاین' : 'شروع ۱۴ روز تست رایگان' }}
                            </a>
                        </div>

                        <div x-show="mobilePlan === '12m'" x-transition.opacity.duration.150ms class="tl-wc-card-featured p-6 space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-xl font-bold">اشتراک سالانه</h3>
                                    <p class="text-xs tl-wc-feat-gold font-semibold mt-0.5">بیشترین صرفه‌جویی اقتصادی</p>
                                </div>
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold border tl-wc-feat-divider">۳۶۵ روز</span>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-3xl font-bold tl-wc-feat-gold tabular-nums">۴,۷۰۰,۰۰۰</span>
                                    <span class="text-xs font-semibold tl-wc-feat-muted">تومان</span>
                                </div>
                                <div class="text-xs tl-wc-feat-muted mt-1 tabular-nums">تخفیف ۷۲ ساعت اول: ۳,۹۶۰,۰۰۰ تومان</div>
                            </div>
                            <ul class="space-y-2.5 text-xs border-t tl-wc-feat-divider pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>پخش زنده 4K بدون محدودیت</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>فرمول‌ساز سود و مالیات</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>ویترین و اسلایدر محصولات</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>کارکرد هوشمند آفلاین</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span class="font-bold">اولویت پشتیبانی اختصاصی</span></li>
                            </ul>
                            <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-3 px-4 tl-wc-feat-btn text-xs font-bold flex items-center justify-center">
                                {{ auth()->check() ? 'خرید سالانه و فعال‌سازی آنی' : 'ثبت‌نام و ۱۴ روز تست رایگان' }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- نمای دسکتاپ --}}
                <div class="hidden md:grid md:grid-cols-2 lg:grid-cols-4 gap-5 items-stretch">
                    <div data-tl-tilt class="tl-wc-card tl-tilt-card tl-reveal tl-stagger-1 p-6 flex flex-col justify-between gap-8">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-bold tl-wc-ink">اشتراک ۱ ماهه</h3>
                                <span class="px-2 py-0.5 text-[11px] font-medium tl-wc-tag">۳۰ روز</span>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-3xl font-bold tl-wc-ink tabular-nums">۶۹۰,۰۰۰</span>
                                    <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                                </div>
                                <div class="text-xs tl-wc-muted mt-1 tabular-nums">ماهیانه ۶۹۰,۰۰۰ تومان</div>
                            </div>
                            <p class="text-xs tl-wc-secondary leading-relaxed">مناسب جهت بررسی اولیه و تست امکانات تابلوی هوشمند.</p>
                            <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده تلویزیون 4K</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>ویترین و اسلایدر محصولات</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی تلگرام و تلفنی</span></li>
                            </ul>
                        </div>
                        <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-2.5 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                            {{ auth()->check() ? 'انتخاب و تمدید آنلاین' : 'شروع با تست رایگان' }}
                        </a>
                    </div>

                    <div data-tl-tilt class="tl-wc-card tl-tilt-card tl-reveal tl-stagger-2 p-6 flex flex-col justify-between gap-8">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-bold tl-wc-ink">اشتراک ۳ ماهه</h3>
                                <span class="px-2 py-0.5 text-[11px] font-medium tl-wc-tag">۱۵٪ صرفه‌جویی</span>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-3xl font-bold tl-wc-ink tabular-nums">۱,۷۹۰,۰۰۰</span>
                                    <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                                </div>
                                <div class="text-xs tl-wc-muted mt-1 tabular-nums">معادل ۵۹۶,۰۰۰ تومان / ماه</div>
                            </div>
                            <p class="text-xs tl-wc-secondary leading-relaxed">انتخاب فصلی با ثبات نرخ و دسترسی کامل به همه قابلیت‌ها.</p>
                            <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده تلویزیون 4K</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>ویترین و اسلایدر محصولات</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی تلگرام و تلفنی</span></li>
                            </ul>
                        </div>
                        <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-2.5 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                            {{ auth()->check() ? 'انتخاب و تمدید آنلاین' : 'شروع با تست رایگان' }}
                        </a>
                    </div>

                    <div data-tl-tilt class="tl-wc-card tl-tilt-card tl-reveal tl-stagger-3 p-6 flex flex-col justify-between gap-8">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-bold tl-wc-ink">اشتراک ۶ ماهه</h3>
                                <span class="px-2 py-0.5 text-[11px] font-medium tl-wc-tag">۳۰٪ صرفه‌جویی</span>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-3xl font-bold tl-wc-ink tabular-nums">۲,۸۹۰,۰۰۰</span>
                                    <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                                </div>
                                <div class="text-xs tl-wc-muted mt-1 tabular-nums">معادل ۴۸۱,۰۰۰ تومان / ماه</div>
                            </div>
                            <p class="text-xs tl-wc-secondary leading-relaxed">پلن نیم‌سال با تخفیف ویژه و ثبات کامل قیمت اشتراک.</p>
                            <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده تلویزیون 4K</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>ویترین و اسلایدر محصولات</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی تلگرام و تلفنی</span></li>
                            </ul>
                        </div>
                        <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-2.5 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                            {{ auth()->check() ? 'انتخاب و تمدید آنلاین' : 'شروع با تست رایگان' }}
                        </a>
                    </div>

                    <div data-tl-tilt class="tl-wc-card-featured tl-tilt-card tl-reveal tl-stagger-4 p-6 flex flex-col justify-between gap-8">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-base font-bold">اشتراک سالانه</h3>
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold border tl-wc-feat-divider">پیشنهاد سالانه</span>
                            </div>
                            <div>
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-3xl font-bold tl-wc-feat-gold tabular-nums">۴,۷۰۰,۰۰۰</span>
                                    <span class="text-xs font-semibold tl-wc-feat-muted">تومان</span>
                                </div>
                                <div class="text-xs tl-wc-feat-muted mt-1 tabular-nums">تخفیف ۷۲ ساعت اول: ۳,۹۶۰,۰۰۰ تومان</div>
                            </div>
                            <p class="text-xs tl-wc-feat-muted leading-relaxed">بیشترین صرفه اقتصادی برای یک سال کامل همراه اولویت پشتیبانی.</p>
                            <ul class="space-y-2.5 text-xs border-t tl-wc-feat-divider pt-4">
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>پخش زنده 4K نامحدود</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>ویترین و اسلایدر نامحدود</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>کارکرد هوشمند آفلاین</span></li>
                                <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span class="font-bold">اولویت پشتیبانی اختصاصی</span></li>
                            </ul>
                        </div>
                        <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-2.5 px-4 tl-wc-feat-btn text-xs font-bold flex items-center justify-center">
                            {{ auth()->check() ? 'خرید سالانه و فعال‌سازی آنی' : 'ثبت‌نام و ۱۴ روز تست رایگان' }}
                        </a>
                    </div>
                </div>

                {{-- نوار تضمین حفظ روزها و پرداخت امن --}}
                <div class="tl-wc-card-subtle p-5 sm:p-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-xs">
                    <div class="flex items-start gap-3">
                        @include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-5 h-5 tl-wc-emerald shrink-0 mt-0.5'])
                        <div>
                            <div class="font-bold tl-wc-ink">تضمین حفظ روزهای باقیمانده اشتراک</div>
                            <p class="tl-wc-secondary mt-0.5">در صورت تمدید پیش از موعد، تمام روزهای باقیمانده حفظ شده و دوره جدید به پایان آن اضافه می‌شود.</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 tl-wc-secondary font-medium shrink-0">
                        <span>پرداخت امن با زیبال</span>
                        <span>صدور فاکتور دیجیتال</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- بخش ۷: سوالات متداول با آکاردئون نرم (Morph Grid Accordion، کل متن در DOM برای سئو) --}}
        @php
            $homeFaqs = [
                [
                    'q' => 'سامانه طلا لایو (طلالایو) چیست و چه کاربردی برای مغازه طلافروشی دارد؟',
                    'a' => 'سامانه طلا لایو (طلالایو - TalaLive) پلتفرم ابری هوشمند مدیریت و نمایش آنلاین نرخ لحظه‌ای طلا، سکه و ارز ویژه تلویزیون‌های مغازه طلافروشی است که بدون نیاز به خرید مینی‌کیس، کامپیوتر یا دانگل واسط، تابلوی نرخ رسمی، فرمول‌ساز سود قانونی و ویترین دیجیتال گالری را فعال می‌کند.',
                ],
                [
                    'q' => 'آیا برای راه‌اندازی تابلوی طلالایو نیاز به خرید کامپیوتر یا دستگاه جداگانه در مغازه هست؟',
                    'a' => 'خیر، هیچ نیازی به خرید مینی‌کیس، کامپیوتر یا دانگل اضافه نیست. شما می‌توانید تنها با استفاده از مرورگر وب داخلی هر نوع تلویزیون هوشمند (سامسونگ، ال‌جی، سونی، اسنوا، دوو یا اندروید تی‌وی) و اسکن یکبار QR کد، تابلوی اختصاصی طلافروشی خود را بدون سیم‌کشی راه‌اندازی کنید.',
                ],
                [
                    'q' => 'نرخ‌های طلا، سکه و ارز از چه مراجعی بروزرسانی می‌شوند؟',
                    'a' => 'نرخ‌ها به صورت خودکار و لحظه‌ای از مراجع معتبر و منتخب بازار طلا و جواهر کشور، اتحادیه‌های طلا و سکه و مراجع رسمی انس جهانی دریافت می‌شوند و به صورت بلادرنگ روی تابلوی شما آپدیت می‌گردند.',
                ],
                [
                    'q' => 'در صورت قطعی موقت اینترنت در طلافروشی چه اتفاقی می‌افتد؟',
                    'a' => 'طلالایو مجهز به فناوری کش هوشمند آفلاین است. در صورت قطعی اینترنت، تابلوی شما هرگز متوقف نمی‌شود؛ بلکه آخرین نرخ‌های دریافتی معتبر را با برچسب ساعت آخرین بروزرسانی همراه با ویترین محصولات به نمایش مداوم ادامه می‌دهد.',
                ],
                [
                    'q' => 'چگونه می‌توان فرمول سود، اجرت یا مظنه را برای طلافروشی شخصی‌سازی کرد؟',
                    'a' => 'از طریق پنل مدیریت موبایل یا کامپیوتر، بخش فرمول‌ساز هوشمند در اختیارتان قرار دارد که می‌توانید درصد سود فروش، حاشیه خرید، مالیات و تخفیف‌ها را به ازای هر گرم یا نوع سکه اختصاصی‌سازی کنید تا نرخ‌ها مطابق با سیاست مالی گالری شما محاسبه و نمایش یابند.',
                ],
                [
                    'q' => 'آیا اتصال تلویزیون پس از هر بار خاموش و روشن شدن مغازه قطع می‌شود؟',
                    'a' => 'خیر، اطلاعات اتصال تلویزیون شما در حافظه پایدار مرورگر تلویزیون به صورت خودکار ذخیره می‌شود و با روشن شدن تلویزیون، صفحه بدون نیاز به اسکن مجدد فوراً باز شده و به تابلوی زنده شما متصل می‌گردد.',
                ],
            ];
        @endphp
        <section id="faq" x-data="{ openFaq: null }" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 tl-wc-border-t tl-reveal">
            <div class="max-w-4xl mx-auto space-y-8">
                <div class="space-y-2">
                    <h2 class="text-2xl sm:text-3xl font-bold tl-wc-ink tracking-tight">
                        سوالات متداول طلافروشان
                    </h2>
                    <p class="text-sm tl-wc-secondary">پاسخ کوتاه و روشن به پرسش‌های رایج پیش از راه‌اندازی.</p>
                </div>

                <div class="tl-wc-card tl-wc-divide-y overflow-hidden">
                    @foreach($homeFaqs as $fIdx => $faqItem)
                        <div>
                            <button type="button"
                                    @click="openFaq = (openFaq === {{ $fIdx }} ? null : {{ $fIdx }})"
                                    :aria-expanded="openFaq === {{ $fIdx }} ? 'true' : 'false'"
                                    aria-controls="faq-panel-{{ $fIdx }}"
                                    class="w-full p-5 sm:p-6 flex items-center justify-between gap-4 text-right font-bold text-sm tl-wc-ink cursor-pointer hover:opacity-85 transition-opacity">
                                <span>{{ $faqItem['q'] }}</span>
                                <span class="tl-faq-chevron shrink-0 tl-wc-muted" :class="{ 'is-open': openFaq === {{ $fIdx }} }">
                                    @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])
                                </span>
                            </button>
                            <div id="faq-panel-{{ $fIdx }}" class="tl-faq-body" :class="{ 'is-open': openFaq === {{ $fIdx }} }">
                                <div class="tl-faq-inner">
                                    <p class="px-5 sm:px-6 pb-5 sm:pb-6 pt-3 text-xs sm:text-sm tl-wc-secondary leading-relaxed tl-wc-border-t">
                                        {{ $faqItem['a'] }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- بخش ۸: پایگاه دانش و راهنماهای تخصصی --}}
        <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
            <div class="flex items-end justify-between flex-wrap gap-4 mb-8 tl-reveal">
                <div class="space-y-1">
                    <h2 class="text-xl sm:text-2xl font-bold tl-wc-ink tracking-tight">
                        دانشنامه و راهنماهای صنف طلا و جواهر
                    </h2>
                    <p class="text-xs sm:text-sm tl-wc-secondary">
                        مقالات محاسبه اجرت، عیار، حباب سکه و قوانین مالیاتی طلافروشان
                    </p>
                </div>
                <a href="{{ route('public.guides') }}" class="min-h-11 px-4 py-2 tl-wc-btn-ghost inline-flex items-center gap-1.5 text-xs font-semibold">
                    <span>مشاهده تمام مقالات</span>
                    @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('public.guides.show', 'gold-price-formula-18k') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-1 p-5 space-y-3 block">
                    <div class="w-9 h-9 rounded-lg tl-wc-card-subtle tl-wc-gold flex items-center justify-center">
                        @include('partials.ui-icon', ['name' => 'calculator', 'class' => 'w-4 h-4'])
                    </div>
                    <h3 class="text-sm font-bold tl-wc-ink leading-snug">
                        فرمول دقیق محاسبه قیمت طلا ۱۸ عیار با اجرت و سود مغازه
                    </h3>
                    <p class="text-xs tl-wc-secondary leading-relaxed line-clamp-2">
                        آموزش نحوه محاسبه فاکتور طلا، طلای دست دوم، کم اجرت و سود قانونی اتحادیه طلا.
                    </p>
                </a>

                <a href="{{ route('public.guides.show', 'how-to-calculate-coin-bubble') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-2 p-5 space-y-3 block">
                    <div class="w-9 h-9 rounded-lg tl-wc-card-subtle tl-wc-gold flex items-center justify-center">
                        @include('partials.ui-icon', ['name' => 'coin', 'class' => 'w-4 h-4'])
                    </div>
                    <h3 class="text-sm font-bold tl-wc-ink leading-snug">
                        فرمول محاسبه حباب سکه امامی، بهار آزادی، نیم و ربع سکه
                    </h3>
                    <p class="text-xs tl-wc-secondary leading-relaxed line-clamp-2">
                        نحوه محاسبه ارزش ذاتی و حباب انواع سکه بر مبنای انس جهانی طلا.
                    </p>
                </a>

                <a href="{{ route('public.guides.show', 'best-tv-for-jewelry-shop') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-3 p-5 space-y-3 block">
                    <div class="w-9 h-9 rounded-lg tl-wc-card-subtle tl-wc-gold flex items-center justify-center">
                        @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-4 h-4'])
                    </div>
                    <h3 class="text-sm font-bold tl-wc-ink leading-snug">
                        راهنمای انتخاب بهترین تلویزیون برای تابلو طلافروشی
                    </h3>
                    <p class="text-xs tl-wc-secondary leading-relaxed line-clamp-2">
                        مقایسه تلویزیون‌های سامسونگ، ال‌جی و اسنوا از نظر طول عمر پنل و وضوح در نور ویترین.
                    </p>
                </a>

                <a href="{{ route('public.guides.show', 'gold-tax-regulations') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-4 p-5 space-y-3 block">
                    <div class="w-9 h-9 rounded-lg tl-wc-card-subtle tl-wc-gold flex items-center justify-center">
                        @include('partials.ui-icon', ['name' => 'book', 'class' => 'w-4 h-4'])
                    </div>
                    <h3 class="text-sm font-bold tl-wc-ink leading-snug">
                        قانون جدید مالیات طلا و اجرت در سامانه مودیان
                    </h3>
                    <p class="text-xs tl-wc-secondary leading-relaxed line-clamp-2">
                        بررسی تکالیف مالیاتی طلافروشان، معافیت اصل طلا و محاسبه مالیات روی اجرت و سود.
                    </p>
                </a>
            </div>
        </section>

        {{-- اسکریپت سبک ES5 برای افکت 3D Tilt ملایم (فقط دسکتاپ با موس دقیق) --}}
        <script>
            (function () {
                var canHover = false;
                var reduceMotion = false;
                try {
                    canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
                    reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                } catch (e) {}
                var isTv = /SmartTV|SMART-TV|Tizen|Web0S|webOS|NetCast|Android TV|S905|rk3[0-9]{3}|Allwinner/i.test(navigator.userAgent || '');
                if (!canHover || reduceMotion || isTv) return;

                var cards = document.querySelectorAll('[data-tl-tilt]');
                var maxDeg = 4.2;

                for (var i = 0; i < cards.length; i++) {
                    (function (card) {
                        var rect = null;
                        var raf = 0;
                        var nextRx = 0, nextRy = 0, gx = 50, gy = 50;

                        function flush() {
                            raf = 0;
                            card.style.setProperty('--tilt-gx', gx.toFixed(1) + '%');
                            card.style.setProperty('--tilt-gy', gy.toFixed(1) + '%');
                            card.style.transform = 'perspective(920px) rotateX(' + nextRx.toFixed(2) + 'deg) rotateY(' + nextRy.toFixed(2) + 'deg) translateY(-2px)';
                        }

                        card.addEventListener('pointerenter', function () {
                            rect = card.getBoundingClientRect();
                            card.style.transitionDelay = '0ms';
                            card.classList.add('is-tilting');
                        });

                        card.addEventListener('pointermove', function (ev) {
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

                        card.addEventListener('pointerleave', function () {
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
            })();
        </script>
    </div>

    {{-- اسکریپت ES5 کد اتصال صفحه اصلی: فقط در نمایشگرهای بزرگ (>= 1024px) فعال می‌شود تا موبایل درخواست اضافه ندهد --}}
    <script>
        (function () {
            var widgetEl = document.getElementById('homeTvCodeWidget');
            var codeEl = document.getElementById('homeTvActivationCode');
            var hintEl = document.getElementById('homeTvCodeHint');
            var refreshBtn = document.getElementById('homeTvRefreshBtn');
            if (!widgetEl || !codeEl) return;

            var initialized = false;
            var sessionCode = '';
            var pollTimer = null;
            var pollCount = 0;
            var isChecking = false;
            var isPairedDone = false;
            var regXhr = null;
            var checkXhr = null;
            var reqSeq = 0;

            function formatCode(c) {
                var clean = String(c || '').replace(/\s+/g, '');
                if (clean.length === 6) {
                    return clean.substring(0, 3) + ' ' + clean.substring(3, 6);
                }
                return clean || '--- ---';
            }

            function stopPoll() {
                if (pollTimer) {
                    clearInterval(pollTimer);
                    pollTimer = null;
                }
            }

            function checkHomeTvPairing() {
                if (isPairedDone || !sessionCode || isChecking) return;
                if (document.visibilityState && document.visibilityState === 'hidden') return;

                pollCount += 1;
                if (pollCount > 225) {
                    stopPoll();
                    if (hintEl) {
                        hintEl.innerHTML = 'برای دریافت کد جدید، دکمه بازخوانی کنار کد را بزنید.';
                    }
                    return;
                }

                isChecking = true;
                try {
                    checkXhr = new XMLHttpRequest();
                    checkXhr.open('GET', '/api/tv/check/' + encodeURIComponent(sessionCode) + '?_t=' + new Date().getTime(), true);
                    checkXhr.timeout = 8000;
                    checkXhr.setRequestHeader('Accept', 'application/json');
                    checkXhr.onreadystatechange = function () {
                        if (checkXhr.readyState !== 4) return;
                        isChecking = false;
                        if (checkXhr.status < 200 || checkXhr.status >= 300) return;

                        var data = null;
                        try { data = JSON.parse(checkXhr.responseText); } catch (e) { data = null; }
                        if (data && data.paired && data.username && (data.display_token || data.token)) {
                            isPairedDone = true;
                            stopPoll();

                            var finalDisplayToken = data.display_token || data.token;
                            var finalDeviceToken = data.device_token || data.token || '';
                            try {
                                localStorage.setItem('display_username', data.username);
                                localStorage.setItem('display_token', finalDisplayToken);
                                if (finalDeviceToken) {
                                    localStorage.setItem('tv_device_token', finalDeviceToken);
                                    localStorage.setItem('tv_device_username', data.username);
                                }
                                sessionStorage.removeItem('skip_redirect');
                            } catch (e2) {}

                            document.cookie = 'display_token=' + encodeURIComponent(finalDisplayToken) + '; path=/; max-age=31536000';
                            if (hintEl) {
                                hintEl.innerHTML = 'متصل شد! در حال باز کردن تابلوی زنده گالری...';
                            }
                            window.location.replace('/' + encodeURIComponent(data.username) + '?key=' + encodeURIComponent(finalDisplayToken) + '&tv=1&paired=1');
                        }
                    };
                    checkXhr.ontimeout = function () { isChecking = false; };
                    checkXhr.onerror = function () { isChecking = false; };
                    checkXhr.send();
                } catch (err) {
                    isChecking = false;
                }
            }

            function registerHomeTvSession() {
                if (isPairedDone) return;
                reqSeq += 1;
                var mySeq = reqSeq;

                stopPoll();
                pollCount = 0;
                isChecking = false;

                if (regXhr && regXhr.readyState !== 4) {
                    try { regXhr.abort(); } catch (e) {}
                }
                if (checkXhr && checkXhr.readyState !== 4) {
                    try { checkXhr.abort(); } catch (e2) {}
                }

                codeEl.innerHTML = '--- ---';
                if (hintEl) {
                    hintEl.innerHTML = 'این کد ۶ رقمی را در پنل گوشی وارد کنید تا همین صفحه به تابلوی گالری شما تبدیل شود.';
                }

                try {
                    regXhr = new XMLHttpRequest();
                    regXhr.open('POST', '/api/tv/register-session?_t=' + new Date().getTime(), true);
                    regXhr.timeout = 10000;
                    regXhr.setRequestHeader('Content-Type', 'application/json');
                    regXhr.setRequestHeader('Accept', 'application/json');
                    regXhr.onreadystatechange = function () {
                        if (regXhr.readyState !== 4 || mySeq !== reqSeq) return;
                        if (regXhr.status < 200 || regXhr.status >= 300) {
                            if (hintEl) hintEl.innerHTML = 'دریافت کد با خطا مواجه شد. دکمه بازخوانی را بزنید یا صفحه /tv را باز کنید.';
                            return;
                        }
                        var res = null;
                        try { res = JSON.parse(regXhr.responseText); } catch (e3) { res = null; }
                        if (!res || !res.success || !res.activation_code || !res.session_code) return;

                        sessionCode = String(res.session_code);
                        codeEl.innerHTML = formatCode(res.activation_code);
                        pollTimer = setInterval(checkHomeTvPairing, 4000);
                    };
                    regXhr.ontimeout = function () {
                        if (mySeq === reqSeq && hintEl) {
                            hintEl.innerHTML = 'پاسخی از سرور دریافت نشد. دکمه بازخوانی را بزنید.';
                        }
                    };
                    regXhr.send('{}');
                } catch (err) {}
            }

            function maybeStartWidget() {
                if (initialized) return;
                var vw = window.innerWidth || document.documentElement.clientWidth || 0;
                if (vw < 1024) return;

                try {
                    var u = localStorage.getItem('display_username');
                    var k = localStorage.getItem('display_token');
                    if (u && k) {
                        widgetEl.style.display = 'none';
                        initialized = true;
                        return;
                    }
                } catch (e) {}

                initialized = true;
                if (refreshBtn) {
                    refreshBtn.onclick = function () {
                        registerHomeTvSession();
                    };
                }
                registerHomeTvSession();
            }

            maybeStartWidget();
            if (!initialized && window.addEventListener) {
                window.addEventListener('resize', maybeStartWidget);
            }
        })();
    </script>
@endsection
