<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DisplaySettingController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\PublicDisplayController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SourceController;
use App\Http\Controllers\Admin\FormulaController;
use App\Http\Controllers\Admin\DisplayItemController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\TvDeviceController;
use App\Http\Controllers\Admin\ApiAccessController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\AnalyticsCollectController;

// ریشه سایت → صفحه اصلی و لندینگ‌پیج تجاری طلالایو (یا ریدایرکت به داشبورد در صورت لاگین)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }
    return resolve(App\Http\Controllers\PublicPageController::class)->home();
})->name('home');

// مسیر اختصاصی جفت‌سازی و اتصال تلویزیون هوشمند داخل مغازه (noindex جهت تمرکز کرال بودجه)
Route::get('/tv', [PublicDisplayController::class, 'showPairingScreen'])->middleware('noindex')->name('display.tv');

// مسیر لینک کوتاه جادویی اتصال تلویزیون با کد ۶ رقمی
Route::get('/p/{code}', [PublicDisplayController::class, 'pairMagicShortLink'])->middleware('noindex')->name('pair.magic');

// لینک یکبار مصرف کوتاه اتصال تلویزیون (تایید با دکمه روی تلویزیون پیش از باز شدن تابلو)
Route::get('/t/{code}', [PublicDisplayController::class, 'showConnectLink'])->middleware(['noindex', 'throttle:20,1'])->where('code', '[^/]{1,32}')->name('tv.connect.show');
Route::post('/t/{code}/confirm', [PublicDisplayController::class, 'confirmConnectLink'])->middleware(['noindex', 'throttle:15,1'])->where('code', '[^/]{1,32}')->name('tv.connect.confirm');

// آمارگیر داخلی سبک و حریم‌خصوصی‌محور (بدون واکشی بازار و با محافظت rate-limit)
Route::prefix('_t')->withoutMiddleware([\App\Http\Middleware\FetchMarketDataMiddleware::class])->group(function () {
    Route::post('/hit', [AnalyticsCollectController::class, 'hit'])->middleware('throttle:120,1')->name('analytics.hit');
    Route::post('/ping', [AnalyticsCollectController::class, 'ping'])->middleware('throttle:180,1')->name('analytics.ping');
    Route::post('/event', [AnalyticsCollectController::class, 'event'])->middleware('throttle:120,1')->name('analytics.event');
});

// بازگشت از درگاه پرداخت شاپرک (عمومی با noindex)
Route::match(['get', 'post'], '/payment/callback/{gateway}', [SubscriptionController::class, 'callback'])->middleware('noindex')->name('admin.subscription.callback');

// احراز هویت و پنل مدیریت (با هدر امنیتی noindex)
Route::prefix('admin')->name('admin.')->middleware('noindex')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/login/send-otp', [AuthController::class, 'sendLoginOtp'])->name('login.send-otp')->middleware('throttle:5,1');
    Route::post('/login/otp', [AuthController::class, 'loginWithOtp'])->name('login.otp')->middleware('throttle:5,1');
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // ثبت نام طلافروشی جدید
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register/send-otp', [AuthController::class, 'sendRegisterOtp'])->name('register.send-otp')->middleware('throttle:5,1');
    Route::post('/register/verify-otp', [AuthController::class, 'verifyRegisterOtp'])->name('register.verify-otp')->middleware('throttle:10,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
});
Route::redirect('/login', '/admin/login');
Route::redirect('/admin', '/admin/login');

// پنل مدیریت محافظت شده
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // داشبورد
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/pair-code', [PublicDisplayController::class, 'pairWithCode'])->middleware('throttle:20,1')->name('pair-code');

    // اجرای امن مایگریشن‌ها از طریق مرورگر (مخصوص سوپرادمین)
    Route::get('/run-migrations', function () {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'دسترسی غیرمجاز');
        }
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            $output = \Illuminate\Support\Facades\Artisan::output();
            return response("<div style='font-family: Tahoma, sans-serif; direction: rtl; padding: 30px; background: #0f172a; color: #38bdf8; border-radius: 20px; margin: 40px auto; max-width: 700px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3);'>
                <h3 style='color: #34d399; margin-top: 0;'>✅ عملیات پایگاه داده با موفقیت انجام شد:</h3>
                <pre style='background: #1e293b; color: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #334155; overflow-x: auto; font-family: monospace; font-size: 14px; text-align: left;' dir='ltr'>" . e($output ?: "Nothing to migrate. (دیتابیس بروز است)") . "</pre>
                <br>
                <a href='" . route('admin.dashboard') . "' style='color: #fbbf24; text-decoration: none; font-weight: bold; font-size: 15px;'>← بازگشت به داشبورد مدیریت</a>
            </div>");
        } catch (\Exception $e) {
            return response("<div style='font-family: Tahoma, sans-serif; direction: rtl; padding: 30px; background: #0f172a; color: #f87171; border-radius: 20px; margin: 40px auto; max-width: 700px;'>
                <h3 style='color: #f87171; margin-top: 0;'>❌ خطا در اجرای مایگریشن دیتابیس:</h3>
                <pre style='background: #1e293b; color: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #334155; overflow-x: auto; font-family: monospace; font-size: 14px; text-align: left;' dir='ltr'>" . e($e->getMessage()) . "</pre>
            </div>", 500);
        }
    })->name('run-migrations');

    // پاک کردن کش‌های سیستم از طریق مرورگر (مخصوص سوپرادمین)
    Route::get('/clear-cache', function () {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'دسترسی غیرمجاز');
        }
        try {
            cache()->forget('ippanel_credit_mine');
            \Illuminate\Support\Facades\Artisan::call('cache:clear');
            \Illuminate\Support\Facades\Artisan::call('config:clear');
            \Illuminate\Support\Facades\Artisan::call('route:clear');
            \Illuminate\Support\Facades\Artisan::call('view:clear');
            return response("<div style='font-family: Tahoma, sans-serif; direction: rtl; padding: 30px; background: #0f172a; color: #38bdf8; border-radius: 20px; margin: 40px auto; max-width: 700px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3);'>
                <h3 style='color: #34d399; margin-top: 0;'>✅ تمامی کش‌های سیستم با موفقیت پاک شدند:</h3>
                <ul style='color: #f8fafc; font-size: 14px; line-height: 1.8;'>
                    <li>کش عمومی برنامه (Cache) پاک شد.</li>
                    <li>کش اعتبار درگاه پیامک IPPanel Edge بازنشانی شد.</li>
                    <li>تنظیمات پیکربندی (Config) پاک شد.</li>
                    <li>مسیرها و روت‌های کش شده (Routes) پاک شد.</li>
                    <li>تمپلیت‌های کامپایل شده (Views) پاک شد.</li>
                </ul>
                <br>
                <a href='" . route('admin.dashboard') . "' style='color: #fbbf24; text-decoration: none; font-weight: bold; font-size: 15px;'>← بازگشت به داشبورد مدیریت</a>
            </div>");
        } catch (\Exception $e) {
            return response("<div style='font-family: Tahoma, sans-serif; direction: rtl; padding: 30px; background: #0f172a; color: #f87171; border-radius: 20px; margin: 40px auto; max-width: 700px;'>
                <h3 style='color: #f87171; margin-top: 0;'>❌ خطا در پاکسازی کش:</h3>
                <pre style='background: #1e293b; color: #f8fafc; padding: 20px; border-radius: 12px; border: 1px solid #334155; overflow-x: auto; font-family: monospace; font-size: 14px; text-align: left;' dir='ltr'>" . e($e->getMessage()) . "</pre>
            </div>", 500);
        }
    })->name('clear-cache');

    // بررسی وضعیت درگاه پیامک، خطوط فعال و تست ارسال (مخصوص سوپرادمین)
    Route::get('/sms-status', function (\App\Services\SmsService $smsService) {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'دسترسی غیرمجاز');
        }
        $diag = $smsService->getDiagnostics();
        $testResult = null;
        if (request()->has('test')) {
            $testMobile = request('test') ?: '09001114025';
            $testChannel = request('channel') === 'call' ? 'call' : 'sms';
            $testResult = $smsService->sendOtp($testMobile, (string) random_int(10000, 99999), $testChannel);
        }
        return view('admin.sms-status', compact('diag', 'testResult'));
    })->name('sms-status');

    // مدیریت کاربران (سوپر ادمین)
    Route::middleware(['super_admin'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/export-phones', [UserController::class, 'exportPhones'])->name('users.export-phones');
        Route::post('/users/{id}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::post('/users/{id}/extend', [UserController::class, 'extend'])->name('users.extend');
        Route::post('/users/{id}/subscription', [UserController::class, 'updateSubscription'])->name('users.subscription');
        Route::post('/users/{id}/change-password', [UserController::class, 'changePassword'])->name('users.password');
        Route::post('/users/{id}/impersonate', [UserController::class, 'impersonate'])->name('users.impersonate');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

        // مدیریت مالی و تراکنش‌ها (سوپر ادمین)
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('/transactions/manual', [TransactionController::class, 'storeManual'])->name('transactions.manual');
        Route::post('/transactions/{payment}/approve', [TransactionController::class, 'approvePayment'])->name('transactions.approve');
        Route::post('/transactions/{payment}/reject', [TransactionController::class, 'rejectPayment'])->name('transactions.reject');
        Route::post('/transactions/{payment}/inquiry', [TransactionController::class, 'inquiryPayment'])->name('transactions.inquiry');
        Route::post('/transactions/coupons', [TransactionController::class, 'storeCoupon'])->name('transactions.coupons.store');
        Route::post('/transactions/coupons/{coupon}/toggle', [TransactionController::class, 'toggleCoupon'])->name('transactions.coupons.toggle');
        Route::post('/transactions/special-offer', [TransactionController::class, 'updateSpecialOffer'])->name('transactions.special-offer');

        // تنظیمات اطلاع‌رسانی ثبت‌نام از طریق ربات بله و تلگرام (سوپر ادمین)
        Route::get('/notifications', [\App\Http\Controllers\Admin\NotificationSettingController::class, 'index'])->name('notifications');
        Route::put('/notifications', [\App\Http\Controllers\Admin\NotificationSettingController::class, 'update'])->name('notifications.update');
        Route::post('/notifications/detect-chat-id', [\App\Http\Controllers\Admin\NotificationSettingController::class, 'detectChatId'])->name('notifications.detect-chat-id');
        Route::post('/notifications/test', [\App\Http\Controllers\Admin\NotificationSettingController::class, 'test'])->name('notifications.test');

        // مدیریت کاربران و کلیدهای وب‌سرویس API (سوپر ادمین)
        Route::get('/api-manage', [ApiAccessController::class, 'adminIndex'])->name('api.admin');
        Route::post('/api-manage/grant', [ApiAccessController::class, 'adminGrant'])->name('api.admin.grant');
        Route::post('/api-manage/keys/{apiKey}/toggle', [ApiAccessController::class, 'adminToggleKey'])->name('api.admin.toggle');

        // آمار و تحلیل بازدید سایت و تنظیمات Microsoft Clarity (سوپر ادمین)
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
        Route::post('/analytics/settings', [AnalyticsController::class, 'updateSettings'])->name('analytics.settings');
        Route::post('/analytics/prune', [AnalyticsController::class, 'pruneNow'])->name('analytics.prune');
    });

    // خروج از حساب کاربری طلافروش و بازگشت به سوپرادمین
    Route::match(['get', 'post'], '/leave-impersonate', [UserController::class, 'leaveImpersonate'])->name('impersonate.leave');

    // خرید و مدیریت اشتراک
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('/subscription/review', [SubscriptionController::class, 'review'])->name('subscription.review');
    Route::post('/subscription/apply-coupon', [SubscriptionController::class, 'applyCoupon'])->middleware('throttle:30,1')->name('subscription.apply-coupon');
    Route::post('/subscription/submit-receipt', [SubscriptionController::class, 'submitReceipt'])->middleware('throttle:10,1')->name('subscription.submit-receipt');
    Route::post('/subscription/checkout', [SubscriptionController::class, 'checkout'])->middleware('throttle:10,1')->name('subscription.checkout');
    Route::get('/subscription/invoice/{payment}', [SubscriptionController::class, 'invoice'])->name('subscription.invoice');
    Route::get('/subscription/receipt/{payment}', [SubscriptionController::class, 'receipt'])->name('subscription.receipt');

    // وب‌سرویس (API) و کلید دسترسی اختصاصی کاربران
    Route::get('/api', [ApiAccessController::class, 'index'])->name('api.index');
    Route::post('/api/keys', [ApiAccessController::class, 'storeKey'])->middleware('throttle:15,1')->name('api.keys.store');
    Route::put('/api/keys/{apiKey}', [ApiAccessController::class, 'updateKey'])->name('api.keys.update');
    Route::post('/api/keys/{apiKey}/regenerate', [ApiAccessController::class, 'regenerateKey'])->middleware('throttle:10,1')->name('api.keys.regenerate');
    Route::delete('/api/keys/{apiKey}', [ApiAccessController::class, 'revokeKey'])->name('api.keys.revoke');
    Route::post('/api/test', [ApiAccessController::class, 'testEndpoint'])->middleware('throttle:20,1')->name('api.test');

    // درخواست تماس و نصب رایگان تلویزیون توسط کارشناس
    Route::post('/request-setup-call', [DashboardController::class, 'requestSetupCall'])->name('request-setup-call');
    // ثبت تایید دستی راه‌اندازی تلویزیون با آدرس مستقیم تابلو (باز شدن میز کار داشبورد)
    Route::post('/confirm-direct-tv', [DashboardController::class, 'confirmDirectTv'])->name('confirm-direct-tv');

    // محصولات (ویترین)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::post('/products/reorder', [ProductController::class, 'reorder'])->name('products.reorder');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/images', [ProductController::class, 'addImageUrl'])->name('products.addImageUrl');
    Route::post('/products/{product}/images/upload', [ProductController::class, 'uploadImageFile'])->name('products.uploadImageFile');
    Route::delete('/products/{product}/images/{image}', [ProductController::class, 'deleteImage'])->name('products.deleteImage');
    Route::get('/sources', [SourceController::class, 'index'])->name('sources');
    Route::put('/sources/{key}', [SourceController::class, 'update'])->name('sources.update');
    Route::post('/sources/{key}/test', [SourceController::class, 'test'])->name('sources.test');
    Route::get('/formulas', [FormulaController::class, 'index'])->name('formulas');
    Route::put('/formulas/buy', [FormulaController::class, 'update'])->name('formulas.update');
    Route::get('/formulas/global-18k-preview', [FormulaController::class, 'global18kPreview'])->name('formulas.preview');
    Route::get('/display-items', [DisplayItemController::class, 'index'])->name('display-items');
    Route::put('/display-items', [DisplayItemController::class, 'update'])->name('display-items.update');
    Route::get('/shop-profile', [DisplaySettingController::class, 'shopProfile'])->name('shop-profile');
    Route::put('/shop-profile', [DisplaySettingController::class, 'updateShopProfile'])->name('shop-profile.update');
    Route::put('/slider-timing', [DisplaySettingController::class, 'updateSliderTiming'])->name('slider-timing.update');
    Route::put('/empty-showcase', [DisplaySettingController::class, 'updateEmptyShowcase'])->name('empty-showcase.update');
    Route::put('/showcase-visibility', [DisplaySettingController::class, 'updateShowcaseVisibility'])->name('showcase-visibility.update');
    Route::put('/quick-theme', [DisplaySettingController::class, 'updateQuickTheme'])->name('quick-theme.update');
    Route::get('/display-control', [DisplaySettingController::class, 'index'])->name('display-control');
    Route::put('/display-settings', [DisplaySettingController::class, 'update'])->name('display-settings.update');
    Route::post('/publish', [DisplaySettingController::class, 'publish'])->name('publish');
    Route::get('/logs', [LogController::class, 'index'])->name('logs');
    Route::get('/security', [AuthController::class, 'editSecurity'])->name('security');
    Route::put('/security', [AuthController::class, 'updateSecurity'])->name('security.update');
    
    // مدیریت دستگاه‌های تلویزیون متصل (تلویزیون‌های من)
    Route::get('/devices', [TvDeviceController::class, 'index'])->name('devices.index');
    Route::post('/devices/connect-link', [TvDeviceController::class, 'generateConnectLink'])->middleware('throttle:10,1')->name('devices.connect-link');
    Route::put('/devices/{device}', [TvDeviceController::class, 'update'])->name('devices.update');
    Route::delete('/devices/{device}', [TvDeviceController::class, 'destroy'])->name('devices.destroy');
    Route::post('/devices/{device}/restore', [TvDeviceController::class, 'restore'])->name('devices.restore');
    Route::delete('/devices/{device}/force-delete', [TvDeviceController::class, 'forceDelete'])->name('devices.force-delete');

    // جفت‌سازی تلویزیون هوشمند با گوشی (نیازمند تایید کاربر با متد POST)
    Route::match(['get', 'post'], '/pair/{session_code}', [PublicDisplayController::class, 'pairDevice'])->name('pair');
});

// نام مستعار خروج از ورود کمکی جهت سازگاری کامل
Route::post('/admin/leave-impersonate', [UserController::class, 'leaveImpersonate'])->name('impersonate.leave');

// نقشه‌های سایت پویا و داینامیک (Dynamic XML Sitemaps)
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap-pages.xml', [SitemapController::class, 'pages'])->name('sitemap.pages');
Route::get('/sitemap-tools.xml', [SitemapController::class, 'tools'])->name('sitemap.tools');
Route::get('/sitemap-guides.xml', [SitemapController::class, 'guides'])->name('sitemap.guides');
Route::get('/sitemap-cities.xml', [SitemapController::class, 'cities'])->name('sitemap.cities');
Route::get('/sitemap-shops.xml', [SitemapController::class, 'shops'])->name('sitemap.shops');

// صفحات فرود اصلی و ستون‌های تجاری سئو (Pillar Pages & B2B Hub)
Route::get('/smart-gold-board', [PublicPageController::class, 'smartGoldBoard'])->name('public.smart-gold-board');
Route::get('/led-vs-smart-board', [PublicPageController::class, 'ledVsSmartBoard'])->name('public.led-vs-smart-board');
Route::get('/pricing', [PublicPageController::class, 'pricing'])->name('public.pricing');
Route::get('/tv-setup-guide', [PublicPageController::class, 'tvSetupGuide'])->name('public.tv-setup-guide');
Route::get('/digital-rate-board', [PublicPageController::class, 'digitalRateBoard'])->name('public.digital-rate-board');
Route::get('/gold-rate-display-system', [PublicPageController::class, 'goldRateDisplaySystem'])->name('public.gold-rate-display-system');
Route::get('/gold-board-without-device', [PublicPageController::class, 'goldBoardWithoutDevice'])->name('public.gold-board-without-device');

// صفحات مقایسه رقبا و راهکارهای بازار (Competitor & Solution Comparison)
Route::prefix('compare')->name('public.compare.')->group(function () {
    Route::get('/tabangohar', [PublicPageController::class, 'compareTabangohar'])->name('tabangohar');
    Route::get('/tgju-tv', [PublicPageController::class, 'compareTgjuTv'])->name('tgju-tv');
    Route::get('/tablotala', [PublicPageController::class, 'compareTablotala'])->name('tablotala');
});
Route::get('/online-gold-price-board', [PublicPageController::class, 'onlineGoldPriceBoard'])->name('public.online-gold-price-board');
Route::redirect('/currency-exchange-board', '/smart-gold-board', 301)->name('public.currency-exchange-board');
Route::get('/silver-bullion-board', [PublicPageController::class, 'silverBullionBoard'])->name('public.silver-bullion-board');
Route::get('/android-tv-gold-board', [PublicPageController::class, 'androidTvGoldBoard'])->name('public.android-tv-gold-board');

// صفحات اعتماد و حقوقی برند (E-E-A-T Signals)
Route::get('/about', [PublicPageController::class, 'about'])->name('public.about');
Route::get('/contact', [PublicPageController::class, 'contact'])->name('public.contact');
Route::get('/terms', [PublicPageController::class, 'terms'])->name('public.terms');
Route::get('/privacy', [PublicPageController::class, 'privacy'])->name('public.privacy');

// ابزارهای محاسباتی تخصصی صنف طلا (Single-Purpose Calculator Tools)
Route::get('/gold-calculator', [PublicPageController::class, 'goldCalculator'])->name('public.gold-calculator');
Route::prefix('tools')->name('public.tools.')->group(function () {
    Route::get('/gold-price-calculator', [PublicPageController::class, 'toolGoldPrice'])->name('gold-price');
    Route::get('/coin-bubble', [PublicPageController::class, 'toolCoinBubble'])->name('coin-bubble');
    Route::get('/mesghal', [PublicPageController::class, 'toolMesghal'])->name('mesghal');
    Route::get('/melted-gold', [PublicPageController::class, 'toolMeltedGold'])->name('melted-gold');
    Route::get('/karat-converter', [PublicPageController::class, 'toolKaratConverter'])->name('karat-converter');
    Route::get('/wage-calculator', [PublicPageController::class, 'toolWageCalculator'])->name('wage-calculator');
    Route::get('/second-hand-gold', [PublicPageController::class, 'toolSecondHandGold'])->name('second-hand-gold');
    Route::get('/gold-rate-story-maker', [PublicPageController::class, 'toolStoryMaker'])->name('story-maker');
});

// مقالات و پایگاه دانش صنف طلا و جواهر
Route::get('/guides', [PublicPageController::class, 'guidesIndex'])->name('public.guides');
Route::get('/guides/{slug}', [PublicPageController::class, 'guideShow'])->name('public.guides.show');

// هاب شهرهای قطب بازار طلا (Local SEO)
Route::get('/cities', [PublicPageController::class, 'citiesIndex'])->name('public.cities.index');
Route::get('/cities/{city}', [PublicPageController::class, 'cityHub'])->name('public.cities.hub');

// مسیرهای عمومی نمایش رایگان نرخ‌ها مسدود و به ثبت‌نام/تعرفه‌ها هدایت می‌شوند
Route::redirect('/sitemaps/tools.xml', '/sitemap-tools.xml', 301);
Route::redirect('/demo', '/admin/register', 301);
Route::redirect('/widget', '/pricing', 301);
Route::get('/widget/embed', [PublicPageController::class, 'widgetEmbed'])->middleware('noindex');
Route::redirect('/api-docs', '/pricing', 301);

// صفحه فرود اپلیکیشن موبایل و تلویزیون هوشمند طلالایو
Route::get('/app', [PublicPageController::class, 'appLanding'])->name('public.app');

// صفحه اختصاصی و سبک نمودار تغییرات قیمت هر کارت تابلو (مجزا از صفحه اصلی تابلو)
Route::get('/{username}/chart/{symbol}', [PublicDisplayController::class, 'showChart'])->name('display.chart');

// صفحه نمایشگر اختصاصی مغازه (باید آخرین مسیر باشد تا با سایر آدرس‌ها تداخل نداشته باشد)
Route::get('/{username}', [PublicDisplayController::class, 'show'])->name('display.live');