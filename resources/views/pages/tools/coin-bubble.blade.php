@extends('layouts.public')

@section('title', config('seo.pages.tools/coin-bubble.title'))
@section('meta_description', config('seo.pages.tools/coin-bubble.desc'))
@section('canonical', 'https://talalive.ir/tools/coin-bubble')

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "WebApplication",
      "name": "حباب سنج و محاسبه‌گر آنلاین ارزش ذاتی سکه طلا",
      "alternateName": [
        "حباب سنج سکه",
        "حباب گیر سکه",
        "ارزش ذاتی سکه",
        "محاسبه حباب سکه",
        "حباب سکه امامی",
        "حباب سکه بهار آزادی",
        "حباب ربع سکه"
      ],
      "url": "https://talalive.ir/tools/coin-bubble",
      "applicationCategory": "FinanceApplication",
      "operatingSystem": "All",
      "description": "ابزار تخصصی حباب سنج سکه و محاسبه‌گر لحظه‌ای ارزش ذاتی و حباب مثبت و منفی مسکوکات بهار آزادی بر اساس فرمول رسمی بانک مرکزی و نرخ روز طلا."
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
          "name": "حباب سنج سکه",
          "item": "https://talalive.ir/tools/coin-bubble"
        }
      ]
    },
    {
      "@@type": "FAQPage",
      "mainEntity": [
        {
          "@@type": "Question",
          "name": "ارزش ذاتی سکه چیست و چگونه با حباب سنج سکه محاسبه می‌شود؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "ارزش ذاتی سکه بهای طلای خام موجود در سکه بر اساس وزن دقیق، عیار ۹۰۰ (معادل ۲۱.۶ عیار) و نرخ روز طلای ۱۸ عیار بعلاوه هزینه حق ضرب مصوب بانک مرکزی است."
          }
        },
        {
          "@@type": "Question",
          "name": "تفاوت حباب سکه بهار آزادی طرح قدیم با سکه امامی چیست؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "وزن و عیار هر دو سکه دقیقاً یکسان است (۸.۱۳۳ گرم با عیار ۹۰۰). تفاوت قیمت و حباب ناشی از تقاضای بالاتر در بازار برای سکه امامی (طرح جدید) نسبت به سکه تمام بهار آزادی (طرح قدیم) است."
          }
        },
        {
          "@@type": "Question",
          "name": "چرا حباب ربع سکه همیشه از سکه تمام بالاتر است؟",
          "acceptedAnswer": {
            "@@type": "Answer",
            "text": "به دلیل قیمت اسمی پایین‌تر ربع سکه و تقاضای گسترده خریداران خرد و هدیه، حباب قیمتی ربع سکه در بازار بیشتر شده و گاهی به ۳۰ تا ۴۰ درصد قیمت کل آن می‌رسد."
          }
        }
      ]
    }
  ]
}
</script>
@endsection

@section('content')
<div class="relative py-8 sm:py-14 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto space-y-10 overflow-hidden">

    <div class="tl-ambient-gold absolute -top-8 left-1/2 -translate-x-1/2 w-[520px] h-[200px] rounded-full opacity-75" aria-hidden="true"></div>

    <div class="relative z-10">
        @include('partials.breadcrumb', [
            'items' => [
                ['title' => 'ابزارهای طلا', 'url' => route('public.gold-calculator')],
                ['title' => 'حباب سنج سکه'],
            ]
        ])
    </div>

    {{-- هدر صفحه با تعریف صریح موضوع در ۴۰ کلمه اول --}}
    <div class="relative z-10 text-center space-y-4 max-w-3xl mx-auto">
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full tl-glass-badge text-amber-800 dark:text-amber-300 text-xs font-bold">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            <span>فرمول رسمی اتحادیه طلا و مسکوکات بانک مرکزی • سال ۱۴۰۵</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-black text-stone-900 dark:text-stone-50 leading-tight">
            حباب سنج سکه و محاسبه‌گر هوشمند ارزش ذاتی انواع سکه طلا
        </h1>
        <p class="text-stone-600 dark:text-stone-300 text-sm sm:text-base leading-relaxed text-justify sm:text-center">
            حباب سنج سکه ابزاری برای محاسبه مابه‌التفاوت قیمت معامله‌شده مسکوکات در بازار با ارزش ذاتی طلای خام موجود در آن‌ها بر اساس وزن، عیار ۹۰۰ و نرخ لحظه‌ای طلای ۱۸ عیار است.
        </p>
        @if(!empty($hasRealRates))
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl tl-neu-inset text-xs text-stone-600 dark:text-stone-300">
                <span>نرخ مبنای طلای ۱۸ عیار در تابلوی طلالایو: <strong class="text-amber-700 dark:text-amber-400 tabular-nums">{{ number_format($rates['gold18']) }}</strong> تومان (بروزرسانی: {{ $lastUpdated }})</span>
            </div>
        @else
            @include('partials.rate-gate-notice', ['compact' => true])
        @endif
    </div>

    {{-- داده‌های محاسباتی سکه‌ها (فقط برای کاربران واردشده) --}}
    @php
        $hasLive = !empty($hasRealRates);
        $gold18Val = $hasLive ? (float) ($rates['gold18'] ?? 0) : 0.0;
        $coins = [
            [
                'id' => 'emami',
                'name' => 'سکه امامی (طرح جدید)',
                'weight' => 8.133,
                'equiv18k' => 8.133 * 1.2,
                'marketPrice' => $hasLive ? (float) ($rates['coin_emami'] ?? 0) : 0.0,
                'mintCost' => 200000,
            ],
            [
                'id' => 'bahar',
                'name' => 'سکه تمام بهار آزادی (طرح قدیم)',
                'weight' => 8.133,
                'equiv18k' => 8.133 * 1.2,
                'marketPrice' => $hasLive ? (float) ($rates['coin_bahar'] ?? 0) : 0.0,
                'mintCost' => 200000,
            ],
            [
                'id' => 'nim',
                'name' => 'نیم سکه بهار آزادی',
                'weight' => 4.066,
                'equiv18k' => 4.066 * 1.2,
                'marketPrice' => $hasLive ? (float) ($rates['coin_nim'] ?? $rates['coin_half'] ?? 0) : 0.0,
                'mintCost' => 150000,
            ],
            [
                'id' => 'rob',
                'name' => 'ربع سکه بهار آزادی',
                'weight' => 2.033,
                'equiv18k' => 2.033 * 1.2,
                'marketPrice' => $hasLive ? (float) ($rates['coin_rob'] ?? $rates['coin_quarter'] ?? 0) : 0.0,
                'mintCost' => 100000,
            ],
            [
                'id' => 'gerami',
                'name' => 'سکه گرمی بانک مرکزی',
                'weight' => 1.016,
                'equiv18k' => 1.016 * 1.2,
                'marketPrice' => $hasLive ? (float) ($rates['coin_gerami'] ?? 0) : 0.0,
                'mintCost' => 80000,
            ],
        ];
    @endphp

    @if($hasLive && $gold18Val > 0)
    {{-- کارت‌های ۵ گانه حباب سنج انواع سکه --}}
    <div class="relative z-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($coins as $c)
            @php
                $intrinsic = round($c['equiv18k'] * $gold18Val) + $c['mintCost'];
                $market = $c['marketPrice'];
                $bubbleAmount = $market > 0 ? ($market - $intrinsic) : 0;
                $bubblePercent = ($market > 0 && $intrinsic > 0) ? ($bubbleAmount / $intrinsic) * 100 : 0;
            @endphp
            <div class="rounded-3xl {{ $c['id'] === 'emami' ? 'tl-neu-card-gold' : 'tl-neu-card' }} p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-black text-stone-900 dark:text-stone-50 text-base">{{ $c['name'] }}</h3>
                    <span class="text-xs px-2.5 py-1 rounded-lg tl-neu-inset text-amber-700 dark:text-amber-400 font-bold tabular-nums">
                        {{ $c['weight'] }}g
                    </span>
                </div>

                <div class="space-y-2.5 pt-3 border-t border-stone-300/60 dark:border-stone-800 text-xs">
                    <div class="flex justify-between text-stone-600 dark:text-stone-400">
                        <span>قیمت روز معامله در بازار:</span>
                        <strong class="text-stone-900 dark:text-stone-50 text-sm tabular-nums">{{ $market > 0 ? number_format($market) . ' تومان' : 'ثبت نشده' }}</strong>
                    </div>
                    <div class="flex justify-between text-stone-600 dark:text-stone-400">
                        <span>ارزش ذاتی طلای خالص:</span>
                        <span class="text-stone-700 dark:text-stone-300 font-semibold tabular-nums">{{ number_format($intrinsic) }} تومان</span>
                    </div>
                    <div class="flex justify-between items-center pt-2.5 border-t border-dashed border-stone-300/60 dark:border-stone-700">
                        <span class="font-bold text-stone-700 dark:text-stone-300">مبلغ حباب سکه:</span>
                        <span class="font-black tabular-nums {{ $bubbleAmount >= 0 ? 'text-rose-700 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }}">
                            {{ $market > 0 ? (($bubbleAmount >= 0 ? '+' : '') . number_format($bubbleAmount) . ' تومان') : '---' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="font-bold text-stone-700 dark:text-stone-300">درصد حباب قیمتی:</span>
                        <span class="px-2.5 py-1 rounded-xl text-xs font-black tabular-nums tl-neu-inset {{ $bubblePercent > 10 ? 'text-rose-700 dark:text-rose-400' : 'text-emerald-700 dark:text-emerald-400' }}">
                            {{ $market > 0 ? number_format($bubblePercent, 1) . '%' : '---' }}
                        </span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    @else
    <div class="relative z-10">
        @include('partials.rate-gate-notice', [
            'note' => 'برای مشاهده قیمت و حباب لحظه‌ای ۵ نوع سکه بانکی وارد حساب شوید. در کادر زیر می‌توانید محاسبه را به‌صورت دستی انجام دهید.'
        ])
    </div>
    @endif

    {{-- شاسی محاسبه‌گر تعاملی حباب گیر دستی --}}
    <div x-data="{
        gold18Rate: {{ $hasLive && $gold18Val > 0 ? $gold18Val : "''" }},
        selectedWeight: 8.133,
        marketPrice: {{ $hasLive && $coins[0]['marketPrice'] > 0 ? $coins[0]['marketPrice'] : "''" }},
        mintCost: 200000,
        coinTitle: 'سکه امامی',

        setCoin(title, weight, cost, defPrice) {
            this.coinTitle = title;
            this.selectedWeight = weight;
            this.mintCost = cost;
            if (defPrice !== '' && defPrice !== null && Number(defPrice) > 0) {
                this.marketPrice = defPrice;
            }
        },

        get intrinsicValue() {
            const w = parseFloat(this.selectedWeight) || 0;
            const r = parseFloat(this.gold18Rate) || 0;
            const c = parseFloat(this.mintCost) || 0;
            if (r <= 0) return 0;
            return Math.round((w * 1.2 * r) + c);
        },
        get bubbleToman() {
            const m = parseFloat(this.marketPrice) || 0;
            if (m <= 0 || this.intrinsicValue <= 0) return 0;
            return Math.round(m - this.intrinsicValue);
        },
        get bubblePercent() {
            const m = parseFloat(this.marketPrice) || 0;
            if (m <= 0 || this.intrinsicValue <= 0) return '0.0';
            return ((this.bubbleToman / this.intrinsicValue) * 100).toFixed(1);
        },
        formatNumber(num) {
            return (Number(num) || 0).toLocaleString('fa-IR');
        }
    }" class="relative z-10 rounded-3xl tl-neu-card p-6 sm:p-10 space-y-8">
        
        <div class="border-b border-stone-300/60 dark:border-stone-800 pb-4">
            <h2 class="text-xl sm:text-2xl font-black text-stone-900 dark:text-stone-50 flex items-center gap-2.5">
                <span class="w-10 h-10 rounded-2xl tl-neu-icon-orb flex items-center justify-center text-amber-700 dark:text-amber-400 shrink-0">
                    @include('partials.ui-icon', ['name' => 'coin', 'class' => 'w-5 h-5'])
                </span>
                <span>ماشین‌حساب هوشمند و حباب گیر دستی انواع سکه طلا</span>
            </h2>
            <p class="text-xs sm:text-sm text-stone-600 dark:text-stone-400 mt-1.5">
                سکه مورد نظر خود را انتخاب کرده و ارقام قیمت بازار را وارد کنید تا ارزش ذاتی و حباب محاسبه شود:
            </p>
        </div>

        {{-- ریل انتخابگر برای ۵ نوع سکه --}}
        <div class="p-1.5 rounded-2xl tl-neu-track grid grid-cols-2 sm:grid-cols-5 gap-2">
            <button type="button" @click="setCoin('سکه امامی', 8.133, 200000, {{ $hasLive && $coins[0]['marketPrice'] > 0 ? $coins[0]['marketPrice'] : "''" }})"
                    :class="selectedWeight === 8.133 && coinTitle === 'سکه امامی' ? 'tl-btn-bullion font-black' : 'text-stone-700 dark:text-stone-300 font-bold hover:text-amber-700 dark:hover:text-amber-400'"
                    class="min-h-11 py-2.5 px-3 rounded-xl text-xs transition-all cursor-pointer inline-flex items-center justify-center">
                سکه امامی
            </button>
            <button type="button" @click="setCoin('سکه بهار آزادی', 8.133, 200000, {{ $hasLive && $coins[1]['marketPrice'] > 0 ? $coins[1]['marketPrice'] : "''" }})"
                    :class="selectedWeight === 8.133 && coinTitle === 'سکه بهار آزادی' ? 'tl-btn-bullion font-black' : 'text-stone-700 dark:text-stone-300 font-bold hover:text-amber-700 dark:hover:text-amber-400'"
                    class="min-h-11 py-2.5 px-3 rounded-xl text-xs transition-all cursor-pointer inline-flex items-center justify-center">
                تمام بهار آزادی
            </button>
            <button type="button" @click="setCoin('نیم سکه', 4.066, 150000, {{ $hasLive && $coins[2]['marketPrice'] > 0 ? $coins[2]['marketPrice'] : "''" }})"
                    :class="selectedWeight === 4.066 ? 'tl-btn-bullion font-black' : 'text-stone-700 dark:text-stone-300 font-bold hover:text-amber-700 dark:hover:text-amber-400'"
                    class="min-h-11 py-2.5 px-3 rounded-xl text-xs transition-all cursor-pointer inline-flex items-center justify-center">
                نیم سکه
            </button>
            <button type="button" @click="setCoin('ربع سکه', 2.033, 100000, {{ $hasLive && $coins[3]['marketPrice'] > 0 ? $coins[3]['marketPrice'] : "''" }})"
                    :class="selectedWeight === 2.033 ? 'tl-btn-bullion font-black' : 'text-stone-700 dark:text-stone-300 font-bold hover:text-amber-700 dark:hover:text-amber-400'"
                    class="min-h-11 py-2.5 px-3 rounded-xl text-xs transition-all cursor-pointer inline-flex items-center justify-center">
                ربع سکه
            </button>
            <button type="button" @click="setCoin('سکه گرمی', 1.016, 80000, {{ $hasLive && $coins[4]['marketPrice'] > 0 ? $coins[4]['marketPrice'] : "''" }})"
                    :class="selectedWeight === 1.016 ? 'tl-btn-bullion font-black' : 'text-stone-700 dark:text-stone-300 font-bold hover:text-amber-700 dark:hover:text-amber-400'"
                    class="min-h-11 py-2.5 px-3 rounded-xl text-xs transition-all cursor-pointer col-span-2 sm:col-span-1 inline-flex items-center justify-center">
                سکه گرمی
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="space-y-2">
                <label for="gold18-rate-input" class="block text-xs font-bold text-stone-700 dark:text-stone-300">قیمت هر گرم طلای ۱۸ عیار خام (تومان):</label>
                <input id="gold18-rate-input" type="number" step="1000" x-model.number="gold18Rate" placeholder="نرخ هر گرم ۱۸ عیار را وارد کنید" class="min-h-11 w-full px-4 py-3 rounded-2xl tl-neu-inset text-stone-900 dark:text-stone-50 font-bold text-base tabular-nums focus:outline-none">
            </div>
            <div class="space-y-2">
                <label for="market-price-input" class="block text-xs font-bold text-stone-700 dark:text-stone-300">قیمت معامله سکه در بازار (تومان):</label>
                <input id="market-price-input" type="number" step="10000" x-model.number="marketPrice" placeholder="قیمت معامله سکه را وارد کنید" class="min-h-11 w-full px-4 py-3 rounded-2xl tl-neu-inset text-stone-900 dark:text-stone-50 font-bold text-base tabular-nums focus:outline-none">
            </div>
        </div>

        {{-- نمایشگر سخت‌افزاری OLED نتایج تحلیل زنده حباب گیر --}}
        <div class="tl-oled-readout rounded-3xl p-6 sm:p-8">
            <div class="tl-screen-glare absolute inset-0" aria-hidden="true"></div>
            <div class="relative z-10 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
                <div class="space-y-1.5">
                    <div class="text-xs text-stone-400 font-semibold">ارزش ذاتی طلای سکه:</div>
                    <div class="text-xl font-black text-stone-50 tabular-nums" x-text="formatNumber(intrinsicValue) + ' تومان'"></div>
                </div>
                <div class="space-y-1.5 border-y sm:border-y-0 sm:border-x border-white/15 py-4 sm:py-0">
                    <div class="text-xs text-stone-400 font-semibold">مبلغ حباب سکه:</div>
                    <div class="text-xl font-black tabular-nums" :class="bubbleToman >= 0 ? 'text-rose-400' : 'text-emerald-400'" x-text="(bubbleToman >= 0 ? '+' : '') + formatNumber(bubbleToman) + ' تومان'"></div>
                </div>
                <div class="space-y-1.5">
                    <div class="text-xs text-stone-400 font-semibold">درصد حباب بازار:</div>
                    <div class="text-2xl font-black tabular-nums" :class="bubblePercent > 10 ? 'text-rose-400' : 'text-emerald-400'" x-text="bubblePercent + '%'"></div>
                </div>
            </div>
        </div>

    </div>

    {{-- ۵ زیربخش تحلیلی برای هر نوع سکه --}}
    <section class="space-y-6">
        <div class="text-center space-y-3">
            <h2 class="text-2xl sm:text-3xl font-black text-stone-900 dark:text-white">
                ارزش ذاتی و حباب ۵ نوع سکه معتبر بازار طلا در سال ۱۴۰۵
            </h2>
            <p class="text-stone-500 dark:text-stone-400 text-xs sm:text-sm max-w-3xl mx-auto">
                بررسی ویژگی‌های فنی، وزن، عیار و دلایل تشکیل حباب در هر یک از انواع مسکوکات قانونی ضرب بانک مرکزی:
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- ۱. سکه امامی --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 space-y-3 shadow-sm">
                <span class="px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-700 dark:text-amber-400 text-[11px] font-bold">بیشترین نقدشوندگی</span>
                <h3 class="text-base font-black text-stone-900 dark:text-white">۱. سکه امامی (طرح جدید)</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    سکه تمام بهار آزادی طرح جدید (امامی) با وزن دقیق <strong>۸.۱۳۳ گرم</strong> و عیار <strong>۹۰۰ در هزار</strong> ضرب می‌شود. به دلیل رتبه اول نقدشوندگی و مبنا بودن در معاملات آتی بورس کالا، تقاضای سوداگری بالایی دارد و حباب آن در دوره‌های نوسان ارز به سرعت افزایش می‌یابد.
                </p>
                <div class="pt-2 text-[11px] text-stone-400 font-mono border-t border-stone-100 dark:border-stone-800">
                    معادل ۱۸ عیار: ۹.۷۵۹۶ گرم طلای خام
                </div>
            </div>

            {{-- ۲. سکه بهار آزادی طرح قدیم --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 space-y-3 shadow-sm">
                <span class="px-2.5 py-1 rounded-full bg-stone-100 dark:bg-stone-800 text-stone-600 dark:text-stone-300 text-[11px] font-bold">حباب کمتر و منطقی</span>
                <h3 class="text-base font-black text-stone-900 dark:text-white">۲. سکه بهار آزادی (طرح قدیم)</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    وزن و عیار سکه طرح قدیم دقیقاً مطابق سکه امامی (۸.۱۳۳ گرم با عیار ۹۰۰) است. اما به دلیل عدم پذیرش در قراردادهای آتی و تقاضای کمتر صرافی‌ها، حباب قیمتی بسیار پایین‌تری نسبت به سکه امامی دارد و برای سرمایه‌گذاران بلندمدت طلای فیزیکی انتخابی اقتصادی‌تر است.
                </p>
                <div class="pt-2 text-[11px] text-stone-400 font-mono border-t border-stone-100 dark:border-stone-800">
                    معادل ۱۸ عیار: ۹.۷۵۹۶ گرم طلای خام
                </div>
            </div>

            {{-- ۳. نیم سکه بهار آزادی --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 space-y-3 shadow-sm">
                <span class="px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-700 dark:text-amber-400 text-[11px] font-bold">تقاضای نیمه‌سنگین</span>
                <h3 class="text-base font-black text-stone-900 dark:text-white">۳. نیم سکه بهار آزادی</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    وزن نیم سکه <strong>۴.۰۶۶ گرم</strong> با عیار ۹۰۰ است. به دلیل قیمت کل متعادل‌تر نسبت به سکه تمام، خریداران خانوادگی برای پس‌انداز یا پرداخت مهریه و دیون از آن استفاده می‌کنند. درصد حباب آن معمولاً در محدوده متوسط بازار قرار دارد.
                </p>
                <div class="pt-2 text-[11px] text-stone-400 font-mono border-t border-stone-100 dark:border-stone-800">
                    معادل ۱۸ عیار: ۴.۸۷۹۲ گرم طلای خام
                </div>
            </div>

            {{-- ۴. ربع سکه بهار آزادی --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 space-y-3 shadow-sm">
                <span class="px-2.5 py-1 rounded-full bg-rose-500/10 text-rose-600 dark:text-rose-400 text-[11px] font-bold">بیشترین درصد حباب</span>
                <h3 class="text-base font-black text-stone-900 dark:text-white">۴. ربع سکه بهار آزادی</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    با وزن <strong>۲.۰۳۳ گرم</strong> و عیار ۹۰۰، پرطرفدارترین سکه برای هدیه و خرید اقشار متوسط به شمار می‌رود. به دلیل قیمت ورودی پایین، در تکانه‌های تورمی حباب آن گاهی از ۳۵٪ ارزش ذاتی نیز فراتر می‌رود که استفاده از یک <strong>حباب گیر دقیق</strong> را ضروری می‌کند.
                </p>
                <div class="pt-2 text-[11px] text-stone-400 font-mono border-t border-stone-100 dark:border-stone-800">
                    معادل ۱۸ عیار: ۲.۴۳۹۶ گرم طلای خام
                </div>
            </div>

            {{-- ۵. سکه گرمی بانک مرکزی --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 space-y-3 shadow-sm sm:col-span-2 lg:col-span-1">
                <span class="px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-700 dark:text-amber-400 text-[11px] font-bold">بسته‌بندی امنیتی</span>
                <h3 class="text-base font-black text-stone-900 dark:text-white">۵. سکه گرمی بانک مرکزی</h3>
                <p class="text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    سبک‌ترین مسکوک رسمی کشور با وزن <strong>۱.۰۱۶ گرم</strong> و عیار ۲۱.۶ (۹۰۰). این سکه در بسته‌بندی هولوگرام‌دار وکیوم ضرب می‌شود و نسبت به وزن ناچیز خود، حباب درصدی قابل‌توجهی را به دلیل هزینه بسته‌بندی و تقاضای کادویی ثبت می‌کند.
                </p>
                <div class="pt-2 text-[11px] text-stone-400 font-mono border-t border-stone-100 dark:border-stone-800">
                    معادل ۱۸ عیار: ۱.۲۱۹۲ گرم طلای خام
                </div>
            </div>
        </div>
    </section>

    {{-- بنر فراخوان میانی --}}
    @include('partials.cta-inline', [
        'title' => 'نمایش لحظه‌ای نرخ سکه و حباب بازار روی تلویزیون مغازه',
        'subtitle' => 'دیگر نیاز به چک کردن دستی قیمت‌ها نیست. با اتصال تابلوی هوشمند طلالایو به تلویزیون ویترین، نرخ زنده ۵ سکه به همراه قیمت طلا خودکار بروزرسانی می‌شود.',
        'buttonText' => 'تست رایگان ۱۴ روزه تابلوی طلالایو',
        'buttonUrl' => route('admin.register'),
        'secondaryText' => 'بررسی امکانات تابلوی هوشمند',
        'secondaryUrl' => route('public.smart-gold-board'),
    ])

    {{-- توضیحات فرمول و راهنمای علمی --}}
    <div class="tl-neu-card rounded-3xl p-6 sm:p-8 space-y-4 text-xs sm:text-sm text-stone-600 dark:text-stone-300 leading-relaxed">
        <h2 class="font-black text-stone-900 dark:text-white text-lg flex items-center gap-2">
            <x-ui-icon name="scale" class="w-5 h-5 text-amber-700 dark:text-amber-400 shrink-0" />
            <span>فرمول رسمی محاسبه ارزش ذاتی سکه در بازار زرگران</span>
        </h2>
        <p>
            عیار تمامی مسکوکات بهار آزادی (تمام، نیم، ربع و گرمی) <strong>۹۰۰ در هزار (۲۱.۶ عیار)</strong> است. از آنجا که پایه نرخ‌گذاری روز در بازار طلا <strong>طلای ۱۸ عیار (۷۵۰ در هزار)</strong> می‌باشد، معادل طلای ۱۸ عیار هر سکه با ضریب تبدیل <code>۹۰۰ ÷ ۷۵۰ = ۱.۲</code> محاسبه می‌شود:
        </p>
        <div class="p-4 rounded-2xl tl-neu-inset font-mono text-xs text-amber-700 dark:text-amber-400 leading-loose" dir="ltr">
            ارزش ذاتی سکه = (وزن سکه × ۱.۲ × نرخ روز طلای ۱۸ عیار) + حق ضرب بانک مرکزی
        </div>
        <p class="pt-2">
            برای مطالعه راهنمای جامع فرمول و نحوه تفکیک محاسبات با انس جهانی، مقاله تخصصی <a href="{{ route('public.guides.show', 'how-to-calculate-coin-bubble') }}" class="text-amber-700 dark:text-amber-400 font-bold hover:underline">فرمول محاسبه حباب سکه امامی و بهار آزادی</a> را مطالعه نمایید.
        </p>
    </div>

    {{-- سوالات متداول درباره حباب سنج --}}
    <div class="tl-neu-card p-6 sm:p-10 rounded-3xl space-y-4">
        <h2 class="font-black text-stone-900 dark:text-white text-lg flex items-center gap-2">
            <x-ui-icon name="book" class="w-5 h-5 text-amber-700 dark:text-amber-400 shrink-0" />
            <span>پرسش‌های متداول درباره حباب سنج و حباب مسکوکات</span>
        </h2>
        
        <div class="space-y-3 pt-2">
            <details class="group p-5 rounded-2xl tl-neu-inset">
                <summary class="font-bold text-stone-900 dark:text-white text-xs sm:text-sm cursor-pointer list-none flex items-center justify-between">
                    <span>حباب گیر سکه دقیقاً چه کاری انجام می‌دهد؟</span>
                    <x-ui-icon name="chevron-down" class="w-4 h-4 text-stone-500 transition-transform group-open:rotate-180" />
                </summary>
                <p class="mt-2 text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    یک حباب گیر آنلاین ارزش واقعی طلای موجود در سکه را بر اساس وزن و عیار از قیمت بازاری آن تفکیک می‌کند تا خریدار بداند چه مبلغی بابت طلای واقعی و چه مبلغی صرفاً بابت هیجان و ریسک تقاضا پرداخت می‌کند.
                </p>
            </details>

            <details class="group p-5 rounded-2xl tl-neu-inset">
                <summary class="font-bold text-stone-900 dark:text-white text-xs sm:text-sm cursor-pointer list-none flex items-center justify-between">
                    <span>آیا خرید سکه با حباب منفی امکان‌پذیر است؟</span>
                    <x-ui-icon name="chevron-down" class="w-4 h-4 text-stone-500 transition-transform group-open:rotate-180" />
                </summary>
                <p class="mt-2 text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    در مواقع رکود شدید یا افت ناگهانی تقاضا، ممکن است قیمت معامله سکه به زیر ارزش ذاتی طلای خام آن برسد که در این حالت حباب منفی شکل می‌گیرد و نشان‌دهنده ارزندگی بالای خرید نسبت به طلای خام است.
                </p>
            </details>

            <details class="group p-5 rounded-2xl tl-neu-inset">
                <summary class="font-bold text-stone-900 dark:text-white text-xs sm:text-sm cursor-pointer list-none flex items-center justify-between">
                    <span>چگونه نرخ‌های زنده سکه را روی تلویزیون مغازه نمایش دهیم؟</span>
                    <x-ui-icon name="chevron-down" class="w-4 h-4 text-stone-500 transition-transform group-open:rotate-180" />
                </summary>
                <p class="mt-2 text-xs text-stone-600 dark:text-stone-400 leading-relaxed">
                    با عضویت در سامانه <a href="{{ route('public.smart-gold-board') }}" class="text-amber-700 dark:text-amber-400 font-bold hover:underline">تابلوی هوشمند طلالایو</a>، بدون نیاز به کامپیوتر یا دستگاه اضافه، می‌توانید آدرس اینترنتی اختصاصی تابلوی خود را در مرورگر تلویزیون باز کرده و نرخ‌های آنی را نمایش دهید.
                </p>
            </details>
        </div>
    </div>

    {{-- بخش مطالب و ابزارهای مرتبط --}}
    @include('partials.related-links', [
        'title' => 'سایر ابزارها و راهنماهای تخصصی طلا و سکه',
        'links' => [
            [
                'title' => 'فرمول محاسبه حباب انواع سکه',
                'desc' => 'راهنمای تحلیلی محاسبه حباب سکه امامی و بهار آزادی با انس طلا و تتر.',
                'url' => route('public.guides.show', 'how-to-calculate-coin-bubble'),
            ],
            [
                'title' => 'تبدیل آنلاین مظنه مثقال به گرم ۱۸ عیار',
                'desc' => 'محاسبه‌گر تبدیل مظنه نقدی و فردایی بازار به قیمت یک گرم طلای خام.',
                'url' => route('public.tools.mesghal'),
            ],
            [
                'title' => 'تابلو آنلاین قیمت طلا و مسکوکات',
                'desc' => 'نمایشگر دیجیتال قیمت زنده طلا، سکه و ارز روی تلویزیون مغازه.',
                'url' => route('public.online-gold-price-board'),
            ],
        ]
    ])

</div>
@endsection
