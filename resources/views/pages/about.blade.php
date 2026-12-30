@extends('layouts.public')

@section('title', 'درباره طلالایو (طلا لایو) | سامانه ابری تابلوی هوشمند طلافروشی')
@section('meta_description', 'آشنایی با تیم، مأموریت و نوآوری‌های سامانه طلا لایو (طلالایو) در تحول تابلو طلا فروشی، نمایش آنلاین و لحظه‌ای نرخ طلا و سکه و ویترین دیجیتال گالری‌ها.')

@section('canonical', 'https://talalive.ir/about')

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "AboutPage",
  "name": "درباره طلالایو",
  "url": "https://talalive.ir/about",
  "mainEntity": {
    "@@id": "https://talalive.ir/#organization"
  }
}
</script>
@endsection

@section('content')
<div class="py-12 sm:py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto space-y-12">

    <div class="text-center space-y-4">
        <h1 class="text-3xl sm:text-5xl font-black text-stone-900 dark:text-white leading-tight">
            درباره <span class="text-amber-600 dark:text-amber-400">طلالایو (طلا لایو)</span>: پیشگام تابلو طلا فروشی
        </h1>
        <p class="text-stone-600 dark:text-stone-400 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
            پیشگام در هوشمندسازی دکوراسیون و اعلان زنده نرخ طلا و جواهر و تابلوی طلافروشی در سراسر ایران
        </p>
    </div>

    <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-3xl p-6 sm:p-10 shadow-sm space-y-6 text-sm sm:text-base text-stone-700 dark:text-stone-300 leading-relaxed">
        <p>
            سامانه <strong>طلالایو (طلا لایو | TalaLive)</strong> با هدف پایان دادن به عصر تابلوهای گران‌قیمت، پرمصرف و پر استهلاک LED سنتی متولد شد. ما به عنوان تیمی از متخصصان نرم‌افزار و فعالان صنف طلا و جواهر، خلأ یک پلتفرم ابری مدرن، شیک و بدون نیاز به مینی‌کیس را در بازار <strong>مغازه‌های طلا فروشی</strong> سراسر کشور احساس کردیم.
        </p>
        <p>
            با بهره‌گیری از استانداردهای طراحی مینیمال و معماری ابری سبک، سامانه‌ای خلق کرده‌ایم که هر تلویزیون معمولی در ویترین <strong>مغازه طلا فروشی</strong> را بدون هیچ هزینه اضافه‌ای به یک <strong>تابلو طلا فروشی</strong> و تابلوی اعلانات لوکس و چشم‌نواز تبدیل می‌کند.
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-stone-100 dark:border-stone-800 text-center">
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20">
                <div class="text-2xl font-black text-amber-600 dark:text-amber-400 tabular-nums">+۳۵۰</div>
                <div class="text-xs text-stone-600 dark:text-stone-400 mt-1 font-bold">گالری فعال در سراسر کشور</div>
            </div>
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20">
                <div class="text-2xl font-black text-amber-600 dark:text-amber-400 tabular-nums">۱۰ ثانیه</div>
                <div class="text-xs text-stone-600 dark:text-stone-400 mt-1 font-bold">چرخه همگام‌سازی تتر و ارز</div>
            </div>
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20">
                <div class="text-2xl font-black text-amber-600 dark:text-amber-400 tabular-nums">۰ ریال</div>
                <div class="text-xs text-stone-600 dark:text-stone-400 mt-1 font-bold">نیاز به سخت‌افزار جانبی</div>
            </div>
        </div>
    </div>

</div>
@endsection
