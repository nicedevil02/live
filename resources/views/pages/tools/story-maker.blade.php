@extends('layouts.public')

@section('title', config('seo.pages.tools/gold-rate-story-maker.title'))
@section('meta_description', config('seo.pages.tools/gold-rate-story-maker.desc'))
@section('canonical', 'https://talalive.ir/tools/gold-rate-story-maker')

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "WebApplication",
      "name": "عکس‌ساز استوری نرخ روز طلا با نام و لوگوی گالری",
      "alternateName": [
        "عکس ساز نرخ طلا",
        "ساخت استوری قیمت طلا",
        "پوستر نرخ روز طلا و سکه",
        "قالب استوری طلافروشی"
      ],
      "url": "https://talalive.ir/tools/gold-rate-story-maker",
      "applicationCategory": "DesignApplication",
      "operatingSystem": "All",
      "offers": {
        "@@type": "Offer",
        "price": "0",
        "priceCurrency": "IRR"
      },
      "description": "ابزار آنلاین و رایگان ساخت عکس استوری (9:16) و پست مربع (1:1) نرخ روز طلا، سکه و انس جهانی با نام گالری، لوگو، شماره تماس و قیمت‌های زنده بازار یا نرخ دلخواه."
    },
    {
      "@@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "صفحه اصلی",
          "item": "https://talalive.ir"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": "ابزارهای طلا",
          "item": "https://talalive.ir/gold-calculator"
        },
        {
          "@@type": "ListItem",
          "position": 3,
          "name": "عکس‌ساز استوری نرخ روز طلا",
          "item": "https://talalive.ir/tools/gold-rate-story-maker"
        }
      ]
    },
    {
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "آیا برای ساخت استوری نرخ روز طلا باید ثبت‌نام کرد؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "برای وارد کردن دستی نرخ‌ها نیازی به ثبت‌نام نیست و ابزار رایگان است. برای پر شدن خودکار نرخ‌های زنده بازار، ورود به حساب کاربری طلالایو الزامی است."
          }
        },
        {
          "@@type": "Question",
          "name": "آیا لوگو یا اطلاعات گالری من روی سرور ذخیره می‌شود؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "خیر. تولید تصویر به‌صورت کامل روی مرورگر خود شما (سمت کلاینت) انجام می‌شود و هیچ فایل لوگویی روی سرور آپلود نمی‌گردد."
          }
        },
        {
          "@@type": "Question",
          "name": "آیا می‌توان قیمت‌ها را مطابق نرخ اتحادیه شهر یا فرمول مغازه ویرایش کرد؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "بله. پس از ورود به حساب طلالایو، نرخ‌های زنده بازار به‌صورت خودکار پر می‌شوند و برای مهمانان نیز امکان وارد کردن دستی نرخ کنار هر ردیف فراهم است."
          }
        },
        {
          "@@type": "Question",
          "name": "ابعاد خروجی عکس‌ساز برای چه شبکه‌هایی مناسب است؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "خروجی در دو ابعاد استاندارد ارائه می‌شود: حالت استوری عمودی ۱۰۸۰ در ۱۹۲۰ پیکسل (مناسب استوری اینستاگرام، تلگرام، ایتا، بله، روبیکا و وضعیت واتساپ) و حالت پست مربع ۱۰۸۰ در ۱۰۸۰ پیکسل."
          }
        }
      ]
    }
  ]
}
</script>
@endsection

@section('content')
@php
    $hasLive = !empty($hasRealRates);
    $g18 = $hasLive ? (float) ($rates['gold18'] ?? 0) : 0.0;
    $buyGold = ($hasLive && $g18 > 0) ? round($g18 * 740 / 750) : 0.0;
    $initialStoryItems = [
        ['key' => 'gold18', 'label' => 'طلای ۱۸ عیار (گرم)', 'unit' => 'تومان', 'value' => $g18, 'enabled' => true],
        ['key' => 'buy_gold', 'label' => 'گرم خرید ۱۸ عیار', 'unit' => 'تومان', 'value' => $buyGold, 'enabled' => true],
        ['key' => 'gold24', 'label' => 'طلای ۲۴ عیار (گرم)', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['gold24'] ?? 0) : 0.0, 'enabled' => false],
        ['key' => 'mesghal', 'label' => 'مظنه مثقال ۱۷ عیار', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['mesghal'] ?? 0) : 0.0, 'enabled' => true],
        ['key' => 'coin_emami', 'label' => 'سکه تمام امامی', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['coin_emami'] ?? 0) : 0.0, 'enabled' => true],
        ['key' => 'coin_bahar', 'label' => 'سکه بهار آزادی', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['coin_bahar'] ?? 0) : 0.0, 'enabled' => false],
        ['key' => 'coin_nim', 'label' => 'نیم سکه', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['coin_nim'] ?? 0) : 0.0, 'enabled' => true],
        ['key' => 'coin_rob', 'label' => 'ربع سکه', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['coin_rob'] ?? 0) : 0.0, 'enabled' => true],
        ['key' => 'coin_gerami', 'label' => 'سکه گرمی', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['coin_gerami'] ?? 0) : 0.0, 'enabled' => false],
        ['key' => 'ons', 'label' => 'انس جهانی طلا', 'unit' => 'دلار', 'value' => $hasLive ? (float) ($rates['ons'] ?? 0) : 0.0, 'enabled' => true],
        ['key' => 'usdt', 'label' => 'تتر (دلار دیجیتال)', 'unit' => 'تومان', 'value' => $hasLive ? (float) ($rates['usdt'] ?? 0) : 0.0, 'enabled' => true],
    ];
@endphp

<div class="relative py-8 sm:py-14 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto space-y-12 overflow-hidden"
     x-data="goldStoryMaker(@js($initialStoryItems), @js($jalaliToday), @js($tehranTime))">

    <div class="tl-ambient-gold absolute -top-8 left-1/2 -translate-x-1/2 w-[520px] h-[200px] rounded-full opacity-75" aria-hidden="true"></div>

    {{-- مسیر راهنما --}}
    <div class="relative z-10">
        @include('partials.breadcrumb', [
            'items' => [
                ['title' => 'ابزارهای طلا', 'url' => route('public.gold-calculator')],
                ['title' => 'عکس‌ساز استوری نرخ روز طلا', 'url' => ''],
            ]
        ])
    </div>

    {{-- هدر ابزار --}}
    <header class="relative z-10 text-center space-y-4 max-w-3xl mx-auto">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full tl-glass-badge text-amber-800 dark:text-amber-300 text-xs font-bold">
            @include('partials.ui-icon', ['name' => 'gem', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400'])
            <span>پردازش کامل داخل مرورگر · نرخ دستی رایگان، نرخ زنده ویژه اعضا</span>
        </div>
        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black text-stone-900 dark:text-stone-50 leading-tight">
            عکس‌ساز استوری نرخ روز طلا با نام گالری
        </h1>
        <p class="text-sm sm:text-base text-stone-600 dark:text-stone-300 leading-relaxed">
            پوستر و استوری حرفه‌ای قیمت لحظه‌ای طلا، سکه و انس جهانی را با لوگو، نام گالری، شماره تماس و رنگ‌بندی لوکس در چند ثانیه بسازید و مستقیم در اینستاگرام، تلگرام، ایتا، بله یا روبیکا منتشر کنید.
        </p>
    </header>

    {{-- فضای کاری اصلی ابزار: تنظیمات + پیش‌نمایش زنده Canvas --}}
    <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- ستون تنظیمات (۷ ستون) --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- ۱. مشخصات گالری و لوگو --}}
            <div class="tl-neu-card rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-stone-900 dark:text-stone-50">۱. مشخصات گالری و لوگو</h2>
                    <span class="text-[11px] font-semibold text-stone-500 dark:text-stone-400">ذخیره خودکار در مرورگر شما</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="space-y-1.5">
                        <label for="smShopName" class="block text-xs font-semibold text-stone-700 dark:text-stone-300">نام گالری / طلافروشی</label>
                        <input id="smShopName" type="text" x-model="shopName" @input="scheduleRender(true)" maxlength="42"
                               placeholder="مثال: گالری طلای بهار"
                               class="w-full min-h-11 px-3.5 rounded-xl bg-white dark:bg-stone-950 border border-stone-300 dark:border-stone-700 text-sm font-semibold text-stone-900 dark:text-white focus:outline-none focus:border-amber-600">
                    </div>
                    <div class="space-y-1.5">
                        <label for="smCity" class="block text-xs font-semibold text-stone-700 dark:text-stone-300">شهر یا زیرعنوان (اختیاری)</label>
                        <input id="smCity" type="text" x-model="subtitle" @input="scheduleRender(true)" maxlength="48"
                               placeholder="مثال: تهران · بازار زرگرها"
                               class="w-full min-h-11 px-3.5 rounded-xl bg-white dark:bg-stone-950 border border-stone-300 dark:border-stone-700 text-sm font-semibold text-stone-900 dark:text-white focus:outline-none focus:border-amber-600">
                    </div>
                    <div class="space-y-1.5">
                        <label for="smPhone" class="block text-xs font-semibold text-stone-700 dark:text-stone-300">شماره تماس (اختیاری)</label>
                        <input id="smPhone" type="text" dir="ltr" x-model="phone" @input="scheduleRender(true)" maxlength="24"
                               placeholder="09xxxxxxxxx"
                               class="w-full min-h-11 px-3.5 rounded-xl bg-white dark:bg-stone-950 border border-stone-300 dark:border-stone-700 text-sm font-mono font-bold text-stone-900 dark:text-white focus:outline-none focus:border-amber-600">
                    </div>
                    <div class="space-y-1.5">
                        <label for="smInstagram" class="block text-xs font-semibold text-stone-700 dark:text-stone-300">آی‌دی اینستاگرام یا کانال (اختیاری)</label>
                        <input id="smInstagram" type="text" dir="ltr" x-model="social" @input="scheduleRender(true)" maxlength="36"
                               placeholder="@yourgallery"
                               class="w-full min-h-11 px-3.5 rounded-xl bg-white dark:bg-stone-950 border border-stone-300 dark:border-stone-700 text-sm font-mono font-semibold text-stone-900 dark:text-white focus:outline-none focus:border-amber-600">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <label class="min-h-11 px-4 py-2 rounded-xl tl-neu-btn text-xs font-bold text-stone-800 dark:text-stone-200 inline-flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 text-amber-700 dark:text-amber-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                        <span x-text="logoDataUrl ? 'تعویض لوگوی گالری' : 'افزودن لوگوی گالری (اختیاری)'"></span>
                        <input type="file" accept="image/*" class="hidden" @change="onLogoUpload($event)">
                    </label>
                    <button type="button" x-show="logoDataUrl" x-cloak @click="removeLogo()"
                            class="min-h-11 px-3.5 py-2 rounded-xl text-xs font-bold text-rose-700 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 cursor-pointer">
                        حذف لوگو
                    </button>
                    <span class="text-[11px] text-stone-500 dark:text-stone-400">تصویر روی سرور آپلود نمی‌شود.</span>
                </div>
            </div>

            {{-- ۲. قالب رنگی، ابعاد و گزینه‌ها --}}
            <div class="tl-neu-card rounded-3xl p-5 sm:p-6 space-y-4">
                <h2 class="text-base font-bold text-stone-900 dark:text-stone-50">۲. قالب رنگی و ابعاد خروجی</h2>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    <template x-for="t in themes" :key="t.id">
                        <button type="button" @click="themeId = t.id; scheduleRender(true)"
                                :class="themeId === t.id ? 'ring-2 ring-amber-500 border-amber-500' : 'border-stone-300 dark:border-stone-700'"
                                class="min-h-12 p-2.5 rounded-xl border bg-white/80 dark:bg-stone-900 flex items-center gap-2 text-right cursor-pointer transition-all">
                            <span class="w-6 h-6 rounded-full shrink-0 border border-black/15" :style="'background:' + t.swatch"></span>
                            <span class="text-xs font-bold text-stone-800 dark:text-stone-200 truncate" x-text="t.name"></span>
                        </button>
                    </template>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <button type="button" @click="format = 'story'; scheduleRender(true)"
                            :class="format === 'story' ? 'tl-btn-bullion' : 'tl-neu-btn text-stone-800 dark:text-stone-200'"
                            class="min-h-11 px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                        استوری عمودی (۱۰۸۰×۱۹۲۰)
                    </button>
                    <button type="button" @click="format = 'square'; scheduleRender(true)"
                            :class="format === 'square' ? 'tl-btn-bullion' : 'tl-neu-btn text-stone-800 dark:text-stone-200'"
                            class="min-h-11 px-4 py-2 rounded-xl text-xs font-bold cursor-pointer">
                        پست مربع (۱۰۸۰×۱۰۸۰)
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <div class="space-y-1.5">
                        <label for="smDate" class="block text-xs font-semibold text-stone-700 dark:text-stone-300">تاریخ بالای پوستر</label>
                        <input id="smDate" type="text" x-model="dateText" @input="scheduleRender(false)" maxlength="32"
                               class="w-full min-h-10 px-3 rounded-xl bg-white dark:bg-stone-950 border border-stone-300 dark:border-stone-700 text-xs font-semibold text-stone-900 dark:text-white focus:outline-none focus:border-amber-600">
                    </div>
                    <div class="space-y-1.5">
                        <label for="smTime" class="block text-xs font-semibold text-stone-700 dark:text-stone-300">ساعت اعلام نرخ</label>
                        <input id="smTime" type="text" dir="ltr" x-model="timeText" @input="scheduleRender(false)" maxlength="12"
                               class="w-full min-h-10 px-3 rounded-xl bg-white dark:bg-stone-950 border border-stone-300 dark:border-stone-700 text-xs font-mono font-bold text-stone-900 dark:text-white focus:outline-none focus:border-amber-600">
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-5 pt-1 text-xs font-semibold text-stone-700 dark:text-stone-300">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="persianDigits" @change="scheduleRender(true)" class="w-4 h-4 accent-amber-600">
                        <span>نمایش اعداد فارسی</span>
                    </label>
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" x-model="showWatermark" @change="scheduleRender(true)" class="w-4 h-4 accent-amber-600">
                        <span>درج امضای ظریف talalive.ir</span>
                    </label>
                </div>
            </div>

            {{-- ۳. انتخاب اقلام و ویرایش دلخواه نرخ‌ها --}}
            <div class="tl-neu-card rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-stone-900 dark:text-stone-50">۳. نرخ‌های نمایشی (تا ۸ ردیف هم‌زمان)</h2>
                    @if($hasLive)
                        <button type="button" @click="resetLiveRates()"
                                class="text-xs font-bold text-amber-800 dark:text-amber-400 hover:underline cursor-pointer">
                            بازنشانی به نرخ زنده بازار
                        </button>
                    @else
                        @include('partials.rate-gate-notice', ['compact' => true])
                    @endif
                </div>

                <div class="space-y-2.5">
                    <template x-for="(item, idx) in items" :key="item.key">
                        <div class="flex flex-wrap sm:flex-nowrap items-center justify-between gap-2.5 p-2.5 rounded-xl bg-white/75 dark:bg-stone-950/60 border border-stone-200 dark:border-stone-800">
                            <label class="flex items-center gap-2.5 min-w-0 flex-1 cursor-pointer">
                                <input type="checkbox"
                                       :checked="item.enabled"
                                       :disabled="!item.enabled && enabledCount >= 8"
                                       @change="toggleItem(idx)"
                                       class="w-4 h-4 accent-amber-600 shrink-0">
                                <span class="text-xs sm:text-sm font-bold text-stone-800 dark:text-stone-200 truncate" x-text="item.label"></span>
                            </label>
                            <div class="flex items-center gap-1.5 shrink-0" dir="ltr">
                                <input type="number" step="any" min="0"
                                       :value="item.value > 0 ? item.value : ''"
                                       placeholder="وارد کنید"
                                       @input="updateItemValue(idx, $event.target.value)"
                                       :aria-label="'نرخ ' + item.label"
                                       class="w-32 min-h-9 px-2.5 rounded-lg bg-stone-50 dark:bg-stone-900 border border-stone-300 dark:border-stone-700 text-xs font-mono font-bold text-stone-900 dark:text-white text-right focus:outline-none focus:border-amber-600">
                                <span class="text-[11px] font-semibold text-stone-500 dark:text-stone-400 w-10 text-center" x-text="item.unit"></span>
                            </div>
                        </div>
                    </template>
                </div>
                <p class="text-[11px] text-stone-500 dark:text-stone-400">
                    نکته: در حالت پست مربع حداکثر ۶ ردیف اول فعال نمایش داده می‌شوند تا فونت اعداد کاملاً درشت و خوانا باقی بماند.
                </p>
            </div>
        </div>

        {{-- ستون پیش‌نمایش زنده و دانلود (۵ ستون) --}}
        <div class="lg:col-span-5 lg:sticky lg:top-24 space-y-4">
            <div class="tl-glass-deck rounded-3xl p-4 sm:p-5 space-y-4">
                <div class="flex items-center justify-between text-xs font-bold text-stone-700 dark:text-stone-300">
                    <span>پیش‌نمایش زنده خروجی</span>
                    <span class="font-mono text-[11px] opacity-75" dir="ltr" x-text="format === 'story' ? '1080 × 1920' : '1080 × 1080'"></span>
                </div>

                <div class="relative rounded-2xl overflow-hidden bg-stone-900/10 dark:bg-black/40 border border-stone-300/60 dark:border-white/10 flex items-center justify-center p-2">
                    <canvas x-ref="storyCanvas"
                            width="1080"
                            height="1920"
                            class="w-full h-auto max-h-[620px] object-contain rounded-xl shadow-xl"></canvas>
                </div>

                <div class="flex flex-col sm:flex-row gap-2.5">
                    <button type="button" @click="downloadImage()"
                            :disabled="isExporting"
                            class="flex-1 min-h-12 px-5 py-3 rounded-xl tl-btn-bullion font-bold text-sm inline-flex items-center justify-center gap-2 cursor-pointer disabled:opacity-60">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span x-text="isExporting ? 'در حال آماده‌سازی...' : 'دانلود تصویر باکیفیت (PNG)'"></span>
                    </button>
                    <button type="button" x-show="canNativeShare" x-cloak @click="shareImage()"
                            class="min-h-12 px-4 py-3 rounded-xl tl-neu-btn text-stone-900 dark:text-stone-100 font-bold text-sm inline-flex items-center justify-center gap-1.5 cursor-pointer shrink-0">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                        <span>اشتراک</span>
                    </button>
                </div>

                <p x-show="feedbackMsg" x-cloak class="text-xs font-semibold text-emerald-700 dark:text-emerald-400 text-center" x-text="feedbackMsg"></p>
            </div>

            {{-- کارت تبدیل طبیعی به تابلوی زنده تلویزیون --}}
            <div class="tl-neu-card-gold rounded-3xl p-5 space-y-3 text-right">
                <h2 class="text-sm sm:text-base font-bold text-stone-900 dark:text-stone-50">
                    می‌خواهید همین نرخ‌ها خودکار روی تلویزیون مغازه پخش شود؟
                </h2>
                <p class="text-xs text-stone-600 dark:text-stone-300 leading-relaxed">
                    به‌جای ساخت عکس روزانه، تلویزیون هوشمند مغازه را در ۳ دقیقه به تابلوی زنده نرخ طلا و ویترین دیجیتال تبدیل کنید.
                </p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.register') }}" class="flex-1 min-h-11 px-4 py-2 rounded-xl tl-btn-bullion text-xs font-bold inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                        <span>تست ۱۴ روزه رایگان</span>
                        @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-3.5 h-3.5'])
                    </a>
                    <a href="{{ route('display.tv') }}" class="min-h-11 px-4 py-2 rounded-xl tl-neu-btn text-stone-900 dark:text-stone-100 text-xs font-bold inline-flex items-center justify-center whitespace-nowrap">
                        اتصال تلویزیون
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- سوالات متداول سئو --}}
    <section class="relative z-10 max-w-4xl mx-auto space-y-4 pt-4">
        <h2 class="text-xl sm:text-2xl font-black text-stone-900 dark:text-stone-50 text-center">
            سوالات متداول عکس‌ساز استوری نرخ روز طلا
        </h2>
        <div class="space-y-3">
            <details class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-5">
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-stone-900 dark:text-stone-100 text-sm select-none">
                    <span>۱. آیا برای دانلود عکس استوری باید ثبت‌نام کرد؟</span>
                    <span class="text-stone-400 group-open:rotate-180 transition-transform">@include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])</span>
                </summary>
                <p class="pt-3 mt-3 border-t border-stone-100 dark:border-stone-800 text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                    برای وارد کردن دستی قیمت‌ها و ساخت استوری نیازی به ثبت‌نام نیست. برای دریافت خودکار نرخ‌های زنده بازار، وارد حساب کاربری طلالایو شوید.
                </p>
            </details>
            <details class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-5">
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-stone-900 dark:text-stone-100 text-sm select-none">
                    <span>۲. آیا لوگوی گالری روی سرور آپلود می‌شود؟</span>
                    <span class="text-stone-400 group-open:rotate-180 transition-transform">@include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])</span>
                </summary>
                <p class="pt-3 mt-3 border-t border-stone-100 dark:border-stone-800 text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                    خیر. تصویر به‌طور کامل در مرورگر شما تولید می‌شود و هیچ لوگو یا اطلاعاتی به سرور ارسال نمی‌گردد.
                </p>
            </details>
            <details class="group bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-2xl p-5">
                <summary class="flex items-center justify-between cursor-pointer list-none font-bold text-stone-900 dark:text-stone-100 text-sm select-none">
                    <span>۳. چطور می‌توانم قیمت را با نرخ اتحادیه شهر خودم هماهنگ کنم؟</span>
                    <span class="text-stone-400 group-open:rotate-180 transition-transform">@include('partials.ui-icon', ['name' => 'chevron-down', 'class' => 'w-5 h-5'])</span>
                </summary>
                <p class="pt-3 mt-3 border-t border-stone-100 dark:border-stone-800 text-xs sm:text-sm text-stone-600 dark:text-stone-400 leading-relaxed">
                    کافی است عدد داخل کادر هر ردیف را تغییر دهید تا تصویر لحظه‌ای با قیمت دلخواه شما بازآفرینی شود.
                </p>
            </details>
        </div>
    </section>

    <div class="relative z-10">
        @include('partials.related-links', [
            'title' => 'سایر ابزارها و صفحات مرتبط',
            'links' => [
                ['title' => 'ماشین حساب جامع طلا و سکه', 'desc' => 'مجموعه کامل محاسبه‌گرهای فاکتور، اجرت، حباب سکه و آبشده.', 'url' => route('public.gold-calculator')],
                ['title' => 'سیستم و دستگاه اعلام نرخ طلا و ارز', 'desc' => 'نمایش زنده نرخ‌ها روی تلویزیون مغازه بدون خرید باکس اختصاصی.', 'url' => route('public.gold-rate-display-system')],
                ['title' => 'محاسبه آنلاین حباب انواع سکه', 'desc' => 'ارزش ذاتی و حباب سکه امامی، بهار آزادی، نیم، ربع و گرمی.', 'url' => route('public.tools.coin-bubble')],
                ['title' => 'ماشین‌حساب محاسبه اجرت ساخت طلا', 'desc' => 'محاسبه درصدی و تومانی اجرت ساخت به همراه جدول درصد اجرت انواع مصنوعات.', 'url' => route('public.tools.wage-calculator')],
            ]
        ])
    </div>
</div>
@endsection

@push('scripts')
<script>
function goldStoryMaker(liveItems, jalaliToday, tehranTime) {
    var THEMES = [
        {
            id: 'obsidian',
            name: 'ابسیدین طلایی',
            swatch: 'linear-gradient(135deg, #0d0c0a, #d4a644)',
            bgTop: '#16130f',
            bgBottom: '#070605',
            glow: 'rgba(217, 167, 64, 0.24)',
            cardBg: 'rgba(255, 255, 255, 0.045)',
            cardBorder: 'rgba(217, 167, 64, 0.28)',
            highlightBg: 'rgba(217, 167, 64, 0.14)',
            highlightBorder: 'rgba(245, 208, 108, 0.72)',
            text: '#faf6ee',
            muted: '#c8bea9',
            accent: '#f0c766',
            accentText: '#1b1407',
            divider: 'rgba(240, 199, 102, 0.22)'
        },
        {
            id: 'ivory',
            name: 'مرمر روشن',
            swatch: 'linear-gradient(135deg, #fbf7ef, #b48326)',
            bgTop: '#fcf9f2',
            bgBottom: '#ede4d2',
            glow: 'rgba(196, 148, 54, 0.18)',
            cardBg: 'rgba(255, 255, 255, 0.85)',
            cardBorder: 'rgba(154, 114, 34, 0.24)',
            highlightBg: 'rgba(196, 148, 54, 0.13)',
            highlightBorder: 'rgba(161, 111, 24, 0.65)',
            text: '#231d14',
            muted: '#6c5f4b',
            accent: '#9c6c18',
            accentText: '#fffaf0',
            divider: 'rgba(156, 108, 24, 0.20)'
        },
        {
            id: 'emerald',
            name: 'زمرد سلطنتی',
            swatch: 'linear-gradient(135deg, #062920, #d8b566)',
            bgTop: '#0a3a2d',
            bgBottom: '#041a14',
            glow: 'rgba(216, 181, 102, 0.22)',
            cardBg: 'rgba(255, 255, 255, 0.055)',
            cardBorder: 'rgba(216, 181, 102, 0.28)',
            highlightBg: 'rgba(216, 181, 102, 0.16)',
            highlightBorder: 'rgba(232, 200, 118, 0.72)',
            text: '#f5f2e8',
            muted: '#b9cfc6',
            accent: '#e8c876',
            accentText: '#08241c',
            divider: 'rgba(232, 200, 118, 0.22)'
        },
        {
            id: 'navy',
            name: 'سرمه‌ای لوکس',
            swatch: 'linear-gradient(135deg, #0b1630, #e0b85a)',
            bgTop: '#13244a',
            bgBottom: '#070e1f',
            glow: 'rgba(224, 184, 90, 0.22)',
            cardBg: 'rgba(255, 255, 255, 0.055)',
            cardBorder: 'rgba(224, 184, 90, 0.28)',
            highlightBg: 'rgba(224, 184, 90, 0.16)',
            highlightBorder: 'rgba(240, 204, 112, 0.72)',
            text: '#f4f6fb',
            muted: '#b7c3da',
            accent: '#f0cc70',
            accentText: '#0c1730',
            divider: 'rgba(240, 204, 112, 0.22)'
        }
    ];

    var STORAGE_KEY = 'talalive_story_maker_v1';

    return {
        themes: THEMES,
        themeId: 'obsidian',
        format: 'story',
        shopName: 'گالری طلای شما',
        subtitle: 'اعلام نرخ لحظه‌ای بازار',
        phone: '',
        social: '',
        dateText: jalaliToday || '',
        timeText: tehranTime || '',
        persianDigits: true,
        showWatermark: true,
        logoDataUrl: '',
        logoImage: null,
        items: liveItems.map(function(it) { return Object.assign({}, it); }),
        liveDefaults: liveItems.map(function(it) { return Object.assign({}, it); }),
        isExporting: false,
        feedbackMsg: '',
        canNativeShare: false,
        renderTimer: null,

        get enabledCount() {
            return this.items.filter(function(i) { return i.enabled; }).length;
        },

        init() {
            this.canNativeShare = !!(navigator && typeof navigator.share === 'function' && typeof navigator.canShare === 'function');
            this.restoreSettings();
            var self = this;
            if (document.fonts && document.fonts.ready) {
                Promise.allSettled([
                    document.fonts.load('500 32px Vazirmatn'),
                    document.fonts.load('700 44px Vazirmatn'),
                    document.fonts.load('900 64px Vazirmatn'),
                    document.fonts.ready
                ]).then(function() {
                    self.renderCanvas();
                });
            } else {
                this.renderCanvas();
            }
        },

        restoreSettings() {
            try {
                var raw = localStorage.getItem(STORAGE_KEY);
                if (!raw) return;
                var saved = JSON.parse(raw);
                if (typeof saved.shopName === 'string') this.shopName = saved.shopName;
                if (typeof saved.subtitle === 'string') this.subtitle = saved.subtitle;
                if (typeof saved.phone === 'string') this.phone = saved.phone;
                if (typeof saved.social === 'string') this.social = saved.social;
                if (THEMES.some(function(t) { return t.id === saved.themeId; })) this.themeId = saved.themeId;
                if (saved.format === 'story' || saved.format === 'square') this.format = saved.format;
                if (typeof saved.persianDigits === 'boolean') this.persianDigits = saved.persianDigits;
                if (typeof saved.showWatermark === 'boolean') this.showWatermark = saved.showWatermark;
                if (Array.isArray(saved.enabledKeys) && saved.enabledKeys.length > 0) {
                    this.items.forEach(function(it) {
                        it.enabled = saved.enabledKeys.indexOf(it.key) !== -1;
                    });
                }
            } catch (e) {}
        },

        saveSettings() {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify({
                    shopName: this.shopName,
                    subtitle: this.subtitle,
                    phone: this.phone,
                    social: this.social,
                    themeId: this.themeId,
                    format: this.format,
                    persianDigits: this.persianDigits,
                    showWatermark: this.showWatermark,
                    enabledKeys: this.items.filter(function(i) { return i.enabled; }).map(function(i) { return i.key; })
                }));
            } catch (e) {}
        },

        scheduleRender(save) {
            if (save) this.saveSettings();
            var self = this;
            if (this.renderTimer) clearTimeout(this.renderTimer);
            this.renderTimer = setTimeout(function() { self.renderCanvas(); }, 40);
        },

        toggleItem(idx) {
            var item = this.items[idx];
            if (!item) return;
            if (!item.enabled && this.enabledCount >= 8) return;
            item.enabled = !item.enabled;
            this.scheduleRender(true);
        },

        updateItemValue(idx, val) {
            var n = parseFloat(val);
            this.items[idx].value = isNaN(n) ? 0 : Math.max(0, n);
            this.scheduleRender(false);
        },

        resetLiveRates() {
            var self = this;
            this.liveDefaults.forEach(function(def, idx) {
                if (self.items[idx]) {
                    self.items[idx].value = def.value;
                }
            });
            this.flashFeedback('نرخ‌ها به آخرین قیمت زنده بازار بازنشانی شدند.');
            this.renderCanvas();
        },

        onLogoUpload(evt) {
            var file = evt && evt.target && evt.target.files ? evt.target.files[0] : null;
            if (!file) return;
            if (file.size > 4 * 1024 * 1024) {
                this.flashFeedback('حجم لوگو باید کمتر از ۴ مگابایت باشد.');
                return;
            }
            var self = this;
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = new Image();
                img.onload = function() {
                    self.logoDataUrl = String(e.target.result || '');
                    self.logoImage = img;
                    self.renderCanvas();
                };
                img.src = String(e.target.result || '');
            };
            reader.readAsDataURL(file);
        },

        removeLogo() {
            this.logoDataUrl = '';
            this.logoImage = null;
            this.renderCanvas();
        },

        toDigits(str) {
            var s = String(str);
            if (!this.persianDigits) return s;
            var fa = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
            return s.replace(/\d/g, function(d) { return fa[parseInt(d, 10)]; });
        },

        formatRate(val) {
            var num = Number(val) || 0;
            if (num <= 0) return 'ثبت نشده';
            var hasDec = Math.abs(num - Math.round(num)) > 0.001 && num < 10000;
            var formatted = hasDec
                ? num.toLocaleString('en-US', { minimumFractionDigits: 1, maximumFractionDigits: 2 })
                : Math.round(num).toLocaleString('en-US');
            return this.toDigits(formatted);
        },

        drawRoundedRect(ctx, x, y, w, h, r) {
            var radius = Math.min(r, w / 2, h / 2);
            ctx.beginPath();
            ctx.moveTo(x + radius, y);
            ctx.arcTo(x + w, y, x + w, y + h, radius);
            ctx.arcTo(x + w, y + h, x, y + h, radius);
            ctx.arcTo(x, y + h, x, y, radius);
            ctx.arcTo(x, y, x + w, y, radius);
            ctx.closePath();
        },

        renderCanvas() {
            var canvas = this.$refs.storyCanvas;
            if (!canvas) return;
            var isStory = this.format === 'story';
            var W = 1080;
            var H = isStory ? 1920 : 1080;
            if (canvas.width !== W) canvas.width = W;
            if (canvas.height !== H) canvas.height = H;

            var ctx = canvas.getContext('2d');
            if (!ctx) return;

            var theme = THEMES.find(function(t) { return t.id === this.themeId; }, this) || THEMES[0];

            // Background gradient
            var bg = ctx.createLinearGradient(0, 0, W, H);
            bg.addColorStop(0, theme.bgTop);
            bg.addColorStop(1, theme.bgBottom);
            ctx.fillStyle = bg;
            ctx.fillRect(0, 0, W, H);

            // Ambient radial gold glow
            var g1 = ctx.createRadialGradient(W * 0.5, isStory ? 290 : 170, 40, W * 0.5, isStory ? 290 : 170, 620);
            g1.addColorStop(0, theme.glow);
            g1.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = g1;
            ctx.fillRect(0, 0, W, H);

            // Outer frame border
            ctx.strokeStyle = theme.divider;
            ctx.lineWidth = 3;
            this.drawRoundedRect(ctx, 42, 42, W - 84, H - 84, 48);
            ctx.stroke();

            var padX = 88;
            var y = isStory ? 128 : 82;

            // Logo circle (optional)
            if (this.logoImage) {
                var lr = isStory ? 74 : 52;
                var cx = W / 2;
                var cy = y + lr;
                ctx.save();
                ctx.beginPath();
                ctx.arc(cx, cy, lr + 5, 0, Math.PI * 2);
                ctx.strokeStyle = theme.accent;
                ctx.lineWidth = 4;
                ctx.stroke();

                ctx.beginPath();
                ctx.arc(cx, cy, lr, 0, Math.PI * 2);
                ctx.clip();
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(cx - lr, cy - lr, lr * 2, lr * 2);
                var iw = this.logoImage.width || 1;
                var ih = this.logoImage.height || 1;
                var scale = Math.max((lr * 2) / iw, (lr * 2) / ih);
                ctx.drawImage(this.logoImage, cx - (iw * scale) / 2, cy - (ih * scale) / 2, iw * scale, ih * scale);
                ctx.restore();
                y = cy + lr + (isStory ? 44 : 26);
            }

            // Shop name
            ctx.direction = 'rtl';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = theme.text;
            ctx.font = '900 ' + (isStory ? 62 : 46) + 'px Vazirmatn, sans-serif';
            var titleText = (this.shopName || 'گالری طلا').trim();
            ctx.fillText(titleText, W / 2, y + (isStory ? 34 : 22), W - padX * 2);
            y += isStory ? 84 : 56;

            // Subtitle
            if (this.subtitle && this.subtitle.trim()) {
                ctx.fillStyle = theme.muted;
                ctx.font = '600 ' + (isStory ? 32 : 24) + 'px Vazirmatn, sans-serif';
                ctx.fillText(this.subtitle.trim(), W / 2, y + 18, W - padX * 2);
                y += isStory ? 56 : 38;
            }

            // Date & time pill
            var pillParts = [];
            if (this.dateText && this.dateText.trim()) pillParts.push(this.toDigits(this.dateText.trim()));
            if (this.timeText && this.timeText.trim()) pillParts.push('ساعت ' + this.toDigits(this.timeText.trim()));
            if (pillParts.length > 0) {
                var pillLabel = pillParts.join('  ·  ');
                ctx.font = '700 ' + (isStory ? 28 : 22) + 'px Vazirmatn, sans-serif';
                var pillW = Math.min(W - padX * 2, ctx.measureText(pillLabel).width + 64);
                var pillH = isStory ? 58 : 46;
                var pillX = (W - pillW) / 2;
                ctx.fillStyle = theme.highlightBg;
                ctx.strokeStyle = theme.highlightBorder;
                ctx.lineWidth = 2;
                this.drawRoundedRect(ctx, pillX, y + 6, pillW, pillH, pillH / 2);
                ctx.fill();
                ctx.stroke();

                ctx.fillStyle = theme.accent;
                ctx.fillText(pillLabel, W / 2, y + 6 + pillH / 2 + 1);
                y += pillH + (isStory ? 58 : 34);
            } else {
                y += isStory ? 28 : 18;
            }

            // Rate rows
            var maxRows = isStory ? 8 : 6;
            var activeItems = this.items.filter(function(i) { return i.enabled; }).slice(0, maxRows);
            var footerReserve = isStory ? 250 : 148;
            var availH = Math.max(240, H - y - footerReserve);
            var gap = isStory ? 20 : 12;
            var rowCount = Math.max(1, activeItems.length);
            var rowH = Math.min(isStory ? 132 : 98, Math.floor((availH - gap * (rowCount - 1)) / rowCount));
            var totalBlockH = rowCount * rowH + (rowCount - 1) * gap;
            var startY = y + Math.max(0, Math.floor((availH - totalBlockH) / 2));

            for (var idx = 0; idx < activeItems.length; idx++) {
                var item = activeItems[idx];
                var ry = startY + idx * (rowH + gap);
                var isLead = (item.key === 'gold18');

                ctx.fillStyle = isLead ? theme.highlightBg : theme.cardBg;
                ctx.strokeStyle = isLead ? theme.highlightBorder : theme.cardBorder;
                ctx.lineWidth = isLead ? 3 : 2;
                this.drawRoundedRect(ctx, padX, ry, W - padX * 2, rowH, isStory ? 28 : 20);
                ctx.fill();
                ctx.stroke();

                // Gold accent bar on right edge for lead row
                if (isLead) {
                    ctx.fillStyle = theme.accent;
                    this.drawRoundedRect(ctx, W - padX - 12, ry + 18, 6, rowH - 36, 3);
                    ctx.fill();
                }

                // Label (right aligned)
                ctx.direction = 'rtl';
                ctx.textAlign = 'right';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = isLead ? theme.accent : theme.text;
                ctx.font = (isLead ? '800 ' : '700 ') + (isStory ? 36 : 28) + 'px Vazirmatn, sans-serif';
                ctx.fillText(item.label, W - padX - 38, ry + rowH / 2 + 1, (W - padX * 2) * 0.48);

                // Unit (leftmost small) + Price
                ctx.direction = 'rtl';
                ctx.textAlign = 'left';
                ctx.fillStyle = theme.muted;
                ctx.font = '600 ' + (isStory ? 24 : 20) + 'px Vazirmatn, sans-serif';
                ctx.fillText(item.unit, padX + 34, ry + rowH / 2 + 2);
                var unitW = ctx.measureText(item.unit).width + 16;

                ctx.direction = 'ltr';
                ctx.textAlign = 'left';
                ctx.fillStyle = isLead ? theme.accent : theme.text;
                ctx.font = '900 ' + (isStory ? (isLead ? 50 : 44) : (isLead ? 40 : 34)) + 'px Vazirmatn, sans-serif';
                ctx.fillText(this.formatRate(item.value), padX + 34 + unitW, ry + rowH / 2 + 2, (W - padX * 2) * 0.42);
            }

            // Divider above footer
            var fy = H - footerReserve + (isStory ? 24 : 14);
            ctx.strokeStyle = theme.divider;
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(padX + 60, fy);
            ctx.lineTo(W - padX - 60, fy);
            ctx.stroke();

            // Contact line
            var contactY = fy + (isStory ? 74 : 46);
            var hasPhone = this.phone && this.phone.trim();
            var hasSocial = this.social && this.social.trim();
            ctx.textAlign = 'center';
            ctx.direction = 'ltr';
            ctx.fillStyle = theme.text;
            ctx.font = '700 ' + (isStory ? 34 : 26) + 'px Vazirmatn, sans-serif';
            if (hasPhone && hasSocial) {
                ctx.fillText(this.toDigits(this.phone.trim()) + '   |   ' + this.social.trim(), W / 2, contactY, W - padX * 2);
            } else if (hasPhone) {
                ctx.fillText(this.toDigits(this.phone.trim()), W / 2, contactY, W - padX * 2);
            } else if (hasSocial) {
                ctx.fillText(this.social.trim(), W / 2, contactY, W - padX * 2);
            } else {
                ctx.direction = 'rtl';
                ctx.fillStyle = theme.muted;
                ctx.font = '600 ' + (isStory ? 28 : 22) + 'px Vazirmatn, sans-serif';
                ctx.fillText('قیمت‌ها بر اساس آخرین نرخ ثبت‌شده بازار تنظیم شده‌اند', W / 2, contactY, W - padX * 2);
            }

            // Subtle watermark
            if (this.showWatermark) {
                ctx.direction = 'ltr';
                ctx.textAlign = 'center';
                ctx.fillStyle = theme.muted;
                ctx.globalAlpha = 0.72;
                ctx.font = '600 ' + (isStory ? 24 : 19) + 'px Vazirmatn, sans-serif';
                ctx.fillText('talalive.ir', W / 2, H - (isStory ? 90 : 56));
                ctx.globalAlpha = 1;
            }
        },

        getFileName() {
            return 'gold-rate-' + this.format + '-' + (new Date().toISOString().slice(0, 10)) + '.png';
        },

        downloadImage() {
            var canvas = this.$refs.storyCanvas;
            if (!canvas || this.isExporting) return;
            this.isExporting = true;
            this.renderCanvas();
            var self = this;
            var fileName = this.getFileName();
            if (canvas.toBlob) {
                canvas.toBlob(function(blob) {
                    if (blob) {
                        var url = URL.createObjectURL(blob);
                        var a = document.createElement('a');
                        a.href = url;
                        a.download = fileName;
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        setTimeout(function() { URL.revokeObjectURL(url); }, 1500);
                        self.flashFeedback('تصویر استوری با موفقیت دانلود شد.');
                    }
                    self.isExporting = false;
                }, 'image/png');
            } else {
                var a = document.createElement('a');
                a.href = canvas.toDataURL('image/png');
                a.download = fileName;
                a.click();
                this.flashFeedback('تصویر استوری با موفقیت دانلود شد.');
                this.isExporting = false;
            }
        },

        shareImage() {
            var canvas = this.$refs.storyCanvas;
            if (!canvas || !canvas.toBlob || !this.canNativeShare) return;
            this.renderCanvas();
            var self = this;
            canvas.toBlob(function(blob) {
                if (!blob) return;
                var file = new File([blob], self.getFileName(), { type: 'image/png' });
                if (navigator.canShare({ files: [file] })) {
                    navigator.share({
                        files: [file],
                        title: self.shopName || 'نرخ روز طلا'
                    }).catch(function() {});
                } else {
                    self.downloadImage();
                }
            }, 'image/png');
        },

        flashFeedback(msg) {
            this.feedbackMsg = msg;
            var self = this;
            setTimeout(function() {
                if (self.feedbackMsg === msg) self.feedbackMsg = '';
            }, 3500);
        }
    };
}
</script>
@endpush
