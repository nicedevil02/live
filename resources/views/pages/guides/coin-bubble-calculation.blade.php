@extends('layouts.public')

@section('title', $guide['title'] . ' | طلالایو')
@section('meta_description', $guide['description'])
@section('canonical', 'https://talalive.ir/guides/' . $slug)
@section('og_image', asset($guide['image']))
@section('og_image_alt', $guide['title'])

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "Article",
      "headline": "{{ $guide['title'] }}",
      "description": "{{ $guide['description'] }}",
      "image": [
        "{{ url($guide['image']) }}"
      ],
      "datePublished": "2025-09-10",
      "dateModified": "2026-12-31",
      "author": {
        "@@type": "Organization",
        "name": "تیم تحریریه طلالایو"
      },
      "publisher": {
        "@@id": "https://talalive.ir/#organization"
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
          "name": "پایگاه دانش طلا",
          "item": "https://talalive.ir/guides"
        },
        {
          "@@type": "ListItem",
          "position": 3,
          "name": "{{ $guide['title'] }}",
          "item": "https://talalive.ir/guides/{{ $slug }}"
        }
      ]
    }
  ]
}
</script>
@endsection

@section('content')
<div class="py-8 sm:py-12 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto space-y-8">

    @include('partials.breadcrumb', [
        'items' => [
            ['title' => 'پایگاه دانش طلا', 'url' => route('public.guides')],
            ['title' => $guide['title']],
        ]
    ])

    <div class="space-y-4">
        <h1 class="text-2xl sm:text-4xl font-black text-stone-900 dark:text-white leading-tight">
            {{ $guide['title'] }}
        </h1>
        <p class="text-stone-600 dark:text-stone-400 text-sm sm:text-base leading-relaxed">{{ $guide['description'] }}</p>
    </div>

    {{-- تصویر شاخص راهنما با کیفیت عالی سئو و استانداردهای Core Web Vitals --}}
    <figure class="relative rounded-3xl overflow-hidden border border-amber-500/25 dark:border-stone-800 shadow-xl aspect-[16/9] bg-stone-900 group">
        <img src="{{ asset($guide['image']) }}" 
             alt="{{ $guide['title'] }}" 
             width="1200" height="675" 
             loading="eager" fetchpriority="high" decoding="async"
             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.01]">
    </figure>

    <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-3xl p-6 sm:p-10 shadow-sm space-y-6 text-sm sm:text-base text-stone-700 dark:text-stone-300 leading-relaxed">
        <h2 class="text-xl font-bold text-stone-900 dark:text-white">ارزش ذاتی و حباب سکه چیست؟</h2>
        <p>
            <strong>حباب سکه</strong> اختلاف بین قیمت معامله‌شده در بازار و ارزش واقعی (ذاتی) طلای خالص موجود در آن سکه است. هر زمان تقاضای سفته‌بازی یا نگرانی از کاهش عرضه افزایش یابد، قیمت بازار بالاتر از ارزش طلای خام می‌ایستد (حباب مثبت) و در دوره‌های رکود، گاهی فاصله به حداقل می‌رسد یا حتی منفی می‌شود.
        </p>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">فرمول دقیق محاسبه ارزش ذاتی و حباب سکه</h2>
        <p>
            برای محاسبه ارزش ذاتی تمام سکه‌های بانکی ایران (عیار ۹۰۰ معادل ۲۱.۶ عیار)، ابتدا معادل طلای ۲۴ عیار داخل سکه بر حسب انس تروای (۳۱.۱۰۳۵ گرم) استخراج می‌شود، سپس در نرخ انس جهانی و نرخ دلار/تتر ضرب و حق ضرب بانکی به آن اضافه می‌گردد:
        </p>
        <div class="p-4 sm:p-5 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-xs sm:text-sm font-mono text-center font-bold text-amber-800 dark:text-amber-300" dir="ltr">
            Intrinsic = ((Weight × 0.900) / 31.1035) × Ounce_USD × Dollar_Toman + Mint_Fee
        </div>
        <div class="p-3.5 rounded-xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-700 text-xs sm:text-sm font-mono text-center font-bold text-stone-800 dark:text-stone-200" dir="ltr">
            Bubble = Market_Price - Intrinsic  |  Bubble% = (Bubble / Intrinsic) × 100
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">جدول وزن رسمی و طلای خالص انواع سکه بانکی</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-stone-800">
            <table class="w-full text-right text-xs sm:text-sm">
                <thead class="bg-stone-100 dark:bg-stone-800 text-stone-900 dark:text-white font-bold">
                    <tr>
                        <th class="p-3.5">نوع سکه</th>
                        <th class="p-3.5">وزن کل (گرم)</th>
                        <th class="p-3.5">عیار</th>
                        <th class="p-3.5">وزن طلای خالص ۲۴ عیار (گرم)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    <tr>
                        <td class="p-3.5 font-bold">سکه امامی / تمام بهار آزادی</td>
                        <td class="p-3.5 tabular-nums">۸.۱۳۳</td>
                        <td class="p-3.5 tabular-nums">۹۰۰ (۲۱.۶)</td>
                        <td class="p-3.5 tabular-nums font-bold">۷.۳۱۹۷</td>
                    </tr>
                    <tr>
                        <td class="p-3.5 font-bold">نیم سکه بهار آزادی</td>
                        <td class="p-3.5 tabular-nums">۴.۰۶۶</td>
                        <td class="p-3.5 tabular-nums">۹۰۰ (۲۱.۶)</td>
                        <td class="p-3.5 tabular-nums font-bold">۳.۶۵۹۴</td>
                    </tr>
                    <tr>
                        <td class="p-3.5 font-bold">ربع سکه بهار آزادی</td>
                        <td class="p-3.5 tabular-nums">۲.۰۳۳</td>
                        <td class="p-3.5 tabular-nums">۹۰۰ (۲۱.۶)</td>
                        <td class="p-3.5 tabular-nums font-bold">۱.۸۲۹۷</td>
                    </tr>
                    <tr>
                        <td class="p-3.5 font-bold">سکه یک گرمی</td>
                        <td class="p-3.5 tabular-nums">۱.۰۰۰</td>
                        <td class="p-3.5 tabular-nums">۹۰۰ (۲۱.۶)</td>
                        <td class="p-3.5 tabular-nums font-bold">۰.۹۰۰۰</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">چرا حباب ربع سکه و نیم سکه معمولاً درصد بالاتری دارد؟</h2>
        <p>
            سرمایه‌گذاران خرد معمولاً به‌دلیل نقدشوندگی سریع و بودجه مورد نیاز کمتر، سراغ ربع سکه و سکه گرمی می‌روند. این تمرکز تقاضا روی قطعات کوچک باعث می‌شود درصد حباب ربع سکه و نیم سکه در شرایط هیجانی بازار، نسبت به سکه امامی بالاتر بایستد. طلافروشان برای مدیریت ریسک خرید، هم‌زمان نرخ بازاری و حباب را کنار هم بررسی می‌کنند.
        </p>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">نکات کلیدی پیش از تصمیم به خرید یا تعویض سکه</h2>
        <ul class="list-disc list-inside space-y-2 text-sm">
            <li>همواره درصد حباب را با میانگین تاریخی همان نوع سکه مقایسه کنید، نه فقط مبلغ تومانی حباب.</li>
            <li>تفاوت قیمت سکه بانکی سال ضرب ۱۳۸۶ به بعد با سکه‌های غیربانکی و ضرب پایین را در معامله لحاظ نمایید.</li>
            <li>نرخ مبنای دلار آزاد و تتر در زمان نوسان می‌تواند روی محاسبه لحظه‌ای ارزش ذاتی اثر بگذارد.</li>
        </ul>

        <p class="pt-2 border-t border-stone-200 dark:border-stone-800 text-sm">
            برای محاسبه خودکار ارزش ذاتی و درصد حباب تمام مسکوکات، به <a href="{{ route('public.tools.coin-bubble') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">ابزار آنلاین حباب‌سنج سکه طلالایو</a> مراجعه کنید. همچنین برای تبدیل مثقال و مقایسه مظنه، <a href="{{ route('public.tools.mesghal') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">مبدل مظنه به گرم ۱۸ عیار</a> در دسترس است.
        </p>
        <p class="text-xs text-stone-500 dark:text-stone-400">
            تذکر: محاسبه حباب صرفاً معیار تحلیلی و آموزشی است و توصیه خرید یا فروش سرمایه‌گذاری محسوب نمی‌شود.
        </p>
    </div>
</div>
@endsection
