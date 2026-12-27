<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\Payment\CouponService;
use App\Services\Payment\PaymentService;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class SubscriptionController extends Controller
{
    /**
     * اطمینان از وجود جداول پایگاه داده در سرور
     */
    protected function ensureTablesExist(): void
    {
        if (Cache::get('schema_checked_subscription_v1')) {
            return;
        }

        $ok = true;

        if (!Schema::hasTable('subscription_plans') || !Schema::hasTable('payments')) {
            try {
                Artisan::call('migrate', ['--force' => true]);
                Log::info('Auto-migrated subscription tables successfully.');
            } catch (\Throwable $e) {
                $ok = false;
                Log::error('Auto-migration failed: ' . $e->getMessage());
            }
        }

        if (Schema::hasTable('subscription_plans') && DB::table('subscription_plans')->count() === 0) {
            try {
                DB::table('subscription_plans')->insert([
                    [
                        'name'           => 'اشتراک ۱ ماهه استاندارد',
                        'slug'           => '1-month',
                        'duration_days'  => 30,
                        'price'          => 690000,
                        'original_price' => 690000,
                        'badge_text'     => null,
                        'features'       => json_encode([
                            'دسترسی به کلیه مظنه‌ها و حباب‌ها',
                            'اتصال آنی به تلویزیون هوشمند',
                            'شخصی‌سازی نام و لوگوی گالری',
                            'پشتیبانی فنی و آپدیت لحظه‌ای'
                        ], JSON_UNESCAPED_UNICODE),
                        'is_popular'     => false,
                        'is_active'      => true,
                        'sort_order'     => 1,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ],
                    [
                        'name'           => 'اشتراک ۳ ماهه نقره‌ای',
                        'slug'           => '3-months',
                        'duration_days'  => 90,
                        'price'          => 1790000,
                        'original_price' => 2070000,
                        'badge_text'     => '۱۵٪ تخفیف',
                        'features'       => json_encode([
                            'دسترسی به تمامی امکانات تابلو',
                            'فرمول‌ساز پیشرفته محاسبه سود',
                            'پایداری ۱۰۰٪ بدون قطعی',
                            'پشتیبانی اولویت‌دار'
                        ], JSON_UNESCAPED_UNICODE),
                        'is_popular'     => false,
                        'is_active'      => true,
                        'sort_order'     => 2,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ],
                    [
                        'name'           => 'اشتراک ۶ ماهه طلایی',
                        'slug'           => '6-months',
                        'duration_days'  => 180,
                        'price'          => 2890000,
                        'original_price' => 4140000,
                        'badge_text'     => '۳۰٪ تخفیف',
                        'features'       => json_encode([
                            'دسترسی نامحدود به تمامی امکانات',
                            'اسلایدشوی لوکس ویترین محصولات',
                            'شخصی‌سازی کامل تابلو و رنگ‌ها',
                            'پشتیبانی ویژه VIP'
                        ], JSON_UNESCAPED_UNICODE),
                        'is_popular'     => false,
                        'is_active'      => true,
                        'sort_order'     => 3,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ],
                    [
                        'name'           => 'اشتراک ۱ ساله الماس (ویژه)',
                        'slug'           => '12-months',
                        'duration_days'  => 365,
                        'price'          => 4700000,
                        'original_price' => 8280000,
                        'badge_text'     => 'بیشترین صرفه اقتصادی - محبوب‌ترین',
                        'features'       => json_encode([
                            'پکیج کامل تمام امکانات سامانه',
                            'بیش از ۵۰٪ تخفیف طلایی و استثنایی',
                            'سرور اختصاصی ابری پرسرعت',
                            'پشتیبانی اختصاصی ۲۴ ساعته',
                            'فرمول‌ساز و اسلایدشو نامحدود'
                        ], JSON_UNESCAPED_UNICODE),
                        'is_popular'     => true,
                        'is_active'      => true,
                        'sort_order'     => 4,
                        'created_at'     => now(),
                        'updated_at'     => now(),
                    ],
                ]);
                Log::info('Auto-seeded subscription plans successfully.');
            } catch (\Throwable $e) {
                $ok = false;
                Log::error('Auto-seed subscription_plans failed: ' . $e->getMessage());
            }
        }

        if (Schema::hasTable('coupons')) {
            try {
                if (DB::table('coupons')->count() === 0) {
                    DB::table('coupons')->insert([
                        'code'         => 'TALALIVE10',
                        'title'        => 'تخفیف ۱۰ درصدی راه‌اندازی طلالایو',
                        'type'         => 'percent',
                        'value'        => 10,
                        'min_amount'   => 500000,
                        'max_discount' => 500000,
                        'usage_limit'  => 1000,
                        'used_count'   => 0,
                        'is_active'    => true,
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                }

                // درج اولیه کوپن‌های خوش‌آمد فقط در صورت نبودن (بدون بازنویسی تغییرات ادمین)
                foreach (['WELCOME72', 'WELCOME48'] as $welcomeCode) {
                    if (!DB::table('coupons')->where('code', $welcomeCode)->exists()) {
                        DB::table('coupons')->insert([
                            'code'         => $welcomeCode,
                            'title'        => 'تخفیف ویژه ۷۲ ساعت اول ثبت‌نام گالری',
                            'type'         => 'fixed',
                            'value'        => 740000,
                            'min_amount'   => 4000000,
                            'max_discount' => 740000,
                            'usage_limit'  => null,
                            'used_count'   => 0,
                            'is_active'    => true,
                            'created_at'   => now(),
                            'updated_at'   => now(),
                        ]);
                    }
                }
            } catch (\Throwable $e) {
                $ok = false;
                Log::error('Auto-seed coupons failed: ' . $e->getMessage());
            }
        }
        if (Schema::hasTable('payments') && !Schema::hasColumn('payments', 'receipt_path')) {
            try {
                \Illuminate\Support\Facades\Schema::table('payments', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->string('receipt_path', 255)->nullable()->after('card_pan');
                });
            } catch (\Throwable $e) {
                $ok = false;
                Log::error('Auto-migration receipt_path failed in SubscriptionController: ' . $e->getMessage());
            }
        }

        if ($ok) {
            Cache::put('schema_checked_subscription_v1', true, 86400);
        }
    }

    /**
     * نمایش پرتال مدیریت اشتراک، انتخاب پکیج و سوابق پرداخت
     */
    public function index()
    {
        $this->ensureTablesExist();

        $user = Auth::user();
        $plans = SubscriptionPlan::active()->get();
        $payments = $user->payments()->with(['plan', 'coupon'])->latest()->paginate(10);
        
        $daysRemaining = $user->trialDaysRemaining();
        $isSubscribed = $user->isSubscribed();
        $jalaliExpiry = User::toJalali($user->expires_at, false);

        $onlineGatewaysEnabled = $this->isOnlineGatewayAvailable();
        $bankInfo = config('subscription.bank', [
            'bank_name'             => 'بانک ملی ایران',
            'card_number'           => '6037997205693782',
            'card_number_formatted' => '6037 - 9972 - 0569 - 3782',
            'account_owner'         => 'بهمن شاکری',
        ]);

        $baseExpiry = ($user->expires_at && $user->expires_at->isFuture()) ? $user->expires_at->copy() : now();
        $planNewExpiries = [];
        foreach ($plans as $plan) {
            $planNewExpiries[$plan->id] = User::toJalali($baseExpiry->copy()->addDays((int) $plan->duration_days), false);
        }

        $isWelcomePeriod = $user->isEligibleForWelcomeOffer();
        $welcomeHoursLeft = $user->welcomeOfferHoursLeft();

        return view('admin.subscription.index', compact(
            'user',
            'plans',
            'payments',
            'daysRemaining',
            'isSubscribed',
            'jalaliExpiry',
            'planNewExpiries',
            'onlineGatewaysEnabled',
            'bankInfo',
            'isWelcomePeriod',
            'welcomeHoursLeft'
        ));
    }

    /**
     * ثبت فیش واریزی کارت به کارت و ایجاد فاکتور در انتظار تایید
     */
    public function submitReceipt(Request $request, CouponService $couponService, SmsService $smsService)
    {
        $this->ensureTablesExist();

        $request->validate([
            'plan_id'       => ['required', 'exists:subscription_plans,id'],
            'receipt_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'card_pan'      => ['nullable', 'string', 'max:30'],
            'reference_id'  => ['nullable', 'string', 'max:50'],
            'coupon_code'   => ['nullable', 'string', 'max:50'],
            'description'   => ['nullable', 'string', 'max:1000'],
        ], [
            'plan_id.required'       => 'لطفاً پلن مورد نظر خود را انتخاب فرمایید.',
            'receipt_image.required' => 'لطفاً تصویر فیش یا رسید واریزی را پیوست نمایید.',
            'receipt_image.mimes'    => 'فرمت فایل انتخابی باید یکی از فرمت‌های JPG، PNG، WEBP یا PDF باشد.',
            'receipt_image.max'      => 'حداکثر حجم مجاز برای تصویر فیش ۵ مگابایت است.',
        ]);

        $user = Auth::user();
        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($request->plan_id);

        $baseAmount = (int) $plan->price;
        $discountAmount = 0;
        $couponId = null;

        // بررسی و اعمال کد تخفیف در صورت ارسال
        if ($request->filled('coupon_code')) {
            $couponResult = $couponService->applyCoupon($request->coupon_code, $baseAmount, $user);
            if ($couponResult['success']) {
                $discountAmount = $couponResult['discount_amount'];
                $couponId = $couponResult['coupon']->id;
            }
        }

        $finalAmount = max(0, $baseAmount - $discountAmount);

        // آپلود و ذخیره‌سازی تصویر فیش
        $file = $request->file('receipt_image');
        $ext = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = 'receipt_' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;

        $publicDir = public_path('uploads/receipts');
        $publicHtmlDir = base_path('public_html/uploads/receipts');

        if (!is_dir($publicDir)) {
            @mkdir($publicDir, 0755, true);
        }
        if (!is_dir($publicHtmlDir)) {
            @mkdir($publicHtmlDir, 0755, true);
        }

        $file->move($publicDir, $filename);
        if (is_dir($publicHtmlDir) && realpath($publicDir) !== realpath($publicHtmlDir)) {
            @copy($publicDir . DIRECTORY_SEPARATOR . $filename, $publicHtmlDir . DIRECTORY_SEPARATOR . $filename);
        }

        $receiptRelativePath = 'uploads/receipts/' . $filename;

        // ایجاد رکورد پرداخت در وضعیت در انتظار تایید
        $payment = Payment::create([
            'invoice_no'      => Payment::generateInvoiceNo(),
            'user_id'         => $user->id,
            'plan_id'         => $plan->id,
            'coupon_id'       => $couponId,
            'amount'          => $finalAmount,
            'discount_amount' => $discountAmount,
            'gateway'         => 'card_to_card',
            'status'          => 'pending',
            'receipt_path'    => $receiptRelativePath,
            'card_pan'        => $request->input('card_pan'),
            'reference_id'    => $request->input('reference_id'),
            'ip_address'      => $request->ip(),
            'description'     => $request->input('description') ?: "واریز کارت به کارت برای {$plan->name} توسط {$user->name}",
            'metadata'        => [
                'submitted_at' => now()->toDateTimeString(),
                'client_ua'    => $request->userAgent(),
            ],
        ]);

        return back()->with('success', 'تصویر فیش واریزی با شماره فاکتور ' . $payment->invoice_no . ' با موفقیت ثبت شد و در صف تایید مدیریت قرار گرفت. پس از بررسی، اشتراک شما بلافاصله فعال خواهد شد.');
    }

    /**
     * اعتبارسنجی ایجکس کد تخفیف
     */
    public function applyCoupon(Request $request, CouponService $couponService)
    {
        $request->validate([
            'code'    => ['required', 'string'],
            'plan_id' => ['required', 'exists:subscription_plans,id'],
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        $result = $couponService->applyCoupon($request->code, $plan->price, Auth::user());

        return response()->json($result);
    }

    /**
     * بررسی در دسترس بودن درگاه آنلاین زیبال در محیط فعلی
     */
    protected function isOnlineGatewayAvailable(): bool
    {
        $zibalMerchant = trim((string) config('services.zibal.merchant_id', ''));
        $zibalConfigured = $zibalMerchant !== '' && $zibalMerchant !== 'zibal';

        return (bool) config('subscription.online_gateways_enabled', false)
            && (!app()->environment('production') || $zibalConfigured);
    }

    /**
     * صفحه مستقل پیش‌فاکتور، قوانین خرید و تایید نهایی قبل از انتقال به درگاه زیبال
     */
    public function review(Request $request, CouponService $couponService)
    {
        $this->ensureTablesExist();

        if (!$this->isOnlineGatewayAvailable()) {
            return redirect()->route('admin.subscription.index')
                ->with('error', 'درگاه پرداخت آنلاین زیبال در حال حاضر فعال نیست. لطفاً از روش کارت به کارت استفاده کنید.');
        }

        $planId = (int) $request->query('plan_id', 0);
        $plan = SubscriptionPlan::where('is_active', true)->find($planId);
        if (!$plan) {
            return redirect()->route('admin.subscription.index')
                ->with('error', 'لطفاً ابتدا یک بسته اشتراک معتبر انتخاب کنید.');
        }

        $user = Auth::user();
        $baseAmount = (int) $plan->price;
        $discountAmount = 0;
        $appliedCouponCode = '';
        $couponNotice = null;

        $requestedCoupon = trim((string) $request->query('coupon_code', ''));
        if ($requestedCoupon !== '') {
            $couponResult = $couponService->applyCoupon($requestedCoupon, $baseAmount, $user);
            if ($couponResult['success']) {
                $discountAmount = (int) $couponResult['discount_amount'];
                $appliedCouponCode = (string) ($couponResult['coupon']->code ?? $requestedCoupon);
            } else {
                $couponNotice = $couponResult['message'] ?? 'کد تخفیف واردشده معتبر نیست.';
            }
        }

        $finalAmount = max(1000, $baseAmount - $discountAmount);
        $finalAmountRials = $finalAmount * 10;

        $jalaliExpiry = $user->expires_at ? User::toJalali($user->expires_at, false) : 'ثبت نشده';
        $baseExpiry = ($user->expires_at && $user->expires_at->isFuture()) ? $user->expires_at->copy() : now();
        $newJalaliExpiry = User::toJalali($baseExpiry->copy()->addDays((int) $plan->duration_days), false);

        return view('admin.subscription.review', compact(
            'user',
            'plan',
            'baseAmount',
            'discountAmount',
            'appliedCouponCode',
            'couponNotice',
            'finalAmount',
            'finalAmountRials',
            'jalaliExpiry',
            'newJalaliExpiry'
        ));
    }

    /**
     * صدور فاکتور موقت و هدایت امن به درگاه پرداخت
     */
    public function checkout(Request $request, PaymentService $paymentService, CouponService $couponService)
    {
        $this->ensureTablesExist();

        $request->validate([
            'plan_id'      => ['required', 'exists:subscription_plans,id'],
            'gateway'      => ['nullable', 'in:zibal'],
            'coupon_code'  => ['nullable', 'string'],
            'accept_terms' => ['accepted'],
        ], [
            'plan_id.required'      => 'لطفاً پلن مورد نظر خود را انتخاب فرمایید.',
            'gateway.in'            => 'درگاه پرداخت فعال سامانه فقط زیبال است.',
            'accept_terms.accepted' => 'برای ادامه و انتقال به درگاه پرداخت، مطالعه و پذیرش قوانین استفاده الزامی است.',
        ]);

        $user = Auth::user();
        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($request->plan_id);
        $gateway = 'zibal';

        $baseAmount = (int) $plan->price;
        $discountAmount = 0;
        $couponId = null;

        // بررسی کد تخفیف در صورت ارسال
        if ($request->filled('coupon_code')) {
            $couponResult = $couponService->applyCoupon($request->coupon_code, $baseAmount, $user);
            if ($couponResult['success']) {
                $discountAmount = $couponResult['discount_amount'];
                $couponId = $couponResult['coupon']->id;
            }
        }

        $finalAmount = max(1000, $baseAmount - $discountAmount); // حداقل ۱۰۰۰ تومان طبق قوانین شاپرک

        // ایجاد تراکنش مالی جدید با وضعیت در انتظار (pending) همراه با ثبت نسخه و زمان پذیرش قوانین
        $payment = Payment::create([
            'invoice_no'      => Payment::generateInvoiceNo(),
            'user_id'         => $user->id,
            'plan_id'         => $plan->id,
            'coupon_id'       => $couponId,
            'amount'          => $finalAmount,
            'discount_amount' => $discountAmount,
            'gateway'         => $gateway,
            'status'          => 'pending',
            'ip_address'      => $request->ip(),
            'description'     => "خرید {$plan->name} توسط {$user->name}",
            'metadata'        => [
                'terms_version'     => '1.0',
                'terms_accepted_at' => now()->toIso8601String(),
                'terms_accepted_ip' => $request->ip(),
            ],
        ]);

        $callbackUrl = route('admin.subscription.callback', ['gateway' => $gateway, 'invoice' => $payment->invoice_no]);
        $gatewayResponse = $paymentService->requestPayment($payment, $gateway, $callbackUrl);

        if (!$gatewayResponse['success']) {
            $payment->update(['status' => 'failed', 'description' => $gatewayResponse['message']]);
            return back()->with('error', $gatewayResponse['message'] ?? 'خطا در برقراری ارتباط با درگاه پرداخت.');
        }

        return redirect()->away($gatewayResponse['redirect_url']);
    }

    /**
     * مدیریت بازگشت از درگاه پرداخت و فعال‌سازی اشتراک
     */
    public function callback(Request $request, string $gateway, PaymentService $paymentService, SmsService $smsService)
    {
        // یافتن تراکنش مرتبط بر اساس trackId، orderId یا شماره فاکتور
        $trackId   = trim((string) $request->input('trackId', ''));
        $orderId   = trim((string) $request->input('orderId', ''));
        $invoiceNo = trim((string) $request->input('invoice', ''));

        $payment = null;
        if ($trackId !== '') {
            $payment = Payment::where('transaction_id', $trackId)->first();
        }
        if (!$payment && $invoiceNo !== '') {
            $payment = Payment::where('invoice_no', $invoiceNo)->first();
        }
        if (!$payment && $orderId !== '') {
            $payment = Payment::where('invoice_no', $orderId)->first();
        }

        if (!$payment) {
            return redirect()->route('admin.subscription.index')
                ->with('error', 'اطلاعات تراکنش یافت نشد یا درخواست معتبر نمی‌باشد.');
        }

        // بررسی اولیه قبل از فراخوانی شبکه (بدون نگهداری قفل دیتابیس هنگام درخواست HTTP)
        if ($payment->status === 'paid') {
            if (Auth::check() && (int) Auth::id() === (int) $payment->user_id) {
                return redirect()->route('admin.subscription.invoice', $payment->id)
                    ->with('success', 'این تراکنش قبلاً با موفقیت پرداخت و تأیید گردیده است.');
            }
            return redirect()->route('admin.login')
                ->with('success', 'این تراکنش قبلاً با موفقیت پرداخت و تأیید گردیده است. جهت مشاهده فاکتور وارد حساب کاربری خود شوید.');
        }

        // استعلام درگاه خارج از DB::transaction تا قفل رکوردها روی شبکه معطل نماند
        $verifyResult = $paymentService->verifyPayment($payment, $request);

        if (!$verifyResult['success']) {
            if (!empty($verifyResult['skip_fail_update'])) {
                $failTarget = Auth::check() ? 'admin.subscription.index' : 'admin.login';
                return redirect()->route($failTarget)
                    ->with('error', $verifyResult['message'] ?? 'درخواست تأیید پرداخت معتبر نمی‌باشد.');
            }

            $alreadyPaid = DB::transaction(function () use ($payment, $verifyResult) {
                $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->first();
                if (!$lockedPayment) {
                    return false;
                }
                if ($lockedPayment->status === 'paid') {
                    return true;
                }
                $lockedPayment->update([
                    'status'      => 'failed',
                    'description' => $verifyResult['message'] ?? 'تراکنش ناموفق بود.',
                ]);
                return false;
            });

            if ($alreadyPaid) {
                if (Auth::check() && (int) Auth::id() === (int) $payment->user_id) {
                    return redirect()->route('admin.subscription.invoice', $payment->id)
                        ->with('success', 'این تراکنش قبلاً با موفقیت پرداخت و تأیید گردیده است.');
                }
                return redirect()->route('admin.login')
                    ->with('success', 'این تراکنش قبلاً با موفقیت پرداخت و تأیید گردیده است. جهت مشاهده فاکتور وارد حساب کاربری خود شوید.');
            }

            $failTarget = Auth::check() ? 'admin.subscription.index' : 'admin.login';
            return redirect()->route($failTarget)
                ->with('error', $verifyResult['message'] ?? 'پرداخت انجام نشد یا توسط شما لغو گردید.');
        }

        // تراکنش کوتاه و اتمیک با بررسی مجدد Idempotency
        $outcome = DB::transaction(function () use ($payment, $gateway, $verifyResult) {
            $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->first();

            if ($lockedPayment->status === 'paid') {
                return [
                    'already_paid' => true,
                    'payment_id'   => $lockedPayment->id,
                    'user_id'      => $lockedPayment->user_id,
                    'notify'       => null,
                ];
            }

            // ۱. به‌روزرسانی تراکنش به وضعیت موفق
            $lockedPayment->update([
                'status'       => 'paid',
                'reference_id' => $verifyResult['reference_id'] ?? null,
                'card_pan'     => $verifyResult['card_pan'] ?? null,
                'paid_at'      => now(),
                'metadata'     => array_merge($lockedPayment->metadata ?? [], ['verify' => $verifyResult]),
            ]);

            // ۲. تمدید هوشمند اعتبار کاربر (بدون سوختن روزهای قبلی)
            $user = User::where('id', $lockedPayment->user_id)->lockForUpdate()->first();
            $planDays = $lockedPayment->plan ? $lockedPayment->plan->duration_days : 30;

            if ($user->expires_at && $user->expires_at->isFuture()) {
                $user->expires_at = $user->expires_at->addDays($planDays);
            } else {
                $user->expires_at = now()->addDays($planDays);
            }

            // فعال‌سازی آنی حساب
            $user->is_approved = true;
            $user->save();

            // ۳. افزایش شمارنده مصرف کد تخفیف در صورت استفاده
            if ($lockedPayment->coupon) {
                $lockedPayment->coupon->increment('used_count');
            }

            // ۴. ثبت لاگ امنیتی
            AuditLog::create([
                'id'          => 'pay-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                'actor'       => $user->name ?? $user->phone ?? 'کاربر',
                'action'      => 'subscription_purchased_online',
                'entity_type' => 'payment',
                'entity_id'   => (string) $lockedPayment->id,
                'payload'     => json_encode([
                    'plan'         => $lockedPayment->plan?->name,
                    'amount'       => $lockedPayment->amount,
                    'reference_id' => $lockedPayment->reference_id,
                    'gateway'      => $gateway,
                    'new_expiry'   => $user->expires_at->toDateTimeString(),
                ], JSON_UNESCAPED_UNICODE),
                'created_at'  => now(),
            ]);

            return [
                'already_paid' => false,
                'payment_id'   => $lockedPayment->id,
                'user_id'      => $lockedPayment->user_id,
                'notify'       => [
                    'user_phone'   => $user->phone ?? '',
                    'user_name'    => $user->name ?? 'طلافروشی',
                    'plan_name'    => $lockedPayment->plan?->name ?? 'اشتراک طلالایو',
                    'amount'       => $lockedPayment->amount,
                    'reference_id' => $lockedPayment->reference_id ?? '---',
                    'shamsi_expiry'=> User::toJalali($user->expires_at, false),
                ],
            ];
        });

        // ۵. ارسال پیامک‌های سیستمی پس از commit تراکنش (بدون نگه داشتن قفل دیتابیس)
        if (!$outcome['already_paid'] && !empty($outcome['notify'])) {
            $n = $outcome['notify'];
            try {
                $smsService->sendPaymentSuccess(
                    $n['user_phone'],
                    $n['plan_name'],
                    $n['amount'],
                    $n['reference_id'],
                    $n['shamsi_expiry']
                );
                $smsService->notifyAdminPayment(
                    $n['user_name'],
                    $n['user_phone'],
                    $n['plan_name'],
                    $n['amount'],
                    $n['reference_id']
                );
            } catch (\Throwable $e) {
                Log::warning('Payment success SMS dispatch failed: ' . $e->getMessage());
            }
        }

        // عدم لاگین خودکار در callback عمومی پرداخت برای جلوگیری از سوءاستفاده سشن
        if (Auth::check() && (int) Auth::id() === (int) $outcome['user_id']) {
            return redirect()->route('admin.subscription.invoice', $outcome['payment_id'])
                ->with('success', 'پرداخت با موفقیت انجام شد و اعتبار تابلوی شما تمدید گردید.');
        }

        return redirect()->route('admin.login')
            ->with('success', 'پرداخت با موفقیت انجام شد و اعتبار تابلوی شما تمدید گردید. برای مشاهده فاکتور وارد حساب خود شوید.');
    }

    /**
     * نمایش فاکتور و رسید رسمی دیجیتال با امکان چاپ
     */
    public function invoice(Payment $payment)
    {
        $user = Auth::user();

        // دسترسی فقط برای صاحب فاکتور یا سوپرادمین
        if ($payment->user_id !== $user->id && !$user->is_super_admin) {
            abort(403, 'شما دسترسی به مشاهده این فاکتور را ندارید.');
        }

        $payment->load(['user', 'plan', 'coupon']);
        $jalaliPaidAt = $payment->paid_at ? User::toJalali($payment->paid_at) : 'ثبت نشده';
        $jalaliUserExpiry = User::toJalali($payment->user?->expires_at, false);

        return view('admin.subscription.invoice', compact('payment', 'jalaliPaidAt', 'jalaliUserExpiry'));
    }
}
