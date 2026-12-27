@extends('layouts.public')

@section('title', 'طلالایو (طلا لایو) | سامانه ابری مدیریت تابلو و نرخ لحظه‌ای طلافروشی')
@section('meta_description', 'سامانه هوشمند و ابری طلا لایو (طلالایو): نمایش آنلاین نرخ لحظه‌ای طلا، سکه و ارز روی تلویزیون مغازه بدون مینی‌کیس در کمتر از ۳ دقیقه با تست رایگان ۱۴ روزه.')
@section('canonical', 'https://talalive.ir/')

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
                        '<div id="paired-quick-bar" class="relative z-40 bg-stone-100 dark:bg-stone-900 border-b border-amber-500/30 text-stone-900 dark:text-stone-100 px-4 py-2.5 transition-colors" dir="rtl">' +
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
        {{-- بخش ۱: هیرو نامتقارن با الگوی روشن Wealthcore و دو کارت داده واقعی --}}
        <section class="px-4 sm:px-6 lg:px-8 pt-6 pb-12 sm:pt-10 sm:pb-16 lg:pt-12 lg:pb-20">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-stretch">

                    {{-- ستون راست: تیتر، ارزش پیشنهادی و ثبت‌نام سریع --}}
                    <div class="lg:col-span-7 flex flex-col justify-between gap-10 py-2 lg:py-8">
                        <div class="space-y-6 my-auto text-right">
                            <h1 class="text-3xl sm:text-4xl lg:text-[3.15rem] font-bold tl-wc-ink leading-[1.24] tracking-tight">
                                <span class="block text-sm sm:text-base font-semibold tl-wc-gold mb-3 tracking-normal">
                                    طلالایو (طلا لایو)
                                </span>
                                مدیریت ابری تابلو و نرخ لحظه‌ای روی تلویزیون مغازه طلافروشی
                            </h1>

                            <p class="tl-wc-secondary text-sm sm:text-base lg:text-[1.0625rem] leading-[1.85] max-w-xl">
                                جایگزین تابلوهای قدیمی LED بدون نیاز به مینی‌کیس، کامپیوتر یا کابل‌کشی. نرخ لحظه‌ای طلا، سکه و ویترین جواهرات گالری شما مستقیماً در مرورگر تلویزیون نمایش داده می‌شود.
                            </p>

                            <form action="{{ route('admin.register') }}" method="GET" class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 max-w-lg">
                                <div class="flex-1" dir="ltr">
                                    <label for="heroPhoneInput" class="sr-only">شماره موبایل طلافروش</label>
                                    <input id="heroPhoneInput" type="tel" name="phone" maxlength="11" inputmode="numeric" placeholder="09xxxxxxxxx" required
                                           class="w-full min-h-12 tl-wc-input px-4 py-2.5 text-base text-center font-bold tracking-wider tabular-nums">
                                </div>
                                <button type="submit"
                                        class="min-h-12 px-6 py-2.5 tl-wc-btn-primary text-sm font-bold inline-flex items-center justify-center gap-2 cursor-pointer shrink-0">
                                    <span>شروع تست رایگان ۱۴ روزه</span>
                                    @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-4 h-4'])
                                </button>
                            </form>

                            <div class="flex flex-wrap items-center gap-3 pt-1">
                                <a href="{{ url('/demo') }}"
                                   class="min-h-11 px-5 py-2.5 tl-wc-btn-ghost text-xs sm:text-sm font-semibold inline-flex items-center gap-2">
                                    <span>مشاهده دموی زنده</span>
                                </a>
                                <a href="{{ route('display.tv') }}"
                                   class="min-h-11 px-5 py-2.5 tl-wc-btn-ghost text-xs sm:text-sm font-semibold inline-flex items-center gap-2">
                                    @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-4 h-4 tl-wc-gold'])
                                    <span>راه‌اندازی روی تلویزیون (/tv)</span>
                                </a>
                            </div>

                            <p class="text-xs tl-wc-muted pt-1">
                                بدون نیاز به کارت بانکی · نصب در کمتر از ۳ دقیقه · ادامه نمایش در قطعی موقت اینترنت
                            </p>
                        </div>

                        <div class="pt-6 tl-wc-border-t flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                            <div class="space-y-1.5">
                                <div class="tl-wc-muted font-medium">سازگار با تلویزیون‌های هوشمند و اندروید باکس</div>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-semibold tl-wc-secondary">
                                    <span>Samsung Tizen</span>
                                    <span>LG webOS</span>
                                    <span>Android TV</span>
                                    <span>اسنوا</span>
                                    <span>دوو</span>
                                    <span>شیائومی</span>
                                </div>
                            </div>
                            <a href="#enamad-seal" class="min-h-11 inline-flex items-center gap-1.5 font-semibold tl-wc-secondary hover:opacity-80 transition-opacity shrink-0">
                                @include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])
                                <span>دارای اینماد و درگاه زیبال</span>
                            </a>
                        </div>
                    </div>

                    {{-- ستون چپ: پنل متالیک روشن با دو کارت شیشه‌ای متصل به نرخ واقعی --}}
                    <div class="lg:col-span-5 flex flex-col">
                        @php
                            $hasReal = !empty($hasRealRates);
                            $g18 = (float) ($rates['gold18'] ?? 0);
                            $coinEmami = (float) ($rates['coin_emami'] ?? 0);
                            $mesghalVal = (float) ($rates['mesghal'] ?? 0);
                            $onsVal = (float) ($rates['ons'] ?? 0);
                            $usdtVal = (float) ($rates['usdt'] ?? 0);
                            $sp = $goldSparkline ?? ['available' => false, 'hasDelta' => false];
                            $spDir = $sp['deltaDir'] ?? 'flat';
                            $spClass = $spDir === 'up' ? 'is-up' : ($spDir === 'down' ? 'is-down' : '');
                            $spColorClass = $spDir === 'up' ? 'tl-wc-emerald' : ($spDir === 'down' ? 'tl-wc-rose' : 'tl-wc-muted');
                            $spStopStyle = $spDir === 'up'
                                ? 'stop-color: var(--wc-emerald);'
                                : ($spDir === 'down' ? 'stop-color: var(--wc-rose);' : 'stop-color: var(--wc-ink);');
                            $timeBadge = (!empty($apiTime) && $apiTime !== '---')
                                ? 'ساعت ' . $apiTime
                                : ($hasReal && !empty($lastUpdated) ? $lastUpdated : 'در حال دریافت');
                        @endphp

                        <div class="tl-wc-panel p-4 sm:p-7 flex flex-col justify-between gap-6 flex-1 min-h-[420px] lg:min-h-[540px]">
                            <div class="relative z-10 flex flex-col gap-4 my-auto">
                                {{-- کارت اول: نرخ‌های مرجع تابلوی زنده --}}
                                <div class="tl-wc-glass-card p-4 sm:p-5 space-y-4">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="font-semibold tl-wc-secondary">نرخ‌های مرجع تابلو</span>
                                        <span class="tl-wc-muted tabular-nums">{{ $timeBadge }}</span>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 sm:gap-4 items-start">
                                        <div class="space-y-1 text-right min-w-0">
                                            <div class="text-xs tl-wc-muted">سکه امامی</div>
                                            <div class="text-base sm:text-xl font-bold tl-wc-ink tabular-nums tracking-tight whitespace-nowrap" dir="ltr">
                                                {{ $coinEmami > 0 ? number_format($coinEmami) : '---' }}
                                            </div>
                                            <div class="text-[11px] tl-wc-muted">تومان</div>
                                        </div>
                                        <div class="space-y-1 text-right pr-3 sm:pr-4 min-w-0" style="border-right: 1px solid var(--wc-border);">
                                            <div class="text-xs tl-wc-muted">مظنه آبشده</div>
                                            <div class="text-base sm:text-xl font-bold tl-wc-ink tabular-nums tracking-tight whitespace-nowrap" dir="ltr">
                                                {{ $mesghalVal > 0 ? number_format($mesghalVal) : '---' }}
                                            </div>
                                            <div class="text-[11px] tl-wc-muted">تومان</div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 pt-3 tl-wc-border-t text-xs">
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 sm:gap-2 min-w-0">
                                            <span class="tl-wc-muted">انس جهانی</span>
                                            <span class="font-semibold tl-wc-ink tabular-nums whitespace-nowrap" dir="ltr">{{ $onsVal > 0 ? '$ ' . number_format($onsVal, 1) : '---' }}</span>
                                        </div>
                                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 sm:gap-2 pr-3 min-w-0" style="border-right: 1px solid var(--wc-border);">
                                            <span class="tl-wc-muted">تتر</span>
                                            <span class="font-semibold tl-wc-ink tabular-nums whitespace-nowrap" dir="ltr">{{ $usdtVal > 0 ? number_format($usdtVal) : '---' }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- کارت دوم: قیمت طلای ۱۸ عیار به همراه اسپارک‌لاین واقعی --}}
                                <div class="tl-wc-glass-card p-4 sm:p-5 space-y-3">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="font-semibold tl-wc-secondary">طلای ۱۸ عیار (هر گرم)</span>
                                        @if(!empty($sp['available']) && !empty($sp['hasDelta']))
                                            <span class="inline-flex items-center gap-1 font-bold tabular-nums {{ $spColorClass }}" dir="ltr">
                                                <span>{{ $spDir === 'up' ? '▲' : ($spDir === 'down' ? '▼' : '·') }}</span>
                                                <span>{{ number_format(abs((float) $sp['deltaPercent']), 2) }}%</span>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex items-baseline justify-between gap-3">
                                        <div class="text-2xl sm:text-[1.95rem] font-bold tl-wc-ink tabular-nums tracking-tight" dir="ltr">
                                            {{ $g18 > 0 ? number_format($g18) : '---' }}
                                        </div>
                                        <span class="text-xs font-medium tl-wc-muted shrink-0">
                                            @if(!empty($sp['available']) && !empty($sp['periodLabel']))
                                                تومان · {{ $sp['periodLabel'] }}
                                            @else
                                                تومان
                                            @endif
                                        </span>
                                    </div>

                                    @if(!empty($sp['available']) && !empty($sp['linePath']))
                                        <div class="pt-1">
                                            <svg viewBox="0 0 320 76" class="w-full aspect-[320/76] overflow-visible" role="img" aria-label="نمودار روند واقعی طلای ۱۸ عیار در {{ $sp['periodLabel'] }}">
                                                <defs>
                                                    <linearGradient id="wcSparkGrad" x1="0" y1="0" x2="0" y2="1">
                                                        <stop offset="0%" style="{{ $spStopStyle }} stop-opacity: 0.22;" />
                                                        <stop offset="100%" style="{{ $spStopStyle }} stop-opacity: 0;" />
                                                    </linearGradient>
                                                </defs>
                                                <path d="{{ $sp['areaPath'] }}" fill="url(#wcSparkGrad)" />
                                                <path d="{{ $sp['linePath'] }}" class="tl-wc-spark-line {{ $spClass }}" />
                                                <circle cx="{{ $sp['lastX'] }}" cy="{{ $sp['lastY'] }}" r="3.2" class="tl-wc-spark-dot {{ $spClass }}" />
                                            </svg>
                                        </div>
                                    @else
                                        <p class="text-[11px] tl-wc-muted pt-1 leading-relaxed">
                                            نمودار کوتاه‌مدت همگام با ثبت نقاط نرخ واقعی روی تابلو نمایش داده می‌شود.
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="relative z-10 text-center space-y-1 pt-2">
                                <div class="text-sm font-bold tl-wc-panel-caption">پایش زنده نرخ‌های بازار</div>
                                <p class="text-xs tl-wc-panel-caption-sub">نمایش خودکار روی تلویزیون مغازه با امکان تنظیم سود و ویترین اختصاصی</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ویجت کد اتصال تلویزیون (فقط نمایشگرهای بزرگ دسکتاپ/تلویزیون) --}}
                <div id="homeTvCodeWidget" class="hidden lg:flex items-center justify-between gap-6 mt-8 px-6 py-4 tl-wc-card">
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
        <section class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 tl-wc-border-y tl-reveal">
            <div class="max-w-7xl mx-auto space-y-10">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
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
                    <a href="{{ route('public.guides.show', 'samsung-tizen-gold-board') }}" class="tl-wc-card-link p-5 flex flex-col justify-between gap-4 group">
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

                    <a href="{{ route('public.guides.show', 'lg-webos-gold-board') }}" class="tl-wc-card-link p-5 flex flex-col justify-between gap-4 group">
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

                    <a href="{{ route('public.android-tv-gold-board') }}" class="tl-wc-card-link p-5 flex flex-col justify-between gap-4 group">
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

                    <a href="{{ route('public.tv-setup-guide') }}" class="tl-wc-card-link p-5 flex flex-col justify-between gap-4 group">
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
        <section id="features" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 tl-reveal">
            <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
                <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-32">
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
                    <div class="tl-wc-card p-6 space-y-3">
                        <div class="w-10 h-10 rounded-lg tl-wc-card-subtle flex items-center justify-center tl-wc-gold">
                            @include('partials.ui-icon', ['name' => 'bolt', 'class' => 'w-5 h-5'])
                        </div>
                        <h3 class="text-base font-bold tl-wc-ink">اتصال فوری بدون کیس و سیم‌کشی</h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            دیگر نیازی به خرید مینی‌کیس، فن‌های پرسروصدا یا کابل‌کشی پشت دکور نیست. مرورگر تلویزیون هوشمند مغازه به تنهایی کافی است.
                        </p>
                    </div>

                    <div class="tl-wc-card p-6 space-y-3">
                        <div class="w-10 h-10 rounded-lg tl-wc-card-subtle flex items-center justify-center tl-wc-emerald">
                            @include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-5 h-5'])
                        </div>
                        <h3 class="text-base font-bold tl-wc-ink">فناوری ضد قطعی اینترنت (آفلاین)</h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            در صورت قطعی مقطعی اینترنت، صفحه متوقف نمی‌شود؛ آخرین نرخ معتبر با ساعت بروزرسانی همراه ویترین محصولات به نمایش ادامه می‌دهد.
                        </p>
                    </div>

                    <div class="tl-wc-card p-6 space-y-3">
                        <div class="w-10 h-10 rounded-lg tl-wc-card-subtle flex items-center justify-center tl-wc-gold">
                            @include('partials.ui-icon', ['name' => 'sliders', 'class' => 'w-5 h-5'])
                        </div>
                        <h3 class="text-base font-bold tl-wc-ink">فرمول‌ساز سود و اجرت شخصی</h3>
                        <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed">
                            از پنل موبایل، درصد سود فروش، حاشیه خرید، مالیات و نرخ‌های اختصاصی هر گرم طلا یا سکه را مطابق سیاست مالی گالری تنظیم کنید.
                        </p>
                    </div>

                    <div class="tl-wc-card p-6 space-y-3">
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
        <section id="pricing" x-data="{ mobilePlan: '12m' }" class="py-16 sm:py-24 px-4 sm:px-6 lg:px-8 tl-reveal">
            <div class="max-w-6xl mx-auto space-y-12">
                <div class="text-center space-y-3 max-w-2xl mx-auto">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tl-wc-ink tracking-tight">
                        پلن‌های اشتراک طلالایو
                    </h2>
                    <p class="tl-wc-secondary text-sm leading-relaxed px-2">
                        پرداخت آنلاین از طریق درگاه زیبال با فعال‌سازی خودکار. همه گالری‌ها از <strong class="tl-wc-ink font-bold">۱۴ روز تست رایگان</strong> بدون پیش‌پرداخت برخوردارند.
                    </p>
                </div>

                {{-- نمای موبایل --}}
                <div class="md:hidden space-y-5">
                    <div class="tl-wc-seg-track flex items-center justify-between gap-1 max-w-md mx-auto select-none">
                        <button type="button" @click="mobilePlan = '1m'"
                                class="flex-1 min-h-11 py-2 px-1 text-xs font-semibold transition-colors text-center cursor-pointer"
                                :class="mobilePlan === '1m' ? 'tl-wc-seg-active font-bold' : 'tl-wc-secondary'">۱ ماهه</button>
                        <button type="button" @click="mobilePlan = '3m'"
                                class="flex-1 min-h-11 py-2 px-1 text-xs font-semibold transition-colors text-center cursor-pointer"
                                :class="mobilePlan === '3m' ? 'tl-wc-seg-active font-bold' : 'tl-wc-secondary'">۳ ماهه</button>
                        <button type="button" @click="mobilePlan = '6m'"
                                class="flex-1 min-h-11 py-2 px-1 text-xs font-semibold transition-colors text-center cursor-pointer"
                                :class="mobilePlan === '6m' ? 'tl-wc-seg-active font-bold' : 'tl-wc-secondary'">۶ ماهه</button>
                        <button type="button" @click="mobilePlan = '12m'"
                                class="flex-1 min-h-11 py-2 px-1 text-xs font-bold transition-colors text-center cursor-pointer"
                                :class="mobilePlan === '12m' ? 'tl-wc-seg-active' : 'tl-wc-gold'">۱ ساله</button>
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
                    <div class="tl-wc-card p-6 flex flex-col justify-between gap-8">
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

                    <div class="tl-wc-card p-6 flex flex-col justify-between gap-8">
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

                    <div class="tl-wc-card p-6 flex flex-col justify-between gap-8">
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

                    <div class="tl-wc-card-featured p-6 flex flex-col justify-between gap-8">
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

        {{-- بخش ۷: سوالات متداول --}}
        <section id="faq" class="py-16 sm:py-20 px-4 sm:px-6 lg:px-8 tl-wc-border-t tl-reveal">
            <div class="max-w-4xl mx-auto space-y-8">
                <div class="space-y-2">
                    <h2 class="text-2xl sm:text-3xl font-bold tl-wc-ink tracking-tight">
                        سوالات متداول طلافروشان
                    </h2>
                    <p class="text-sm tl-wc-secondary">پاسخ کوتاه و روشن به پرسش‌های رایج پیش از راه‌اندازی.</p>
                </div>

                <div class="tl-wc-card tl-wc-divide-y overflow-hidden">
                    <details class="group p-5 sm:p-6">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer font-bold text-sm tl-wc-ink list-none">
                            <span>سامانه طلا لایو (طلالایو) چیست و چه کاربردی برای مغازه طلافروشی دارد؟</span>
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5 tl-wc-muted transition-transform duration-150 group-open:rotate-180 shrink-0'])
                        </summary>
                        <p class="mt-3 text-xs sm:text-sm tl-wc-secondary leading-relaxed pt-3 tl-wc-border-t">
                            سامانه طلا لایو (طلالایو - TalaLive) پلتفرم ابری هوشمند مدیریت و نمایش آنلاین نرخ لحظه‌ای طلا، سکه و ارز ویژه تلویزیون‌های مغازه طلافروشی است که بدون نیاز به خرید مینی‌کیس، کامپیوتر یا دانگل واسط، تابلوی نرخ رسمی، فرمول‌ساز سود قانونی و ویترین دیجیتال گالری را فعال می‌کند.
                        </p>
                    </details>

                    <details class="group p-5 sm:p-6">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer font-bold text-sm tl-wc-ink list-none">
                            <span>آیا برای راه‌اندازی تابلوی طلالایو نیاز به خرید کامپیوتر یا دستگاه جداگانه در مغازه هست؟</span>
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5 tl-wc-muted transition-transform duration-150 group-open:rotate-180 shrink-0'])
                        </summary>
                        <p class="mt-3 text-xs sm:text-sm tl-wc-secondary leading-relaxed pt-3 tl-wc-border-t">
                            خیر، هیچ نیازی به خرید مینی‌کیس، کامپیوتر یا دانگل اضافه نیست. شما می‌توانید تنها با استفاده از مرورگر وب داخلی هر نوع تلویزیون هوشمند (سامسونگ، ال‌جی، سونی، اسنوا، دوو یا اندروید تی‌وی) و اسکن یکبار QR کد، تابلوی اختصاصی طلافروشی خود را بدون سیم‌کشی راه‌اندازی کنید.
                        </p>
                    </details>

                    <details class="group p-5 sm:p-6">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer font-bold text-sm tl-wc-ink list-none">
                            <span>نرخ‌های طلا، سکه و ارز از چه مراجعی بروزرسانی می‌شوند؟</span>
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5 tl-wc-muted transition-transform duration-150 group-open:rotate-180 shrink-0'])
                        </summary>
                        <p class="mt-3 text-xs sm:text-sm tl-wc-secondary leading-relaxed pt-3 tl-wc-border-t">
                            نرخ‌ها به صورت خودکار و لحظه‌ای از مراجع معتبر و منتخب بازار طلا و جواهر کشور، اتحادیه‌های طلا و سکه و مراجع رسمی انس جهانی دریافت می‌شوند و به صورت بلادرنگ روی تابلوی شما آپدیت می‌گردند.
                        </p>
                    </details>

                    <details class="group p-5 sm:p-6">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer font-bold text-sm tl-wc-ink list-none">
                            <span>در صورت قطعی موقت اینترنت در طلافروشی چه اتفاقی می‌افتد؟</span>
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5 tl-wc-muted transition-transform duration-150 group-open:rotate-180 shrink-0'])
                        </summary>
                        <p class="mt-3 text-xs sm:text-sm tl-wc-secondary leading-relaxed pt-3 tl-wc-border-t">
                            طلالایو مجهز به فناوری کش هوشمند آفلاین است. در صورت قطعی اینترنت، تابلوی شما هرگز متوقف نمی‌شود؛ بلکه آخرین نرخ‌های دریافتی معتبر را با برچسب ساعت آخرین بروزرسانی همراه با ویترین محصولات به نمایش مداوم ادامه می‌دهد.
                        </p>
                    </details>

                    <details class="group p-5 sm:p-6">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer font-bold text-sm tl-wc-ink list-none">
                            <span>چگونه می‌توان فرمول سود، اجرت یا مظنه را برای طلافروشی شخصی‌سازی کرد؟</span>
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5 tl-wc-muted transition-transform duration-150 group-open:rotate-180 shrink-0'])
                        </summary>
                        <p class="mt-3 text-xs sm:text-sm tl-wc-secondary leading-relaxed pt-3 tl-wc-border-t">
                            از طریق پنل مدیریت موبایل یا کامپیوتر، بخش فرمول‌ساز هوشمند در اختیارتان قرار دارد که می‌توانید درصد سود فروش، حاشیه خرید، مالیات و تخفیف‌ها را به ازای هر گرم یا نوع سکه اختصاصی‌سازی کنید تا نرخ‌ها مطابق با سیاست مالی گالری شما محاسبه و نمایش یابند.
                        </p>
                    </details>

                    <details class="group p-5 sm:p-6">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer font-bold text-sm tl-wc-ink list-none">
                            <span>آیا اتصال تلویزیون پس از هر بار خاموش و روشن شدن مغازه قطع می‌شود؟</span>
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5 tl-wc-muted transition-transform duration-150 group-open:rotate-180 shrink-0'])
                        </summary>
                        <p class="mt-3 text-xs sm:text-sm tl-wc-secondary leading-relaxed pt-3 tl-wc-border-t">
                            خیر، اطلاعات اتصال تلویزیون شما در حافظه پایدار مرورگر تلویزیون به صورت خودکار ذخیره می‌شود و با روشن شدن تلویزیون، صفحه بدون نیاز به اسکن مجدد فوراً باز شده و به تابلوی زنده شما متصل می‌گردد.
                        </p>
                    </details>
                </div>
            </div>
        </section>

        {{-- بخش ۸: پایگاه دانش و راهنماهای تخصصی --}}
        <section class="py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto tl-reveal">
            <div class="flex items-end justify-between flex-wrap gap-4 mb-8">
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
                <a href="{{ route('public.guides.show', 'gold-price-formula-18k') }}" class="tl-wc-card-link p-5 space-y-3 block">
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

                <a href="{{ route('public.guides.show', 'how-to-calculate-coin-bubble') }}" class="tl-wc-card-link p-5 space-y-3 block">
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

                <a href="{{ route('public.guides.show', 'best-tv-for-jewelry-shop') }}" class="tl-wc-card-link p-5 space-y-3 block">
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

                <a href="{{ route('public.guides.show', 'gold-tax-regulations') }}" class="tl-wc-card-link p-5 space-y-3 block">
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
