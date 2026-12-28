<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicDisplayController;

Route::get('/market/ticker', [PublicDisplayController::class, 'publicTicker'])->middleware('throttle:120,1')->name('api.market.ticker');
Route::get('/display/snapshot/{username}', [PublicDisplayController::class, 'snapshot'])->middleware('throttle:120,1')->name('api.display.snapshot');
Route::get('/display/chart/{username}/{symbol}', [PublicDisplayController::class, 'chartData'])->middleware('throttle:120,1')->name('api.display.chart');
Route::get('/display/health/{username}', [PublicDisplayController::class, 'health']);
Route::get('/tv/check/{session_code}', [PublicDisplayController::class, 'checkPairingStatus'])->middleware('throttle:30,1');
Route::get('/tv/version', [PublicDisplayController::class, 'tvVersion'])->middleware('throttle:60,1');
Route::post('/tv/register-session', [PublicDisplayController::class, 'registerSession'])->middleware('throttle:10,1');
Route::post('/tv/magic-sms', [PublicDisplayController::class, 'sendMagicSms'])->middleware('throttle:5,1');
Route::post('/tv/heartbeat', [PublicDisplayController::class, 'heartbeat'])->middleware('throttle:120,1');


// Endpoint برای دریافت دستی قیمت‌ها (محافظت‌شده با توکن و محدودیت نرخ)
Route::post('/display/refresh', function () {
    $rawToken = request()->query('token') ?? request()->header('X-Cron-Token') ?? request()->input('token');
    $token = is_string($rawToken) ? $rawToken : '';
    $expected = (string) (config('services.cron.token') ?? '');
    if (!auth()->check() && ($expected === '' || $token === '' || !hash_equals($expected, $token))) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    try {
        $marketService = resolve(\App\Services\MarketService::class);
        $didFetch = $marketService->refreshIfStale(0);
        return response()->json(['success' => true, 'fetched' => $didFetch, 'message' => 'قیمت‌ها با موفقیت آپدیت شدند']);
    } catch (\Exception $e) {
        \Log::error('Refresh failed: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => 'خطا در به‌روزرسانی قیمت‌ها'], 500);
    }
})->middleware('throttle:10,1');

// Endpoint برای cron job - احراز هویت اجباری با توکن
Route::get('/public/cron/market-fetch', function () {
    try {
        $rawToken = request()->query('token') ?? request()->header('X-Cron-Token');
        $token = is_string($rawToken) ? $rawToken : '';
        $expected = (string) (config('services.cron.token') ?? '');
        if ($expected === '' || $token === '' || !hash_equals($expected, $token)) {
            return response()->json(['error' => 'Unauthorized: Valid token is required'], 401);
        }
        
        $marketService = resolve(\App\Services\MarketService::class);
        $didFetch = $marketService->refreshIfStale($marketService->currentRefreshIntervalSeconds());
        
        return response()->json([
            'success' => true,
            'fetched' => $didFetch,
            'message' => 'Market data fetched successfully',
            'timestamp' => now()->toISOString()
        ]);
    } catch (\Exception $e) {
        \Log::error('Cron market fetch failed: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'error' => 'Market fetch failed'
        ], 500);
    }
})->middleware('throttle:60,1');

// Endpoint برای استعلام خودکار تراکنش‌های زیبال (محافظت‌شده با توکن)
Route::get('/public/cron/reconcile-zibal', function () {
    $rawToken = request()->query('token') ?? request()->header('X-Cron-Token');
    $token = is_string($rawToken) ? $rawToken : '';
    $expected = (string) (config('services.cron.token') ?? '');
    if ($expected === '' || $token === '' || !hash_equals($expected, $token)) {
        return response()->json(['error' => 'Unauthorized: Valid token is required'], 401);
    }

    try {
        \Illuminate\Support\Facades\Artisan::call('payments:reconcile-zibal');
        $rawOutput = trim(\Illuminate\Support\Facades\Artisan::output());
        $decoded = @json_decode($rawOutput, true);

        return response()->json([
            'success'   => true,
            'result'    => is_array($decoded) ? $decoded : $rawOutput,
            'timestamp' => now()->toISOString(),
        ]);
    } catch (\Throwable $e) {
        \Log::error('Cron reconcile-zibal failed: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => 'Reconciliation failed'], 500);
    }
})->middleware('throttle:10,1');

// Endpoint برای ارسال روزانه پیامک یادآوری پایان اشتراک (محافظت‌شده با توکن)
Route::get('/public/cron/expiry-reminders', function () {
    $rawToken = request()->query('token') ?? request()->header('X-Cron-Token');
    $token = is_string($rawToken) ? $rawToken : '';
    $expected = (string) (config('services.cron.token') ?? '');
    if ($expected === '' || $token === '' || !hash_equals($expected, $token)) {
        return response()->json(['error' => 'Unauthorized: Valid token is required'], 401);
    }

    try {
        \Illuminate\Support\Facades\Artisan::call('subscriptions:send-expiry-reminders');
        $rawOutput = trim(\Illuminate\Support\Facades\Artisan::output());
        $decoded = @json_decode($rawOutput, true);

        return response()->json([
            'success'   => true,
            'result'    => is_array($decoded) ? $decoded : $rawOutput,
            'timestamp' => now()->toISOString(),
        ]);
    } catch (\Throwable $e) {
        \Log::error('Cron expiry-reminders failed: ' . $e->getMessage());
        return response()->json(['success' => false, 'error' => 'Expiry reminders failed'], 500);
    }
})->middleware('throttle:10,1');

// وب‌سرویس RESTful نرخ لحظه‌ای طلا، سکه و ارز (محافظت‌شده با احراز هویت کلید API)
Route::get('/v1/rates', [\App\Http\Controllers\PublicPageController::class, 'apiRates'])->middleware('throttle:180,1');

