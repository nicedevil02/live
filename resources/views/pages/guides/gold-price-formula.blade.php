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
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-700 dark:text-amber-300 text-xs font-bold border border-amber-500/20">
            <span>تاریخ انتشار: {{ $guide['date'] }}</span>
        </div>
        <h1 class="text-2xl sm:text-4xl font-black text-stone-900 dark:text-white leading-tight">
            {{ $guide['title'] }}
        </h1>
        <p class="text-stone-600 dark:text-stone-400 text-sm sm:text-base leading-relaxed">
            {{ $guide['description'] }}
        </p>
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
        <h2 class="text-xl font-bold text-stone-900 dark:text-white">فرمول استاندارد محاسبه قیمت طلا در مغازه طلافروشی</h2>
        <p>
            یکی از مهم‌ترین چالش‌های خریداران و فروشندگان در مغازه طلافروشی، نحوه دقیق محاسبه فاکتور نهایی طلا بر اساس مقررات مالیاتی و مصوبات صنفی است. طبق قانون مالیات بر ارزش افزوده در سال ۱۴۰۴ و ۱۴۰۵، اصل طلا از پرداخت هرگونه مالیات معاف است و مالیات ارزش افزوده (۱۰ درصد) منحصراً به <strong>مجموع اجرت ساخت، سود فروشنده و حق‌العمل</strong> تعلق می‌گیرد.
        </p>
        <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-xs sm:text-sm font-mono dir-ltr text-center font-bold text-amber-800 dark:text-amber-300">
            قیمت نهایی = [وزن × نرخ خام ۱۸ عیار] + اجرت ساخت + سود ۷٪ + ۱۰٪ مالیات (روی اجرت و سود)
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">مقایسه فرمول طلای نو، دست دوم و آب‌شده</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-stone-800">
            <table class="w-full text-right text-xs sm:text-sm">
                <thead class="bg-stone-100 dark:bg-stone-800 text-stone-900 dark:text-white font-bold">
                    <tr>
                        <th class="p-3.5">نوع طلا</th>
                        <th class="p-3.5">اجرت ساخت</th>
                        <th class="p-3.5">سود فروشنده</th>
                        <th class="p-3.5">مالیات بر ارزش افزوده (۱۰٪)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    <tr>
                        <td class="p-3.5 font-bold">طلای نو ویترین</td>
                        <td class="p-3.5">درصدی یا مبلغی توافقی</td>
                        <td class="p-3.5">حداکثر ۷٪ روی طلا + اجرت</td>
                        <td class="p-3.5">روی اجرت + سود</td>
                    </tr>
                    <tr>
                        <td class="p-3.5 font-bold">طلای دست دوم (مستعمل)</td>
                        <td class="p-3.5">صفر</td>
                        <td class="p-3.5">مطابق توافق و سقف صنفی</td>
                        <td class="p-3.5">فقط روی سود (نه اصل طلا)</td>
                    </tr>
                    <tr>
                        <td class="p-3.5 font-bold">طلای آب‌شده</td>
                        <td class="p-3.5">صفر</td>
                        <td class="p-3.5">کارمزد اندک معاملاتی</td>
                        <td class="p-3.5">معاف</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">مثال عددی یک فاکتور ۵ گرمی (آموزشی)</h2>
        <div class="p-5 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-700 space-y-1.5 text-xs sm:text-sm">
            <p class="text-stone-500 dark:text-stone-400">با فرض وزن ۵ گرم، نرخ هر گرم طلای ۱۸ عیار ۵,۰۰۰,۰۰۰ تومان، اجرت ۱۰٪ و سود ۷٪:</p>
            <p>۱. طلای خام: ۵ × ۵,۰۰۰,۰۰۰ = <strong>۲۵,۰۰۰,۰۰۰ تومان</strong></p>
            <p>۲. اجرت ساخت (۱۰٪): <strong>۲,۵۰۰,۰۰۰ تومان</strong></p>
            <p>۳. سود فروشنده (۷٪ روی خام + اجرت): (۲۵,۰۰۰,۰۰۰ + ۲,۵۰۰,۰۰۰) × ۷٪ = <strong>۱,۹۲۵,۰۰۰ تومان</strong></p>
            <p>۴. مالیات ۱۰٪ (فقط روی اجرت + سود): (۲,۵۰۰,۰۰۰ + ۱,۹۲۵,۰۰۰) × ۱۰٪ = <strong>۴۴۲,۵۰۰ تومان</strong></p>
            <p class="pt-1 font-bold text-emerald-700 dark:text-emerald-400">مبلغ نهایی فاکتور: ۲۹,۸۶۷,۵۰۰ تومان</p>
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">نحوه محاسبه خرید طلای متفرقه از مشتری</h2>
        <p>
            در زمان فروش طلای استفاده‌شده به مغازه، اجرت ساخت، سود و مالیات پرداخت‌شده هنگام خرید اولیه کسر شده و تنها وزن خالص طلا (بدون نگین و اجزای غیرطلا) بر اساس نرخ خرید یا عیار ۷۴۰ و ۷۵۰ توافقی بین طرفین محاسبه می‌شود. همچنین در مصنوعات نگین‌دار یا دارای سنگ و مروارید، وزن دقیق متعلقات غیرطلا باید در فاکتور جداگانه قید و پیش از ضرب در مظنه از وزن کل کسر گردد. برای آشنایی دقیق‌تر، راهنمای <a href="{{ route('public.guides.show', 'motefareghe-18') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">تعویض و خرید متفرقه ۱۸ عیار</a> را مطالعه کنید.
        </p>

        <p class="pt-2 border-t border-stone-200 dark:border-stone-800 text-sm">
            برای محاسبه آنی فاکتور، از <a href="{{ route('public.tools.gold-price') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">ماشین حساب محاسبه قیمت طلا با اجرت و مالیات ۱۰٪</a> و برای طلای کارکرده از <a href="{{ route('public.tools.second-hand-gold') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">محاسبه‌گر طلای دست دوم</a> استفاده کنید. همچنین اگر مایلید قیمت‌ها با فرمول خرید و فروش اختصاصی گالری روی تلویزیون مغازه نمایش داده شوند، صفحه <a href="{{ route('public.smart-gold-board') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">تابلوی هوشمند طلافروشی</a> را بررسی فرمایید.
        </p>
    </div>

</div>
@endsection
