<?php

namespace App\Http\Controllers;

use App\Models\DisplayItem;
use App\Models\DisplaySetting;
use App\Models\ProductSlide;
use App\Services\MarketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicDisplayController extends Controller
{
    protected $marketService;

    public function __construct(MarketService $marketService)
    {
        $this->marketService = $marketService;
    }

    public function show(Request $request, string $username)
    {
        $user = \App\Models\User::where('username', $username)->firstOrFail();

        if (config('tv.require_display_token', false) && !$this->hasValidDisplayAccess($user)) {
            return response($this->renderTvAccountNoticeHtml(
                'دسترسی به این تابلو محافظت‌شده است',
                'برای مشاهده نرخ لحظه‌ای و اجرای تابلوی این گالری، لطفاً وارد حساب کاربری شوید یا این نمایشگر را از طریق صفحه اتصال تلویزیون جفت‌سازی کنید.',
                url('/tv'),
                'اتصال تلویزیون: talalive.ir/tv',
                '#f59e0b'
            ), 403, [
                'X-Robots-Tag' => 'noindex, nofollow',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        // بررسی تایید بودن اکانت
        if (!$user->is_approved && !$user->is_super_admin) {
            return response($this->renderTvAccountNoticeHtml(
                'حساب در انتظار تایید مدیریت',
                'حساب کاربری این گالری هنوز توسط مدیریت سامانه تایید نشده است. پس از تایید، تابلو به‌صورت خودکار فعال می‌شود.',
                'https://talalive.ir/admin/login',
                'پنل مدیریت: talalive.ir/admin/login',
                '#f59e0b'
            ), 403, [
                'X-Robots-Tag' => 'noindex, follow',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        // بررسی انقضای زمانی حساب
        $isExpired = ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin);
        if ($isExpired) {
            $expiryLabel = $user->expires_at ? \App\Models\User::toJalali($user->expires_at, false) : '';
            $desc = 'اعتبار اشتراک تابلوی این گالری به پایان رسیده است'
                . ($expiryLabel ? " (تاریخ انقضا: {$expiryLabel})" : '')
                . '. جهت فعال‌سازی مجدد و ادامه پخش نرخ‌های لحظه‌ای، از طریق پنل مدیریت اقدام به تمدید اشتراک نمایید. پس از تمدید، این صفحه به‌صورت خودکار دوباره باز می‌شود.';
            return response($this->renderTvAccountNoticeHtml(
                'پایان اعتبار اشتراک نمایشگر',
                $desc,
                'https://talalive.ir/admin/subscription',
                'تمدید اشتراک: talalive.ir/admin/subscription',
                '#ef4444'
            ), 402, [
                'X-Robots-Tag' => 'noindex, follow',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        // ثبت خودکار اتصال در صورتی که تابلوی اختصاصی مستقیماً در مرورگر تلویزیون هوشمند باز شود
        if ($username !== 'demo') {
            $ua = (string) $request->userAgent();
            $isSmartTvUa = (bool) preg_match('/SmartTV|SMART-TV|Tizen|Web0S|webOS|NetCast|HbbTV|CrKey|Android TV|GoogleTV|BRAVIA|Hisense|VIDAA|Viera|Opera TV|MIBOX|MiTV|AFT[A-Z0-9]|S905|rk3[0-9]{3}|Allwinner/i', $ua);
            if (($isSmartTvUa || $request->boolean('tv')) && Cache::add('direct_tv_touch_' . $user->id, 1, 120)) {
                try {
                    if (Schema::hasTable('tv_devices') && \App\Models\TvDevice::where('user_id', $user->id)->whereNull('revoked_at')->doesntExist()) {
                        \App\Models\TvDevice::create([
                            'device_token'    => bin2hex(random_bytes(24)),
                            'user_id'         => $user->id,
                            'username'        => $user->username,
                            'label'           => 'مرورگر تلویزیون هوشمند',
                            'render_mode'     => 'web',
                            'app_version'     => 'direct-url',
                            'webview_version' => mb_substr($ua, 0, 255, 'UTF-8'),
                            'last_seen_at'    => now(),
                        ]);
                        \App\Models\TvDevice::enforceDeviceLimit($user->id);
                    }
                } catch (\Throwable $e) {
                    \Log::warning('Direct TV auto-touch failed: ' . $e->getMessage());
                }
            }
        }

        $snapshot = $this->buildSnapshot($user);

        // استخراج نام، شهر و مشخصات گالری جهت بهینه‌سازی لوکال سئو و اسکیما
        $shopName = $snapshot['shopName'];
        $galleryDisplayName = $snapshot['galleryDisplayName'];
        $cityName = $snapshot['cityName'];
        $citySlug = $snapshot['citySlug'];
        $provinceName = $snapshot['provinceName'];
        $cityFullDisplay = $snapshot['cityFullDisplay'];
        $galleryAddress = $snapshot['galleryAddress'];

        $pageTitle = "قیمت لحظه‌ای طلا و سکه — {$galleryDisplayName} در {$cityFullDisplay} | طلالایو";
        $metaDescription = "مشاهده قیمت لحظه‌ای طلا ۱۸ عیار، سکه و مسکوکات در {$galleryDisplayName} {$cityFullDisplay}. تابلوی آنلاین ویترین طلافروشی متصل به شبکه هوشمند ابری طلالایو.";
        $galleryIntro = "تابلوی اعلام قیمت لحظه‌ای طلا، مسکوکات و تتر {$galleryDisplayName} واقع در {$cityFullDisplay}. نرخ‌ها به صورت خودکار و برخط مطابق آخرین نوسانات بازار طلا و اتحادیه به‌روزرسانی می‌شوند.";
        $phone = $user->displaySetting?->phone ?? '';

        $isTv = $request->boolean('tv');
        $isApp = $request->boolean('app');
        $isPreview = $request->has('preview_theme');
        $isOwnerOnWeb = auth()->check()
            && ((int) auth()->id() === (int) $user->id)
            && !$isTv
            && !$isApp
            && !$isPreview;
        $isWelcome = $isOwnerOnWeb && $request->boolean('welcome');
        // پیش‌فرض noindex, nofollow برای تمام نمایشگرهای اختصاصی مشتریان تا از کنیبالیزیشن با صفحات شهری و تجاری جلوگیری شود
        $isNoIndex = true;

        $response = response()->view('display.live', [
            'snapshot'           => $snapshot,
            'username'           => $username,
            'user'               => $user,
            'shopName'           => $shopName,
            'galleryDisplayName' => $galleryDisplayName,
            'cityName'           => $cityName,
            'citySlug'           => $citySlug,
            'provinceName'       => $provinceName,
            'cityFullDisplay'    => $cityFullDisplay,
            'galleryAddress'     => $galleryAddress,
            'galleryIntro'       => $galleryIntro,
            'pageTitle'          => $pageTitle,
            'metaDescription'    => $metaDescription,
            'phone'              => $phone,
            'isExpired'          => $isExpired,
            'isTv'               => $isTv,
            'isApp'              => $isApp,
            'isOwnerOnWeb'       => $isOwnerOnWeb,
            'isWelcome'          => $isWelcome,
            'isNoIndex'          => $isNoIndex,
            'subscriptionWarning'=> $snapshot['subscriptionWarning'] ?? null,
        ]);

        if ($isNoIndex) {
            $response->header('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }

    public function publicTicker(Request $request)
    {
        if (!$this->hasValidRateApiAccess($request)) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'برای نرخ لحظه‌ای وارد شوید',
                'login_url' => url('/admin/login'),
            ], 401, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ], JSON_UNESCAPED_UNICODE);
        }

        try {
            $lastFetch = \App\Models\MarketCache::max('fetched_at');
            $ageSeconds = $lastFetch ? max(0, (int) (now()->timestamp - \Illuminate\Support\Carbon::parse($lastFetch)->timestamp)) : null;
            $priceFeed = $this->marketService->getPriceFeed();

            return response()->json([
                'updatedAt'      => $lastFetch ? \Illuminate\Support\Carbon::parse($lastFetch)->toISOString() : now()->toISOString(),
                'dataAgeSeconds' => $ageSeconds,
                'isStale'        => $ageSeconds === null || $ageSeconds > 300,
                'serverTime'     => now()->toIso8601String(),
                'priceFeed'      => $priceFeed,
            ], 200, [
                'Cache-Control' => 'private, no-store',
            ]);
        } catch (\Throwable $e) {
            \Log::warning('Public ticker error: ' . $e->getMessage());
            return response()->json([
                'updatedAt'      => now()->toISOString(),
                'dataAgeSeconds' => 0,
                'isStale'        => true,
                'serverTime'     => now()->toIso8601String(),
                'priceFeed'      => [],
            ], 200, [
                'Cache-Control' => 'private, no-store',
            ]);
        }
    }

    public function snapshot($username)
    {
        try {
            $user = \App\Models\User::where('username', $username)->first();
        } catch (\Throwable $e) {
            \Log::warning('Snapshot user lookup error: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'خطا در بازیابی اطلاعات تابلو.',
            ], 500, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'تابلوی مورد نظر یافت نشد.',
            ], 404, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        if (config('tv.require_display_token', false)) {
            $this->validateDisplayToken($user);
        }

        if (!$user->is_approved && !$user->is_super_admin) {
            return response()->json([
                'status'  => 'error',
                'message' => 'حساب کاربری در انتظار تایید مدیریت است.',
            ], 403, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin) {
            return response()->json([
                'status'  => 'error',
                'message' => 'اعتبار زمانی حساب به پایان رسیده است.',
            ], 402, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ]);
        }

        return response()->json($this->buildSnapshot($user), 200, [
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function health($username)
    {
        $user = \App\Models\User::where('username', $username)->firstOrFail();
        $this->validateDisplayToken($user);

        if (!$user->is_approved && !$user->is_super_admin) {
            abort(403, 'حساب کاربری در انتظار تایید مدیریت است.');
        }

        if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin) {
            abort(402, 'اعتبار زمانی حساب به پایان رسیده است.');
        }

        $lastFetch = \App\Models\MarketCache::max('fetched_at');
        $isHealthy = $lastFetch && (max(0, now()->timestamp - \Illuminate\Support\Carbon::parse($lastFetch)->timestamp) < 600);

        return response()->json([
            'status'              => $isHealthy ? 'ok' : 'degraded',
            'lastSuccessfulFetch' => $lastFetch ?? now()->toISOString(),
        ]);
    }

    protected function collectCandidateDisplayTokens(?Request $request = null): array
    {
        $req = $request ?? request();
        $candidates = [
            $req->query('key'),
            $req->query('device_token'),
            $req->cookie('display_token'),
            $req->header('X-Display-Token'),
            $req->header('X-Device-Token'),
        ];

        $tokens = [];
        foreach ($candidates as $raw) {
            if (is_string($raw)) {
                $trimmed = trim($raw);
                if ($trimmed !== '' && !in_array($trimmed, $tokens, true)) {
                    $tokens[] = $trimmed;
                }
            }
        }

        return $tokens;
    }

    protected function hasValidDisplayAccess($user, ?Request $request = null): bool
    {
        if (auth()->check() && ((int) auth()->id() === (int) $user->id || auth()->user()->is_super_admin)) {
            return true;
        }

        $tokens = $this->collectCandidateDisplayTokens($request);
        if (empty($tokens)) {
            return false;
        }

        $expectedDisplayToken = is_string($user->display_token) ? $user->display_token : '';
        foreach ($tokens as $candidate) {
            if ($expectedDisplayToken !== '' && hash_equals($expectedDisplayToken, $candidate)) {
                return true;
            }
        }

        try {
            if (Schema::hasTable('tv_devices')) {
                return \App\Models\TvDevice::where('user_id', $user->id)
                    ->whereNull('revoked_at')
                    ->whereIn('device_token', $tokens)
                    ->exists();
            }
        } catch (\Throwable $e) {
            \Log::warning('Device token validation error: ' . $e->getMessage());
        }

        return false;
    }

    protected function hasValidRateApiAccess(?Request $request = null): bool
    {
        $req = $request ?? request();

        $rawCron = $req->query('token') ?? $req->header('X-Cron-Token');
        $cronToken = is_string($rawCron) ? $rawCron : '';
        $expectedCron = (string) (config('services.cron.token') ?? '');
        if ($expectedCron !== '' && $cronToken !== '' && hash_equals($expectedCron, $cronToken)) {
            return true;
        }

        if (auth()->check()) {
            $u = auth()->user();
            if ($u->is_super_admin || ($u->is_approved && !$u->isExpired())) {
                return true;
            }
        }

        $tokens = $this->collectCandidateDisplayTokens($req);
        if (empty($tokens)) {
            return false;
        }

        $activeUser = \App\Models\User::whereIn('display_token', $tokens)->first();
        if ($activeUser && ($activeUser->is_super_admin || ($activeUser->is_approved && !$activeUser->isExpired()))) {
            return true;
        }

        try {
            if (Schema::hasTable('tv_devices')) {
                $deviceUserIds = \App\Models\TvDevice::whereNull('revoked_at')
                    ->whereIn('device_token', $tokens)
                    ->pluck('user_id')
                    ->unique()
                    ->all();
                if (!empty($deviceUserIds)) {
                    $deviceUsers = \App\Models\User::whereIn('id', $deviceUserIds)->get();
                    foreach ($deviceUsers as $du) {
                        if ($du->is_super_admin || ($du->is_approved && !$du->isExpired())) {
                            return true;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Rate API token check error: ' . $e->getMessage());
        }

        return false;
    }

    protected function validateDisplayToken($user): void
    {
        if ($this->hasValidDisplayAccess($user)) {
            return;
        }

        if (request()->expectsJson() || request()->is('api/*')) {
            abort(response()->json([
                'status'    => 'error',
                'message'   => 'برای نرخ لحظه‌ای وارد شوید',
                'login_url' => url('/admin/login'),
            ], 403, [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ], JSON_UNESCAPED_UNICODE));
        }

        abort(403, 'برای نرخ لحظه‌ای وارد شوید.');
    }

    private function buildSnapshot($user)
    {
        $settings = DisplaySetting::where('user_id', $user->id)->firstOrFail();
        $items    = DisplayItem::where('user_id', $user->id)->orderBy('order')->get();
        $productsQuery = ProductSlide::where('user_id', $user->id)->with('images')->where('is_visible', true);
        if (Schema::hasColumn('product_slide', 'sort_order')) {
            $productsQuery->orderBy('sort_order', 'asc');
        }
        $products = $productsQuery->latest()->get();
        $priceFeed = $this->marketService->getPriceFeed($user);

        $lastFetch = \App\Models\MarketCache::max('fetched_at');
        $ageSeconds = $lastFetch ? max(0, (int) (now()->timestamp - \Illuminate\Support\Carbon::parse($lastFetch)->timestamp)) : null;

        $validPreviewThemes = \App\Http\Controllers\Admin\DisplaySettingController::VALID_THEMES;
        $requestedPreviewTheme = (string) request()->query('preview_theme', '');
        $isPreviewMode = in_array($requestedPreviewTheme, $validPreviewThemes, true);
        $effectiveThemeMode = $isPreviewMode
            ? $requestedPreviewTheme
            : ($settings->theme_mode ?? 'light-modern');

        $bingWallpaper = null;
        if (str_starts_with($effectiveThemeMode, 'bing-') || ($settings->auto_theme_enabled ?? false)) {
            try {
                $bingWallpaper = app(\App\Services\BingWallpaperService::class)->getTodayWallpaper();
            } catch (\Throwable $e) {
                \Log::warning('Bing wallpaper snapshot error: ' . $e->getMessage());
                $bingWallpaper = [
                    'url' => '/images/bing/today.jpg',
                    'title' => 'عکس روز بینگ',
                    'copyright' => 'Bing Daily Wallpaper',
                ];
            }
        }

        // استخراج نام، شهر و مشخصات گالری
        $resolved = $this->resolveGalleryCityInfo($user, $settings);

        \App\Http\Controllers\Admin\DisplaySettingController::ensureEmptyShowcaseColumnsExist();
        \App\Http\Controllers\Admin\DisplaySettingController::ensureWeatherColumnsExist();
        \App\Http\Controllers\Admin\DisplaySettingController::ensureBoardEnhancementColumnsExist();
        \App\Http\Controllers\Admin\DisplaySettingController::ensureHighlightColumnsExist();

        $weather = null;
        if ($settings->show_weather ?? true) {
            try {
                $weather = app(\App\Services\WeatherService::class)->getWeatherForCity(
                    $resolved['citySlug'] ?? 'tehran',
                    $resolved['cityName'] ?? 'تهران'
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Weather fetch snapshot error: ' . $e->getMessage());
            }
        }

        $settingsData = $settings->toArray();
        $settingsData['theme_mode'] = $effectiveThemeMode;
        $settingsData['city_slug'] = $resolved['citySlug'];
        $settingsData['city_name'] = $resolved['cityName'];
        $settingsData['city_full_display'] = $resolved['cityFullDisplay'];
        $settingsData['gallery_display_name'] = $resolved['galleryDisplayName'];
        $settingsData['empty_showcase_mode'] = $settings->empty_showcase_mode ?? 'guide';
        $settingsData['empty_showcase_title'] = $settings->empty_showcase_title ?? '';
        $settingsData['empty_showcase_text'] = $settings->empty_showcase_text ?? '';
        $settingsData['empty_showcase_theme'] = $settings->empty_showcase_theme ?? 'gold';
        $settingsData['show_weather'] = (bool) ($settings->show_weather ?? true);
        $settingsData['show_weather_bg'] = (bool) ($settings->show_weather_bg ?? true);
        $settingsData['hide_showcase'] = (bool) ($settings->hide_showcase ?? false);
        $settingsData['auto_theme_enabled'] = $isPreviewMode ? false : (bool) ($settings->auto_theme_enabled ?? false);
        $settingsData['day_theme_mode'] = $settings->day_theme_mode ?: 'light-modern';
        $settingsData['night_theme_mode'] = $settings->night_theme_mode ?: 'imperial-onyx';
        $settingsData['day_start_time'] = $settings->day_start_time ?: '07:00';
        $settingsData['night_start_time'] = $settings->night_start_time ?: '18:30';
        $settingsData['footer_ticker_text'] = (string) ($settings->footer_ticker_text ?? '');
        $settingsData['highlight_style'] = in_array($settings->highlight_style, \App\Models\DisplaySetting::VALID_HIGHLIGHT_STYLES, true)
            ? $settings->highlight_style
            : 'gold_beam';

        $tehranNow = now('Asia/Tehran');

        // محاسبه هوشمند وضعیت انقضای اشتراک (نمایش هشدار ۳ روز پایانی اعتبار)
        $subscriptionWarning = null;
        if ($user->expires_at && !$user->is_super_admin && $user->expires_at->isFuture()) {
            $hoursRemaining = (int) now()->diffInHours($user->expires_at, false);
            $daysRemaining = (int) ceil($hoursRemaining / 24);
            if ($daysRemaining <= 3 && $daysRemaining >= 1) {
                $subscriptionWarning = [
                    'active'         => true,
                    'daysRemaining'  => $daysRemaining,
                    'hoursRemaining' => $hoursRemaining,
                    'expiresAt'      => $user->expires_at->toIso8601String(),
                    'jalaliExpiry'   => \App\Models\User::toJalali($user->expires_at, false),
                    'message'        => $daysRemaining === 1
                        ? 'کمتر از ۲۴ ساعت تا پایان اعتبار اشتراک تابلوی طلالایو شما باقی مانده است.'
                        : "تنها {$daysRemaining} روز تا پایان اعتبار اشتراک تابلوی طلالایو شما باقی مانده است.",
                ];
            }
        }

        return [
            'username'               => $user->username,
            'shopName'               => $resolved['shopName'],
            'galleryDisplayName'     => $resolved['galleryDisplayName'],
            'cityName'               => $resolved['cityName'],
            'citySlug'               => $resolved['citySlug'],
            'provinceName'           => $resolved['provinceName'],
            'cityFullDisplay'        => $resolved['cityFullDisplay'],
            'galleryAddress'         => $resolved['galleryAddress'],
            'updatedAt'              => $lastFetch ? \Illuminate\Support\Carbon::parse($lastFetch)->toISOString() : now()->toISOString(),
            'dataAgeSeconds'         => $ageSeconds,
            'isStale'                => $ageSeconds === null || $ageSeconds > 180,
            'serverTime'             => now()->toIso8601String(),
            'tehranMinutes'          => ($tehranNow->hour * 60) + $tehranNow->minute,
            'tehranTimeFormatted'    => $tehranNow->format('H:i'),
            'apiTime'                => \Cache::get('market_api_last_time', '---'),
            'refreshIntervalSeconds' => $this->marketService->currentRefreshIntervalSeconds(),
            'displayItems'           => $items,
            'priceFeed'              => $priceFeed,
            'products'               => $products,
            'settings'               => $settingsData,
            'weather'                => $weather,
            'bingWallpaper'          => $bingWallpaper,
            'subscriptionWarning'    => $subscriptionWarning,
        ];
    }

    /**
     * استخراج هوشمند و داینامیک نام گالری، شهر و استان
     */
    private function resolveGalleryCityInfo($user, $settings = null): array
    {
        $settings = $settings ?? $user->displaySetting;
        $shopName = !empty($settings?->shop_name) ? $settings->shop_name : ($user->name ?? 'طلا و مسکوکات');
        $galleryDisplayName = str_starts_with($shopName, 'گالری') ? $shopName : 'گالری ' . $shopName;

        $cityName = null;
        $citySlug = null;
        $provinceName = null;
        $cityFullDisplay = null;
        $galleryAddress = null;

        $citiesConfig = \App\Http\Controllers\Admin\DisplaySettingController::getCitiesConfig();

        // اولویت اول: شهر ثبت‌شده در حساب کاربری طلافروشی یا تنظیمات نمایش
        $resolvedCitySlug = $user->city_slug ?: ($settings?->city_slug ?? null);
        if (!empty($resolvedCitySlug)) {
            $citySlug = $resolvedCitySlug;
            if (isset($citiesConfig[$citySlug])) {
                $cityName = $citiesConfig[$citySlug]['name'];
                $provinceName = $citiesConfig[$citySlug]['province'] ?? null;
            } elseif ($citySlug === 'iran') {
                $cityName = 'ایران';
                $provinceName = 'ایران';
            } else {
                $cityName = $user->city_name ?: ($citiesConfig[$citySlug]['name'] ?? 'تهران');
                $provinceName = $citiesConfig[$citySlug]['province'] ?? $cityName;
            }
        }

        // اولویت دوم: تطبیق با گالری‌های کانفیگ شهرها
        if (!$cityName) {
            foreach ($citiesConfig as $slug => $c) {
                if (!empty($c['galleries'])) {
                    foreach ($c['galleries'] as $g) {
                        if (isset($g['username']) && $g['username'] === $user->username) {
                            $cityName = $c['name'];
                            $citySlug = $slug;
                            $provinceName = $c['province'] ?? null;
                            $galleryAddress = $g['address'] ?? null;
                            break 2;
                        }
                    }
                }
            }
        }

        if (!$cityName && !empty($user->city_name)) {
            $cityName = $user->city_name;
            $provinceName = $user->city_name;
        }

        $isCapital = false;
        if (isset($citiesConfig[$citySlug])) {
            $isCapital = !empty($citiesConfig[$citySlug]['is_capital']);
        }

        // اگر شهر جزو مراکز استان و شهرهای شاخص باشد (مثلاً رشت، تبریز، ارومیه، اهواز، مشهد و...) فقط نام خود شهر نشان داده می‌شود
        // اگر شهرستان باشد (مثلاً ملایر، نیشابور، کاشان، دزفول، مرودشت و...)، به صورت «همدان (ملایر)»، «اصفهان (کاشان)» و... نشان داده می‌شود.
        if (!$isCapital && !empty($provinceName) && $provinceName !== $cityName && $citySlug !== 'iran') {
            $cityFullDisplay = "{$provinceName} ({$cityName})";
        } else {
            $cityFullDisplay = $cityName ?? 'تهران';
        }

        return [
            'shopName'           => $shopName,
            'galleryDisplayName' => $galleryDisplayName,
            'cityName'           => $cityName,
            'citySlug'           => $citySlug,
            'provinceName'       => $provinceName,
            'cityFullDisplay'    => $cityFullDisplay,
            'galleryAddress'     => $galleryAddress,
        ];
    }

    /**
     * صفحه اختصاصی و سبک نمودار تغییرات قیمت هر کارت تابلو (۱ روزه، ۷ روزه، ۳۰ روزه، ۱ ساله)
     */
    public function showChart(Request $request, string $username, string $symbol)
    {
        $resolved = $this->resolveChartTarget($username, $symbol);
        $user = $resolved['user'];

        $range = (string) $request->query('range', '7d');
        if (!in_array($range, \App\Services\MarketHistoryService::VALID_RANGES, true)) {
            $range = '7d';
        }

        $historyService = app(\App\Services\MarketHistoryService::class);
        $chartData = $historyService->getChartSeries($symbol, $range, $user);

        if (!empty($resolved['customLabel'])) {
            $chartData['label'] = $resolved['customLabel'];
        }

        $isEmbed = $request->boolean('embed');
        $isTv = $request->boolean('tv');
        $themeKey = (string) $request->query('theme', $resolved['defaultTheme']);
        $isLightTheme = in_array($themeKey, ['light-modern', 'imperial-pearl'], true);

        $response = response()->view('display.chart', [
            'username'           => $username,
            'symbol'             => $symbol,
            'range'              => $range,
            'galleryDisplayName' => $resolved['galleryDisplayName'],
            'cityFullDisplay'    => $resolved['cityFullDisplay'],
            'backUrl'            => $resolved['backUrl'],
            'standaloneUrl'      => url("/{$username}/chart/{$symbol}"),
            'apiUrl'             => url("/api/display/chart/{$username}/{$symbol}"),
            'isEmbed'            => $isEmbed,
            'isTv'               => $isTv,
            'themeKey'           => $themeKey,
            'isLightTheme'       => $isLightTheme,
            'chartData'          => $chartData,
            'switchItems'        => $resolved['switchItems'],
        ])->header('X-Frame-Options', 'SAMEORIGIN');

        $response->header('X-Robots-Tag', 'noindex, nofollow');

        return $response;
    }

    /**
     * خروجی JSON سری زمانی نمودار برای سوییچ لحظه‌ای بین بازه‌های زمانی
     */
    public function chartData(Request $request, string $username, string $symbol)
    {
        $resolved = $this->resolveChartTarget($username, $symbol);
        $user = $resolved['user'];

        $range = (string) $request->query('range', '7d');
        if (!in_array($range, \App\Services\MarketHistoryService::VALID_RANGES, true)) {
            $range = '7d';
        }

        $cacheKey = 'chart_series_' . md5($username . '_' . $symbol . '_' . $range);
        $series = Cache::remember($cacheKey, 20, function () use ($symbol, $range, $user, $resolved) {
            $data = app(\App\Services\MarketHistoryService::class)->getChartSeries($symbol, $range, $user);
            if (!empty($resolved['customLabel'])) {
                $data['label'] = $resolved['customLabel'];
            }
            return $data;
        });

        return response()->json($series);
    }

    /**
     * اعتبارسنجی کاربر و نماد برای صفحه نمودار (فقط گالری‌های ثبت‌شده و مجاز)
     */
    private function resolveChartTarget(string $username, string $symbol): array
    {
        if (!\App\Services\MarketHistoryService::isValidSymbol($symbol)) {
            abort(404, 'نماد مورد نظر یافت نشد.');
        }

        $user = \App\Models\User::where('username', $username)->firstOrFail();

        if (config('tv.require_display_token', false)) {
            $this->validateDisplayToken($user);
        }

        if (!$user->is_approved && !$user->is_super_admin) {
            abort(403, 'حساب کاربری این گالری هنوز تأیید نشده است.');
        }

        if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin) {
            abort(402, 'اعتبار زمانی این تابلو به پایان رسیده است.');
        }

        $settings = DisplaySetting::where('user_id', $user->id)->first();
        $resolved = $this->resolveGalleryCityInfo($user, $settings);

        $activeItems = DisplayItem::where('user_id', $user->id)
            ->where('enabled', true)
            ->where('key', '!=', 'exchange_gold')
            ->orderBy('order')
            ->get(['key', 'label']);

        $customLabel = null;
        $switchItems = [];
        foreach ($activeItems as $di) {
            if (!\App\Services\MarketHistoryService::isValidSymbol($di->key)) {
                continue;
            }
            $lbl = $di->label ?: (\App\Services\MarketHistoryService::SYMBOL_META[$di->key]['label'] ?? $di->key);
            if ($di->key === $symbol) {
                $customLabel = $lbl;
            }
            $switchItems[] = ['key' => $di->key, 'label' => $lbl];
        }

        if (empty($switchItems)) {
            $meta = \App\Services\MarketHistoryService::SYMBOL_META[$symbol];
            $switchItems[] = ['key' => $symbol, 'label' => $meta['label']];
        }

        return [
            'user'               => $user,
            'galleryDisplayName' => $resolved['galleryDisplayName'],
            'cityFullDisplay'    => $resolved['cityFullDisplay'],
            'backUrl'            => url('/' . $user->username),
            'defaultTheme'       => $settings?->theme_mode ?? 'dark-glass',
            'customLabel'        => $customLabel,
            'switchItems'        => $switchItems,
        ];
    }

    /**
     * نمایش صفحه انتظار جفت‌سازی تلویزیون
     */
    public function showPairingScreen()
    {
        return view('display.pairing');
    }


    /**
     * اتصال دائمی دستگاه تلویزیون به حساب کاربری و صدور توکن مستقل سخت‌افزاری
     */
    private function attachDevice(\App\Models\User $user, string $sessionCode, ?string $activationCode = null): \App\Models\TvDevice
    {
        $device = \App\Models\TvDevice::create([
            'device_token' => bin2hex(random_bytes(24)),   // ۴۸ کاراکتر
            'user_id'      => $user->id,
            'username'     => $user->username,
            'label'        => null,
            'last_seen_at' => now(),
        ]);

        // اعمال سقف هم‌زمانی نمایشگرها و نگهداری آخرین ۲ نمایشگر فعال
        $revokedCount = \App\Models\TvDevice::enforceDeviceLimit($user->id);
        $device->setAttribute('revoked_older_count', $revokedCount);

        DB::table('tv_sessions')->where('session_code', $sessionCode)->update([
            'is_paired'       => true,
            'paired_user_id'  => $user->id,
            'paired_username' => $user->username,
            'paired_token'    => $device->device_token,
            'updated_at'      => now(),
        ]);

        Cache::put('pairing_' . $sessionCode, [
            'paired'        => true,
            'user_id'       => $user->id,
            'username'      => $user->username,
            'device_token'  => $device->device_token,
            'token'         => $device->device_token,
            'display_token' => $user->display_token ?: $device->device_token,
        ], 7200);

        if ($activationCode) {
            Cache::forget('tv_session_' . $activationCode);
        }

        return $device;
    }

    /**
     * پاسخ JSON بدون کش شدن در مرورگرهای قدیمی تلویزیون هوشمند (Tizen / webOS)
     */
    private function noCacheJson(array $payload, int $status = 200)
    {
        return response()->json($payload, $status)->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
        ]);
    }

    /**
     * چک کردن وضعیت جفت‌سازی توسط تلویزیون (Fast Cache + DB Persistence Fallback)
     */
    public function checkPairingStatus($session_code)
    {
        // ۱. بررسی کش موقت
        $data = Cache::get('pairing_' . $session_code);
        if ($data && !empty($data['username']) && !empty($data['token'])) {
            $deviceToken = $data['device_token'] ?? $data['token'];
            $displayToken = $data['display_token'] ?? $data['token'];
            return $this->noCacheJson([
                'paired'                => true,
                'username'              => $data['username'],
                'device_token'          => $deviceToken,
                'token'                 => $deviceToken,
                'display_token'         => $displayToken,
                'poll_interval_seconds' => 3,
            ]);
        }

        // ۲. بررسی دیتابیس در صورت نبود یا انقضای کش
        try {
            $dbSession = DB::table('tv_sessions')
                ->where('session_code', $session_code)
                ->where('is_paired', true)
                ->first();

            if ($dbSession && $dbSession->paired_username && $dbSession->paired_token) {
                $user = \App\Models\User::find($dbSession->paired_user_id);
                $displayToken = $user?->display_token ?: $dbSession->paired_token;

                // کش مجدد جهت تسریع درخواست‌های بعدی
                Cache::put('pairing_' . $session_code, [
                    'paired'        => true,
                    'user_id'       => $dbSession->paired_user_id,
                    'username'      => $dbSession->paired_username,
                    'device_token'  => $dbSession->paired_token,
                    'token'         => $dbSession->paired_token,
                    'display_token' => $displayToken,
                ], 7200);

                return $this->noCacheJson([
                    'paired'                => true,
                    'username'              => $dbSession->paired_username,
                    'device_token'          => $dbSession->paired_token,
                    'token'                 => $dbSession->paired_token,
                    'display_token'         => $displayToken,
                    'poll_interval_seconds' => 3,
                ]);
            }
        } catch (\Throwable $e) {
            \Log::warning('checkPairingStatus DB error: ' . $e->getMessage());
        }

        return $this->noCacheJson(['paired' => false, 'poll_interval_seconds' => 3]);
    }

    /**
     * جفت‌سازی دستگاه تلویزیون توسط گوشی طلافروش با تأییدیه امن و جلوگیری از CSRF
     */
    public function pairDevice(Request $request, $session_code)
    {
        $user = auth()->user();
        
        // اعتبارسنجی کد سشن
        if (!preg_match('/^[a-zA-Z0-9_\-]+$/', $session_code)) {
            abort(400, 'شناسه سشن نامعتبر است.');
        }

        // اطمینان از وجود display_token
        if (empty($user->display_token)) {
            $user->display_token = Str::random(32);
            $user->save();
        }

        // اگر درخواست GET بود، صفحه تأیید صریح نمایش داده می‌شود تا از حملات CSRF جلوگیری شود
        if ($request->isMethod('GET')) {
            $csrf = csrf_token();
            $actionUrl = route('admin.pair', ['session_code' => $session_code]);
            return response("
                <!DOCTYPE html>
                <html lang='fa' dir='rtl'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>تأیید اتصال تلویزیون</title>
                    <style>
                        body { font-family: Tahoma, system-ui, sans-serif; background: #0f172a; color: #f8fafc; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
                        .card { background: #1e293b; border: 1px solid #334155; border-radius: 24px; padding: 40px 30px; max-width: 440px; text-align: center; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); }
                        .icon { font-size: 50px; margin-bottom: 20px; }
                        h2 { margin: 0 0 12px 0; font-size: 20px; color: #38bdf8; }
                        p { color: #94a3b8; font-size: 14px; line-height: 1.7; margin: 0 0 24px 0; }
                        .btn { background: #2563eb; color: #fff; border: none; border-radius: 14px; padding: 14px 28px; font-weight: bold; font-size: 15px; cursor: pointer; width: 100%; transition: background 0.2s; }
                        .btn:hover { background: #1d4ed8; }
                        .meta { background: #0f172a; border-radius: 12px; padding: 12px; margin-bottom: 20px; font-size: 13px; color: #cbd5e1; }
                    </style>
                </head>
                <body>
                    <div class='card'>
                        <div class='icon'>📺</div>
                        <h2>تأیید اتصال تلویزیون جدید</h2>
                        <p>آیا می‌خواهید این نمایشگر را به تابلوی گالری اختصاصی خود متصل نمایید؟</p>
                        <div class='meta'>کاربر: <b>" . e($user->name) . "</b> (" . e($user->username) . ")</div>
                        <form method='POST' action='{$actionUrl}'>
                            <input type='hidden' name='_token' value='{$csrf}'>
                            <button type='submit' class='btn'>✅ تأیید و اتصال به تلویزیون</button>
                        </form>
                    </div>
                </body>
                </html>
            ");
        }

        try {
            $activationCode = DB::table('tv_sessions')->where('session_code', $session_code)->value('activation_code');
            $this->attachDevice($user, $session_code, $activationCode);
        } catch (\Throwable $e) {
            \Log::warning('pairDevice attachDevice error: ' . $e->getMessage());
        }

        if ($request->wantsJson() || $request->ajax() || $request->isJson()) {
            return response()->json([
                'success' => true,
                'message' => 'تلویزیون با موفقیت متصل شد.'
            ]);
        }

        return response("<div style='font-family: Tahoma, sans-serif; direction: rtl; text-align: center; padding: 80px 20px; background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center;'><div style='max-width: 400px; background: #fff; border: 1px solid #e2e8f0; padding: 40px 30px; border-radius: 24px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);'><div style='font-size: 56px; margin-bottom: 24px;'>✅</div><h2 style='color: #0f172a; margin-bottom: 12px; font-weight: 800;'>اتصال با موفقیت انجام شد</h2><p style='color: #64748b; font-size: 15px; line-height: 1.7; margin: 0;'>تلویزیون شما با موفقیت به اکانت متصل شد و اکنون قیمت‌های طلای گالری شما را نمایش می‌دهد. می‌توانید این صفحه را در گوشی خود ببندید.</p></div></div>");
    }

    /**
     * نرمال‌سازی کامل و دقیق ارقام فارسی و عربی به انگلیسی و پاکسازی کاراکترهای اضافه
     */
    public static function normalizeDigits(string $input): string
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $cleaned = str_replace($persian, $english, $input);
        // حذف هرگونه فاصله، خط تیره، نیم‌فاصله و کاراکترهای کنترلی
        $cleaned = preg_replace('/[\s\-\x{200C}\x{200D}_]+/u', '', $cleaned);
        return strtoupper(trim($cleaned));
    }

    /**
     * تولید کد فعال‌سازی ۶ رقمی عددی بدون صفر اول جهت تایپ سریع با کیبورد عددی گوشی و خوانایی روی تلویزیون
     */
    public static function makeActivationCode(int $length = 6): string
    {
        for ($attempt = 0; $attempt < 15; $attempt++) {
            if ($length === 6) {
                $code = (string) random_int(100000, 999999);
            } else {
                $code = (string) random_int(1, 9);
                for ($i = 1; $i < $length; $i++) {
                    $code .= (string) random_int(0, 9);
                }
            }

            $taken = false;
            try {
                $taken = DB::table('tv_sessions')
                    ->where('activation_code', $code)
                    ->where('expires_at', '>', now())
                    ->exists();
            } catch (\Throwable $e) {
                $taken = false;
            }

            if (!$taken && !Cache::has('tv_session_' . $code)) {
                return $code;
            }
        }
        throw new \RuntimeException('activation code generation exhausted');
    }

    /**
     * ثبت سشن موقت تلویزیون در سرور با ذخیره دوگانه در دیتابیس و کش (اعتبار ۲ ساعت)
     */
    public function registerSession(Request $request)
    {
        $rawSessionCode = trim((string) $request->input('session_code', ''));
        $sessionCode = preg_match('/^[a-zA-Z0-9_\-]{6,64}$/', $rawSessionCode)
            ? $rawSessionCode
            : ('sess-' . Str::random(16));

        $rawCode = (string) $request->input('activation_code', '');
        $activationCode = self::normalizeDigits($rawCode);

        // پاکسازی خودکار سشن‌های قدیمی‌تر از ۲۴ ساعت جهت جلوگیری از انباشت رکوردها
        try {
            DB::table('tv_sessions')->where('expires_at', '<', now()->subDay())->delete();
        } catch (\Throwable $e) {}

        // اگر کدی ارسال نشده یا کمتر از ۶ کاراکتر است (مانند صفحه وب /tv)، کد عددی ۶ رقمی در سرور صادر می‌شود
        if (empty($activationCode) || strlen($activationCode) < 6) {
            $activationCode = self::makeActivationCode();
        }

        $expiresAt = now()->addHours(2);

        // ۱. ذخیره دائمی و تضمین‌شده در جدول دیتابیس tv_sessions
        try {
            DB::table('tv_sessions')->updateOrInsert(
                ['session_code' => $sessionCode],
                [
                    'activation_code' => $activationCode,
                    'is_paired'       => false,
                    'paired_user_id'  => null,
                    'paired_username' => null,
                    'paired_token'    => null,
                    'expires_at'      => $expiresAt,
                    'updated_at'      => now(),
                    'created_at'      => now(),
                ]
            );
        } catch (\Throwable $e) {
            \Log::warning('registerSession DB save error: ' . $e->getMessage());
        }

        // ۲. ذخیره پشتیبان در لایه کش به مدت ۲ ساعت (۷۲۰۰ ثانیه)
        Cache::put('tv_session_' . $activationCode, $sessionCode, 7200);
        Cache::put('tv_code_for_' . $sessionCode, $activationCode, 7200);

        return $this->noCacheJson([
            'success'               => true,
            'activation_code'       => $activationCode,
            'session_code'          => $sessionCode,
            'poll_interval_seconds' => 3,
            'expires_in_seconds'    => 7200,
        ]);
    }

    /**
     * جفت‌سازی دستی تلویزیون با کد ۶ رقمی (عددی یا کد حروفی نسخه‌های پیشین اپ) در پنل مدیریت
     */
    public function pairWithCode(Request $request)
    {
        $rawCode = (string) $request->input('activation_code', '');
        $activationCode = self::normalizeDigits($rawCode);

        if (empty($activationCode) || strlen($activationCode) < 6) {
            return response()->json(['success' => false, 'message' => 'کد ۶ رقمی نمایش داده‌شده روی تلویزیون را وارد کنید.'], 400);
        }

        $sessionCode = null;

        // ۱. اولویت اول: جستجو در جدول پایدار دیتابیس tv_sessions بر مبنای activation_code
        try {
            $dbSession = DB::table('tv_sessions')
                ->where('activation_code', $activationCode)
                ->where('expires_at', '>', now())
                ->latest('id')
                ->first();

            if ($dbSession) {
                $sessionCode = $dbSession->session_code;
            }
        } catch (\Throwable $e) {
            \Log::warning('pairWithCode DB query error: ' . $e->getMessage());
        }

        // ۲. اولویت دوم: جستجو در Cache لاراول
        if (!$sessionCode) {
            $sessionCode = Cache::get('tv_session_' . $activationCode);
        }

        // ۳. اولویت سوم: تطبیق با پیشوند session_code در صورتی که بخشی از سشن وارد شده باشد
        if (!$sessionCode) {
            try {
                $dbSessionByCode = DB::table('tv_sessions')
                    ->where('session_code', 'like', '%' . $activationCode . '%')
                    ->where('expires_at', '>', now())
                    ->latest('id')
                    ->first();
                if ($dbSessionByCode) {
                    $sessionCode = $dbSessionByCode->session_code;
                }
            } catch (\Throwable $e) {}
        }

        // ۴. اگر سشن پیدا نشد، بررسی انقضا برای پیام خطای شفاف
        if (!$sessionCode) {
            try {
                $expiredCheck = DB::table('tv_sessions')
                    ->where('activation_code', $activationCode)
                    ->where('expires_at', '<=', now())
                    ->first();

                if ($expiredCheck) {
                    return response()->json([
                        'success' => false,
                        'message' => 'اعتبار این کد به پایان رسیده است. لطفاً در صفحه تلویزیون دکمه «دریافت کد جدید» را بزنید یا صفحه را رفرش کنید.'
                    ], 404);
                }
            } catch (\Throwable $e) {}

            return response()->json([
                'success' => false,
                'message' => 'کد واردشده یافت نشد. لطفاً کد ۶ رقمی روی صفحه تلویزیون را بررسی کنید.'
            ], 404);
        }

        $user = auth()->user();

        // اطمینان از وجود display_token برای سازگاری مرورگر
        if (empty($user->display_token)) {
            $user->display_token = Str::random(32);
            $user->save();
        }

        $device = $this->attachDevice($user, $sessionCode, $activationCode);
        $revokedCount = (int) ($device->getAttribute('revoked_older_count') ?? 0);
        $maxDevices = (int) config('tv.max_active_devices', 2);
        $msg = 'تلویزیون با موفقیت متصل شد و هم‌اکنون تابلوی اختصاصی شما را نمایش می‌دهد.';
        if ($revokedCount > 0) {
            $msg .= " (با توجه به سقف {$maxDevices} نمایشگر، اتصال قدیمی‌ترین نمایشگر لغو شد.)";
        }

        return response()->json([
            'success' => true,
            'message' => $msg,
        ]);
    }

    /**
     * ارسال کد فعال‌سازی یا لینک جفت‌سازی از طریق پیامک به موبایل طلافروش
     */
    public function sendMagicSms(Request $request, \App\Services\SmsService $smsService)
    {
        $phone = \App\Services\SmsService::normalizeMobile((string) $request->input('phone', ''));
        if (!preg_match('/^09[0-9]{9}$/', $phone)) {
            return response()->json(['success' => false, 'message' => 'شماره موبایل نامعتبر است. فرمت صحیح: ۰۹xxxxxxxxx'], 422);
        }

        $rawCode = (string) $request->input('activation_code', '');
        $activationCode = self::normalizeDigits($rawCode);

        $exists = false;
        try {
            $exists = DB::table('tv_sessions')
                ->where('activation_code', $activationCode)
                ->where('expires_at', '>', now())
                ->exists();
        } catch (\Throwable $e) {}

        if (!$exists && !Cache::has('tv_session_' . $activationCode)) {
            return response()->json(['success' => false, 'message' => 'کد فعال‌سازی تلویزیون نامعتبر یا منقضی شده است. لطفا صفحه تلویزیون را رفرش کنید.'], 404);
        }

        $result = $smsService->sendOtp($phone, $activationCode);
        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'کد فعال‌سازی ۶ رقمی به شماره ' . $phone . ' پیامک شد.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'] ?? 'خطا در ارسال پیامک'
        ], 500);
    }

    /**
     * مسیر اتصال سریع و جادویی از طریق لینک کوتاه پیامک شده /p/{code}
     */
    public function pairMagicShortLink(Request $request, $code)
    {
        $cleanCode = self::normalizeDigits((string) $code);
        $sessionCode = null;

        try {
            $dbSession = DB::table('tv_sessions')
                ->where('activation_code', $cleanCode)
                ->where('expires_at', '>', now())
                ->latest('id')
                ->first();

            if ($dbSession) {
                $sessionCode = $dbSession->session_code;
            }
        } catch (\Throwable $e) {}

        if (!$sessionCode) {
            $sessionCode = Cache::get('tv_session_' . $cleanCode);
        }

        if (!$sessionCode) {
            return response("<!DOCTYPE html><html lang='fa' dir='rtl'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>انقضای کد اتصال تلویزیون | طلالایو</title><style>body{font-family:Vazirmatn,Tahoma,sans-serif;background:#09090b;color:#f5f5f4;min-height:100vh;margin:0;padding:24px;display:flex;align-items:center;justify-content:center}.card{max-width:440px;width:100%;background:#18181b;border:1px solid rgba(245,158,11,.35);border-radius:24px;padding:36px 28px;text-align:center;box-shadow:0 24px 48px rgba(0,0,0,.45)}h2{color:#fbbf24;margin:0 0 12px;font-size:20px;font-weight:800}p{color:#d6d3d1;font-size:14px;line-height:1.8;margin:0 0 24px}.actions{display:flex;flex-direction:column;gap:10px}.btn-primary{display:block;background:#f59e0b;color:#09090b;text-decoration:none;padding:13px 20px;border-radius:14px;font-weight:800;font-size:14px}.btn-secondary{display:block;background:#27272a;color:#e7e5e4;text-decoration:none;padding:12px 20px;border-radius:14px;font-weight:700;font-size:13px;border:1px solid #3f3f46}</style></head><body><div class='card'><h2>کد اتصال منقضی شده است</h2><p>مهلت این کد به پایان رسیده است. اگر پای تلویزیون هستید صفحه تلویزیون را یک بار رفرش کنید؛ یا از طریق گوشی وارد بخش تلویزیون‌های من شوید و کد جدید روی تلویزیون را ثبت نمایید.</p><div class='actions'><a href='/admin/devices' class='btn-primary'>ورود به پنل موبایل و ثبت کد جدید</a><a href='/tv' class='btn-secondary'>باز کردن صفحه دریافت کد تلویزیون</a></div></div></body></html>", 404);
        }

        if (auth()->check()) {
            $user = auth()->user();

            if (empty($user->display_token)) {
                $user->display_token = Str::random(32);
                $user->save();
            }

            $device = $this->attachDevice($user, $sessionCode, $cleanCode);
            $revokedCount = (int) ($device->getAttribute('revoked_older_count') ?? 0);
            $maxDevices = (int) config('tv.max_active_devices', 2);
            $msg = 'تلویزیون مغازه با موفقیت به تابلوی گالری شما متصل شد!';
            if ($revokedCount > 0) {
                $msg .= " (با توجه به سقف {$maxDevices} نمایشگر، اتصال قدیمی‌ترین نمایشگر لغو شد.)";
            }

            return redirect()->route('admin.dashboard')->with('success_pair', $msg);
        }

        // اگر کاربر هنوز لاگین نکرده باشد، کد را در سشن نگه می‌داریم و به صفحه لاگین می‌فرستیم
        session(['pending_pair_code' => $cleanCode]);
        return redirect()->route('admin.login')->with('info', 'جهت اتصال این تلویزیون به تابلوی اختصاصی، لطفاً ابتدا وارد حساب کاربری خود شوید.');
    }

    /**
     * بررسی زنده بودن دستگاه، وضعیت ابطال، دریافت تنظیمات از راه دور و بررسی به‌روزرسانی
     */
    public function heartbeat(Request $request)
    {
        $rawToken = $request->input('device_token');
        $token = is_string($rawToken) ? $rawToken : '';
        if ($token === '') {
            return response()->json(['revoked' => true, 'message' => 'device_token is required'], 400);
        }

        $device = \App\Models\TvDevice::where('device_token', $token)->first();
        if (!$device || !is_null($device->revoked_at)) {
            return response()->json(['revoked' => true]);
        }

        $clip = static function ($value, int $max): ?string {
            if ($value === null || !is_scalar($value)) {
                return null;
            }
            $str = trim((string) $value);
            return $str === '' ? null : mb_substr($str, 0, $max, 'UTF-8');
        };

        // بروزرسانی مشخصات فنی و آخرین زمان ضربان دستگاه با کنترل طول برای جلوگیری از خطای 22001
        $device->update([
            'last_seen_at'    => now(),
            'app_version'     => $clip($request->input('app_version') ?? $request->input('app_version_code'), 20),
            'android_release' => $clip($request->input('android_release'), 20),
            'webview_version' => $clip($request->input('webview_version'), 255),
            'render_mode'     => $clip($request->input('render_mode'), 32),
            'fallback_reason' => $clip($request->input('fallback_reason'), 64),
        ]);

        $user = \App\Models\User::find($device->user_id);
        $isUnapproved = $user && !$user->is_approved && !$user->is_super_admin;
        $isExpired = $user && $user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin;
        $expiryJalali = ($isExpired && $user->expires_at) ? \App\Models\User::toJalali($user->expires_at, false) : null;
        $statusMessage = null;
        if ($isUnapproved) {
            $statusMessage = 'حساب کاربری این گالری در انتظار تایید مدیریت است.';
        } elseif ($isExpired) {
            $statusMessage = 'اعتبار اشتراک تابلوی این گالری به پایان رسیده است'
                . ($expiryJalali ? " (تاریخ انقضا: {$expiryJalali})" : '')
                . '. لطفاً از پنل مدیریت تمدید نمایید.';
        }

        $baseUrl = rtrim(config('app.url', url('/')), '/');
        $boardUrl = $baseUrl . '/' . $device->username . '?tv=1&key=' . urlencode($device->device_token);
        $tvConfig = config('tv', []);

        return response()->json([
            'revoked'                    => false,
            'expired'                    => (bool) $isExpired,
            'unapproved'                 => (bool) $isUnapproved,
            'status_message'             => $statusMessage,
            'expires_at'                 => $user?->expires_at?->toIso8601String(),
            'renew_url'                  => $baseUrl . '/admin/subscription',
            'username'                   => $device->username,
            'board_url'                  => $boardUrl,
            'base_urls'                  => $tvConfig['base_urls'] ?? [$baseUrl],
            'latest_version_code'        => (int) ($tvConfig['latest_version_code'] ?? 12),
            'min_version_code'           => (int) ($tvConfig['min_version_code'] ?? 2),
            'apk_url'                    => $tvConfig['apk_url'] ?? ($baseUrl . '/downloads/talalive-tv.apk'),
            'heartbeat_interval_seconds' => (int) ($tvConfig['heartbeat_interval_seconds'] ?? 30),
            'render_mode'                => $tvConfig['render_mode'] ?? 'web',
        ]);
    }

    private function renderTvAccountNoticeHtml(string $title, string $description, string $ctaUrl, string $ctaLabel, string $accentHex): string
    {
        $safeTitle = e($title);
        $safeDesc = e($description);
        $safeUrl = e($ctaUrl);
        $safeCta = e($ctaLabel);
        $safeAccent = e($accentHex);

        return "<!DOCTYPE html><html lang='fa' dir='rtl'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width, initial-scale=1.0'><title>{$safeTitle} | طلالایو</title><style>"
            . "body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;box-sizing:border-box;background:#020617;color:#f8fafc;font-family:Vazirmatn,Tahoma,sans-serif;}"
            . ".card{max-width:640px;width:100%;background:#0f172a;border:2px solid {$safeAccent};border-radius:28px;padding:40px 32px;text-align:center;box-shadow:0 24px 60px rgba(0,0,0,0.6);}"
            . ".badge{display:inline-block;padding:6px 16px;border-radius:999px;background:rgba(245,158,11,0.16);color:#fbbf24;font-size:13px;font-weight:800;margin-bottom:18px;border:1px solid rgba(245,158,11,0.4);}"
            . "h1{margin:0 0 14px;font-size:28px;font-weight:900;color:#ffffff;}"
            . "p{margin:0 0 26px;font-size:16px;line-height:1.9;color:#cbd5e1;}"
            . ".actions{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;}"
            . "a.btn,button.btn{display:inline-block;padding:12px 24px;border-radius:14px;font-family:inherit;font-size:14px;font-weight:800;text-decoration:none;cursor:pointer;border:none;}"
            . "a.btn{background:#f59e0b;color:#020617;direction:ltr;}"
            . "button.btn{background:#1e293b;color:#f8fafc;border:1px solid #475569;}"
            . ".note{margin-top:20px;font-size:12px;color:#94a3b8;}"
            . "</style></head><body><main class='card'>"
            . "<div class='badge'>طلالایو TV</div>"
            . "<h1>{$safeTitle}</h1>"
            . "<p>{$safeDesc}</p>"
            . "<div class='actions'>"
            . "<a class='btn' href='{$safeUrl}'>{$safeCta}</a>"
            . "<button class='btn' type='button' onclick='location.reload()'>بررسی مجدد وضعیت</button>"
            . "</div>"
            . "<div class='note'>این صفحه هر ۶۰ ثانیه به‌صورت خودکار وضعیت اشتراک را بررسی می‌کند.</div>"
            . "</main><script>setTimeout(function(){location.reload();},60000);</script></body></html>";
    }

    /**
     * استعلام مشخصات آخرین نسخه برنامه تلویزیون برای بروزرسانی آنلاین (OTA)
     */
    public function tvVersion(Request $request)
    {
        $tvConfig = config('tv', []);
        $baseUrl = rtrim(config('app.url', url('/')), '/');

        // خواندن مانیفست رسمی talalive-tv.json به عنوان منبع واحد حقیقت (Single Source of Truth)
        $manifestPaths = [
            public_path('downloads/talalive-tv.json'),
            base_path('public_html/downloads/talalive-tv.json'),
        ];
        $manifest = null;
        foreach ($manifestPaths as $path) {
            if (file_exists($path)) {
                $decoded = json_decode((string) file_get_contents($path), true);
                if (is_array($decoded) && !empty($decoded['version_code'])) {
                    $manifest = $decoded;
                    break;
                }
            }
        }

        $versionCode = $manifest['version_code'] ?? ($tvConfig['latest_version_code'] ?? 12);
        $versionName = $manifest['version_name'] ?? ($tvConfig['latest_version'] ?? '1.2.0');
        $fileSize = $manifest['size_formatted'] ?? ($tvConfig['file_size'] ?? '47.3 MB');
        $downloadUrl = $manifest['download_url'] ?? ($tvConfig['apk_url'] ?? ($baseUrl . '/downloads/talalive-tv.apk'));
        $minVersionCode = $manifest['min_version_code'] ?? ($tvConfig['min_version_code'] ?? 2);
        $releasedAt = $manifest['released_at'] ?? now()->toDateString();
        $sha256 = $manifest['sha256'] ?? '';

        return response()->json([
            'success'            => true,
            'version'            => (string) $versionName,
            'version_code'       => (int) $versionCode,
            'min_version_code'   => (int) $minVersionCode,
            'download_url'       => (string) $downloadUrl,
            'file_size'          => (string) $fileSize,
            'sha256'             => (string) $sha256,
            'mandatory'          => false,
            'title'              => 'نسخه جدید طلالایو TV آماده نصب است',
            'changelog'          => "• نمایش دقیق پایان اعتبار اشتراک (۴۰۲) و بازگشت خودکار تابلو پس از تمدید\n• رفع مشکل بررسی آپدیت آنلاین (حذف دامنه نامعتبر fallback) و تایید SHA-256 فایل نصبی\n• بررسی مجوز نصب در اندروید ۸ به بالا و افزودن اجرای خودکار پس از روشن شدن تلویزیون\n• اصلاح کلیدهای ریموت کنترل، آیکون واقعی آب‌وهوا، تنظیمات نمایش ویترین و گواهی SSL اندروید ۷.۰",
            'released_at'        => (string) $releasedAt,
        ])->withHeaders([
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'        => 'no-cache',
            'Expires'       => '0',
        ]);
    }

    /**
     * نمایش صفحه تایید اتصال تلویزیون با لینک یکبار مصرف /t/{code} (بدون سوزاندن کد در GET)
     */
    public function showConnectLink(Request $request, string $code)
    {
        $noStoreHeaders = [
            'X-Robots-Tag'  => 'noindex, nofollow',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'        => 'no-cache',
        ];

        $normalizedCode = \App\Models\TvConnectLink::normalizeCode($code);
        $link = \App\Models\TvConnectLink::findByCode($code);

        if (!$link || !$link->user) {
            return response()->view('display.connect-confirm', ['state' => 'invalid'], 404)->withHeaders($noStoreHeaders);
        }

        if ($link->used_at !== null) {
            return response()->view('display.connect-confirm', ['state' => 'used'], 410)->withHeaders($noStoreHeaders);
        }

        if (!$link->expires_at || $link->expires_at->isPast()) {
            return response()->view('display.connect-confirm', ['state' => 'expired'], 410)->withHeaders($noStoreHeaders);
        }

        $user = $link->user;
        if (!$user->is_approved && !$user->is_super_admin) {
            return response()->view('display.connect-confirm', ['state' => 'unapproved'], 403)->withHeaders($noStoreHeaders);
        }

        if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin) {
            return response()->view('display.connect-confirm', ['state' => 'subscription_expired'], 402)->withHeaders($noStoreHeaders);
        }

        $setting = DisplaySetting::where('user_id', $user->id)->first();
        $shopName = $setting && !empty($setting->shop_name) ? $setting->shop_name : $user->name;

        return response()->view('display.connect-confirm', [
            'state'         => 'ready',
            'code'          => $normalizedCode,
            'shopName'      => $shopName,
            'cityName'      => $user->city_name ?? '',
            'expiresJalali' => \App\Models\User::toJalali($link->expires_at),
            'maxDevices'    => (int) config('tv.max_active_devices', 2),
        ], 200)->withHeaders($noStoreHeaders);
    }

    /**
     * تایید نهایی کاربر روی تلویزیون، مصرف اتمیک لینک یکبار مصرف و اتصال دستگاه
     */
    public function confirmConnectLink(Request $request, string $code)
    {
        $noStoreHeaders = [
            'X-Robots-Tag'  => 'noindex, nofollow',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma'        => 'no-cache',
        ];

        $normalizedCode = \App\Models\TvConnectLink::normalizeCode($code);
        if (!preg_match('/^\d{6}$/', $normalizedCode)) {
            return response()->view('display.connect-confirm', ['state' => 'invalid'], 404)->withHeaders($noStoreHeaders);
        }

        $hash = \App\Models\TvConnectLink::hashCode($normalizedCode);
        $ua = (string) $request->userAgent();

        $outcome = DB::transaction(function () use ($hash, $request, $ua) {
            $link = \App\Models\TvConnectLink::where('code_hash', $hash)->lockForUpdate()->first();
            if (!$link) {
                return ['state' => 'invalid', 'status' => 404];
            }
            if ($link->used_at !== null) {
                return ['state' => 'used', 'status' => 410];
            }
            if (!$link->expires_at || $link->expires_at->isPast()) {
                return ['state' => 'expired', 'status' => 410];
            }

            $user = \App\Models\User::where('id', $link->user_id)->lockForUpdate()->first();
            if (!$user) {
                return ['state' => 'invalid', 'status' => 404];
            }
            if (!$user->is_approved && !$user->is_super_admin) {
                return ['state' => 'unapproved', 'status' => 403];
            }
            if ($user->expires_at && $user->expires_at->isPast() && !$user->is_super_admin) {
                return ['state' => 'subscription_expired', 'status' => 402];
            }

            if (empty($user->display_token)) {
                $user->display_token = Str::random(32);
                $user->save();
            }

            $device = \App\Models\TvDevice::create([
                'device_token'    => bin2hex(random_bytes(24)),
                'user_id'         => $user->id,
                'username'        => $user->username,
                'label'           => 'تلویزیون متصل با لینک پیامکی',
                'render_mode'     => 'web',
                'app_version'     => 'sms-link',
                'webview_version' => mb_substr($ua, 0, 255, 'UTF-8'),
                'last_seen_at'    => now(),
            ]);

            \App\Models\TvDevice::enforceDeviceLimit((int) $user->id);

            $link->update([
                'used_at'         => now(),
                'used_device_id'  => $device->id,
                'used_ip'         => $request->ip(),
                'used_user_agent' => mb_substr($ua, 0, 255, 'UTF-8'),
            ]);

            try {
                \App\Models\AuditLog::create([
                    'id'          => 'tvl-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                    'actor'       => $user->name,
                    'action'      => 'tv_connected_via_sms_link',
                    'entity_type' => 'tv_device',
                    'entity_id'   => (string) $device->id,
                    'payload'     => [
                        'link_id' => $link->id,
                        'source'  => $link->source,
                        'ip'      => $request->ip(),
                    ],
                    'created_at'  => now(),
                ]);
            } catch (\Throwable $e) {
                // عدم توقف اتصال به دلیل خطای لاگ
            }

            return [
                'state'  => 'connected',
                'user'   => $user,
                'device' => $device,
            ];
        });

        if ($outcome['state'] !== 'connected') {
            return response()->view('display.connect-confirm', [
                'state' => $outcome['state'],
            ], $outcome['status'])->withHeaders($noStoreHeaders);
        }

        $user = $outcome['user'];
        $device = $outcome['device'];
        $cookie = cookie(
            'display_token',
            $device->device_token,
            60 * 24 * 365,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax'
        );

        return redirect()
            ->route('display.live', ['username' => $user->username, 'tv' => 1])
            ->withCookie($cookie)
            ->withHeaders($noStoreHeaders);
    }
}

