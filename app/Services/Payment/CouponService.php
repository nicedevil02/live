<?php

namespace App\Services\Payment;

use App\Models\Coupon;
use App\Models\Payment;
use App\Models\User;

class CouponService
{
    /**
     * اعتبارسنجی و محاسبه تخفیف
     */
    public function applyCoupon(string $code, int $amount, ?User $user = null, bool $forOnlineGateway = false, string $productType = 'board'): array
    {
        $code = trim(strtoupper($code));
        $coupon = Coupon::where('code', $code)->first();

        if (!$coupon) {
            return [
                'success' => false,
                'message' => 'کد تخفیف وارد شده معتبر نمی‌باشد.',
            ];
        }

        // بررسی محدودیت اختصاصی کد تخفیف افتتاحیه ۷۲ ساعت اول ثبت‌نام (فقط برای اشتراک تابلو)
        if ($code === 'WELCOME72' || $code === 'WELCOME48') {
            if ($productType !== 'board') {
                return [
                    'success' => false,
                    'message' => 'این کد تخفیف فقط ویژه خرید اشتراک سالانه تابلوی تلویزیون است.',
                ];
            }
            if (!$user || !$user->isEligibleForWelcomeOffer()) {
                return [
                    'success' => false,
                    'message' => 'مهلت استفاده از تخفیف ویژه ۷۲ ساعت اول ثبت‌نام برای این حساب به پایان رسیده است.',
                ];
            }
        }

        $check = $coupon->isValidForAmount($amount);
        if (!$check['valid']) {
            return [
                'success' => false,
                'message' => $check['message'],
            ];
        }

        // جلوگیری از استفاده تکراری یک کاربر از همان کد تخفیف در خریدهای پرداخت‌شده
        if ($user) {
            $alreadyUsed = Payment::where('user_id', $user->id)
                ->where('coupon_id', $coupon->id)
                ->where('status', 'paid')
                ->exists();

            if ($alreadyUsed) {
                return [
                    'success' => false,
                    'message' => 'شما قبلاً از این کد تخفیف استفاده کرده‌اید.',
                ];
            }
        }

        $discount = $coupon->calculateDiscount($amount);
        $rawFinal = max(0, $amount - $discount);
        $finalAmount = $forOnlineGateway ? max(1000, $rawFinal) : $rawFinal;

        return [
            'success'             => true,
            'coupon'              => $coupon,
            'code'                => $coupon->code,
            'title'               => $coupon->title,
            'discount_amount'     => $discount,
            'final_amount'        => $finalAmount,
            'min_payable_applied' => $forOnlineGateway && $rawFinal < 1000,
            'formatted_discount'  => number_format($discount) . ' تومان',
            'formatted_final'     => number_format($finalAmount) . ' تومان',
            'message'             => 'کد تخفیف با موفقیت اعمال گردید.',
        ];
    }
}
