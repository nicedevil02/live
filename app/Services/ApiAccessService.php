<?php

namespace App\Services;

use App\Models\ApiKey;
use App\Models\MarketCache;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\Payment\CouponService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\IpUtils;

class ApiAccessService
{
    public function resolveEffectivePlan(User $user): array
    {
        $tiers = config('api_access.tiers', []);
        $hardMaxPerMin = max(1, (int) config('api_access.hard_rate_limit_per_minute', 20));

        if ($user->is_super_admin) {
            $cfg = $tiers['admin'] ?? [
                'label' => 'دسترسی مدیر ارشد',
                'max_active_keys' => 5,
                'rate_limit_per_min' => 20,
                'daily_limit' => 100000,
                'allow_whitelist' => true,
                'priority_support' => true,
            ];

            return [
                'active'             => true,
                'source'             => 'admin',
                'tier'               => 'admin',
                'label'              => $cfg['label'],
                'max_active_keys'    => (int) $cfg['max_active_keys'],
                'rate_limit_per_min' => min($hardMaxPerMin, (int) $cfg['rate_limit_per_min']),
                'daily_limit'        => (int) $cfg['daily_limit'],
                'allow_whitelist'    => (bool) ($cfg['allow_whitelist'] ?? true),
                'priority_support'   => (bool) ($cfg['priority_support'] ?? true),
                'expires_at'         => null,
                'expires_jalali'     => 'نامحدود (مدیر)',
                'days_remaining'     => null,
            ];
        }

        if (!$user->is_approved) {
            return $this->inactivePlan('حساب کاربری در انتظار تایید مدیریت است.');
        }

        if ($user->hasPaidActiveApiSubscription()) {
            $tierKey = (string) $user->api_tier;
            $cfg = $tiers[$tierKey] ?? $tiers['basic'];

            return [
                'active'             => true,
                'source'             => 'paid',
                'tier'               => $tierKey,
                'label'              => $cfg['label'],
                'max_active_keys'    => (int) $cfg['max_active_keys'],
                'rate_limit_per_min' => min($hardMaxPerMin, (int) $cfg['rate_limit_per_min']),
                'daily_limit'        => (int) $cfg['daily_limit'],
                'allow_whitelist'    => (bool) ($cfg['allow_whitelist'] ?? true),
                'priority_support'   => (bool) ($cfg['priority_support'] ?? false),
                'expires_at'         => $user->api_expires_at,
                'expires_jalali'     => User::toJalali($user->api_expires_at, false),
                'days_remaining'     => $user->apiDaysRemaining(),
            ];
        }

        if ($user->hasAnnualBoardSubscription()) {
            $cfg = $tiers['annual_gift'] ?? [
                'label' => 'دسترسی محدود هدیه اشتراک سالانه تابلو',
                'max_active_keys' => 1,
                'rate_limit_per_min' => 5,
                'daily_limit' => 500,
                'allow_whitelist' => false,
                'priority_support' => false,
            ];

            return [
                'active'             => true,
                'source'             => 'annual_gift',
                'tier'               => 'annual_gift',
                'label'              => $cfg['label'],
                'max_active_keys'    => (int) $cfg['max_active_keys'],
                'rate_limit_per_min' => min($hardMaxPerMin, (int) $cfg['rate_limit_per_min']),
                'daily_limit'        => (int) $cfg['daily_limit'],
                'allow_whitelist'    => (bool) ($cfg['allow_whitelist'] ?? false),
                'priority_support'   => (bool) ($cfg['priority_support'] ?? false),
                'expires_at'         => $user->expires_at,
                'expires_jalali'     => $user->expires_at ? User::toJalali($user->expires_at, false) : 'نامحدود',
                'days_remaining'     => $user->expires_at ? $user->trialDaysRemaining() : null,
            ];
        }

        return $this->inactivePlan('اشتراک فعال وب‌سرویس (API) برای این حساب وجود ندارد.');
    }

    protected function inactivePlan(string $reason): array
    {
        return [
            'active'             => false,
            'source'             => 'none',
            'tier'               => 'none',
            'label'              => 'غیرفعال',
            'reason'             => $reason,
            'max_active_keys'    => 0,
            'rate_limit_per_min' => 0,
            'daily_limit'        => 0,
            'allow_whitelist'    => false,
            'priority_support'   => false,
            'expires_at'         => null,
            'expires_jalali'     => '---',
            'days_remaining'     => 0,
        ];
    }

    public function getAnnualBoardDiscountPercent(User $user): int
    {
        if (!$user->hasAnnualBoardSubscription()) {
            return 0;
        }

        return max(0, min(90, (int) config('api_access.annual_board_discount_percent', 20)));
    }

    public function computeApiPlanPricing(
        SubscriptionPlan $plan,
        User $user,
        ?string $couponCode,
        CouponService $couponService,
        bool $forOnlineGateway = false
    ): array {
        $baseAmount = (int) $plan->price;
        $annualDiscountPercent = $this->getAnnualBoardDiscountPercent($user);
        $annualDiscountAmount = $annualDiscountPercent > 0
            ? (int) round(($baseAmount * $annualDiscountPercent) / 100)
            : 0;

        $afterAnnualAmount = max(0, $baseAmount - $annualDiscountAmount);

        $couponDiscountAmount = 0;
        $couponId = null;
        $appliedCouponCode = '';
        $couponError = null;
        $couponTitle = null;

        $rawCoupon = trim((string) ($couponCode ?? ''));
        if ($rawCoupon !== '') {
            $couponResult = $couponService->applyCoupon($rawCoupon, $afterAnnualAmount, $user, $forOnlineGateway, 'api');
            if (!empty($couponResult['success'])) {
                $couponDiscountAmount = (int) $couponResult['discount_amount'];
                $couponId = $couponResult['coupon']->id ?? null;
                $appliedCouponCode = (string) ($couponResult['code'] ?? $rawCoupon);
                $couponTitle = $couponResult['title'] ?? null;
            } else {
                $couponError = (string) ($couponResult['message'] ?? 'کد تخفیف واردشده معتبر نیست.');
            }
        }

        $totalDiscount = min($baseAmount, $annualDiscountAmount + $couponDiscountAmount);
        $rawFinal = max(0, $baseAmount - $totalDiscount);
        $finalAmount = $forOnlineGateway ? max(1000, $rawFinal) : $rawFinal;

        return [
            'base_amount'             => $baseAmount,
            'annual_discount_percent' => $annualDiscountPercent,
            'annual_discount_amount'  => $annualDiscountAmount,
            'after_annual_amount'     => $afterAnnualAmount,
            'coupon_id'               => $couponId,
            'coupon_code'             => $appliedCouponCode,
            'coupon_title'            => $couponTitle,
            'coupon_discount_amount'  => $couponDiscountAmount,
            'coupon_error'            => $couponError,
            'total_discount_amount'   => $totalDiscount,
            'final_amount'            => $finalAmount,
            'min_payable_applied'     => $forOnlineGateway && $rawFinal < 1000,
        ];
    }

    public function extendUserApiSubscription(User $user, string $purchasedTier, int $durationDays): User
    {
        $tier = in_array($purchasedTier, ['basic', 'pro'], true) ? $purchasedTier : 'basic';
        $days = max(1, $durationDays);
        $now = now();

        $rank = ['basic' => 1, 'pro' => 2];
        $hasActivePaid = $user->hasPaidActiveApiSubscription();

        // Never downgrade an active Pro subscription when a user buys Basic days
        if ($hasActivePaid && ($rank[$user->api_tier] ?? 0) > ($rank[$tier] ?? 0)) {
            $nextTier = (string) $user->api_tier;
        } else {
            $nextTier = $tier;
        }

        if ($hasActivePaid) {
            $nextExpiry = $user->api_expires_at->copy()->addDays($days);
        } else {
            $nextExpiry = $now->copy()->addDays($days);
        }

        $user->api_tier = $nextTier;
        $user->api_expires_at = $nextExpiry;
        $user->save();

        return $user;
    }

    public function generateKeyForUser(
        User $user,
        string $name,
        ?string $allowedIps = null,
        ?string $allowedDomains = null
    ): array {
        $plan = $this->resolveEffectivePlan($user);
        if (empty($plan['active'])) {
            return ['success' => false, 'message' => $plan['reason'] ?? 'اشتراک API فعال نیست.'];
        }

        $cleanIps = null;
        $cleanDomains = null;
        if (!empty($plan['allow_whitelist'])) {
            $ipCheck = $this->validateAndNormalizeIpWhitelist($allowedIps);
            if (!$ipCheck['ok']) {
                return [
                    'success' => false,
                    'message' => 'مقدار لیست IP/CIDR نامعتبر است: ' . implode(', ', $ipCheck['invalid']),
                ];
            }
            $domainCheck = $this->validateAndNormalizeDomainWhitelist($allowedDomains);
            if (!$domainCheck['ok']) {
                return [
                    'success' => false,
                    'message' => 'مقدار لیست دامنه‌های مجاز نامعتبر است: ' . implode(', ', $domainCheck['invalid']),
                ];
            }
            $cleanIps = $ipCheck['value'];
            $cleanDomains = $domainCheck['value'];
        }

        return DB::transaction(function () use ($user, $name, $cleanIps, $cleanDomains, $plan) {
            $activeCount = ApiKey::where('user_id', $user->id)
                ->whereNull('revoked_at')
                ->lockForUpdate()
                ->count();

            if ($activeCount >= (int) $plan['max_active_keys']) {
                return [
                    'success' => false,
                    'message' => "سقف تعداد کلیدهای فعال در پلن «{$plan['label']}» ({$plan['max_active_keys']} کلید) پر شده است. ابتدا یکی از کلیدهای قبلی را لغو کنید یا پلن خود را ارتقا دهید.",
                ];
            }

            $prefix = (string) config('api_access.key_prefix', 'tl_live_');
            $plainKey = $prefix . bin2hex(random_bytes(24));
            $keyHash = hash('sha256', $plainKey);
            $displayPrefix = substr($plainKey, 0, strlen($prefix) + 6) . '...';

            $apiKey = ApiKey::create([
                'user_id'         => $user->id,
                'name'            => mb_substr(trim($name) ?: 'کلید وب‌سرویس', 0, 80, 'UTF-8'),
                'key_prefix'      => $displayPrefix,
                'key_hash'        => $keyHash,
                'allowed_ips'     => $cleanIps,
                'allowed_domains' => $cleanDomains,
                'is_active'       => true,
                'total_requests'  => 0,
            ]);

            return [
                'success'   => true,
                'api_key'   => $apiKey,
                'plain_key' => $plainKey,
            ];
        });
    }

    public function regenerateKey(ApiKey $apiKey): array
    {
        $user = $apiKey->user;
        if (!$user) {
            return ['success' => false, 'message' => 'کاربر مالک کلید یافت نشد.'];
        }

        $plan = $this->resolveEffectivePlan($user);
        if (empty($plan['active'])) {
            return ['success' => false, 'message' => $plan['reason'] ?? 'اشتراک API فعال نیست.'];
        }

        return DB::transaction(function () use ($apiKey) {
            $locked = ApiKey::where('id', $apiKey->id)->lockForUpdate()->first();
            if (!$locked) {
                return ['success' => false, 'message' => 'کلید دسترسی یافت نشد.'];
            }
            if ($locked->revoked_at !== null) {
                return ['success' => false, 'message' => 'کلید لغوشده قابل بازسازی نیست. لطفاً یک کلید جدید بسازید.'];
            }
            if (!$locked->is_active) {
                return ['success' => false, 'message' => 'این کلید توسط مدیریت مسدود شده است و امکان بازسازی آن وجود ندارد.'];
            }

            $prefix = (string) config('api_access.key_prefix', 'tl_live_');
            $plainKey = $prefix . bin2hex(random_bytes(24));
            $locked->update([
                'key_prefix' => substr($plainKey, 0, strlen($prefix) + 6) . '...',
                'key_hash'   => hash('sha256', $plainKey),
            ]);

            return [
                'success'   => true,
                'api_key'   => $locked,
                'plain_key' => $plainKey,
            ];
        });
    }

    public function validateAndNormalizeIpWhitelist(?string $raw): array
    {
        $items = ApiKey::parseList($raw);
        if (empty($items)) {
            return ['ok' => true, 'value' => null, 'invalid' => []];
        }
        $valid = [];
        $invalid = [];
        foreach ($items as $entry) {
            if (filter_var($entry, FILTER_VALIDATE_IP)) {
                $valid[] = $entry;
                continue;
            }
            if (str_contains($entry, '/')) {
                [$ip, $mask] = explode('/', $entry, 2);
                $maxMask = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) ? 128 : 32;
                if (filter_var($ip, FILTER_VALIDATE_IP) && ctype_digit($mask) && (int) $mask >= 0 && (int) $mask <= $maxMask) {
                    $valid[] = $ip . '/' . (int) $mask;
                    continue;
                }
            }
            $invalid[] = $entry;
        }
        if (!empty($invalid)) {
            return ['ok' => false, 'value' => null, 'invalid' => $invalid];
        }
        return ['ok' => true, 'value' => implode("\n", $valid), 'invalid' => []];
    }

    public function validateAndNormalizeDomainWhitelist(?string $raw): array
    {
        $items = ApiKey::parseList($raw);
        if (empty($items)) {
            return ['ok' => true, 'value' => null, 'invalid' => []];
        }
        $valid = [];
        $invalid = [];
        foreach ($items as $entry) {
            $cleaned = strtolower($entry);
            $cleaned = preg_replace('#^https?://#', '', $cleaned);
            $cleaned = preg_replace('#/.*$#', '', $cleaned);
            $cleaned = preg_replace('#:\d+$#', '', $cleaned);
            $cleaned = ltrim((string) $cleaned, '.');
            if (str_starts_with($cleaned, 'www.')) {
                $cleaned = substr($cleaned, 4);
            }
            if ($cleaned !== '' && str_contains($cleaned, '.') && preg_match('/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?(?:\.[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)+$/', $cleaned)) {
                if (!in_array($cleaned, $valid, true)) {
                    $valid[] = $cleaned;
                }
            } else {
                $invalid[] = $entry;
            }
        }
        if (!empty($invalid)) {
            return ['ok' => false, 'value' => null, 'invalid' => $invalid];
        }
        return ['ok' => true, 'value' => implode("\n", $valid), 'invalid' => []];
    }

    public function normalizeIpWhitelist(?string $raw): ?string
    {
        $res = $this->validateAndNormalizeIpWhitelist($raw);
        return $res['ok'] ? $res['value'] : null;
    }

    public function normalizeDomainWhitelist(?string $raw): ?string
    {
        $res = $this->validateAndNormalizeDomainWhitelist($raw);
        return $res['ok'] ? $res['value'] : null;
    }

    public function extractApiKeyFromRequest(Request $request): ?string
    {
        $authHeader = (string) $request->header('Authorization', '');
        if (preg_match('/^\s*Bearer\s+(\S+)\s*$/i', $authHeader, $m)) {
            return trim($m[1]);
        }

        $xApiKey = $request->header('X-API-Key');
        if (is_string($xApiKey) && trim($xApiKey) !== '') {
            return trim($xApiKey);
        }

        return null;
    }

    public function authenticateRequest(Request $request): array
    {
        // Internal cron/server token bypass (does not consume customer quota)
        $rawCron = $request->header('X-Cron-Token');
        $cronToken = is_string($rawCron) ? $rawCron : '';
        $expectedCron = (string) (config('services.cron.token') ?? '');
        if ($expectedCron !== '' && $cronToken !== '' && hash_equals($expectedCron, $cronToken)) {
            return [
                'ok'      => true,
                'source'  => 'cron',
                'headers' => [],
            ];
        }

        $plainKey = $this->extractApiKeyFromRequest($request);
        if (!$plainKey) {
            return [
                'ok'      => false,
                'status'  => 401,
                'message' => 'برای نرخ لحظه‌ای وارد شوید',
                'detail'  => 'کلید دسترسی API در هدر Authorization: Bearer یا X-API-Key ارسال نشده است.',
                'headers' => [],
            ];
        }

        if (!Schema::hasTable('api_keys')) {
            return [
                'ok'      => false,
                'status'  => 503,
                'message' => 'سرویس وب‌سرویس در حال آماده‌سازی است.',
                'headers' => [],
            ];
        }

        $keyHash = hash('sha256', $plainKey);
        $apiKey = ApiKey::with('user')->where('key_hash', $keyHash)->first();
        if (!$apiKey || !$apiKey->isUsable() || !$apiKey->user) {
            return [
                'ok'      => false,
                'status'  => 401,
                'message' => 'کلید API نامعتبر یا غیرفعال است.',
                'headers' => [],
            ];
        }

        $plan = $this->resolveEffectivePlan($apiKey->user);
        if (empty($plan['active'])) {
            return [
                'ok'      => false,
                'status'  => 403,
                'message' => $plan['reason'] ?? 'اشتراک وب‌سرویس (API) شما منقضی شده است.',
                'headers' => [],
            ];
        }

        // IP whitelist enforcement
        $ipList = $apiKey->allowed_ip_list;
        if (!empty($ipList) && $plan['allow_whitelist']) {
            $clientIp = (string) $request->ip();
            if ($clientIp === '' || !IpUtils::checkIp($clientIp, $ipList)) {
                return [
                    'ok'      => false,
                    'status'  => 403,
                    'message' => 'آدرس IP مبدأ در لیست مجاز این کلید API ثبت نشده است.',
                    'headers' => [],
                ];
            }
        }

        // Domain whitelist enforcement (checks Origin or Referer host)
        $domainList = $apiKey->allowed_domain_list;
        if (!empty($domainList) && $plan['allow_whitelist']) {
            $origin = (string) ($request->header('Origin') ?: $request->header('Referer') ?: '');
            $host = strtolower((string) parse_url($origin, PHP_URL_HOST));
            if (str_starts_with($host, 'www.')) {
                $host = substr($host, 4);
            }
            $matched = false;
            if ($host !== '') {
                foreach ($domainList as $allowedDomain) {
                    $d = strtolower($allowedDomain);
                    if ($host === $d || str_ends_with($host, '.' . $d)) {
                        $matched = true;
                        break;
                    }
                }
            }
            if (!$matched) {
                return [
                    'ok'      => false,
                    'status'  => 403,
                    'message' => 'دامنه مبدأ (Origin/Referer) در لیست مجاز این کلید API نیست.',
                    'headers' => [],
                ];
            }
        }

        $perMinLimit = max(1, (int) $plan['rate_limit_per_min']);
        $dailyLimit = max(1, (int) $plan['daily_limit']);
        $today = now('Asia/Tehran')->toDateString();

        $runQuotaCheck = function () use ($apiKey, $plan, $perMinLimit, $dailyLimit, $today) {
            $todayCount = $this->getTodayUsageCountForKey($apiKey->id, $today);
            if ($todayCount >= $dailyLimit) {
                return [
                    'ok'      => false,
                    'status'  => 429,
                    'message' => 'سقف مجاز درخواست روزانه این کلید API تکمیل شده است.',
                    'headers' => [
                        'X-RateLimit-Limit'           => (string) $perMinLimit,
                        'X-RateLimit-Remaining'       => '0',
                        'X-RateLimit-Daily-Limit'     => (string) $dailyLimit,
                        'X-RateLimit-Daily-Remaining' => '0',
                    ],
                ];
            }

            $limiterKey = 'talalive_api_min:' . $apiKey->id;
            if (RateLimiter::tooManyAttempts($limiterKey, $perMinLimit)) {
                $retryAfter = max(1, RateLimiter::availableIn($limiterKey));
                return [
                    'ok'      => false,
                    'status'  => 429,
                    'message' => 'تعداد درخواست‌های شما از سقف مجاز در دقیقه بیشتر شده است.',
                    'headers' => [
                        'Retry-After'                 => (string) $retryAfter,
                        'X-RateLimit-Limit'           => (string) $perMinLimit,
                        'X-RateLimit-Remaining'       => '0',
                        'X-RateLimit-Daily-Limit'     => (string) $dailyLimit,
                        'X-RateLimit-Daily-Remaining' => (string) max(0, $dailyLimit - $todayCount),
                    ],
                ];
            }

            RateLimiter::hit($limiterKey, 60);
            $remainingMin = max(0, RateLimiter::remaining($limiterKey, $perMinLimit));
            $newDailyCount = $this->recordUsage($apiKey, $today);

            return [
                'ok'      => true,
                'source'  => 'api_key',
                'api_key' => $apiKey,
                'plan'    => $plan,
                'headers' => [
                    'X-RateLimit-Limit'           => (string) $perMinLimit,
                    'X-RateLimit-Remaining'       => (string) $remainingMin,
                    'X-RateLimit-Daily-Limit'     => (string) $dailyLimit,
                    'X-RateLimit-Daily-Remaining' => (string) max(0, $dailyLimit - $newDailyCount),
                ],
            ];
        };

        try {
            return Cache::lock('talalive_api_auth_lock:' . $apiKey->id, 5)->block(2, $runQuotaCheck);
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            return [
                'ok'      => false,
                'status'  => 429,
                'message' => 'تعداد درخواست‌های هم‌زمان این کلید بسیار زیاد است. لحظه‌ای دیگر تلاش کنید.',
                'headers' => [
                    'Retry-After'       => '1',
                    'X-RateLimit-Limit' => (string) $perMinLimit,
                ],
            ];
        }
    }

    public function consumePreviewQuota(User $user, array $plan): array
    {
        $perMinCap = max(1, min(5, (int) ($plan['rate_limit_per_min'] ?? 5)));
        $dailyCap = max(1, min(50, (int) ($plan['daily_limit'] ?? 50)));
        $today = now('Asia/Tehran')->toDateString();

        $run = function () use ($user, $perMinCap, $dailyCap, $today) {
            $dayKey = 'talalive_api_preview_day:' . $user->id . ':' . $today;
            $minKey = 'talalive_api_preview_min:' . $user->id;
            $dayUsed = (int) Cache::get($dayKey, 0);

            if ($dayUsed >= $dailyCap) {
                return [
                    'ok'      => false,
                    'status'  => 429,
                    'message' => 'سقف تست زنده روزانه در پنل تکمیل شده است. برای دریافت نرخ بیشتر از کلید API خود استفاده کنید.',
                    'headers' => [
                        'X-RateLimit-Limit'           => (string) $perMinCap,
                        'X-RateLimit-Remaining'       => '0',
                        'X-RateLimit-Daily-Limit'     => (string) $dailyCap,
                        'X-RateLimit-Daily-Remaining' => '0',
                    ],
                ];
            }

            if (RateLimiter::tooManyAttempts($minKey, $perMinCap)) {
                $retryAfter = max(1, RateLimiter::availableIn($minKey));
                return [
                    'ok'      => false,
                    'status'  => 429,
                    'message' => 'تعداد تست زنده در دقیقه بیش از حد مجاز است. لطفاً کمی صبر کنید.',
                    'headers' => [
                        'Retry-After'                 => (string) $retryAfter,
                        'X-RateLimit-Limit'           => (string) $perMinCap,
                        'X-RateLimit-Remaining'       => '0',
                        'X-RateLimit-Daily-Limit'     => (string) $dailyCap,
                        'X-RateLimit-Daily-Remaining' => (string) max(0, $dailyCap - $dayUsed),
                    ],
                ];
            }

            RateLimiter::hit($minKey, 60);
            Cache::add($dayKey, 0, now('Asia/Tehran')->endOfDay());
            $newDayUsed = (int) Cache::increment($dayKey);
            if ($newDayUsed <= 0) {
                $newDayUsed = $dayUsed + 1;
                Cache::put($dayKey, $newDayUsed, now('Asia/Tehran')->endOfDay());
            }

            return [
                'ok'      => true,
                'headers' => [
                    'X-RateLimit-Limit'           => (string) $perMinCap,
                    'X-RateLimit-Remaining'       => (string) max(0, RateLimiter::remaining($minKey, $perMinCap)),
                    'X-RateLimit-Daily-Limit'     => (string) $dailyCap,
                    'X-RateLimit-Daily-Remaining' => (string) max(0, $dailyCap - $newDayUsed),
                ],
            ];
        };

        try {
            return Cache::lock('talalive_api_preview_lock:' . $user->id, 5)->block(2, $run);
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            return [
                'ok'      => false,
                'status'  => 429,
                'message' => 'لطفاً لحظه‌ای صبر کرده و دوباره تست کنید.',
                'headers' => ['Retry-After' => '1'],
            ];
        }
    }

    public function getTodayUsageCountForKey(int $apiKeyId, ?string $date = null): int
    {
        if (!Schema::hasTable('api_usage_daily')) {
            return 0;
        }
        $day = $date ?: now('Asia/Tehran')->toDateString();
        return (int) DB::table('api_usage_daily')
            ->where('api_key_id', $apiKeyId)
            ->where('usage_date', $day)
            ->value('request_count');
    }

    public function getUserUsageStats(int $userId): array
    {
        if (!Schema::hasTable('api_usage_daily')) {
            return ['today' => 0, 'last_7_days' => 0, 'series' => []];
        }

        $today = now('Asia/Tehran')->toDateString();
        $start = now('Asia/Tehran')->subDays(6)->toDateString();

        $rows = DB::table('api_usage_daily')
            ->where('user_id', $userId)
            ->where('usage_date', '>=', $start)
            ->select('usage_date', DB::raw('SUM(request_count) as total'))
            ->groupBy('usage_date')
            ->pluck('total', 'usage_date');

        $series = [];
        $sum7 = 0;
        for ($i = 6; $i >= 0; $i--) {
            $d = now('Asia/Tehran')->subDays($i);
            $key = $d->toDateString();
            $cnt = (int) ($rows[$key] ?? 0);
            $sum7 += $cnt;
            $series[] = [
                'date'  => User::toJalali($d, false),
                'count' => $cnt,
            ];
        }

        return [
            'today'       => (int) ($rows[$today] ?? 0),
            'last_7_days' => $sum7,
            'series'      => $series,
        ];
    }

    protected function recordUsage(ApiKey $apiKey, string $today): int
    {
        try {
            $updated = DB::table('api_usage_daily')
                ->where('api_key_id', $apiKey->id)
                ->where('usage_date', $today)
                ->increment('request_count', 1, ['updated_at' => now()]);

            if ($updated === 0) {
                try {
                    DB::table('api_usage_daily')->insert([
                        'api_key_id'    => $apiKey->id,
                        'user_id'       => $apiKey->user_id,
                        'usage_date'    => $today,
                        'request_count' => 1,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ]);
                } catch (\Throwable $e) {
                    DB::table('api_usage_daily')
                        ->where('api_key_id', $apiKey->id)
                        ->where('usage_date', $today)
                        ->increment('request_count', 1, ['updated_at' => now()]);
                }
            }

            $keyUpdate = ['total_requests' => DB::raw('total_requests + 1')];
            if (Cache::add('api_key_touch_' . $apiKey->id, 1, 60)) {
                $keyUpdate['last_used_at'] = now();
            }
            DB::table('api_keys')->where('id', $apiKey->id)->update($keyUpdate);

            return (int) DB::table('api_usage_daily')
                ->where('api_key_id', $apiKey->id)
                ->where('usage_date', $today)
                ->value('request_count');
        } catch (\Throwable $e) {
            Log::warning('API usage recording failed: ' . $e->getMessage());
            return 1;
        }
    }

    public function getRawMarketPayload(): array
    {
        $ttl = max(5, (int) config('api_access.response_cache_seconds', 15));

        return Cache::remember('api_v1_raw_rates_payload_v1', $ttl, function () {
            try {
                $rawRates = MarketCache::all()->keyBy('symbol');
                $lastFetch = MarketCache::max('fetched_at');
                $apiTime = (string) Cache::get('market_api_last_time', '---');
            } catch (\Throwable $e) {
                $rawRates = collect();
                $lastFetch = null;
                $apiTime = '---';
            }

            $gold18 = (float) ($rawRates->get('gold18')?->value ?? $rawRates->get('raw_gold18')?->value ?? 0);
            $gold24 = (float) ($rawRates->get('gold24')?->value ?? $rawRates->get('raw_gold24')?->value ?? 0);
            $mesghal = (float) ($rawRates->get('mesghal17')?->value ?? 0);
            if ($gold18 <= 0 && $mesghal > 0) {
                $gold18 = round($mesghal / MarketService::MESGHAL_TO_GRAM_18K);
            }
            if ($gold24 <= 0 && $gold18 > 0) {
                $gold24 = round($gold18 * (24 / 18));
            }
            if ($mesghal <= 0 && $gold18 > 0) {
                $mesghal = round($gold18 * MarketService::MESGHAL_TO_GRAM_18K);
            }

            $ons = (float) ($rawRates->get('ounce')?->value ?? $rawRates->get('ons_gold')?->value ?? 0);
            $usdt = (float) ($rawRates->get('usdt')?->value ?? $rawRates->get('usd')?->value ?? $rawRates->get('usd_sell')?->value ?? 0);
            $oilBrent = (float) ($rawRates->get('oil_brent')?->value ?? 0);
            $silverOunce = (float) ($rawRates->get('silver_ounce')?->value ?? 0);
            $globalMesghal = (float) ($rawRates->get('global_mesghal')?->value ?? ($ons > 0 && $usdt > 0 ? round(($ons * $usdt) / 9.5742) : 0));

            $coinEmami = (float) ($rawRates->get('coin_emami')?->value ?? 0);
            $coinBahar = (float) ($rawRates->get('coin_bahar')?->value ?? 0);
            $coinNim = (float) ($rawRates->get('coin_nim')?->value ?? $rawRates->get('coin_half')?->value ?? 0);
            $coinRob = (float) ($rawRates->get('coin_rob')?->value ?? $rawRates->get('coin_quarter')?->value ?? 0);
            $coinGerami = (float) ($rawRates->get('coin_gerami')?->value ?? 0);

            return [
                'status'      => 'success',
                'attribution' => [
                    'provider' => 'سامانه طلالایو',
                    'website'  => 'https://talalive.ir',
                    'terms'    => 'استفاده از این وب‌سرویس منوط به داشتن اشتراک فعال و عدم بازفروش عمومی داده است.',
                ],
                'timestamp'  => now()->toIso8601String(),
                'updated_at' => $lastFetch ? Carbon::parse($lastFetch)->toIso8601String() : null,
                'api_time'   => $apiTime,
                'currency'   => 'IRT (Toman)',
                'data_type'  => 'raw_market_rates',
                'data'       => [
                    'gold' => [
                        'gram_18k'     => ['name' => 'طلای ۱۸ عیار (گرم)', 'price' => $gold18, 'unit' => 'تومان'],
                        'gram_24k'     => ['name' => 'طلای ۲۴ عیار (گرم)', 'price' => $gold24, 'unit' => 'تومان'],
                        'mesghal_17k'  => ['name' => 'مظنه مثقال ۱۷ عیار', 'price' => $mesghal, 'unit' => 'تومان'],
                        'ounce_global' => ['name' => 'انس جهانی طلا', 'price' => $ons, 'unit' => 'دلار'],
                    ],
                    'coins' => [
                        'emami'   => ['name' => 'سکه تمام طرح جدید (امامی)', 'price' => $coinEmami, 'unit' => 'تومان'],
                        'bahar'   => ['name' => 'سکه تمام بهار آزادی (طرح قدیم)', 'price' => $coinBahar, 'unit' => 'تومان'],
                        'half'    => ['name' => 'نیم سکه بهار آزادی', 'price' => $coinNim, 'unit' => 'تومان'],
                        'quarter' => ['name' => 'ربع سکه بهار آزادی', 'price' => $coinRob, 'unit' => 'تومان'],
                        'gerami'  => ['name' => 'سکه گرمی', 'price' => $coinGerami, 'unit' => 'تومان'],
                    ],
                    'commodities' => [
                        'usdt'           => ['name' => 'تتر (دلار دیجیتال)', 'price' => $usdt, 'unit' => 'تومان'],
                        'oil_brent'      => ['name' => 'نفت برنت', 'price' => $oilBrent, 'unit' => 'دلار'],
                        'silver_ounce'   => ['name' => 'انس جهانی نقره', 'price' => $silverOunce, 'unit' => 'دلار'],
                        'global_mesghal' => ['name' => 'مظنه جهانی طلا', 'price' => $globalMesghal, 'unit' => 'تومان'],
                    ],
                ],
            ];
        });
    }
}
