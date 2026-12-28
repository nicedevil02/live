<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use App\Models\AuditLog;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Services\ApiAccessService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ApiAccessController extends Controller
{
    public function __construct(
        protected ApiAccessService $apiAccessService,
    ) {}

    protected function ensureTablesExist(): void
    {
        if (Cache::get('schema_checked_api_access_v1')) {
            return;
        }

        if (!Schema::hasTable('api_keys') || !Schema::hasTable('api_usage_daily') || !Schema::hasColumn('users', 'api_tier')) {
            try {
                Artisan::call('migrate', ['--force' => true]);
            } catch (\Throwable $e) {
                Log::error('Auto-migration failed in ApiAccessController: ' . $e->getMessage());
            }
        }

        if (Schema::hasTable('api_keys') && Schema::hasTable('api_usage_daily') && Schema::hasColumn('users', 'api_tier')) {
            Cache::put('schema_checked_api_access_v1', true, 86400);
        }
    }

    protected function isOnlineGatewayAvailable(): bool
    {
        $zibalMerchant = trim((string) config('services.zibal.merchant_id', ''));
        $zibalConfigured = $zibalMerchant !== '' && $zibalMerchant !== 'zibal';

        return (bool) config('subscription.online_gateways_enabled', false)
            && (!app()->environment('production') || $zibalConfigured);
    }

    public function index()
    {
        $this->ensureTablesExist();

        $user = Auth::user();
        $planInfo = $this->apiAccessService->resolveEffectivePlan($user);
        $annualDiscountPercent = $this->apiAccessService->getAnnualBoardDiscountPercent($user);

        $basicPlans = SubscriptionPlan::active()->api()->where('api_tier', 'basic')->get();
        $proPlans = SubscriptionPlan::active()->api()->where('api_tier', 'pro')->get();

        $activeKeys = ApiKey::where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->latest()
            ->get();

        $revokedKeys = ApiKey::where('user_id', $user->id)
            ->whereNotNull('revoked_at')
            ->latest()
            ->limit(5)
            ->get();

        $today = now('Asia/Tehran')->toDateString();
        $todayUsageByKey = [];
        if (Schema::hasTable('api_usage_daily') && $activeKeys->isNotEmpty()) {
            $todayUsageByKey = DB::table('api_usage_daily')
                ->whereIn('api_key_id', $activeKeys->pluck('id')->all())
                ->where('usage_date', $today)
                ->pluck('request_count', 'api_key_id')
                ->toArray();
        }

        $usageStats = $this->apiAccessService->getUserUsageStats($user->id);

        $apiPayments = $user->payments()
            ->where(function ($q) {
                $q->where('product_type', 'api')
                  ->orWhereHas('plan', fn ($pq) => $pq->where('product_type', 'api'));
            })
            ->with(['plan', 'coupon'])
            ->latest()
            ->limit(10)
            ->get();

        $onlineGatewaysEnabled = $this->isOnlineGatewayAvailable();
        $bankInfo = config('subscription.bank', [
            'bank_name'             => 'بانک ملی ایران',
            'card_number'           => '6037997205693782',
            'card_number_formatted' => '6037 - 9972 - 0569 - 3782',
            'account_owner'         => 'بهمن شاکری',
        ]);

        $baseExpiry = ($user->api_expires_at && $user->api_expires_at->isFuture()) ? $user->api_expires_at->copy() : now();
        $planNewExpiries = [];
        foreach ($basicPlans->concat($proPlans) as $p) {
            $planNewExpiries[$p->id] = User::toJalali($baseExpiry->copy()->addDays((int) $p->duration_days), false);
        }

        return view('admin.api.index', compact(
            'user',
            'planInfo',
            'annualDiscountPercent',
            'basicPlans',
            'proPlans',
            'activeKeys',
            'revokedKeys',
            'todayUsageByKey',
            'usageStats',
            'apiPayments',
            'onlineGatewaysEnabled',
            'bankInfo',
            'planNewExpiries'
        ));
    }

    public function storeKey(Request $request)
    {
        $this->ensureTablesExist();

        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:80'],
            'allowed_ips'     => ['nullable', 'string', 'max:1000'],
            'allowed_domains' => ['nullable', 'string', 'max:1000'],
        ], [
            'name.required' => 'نام کلید دسترسی را وارد کنید (مثلاً سایت اصلی فروشگاه).',
        ]);

        $user = Auth::user();
        $result = $this->apiAccessService->generateKeyForUser(
            $user,
            $validated['name'],
            $validated['allowed_ips'] ?? null,
            $validated['allowed_domains'] ?? null
        );

        if (empty($result['success'])) {
            return back()->with('error', $result['message'] ?? 'ساخت کلید ناموفق بود.');
        }

        AuditLog::create([
            'id'          => 'apikey-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name ?? $user->phone ?? 'کاربر',
            'action'      => 'api_key_created',
            'entity_type' => 'api_key',
            'entity_id'   => (string) $result['api_key']->id,
            'payload'     => ['name' => $result['api_key']->name, 'prefix' => $result['api_key']->key_prefix],
            'created_at'  => now(),
        ]);

        return redirect()->route('admin.api.index')
            ->with('success', 'کلید دسترسی جدید ساخته شد. همین الان آن را کپی و در جای امن ذخیره کنید؛ پس از بستن این پیام دوباره نمایش داده نمی‌شود.')
            ->with('newly_created_api_key', $result['plain_key'])
            ->with('newly_created_api_key_name', $result['api_key']->name);
    }

    public function updateKey(Request $request, ApiKey $apiKey)
    {
        $user = Auth::user();
        if ((int) $apiKey->user_id !== (int) $user->id && !$user->is_super_admin) {
            abort(403, 'شما دسترسی به ویرایش این کلید را ندارید.');
        }

        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:80'],
            'allowed_ips'     => ['nullable', 'string', 'max:1000'],
            'allowed_domains' => ['nullable', 'string', 'max:1000'],
        ]);

        $plan = $this->apiAccessService->resolveEffectivePlan($apiKey->user ?? $user);
        $updates = [
            'name' => mb_substr(trim($validated['name']), 0, 80, 'UTF-8'),
        ];

        if (!empty($plan['allow_whitelist'])) {
            $ipCheck = $this->apiAccessService->validateAndNormalizeIpWhitelist($validated['allowed_ips'] ?? null);
            if (!$ipCheck['ok']) {
                return back()->withInput()->with('error', 'مقدار لیست IP/CIDR نامعتبر است: ' . implode(', ', $ipCheck['invalid']));
            }
            $domainCheck = $this->apiAccessService->validateAndNormalizeDomainWhitelist($validated['allowed_domains'] ?? null);
            if (!$domainCheck['ok']) {
                return back()->withInput()->with('error', 'مقدار لیست دامنه‌های مجاز نامعتبر است: ' . implode(', ', $domainCheck['invalid']));
            }
            $updates['allowed_ips'] = $ipCheck['value'];
            $updates['allowed_domains'] = $domainCheck['value'];
        }

        $apiKey->update($updates);

        AuditLog::create([
            'id'          => 'apikeyu-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name ?? $user->phone ?? 'کاربر',
            'action'      => 'api_key_updated',
            'entity_type' => 'api_key',
            'entity_id'   => (string) $apiKey->id,
            'payload'     => [
                'name'            => $apiKey->name,
                'allowed_ips'     => $apiKey->allowed_ips,
                'allowed_domains' => $apiKey->allowed_domains,
            ],
            'created_at'  => now(),
        ]);

        return back()->with('success', 'تنظیمات کلید دسترسی ذخیره شد.');
    }

    public function regenerateKey(ApiKey $apiKey)
    {
        $user = Auth::user();
        if ((int) $apiKey->user_id !== (int) $user->id && !$user->is_super_admin) {
            abort(403, 'شما دسترسی به بازسازی این کلید را ندارید.');
        }

        $result = $this->apiAccessService->regenerateKey($apiKey);
        if (empty($result['success'])) {
            return back()->with('error', $result['message'] ?? 'بازسازی کلید ناموفق بود.');
        }

        AuditLog::create([
            'id'          => 'apikeyr-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name ?? $user->phone ?? 'کاربر',
            'action'      => 'api_key_regenerated',
            'entity_type' => 'api_key',
            'entity_id'   => (string) $apiKey->id,
            'payload'     => ['prefix' => $result['api_key']->key_prefix],
            'created_at'  => now(),
        ]);

        return back()
            ->with('success', 'کلید جدید صادر و کلید قبلی بلافاصله ابطال شد. کلید جدید را همین الان کپی کنید.')
            ->with('newly_created_api_key', $result['plain_key'])
            ->with('newly_created_api_key_name', $apiKey->name);
    }

    public function revokeKey(ApiKey $apiKey)
    {
        $user = Auth::user();
        if ((int) $apiKey->user_id !== (int) $user->id && !$user->is_super_admin) {
            abort(403, 'شما دسترسی به لغو این کلید را ندارید.');
        }

        if ($apiKey->revoked_at !== null) {
            return back()->with('error', 'این کلید قبلاً لغو شده است.');
        }

        $apiKey->update([
            'is_active'  => false,
            'revoked_at' => now(),
        ]);

        AuditLog::create([
            'id'          => 'apikeyd-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => $user->name ?? $user->phone ?? 'کاربر',
            'action'      => 'api_key_revoked',
            'entity_type' => 'api_key',
            'entity_id'   => (string) $apiKey->id,
            'payload'     => ['name' => $apiKey->name],
            'created_at'  => now(),
        ]);

        return back()->with('success', 'کلید دسترسی با موفقیت لغو شد. این تغییر هیچ تاثیری روی تلویزیون‌های متصل ندارد.');
    }

    public function testEndpoint()
    {
        $user = Auth::user();
        $plan = $this->apiAccessService->resolveEffectivePlan($user);

        if (empty($plan['active'])) {
            return response()->json([
                'status'  => 'error',
                'message' => 'برای تست زنده وب‌سرویس، ابتدا یکی از پلن‌های API را فعال کنید.',
            ], 403, ['Cache-Control' => 'no-store'], JSON_UNESCAPED_UNICODE);
        }

        $quota = $this->apiAccessService->consumePreviewQuota($user, $plan);
        if (empty($quota['ok'])) {
            return response()->json([
                'status'  => 'error',
                'message' => $quota['message'] ?? 'سقف درخواست تست زنده تکمیل شده است.',
            ], (int) ($quota['status'] ?? 429), array_merge(['Cache-Control' => 'no-store'], $quota['headers'] ?? []), JSON_UNESCAPED_UNICODE);
        }

        $payload = $this->apiAccessService->getRawMarketPayload();
        $payload['preview_meta'] = [
            'tier'               => $plan['tier'],
            'rate_limit_per_min' => $plan['rate_limit_per_min'],
            'daily_limit'        => $plan['daily_limit'],
        ];

        return response()->json($payload, 200, array_merge(['Cache-Control' => 'private, no-store'], $quota['headers'] ?? []), JSON_UNESCAPED_UNICODE);
    }

    /**
     * صفحه مدیریت کلیدها و اشتراک‌های API برای سوپرادمین
     */
    public function adminIndex(Request $request)
    {
        $this->ensureTablesExist();

        $today = now('Asia/Tehran')->toDateString();

        $keysQuery = ApiKey::with('user')->latest();
        if ($request->filled('search')) {
            $s = trim((string) $request->search);
            $keysQuery->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('key_prefix', 'like', "%{$s}%")
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('name', 'like', "%{$s}%")
                         ->orWhere('phone', 'like', "%{$s}%")
                         ->orWhere('username', 'like', "%{$s}%");
                  });
            });
        }
        $keys = $keysQuery->paginate(20)->withQueryString();

        $todayUsageByKey = [];
        if (Schema::hasTable('api_usage_daily') && $keys->isNotEmpty()) {
            $todayUsageByKey = DB::table('api_usage_daily')
                ->whereIn('api_key_id', $keys->pluck('id')->all())
                ->where('usage_date', $today)
                ->pluck('request_count', 'api_key_id')
                ->toArray();
        }

        $stats = [
            'active_keys'      => ApiKey::whereNull('revoked_at')->where('is_active', true)->count(),
            'paid_api_users'   => User::whereIn('api_tier', ['basic', 'pro'])->where('api_expires_at', '>', now())->count(),
            'requests_today'   => Schema::hasTable('api_usage_daily')
                ? (int) DB::table('api_usage_daily')->where('usage_date', $today)->sum('request_count')
                : 0,
            'requests_7_days'  => Schema::hasTable('api_usage_daily')
                ? (int) DB::table('api_usage_daily')->where('usage_date', '>=', now('Asia/Tehran')->subDays(6)->toDateString())->sum('request_count')
                : 0,
        ];

        $users = User::where('is_super_admin', false)->orderBy('name')->get(['id', 'name', 'phone', 'username', 'api_tier', 'api_expires_at']);

        return view('admin.api.admin', compact('keys', 'todayUsageByKey', 'stats', 'users'));
    }

    public function adminGrant(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'tier'    => ['required', 'in:basic,pro'],
            'days'    => ['required', 'integer', 'min:1', 'max:730'],
        ]);

        $targetUser = User::findOrFail($validated['user_id']);
        $this->apiAccessService->extendUserApiSubscription($targetUser, $validated['tier'], (int) $validated['days']);

        AuditLog::create([
            'id'          => 'apigrant-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => Auth::user()->name ?? 'مدیر سامانه',
            'action'      => 'admin_api_subscription_granted',
            'entity_type' => 'user',
            'entity_id'   => (string) $targetUser->id,
            'payload'     => [
                'tier'       => $targetUser->api_tier,
                'days_added' => (int) $validated['days'],
                'expires_at' => $targetUser->api_expires_at?->toDateTimeString(),
            ],
            'created_at'  => now(),
        ]);

        return back()->with('success', "اشتراک API ({$validated['tier']}) برای {$targetUser->name} به مدت {$validated['days']} روز تمدید شد.");
    }

    public function adminToggleKey(ApiKey $apiKey)
    {
        if ($apiKey->revoked_at !== null) {
            return back()->with('error', 'کلید لغوشده قابل فعال‌سازی مجدد نیست.');
        }

        $apiKey->update(['is_active' => !$apiKey->is_active]);
        $label = $apiKey->is_active ? 'فعال' : 'مسدود';

        AuditLog::create([
            'id'          => 'apikeyt-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
            'actor'       => Auth::user()->name ?? 'مدیر سامانه',
            'action'      => 'admin_api_key_toggled',
            'entity_type' => 'api_key',
            'entity_id'   => (string) $apiKey->id,
            'payload'     => [
                'prefix'    => $apiKey->key_prefix,
                'owner_id'  => $apiKey->user_id,
                'is_active' => (bool) $apiKey->is_active,
            ],
            'created_at'  => now(),
        ]);

        return back()->with('success', "کلید {$apiKey->key_prefix} {$label} شد.");
    }
}
