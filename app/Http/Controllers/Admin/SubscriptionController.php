<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\SpecialOffer;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\AdminBotNotificationService;
use App\Services\Payment\CouponService;
use App\Services\Payment\PaymentService;
use App\Services\Payment\PaymentSettlementService;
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
                        [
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
                        ],
                        [
                            'code'         => 'WELCOME72',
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
                        ],
                        [
                            'code'         => 'WELCOME48',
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
                        ],
                    ]);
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
    public function index(Request $request)
    {
        $this->ensureTablesExist();

        $user = Auth::user();
        $plans = SubscriptionPlan::active()->board()->get();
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

        $activeOffer = SpecialOffer::active();
        $showSpecialOffer = $activeOffer && $activeOffer->show_pricing && $activeOffer->isAvailableForUser($user);
        $activeOfferCoupon = $showSpecialOffer ? $activeOffer->normalizedCouponCode() : '';
        $activeOfferPlanSlug = $showSpecialOffer ? ($activeOffer->target_plan_slug ?: '12-months') : '';
        $requestedCoupon = strtoupper(trim((string) ($request->query('coupon') ?? $request->query('coupon_code') ?? '')));

        $initialAutoCoupon = '';
        $initialAutoPlanSlug = '';
        if ($requestedCoupon !== '') {
            $initialAutoCoupon = $requestedCoupon;
            $initialAutoPlanSlug = $activeOfferPlanSlug !== '' && $requestedCoupon === $activeOfferCoupon
                ? $activeOfferPlanSlug
                : '12-months';
        } elseif ($showSpecialOffer && $activeOfferCoupon !== '') {
            $initialAutoCoupon = $activeOfferCoupon;
            $initialAutoPlanSlug = $activeOfferPlanSlug;
        } elseif ($isWelcomePeriod) {
            $initialAutoCoupon = 'WELCOME72';
            $initialAutoPlanSlug = '12-months';
        }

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
            'welcomeHoursLeft',
            'activeOffer',
            'showSpecialOffer',
            'activeOfferCoupon',
            'activeOfferPlanSlug',
            'initialAutoCoupon',
            'initialAutoPlanSlug'
        ));
    }

    /**
     * ثبت فیش واریزی کارت به کارت و ایجاد فاکتور در انتظار تایید
     */
    public function submitReceipt(
        Request $request,
        CouponService $couponService,
        SmsService $smsService,
        AdminBotNotificationService $botNotificationService
    ) {
        $this->ensureTablesExist();

        $request->validate([
            'plan_id'       => ['required', 'exists:subscription_plans,id'],
            'receipt_image' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'card_pan'      => ['nullable', 'string', 'max:30'],
            'reference_id'  => ['nullable', 'string', 'max:50'],
            'coupon_code'   => ['nullable', 'string', 'max:50'],
            'description'   => ['nullable', 'string', 'max:1000'],
            'accept_terms'  => ['accepted'],
        ], [
            'plan_id.required'       => 'لطفاً پلن مورد نظر خود را انتخاب فرمایید.',
            'receipt_image.required' => 'لطفاً تصویر فیش یا رسید واریزی را پیوست نمایید.',
            'receipt_image.mimes'    => 'فرمت فایل انتخابی باید یکی از فرمت‌های JPG، PNG، WEBP یا PDF باشد.',
            'receipt_image.max'      => 'حداکثر حجم مجاز برای تصویر فیش ۵ مگابایت است.',
            'accept_terms.accepted'  => 'برای ثبت فیش واریزی، مطالعه و پذیرش قوانین استفاده الزامی است.',
        ]);

        $user = Auth::user();
        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($request->plan_id);
        $isApiPlan = $plan->isApiPlan();

        $baseAmount = (int) $plan->price;
        $annualDiscountPercent = 0;
        $annualDiscountAmount = 0;
        $couponDiscountAmount = 0;
        $discountAmount = 0;
        $couponId = null;

        if ($isApiPlan) {
            $pricing = app(\App\Services\ApiAccessService::class)->computeApiPlanPricing(
                $plan,
                $user,
                (string) $request->input('coupon_code', ''),
                $couponService,
                false
            );
            if (!empty($pricing['coupon_error'])) {
                return back()->withInput()->with('error', $pricing['coupon_error']);
            }
            $annualDiscountPercent = (int) $pricing['annual_discount_percent'];
            $annualDiscountAmount = (int) $pricing['annual_discount_amount'];
            $couponDiscountAmount = (int) $pricing['coupon_discount_amount'];
            $discountAmount = (int) $pricing['total_discount_amount'];
            $couponId = $pricing['coupon_id'];
            $finalAmount = (int) $pricing['final_amount'];
        } else {
            // بررسی سخت‌گیرانه کد تخفیف (جلوگیری از نادیده‌گرفتن بی‌صدای کد نامعتبر)
            $rawCoupon = trim((string) $request->input('coupon_code', ''));
            if ($rawCoupon !== '') {
                $couponResult = $couponService->applyCoupon($rawCoupon, $baseAmount, $user, false);
                if (!$couponResult['success']) {
                    return back()->withInput()->with('error', $couponResult['message'] ?? 'کد تخفیف واردشده معتبر نیست.');
                }
                $couponDiscountAmount = (int) $couponResult['discount_amount'];
                $discountAmount = $couponDiscountAmount;
                $couponId = $couponResult['coupon']->id;
            }
            $finalAmount = max(0, $baseAmount - $discountAmount);
        }

        // تعیین پسوند امن بر اساس MIME واقعی فایل و ذخیره در مسیر خصوصی غیرعمومی
        $file = $request->file('receipt_image');
        $guessedExt = strtolower((string) $file->guessExtension());
        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
        if (!in_array($guessedExt, $allowedExts, true)) {
            return back()->withInput()->with('error', 'فرمت واقعی فایل فیش معتبر نیست. فقط JPG، PNG، WEBP یا PDF مجاز است.');
        }

        $filename = 'receipt_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $guessedExt;
        $privateDir = storage_path('app/private/receipts');
        if (!is_dir($privateDir)) {
            @mkdir($privateDir, 0750, true);
        }

        $file->move($privateDir, $filename);
        $receiptRelativePath = 'private/receipts/' . $filename;

        // ایجاد رکورد پرداخت در وضعیت در انتظار تایید همراه با اسنپ‌شات پلن و پذیرش قوانین
        $payment = Payment::create([
            'invoice_no'         => Payment::generateInvoiceNo(),
            'user_id'            => $user->id,
            'plan_id'            => $plan->id,
            'plan_name'          => $plan->name,
            'plan_price'         => $baseAmount,
            'plan_duration_days' => (int) $plan->duration_days,
            'product_type'       => $isApiPlan ? 'api' : 'board',
            'api_tier'           => $isApiPlan ? (string) $plan->api_tier : null,
            'coupon_id'          => $couponId,
            'amount'             => $finalAmount,
            'discount_amount'    => $discountAmount,
            'gateway'            => 'card_to_card',
            'status'             => 'pending',
            'receipt_path'       => $receiptRelativePath,
            'card_pan'           => $request->filled('card_pan') ? trim((string) $request->input('card_pan')) : null,
            'reference_id'       => $request->filled('reference_id') ? trim((string) $request->input('reference_id')) : null,
            'ip_address'         => $request->ip(),
            'description'        => $request->input('description') ?: "واریز کارت به کارت برای {$plan->name} توسط {$user->name}",
            'metadata'           => [
                'submitted_at'            => now()->toIso8601String(),
                'client_ua'               => $request->userAgent(),
                'terms_version'           => '1.0',
                'terms_accepted_at'       => now()->toIso8601String(),
                'terms_accepted_ip'       => $request->ip(),
                'annual_discount_percent' => $annualDiscountPercent,
                'annual_discount_amount'  => $annualDiscountAmount,
                'coupon_discount_amount'  => $couponDiscountAmount,
            ],
        ]);

        AuditLog::create([
            'id'          => 'rcpt-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name ?? $user->phone ?? 'کاربر',
            'action'      => 'card_receipt_submitted',
            'entity_type' => 'payment',
            'entity_id'   => (string) $payment->id,
            'payload'     => [
                'invoice_no'   => $payment->invoice_no,
                'plan'         => $plan->name,
                'amount'       => $finalAmount,
                'reference_id' => $payment->reference_id,
            ],
            'created_at'  => now(),
        ]);

        // ثبت اعلان سیستمی و ارسال فوری به ربات‌های فعال ادمین (بله / تلگرام)
        try {
            $smsService->notifyAdminPayment(
                $user->name ?? 'طلافروشی',
                $user->phone ?? '',
                $plan->name,
                $finalAmount,
                $payment->reference_id ?: $payment->invoice_no
            );
        } catch (\Throwable $e) {
            Log::warning('Receipt SMS log failed: ' . $e->getMessage());
        }

        try {
            $adminMsg = implode("\n", [
                '🧾 فیش واریزی کارت‌به‌کارت جدید ثبت شد',
                "فاکتور: {$payment->invoice_no}",
                "مشتری: {$user->name} ({$user->phone})",
                "بسته: {$plan->name}",
                'مبلغ: ' . number_format($finalAmount) . ' تومان',
                'کد پیگیری: ' . ($payment->reference_id ?: 'ثبت نشده'),
                'بررسی و تایید: ' . route('admin.transactions.index'),
            ]);
            app()->terminating(function () use ($botNotificationService, $adminMsg) {
                try {
                    $botNotificationService->sendToActivePlatforms($adminMsg);
                } catch (\Throwable $e) {
                    Log::warning('Receipt bot notification failed: ' . $e->getMessage());
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Receipt bot notification setup failed: ' . $e->getMessage());
        }

        return back()->with('success', 'تصویر فیش واریزی با شماره فاکتور ' . $payment->invoice_no . ' با موفقیت ثبت شد و در صف تایید مدیریت قرار گرفت. پس از بررسی، اشتراک شما بلافاصله فعال خواهد شد.');
    }

    /**
     * دانلود/نمایش امن فیش بانکی فقط برای صاحب فاکتور یا سوپرادمین
     */
    public function receipt(Payment $payment)
    {
        $user = Auth::user();
        if ((int) $payment->user_id !== (int) $user->id && !$user->is_super_admin) {
            abort(403, 'شما دسترسی به مشاهده این فیش را ندارید.');
        }

        if (!$payment->receipt_path) {
            abort(404, 'فیشی برای این فاکتور ثبت نشده است.');
        }

        $safeName = basename(str_replace('\\', '/', $payment->receipt_path));
        if ($safeName === '' || $safeName === '.' || $safeName === '..') {
            abort(404, 'فایل فیش یافت نشد.');
        }

        $candidates = [
            storage_path('app/private/receipts/' . $safeName),
            base_path('public_html/uploads/receipts/' . $safeName),
            public_path('uploads/receipts/' . $safeName),
        ];

        $foundPath = null;
        foreach ($candidates as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                $foundPath = $candidate;
                break;
            }
        }

        if (!$foundPath) {
            abort(404, 'فایل فیش روی سرور یافت نشد.');
        }

        $ext = strtolower(pathinfo($foundPath, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'pdf'         => 'application/pdf',
            'png'         => 'image/png',
            'webp'        => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            default       => 'application/octet-stream',
        };

        return response()->file($foundPath, [
            'Content-Type'           => $mime,
            'Content-Disposition'    => 'inline; filename="receipt-' . $payment->invoice_no . '.' . ($ext ?: 'jpg') . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control'          => 'private, no-store, max-age=0',
        ]);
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

        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($request->plan_id);
        $forOnline = $request->input('method', 'online') === 'online';
        $user = Auth::user();

        if ($plan->isApiPlan()) {
            $pricing = app(\App\Services\ApiAccessService::class)->computeApiPlanPricing(
                $plan,
                $user,
                (string) $request->code,
                $couponService,
                $forOnline
            );
            if (!empty($pricing['coupon_error'])) {
                return response()->json([
                    'success' => false,
                    'message' => $pricing['coupon_error'],
                ]);
            }
            return response()->json([
                'success'                 => true,
                'code'                    => $pricing['coupon_code'],
                'title'                   => $pricing['coupon_title'],
                'annual_discount_percent' => $pricing['annual_discount_percent'],
                'annual_discount_amount'  => $pricing['annual_discount_amount'],
                'discount_amount'         => $pricing['total_discount_amount'],
                'final_amount'            => $pricing['final_amount'],
                'formatted_discount'      => number_format($pricing['total_discount_amount']) . ' تومان',
                'formatted_final'         => number_format($pricing['final_amount']) . ' تومان',
                'message'                 => 'کد تخفیف با موفقیت اعمال گردید.',
            ]);
        }

        $result = $couponService->applyCoupon($request->code, (int) $plan->price, $user, $forOnline);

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
        $isApiPlan = $plan->isApiPlan();
        $baseAmount = (int) $plan->price;
        $annualDiscountPercent = 0;
        $annualDiscountAmount = 0;
        $couponDiscountAmount = 0;
        $discountAmount = 0;
        $appliedCouponCode = '';
        $couponNotice = null;
        $requestedCoupon = trim((string) ($request->query('coupon_code') ?? $request->query('coupon') ?? ''));
        $noCoupon = $request->boolean('no_coupon');

        if ($isApiPlan) {
            $pricing = app(\App\Services\ApiAccessService::class)->computeApiPlanPricing(
                $plan,
                $user,
                $requestedCoupon,
                $couponService,
                true
            );
            $annualDiscountPercent = (int) $pricing['annual_discount_percent'];
            $annualDiscountAmount = (int) $pricing['annual_discount_amount'];
            $couponDiscountAmount = (int) $pricing['coupon_discount_amount'];
            $discountAmount = (int) $pricing['total_discount_amount'];
            $appliedCouponCode = (string) $pricing['coupon_code'];
            $couponNotice = $pricing['coupon_error'];
            $finalAmount = (int) $pricing['final_amount'];

            $jalaliExpiry = ($user->api_expires_at && $user->api_expires_at->isFuture())
                ? User::toJalali($user->api_expires_at, false)
                : ($user->hasAnnualBoardSubscription() ? 'هدیه اشتراک سالانه تابلو' : 'غیرفعال');
            $baseExpiry = ($user->api_expires_at && $user->api_expires_at->isFuture())
                ? $user->api_expires_at->copy()
                : now();
            $newJalaliExpiry = User::toJalali($baseExpiry->copy()->addDays((int) $plan->duration_days), false);
        } else {
            if ($requestedCoupon !== '') {
                $couponResult = $couponService->applyCoupon($requestedCoupon, $baseAmount, $user, true);
                if ($couponResult['success']) {
                    $couponDiscountAmount = (int) $couponResult['discount_amount'];
                    $discountAmount = $couponDiscountAmount;
                    $appliedCouponCode = (string) ($couponResult['coupon']->code ?? $requestedCoupon);
                } else {
                    $couponNotice = $couponResult['message'] ?? 'کد تخفیف واردشده معتبر نیست.';
                }
            } elseif (!$noCoupon) {
                $activeOffer = SpecialOffer::active();
                $offerCode = ($activeOffer && $activeOffer->show_pricing) ? $activeOffer->normalizedCouponCode() : '';
                $offerPlanSlug = $activeOffer ? ($activeOffer->target_plan_slug ?: '12-months') : '';
                if ($offerCode !== '' && $plan->slug === $offerPlanSlug && $activeOffer->isAvailableForUser($user)) {
                    $couponResult = $couponService->applyCoupon($offerCode, $baseAmount, $user, true);
                    if ($couponResult['success']) {
                        $couponDiscountAmount = (int) $couponResult['discount_amount'];
                        $discountAmount = $couponDiscountAmount;
                        $appliedCouponCode = (string) ($couponResult['coupon']->code ?? $offerCode);
                    }
                }
            }

            $finalAmount = max(1000, $baseAmount - $discountAmount);

            $jalaliExpiry = $user->expires_at ? User::toJalali($user->expires_at, false) : ($user->is_super_admin ? 'نامحدود (مدیر)' : 'نامحدود');
            $baseExpiry = ($user->expires_at && $user->expires_at->isFuture()) ? $user->expires_at->copy() : now();
            $newJalaliExpiry = $user->expires_at === null && !$user->is_super_admin
                ? 'نامحدود'
                : User::toJalali($baseExpiry->copy()->addDays((int) $plan->duration_days), false);
        }

        return view('admin.subscription.review', compact(
            'user',
            'plan',
            'isApiPlan',
            'baseAmount',
            'annualDiscountPercent',
            'annualDiscountAmount',
            'couponDiscountAmount',
            'discountAmount',
            'appliedCouponCode',
            'couponNotice',
            'finalAmount',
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

        if (!$this->isOnlineGatewayAvailable()) {
            return redirect()->route('admin.subscription.index')
                ->with('error', 'درگاه پرداخت آنلاین زیبال در حال حاضر فعال نیست. لطفاً از روش کارت به کارت استفاده کنید.');
        }

        $request->validate([
            'plan_id'      => ['required', 'exists:subscription_plans,id'],
            'gateway'      => ['nullable', 'in:zibal'],
            'coupon_code'  => ['nullable', 'string', 'max:50'],
            'accept_terms' => ['accepted'],
        ], [
            'plan_id.required'      => 'لطفاً پلن مورد نظر خود را انتخاب فرمایید.',
            'gateway.in'            => 'درگاه پرداخت فعال سامانه فقط زیبال است.',
            'accept_terms.accepted' => 'برای ادامه و انتقال به درگاه پرداخت، مطالعه و پذیرش قوانین استفاده الزامی است.',
        ]);

        $user = Auth::user();
        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($request->plan_id);
        $isApiPlan = $plan->isApiPlan();
        $gateway = 'zibal';

        // جلوگیری از ایجاد فاکتورهای تکراری در اثر کلیک پشت‌سرهم
        $recentPending = Payment::where('user_id', $user->id)
            ->where('plan_id', $plan->id)
            ->where('gateway', 'zibal')
            ->where('status', 'pending')
            ->whereNotNull('transaction_id')
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();
        if ($recentPending) {
            return back()->with('error', 'یک درخواست پرداخت برای همین بسته چند ثانیه پیش ثبت شده است. لطفاً چند لحظه صبر کنید یا مجدداً تلاش نمایید.');
        }

        $baseAmount = (int) $plan->price;
        $annualDiscountPercent = 0;
        $annualDiscountAmount = 0;
        $couponDiscountAmount = 0;
        $discountAmount = 0;
        $couponId = null;

        if ($isApiPlan) {
            $pricing = app(\App\Services\ApiAccessService::class)->computeApiPlanPricing(
                $plan,
                $user,
                (string) $request->input('coupon_code', ''),
                $couponService,
                true
            );
            if (!empty($pricing['coupon_error'])) {
                return back()->withInput()->with('error', $pricing['coupon_error'] . ' مبلغ کسر نشد؛ لطفاً کد تخفیف را بررسی یا حذف کنید.');
            }
            $annualDiscountPercent = (int) $pricing['annual_discount_percent'];
            $annualDiscountAmount = (int) $pricing['annual_discount_amount'];
            $couponDiscountAmount = (int) $pricing['coupon_discount_amount'];
            $discountAmount = (int) $pricing['total_discount_amount'];
            $couponId = $pricing['coupon_id'];
            $finalAmount = (int) $pricing['final_amount'];
        } else {
            // جلوگیری از حذف بی‌صدای کد تخفیف نامعتبر و شارژ مبلغ کامل
            $rawCoupon = trim((string) $request->input('coupon_code', ''));
            if ($rawCoupon !== '') {
                $couponResult = $couponService->applyCoupon($rawCoupon, $baseAmount, $user, true);
                if (!$couponResult['success']) {
                    return back()->withInput()->with('error', ($couponResult['message'] ?? 'کد تخفیف واردشده معتبر نیست.') . ' مبلغ کسر نشد؛ لطفاً کد تخفیف را بررسی یا حذف کنید.');
                }
                $couponDiscountAmount = (int) $couponResult['discount_amount'];
                $discountAmount = $couponDiscountAmount;
                $couponId = $couponResult['coupon']->id;
            }
            $finalAmount = max(1000, $baseAmount - $discountAmount); // حداقل ۱۰۰۰ تومان
        }

        // ایجاد تراکنش مالی جدید با اسنپ‌شات بسته و ثبت نسخه و زمان پذیرش قوانین
        $payment = Payment::create([
            'invoice_no'         => Payment::generateInvoiceNo(),
            'user_id'            => $user->id,
            'plan_id'            => $plan->id,
            'plan_name'          => $plan->name,
            'plan_price'         => $baseAmount,
            'plan_duration_days' => (int) $plan->duration_days,
            'product_type'       => $isApiPlan ? 'api' : 'board',
            'api_tier'           => $isApiPlan ? (string) $plan->api_tier : null,
            'coupon_id'          => $couponId,
            'amount'             => $finalAmount,
            'discount_amount'    => $discountAmount,
            'gateway'            => $gateway,
            'status'             => 'pending',
            'ip_address'         => $request->ip(),
            'description'        => "خرید {$plan->name} توسط {$user->name}",
            'metadata'           => [
                'terms_version'           => '1.0',
                'terms_accepted_at'       => now()->toIso8601String(),
                'terms_accepted_ip'       => $request->ip(),
                'annual_discount_percent' => $annualDiscountPercent,
                'annual_discount_amount'  => $annualDiscountAmount,
                'coupon_discount_amount'  => $couponDiscountAmount,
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
    public function callback(Request $request, string $gateway, PaymentService $paymentService, PaymentSettlementService $settlementService)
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
                $failTarget = Auth::check() ? ($payment->isApiPayment() ? 'admin.api.index' : 'admin.subscription.index') : 'admin.login';
                $msg = ($verifyResult['message'] ?? 'درخواست تأیید پرداخت معتبر نمی‌باشد.')
                    . " (شماره فاکتور: {$payment->invoice_no}) | در صورت کسر وجه، وضعیت پرداخت ظرف چند دقیقه آینده به‌صورت خودکار استعلام و فعال خواهد شد.";
                return redirect()->route($failTarget)->with('error', $msg);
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

            $failTarget = Auth::check() ? ($payment->isApiPayment() ? 'admin.api.index' : 'admin.subscription.index') : 'admin.login';
            return redirect()->route($failTarget)
                ->with('error', $verifyResult['message'] ?? 'پرداخت انجام نشد یا توسط شما لغو گردید.');
        }

        // ثبت اتمیک، تمدید اعتبار و ارسال اعلان‌ها (Idempotent و مشترک با استعلام خودکار)
        $outcome = $settlementService->settlePaidPayment($payment, $verifyResult, 'online');

        // عدم لاگین خودکار در callback عمومی پرداخت برای جلوگیری از سوءاستفاده سشن
        $paidMessage = !empty($outcome['is_api'])
            ? 'پرداخت با موفقیت انجام شد و اشتراک وب‌سرویس (API) شما فعال و تمدید گردید.'
            : 'پرداخت با موفقیت انجام شد و اعتبار تابلوی شما تمدید گردید.';
        if (Auth::check() && (int) Auth::id() === (int) $outcome['user_id']) {
            return redirect()->route('admin.subscription.invoice', $outcome['payment_id'])
                ->with('success', $paidMessage);
        }

        return redirect()->route('admin.login')
            ->with('success', $paidMessage . ' برای مشاهده فاکتور وارد حساب خود شوید.');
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
        $fallbackExpiry = $payment->isApiPayment() ? $payment->user?->api_expires_at : $payment->user?->expires_at;
        $expiryRef = $payment->expires_at_after ?? ($payment->status === 'paid' ? $fallbackExpiry : null);
        $jalaliUserExpiry = $expiryRef ? User::toJalali($expiryRef, false) : ($payment->status === 'paid' ? 'نامحدود' : '---');

        return view('admin.subscription.invoice', compact('payment', 'jalaliPaidAt', 'jalaliUserExpiry'));
    }
}
