@extends('layouts.public')

@section('title', 'حریم خصوصی و امنیت داده‌ها | طلالایو')
@section('meta_description', 'خط‌مشی حفظ حریم خصوصی، امنیت پرداخت بانکی زیبال، نحوه نگهداری اطلاعات حساب، کوکی‌ها، آمارگیر بدون IP خام و امنیت نمایشگرهای متصل در طلالایو.')
@section('canonical', 'https://talalive.ir/privacy')

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "WebPage",
      "name": "حریم خصوصی و امنیت داده‌ها در طلالایو",
      "url": "https://talalive.ir/privacy",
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
          "name": "حریم خصوصی و امنیت داده‌ها",
          "item": "https://talalive.ir/privacy"
        }
      ]
    }
  ]
}
</script>
@endsection

@section('content')
<div class="py-12 sm:py-20 px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto space-y-8">

    @include('partials.breadcrumb', [
        'items' => [
            ['title' => 'حریم خصوصی و امنیت داده‌ها'],
        ]
    ])

    <div class="space-y-3">
        <h1 class="text-2xl sm:text-4xl font-black text-stone-900 dark:text-white leading-tight">حریم خصوصی و امنیت داده‌ها در طلالایو</h1>
        <p class="text-sm sm:text-base text-stone-600 dark:text-stone-400 leading-relaxed">
            این سند توضیح می‌دهد سامانه ابری طلالایو چه اطلاعاتی را دریافت می‌کند، از آن‌ها چگونه محافظت می‌نماید و کاربران برای مدیریت یا حذف داده‌های خود چه راه‌هایی در اختیار دارند.
        </p>
    </div>

    <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-3xl p-6 sm:p-10 text-sm sm:text-base leading-relaxed text-stone-700 dark:text-stone-300 space-y-6 shadow-sm">

        <section class="space-y-2.5">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۱. اطلاعاتی که در سامانه ذخیره می‌شود</h2>
            <p>برای راه‌اندازی حساب و ارائه خدمات تابلو دیجیتال، فقط داده‌های ضروری زیر نگهداری می‌شود:</p>
            <ul class="list-disc list-inside space-y-1.5 text-sm">
                <li><strong>اطلاعات حساب و ثبت‌نام:</strong> نام گالری، شماره موبایل، شهر و اطلاعات پایه ورود به پنل کاربری.</li>
                <li><strong>تنظیمات تابلو و ویترین:</strong> ردیف‌های نرخ انتخابی، فرمول‌های سود و اجرت، تصاویر ویترین و شماره تماس نمایشی فروشگاه.</li>
                <li><strong>سوابق پرداخت و اشتراک:</strong> شناسه سفارش، مبلغ، تاریخ، کد پیگیری و وضعیت تراکنش برای صدور فاکتور و پیگیری مالی.</li>
                <li><strong>اطلاعات فنی نمایشگرهای متصل:</strong> شناسه دستگاه و زمان آخرین ارتباط برای مدیریت سقف مجاز نمایشگرها (حداکثر ۲ نمایشگر فعال برای هر اشتراک).</li>
            </ul>
        </section>

        <section class="space-y-2.5 pt-6 border-t border-stone-100 dark:border-stone-800">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۲. امنیت پرداخت بانکی و عدم ذخیره اطلاعات کارت</h2>
            <p>
                فرایند پرداخت اشتراک منحصراً از طریق درگاه بانکی زیبال و شبکه رسمی شاپرک (<span dir="ltr" class="font-mono font-bold">shaparak.ir</span>) انجام می‌شود. اطلاعات کارت بانکی، رمز دوم پویا، CVV2 و تاریخ انقضا به‌هیچ‌وجه در سرورهای طلالایو دریافت یا ذخیره نمی‌شود و صرفاً نتیجه تأیید یا رد تراکنش و کد پیگیری جهت فعال‌سازی اشتراک دریافت می‌گردد.
            </p>
        </section>

        <section class="space-y-2.5 pt-6 border-t border-stone-100 dark:border-stone-800">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۳. امنیت نمایشگرها، توکن اتصال و عدم ایندکس تابلو</h2>
            <p>
                اتصال تلویزیون‌ها به کمک توکن امنیتی یکتا و لینک یک‌بارمصرف با تأیید روی نمایشگر انجام می‌شود تا از تغییر غیرمجاز تنظیمات جلوگیری گردد. همچنین صفحات اختصاصی نمایشگر مشتریان به‌صورت پیش‌فرض با دستور <span dir="ltr" class="font-mono text-xs sm:text-sm">noindex, nofollow</span> تنظیم می‌شوند تا در نتایج عمومی موتورهای جست‌وجو ایندکس نشوند. مسئولیت حفظ امنیت نام کاربری، رمز عبور و جلوگیری از انتشار عمومی لینک‌های خصوصی بر عهده صاحب حساب است.
            </p>
        </section>

        <section class="space-y-2.5 pt-6 border-t border-stone-100 dark:border-stone-800">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۴. کوکی‌ها و مدیریت نشست کاربری</h2>
            <p>
                طلالایو از کوکی‌های امن نشست (Session) برای حفظ ورود کاربر به پنل کاربری و نمایش صحیح تنظیمات استفاده می‌کند تا در مراجعات بعدی نیاز به ورود مکرر نباشد. اطلاعات نشست روی پایگاه داده امن سامانه مدیریت می‌شود و برای فروش به اشخاص ثالث به کار نمی‌رود.
            </p>
        </section>

        <section class="space-y-2.5 pt-6 border-t border-stone-100 dark:border-stone-800">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۵. آمارگیری داخلی و ابزار تحلیل تجربه کاربری</h2>
            <ul class="list-disc list-inside space-y-1.5 text-sm">
                <li><strong>آمارگیر داخلی طلالایو:</strong> برای سنجش بازدید صفحات، مدت مطالعه و رفع خطاهای کاربردی، از شناسه رمزنگاری‌شده یک‌طرفه روزانه استفاده می‌شود و <strong>آدرس IP خام کاربران ذخیره نمی‌گردد</strong>. همچنین کدهای یک‌بارمصرف و شناسه‌های حساس از مسیرهای ذخیره‌شده پاک‌سازی می‌شوند.</li>
                <li><strong>Microsoft Clarity:</strong> برای تحلیل نقشه حرارتی و بهبود تجربه کاربری صفحات، ابزار Microsoft Clarity فعال است که ورودی‌ها و محتوای حساس را به‌صورت پیش‌فرض می‌پوشاند.</li>
            </ul>
        </section>

        <section class="space-y-2.5 pt-6 border-t border-stone-100 dark:border-stone-800">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۶. اشتراک‌گذاری محدود با سرویس‌دهندگان ضروری</h2>
            <p>
                اطلاعات کاربران فروخته یا واگذار نمی‌شود و تنها در موارد ضروری زیر یا به حکم مراجع صالح قانونی در حداقل میزان ممکن تبادل می‌گردد:
            </p>
            <ul class="list-disc list-inside space-y-1.5 text-sm">
                <li>تبادل مبلغ، شناسه سفارش و شماره تماس/توضیح تراکنش با <strong>درگاه پرداخت زیبال</strong> برای تکمیل و تطبیق پرداخت بانکی.</li>
                <li>ارسال شماره موبایل و متن کد ورود یا پیامک‌های اطلاع‌رسانی اشتراک به <strong>سرویس‌دهنده پیامک</strong> صرفاً برای احراز هویت و اطلاع‌رسانی وضعیت حساب.</li>
            </ul>
        </section>

        <section class="space-y-2.5 pt-6 border-t border-stone-100 dark:border-stone-800">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۷. اطلاعاتی که برای مشتریان فروشگاه نمایش داده می‌شود</h2>
            <p>
                اقلامی که کاربر آگاهانه در پروفایل فروشگاه برای نمایش روی ویترین دیجیتال ثبت می‌کند (نام گالری، شهر، شماره تماس و تصاویر محصولات ویترین)، از طریق نشانی اختصاصی و کد QR تابلو برای افرادی که به صفحه نمایشگر دسترسی دارند قابل مشاهده است.
            </p>
        </section>

        <section class="space-y-2.5 pt-6 border-t border-stone-100 dark:border-stone-800">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">۸. حقوق کاربر، ویرایش اطلاعات و ثبت درخواست حذف</h2>
            <p>
                فاکتورها و سوابق پرداخت در پنل کاربری قابل مشاهده هستند. برای ثبت درخواست ویرایش مشخصات حساب، بررسی دسترسی نمایشگرها یا حذف اطلاعات غیرضروری پس از پایان همکاری (جز مواردی که نگهداری آن‌ها طبق الزامات مالی و قانونی ضروری است)، می‌توانید از طریق شماره‌های <a href="tel:09001114025" dir="ltr" class="font-mono font-bold text-amber-700 dark:text-amber-400">0900 111 4025</a> و <a href="tel:08135229063" dir="ltr" class="font-mono font-bold text-amber-700 dark:text-amber-400">081-35229063</a> یا نشانی همدان، کبودرآهنگ، خیابان مطهری، پاساژ علاءالدین با ما در ارتباط باشید.
            </p>
            <p class="text-xs text-stone-500 dark:text-stone-400 pt-2">
                مطالعه تکمیلی: <a href="{{ route('public.terms') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">قوانین و شرایط استفاده از خدمات</a> | <a href="{{ route('public.contact') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">تماس با پشتیبانی</a> | <a href="{{ route('public.about') }}" class="text-amber-700 dark:text-amber-400 font-bold underline">درباره طلالایو</a>
            </p>
        </section>

    </div>
</div>
@endsection
