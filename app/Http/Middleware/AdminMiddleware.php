<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return redirect()->route('admin.login')->withErrors(['email' => 'شما دسترسی ادمین ندارید.']);
        }

        $user = Auth::user();
        $isImpersonating = $request->session()->has('impersonator_id');

        // بررسی تایید شدن حساب کاربری توسط سوپرادمین (در حالت ورود با هویت کاربر، سوپرادمین مستثنی است)
        if (!$user->is_approved && !$user->is_super_admin && !$isImpersonating) {
            Auth::logout();
            return redirect()->route('admin.login')->withErrors(['email' => 'حساب کاربری شما در انتظار تایید مدیریت است.']);
        }

        // بررسی تاریخ انقضای اعتبار حساب: کاربر منقضی‌شده فقط به بخش خرید/تمدید اشتراک، فاکتور، رسید و خروج دسترسی دارد
        if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin && !$isImpersonating) {
            $allowedExpiredRoutes = [
                'admin.subscription.index',
                'admin.subscription.review',
                'admin.subscription.apply-coupon',
                'admin.subscription.submit-receipt',
                'admin.subscription.checkout',
                'admin.subscription.invoice',
                'admin.subscription.receipt',
                'admin.api.index',
                'admin.api.keys.*',
                'admin.api.test',
                'admin.logout',
                'admin.impersonate.leave',
                'impersonate.leave',
            ];

            if (!$request->routeIs(...$allowedExpiredRoutes)) {
                $expiredMsg = 'اعتبار اشتراک حساب کاربری شما به پایان رسیده است. لطفاً برای فعال‌سازی مجدد، بسته اشتراک خود را تمدید کنید.';
                if ($request->expectsJson()) {
                    return response()->json([
                        'success'   => false,
                        'expired'   => true,
                        'message'   => $expiredMsg,
                        'renew_url' => route('admin.subscription.index'),
                    ], 402);
                }
                return redirect()->route('admin.subscription.index')->with('error', $expiredMsg);
            }
        }

        return $next($request);
    }
}
