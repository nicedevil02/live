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

        <div class="pt-6 border-t border-stone-100 dark:border-stone-800 space-y-4">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">مأموریت و رویکرد فنی طلالایو</h2>
            <p>
                در طلافروشی‌های امروزی، شفافیت نرخ و نظم بصری ویترین نقش مستقیم در اعتماد خریدار دارد. تمرکز ما در طلالایو حذف هزینه‌های سنگین تعمیر، خرید ماژول، پاور و مینی‌کیس و جایگزینی آن‌ها با یک پنل مدیریتی تحت وب است که مستقیماً از مرورگر تلویزیون هوشمند یا اندروید باکس اجرا می‌شود.
            </p>
            <p>
                هر اشتراک با سقف اتصال حداکثر <strong>۲ نمایشگر فعال</strong> ارائه می‌شود و شامل نمایش نرخ‌های طلا، سکه و ارز، اسلایدر محصولات ویترین، کش هوشمند محلی برای حفظ آخرین نرخ هنگام قطعی اینترنت و لینک یک‌بارمصرف اتصال سریع روی تلویزیون است.
            </p>
        </div>

        <div class="pt-6 border-t border-stone-100 dark:border-stone-800 space-y-4">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">حدود فعالیت و شفافیت حقوقی</h2>
            <ul class="list-disc list-inside space-y-2 text-sm">
                <li><strong>ماهیت اطلاع‌رسانی:</strong> طلالایو صرفاً سامانه دریافت، پردازش و نمایش دیجیتال نرخ است و هیچ‌گونه خریدوفروش طلا، سکه، ارز یا دارایی مالی انجام نمی‌دهد.</li>
                <li><strong>منبع نرخ‌ها و مسئولیت معامله:</strong> نرخ‌های نمایش‌داده‌شده از مراجع تأمین‌کننده داده دریافت می‌شوند و جنبه اطلاع‌رسانی دارند؛ تطبیق نهایی نرخ معامله بر عهده طلافروش و خریدار است.</li>
                <li><strong>پرداخت امن بانکی:</strong> کلیه پرداخت‌های اشتراک از طریق درگاه رسمی زیبال و صفحه شاپرک (<span dir="ltr" class="font-mono">shaparak.ir</span>) انجام می‌شود و اطلاعات کارت بانکی در طلالایو ذخیره نمی‌گردد.</li>
                <li><strong>پشتیبانی و هویت پاسخ‌گو:</strong> دفتر مجموعه در همدان، کبودرآهنگ، خیابان مطهری، پاساژ علاءالدین مستقر است و پشتیبانی مستقیم تلفنی و پیام‌رسانی از طریق شماره‌های رسمی ارائه می‌شود.</li>
            </ul>
        </div>

        <div class="pt-6 border-t border-stone-100 dark:border-stone-800 space-y-3">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">مسیرهای مفید برای آشنایی بیشتر</h2>
            <p class="text-sm">
                برای بررسی امکانات کامل نمایشگر، صفحه <a href="{{ route('public.smart-gold-board') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">تابلوی هوشمند طلافروشی</a> را ببینید. جهت مشاهده دوره‌های اشتراک به <a href="{{ route('public.pricing') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">تعرفه‌ها و خرید اشتراک</a> و برای مطالعه چارچوب قانونی به <a href="{{ route('public.terms') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">قوانین استفاده</a>، <a href="{{ route('public.privacy') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">حریم خصوصی</a> و <a href="{{ route('public.contact') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">صفحه تماس با ما</a> مراجعه کنید.
            </p>
        </div>
    </div>

</div>
@endsection
