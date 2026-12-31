@extends('layouts.public')

@section('title', 'تماس با طلالایو و پشتیبانی تابلو طلا')
@section('meta_description', 'ارتباط مستقیم با تیم پشتیبانی فنی سامانه طلالایو جهت مشاوره خرید و راه‌اندازی تابلو طلا فروشی و تابلوی هوشمند طلافروشی برای گالری‌های سراسر کشور.')

@section('canonical', 'https://talalive.ir/contact')

@section('schema')
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ContactPage",
  "name": "تماس با ما و پشتیبانی طلالایو",
  "url": "https://talalive.ir/contact",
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
            تماس با <span class="text-amber-600 dark:text-amber-400">طلالایو</span>
        </h1>
        <p class="text-stone-600 dark:text-stone-400 text-base max-w-xl mx-auto">
            تیم کارشناسان ما در تمامی ایام کاری آماده پاسخگویی و راهنمایی گالری‌های محترم طلا و جواهر هستند.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="p-8 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 shadow-sm space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 dark:bg-amber-500/20 flex items-center justify-center text-amber-600 dark:text-amber-400">
                <x-ui-icon name="phone" class="w-6 h-6" />
            </div>
            <h2 class="font-black text-stone-900 dark:text-white text-lg">پشتیبانی تلگرام و امور مشترکین</h2>
            <p class="text-xs text-stone-500">پاسخگویی روزهای کاری از ساعت ۹ الی ۲۱</p>
            <div class="space-y-2 pt-2 text-sm font-bold">
                <div>موبایل: <a href="tel:09001114025" dir="ltr" class="text-amber-600 dark:text-amber-400 inline-flex items-center min-h-11 hover:underline tabular-nums" style="unicode-bidi:isolate">۰۹۰۰ ۱۱۱ ۴۰۲۵</a></div>
                <div>تلفن ثابت: <a href="tel:08135229063" dir="ltr" class="text-amber-600 dark:text-amber-400 inline-flex items-center min-h-11 hover:underline tabular-nums" style="unicode-bidi:isolate">۰۸۱-۳۵۲۲۹۰۶۳</a></div>
            </div>
        </div>

        <div class="p-8 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 shadow-sm space-y-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-500/10 dark:bg-amber-500/20 flex items-center justify-center text-amber-600 dark:text-amber-400">
                <x-ui-icon name="smartphone" class="w-6 h-6" />
            </div>
            <h2 class="font-black text-stone-900 dark:text-white text-lg">ارتباط مستقیم در پیام‌رسان‌ها</h2>
            <p class="text-xs text-stone-500">مشاوره آنلاین و ارسال راهنماها</p>
            <div class="space-y-2 pt-2 text-sm font-bold">
                <div>تلگرام، روبیکا، بله و ایتا: <span dir="ltr" class="text-amber-600 dark:text-amber-400 inline-flex items-center min-h-11 tabular-nums" style="unicode-bidi:isolate">۰۹۰۰ ۱۱۱ ۴۰۲۵</span></div>
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    @include('partials.messenger-links')
                </div>
                <div>وبسایت: <span dir="ltr" class="text-stone-700 dark:text-stone-300 inline-block" style="unicode-bidi:isolate">talalive.ir</span></div>
            </div>
        </div>

        <div class="p-8 rounded-3xl bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 shadow-sm space-y-4 sm:col-span-2">
            <div class="w-12 h-12 rounded-2xl bg-stone-100 dark:bg-stone-800 flex items-center justify-center text-stone-700 dark:text-stone-300">
                <x-ui-icon name="map-pin" class="w-6 h-6 text-amber-600 dark:text-amber-400" />
            </div>
            <h2 class="font-black text-stone-900 dark:text-white text-lg">نشانی و دفتر</h2>
            <p class="text-xs text-stone-500">پذیرش حضوری با هماهنگی قبلی</p>
            <div class="pt-2 text-sm font-bold text-stone-700 dark:text-stone-300">
                همدان، کبودرآهنگ، خیابان مطهری، پاساژ علاءالدین
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-stone-900 border border-stone-200 dark:border-stone-800 rounded-3xl p-6 sm:p-10 shadow-sm space-y-6 text-sm text-stone-700 dark:text-stone-300 leading-relaxed">
        <div class="space-y-3">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">برای پیگیری سریع‌تر در پشتیبانی چه اطلاعاتی ارسال کنید؟</h2>
            <p>
                برای این‌که تیم فنی طلالایو بتواند در همان پاسخ نخست مشکل یا درخواست شما را برطرف کند، هنگام ارسال پیام در تلگرام، روبیکا، بله یا ایتا لطفاً موارد زیر را قید کنید:
            </p>
            <ul class="list-disc list-inside space-y-2">
                <li><strong>نام گالری و شماره موبایل ثبت‌نامی:</strong> جهت شناسایی دقیق حساب و بررسی وضعیت اشتراک.</li>
                <li><strong>نوع و برند تلویزیون یا اندروید باکس:</strong> مثلاً سامسونگ تایزن، ال‌جی webOS یا تلویزیون اندرویدی (برای رفع سریع مشکلات نمایشگر).</li>
                <li><strong>تصویر خطا یا کد پیگیری پرداخت زیبال:</strong> در موارد مربوط به فعال‌سازی، تمدید یا تطبیق تراکنش بانکی.</li>
            </ul>
        </div>

        <div class="pt-6 border-t border-stone-100 dark:border-stone-800 space-y-3">
            <h2 class="text-lg sm:text-xl font-black text-stone-900 dark:text-white">دسترسی سریع پیش از تماس</h2>
            <p>
                پاسخ بسیاری از پرسش‌های متداول را می‌توانید همین‌جا در کمتر از یک دقیقه پیدا کنید:
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs sm:text-sm">
                <a href="{{ route('public.tv-setup-guide') }}" class="p-4 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-700 hover:border-amber-500/50 transition-colors block">
                    <div class="font-bold text-stone-900 dark:text-white">راهنمای راه‌اندازی تلویزیون</div>
                    <div class="text-xs text-stone-500 dark:text-stone-400 mt-1">مراحل اتصال با لینک یک‌بارمصرف در کمتر از ۳ دقیقه</div>
                </a>
                <a href="{{ route('public.pricing') }}" class="p-4 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-700 hover:border-amber-500/50 transition-colors block">
                    <div class="font-bold text-stone-900 dark:text-white">تعرفه‌ها و مهلت تست ۱۴ روزه</div>
                    <div class="text-xs text-stone-500 dark:text-stone-400 mt-1">مقایسه پلن‌های ۱، ۳، ۶ و ۱۲ ماهه و شرایط تمدید</div>
                </a>
                <a href="{{ route('public.terms') }}" class="p-4 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-700 hover:border-amber-500/50 transition-colors block">
                    <div class="font-bold text-stone-900 dark:text-white">قوانین استفاده و لغو اشتراک</div>
                    <div class="text-xs text-stone-500 dark:text-stone-400 mt-1">شرایط نمایشگرها، سقف ۲ دستگاه و استرداد وجه</div>
                </a>
                <a href="{{ route('public.privacy') }}" class="p-4 rounded-2xl bg-stone-50 dark:bg-stone-800/60 border border-stone-200 dark:border-stone-700 hover:border-amber-500/50 transition-colors block">
                    <div class="font-bold text-stone-900 dark:text-white">حریم خصوصی و امنیت داده‌ها</div>
                    <div class="text-xs text-stone-500 dark:text-stone-400 mt-1">نحوه حفاظت از حساب کاربری و ثبت درخواست ویرایش</div>
                </a>
            </div>
        </div>

        <p class="text-xs text-stone-500 dark:text-stone-400 pt-2 border-t border-stone-100 dark:border-stone-800">
            توجه: طلالایو هیچ‌گاه برای احراز هویت یا پشتیبانی از شما رمز دوم کارت بانکی، اطلاعات CVV2 یا کد تأیید ورود سایر سرویس‌ها را درخواست نمی‌کند.
        </p>
    </div>

</div>
@endsection
