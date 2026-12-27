<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DisplaySetting;
use App\Models\ProductSlide;
use App\Models\TvDevice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $username = $user->username;

        if (session()->has('pending_welcome_notice')) {
            $welcomeNotice = session()->pull('pending_welcome_notice');
            if (!session()->has('success')) {
                session()->now('success', $welcomeNotice);
            }
        }

        $tvConnected = false;
        $productAdded = false;
        $profileCustomized = false;
        $productsCount = 0;
        $setting = null;
        $tvTelemetry = [
            'activeCount'  => 0,
            'onlineCount'  => 0,
            'isOnlineNow'  => false,
            'lastSeenText' => null,
            'primaryLabel' => '',
        ];

        try {
            $activeDevices = collect();
            if (Schema::hasTable('tv_devices')) {
                $activeDevices = TvDevice::where('user_id', $user->id)
                    ->whereNull('revoked_at')
                    ->orderByDesc('last_seen_at')
                    ->get();
                $tvConnected = $activeDevices->isNotEmpty();
            }

            if ($activeDevices->isNotEmpty()) {
                $onlineCount = $activeDevices->filter(function ($dev) {
                    if (!$dev->last_seen_at) return false;
                    $dt = $dev->last_seen_at instanceof \DateTimeInterface
                        ? \Carbon\Carbon::instance($dev->last_seen_at)
                        : \Carbon\Carbon::parse($dev->last_seen_at);
                    return $dt->gt(now()->subMinutes(3));
                })->count();

                $latestSeen = $activeDevices->first()?->last_seen_at;
                $latestSeenParsed = $latestSeen
                    ? ($latestSeen instanceof \DateTimeInterface ? \Carbon\Carbon::instance($latestSeen) : \Carbon\Carbon::parse($latestSeen))
                    : null;

                $tvTelemetry = [
                    'activeCount'  => $activeDevices->count(),
                    'onlineCount'  => $onlineCount,
                    'isOnlineNow'  => $onlineCount > 0,
                    'lastSeenText' => $latestSeenParsed ? \App\Models\User::toJalali($latestSeenParsed) : null,
                    'primaryLabel' => $activeDevices->first()?->label ?: 'تلویزیون ویترین مغازه',
                ];
            }

            if (!$tvConnected && Schema::hasTable('tv_sessions')) {
                $pairedSession = DB::table('tv_sessions')
                    ->where('paired_user_id', $user->id)
                    ->where('is_paired', true)
                    ->orderByDesc('updated_at')
                    ->first();
                if ($pairedSession) {
                    $tvConnected = true;
                    $sessionLastSeen = $pairedSession->last_seen_at ?? $pairedSession->updated_at ?? null;
                    $parsedSeen = $sessionLastSeen ? \Carbon\Carbon::parse($sessionLastSeen) : null;
                    $tvTelemetry = [
                        'activeCount'  => 1,
                        'onlineCount'  => ($parsedSeen && $parsedSeen->gt(now()->subMinutes(3))) ? 1 : 0,
                        'isOnlineNow'  => (bool) ($parsedSeen && $parsedSeen->gt(now()->subMinutes(3))),
                        'lastSeenText' => $parsedSeen ? \App\Models\User::toJalali($parsedSeen) : null,
                        'primaryLabel' => 'مرورگر / تلویزیون متصل',
                    ];
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Onboarding TV status check failed: ' . $e->getMessage());
        }

        try {
            if (Schema::hasTable('product_slide')) {
                $productAdded = ProductSlide::where('user_id', $user->id)->exists();
                $productsCount = ProductSlide::where('user_id', $user->id)->where('is_visible', true)->count();
            }
        } catch (\Throwable $e) {
            \Log::warning('Onboarding ProductSlide check failed: ' . $e->getMessage());
        }

        try {
            if (Schema::hasTable('display_settings')) {
                DisplaySettingController::ensureEmptyShowcaseColumnsExist();
                $setting = DisplaySetting::where('user_id', $user->id)->first();
                if ($setting) {
                    $hasSocialOrQr = !empty(trim((string) $setting->instagram))
                        || !empty(trim((string) $setting->rubika))
                        || !empty(trim((string) $setting->qr_link));
                    $wasEdited = $setting->created_at
                        && $setting->updated_at
                        && $setting->updated_at->gt($setting->created_at->copy()->addSeconds(15));
                    $profileCustomized = $hasSocialOrQr || $wasEdited;
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Onboarding DisplaySetting check failed: ' . $e->getMessage());
        }

        $completedCount = 1 + ($tvConnected ? 1 : 0) + ($productAdded ? 1 : 0) + ($profileCustomized ? 1 : 0);
        $onboardingChecklist = [
            'account_created'    => true,
            'tv_connected'       => $tvConnected,
            'product_added'      => $productAdded,
            'profile_customized' => $profileCustomized,
            'completed_count'    => $completedCount,
            'total_count'        => 4,
            'progress_percent'   => (int) round(($completedCount / 4) * 100),
            'is_all_done'        => $completedCount >= 4,
        ];

        $isWelcomePeriod = $user->isEligibleForWelcomeOffer();
        $welcomeHoursLeft = $user->welcomeOfferHoursLeft();

        $shopMeta = [
            'shopName'  => !empty($setting?->shop_name) ? $setting->shop_name : ($user->name ?? 'گالری طلا'),
            'shopPhone' => $setting?->phone ?: ($user->phone ?? ''),
            'publicUrl' => url('/' . $username),
        ];
        $showcaseConfig = [
            'empty_showcase_mode'  => $setting?->empty_showcase_mode ?: 'guide',
            'empty_showcase_title' => $setting?->empty_showcase_title ?? '',
            'empty_showcase_text'  => $setting?->empty_showcase_text ?? '',
            'empty_showcase_theme' => $setting?->empty_showcase_theme ?: 'gold',
        ];

        $recentSetupCalls = [];
        if ($user->is_super_admin) {
            try {
                if (Schema::hasTable('audit_log')) {
                    $callRows = \App\Models\AuditLog::where('action', 'request_setup_call')
                        ->where('created_at', '>=', now()->subDays(7))
                        ->latest('created_at')
                        ->limit(6)
                        ->get();

                    foreach ($callRows as $row) {
                        $pl = is_array($row->payload) ? $row->payload : json_decode((string) $row->payload, true);
                        $pl = is_array($pl) ? $pl : [];
                        $recentSetupCalls[] = [
                            'id'        => $row->id,
                            'shop_name' => $pl['shop_name'] ?? $pl['name'] ?? $row->actor ?? 'گالری طلا',
                            'phone'     => $pl['phone'] ?? '',
                            'city'      => $pl['city'] ?? 'ثبت‌نشده',
                            'username'  => $pl['username'] ?? '',
                            'time'      => $row->created_at
                                ? \App\Models\User::toJalali($row->created_at->copy()->setTimezone('Asia/Tehran'), true)
                                : '',
                        ];
                    }
                }
            } catch (\Throwable $e) {
                \Log::warning('Super admin setup calls fetch failed: ' . $e->getMessage());
            }
        }

        return view('admin.dashboard', compact(
            'username',
            'onboardingChecklist',
            'isWelcomePeriod',
            'welcomeHoursLeft',
            'tvTelemetry',
            'productsCount',
            'shopMeta',
            'showcaseConfig',
            'recentSetupCalls'
        ));
    }

    /**
     * ثبت درخواست تماس و راه‌اندازی رایگان تلویزیون توسط کارشناس طلالایو
     */
    public function requestSetupCall(\Illuminate\Http\Request $request, \App\Services\SmsService $smsService)
    {
        $user = auth()->user();

        if (!\Illuminate\Support\Facades\Cache::add("setup_call_cooldown_{$user->id}", 1, 180)) {
            return response()->json([
                'success' => true,
                'message' => 'درخواست تماس شما قبلاً ثبت شده و کارشناس فنی طلالایو به زودی با شما تماس می‌گیرد.',
            ]);
        }

        $shopName = $user->displaySetting?->shop_name ?: ($user->name ?? 'طلافروشی');

        \App\Models\AuditLog::create([
            'id'          => 'call-' . now()->timestamp . rand(100, 999),
            'actor'       => $shopName,
            'action'      => 'request_setup_call',
            'entity_type' => 'user',
            'entity_id'   => (string) $user->id,
            'payload'     => [
                'shop_name'    => $shopName,
                'phone'        => $user->phone,
                'name'         => $user->name,
                'username'     => $user->username,
                'city'         => $user->city_name,
                'ip'           => $request->ip(),
                'requested_at' => now()->toDateTimeString(),
            ],
            'created_at'  => now(),
        ]);

        $smsService->notifyAdminSetupCallRequest($shopName, $user->phone ?? '');
        app(\App\Services\AdminBotNotificationService::class)->dispatchSetupCallNotification($user, $request->ip());

        return response()->json([
            'success' => true,
            'message' => 'درخواست تماس شما با اولویت بالا ثبت شد. کارشناس فنی طلالایو جهت راه‌اندازی سریع تلویزیون مغازه به زودی با شما تماس می‌گیرد.',
        ]);
    }

    /**
     * ثبت تایید راه‌اندازی تلویزیون از طریق وارد کردن آدرس مستقیم تابلو در مرورگر
     */
    public function confirmDirectTv(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();

        try {
            if (Schema::hasTable('tv_devices')) {
                $hasActive = TvDevice::where('user_id', $user->id)
                    ->whereNull('revoked_at')
                    ->exists();

                if (!$hasActive) {
                    TvDevice::create([
                        'device_token' => bin2hex(random_bytes(24)),
                        'user_id'      => $user->id,
                        'username'     => $user->username,
                        'label'        => 'تلویزیون مغازه (آدرس مستقیم)',
                        'render_mode'  => 'web',
                        'app_version'  => 'direct-url',
                        'last_seen_at' => now(),
                    ]);
                    TvDevice::enforceDeviceLimit($user->id);
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('confirmDirectTv failed: ' . $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success'  => true,
                'redirect' => route('admin.dashboard'),
            ]);
        }

        return redirect()->route('admin.dashboard')
            ->with('success', 'راه‌اندازی تلویزیون ثبت شد و میز کار کامل گالری فعال گردید.');
    }
}
