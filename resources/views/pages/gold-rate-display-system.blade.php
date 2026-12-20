@extends('layouts.public')

@php
    $seo = config('seo.pages.gold-rate-display-system');
@endphp

@section('title', $seo['title'] ?? 'سیستم و دستگاه اعلام نرخ طلا و ارز (جایگزین ابری) | طلالایو')
@section('meta_description', $seo['desc'] ?? 'راهنمای انتخاب سیستم اعلام نرخ طلا، مانیتور و نمایشگر قیمت طلا برای طلافروشی: جایگزین ابری دستگاه‌های سخت‌افزاری با نمایش زنده نرخ و ویترین روی تلویزیون مغازه.')
@section('canonical', 'https://talalive.ir/gold-rate-display-system')

@section('schema')
    @include('partials.schema-service', [
        'name' => 'سیستم ابری اعلام نرخ طلا و ارز طلالایو',
        'serviceType' => 'سیستم اعلام نرخ طلا، مانیتور و نمایشگر قیمت لحظه‌ای برای طلافروشی',
        'description' => 'راهکار نرم‌افزاری و ابری جایگزین دستگاه اعلام نرخ طلا و تابلوهای سخت‌افزاری؛ نمایش زنده نرخ طلا، سکه، آبشده و ارز روی تلویزیون هوشمند مغازه بدون نیاز به خرید باکس اختصاصی.',
        'url' => 'https://talalive.ir/gold-rate-display-system',
    ])

    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "سیستم اعلام نرخ طلا ابری چه فرقی با دستگاه اعلام نرخ سخت‌افزاری دارد؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "در دستگاه‌های سخت‌افزاری تک‌منظوره، باید یک جعبه الکترونیکی یا برد جداگانه خریداری و با کابل به نمایشگر متصل کنید و در صورت خرابی، منتظر تعمیر یا تعویض قطعه بمانید. در سیستم ابری طلالایو، همان تلویزیون هوشمند مغازه بدون خرید دستگاه اختصاصی به مانیتور اعلام نرخ تبدیل می‌شود و تمام به‌روزرسانی‌ها از طریق اینترنت و پنل موبایل انجام می‌گیرد."
          }
        },
        {
          "@@type": "Question",
          "name": "آیا مانیتور اعلام نرخ طلا برای نمایش نرخ‌های مختلف شهر و فرمول شخصی طلافروش مناسب است؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "بله. در پنل مدیریت طلالایو می‌توانید فرمول خرید و فروش طلای ۱۸ عیار، درصد سود، حاشیه مظنه و ترتیب نمایش هر کاشی قیمت را دقیقاً مطابق رویه واحد صنفی خود تنظیم و به‌صورت لحظه‌ای روی تلویزیون اعمال کنید."
          }
        },
        {
          "@@type": "Question",
          "name": "در صورت استفاده از نمایشگر قیمت طلا روی تلویزیون معمولی (غیرهوشمند) چه نیازی داریم؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "اگر تلویزیون مغازه مرورگر داخلی ندارد یا مدل قدیمی است، تنها با یک اندروید باکس ساده و نصب اپلیکیشن سبک طلالایو (دارای نسخه سازگار با اندروید ۵ به بالا) می‌توانید نمایشگر قیمت را راه‌اندازی کنید."
          }
        },
        {
          "@@type": "Question",
          "name": "آیا نمایشگر قیمت طلا هنگام قطع شدن اینترنت مغازه خاموش می‌شود؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "خیر. سامانه مجهز به کش آفلاین هوشمند است و در صورت قطعی موقت اینترنت، آخرین نرخ‌های معتبر همراه با برچسب زمان ثبت روی صفحه باقی می‌مانند و به محض اتصال مجدد، نرخ‌ها خودکار همگام می‌شوند."
          }
        },
        {
          "@@type": "Question",
          "name": "چه اقلامی در سیستم اعلام نرخ طلا و ارز طلالایو نمایش داده می‌شوند؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "طلای ۱۸ عیار، گرم خرید ۱۸ عیار، طلای ۲۴ عیار، آبشده (مظنه مثقال ۱۷)، سکه امامی، بهار آزادی، نیم سکه، ربع سکه، سکه گرمی، انس جهانی طلا و نقره، مظنه جهانی، تتر، نفت برنت و بیت‌کوین به همراه اسلایدشوی عکس محصولات ویترین."
          }
        },
        {
          "@@type": "Question",
          "name": "آیا می‌توان بدون هزینه اولیه سیستم اعلام نرخ را امتحان کرد؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "بله. پس از ثبت‌نام با شماره موبایل، دوره آزمایشی ۱۴ روزه کاملاً رایگان بدون نیاز به کارت بانکی فعال می‌شود تا عملکرد نمایشگر قیمت را مستقیماً روی تلویزیون مغازه بررسی کنید."
          }
        }
      ]
    }
    </script>
@endsection

@section('content')
<div class="py-12 sm:py-20 px-4 sm:px-6 lg:px-8 max-w-5xl mx-auto space-y-12">

    @include('partials.breadcrumb', [
        'items' => [
            ['title' => 'تابلوی هوشمند طلافروشی', 'url' => route('public.smart-gold-board')],
            ['title' => 'سیستم و دستگاه اعلام نرخ طلا', 'url' => ''],
        ]
    ])

    <header class="text-center py-6 sm:py-10 space-y-6">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-800 dark:text-amber-300 text-xs font-semibold">
            @include('partials.ui-icon', ['name' => 'monitor', 'class' => 'w-4 h-4 text-amber-600 dark:text-amber-400'])
            <span>جایگزین ابری دستگاه‌های سخت‌افزاری اعلام نرخ طلا و مسکوکات</span>
        </div>
        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black text-stone-900 dark:text-stone-100 leading-tight">
            سیستم اعلام نرخ طلا و ارز؛ بدون خرید دستگاه جداگانه
        </h1>
        <p class="text-base sm:text-lg text-stone-600 dark:text-stone-300 max-w-3xl mx-auto leading-relaxed">
            اگر به دنبال خرید <strong>دستگاه اعلام نرخ طلا</strong>، <strong>مانیتور اعلام نرخ طلا</strong> یا <strong>نمایشگر قیمت طلا</strong> برای داخل مغازه هستید، قبل از پرداخت هزینه‌های سنگین سخت‌افزار، نسخه ابری طلالایو را ببینید: همان تلویزیون مغازه بدون مینی‌کیس و کابل‌کشی اضافه، به تابلوی زنده نرخ و ویترین دیجیتال تبدیل می‌شود.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
            <a href="{{ route('admin.register') }}" class="min-h-11 px-8 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold text-sm shadow-sm transition-colors inline-flex items-center justify-center">
                شروع تست ۱۴ روزه رایگان
            </a>
            <a href="{{ route('public.demo') }}" class="min-h-11 px-6 py-3.5 rounded-xl bg-white dark:bg-stone-900 hover:bg-stone-50 dark:hover:bg-stone-800 text-stone-800 dark:text-stone-200 font-bold text-sm border border-stone-300 dark:border-stone-700 transition-colors shadow-sm inline-flex items-center justify-center">
                مشاهده دموی زنده نمایشگر
            </a>
        </div>
    </header>

    <article class="space-y-10 text-stone-700 dark:text-stone-300 leading-loose">

        {{-- بخش ۱: معرفی سیستم اعلام نرخ ابری --}}
        <section class="bg-white dark:bg-stone-900 p-6 sm:p-10 rounded-3xl border border-stone-200 dark:border-stone-800 space-y-4">
            <h2 class="text-xl sm:text-2xl font-black text-stone-900 dark:text-stone-100 flex items-center gap-3">
                <span class="w-2 h-7 bg-amber-500 rounded-full inline-block"></span>
                نمایشگر قیمت طلا روی تلویزیون چطور کار می‌کند؟
            </h2>
            <p class="text-sm sm:text-base">
                بسیاری از طلافروشان برای نمایش قیمت لحظه‌ای داخل مغازه یا پاساژ، به سراغ خرید تابلوهای LED پنج یا هفت ردیفه یا باکس‌های سخت‌افزاری تک‌منظوره می‌روند. اما در عمل، وقتی تلویزیون هوشمند در مغازه دارید، نیازی به سخت‌افزار واسط نیست.
            </p>
            <p class="text-sm sm:text-base">
                در سیستم ابری طلالایو، لینک اختصاصی تابلوی گالری شما روی مرورگر تلویزیون (یا اپلیکیشن اندروید تی‌وی) باز می‌شود و نرخ طلای ۱۸ عیار، گرم خرید، ۲۴ عیار، آبشده، انواع سکه، انس جهانی و تتر را به‌صورت خوانا، بدون قطعی و هماهنگ با تنظیمات اختصاصی شما نمایش می‌دهد.
            </p>
        </section>

        {{-- بخش ۲: مقایسه سه روش رایج اعلام نرخ (بدون نام بردن از هیچ برندی) --}}
        <section class="bg-white dark:bg-stone-900 p-6 sm:p-10 rounded-3xl border border-stone-200 dark:border-stone-800 space-y-6">
            <h2 class="text-xl sm:text-2xl font-black text-stone-900 dark:text-stone-100 flex items-center gap-3">
                <span class="w-2 h-7 bg-amber-500 rounded-full inline-block"></span>
                مقایسه ۳ روش راه‌اندازی مانیتور اعلام نرخ طلا
            </h2>
            <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-stone-800">
                <table class="w-full text-right text-xs sm:text-sm min-w-[600px]">
                    <thead class="bg-stone-100 dark:bg-stone-800 text-stone-900 dark:text-stone-100">
                        <tr>
                            <th class="p-4 font-bold">معیار مقایسه</th>
                            <th class="p-4 font-bold">تابلوی LED چند ردیفه</th>
                            <th class="p-4 font-bold">باکس سخت‌افزاری تک‌منظوره</th>
                            <th class="p-4 font-bold text-amber-700 dark:text-amber-400">سیستم ابری طلالایو</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        <tr>
                            <td class="p-4 font-bold text-stone-900 dark:text-stone-100">هزینه سخت‌افزار اولیه</td>
                            <td class="p-4">بالا (ساخت قاب و ماژول)</td>
                            <td class="p-4">متوسط تا بالا (خرید باکس)</td>
                            <td class="p-4 font-semibold text-emerald-700 dark:text-emerald-400">صفر با تلویزیون هوشمند موجود</td>
                        </tr>
                        <tr>
                            <td class="p-4 font-bold text-stone-900 dark:text-stone-100">فرمول خرید و فروش اختصاصی</td>
                            <td class="p-4">محدود یا تغییر دستی</td>
                            <td class="p-4">وابسته به نسخه نرم‌افزار</td>
                            <td class="p-4 font-semibold text-emerald-700 dark:text-emerald-400">تنظیم آنی از موبایل</td>
                        </tr>
                        <tr>
                            <td class="p-4 font-bold text-stone-900 dark:text-stone-100">ویترین عکس محصولات طلا</td>
                            <td class="p-4">ندارد</td>
                            <td class="p-4">در برخی مدل‌ها محدود</td>
                            <td class="p-4 font-semibold text-emerald-700 dark:text-emerald-400">اسلایدشوی تمام‌کیفیت کنار نرخ</td>
                        </tr>
                        <tr>
                            <td class="p-4 font-bold text-stone-900 dark:text-stone-100">استهلاک و تعمیر</td>
                            <td class="p-4">سوختن ماژول و پاور</td>
                            <td class="p-4">نیاز به ارسال برای سرویس</td>
                            <td class="p-4 font-semibold text-emerald-700 dark:text-emerald-400">آپدیت ابری بدون نیاز به سرویس حضوری</td>
                        </tr>
                        <tr>
                            <td class="p-4 font-bold text-stone-900 dark:text-stone-100">امکان تست قبل از پرداخت</td>
                            <td class="p-4">ندارد</td>
                            <td class="p-4">معمولاً ندارد</td>
                            <td class="p-4 font-semibold text-emerald-700 dark:text-emerald-400">۱۴ روز رایگان بدون کارت بانکی</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        {{-- بخش ۳: امکانات کلیدی سیستم --}}
        <section class="bg-white dark:bg-stone-900 p-6 sm:p-10 rounded-3xl border border-stone-200 dark:border-stone-800 space-y-6">
            <h2 class="text-xl sm:text-2xl font-black text-stone-900 dark:text-stone-100 flex items-center gap-3">
                <span class="w-2 h-7 bg-amber-500 rounded-full inline-block"></span>
                امکانات تخصصی یک نمایشگر قیمت طلا در طلالایو
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="p-5 rounded-2xl bg-stone-50 dark:bg-stone-800/50 border border-stone-200 dark:border-stone-700/60 space-y-1.5">
                    <h3 class="font-bold text-stone-900 dark:text-white">۱. مدیریت کامل از گوشی</h3>
                    <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                        انتخاب کاشی‌های قابل نمایش، جابه‌جایی ترتیب ردیف‌ها، تغییر تم روشن و تاریک و درج زیرنویس اطلاعیه بدون دست زدن به ریموت تلویزیون.
                    </p>
                </div>
                <div class="p-5 rounded-2xl bg-stone-50 dark:bg-stone-800/50 border border-stone-200 dark:border-stone-700/60 space-y-1.5">
                    <h3 class="font-bold text-stone-900 dark:text-white">۲. برجسته‌سازی کاشی‌های کلیدی</h3>
                    <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                        امکان برجسته‌سازی تا ۳ نرخ اصلی (مثل طلای ۱۸ عیار، سکه امامی یا آبشده) با ۶ سبک گرافیکی سازگار با تم روشن و تاریک.
                    </p>
                </div>
                <div class="p-5 rounded-2xl bg-stone-50 dark:bg-stone-800/50 border border-stone-200 dark:border-stone-700/60 space-y-1.5">
                    <h3 class="font-bold text-stone-900 dark:text-white">۳. کد QR اختصاصی برای مشتریان</h3>
                    <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                        مشتری داخل مغازه با اسکن QR روی صفحه، تابلوی موبایلی گالری شما، شماره تماس و لینک شبکه اجتماعی را روی گوشی خود باز می‌کند.
                    </p>
                </div>
                <div class="p-5 rounded-2xl bg-stone-50 dark:bg-stone-800/50 border border-stone-200 dark:border-stone-700/60 space-y-1.5">
                    <h3 class="font-bold text-stone-900 dark:text-white">۴. پایداری در قطعی اینترنت و تلویزیون قدیمی</h3>
                    <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                        حفظ آخرین نرخ معتبر در حالت آفلاین همراه با اپلیکیشن سبک ویژه اندروید تی‌وی و اندروید باکس‌های قدیمی‌تر (از اندروید ۵ به بالا).
                    </p>
                </div>
            </div>
        </section>

        {{-- بخش ۴: پرسش‌های متداول --}}
        <section class="space-y-4">
            <h2 class="text-xl sm:text-2xl font-black text-stone-900 dark:text-stone-100">
                سوالات متداول درباره سیستم و دستگاه اعلام نرخ طلا
            </h2>
            <div class="space-y-3">
                <details class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-5 open:pb-6 transition-all">
                    <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-stone-900 dark:text-stone-100 text-sm sm:text-base select-none">
                        <span>۱. سیستم اعلام نرخ ابری چه فرقی با دستگاه اعلام نرخ سخت‌افزاری دارد؟</span>
                        <span class="text-stone-400 group-open:rotate-180 transition-transform duration-200">
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])
                        </span>
                    </summary>
                    <div class="pt-3 text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed border-t border-stone-100 dark:border-stone-800/80 mt-3">
                        در روش سخت‌افزاری باید یک جعبه الکترونیکی جداگانه بخرید و با کابل به نمایشگر وصل کنید. در طلالایو بدون خرید باکس اختصاصی، همان تلویزیون هوشمند مغازه نرخ‌ها را لحظه‌ای نشان می‌دهد و از گوشی مدیریت می‌شود.
                    </div>
                </details>
                <details class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-5 open:pb-6 transition-all">
                    <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-stone-900 dark:text-stone-100 text-sm sm:text-base select-none">
                        <span>۲. برای تلویزیون غیرهوشمند یا اندروید باکس چه کار باید کرد؟</span>
                        <span class="text-stone-400 group-open:rotate-180 transition-transform duration-200">
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])
                        </span>
                    </summary>
                    <div class="pt-3 text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed border-t border-stone-100 dark:border-stone-800/80 mt-3">
                        تنها با نصب اپلیکیشن اندروید تی‌وی یا نسخه سبک سازگار با اندروید ۵ به بالا روی یک اندروید باکس ساده، تمام امکانات تابلوی زنده فعال می‌شود.
                    </div>
                </details>
                <details class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-5 open:pb-6 transition-all">
                    <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-stone-900 dark:text-stone-100 text-sm sm:text-base select-none">
                        <span>۳. آیا می‌توان فرمول خرید، سود و حاشیه نرخ اختصاصی مغازه را اعمال کرد؟</span>
                        <span class="text-stone-400 group-open:rotate-180 transition-transform duration-200">
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])
                        </span>
                    </summary>
                    <div class="pt-3 text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed border-t border-stone-100 dark:border-stone-800/80 mt-3">
                        بله. فرمول خرید طلای ۱۸ عیار، انتخاب آیتم‌های فعال و حتی نرخ نمایش در پنل مدیریت شما به‌صورت آنی قابل تنظیم است.
                    </div>
                </details>
                <details class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-5 open:pb-6 transition-all">
                    <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-stone-900 dark:text-stone-100 text-sm sm:text-base select-none">
                        <span>۴. چقدر هزینه دارد و چطور می‌توانم قبل از خرید تست کنم؟</span>
                        <span class="text-stone-400 group-open:rotate-180 transition-transform duration-200">
                            @include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])
                        </span>
                    </summary>
                    <div class="pt-3 text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed border-t border-stone-100 dark:border-stone-800/80 mt-3">
                        پس از ثبت‌نام با شماره موبایل، ۱۴ روز تست رایگان بدون کارت بانکی فعال می‌شود و سپس در صورت رضایت می‌توانید پلن ۱ ماهه تا ۱ ساله را انتخاب کنید.
                    </div>
                </details>
            </div>
        </section>

    </article>

    @include('partials.related-links', [
        'title' => 'مطالب و راهنماهای مرتبط با نمایشگر نرخ طلا',
        'links' => [
            [
                'title' => 'تابلوی هوشمند طلافروشی روی تلویزیون',
                'desc' => 'آشنایی جامع با راهکار ابری نمایش نرخ زنده طلا و سکه روی نمایشگر مغازه.',
                'url' => route('public.smart-gold-board'),
            ],
            [
                'title' => 'نرخ نامه دیجیتال طلافروشی',
                'desc' => 'جایگزین مدرن تابلوهای ۷ رقمه سون سگمنت با قابلیت شخصی‌سازی کامل.',
                'url' => route('public.digital-rate-board'),
            ],
            [
                'title' => 'تابلو طلا بدون خرید دستگاه',
                'desc' => 'مقایسه روش‌های اجرای تابلو روی مرورگر تلویزیون هوشمند، اپ و اندروید باکس.',
                'url' => route('public.gold-board-without-device'),
            ],
            [
                'title' => 'دانلود اپلیکیشن اندروید تی‌وی',
                'desc' => 'دریافت نسخه اصلی و نسخه سبک سازگار با اندروید باکس‌ها و تلویزیون‌های قدیمی.',
                'url' => route('public.app'),
            ],
        ]
    ])

    <div class="text-center bg-stone-900 p-8 sm:p-12 rounded-3xl border border-stone-800 shadow-sm space-y-6">
        <h2 class="text-2xl sm:text-3xl font-black text-white">
            تابلوی اعلام نرخ گالری خود را همین امروز راه‌اندازی کنید
        </h2>
        <p class="text-stone-300 text-xs sm:text-sm max-w-2xl mx-auto leading-relaxed">
            بدون خرید دستگاه اضافه و بدون پیش‌پرداخت، در کمتر از ۳ دقیقه نمایشگر قیمت طلا و سکه را روی تلویزیون مغازه روشن کنید.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('admin.register') }}" class="min-h-11 px-8 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold text-sm transition-colors shadow-sm inline-flex items-center justify-center">
                شروع تست ۱۴ روزه رایگان
            </a>
            <a href="{{ route('public.pricing') }}" class="min-h-11 px-6 py-3.5 rounded-xl bg-stone-800 hover:bg-stone-700 text-white font-bold text-sm border border-stone-700 transition-colors inline-flex items-center justify-center">
                مشاهده تعرفه‌ها
            </a>
        </div>
    </div>

</div>
@endsection
