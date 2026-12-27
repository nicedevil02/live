@extends('admin.layouts.app')

@section('title', 'پیش‌فاکتور نهایی و قوانین پرداخت - طلالایو')

@push('styles')
<style>
    #review-zibal-seal img {
        height: 60px !important;
        width: auto !important;
        object-fit: contain;
    }
</style>
@endpush

@section('content')
<div x-data="subscriptionReviewPage()" class="max-w-3xl mx-auto space-y-5 pb-12">

    {{-- سربرگ صفحه مستقل پیش‌فاکتور --}}
    <div class="rounded-2xl bg-gradient-to-br from-slate-900 via-slate-850 to-slate-950 border border-slate-800/80 p-4 sm:p-5 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 flex items-center justify-center shrink-0">
                <i data-lucide="file-check" class="w-5 h-5"></i>
            </div>
            <div>
                <h1 class="text-base sm:text-lg font-black text-white">پیش‌فاکتور نهایی و تایید قوانین</h1>
                <p class="text-[11px] text-slate-400 mt-0.5">اطلاعات سفارش را بررسی و پس از مطالعه قوانین، به درگاه امن زیبال منتقل شوید.</p>
            </div>
        </div>
        <a href="{{ route('admin.subscription.index') }}"
           class="px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold inline-flex items-center justify-center gap-1.5 shrink-0">
            <span>بازگشت و ویرایش بسته</span>
            <span>&rarr;</span>
        </a>
    </div>

    {{-- پیام‌های خطا یا تخفیف --}}
    @if(session('error'))
        <div class="rounded-xl bg-rose-500/15 border border-rose-500/30 p-3 text-rose-700 dark:text-rose-200 text-xs flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if(!empty($couponNotice))
        <div class="rounded-xl bg-amber-500/15 border border-amber-500/30 p-3 text-amber-800 dark:text-amber-200 text-xs flex items-center gap-2.5">
            <i data-lucide="ticket-percent" class="w-4 h-4 text-amber-500 shrink-0"></i>
            <span>{{ $couponNotice }} (مبلغ فاکتور بدون این کد محاسبه شده است.)</span>
        </div>
    @endif
    @if($errors->any())
        <div class="rounded-xl bg-rose-500/15 border border-rose-500/30 p-3 text-rose-700 dark:text-rose-200 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 shrink-0"></i>
                    <span>{{ $err }}</span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- کارت اصلی پیش‌فاکتور و فرم ارسال به درگاه زیبال --}}
    <form action="{{ route('admin.subscription.checkout') }}"
          method="POST"
          @submit="handleSubmit($event)"
          class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-6 shadow-sm space-y-5">
        @csrf
        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
        <input type="hidden" name="gateway" value="zibal">
        <input type="hidden" name="coupon_code" value="{{ $appliedCouponCode }}">

        {{-- مشخصات خریدار و سفارش --}}
        <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 p-4 space-y-2.5 text-xs">
            <div class="flex items-center justify-between border-b border-slate-200/80 dark:border-slate-700/60 pb-2.5">
                <span class="font-black text-slate-900 dark:text-white text-sm">جزئیات سفارش</span>
                <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400">درگاه: زیبال</span>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-slate-500 dark:text-slate-400">خریدار:</span>
                <span class="font-bold text-slate-800 dark:text-slate-100">{{ $user->name ?? 'طلافروشی' }} (<span dir="ltr" class="font-mono">{{ $user->phone ?? '---' }}</span>)</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500 dark:text-slate-400">بسته انتخابی:</span>
                <span class="font-black text-slate-900 dark:text-white">{{ $plan->name }} ({{ number_format($plan->duration_days) }} روز)</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500 dark:text-slate-400">انقضای فعلی حساب:</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 tabular-nums">{{ $jalaliExpiry }}</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-slate-500 dark:text-slate-400">تاریخ انقضای جدید پس از پرداخت:</span>
                <span class="font-black text-emerald-600 dark:text-emerald-400 tabular-nums">{{ $newJalaliExpiry }}</span>
            </div>
            <div class="pt-2 border-t border-slate-200/80 dark:border-slate-700/60 flex items-center justify-between">
                <span class="text-slate-500 dark:text-slate-400">مبلغ پایه بسته:</span>
                <span class="font-bold text-slate-700 dark:text-slate-200 tabular-nums">{{ number_format($baseAmount) }} تومان</span>
            </div>
            @if($discountAmount > 0)
                <div class="flex items-center justify-between text-emerald-600 dark:text-emerald-400">
                    <span>تخفیف ({{ $appliedCouponCode }}):</span>
                    <span class="font-bold tabular-nums">- {{ number_format($discountAmount) }} تومان</span>
                </div>
            @endif
            <div class="pt-2.5 border-t border-slate-200 dark:border-slate-700/60 flex items-center justify-between">
                <span class="font-black text-slate-900 dark:text-white">مبلغ نهایی قابل پرداخت:</span>
                <div class="text-left">
                    <div class="text-xl font-black text-amber-500 tabular-nums">{{ number_format($finalAmount) }} <span class="text-xs font-bold text-slate-500">تومان</span></div>
                </div>
            </div>
        </div>

        {{-- نوار اطمینان و نمادهای رسمی اینماد و زیبال --}}
        <div class="rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3.5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="space-y-1.5 text-[11px] text-slate-600 dark:text-slate-300 text-center sm:text-right">
                <div class="font-bold text-slate-800 dark:text-slate-100 flex items-center justify-center sm:justify-between gap-1.5">
                    <span class="inline-flex items-center gap-1.5">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400 shrink-0"></i>
                        <span>پرداخت امن با زیبال</span>
                    </span>
                </div>
                <div class="text-slate-500 dark:text-slate-400">
                    پشتیبانی تلفنی در صورت نیاز: <a href="tel:09001114025" dir="ltr" class="font-mono font-bold text-amber-600 dark:text-amber-400 hover:underline">0900 111 4025</a>
                </div>
            </div>

            <div class="shrink-0 flex items-center justify-center gap-2.5">
                <a referrerpolicy='origin' target='_blank' href='https://trustseal.enamad.ir/?id=9427688&Code=3Rrn2k176TMrxAZes8MqHtBavoYrc5Qe' aria-label="نماد اعتماد الکترونیکی طلالایو" style="min-width: 78px; min-height: 78px;" class="inline-flex items-center justify-center p-2 rounded-xl bg-white border border-slate-200 dark:border-white/10 shadow-sm hover:border-amber-500/50 transition-colors"><img referrerpolicy='origin' src='https://trustseal.enamad.ir/logo.aspx?id=9427688&Code=3Rrn2k176TMrxAZes8MqHtBavoYrc5Qe' alt='' width='60' height='60' style='cursor:pointer; width:60px; height:60px; object-fit:contain;' code='3Rrn2k176TMrxAZes8MqHtBavoYrc5Qe'></a>
                <div id="review-zibal-seal" style="min-width: 78px; min-height: 78px;" class="inline-flex items-center justify-center p-2 rounded-xl bg-white border border-slate-200 dark:border-white/10 shadow-sm hover:border-amber-500/50 transition-colors">
                    <script src="https://zibal.ir/trust/scripts/zibal-trust-v5.js?id=aYG8a2zkIg3hFw_RtD7K4Q" integrity="sha384-jXlaiy/Bsd7yaQjn3w/hIjhgGbG6mfLE0aGbMpoIhJHqO/wcm70+ZPHftRioLPF9" crossorigin="anonymous" type="text/javascript"></script>
                </div>
            </div>
        </div>

        {{-- قوانین خرید، امنیت و حریم خصوصی --}}
        <div class="space-y-2">
            <div class="flex items-center justify-between gap-2 flex-wrap text-xs">
                <h2 class="font-black text-slate-900 dark:text-white">قوانین خرید، امنیت و حریم خصوصی</h2>
                <div class="flex items-center gap-3 text-[11px] font-bold">
                    <a href="{{ route('public.terms') }}" target="_blank" rel="noopener" class="text-amber-600 dark:text-amber-400 hover:underline">قوانین کامل</a>
                    <a href="{{ route('public.privacy') }}" target="_blank" rel="noopener" class="text-amber-600 dark:text-amber-400 hover:underline">حریم خصوصی</a>
                </div>
            </div>
            <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 p-4 text-xs leading-relaxed text-slate-700 dark:text-slate-300 space-y-2.5">
                <p><strong>۱. ماهیت اشتراک و تمدید:</strong> اشتراک سامانه طلالایو به‌صورت دسترسی ابری و مدت‌دار ارائه می‌شود. در صورت تمدید پیش از پایان دوره جاری، مدت بسته جدید به انتهای اعتبار باقی‌مانده حساب افزوده می‌گردد.</p>
                <p><strong>۲. پرداخت و فعال‌سازی:</strong> تسویه آنلاین از طریق درگاه پرداخت زیبال انجام می‌شود و پس از تأیید بانکی تراکنش، اشتراک به‌طور خودکار فعال و رسید دیجیتال در بخش سوابق پرداخت صادر می‌گردد. در صورت کسر وجه و عدم فعال‌سازی، تراکنش مطابق ضوابط بانکی تعیین تکلیف می‌شود و با شماره فاکتور از طریق پشتیبانی (<a href="tel:09001114025" dir="ltr" class="font-mono font-bold text-amber-600 dark:text-amber-400">0900 111 4025</a>) قابل پیگیری است.</p>
                <p><strong>۳. داده‌های بازار و قیمت‌گذاری:</strong> نرخ‌های پایه از منابع مرجع دریافت می‌شوند. مسئولیت تعیین فرمول خرید، فروش، حاشیه سود و انطباق ارقام نمایش‌داده‌شده روی تابلوی فروشگاه با ضوابط صنفی بر عهده بهره‌بردار است.</p>
                <p><strong>۴. ضمانت بازگشت وجه:</strong> تا ۳۰ روز پس از فعال‌سازی اولیه، در صورت عدم رضایت از عملکرد سرویس، بازگشت وجه مطابق شرایط مندرج در صفحه تعرفه‌ها و از طریق ثبت درخواست نزد پشتیبانی انجام می‌شود.</p>
                <p><strong>۵. حفاظت از اطلاعات و حریم خصوصی:</strong> اطلاعات ثبت‌نامی، سوابق پرداخت و تصاویر بارگذاری‌شده در ویترین گالری صرفاً برای ارائه خدمات سامانه نگهداری می‌شود و در اختیار شخص ثالث قرار نمی‌گیرد (به‌جز تبادل اطلاعات ضروری با درگاه پرداخت زیبال و سرویس پیامک اطلاع‌رسانی).</p>
                <p><strong>۶. امنیت حساب و نمایشگرهای متصل:</strong> اتصال تلویزیون‌ها با توکن یکتا انجام می‌شود تا از تغییر غیرمجاز نرخ‌ها جلوگیری گردد. مسئولیت حفاظت از اطلاعات ورود، دسترسی پنل مدیریت و نشانی اختصاصی تابلوی فروشگاه بر عهده بهره‌بردار است.</p>
                <p><strong>۷. سوابق تراکنش و مدیریت اطلاعات:</strong> فاکتورها و سوابق مالی در پنل کاربری قابل مشاهده و چاپ است و درخواست اصلاح اطلاعات حساب یا بررسی نشست‌ها و دسترسی‌ها از طریق پشتیبانی (<a href="tel:09001114025" dir="ltr" class="font-mono font-bold text-amber-600 dark:text-amber-400">0900 111 4025</a>) پیگیری می‌شود.</p>
            </div>
        </div>

        {{-- تیک پذیرش الزامی قوانین --}}
        <label for="acceptReviewTermsCheckbox" class="flex items-start gap-2.5 p-3.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 cursor-pointer hover:border-amber-500/50 transition-colors">
            <input id="acceptReviewTermsCheckbox"
                   type="checkbox"
                   name="accept_terms"
                   value="1"
                   x-model="acceptedTerms"
                   :disabled="isRedirecting"
                   required
                   class="mt-0.5 w-4 h-4 accent-amber-500 shrink-0 cursor-pointer">
            <span class="text-xs font-bold text-slate-800 dark:text-slate-100 leading-relaxed">
                قوانین و شرایط بالا را مطالعه کرده و می‌پذیرم و آماده انتقال به درگاه بانکی زیبال برای پرداخت مبلغ <span class="text-amber-600 dark:text-amber-400 tabular-nums">{{ number_format($finalAmount) }}</span> تومان هستم.
            </span>
        </label>

        {{-- دکمه‌های اقدام نهایی --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-1">
            <a href="{{ route('admin.subscription.index') }}"
               class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs text-center">
                بازگشت و تغییر بسته
            </a>
            <button type="submit"
                    :disabled="!acceptedTerms || isRedirecting"
                    class="w-full sm:w-auto px-7 py-3 rounded-xl bg-gradient-to-r from-amber-500 via-amber-400 to-amber-500 hover:from-amber-400 hover:to-amber-400 text-slate-950 font-black text-xs shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                <template x-if="!isRedirecting">
                    <span class="inline-flex items-center gap-2">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                        <span>ورود به درگاه بانکی زیبال &larr;</span>
                    </span>
                </template>
                <template x-if="isRedirecting">
                    <span class="inline-flex items-center gap-2">
                        <span class="w-4 h-4 rounded-full animate-spin" style="border: 2px solid rgba(2, 6, 23, 0.3); border-top-color: #020617;"></span>
                        <span>در حال اتصال امن به درگاه زیبال...</span>
                    </span>
                </template>
            </button>
        </div>
    </form>
</div>

<script>
function subscriptionReviewPage() {
    return {
        acceptedTerms: false,
        isRedirecting: false,
        init() {
            window.addEventListener('pageshow', () => {
                this.isRedirecting = false;
            });
            this.$nextTick(() => {
                if (window.lucide) { window.lucide.createIcons(); }
            });
        },
        handleSubmit(event) {
            if (!this.acceptedTerms || this.isRedirecting) {
                event.preventDefault();
                return;
            }
            this.isRedirecting = true;
        }
    };
}
</script>
@endsection
