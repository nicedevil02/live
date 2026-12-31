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
        <h2 class="text-xl font-bold text-stone-900 dark:text-white">تکالیف مالیاتی صنف طلا و مغازه طلافروشی در سامانه مودیان</h2>
        <p>
            مطابق قانون پایانه‌های فروشگاهی و سامانه مودیان و اصلاحیه‌های قانون مالیات بر ارزش افزوده، کلیه واحدهای طلافروشی و <strong>مغازه‌های طلا و جواهر</strong> موظف‌اند فروش خود را با صدور صورتحساب الکترونیکی (الگوی اختصاصی طلا، جواهر و پلاتین) در سامانه مودیان ثبت کنند. هدف این سازوکار، شفاف‌سازی اجزای قیمت و تفکیک اصل سرمایه طلای خام از درآمد مشمول مالیات (اجرت، سود و حق‌العمل) است.
        </p>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">نرخ مالیات بر ارزش افزوده طلا در سال ۱۴۰۴ و ۱۴۰۵ چقدر است؟</h2>
        <p>
            در سال‌های ۱۴۰۴ و ۱۴۰۵ نرخ مالیات بر ارزش افزوده در ایران برابر با <strong>۱۰ درصد</strong> است. با این حال، مهم‌ترین تفاوت قانون فعلی با گذشته این است که <strong>اصل طلای خام (وزن قطعه × مظنه روز ۱۸ عیار) به‌طور کامل از مالیات بر ارزش افزوده معاف است</strong>. مالیات ۱۰ درصدی منحصراً به مجموع سه جزء زیر تعلق می‌گیرد:
        </p>
        <ul class="list-disc list-inside space-y-2 text-sm">
            <li><strong>اجرت ساخت کارگاه:</strong> چه درصدی و چه مبلغ ریالی ثابت به ازای هر گرم.</li>
            <li><strong>سود فروشنده:</strong> مطابق مصوبه صنفی، سقف سود قانونی برای مصنوعات جدید معمولاً حداکثر ۷ درصد روی جمع طلای خام و اجرت است.</li>
            <li><strong>حق‌العمل (در صورت وجود):</strong> حق‌الزحمه معاملات واسطه‌ای یا خدمات سفارشی.</li>
        </ul>

        <div class="p-4 sm:p-5 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-xs sm:text-sm font-mono text-center font-bold text-amber-800 dark:text-amber-300" dir="ltr">
            VAT (10%) = (Wage + Profit + Commission) × 0.10
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">تفاوت صورتحساب الکترونیکی نوع اول و نوع دوم برای طلافروشان</h2>
        <div class="overflow-x-auto rounded-2xl border border-stone-200 dark:border-stone-800">
            <table class="w-full text-right text-xs sm:text-sm">
                <thead class="bg-stone-100 dark:bg-stone-800 text-stone-900 dark:text-white font-bold">
                    <tr>
                        <th class="p-3.5">ویژگی</th>
                        <th class="p-3.5">صورتحساب نوع اول</th>
                        <th class="p-3.5">صورتحساب نوع دوم</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    <tr>
                        <td class="p-3.5 font-bold">مشتری هدف</td>
                        <td class="p-3.5">خریدار عمده، بنکدار، اشخاص حقوقی یا درخواست کد اقتصادی</td>
                        <td class="p-3.5">مصرف‌کننده نهایی (خرده‌فروشی ویترین)</td>
                    </tr>
                    <tr>
                        <td class="p-3.5 font-bold">نیاز به اطلاعات خریدار</td>
                        <td class="p-3.5">دارد (کد ملی یا شناسه ملی / اقتصادی)</td>
                        <td class="p-3.5">نیاز به ثبت اطلاعات کامل خریدار ندارد</td>
                    </tr>
                    <tr>
                        <td class="p-3.5 font-bold">تفکیک عیار، اجرت و سود</td>
                        <td class="p-3.5">الزامی (الگوی طلا و جواهر)</td>
                        <td class="p-3.5">الزامی (الگوی طلا و جواهر)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">مثال عددی محاسبه مالیات در یک فاکتور آموزشی ۵ گرمی</h2>
        <div class="p-5 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-700 space-y-1.5 text-xs sm:text-sm">
            <p class="text-stone-500 dark:text-stone-400">مثال آموزشی با فرض نرخ خام هر گرم ۵,۰۰۰,۰۰۰ تومان و اجرت ۱۰٪:</p>
            <p>۱. اصل طلای خام (معاف از مالیات): ۵ × ۵,۰۰۰,۰۰۰ = <strong>۲۵,۰۰۰,۰۰۰ تومان</strong></p>
            <p>۲. اجرت ساخت (۱۰٪): <strong>۲,۵۰۰,۰۰۰ تومان</strong></p>
            <p>۳. سود فروشنده (۷٪ روی طلا + اجرت): (۲۵,۰۰۰,۰۰۰ + ۲,۵۰۰,۰۰۰) × ۷٪ = <strong>۱,۹۲۵,۰۰۰ تومان</strong></p>
            <p>۴. مالیات بر ارزش افزوده (۱۰٪ روی اجرت + سود): (۲,۵۰۰,۰۰۰ + ۱,۹۲۵,۰۰۰) × ۱۰٪ = <strong>۴۴۲,۵۰۰ تومان</strong></p>
            <p class="pt-1 font-bold text-emerald-700 dark:text-emerald-400">جمع نهایی فاکتور: ۲۹,۸۶۷,۵۰۰ تومان</p>
        </div>

        <h2 class="text-xl font-bold text-stone-900 dark:text-white pt-2">سه خطای رایج هنگام ثبت فاکتور طلا</h2>
        <ol class="list-decimal list-inside space-y-2 text-sm">
            <li><strong>اعمال مالیات ۱۰ درصد روی کل مبلغ فاکتور:</strong> غیرقانونی است و باعث اختلاف با مشتری و جریمه در بازرسی اصناف می‌شود.</li>
            <li><strong>عدم ثبت عیار و وزن دقیق (گرم و سوت):</strong> در الگوی طلای سامانه مودیان، تطابق وزن و عیار ۷۵۰ یا سایره شرط اصلی پذیرش فاکتور است.</li>
            <li><strong>محاسبه مالیات برای طلای آب‌شده:</strong> اصل طلای خام و آب‌شده فاقد اجرت ساخت بوده و از ارزش افزوده معاف است.</li>
        </ol>

        <p class="pt-2 border-t border-stone-200 dark:border-stone-800 text-sm">
            برای کنترل آنی اعداد فاکتور پیش از صدور در سامانه مودیان، از <a href="{{ route('public.tools.gold-price') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">ماشین حساب محاسبه قیمت طلا با اجرت و مالیات ۱۰٪</a> و راهنمای <a href="{{ route('public.guides.show', 'goldsmith-legal-profit') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">سود قانونی طلافروشی در ۱۴۰۵</a> استفاده کنید. همچنین برای نمایش شفاف نرخ‌های خام و محاسبه‌شده روی تلویزیون مغازه، صفحه <a href="{{ route('public.smart-gold-board') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">تابلوی هوشمند طلافروشی</a> را بررسی فرمایید.
        </p>
        <p class="text-xs text-stone-500 dark:text-stone-400">
            تذکر: این محتوا صرفاً جنبه اطلاع‌رسانی صنفی دارد و جایگزین مشاوره مستقیم مالیاتی یا بخشنامه‌های به‌روز سازمان امور مالیاتی نیست.
        </p>
    </div>
</div>
@endsection
