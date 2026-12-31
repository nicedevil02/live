@extends('layouts.public')

@section('title', 'تعرفه و قیمت تابلو هوشمند طلا فروشی | طلالایو')
@section('meta_description', 'تعرفه شفاف و قیمت اشتراک تابلوی هوشمند طلا فروشی طلالایو بدون خرید سخت‌افزار و مینی‌کیس، با ۱۴ روز تست رایگان و پشتیبانی کامل.')
@section('canonical', 'https://talalive.ir/pricing')

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "Product",
      "name": "اشتراک سامانه تابلوی هوشمند طلافروشی و طلا فروشی طلالایو",
      "description": "سامانه ابری نمایش زنده نرخ طلا و ویترین جواهرات روی تلویزیون مغازه طلا فروشی بدون مینی‌کیس",
      "offers": {
        "@@type": "AggregateOffer",
        "priceCurrency": "IRR",
        "lowPrice": "0",
        "highPrice": "47000000",
        "offerCount": "4"
      }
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
          "name": "تعرفه‌ها و قیمت تابلو طلا فروشی",
          "item": "https://talalive.ir/pricing"
        }
      ]
    }
  ]
}
</script>
@endsection

@section('content')
@php
    $pricingOffer = \App\Models\SpecialOffer::active();
    $hasPricingOffer = $pricingOffer
        && $pricingOffer->show_pricing
        && ($pricingOffer->target_plan_slug ?: '12-months') === '12-months'
        && $pricingOffer->formattedTargetPrice()
        && $pricingOffer->isAvailableForUser(auth()->user());
    $pricingOfferCode = $hasPricingOffer ? $pricingOffer->normalizedCouponCode() : '';
    $pricingOfferEndsIso = $hasPricingOffer ? $pricingOffer->endsAtIso() : null;
    $pricingOfferMonthly = $hasPricingOffer && $pricingOffer->monthlyTargetPrice(12)
        ? \App\Models\SpecialOffer::faDigits(number_format((int) (round($pricingOffer->monthlyTargetPrice(12) / 1000) * 1000)))
        : null;
    $pricingAnnualCtaUrl = auth()->check()
        ? ($hasPricingOffer && $pricingOfferCode !== '' ? route('admin.subscription.index', ['coupon' => $pricingOfferCode]) : route('admin.subscription.index'))
        : route('admin.register');
@endphp
@if($hasPricingOffer)
<script>
    (function() {
        function initPricingOfferHelpers() {
            if (window.__tlOfferHelpersReady) return;
            window.__tlOfferHelpersReady = true;
            document.addEventListener('click', function(ev) {
                var t = ev.target;
                while (t && t !== document) {
                    if (t.getAttribute && t.getAttribute('data-tl-copy')) {
                        var code = t.getAttribute('data-tl-copy') || '';
                        var lbl = t.querySelector('[data-tl-copy-label]');
                        var orig = lbl ? lbl.textContent : '';
                        var done = function() { if (!lbl) return; lbl.textContent = 'کپی شد'; setTimeout(function() { lbl.textContent = orig; }, 1800); };
                        if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(code).then(done).catch(done); } else { done(); }
                        return;
                    }
                    t = t.parentNode;
                }
            });
            var pad2 = function(n) { return n < 10 ? '0' + n : String(n); };
            var tick = function() {
                var nodes = document.querySelectorAll('[data-tl-countdown]');
                var now = Date.now();
                for (var i = 0; i < nodes.length; i++) {
                    var el = nodes[i];
                    var target = Date.parse(el.getAttribute('data-tl-countdown') || '');
                    if (!target) continue;
                    var diff = Math.floor((target - now) / 1000);
                    if (diff <= 0) { el.textContent = '00:00:00'; continue; }
                    var d = Math.floor(diff / 86400);
                    var h = Math.floor((diff % 86400) / 3600);
                    var m = Math.floor((diff % 3600) / 60);
                    var s = diff % 60;
                    el.textContent = (d > 0 ? d + 'd ' + pad2(h) : pad2(h)) + ':' + pad2(m) + ':' + pad2(s);
                }
            };
            tick();
            setInterval(tick, 1000);
        }
        if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', initPricingOfferHelpers); } else { initPricingOfferHelpers(); }
    })();
</script>
@endif
<div class="py-10 sm:py-16 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto space-y-14 sm:space-y-16">

    {{-- هدر صفحه تعرفه‌ها --}}
    <header class="text-center space-y-4 max-w-3xl mx-auto tl-reveal">
        <span class="block text-sm font-semibold tl-wc-gold">تعرفه‌های شفاف طلالایو</span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tl-wc-ink leading-tight tracking-tight">
            تعرفه و قیمت تابلو طلا فروشی
        </h1>
        <p class="tl-wc-secondary text-sm sm:text-base lg:text-lg leading-relaxed max-w-2xl mx-auto">
            بدون هیچ هزینه سخت‌افزاری یا خرید مینی‌کیس؛ با همان تلویزیون مغازه شروع کنید و پس از ارزیابی کامل اشتراک را فعال نمایید.
        </p>
        <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('admin.register') }}" class="min-h-11 inline-flex items-center gap-2 px-6 py-2.5 tl-wc-btn-primary text-xs sm:text-sm font-bold">
                <span>شروع تست رایگان ۱۴ روزه</span>
                @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-4 h-4'])
            </a>
            <a href="{{ route('display.tv') }}" class="min-h-11 inline-flex items-center gap-2 px-5 py-2.5 tl-wc-btn-ghost text-xs sm:text-sm font-semibold">
                @include('partials.ui-icon', ['name' => 'tv', 'class' => 'w-4 h-4 tl-wc-gold'])
                <span>اتصال به تلویزیون (/tv)</span>
            </a>
        </div>
    </header>

    {{-- بنر تست رایگان ۱۴ روزه --}}
    <section class="max-w-6xl mx-auto tl-wc-card-subtle p-6 sm:p-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 tl-reveal">
        <div class="flex items-start gap-4 text-right">
            <div class="w-11 h-11 rounded-xl tl-wc-card flex items-center justify-center shrink-0 tl-wc-gold">
                @include('partials.ui-icon', ['name' => 'gift', 'class' => 'w-5 h-5'])
            </div>
            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-base sm:text-lg font-bold tl-wc-ink">
                        ۱۴ روز مهلت تست رایگان برای کلیه طلافروشان
                    </h2>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold tl-wc-tag">
                        بدون نیاز به کارت بانکی
                    </span>
                </div>
                <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed max-w-2xl">
                    تابلوی اختصاصی گالری خود را با تمام امکانات، فرمول‌ساز سود و اسلایدشوی ویترین روی تلویزیون مغازه راه‌اندازی کنید و به مدت ۱۴ روز رایگان ارزیابی فرمایید.
                </p>
            </div>
        </div>

        <a href="{{ route('admin.register') }}" class="w-full md:w-auto min-h-11 px-6 py-2.5 tl-wc-btn-primary font-bold text-xs inline-flex items-center justify-center gap-2 shrink-0">
            <span>دریافت حساب رایگان</span>
            @include('partials.ui-icon', ['name' => 'arrow-left', 'class' => 'w-4 h-4'])
        </a>
    </section>

    {{-- بخش پلن‌ها: سوییچر کشویی موبایل + گرید ۴ ستونه دسکتاپ با کارت سالانه تیره --}}
    <section x-data="{ mobilePlan: '12m', get segIdx() { return ({ '1m': 0, '3m': 1, '6m': 2, '12m': 3 })[this.mobilePlan] ?? 3; } }" class="max-w-6xl mx-auto space-y-8">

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
                    <div class="flex items-center justify-between gap-2">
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
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده تلویزیون 4K (حداکثر ۲ نمایشگر)</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>ویترین و اسلایدر محصولات</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی تلگرام و تلفنی</span></li>
                    </ul>
                    <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-3 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                        {{ auth()->check() ? 'انتخاب و خرید آنلاین' : 'شروع با تست رایگان' }}
                    </a>
                </div>

                <div x-show="mobilePlan === '3m'" x-cloak x-transition.opacity.duration.150ms class="tl-wc-card p-6 space-y-5">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-lg font-bold tl-wc-ink">اشتراک ۳ ماهه</h3>
                            <p class="text-xs tl-wc-muted mt-0.5">پلن فصلی با ثبات نرخ</p>
                        </div>
                        <span class="px-2.5 py-1 text-[11px] font-semibold tl-wc-tag">۱۵٪ صرفه‌جویی</span>
                    </div>
                    <div>
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-3xl font-bold tl-wc-ink tabular-nums">۱,۷۹۰,۰۰۰</span>
                            <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                        </div>
                        <div class="text-xs tl-wc-muted mt-1 tabular-nums">معادل ۵۹۶,۰۰۰ تومان / ماه</div>
                    </div>
                    <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده تلویزیون 4K (حداکثر ۲ نمایشگر)</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>ویترین و اسلایدر محصولات</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی تلگرام و تلفنی</span></li>
                    </ul>
                    <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-3 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                        {{ auth()->check() ? 'انتخاب و خرید آنلاین' : 'شروع با تست رایگان' }}
                    </a>
                </div>

                <div x-show="mobilePlan === '6m'" x-cloak x-transition.opacity.duration.150ms class="tl-wc-card p-6 space-y-5">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-lg font-bold tl-wc-ink">اشتراک ۶ ماهه</h3>
                            <p class="text-xs tl-wc-muted mt-0.5">پلن نیم‌سال با تخفیف</p>
                        </div>
                        <span class="px-2.5 py-1 text-[11px] font-semibold tl-wc-tag">۳۰٪ صرفه‌جویی</span>
                    </div>
                    <div>
                        <div class="flex items-baseline gap-1.5">
                            <span class="text-3xl font-bold tl-wc-ink tabular-nums">۲,۸۹۰,۰۰۰</span>
                            <span class="text-xs font-semibold tl-wc-muted">تومان</span>
                        </div>
                        <div class="text-xs tl-wc-muted mt-1 tabular-nums">معادل ۴۸۱,۰۰۰ تومان / ماه</div>
                    </div>
                    <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده تلویزیون 4K (حداکثر ۲ نمایشگر)</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>ویترین و اسلایدر محصولات</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پشتیبانی تلگرام و تلفنی</span></li>
                    </ul>
                    <a href="{{ auth()->check() ? route('admin.subscription.index') : route('admin.register') }}" class="w-full min-h-11 py-3 px-4 tl-wc-btn-ghost text-xs font-bold flex items-center justify-center">
                        {{ auth()->check() ? 'انتخاب و خرید آنلاین' : 'شروع با تست رایگان' }}
                    </a>
                </div>

                <div x-show="mobilePlan === '12m'" x-transition.opacity.duration.150ms class="tl-wc-card-featured p-6 space-y-5">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h3 class="text-xl font-bold">اشتراک سالانه</h3>
                            <p class="text-xs tl-wc-feat-gold font-semibold mt-0.5">{{ $hasPricingOffer ? $pricingOffer->title : 'بیشترین صرفه‌جویی اقتصادی' }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $hasPricingOffer ? 'bg-amber-400 text-stone-950' : 'border tl-wc-feat-divider' }}" @if($hasPricingOffer) style="background:#f5c767;color:#141312;" @endif>
                            {{ $hasPricingOffer ? $pricingOffer->badge_text : '۳۶۵ روز' }}
                        </span>
                    </div>
                    @if($hasPricingOffer)
                        <div class="space-y-2">
                            <div class="flex items-center gap-2 text-xs tl-wc-feat-muted tabular-nums">
                                <span style="text-decoration: line-through;">{{ $pricingOffer->formattedOriginalPrice() ?? '۴,۷۰۰,۰۰۰' }} تومان</span>
                            </div>
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-3xl font-bold tl-wc-feat-gold tabular-nums">{{ $pricingOffer->formattedTargetPrice() }}</span>
                                <span class="text-xs font-semibold tl-wc-feat-muted">تومان</span>
                            </div>
                            @if($pricingOfferMonthly)
                                <div class="text-[11px] tl-wc-feat-muted tabular-nums">معادل {{ $pricingOfferMonthly }} تومان / ماه با تخفیف ویژه</div>
                            @endif
                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                @if($pricingOfferEndsIso)
                                    <span style="display:inline-flex;align-items:center;padding:3px 9px;border-radius:8px;background:rgba(245,199,103,0.14);border:1px solid rgba(245,199,103,0.35);color:#f5c767;font-size:11.5px;font-weight:700;font-variant-numeric:tabular-nums;direction:ltr;" data-tl-countdown="{{ $pricingOfferEndsIso }}">--:--:--</span>
                                @endif
                                @if($pricingOfferCode !== '')
                                    <button type="button" data-tl-copy="{{ $pricingOfferCode }}" style="display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:8px;background:rgba(255,255,255,0.08);border:1px dashed rgba(245,199,103,0.55);color:#faf8f4;font-family:monospace;font-size:11.5px;font-weight:700;cursor:pointer;">
                                        <span dir="ltr">{{ $pricingOfferCode }}</span>
                                        <span style="font-family:Vazirmatn,sans-serif;font-size:10.5px;color:#f5c767;" data-tl-copy-label>کپی</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @else
                        <div>
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-3xl font-bold tl-wc-feat-gold tabular-nums">۴,۷۰۰,۰۰۰</span>
                                <span class="text-xs font-semibold tl-wc-feat-muted">تومان</span>
                            </div>
                            <div class="text-xs tl-wc-feat-muted mt-1 tabular-nums">تخفیف ۷۲ ساعت اول: ۳,۹۶۰,۰۰۰ تومان</div>
                            <div class="text-[11px] tl-wc-feat-muted mt-0.5 tabular-nums">معادل ۳۳۰,۰۰۰ تومان / ماه در بازه تخفیف</div>
                        </div>
                    @endif
                    <ul class="space-y-2.5 text-xs border-t tl-wc-feat-divider pt-4">
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>پخش زنده 4K (حداکثر ۲ نمایشگر)</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>ویترین و اسلایدر نامحدود</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>کارکرد هوشمند در قطعی اینترنت</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span class="font-bold">اولویت پشتیبانی و ضمانت بازگشت</span></li>
                    </ul>
                    <a href="{{ $pricingAnnualCtaUrl }}" class="w-full min-h-11 py-3 px-4 tl-wc-feat-btn text-xs font-bold flex items-center justify-center">
                        {{ auth()->check() ? ($hasPricingOffer ? $pricingOffer->cta_text : 'خرید سالانه و فعال‌سازی آنی') : 'ثبت‌نام و ۱۴ روز تست رایگان' }}
                    </a>
                </div>
            </div>
        </div>

        {{-- نمای دسکتاپ با Stagger + 3D Tilt --}}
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
                    <p class="text-xs tl-wc-secondary leading-relaxed">
                        مناسب بررسی و تست میدانی امکانات تابلوی هوشمند در مغازه.
                    </p>
                    <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده 4K (حداکثر ۲ نمایشگر)</span></li>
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
                    <p class="text-xs tl-wc-secondary leading-relaxed">
                        انتخاب فصلی با ثبات نرخ و دسترسی کامل به کلیه قابلیت‌ها.
                    </p>
                    <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده 4K (حداکثر ۲ نمایشگر)</span></li>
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
                    <p class="text-xs tl-wc-secondary leading-relaxed">
                        پلن نیم‌سال با تخفیف ویژه و ثبات کامل قیمت اشتراک.
                    </p>
                    <ul class="space-y-2.5 text-xs tl-wc-secondary tl-wc-border-t pt-4">
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-emerald shrink-0'])<span>پخش زنده 4K (حداکثر ۲ نمایشگر)</span></li>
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
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold {{ $hasPricingOffer ? 'font-bold' : 'border tl-wc-feat-divider' }}" @if($hasPricingOffer) style="background:#f5c767;color:#141312;" @endif>
                            {{ $hasPricingOffer ? $pricingOffer->badge_text : 'پیشنهاد سالانه' }}
                        </span>
                    </div>
                    @if($hasPricingOffer)
                        <div class="space-y-2">
                            <div class="text-xs tl-wc-feat-muted tabular-nums" style="text-decoration: line-through;">
                                {{ $pricingOffer->formattedOriginalPrice() ?? '۴,۷۰۰,۰۰۰' }} تومان
                            </div>
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-3xl font-bold tl-wc-feat-gold tabular-nums">{{ $pricingOffer->formattedTargetPrice() }}</span>
                                <span class="text-xs font-semibold tl-wc-feat-muted">تومان</span>
                            </div>
                            @if($pricingOfferMonthly)
                                <div class="text-[11px] tl-wc-feat-muted tabular-nums">معادل {{ $pricingOfferMonthly }} تومان / ماه</div>
                            @endif
                            <div class="flex flex-wrap items-center gap-1.5 pt-1">
                                @if($pricingOfferEndsIso)
                                    <span style="display:inline-flex;align-items:center;padding:3px 8px;border-radius:7px;background:rgba(245,199,103,0.14);border:1px solid rgba(245,199,103,0.35);color:#f5c767;font-size:11px;font-weight:700;font-variant-numeric:tabular-nums;direction:ltr;" data-tl-countdown="{{ $pricingOfferEndsIso }}">--:--:--</span>
                                @endif
                                @if($pricingOfferCode !== '')
                                    <button type="button" data-tl-copy="{{ $pricingOfferCode }}" style="display:inline-flex;align-items:center;gap:5px;padding:3px 8px;border-radius:7px;background:rgba(255,255,255,0.08);border:1px dashed rgba(245,199,103,0.55);color:#faf8f4;font-family:monospace;font-size:11px;font-weight:700;cursor:pointer;">
                                        <span dir="ltr">{{ $pricingOfferCode }}</span>
                                        <span style="font-family:Vazirmatn,sans-serif;font-size:10px;color:#f5c767;" data-tl-copy-label>کپی</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @else
                        <div>
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-3xl font-bold tl-wc-feat-gold tabular-nums">۴,۷۰۰,۰۰۰</span>
                                <span class="text-xs font-semibold tl-wc-feat-muted">تومان</span>
                            </div>
                            <div class="text-xs tl-wc-feat-muted mt-1 tabular-nums">تخفیف ۷۲ ساعت اول: ۳,۹۶۰,۰۰۰ تومان</div>
                            <div class="text-[11px] tl-wc-feat-muted mt-0.5 tabular-nums">معادل ۳۳۰,۰۰۰ تومان / ماه در بازه تخفیف</div>
                        </div>
                    @endif
                    <p class="text-xs tl-wc-feat-muted leading-relaxed">
                        {{ $hasPricingOffer ? $pricingOffer->title . '. بیشترین صرفه اقتصادی برای یک سال کامل همراه با اولویت پشتیبانی.' : 'بیشترین صرفه اقتصادی برای یک سال کامل همراه با اولویت پشتیبانی.' }}
                    </p>
                    <ul class="space-y-2.5 text-xs border-t tl-wc-feat-divider pt-4">
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>پخش زنده 4K (حداکثر ۲ نمایشگر)</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>فرمول‌ساز سود و مظنه</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>ویترین و اسلایدر نامحدود</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'check', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span>کارکرد هوشمند در قطعی اینترنت</span></li>
                        <li class="flex items-center gap-2">@include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-4 h-4 tl-wc-feat-gold shrink-0'])<span class="font-bold">ضمانت بازگشت وجه تا ۳۰ روز</span></li>
                    </ul>
                </div>
                <a href="{{ $pricingAnnualCtaUrl }}" class="w-full min-h-11 py-2.5 px-4 tl-wc-feat-btn text-xs font-bold flex items-center justify-center">
                    {{ auth()->check() ? ($hasPricingOffer ? $pricingOffer->cta_text : 'خرید سالانه و فعال‌سازی آنی') : 'ثبت‌نام و ۱۴ روز تست رایگان' }}
                </a>
            </div>

        </div>
    </section>

    {{-- کادر تضمین بازگشت وجه و امنیت پرداخت --}}
    <section class="max-w-5xl mx-auto tl-wc-card-subtle p-6 sm:p-7 flex flex-col md:flex-row items-start md:items-center justify-between gap-5 tl-reveal">
        <div class="flex items-start gap-4">
            <div class="w-11 h-11 rounded-xl tl-wc-card tl-wc-emerald flex items-center justify-center shrink-0">
                @include('partials.ui-icon', ['name' => 'shield', 'class' => 'w-5 h-5'])
            </div>
            <div class="space-y-1">
                <h2 class="text-sm sm:text-base font-bold tl-wc-ink">
                    ضمانت بازگشت وجه تا ۳۰ روز و حفظ روزهای باقیمانده
                </h2>
                <p class="text-xs sm:text-sm tl-wc-secondary leading-relaxed max-w-2xl">
                    در صورت تمدید پیش از موعد، تمام روزهای باقیمانده حفظ می‌شود. همچنین اگر در ماه اول از عملکرد تابلوی طلالایو رضایت نداشتید، بازگشت وجه مطابق شرایط پشتیبانی انجام می‌شود.
                </p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-semibold tl-wc-secondary shrink-0">
            <span>پرداخت امن با زیبال</span>
            <span>صدور فاکتور دیجیتال</span>
        </div>
    </section>

    {{-- راهنمای تفکیک هدف صفحه: امکانات فنی و ماشین‌حساب‌های رایگان --}}
    <section class="max-w-5xl mx-auto tl-wc-card-subtle p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs sm:text-sm tl-wc-secondary">
        <span>این صفحه ویژه <strong>مقایسه قیمت پلن‌ها، مهلت تست ۱۴ روزه و فعال‌سازی اشتراک</strong> (تا سقف ۲ نمایشگر) است.</span>
        <div class="flex flex-wrap items-center gap-3 font-bold shrink-0">
            <a href="{{ route('public.online-gold-price-board') }}" class="tl-wc-gold hover:underline">امکانات و ردیف‌های تابلو آنلاین</a>
            <span aria-hidden="true">|</span>
            <a href="{{ route('public.gold-calculator') }}" class="tl-wc-gold hover:underline">ابزارهای رایگان محاسبه طلا</a>
        </div>
    </section>

    {{-- بخش مقایسه با سایر راه‌حل‌ها --}}
    <section class="pt-10 tl-wc-border-t space-y-8 max-w-6xl mx-auto">
        <div class="text-center space-y-2 tl-reveal">
            <h2 class="text-xl sm:text-2xl font-bold tl-wc-ink tracking-tight">
                مقایسه شفاف طلالایو با سایر گزینه‌های بازار
            </h2>
            <p class="tl-wc-secondary text-xs sm:text-sm max-w-2xl mx-auto">
                پیش از تصمیم‌گیری، بررسی و مقایسه ویژگی‌ها، هزینه‌ها و معماری نرم‌افزارهای صنف طلا را مطالعه کنید:
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('public.compare.tabangohar') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-1 p-5 block space-y-2">
                <div class="text-xs tl-wc-gold font-semibold">مقایسه نرم‌افزار</div>
                <h3 class="text-sm font-bold tl-wc-ink">مقایسه با تابان گوهر</h3>
                <p class="text-xs tl-wc-secondary line-clamp-2 leading-relaxed">بررسی نیاز به مینی‌کیس، هزینه اولیه و امکانات تحت وب در برابر تابان گوهر.</p>
            </a>

            <a href="{{ route('public.compare.tgju-tv') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-2 p-5 block space-y-2">
                <div class="text-xs tl-wc-gold font-semibold">مقایسه تلویزیون نرخ</div>
                <h3 class="text-sm font-bold tl-wc-ink">مقایسه با TGJU TV</h3>
                <p class="text-xs tl-wc-secondary line-clamp-2 leading-relaxed">تفاوت سامانه ابری تخصصی طلافروشی با نسخه نمایش عمومی و رایگان شبکه اطلاع‌رسانی طلا.</p>
            </a>

            <a href="{{ route('public.compare.tablotala') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-3 p-5 block space-y-2">
                <div class="text-xs tl-wc-gold font-semibold">مقایسه اپلیکیشن</div>
                <h3 class="text-sm font-bold tl-wc-ink">مقایسه با تابلوی نرخ طلا</h3>
                <p class="text-xs tl-wc-secondary line-clamp-2 leading-relaxed">سامانه ابری تحت وب در برابر اپلیکیشن‌های اندرویدی نیازمند نصب و آپدیت دستی.</p>
            </a>

            <a href="{{ route('public.led-vs-smart-board') }}" data-tl-tilt class="tl-wc-card-link tl-tilt-card tl-reveal tl-stagger-4 p-5 block space-y-2">
                <div class="text-xs tl-wc-gold font-semibold">تحلیل اقتصادی TCO</div>
                <h3 class="text-sm font-bold tl-wc-ink">مقایسه هزینه با تابلوی LED</h3>
                <p class="text-xs tl-wc-secondary line-clamp-2 leading-relaxed">محاسبه هزینه‌های خرید ماژول، استهلاک، پاور و تعمیرات در افق ۳ ساله.</p>
            </a>
        </div>
    </section>

</div>
@endsection
