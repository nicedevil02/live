<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\SpecialOffer;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\Payment\PaymentSettlementService;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class TransactionController extends Controller
{
    /**
     * اطمینان از وجود جداول پایگاه داده در سرور
     */
    protected function ensureTablesExist(): void
    {
        if (!Schema::hasTable('subscription_plans') || !Schema::hasTable('payments')) {
            try {
                Artisan::call('migrate', ['--force' => true]);
                Log::info('Auto-migrated subscription tables from TransactionController.');
            } catch (\Throwable $e) {
                Log::error('Auto-migration failed in TransactionController: ' . $e->getMessage());
            }
        }

        if (Schema::hasTable('payments') && !Schema::hasColumn('payments', 'receipt_path')) {
            try {
                \Illuminate\Support\Facades\Schema::table('payments', function (\Illuminate\Database\Schema\Blueprint $table) {
                    $table->string('receipt_path', 255)->nullable()->after('card_pan');
                });
            } catch (\Throwable $e) {
                Log::error('Failed to add receipt_path in TransactionController: ' . $e->getMessage());
            }
        }
    }

    /**
     * نمایش پرتال تراکنش‌های مالی و گزارشات برای سوپرادمین
     */
    public function index(Request $request)
    {
        $this->ensureTablesExist();

        $query = Payment::with(['user', 'plan', 'coupon'])->latest();

        // فیلترها
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('invoice_no', 'like', "%{$search}%")
                  ->orWhere('reference_id', 'like', "%{$search}%")
                  ->orWhere('transaction_id', 'like', "%{$search}%")
                  ->orWhere('card_pan', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'reversal_alert') {
                $query->where('status', 'paid')->whereNotNull('metadata->reversal_alert');
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('gateway')) {
            $query->where('gateway', $request->gateway);
        }

        $payments = $query->paginate(15)->withQueryString();

        // آمار مالی کل
        $totalIncome = Payment::where('status', 'paid')->sum('amount');
        $thisMonthIncome = Payment::where('status', 'paid')
            ->where('paid_at', '>=', now()->subDays(30))
            ->sum('amount');
        $paidCount = Payment::where('status', 'paid')->count();
        $reversalAlertsCount = Payment::where('status', 'paid')
            ->whereNotNull('metadata->reversal_alert')
            ->count();
        $activeSubscribersCount = User::where('is_super_admin', false)
            ->where(function ($q) {
                $q->where('expires_at', '>', now())
                  ->orWhereNull('expires_at');
            })
            ->count();

        $plans = SubscriptionPlan::where('is_active', true)->get();
        $users = User::where('is_super_admin', false)->orderBy('name')->get();
        $coupons = Coupon::latest()->get();
        $specialOffer = SpecialOffer::current();

        return view('admin.transactions.index', compact(
            'payments',
            'totalIncome',
            'thisMonthIncome',
            'paidCount',
            'reversalAlertsCount',
            'activeSubscribersCount',
            'plans',
            'users',
            'coupons',
            'specialOffer'
        ));
    }

    /**
     * ثبت پرداخت دستی (کارت‌به‌کارت) توسط سوپرادمین و فعال‌سازی فوری اشتراک
     */
    public function storeManual(Request $request, SmsService $smsService)
    {
        $request->validate([
            'user_id'      => ['required', 'exists:users,id'],
            'plan_id'      => ['required', 'exists:subscription_plans,id'],
            'amount'       => ['required', 'numeric', 'min:0'],
            'reference_id' => ['required', 'string', 'max:100'],
            'description'  => ['nullable', 'string', 'max:1000'],
        ], [
            'user_id.required'      => 'انتخاب طلافروش الزامی است.',
            'plan_id.required'      => 'انتخاب پلن الزامی است.',
            'amount.required'       => 'مبلغ الزامی است.',
            'reference_id.required' => 'شماره پیگیری فیش کارت‌به‌کارت الزامی است.',
        ]);

        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        $result = DB::transaction(function () use ($plan, $request) {
            $user = User::where('id', $request->user_id)->lockForUpdate()->firstOrFail();
            $isApiPlan = $plan->isApiPlan();
            $apiTier = $isApiPlan ? (string) ($plan->api_tier ?: 'basic') : null;

            if ($isApiPlan) {
                app(\App\Services\ApiAccessService::class)->extendUserApiSubscription($user, $apiTier, (int) $plan->duration_days);
                $expiryAfter = $user->api_expires_at;
            } else {
                // تمدید اعتبار بدون سوختن روزها
                if ($user->expires_at && $user->expires_at->isFuture()) {
                    $user->expires_at = $user->expires_at->copy()->addDays((int) $plan->duration_days);
                } else {
                    $user->expires_at = now()->addDays((int) $plan->duration_days);
                }
                $user->is_approved = true;
                $user->save();
                $expiryAfter = $user->expires_at;
            }

            $planPrice = (int) $plan->price;
            $paidAmount = (int) $request->amount;
            $discountAmount = max(0, $planPrice - $paidAmount);
            $meta = ['recorded_by' => Auth::user()->name ?? 'مدیر سامانه'];
            if ($isApiPlan && $discountAmount > 0) {
                $annualPct = app(\App\Services\ApiAccessService::class)->getAnnualBoardDiscountPercent($user);
                if ($annualPct > 0) {
                    $meta['annual_discount_percent'] = $annualPct;
                    $meta['annual_discount_amount'] = min($discountAmount, (int) round(($planPrice * $annualPct) / 100));
                }
            }

            $payment = Payment::create([
                'invoice_no'         => Payment::generateInvoiceNo(),
                'user_id'            => $user->id,
                'plan_id'            => $plan->id,
                'plan_name'          => $plan->name,
                'plan_price'         => $planPrice,
                'plan_duration_days' => (int) $plan->duration_days,
                'product_type'       => $isApiPlan ? 'api' : 'board',
                'api_tier'           => $apiTier,
                'amount'             => $paidAmount,
                'discount_amount'    => $discountAmount,
                'gateway'            => 'manual',
                'reference_id'       => trim((string) $request->reference_id),
                'status'             => 'paid',
                'paid_at'            => now(),
                'expires_at_after'   => $expiryAfter,
                'ip_address'         => $request->ip(),
                'description'        => $request->description ?: "ثبت دستی کارت‌به‌کارت توسط مدیریت برای {$plan->name}",
                'metadata'           => $meta,
            ]);

            AuditLog::create([
                'id'          => 'man-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                'actor'       => Auth::user()->name ?? 'مدیر سامانه',
                'action'      => 'manual_payment_recorded',
                'entity_type' => 'payment',
                'entity_id'   => (string) $payment->id,
                'payload'     => [
                    'user'         => $user->name,
                    'phone'        => $user->phone,
                    'plan'         => $plan->name,
                    'product_type' => $isApiPlan ? 'api' : 'board',
                    'amount'       => $payment->amount,
                    'reference_id' => $payment->reference_id,
                ],
                'created_at'  => now(),
            ]);

            return [
                'invoice_no'   => $payment->invoice_no,
                'phone'        => $user->phone ?? '',
                'plan_name'    => $plan->name,
                'amount'       => (int) $payment->amount,
                'reference_id' => (string) $payment->reference_id,
                'expiry'       => User::toJalali($expiryAfter, false),
                'is_api'       => $isApiPlan,
            ];
        });

        try {
            $smsService->sendPaymentSuccess(
                $result['phone'],
                $result['plan_name'],
                $result['amount'],
                $result['reference_id'],
                $result['expiry'],
                !empty($result['is_api'])
            );
        } catch (\Throwable $e) {
            Log::warning('SMS log error on storeManual: ' . $e->getMessage());
        }

        $targetLabel = !empty($result['is_api']) ? 'وب‌سرویس (API)' : 'تابلوی';
        return back()->with('success', "پرداخت کارت‌به‌کارت با شماره فاکتور {$result['invoice_no']} ثبت و اعتبار {$targetLabel} کاربر تمدید شد.");
    }

    /**
     * ایجاد کد تخفیف جدید توسط سوپرادمین
     */
    public function storeCoupon(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code', ''))),
        ]);

        $valueRules = ['required', 'numeric', 'min:1'];
        if ($request->input('type') === 'percent') {
            $valueRules[] = 'max:100';
        }

        $validated = $request->validate([
            'code'         => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'title'        => ['nullable', 'string', 'max:255'],
            'type'         => ['required', 'in:percent,fixed'],
            'value'        => $valueRules,
            'min_amount'   => ['nullable', 'numeric', 'min:0'],
            'max_discount' => ['nullable', 'numeric', 'min:0'],
            'usage_limit'  => ['nullable', 'integer', 'min:1'],
            'expires_at'   => ['nullable', 'date'],
        ], [
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',
            'value.max'   => 'برای تخفیف درصدی، مقدار نباید بیشتر از ۱۰۰ درصد باشد.',
        ]);

        Coupon::create([
            'code'         => $validated['code'],
            'title'        => $validated['title'] ?? null,
            'type'         => $validated['type'],
            'value'        => (int) $validated['value'],
            'min_amount'   => (int) ($validated['min_amount'] ?? 0),
            'max_discount' => !empty($validated['max_discount']) ? (int) $validated['max_discount'] : null,
            'usage_limit'  => !empty($validated['usage_limit']) ? (int) $validated['usage_limit'] : null,
            'expires_at'   => !empty($validated['expires_at']) ? \Illuminate\Support\Carbon::parse($validated['expires_at'])->endOfDay() : null,
            'is_active'    => true,
        ]);

        return back()->with('success', 'کد تخفیف جدید با موفقیت ایجاد شد.');
    }

    /**
     * فعال/غیرفعال‌سازی کد تخفیف
     */
    public function toggleCoupon(Coupon $coupon)
    {
        $coupon->update(['is_active' => !$coupon->is_active]);
        SpecialOffer::flushCache();
        $status = $coupon->is_active ? 'فعال' : 'غیرفعال';
        return back()->with('success', "کد تخفیف {$coupon->code} {$status} شد.");
    }

    /**
     * تنظیم و فعال/غیرفعال‌سازی کمپین پیشنهاد ویژه (نوار اعلان، کارت تعرفه، مودال)
     */
    public function updateSpecialOffer(Request $request)
    {
        $couponCode = strtoupper(trim((string) $request->input('coupon_code', '')));
        $ctaUrl = trim((string) $request->input('cta_url', '/admin/subscription'));

        if ($ctaUrl === '') {
            $ctaUrl = '/admin/subscription';
        }
        $isSafeUrl = (str_starts_with($ctaUrl, '/') && !str_starts_with($ctaUrl, '//'))
            || (bool) preg_match('#^https://(www\.)?talalive\.ir(/|$)#i', $ctaUrl);
        if (!$isSafeUrl) {
            return back()->with('error', 'لینک دکمه باید مسیر داخلی (شروع با /) یا آدرس معتبر talalive.ir باشد.');
        }

        $validated = $request->validate([
            'badge_text'       => ['required', 'string', 'max:60'],
            'title'            => ['required', 'string', 'max:160'],
            'subtitle'         => ['nullable', 'string', 'max:255'],
            'target_plan_slug' => ['nullable', 'string', 'max:40'],
            'original_price'   => ['nullable', 'integer', 'min:0'],
            'target_price'     => ['nullable', 'integer', 'min:0'],
            'cta_text'         => ['required', 'string', 'max:60'],
            'ends_at'          => ['nullable', 'date'],
        ], [
            'badge_text.required' => 'متن نشان تخفیف الزامی است.',
            'title.required'      => 'عنوان پیشنهاد ویژه الزامی است.',
            'cta_text.required'   => 'متن دکمه اقدام الزامی است.',
        ]);

        if ($couponCode !== '' && !Coupon::where('code', $couponCode)->exists()) {
            return back()->withInput()->with('error', "کد تخفیف {$couponCode} در لیست کوپن‌ها وجود ندارد. ابتدا کد تخفیف را بسازید.");
        }

        $endsAt = null;
        if (!empty($validated['ends_at'])) {
            $endsAt = \Illuminate\Support\Carbon::parse($validated['ends_at'], 'Asia/Tehran');
        }

        $payload = [
            'is_enabled'       => $request->boolean('is_enabled'),
            'badge_text'       => trim($validated['badge_text']),
            'title'            => trim($validated['title']),
            'subtitle'         => isset($validated['subtitle']) && trim($validated['subtitle']) !== '' ? trim($validated['subtitle']) : null,
            'coupon_code'      => $couponCode !== '' ? $couponCode : null,
            'target_plan_slug' => !empty($validated['target_plan_slug']) ? trim($validated['target_plan_slug']) : '12-months',
            'original_price'   => isset($validated['original_price']) && $validated['original_price'] !== null ? (int) $validated['original_price'] : null,
            'target_price'     => isset($validated['target_price']) && $validated['target_price'] !== null ? (int) $validated['target_price'] : null,
            'cta_text'         => trim($validated['cta_text']),
            'cta_url'          => $ctaUrl,
            'ends_at'          => $endsAt,
            'show_bar'         => $request->boolean('show_bar'),
            'show_pricing'     => $request->boolean('show_pricing'),
            'show_modal'       => $request->boolean('show_modal'),
        ];

        $offer = SpecialOffer::query()->orderBy('id')->first();
        if ($offer) {
            $offer->update($payload);
        } else {
            $offer = SpecialOffer::create($payload);
        }

        SpecialOffer::flushCache();

        AuditLog::create([
            'id'          => 'offer-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => Auth::user()->name ?? 'مدیر سامانه',
            'action'      => 'special_offer_updated',
            'entity_type' => 'special_offer',
            'entity_id'   => (string) $offer->id,
            'payload'     => [
                'is_enabled'   => $offer->is_enabled,
                'coupon_code'  => $offer->coupon_code,
                'ends_at'      => $offer->endsAtIso(),
                'show_bar'     => $offer->show_bar,
                'show_pricing' => $offer->show_pricing,
                'show_modal'   => $offer->show_modal,
            ],
            'created_at'  => now(),
        ]);

        $statusLabel = $offer->is_enabled ? 'فعال' : 'غیرفعال';
        return back()->with('success', "تنظیمات پیشنهاد ویژه ذخیره شد (وضعیت: {$statusLabel}).");
    }

    /**
     * تایید فیش پرداخت کارت‌به‌کارت و فعال‌سازی فوری اشتراک
     */
    public function approvePayment(Payment $payment, SmsService $smsService)
    {
        $outcome = DB::transaction(function () use ($payment) {
            $locked = Payment::where('id', $payment->id)->lockForUpdate()->first();
            if (!$locked) {
                return ['ok' => false, 'message' => 'فاکتور یافت نشد.'];
            }
            if ($locked->status === 'paid') {
                return ['ok' => false, 'message' => 'این تراکنش قبلاً تایید و فعال شده است.'];
            }
            if ($locked->status !== 'pending') {
                return ['ok' => false, 'message' => 'فقط فاکتورهای در انتظار قابل تایید دستی هستند.'];
            }
            if ($locked->gateway === 'zibal') {
                return ['ok' => false, 'message' => 'فاکتورهای آنلاین زیبال را باید فقط با دکمه «استعلام» بررسی و تایید کنید.'];
            }

            $user = User::where('id', $locked->user_id)->lockForUpdate()->first();
            $plan = $locked->plan;
            if (!$user || !$plan) {
                return ['ok' => false, 'message' => 'اطلاعات کاربر یا پلن اشتراک مرتبط با این فاکتور یافت نشد.'];
            }

            $planDays = $locked->plan_duration_days ? (int) $locked->plan_duration_days : (int) $plan->duration_days;
            $planName = $locked->plan_name ?: $plan->name;
            $planPrice = $locked->plan_price ?? (int) $plan->price;
            $isApiPayment = ($locked->product_type ?? 'board') === 'api' || $plan->isApiPlan();
            $apiTier = $locked->api_tier ?: ($plan->api_tier ?? 'basic');

            if ($isApiPayment) {
                app(\App\Services\ApiAccessService::class)->extendUserApiSubscription($user, (string) $apiTier, $planDays);
                $expiryAfter = $user->api_expires_at;
            } else {
                // تمدید اعتبار اشتراک کاربر بدون سوختن روزها (No Day Lost Guarantee)
                if ($user->expires_at && $user->expires_at->isFuture()) {
                    $user->expires_at = $user->expires_at->copy()->addDays($planDays);
                } else {
                    $user->expires_at = now()->addDays($planDays);
                }
                $user->is_approved = true;
                $user->save();
                $expiryAfter = $user->expires_at;
            }

            $meta = is_array($locked->metadata) ? $locked->metadata : [];
            $meta['approved_by'] = Auth::user()->name ?? 'مدیر سامانه';
            $meta['approved_at'] = now()->toIso8601String();

            $locked->update([
                'status'             => 'paid',
                'paid_at'            => now(),
                'expires_at_after'   => $expiryAfter,
                'product_type'       => $isApiPayment ? 'api' : 'board',
                'api_tier'           => $isApiPayment ? $apiTier : null,
                'plan_name'          => $planName,
                'plan_price'         => $planPrice,
                'plan_duration_days' => $planDays,
                'metadata'           => $meta,
            ]);

            if ($locked->coupon_id) {
                $coupon = Coupon::where('id', $locked->coupon_id)->lockForUpdate()->first();
                if ($coupon) {
                    $coupon->increment('used_count');
                    if ($coupon->usage_limit && $coupon->used_count > $coupon->usage_limit) {
                        Log::warning('Coupon usage_limit exceeded on manual approval.', [
                            'coupon_id'  => $coupon->id,
                            'payment_id' => $locked->id,
                        ]);
                    }
                }
            }

            AuditLog::create([
                'id'          => 'appr-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                'actor'       => Auth::user()->name ?? 'مدیر سامانه',
                'action'      => 'payment_receipt_approved',
                'entity_type' => 'payment',
                'entity_id'   => (string) $locked->id,
                'payload'     => [
                    'user'         => $user->name,
                    'phone'        => $user->phone,
                    'plan'         => $planName,
                    'amount'       => $locked->amount,
                    'receipt_path' => $locked->receipt_path,
                ],
                'created_at'  => now(),
            ]);

            return [
                'ok'           => true,
                'invoice_no'   => $locked->invoice_no,
                'user_name'    => $user->name,
                'user_phone'   => $user->phone ?? '',
                'plan_name'    => $planName,
                'amount'       => (int) $locked->amount,
                'reference_id' => $locked->reference_id ?: $locked->invoice_no,
                'expiry'       => User::toJalali($expiryAfter, false),
                'is_api'       => $isApiPayment,
            ];
        });

        if (empty($outcome['ok'])) {
            return back()->with('error', $outcome['message'] ?? 'امکان تایید این فاکتور وجود ندارد.');
        }

        try {
            $smsService->sendPaymentSuccess(
                $outcome['user_phone'],
                $outcome['plan_name'],
                $outcome['amount'],
                $outcome['reference_id'],
                $outcome['expiry'],
                !empty($outcome['is_api'])
            );
        } catch (\Throwable $e) {
            Log::warning('SMS log error on approvePayment: ' . $e->getMessage());
        }

        return back()->with('success', "فیش واریزی فاکتور {$outcome['invoice_no']} تایید شد و اشتراک {$outcome['plan_name']} برای {$outcome['user_name']} با موفقیت فعال گردید.");
    }

    /**
     * رد فیش پرداخت کارت‌به‌کارت
     */
    public function rejectPayment(Payment $payment, Request $request)
    {
        $reason = trim((string) $request->input('reject_reason', 'تصویر فیش نامعتبر یا واریزی به حساب ننشسته است.'));
        if ($reason === '') {
            $reason = 'تصویر فیش نامعتبر یا واریزی به حساب ننشسته است.';
        }

        $outcome = DB::transaction(function () use ($payment, $reason) {
            $locked = Payment::where('id', $payment->id)->lockForUpdate()->first();
            if (!$locked) {
                return ['ok' => false, 'message' => 'فاکتور یافت نشد.'];
            }
            if ($locked->status !== 'pending') {
                return ['ok' => false, 'message' => 'فقط فاکتورهای در انتظار قابل رد هستند.'];
            }
            if ($locked->gateway === 'zibal') {
                return ['ok' => false, 'message' => 'برای فاکتورهای زیبال از دکمه «استعلام» استفاده کنید.'];
            }

            $locked->update([
                'status'      => 'failed',
                'description' => ($locked->description ? $locked->description . ' | ' : '') . 'دلیل رد: ' . $reason,
            ]);

            AuditLog::create([
                'id'          => 'rej-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                'actor'       => Auth::user()->name ?? 'مدیر سامانه',
                'action'      => 'payment_receipt_rejected',
                'entity_type' => 'payment',
                'entity_id'   => (string) $locked->id,
                'payload'     => [
                    'user'   => $locked->user?->name,
                    'reason' => $reason,
                ],
                'created_at'  => now(),
            ]);

            return ['ok' => true, 'invoice_no' => $locked->invoice_no];
        });

        if (empty($outcome['ok'])) {
            return back()->with('error', $outcome['message'] ?? 'امکان رد این فاکتور وجود ندارد.');
        }

        return back()->with('success', "فیش واریزی فاکتور {$outcome['invoice_no']} رد شد.");
    }

    /**
     * استعلام دستی وضعیت یک فاکتور زیبال از وب‌سرویس Inquiry
     */
    public function inquiryPayment(Payment $payment, PaymentSettlementService $settlement)
    {
        $result = $settlement->reconcilePayment($payment, false, 'zibal_reconcile');
        $outcome = $result['outcome'] ?? 'error';
        $message = $result['message'] ?? 'نتیجه استعلام نامشخص است.';

        if (in_array($outcome, ['settled', 'ok', 'already_paid', 'unchanged'], true)) {
            return back()->with('success', "فاکتور {$payment->invoice_no}: {$message}");
        }

        return back()->with('error', "فاکتور {$payment->invoice_no}: {$message}");
    }
}
