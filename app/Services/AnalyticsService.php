<?php

namespace App\Services;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsSetting;
use App\Models\AnalyticsView;
use App\Models\Payment;
use App\Models\TvDevice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AnalyticsService
{
    public const VALID_SCOPES = ['public', 'admin', 'board'];

    public const VALID_EVENTS = [
        'cta_click',
        'tool_used',
        'contact_click',
        'apk_download',
        'plan_click',
        'register_otp_sent',
        'login_otp_sent',
        'tv_connect_click',
    ];

    public function todayTehran(): string
    {
        return now()->setTimezone(config('analytics.timezone', 'Asia/Tehran'))->toDateString();
    }

    public function isBot(string $ua): bool
    {
        $ua = trim($ua);
        if ($ua === '' || strlen($ua) < 8) {
            return true;
        }

        return (bool) preg_match(
            '/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|whatsapp|telegrambot|twitterbot|linkedinbot|discordbot|preview|lighthouse|pagespeed|headlesschrome|phantomjs|puppeteer|selenium|curl|wget|python-requests|go-http-client|okhttp|libwww|uptimerobot|pingdom|statuscake|ahrefs|semrush|mj12bot|dotbot|bytespider|yandexbot|baiduspider|bingbot|googlebot|duckduckbot|applebot|petalbot/i',
            $ua
        );
    }

    public function shouldSkipTracking(Request $request): bool
    {
        if (!config('analytics.enabled', true)) {
            return true;
        }

        if (auth()->check() && (bool) (auth()->user()->is_super_admin ?? false)) {
            return true;
        }

        if ($this->isBot((string) $request->userAgent())) {
            return true;
        }

        return false;
    }

    public function visitorHash(Request $request): string
    {
        $date = $this->todayTehran();
        $ip = (string) ($request->ip() ?? '');
        $ua = (string) $request->userAgent();
        $salt = (string) config('app.key', 'talalive');

        return hash('sha256', "v|{$date}|{$ip}|{$ua}|{$salt}");
    }

    public function sessionHash(Request $request, string $scope): string
    {
        $hourBucket = now()->setTimezone(config('analytics.timezone', 'Asia/Tehran'))->format('Y-m-d-H');
        $ip = (string) ($request->ip() ?? '');
        $ua = (string) $request->userAgent();
        $salt = (string) config('app.key', 'talalive');

        return hash('sha256', "s|{$scope}|{$hourBucket}|{$ip}|{$ua}|{$salt}");
    }

    public function normalizePath(string $rawPath): string
    {
        $path = parse_url(trim($rawPath), PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return '/';
        }

        $path = '/' . ltrim($path, '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        // حذف توکن‌ها و کدهای یکبار مصرف از مسیر پیش از ذخیره
        $path = preg_replace('#^/t/[^/]+$#', '/t/[code]', $path) ?? $path;
        $path = preg_replace('#^/p/[^/]+$#', '/p/[code]', $path) ?? $path;
        $path = preg_replace('#^/admin/pair/[^/]+$#', '/admin/pair/[session]', $path) ?? $path;
        $path = preg_replace('#^/admin/subscription/invoice/[^/]+$#', '/admin/subscription/invoice/[id]', $path) ?? $path;
        $path = preg_replace('#^/admin/subscription/receipt/[^/]+$#', '/admin/subscription/receipt/[id]', $path) ?? $path;
        $path = preg_replace('#^/payment/callback/[^/]+$#', '/payment/callback/[gateway]', $path) ?? $path;

        return mb_substr($path, 0, 255, 'UTF-8');
    }

    public function extractReferrerHost(?string $referrer, ?string $ownHost = null): ?string
    {
        if (!$referrer) {
            return null;
        }

        $host = parse_url(trim($referrer), PHP_URL_HOST);
        if (!is_string($host) || $host === '') {
            return null;
        }

        $host = strtolower(preg_replace('/^www\./i', '', $host) ?? $host);
        $own = $ownHost ? strtolower(preg_replace('/^www\./i', '', $ownHost) ?? $ownHost) : 'talalive.ir';

        if ($host === $own || $host === 'talalive.ir' || $host === 'localhost' || $host === '127.0.0.1') {
            return null;
        }

        return mb_substr($host, 0, 120, 'UTF-8');
    }

    /**
     * @return array{device_type: string, browser: string, os: string}
     */
    public function detectDevice(string $ua): array
    {
        $deviceType = 'desktop';
        if (preg_match('/SmartTV|SMART-TV|Tizen|Web0S|webOS|NetCast|HbbTV|CrKey|Android TV|GoogleTV|BRAVIA|Hisense|VIDAA|Viera|Opera TV|MIBOX|MiTV|AFT[A-Z0-9]|S905|rk3[0-9]{3}|Allwinner/i', $ua)) {
            $deviceType = 'tv';
        } elseif (preg_match('/iPad|Tablet|PlayBook|Silk|(android(?!.*mobile))/i', $ua)) {
            $deviceType = 'tablet';
        } elseif (preg_match('/Mobile|iPhone|iPod|Android.*Mobile|Windows Phone|BlackBerry|Opera Mini|IEMobile/i', $ua)) {
            $deviceType = 'mobile';
        }

        $browser = 'سایر';
        if (preg_match('/Edg\//i', $ua)) {
            $browser = 'Edge';
        } elseif (preg_match('/OPR\/|Opera/i', $ua)) {
            $browser = 'Opera';
        } elseif (preg_match('/Firefox\/|FxiOS/i', $ua)) {
            $browser = 'Firefox';
        } elseif (preg_match('/SamsungBrowser/i', $ua)) {
            $browser = 'Samsung';
        } elseif (preg_match('/Chrome\/|CriOS/i', $ua)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Safari\//i', $ua)) {
            $browser = 'Safari';
        }

        $os = 'سایر';
        if (preg_match('/Tizen/i', $ua)) {
            $os = 'Tizen TV';
        } elseif (preg_match('/Web0S|webOS/i', $ua)) {
            $os = 'webOS TV';
        } elseif (preg_match('/Android/i', $ua)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad|iPod/i', $ua)) {
            $os = 'iOS';
        } elseif (preg_match('/Windows/i', $ua)) {
            $os = 'Windows';
        } elseif (preg_match('/Mac OS X|Macintosh/i', $ua)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/i', $ua)) {
            $os = 'Linux';
        }

        return [
            'device_type' => $deviceType,
            'browser'     => $browser,
            'os'          => $os,
        ];
    }

    public function recordPageView(array $input, Request $request): ?string
    {
        if (!Schema::hasTable('analytics_views') || $this->shouldSkipTracking($request)) {
            return null;
        }

        $scope = strtolower(trim((string) ($input['scope'] ?? 'public')));
        if (!in_array($scope, self::VALID_SCOPES, true)) {
            $scope = 'public';
        }

        $path = $this->normalizePath((string) ($input['path'] ?? '/'));
        if (str_starts_with($path, '/_t/') || str_starts_with($path, '/api/') || $path === '/deploy-run.php') {
            return null;
        }

        $visitorHash = $this->visitorHash($request);
        $sessionHash = $this->sessionHash($request, $scope);
        $dev = $this->detectDevice((string) $request->userAgent());
        $today = $this->todayTehran();

        $boardUserId = null;
        if ($scope === 'board') {
            if (!empty($input['board_user_id']) && is_numeric($input['board_user_id'])) {
                $boardUserId = (int) $input['board_user_id'];
            } elseif (!empty($input['board_username']) && is_string($input['board_username'])) {
                $boardUserId = User::where('username', trim($input['board_username']))->value('id');
            }
        }

        $viewToken = (string) Str::uuid();
        $title = isset($input['title']) && is_string($input['title'])
            ? mb_substr(trim(preg_replace('/\s+/', ' ', $input['title']) ?? ''), 0, 160, 'UTF-8')
            : null;

        // اگر کاربر در همین سشن قبلاً صفحه دیگری دیده باشد، بازدید قبلی از حالت پرش (bounce) خارج می‌شود
        AnalyticsView::where('session_hash', $sessionHash)
            ->where('scope', $scope)
            ->where('is_bounce', true)
            ->update(['is_bounce' => false]);

        $hadEarlierInSession = AnalyticsView::where('session_hash', $sessionHash)
            ->where('scope', $scope)
            ->exists();

        AnalyticsView::create([
            'view_token'     => $viewToken,
            'scope'          => $scope,
            'path'           => $path,
            'title'          => $title ?: null,
            'visitor_hash'   => $visitorHash,
            'session_hash'   => $sessionHash,
            'user_id'        => auth()->check() ? (int) auth()->id() : null,
            'board_user_id'  => $boardUserId,
            'referrer_host'  => $this->extractReferrerHost($input['referrer'] ?? null, $request->getHost()),
            'utm_source'     => $this->cleanUtm($input['utm_source'] ?? null),
            'utm_medium'     => $this->cleanUtm($input['utm_medium'] ?? null),
            'utm_campaign'   => $this->cleanUtm($input['utm_campaign'] ?? null),
            'device_type'    => $dev['device_type'],
            'browser'        => $dev['browser'],
            'os'             => $dev['os'],
            'duration_sec'   => 0,
            'max_scroll_pct' => 0,
            'is_bounce'      => !$hadEarlierInSession,
            'view_date'      => $today,
            'created_at'     => now(),
        ]);

        return $viewToken;
    }

    public function recordHeartbeat(array $input, Request $request): bool
    {
        if (!Schema::hasTable('analytics_views') || $this->shouldSkipTracking($request)) {
            return false;
        }

        $token = trim((string) ($input['id'] ?? ''));
        if (!preg_match('/^[a-f0-9\-]{16,36}$/i', $token)) {
            return false;
        }

        $maxDuration = (int) config('analytics.max_duration_sec', 1800);
        $duration = max(0, min($maxDuration, (int) ($input['duration'] ?? 0)));
        $scroll = max(0, min(100, (int) ($input['scroll'] ?? 0)));

        $row = AnalyticsView::where('view_token', $token)->first();
        if (!$row) {
            return false;
        }

        // محافظت ضد جعل: فقط همان بازدیدکننده مجاز به به‌روزرسانی مدت زمان خودش است
        if (!hash_equals((string) $row->visitor_hash, $this->visitorHash($request))) {
            return false;
        }

        $newDuration = max((int) $row->duration_sec, $duration);
        $newScroll = max((int) $row->max_scroll_pct, $scroll);
        $newBounce = $row->is_bounce && $newDuration < 10 && $newScroll < 25;

        if ($newDuration !== (int) $row->duration_sec || $newScroll !== (int) $row->max_scroll_pct || $newBounce !== (bool) $row->is_bounce) {
            $row->duration_sec = $newDuration;
            $row->max_scroll_pct = $newScroll;
            $row->is_bounce = $newBounce;
            $row->save();
        }

        return true;
    }

    public function recordEvent(array $input, Request $request): bool
    {
        if (!Schema::hasTable('analytics_events') || $this->shouldSkipTracking($request)) {
            return false;
        }

        $eventName = trim((string) ($input['event'] ?? ''));
        if (!in_array($eventName, self::VALID_EVENTS, true)) {
            return false;
        }

        $scope = strtolower(trim((string) ($input['scope'] ?? 'public')));
        if (!in_array($scope, self::VALID_SCOPES, true)) {
            $scope = 'public';
        }

        $path = $this->normalizePath((string) ($input['path'] ?? '/'));
        $label = isset($input['label']) && is_string($input['label'])
            ? mb_substr(trim($input['label']), 0, 120, 'UTF-8')
            : null;

        AnalyticsEvent::create([
            'scope'        => $scope,
            'event_name'   => $eventName,
            'path'         => $path,
            'label'        => $label ?: null,
            'visitor_hash' => $this->visitorHash($request),
            'user_id'      => auth()->check() ? (int) auth()->id() : null,
            'event_date'   => $this->todayTehran(),
            'created_at'   => now(),
        ]);

        return true;
    }

    protected function cleanUtm(mixed $raw): ?string
    {
        if (!is_string($raw)) {
            return null;
        }
        $clean = trim(preg_replace('/[^\p{L}\p{N}_\-.\s]/u', '', $raw) ?? '');
        return $clean !== '' ? mb_substr($clean, 0, 64, 'UTF-8') : null;
    }

    /**
     * تجمیع روزانه داده‌های قدیمی‌تر از بازه نگهداری و پاکسازی رکوردهای خام جهت سبک ماندن دیتابیس
     *
     * @return array{summarized_days: int, deleted_views: int, deleted_events: int, retention_days: int}
     */
    public function rollupAndPrune(?int $overrideRetentionDays = null): array
    {
        if (!Schema::hasTable('analytics_views') || !Schema::hasTable('analytics_daily_summaries')) {
            return ['summarized_days' => 0, 'deleted_views' => 0, 'deleted_events' => 0, 'retention_days' => 60];
        }

        $setting = AnalyticsSetting::current();
        $retentionDays = max(14, min(180, (int) ($overrideRetentionDays ?? $setting?->retention_days ?? config('analytics.retention_days', 60))));
        $cutoffDate = now()->setTimezone(config('analytics.timezone', 'Asia/Tehran'))->subDays($retentionDays)->toDateString();

        $oldRows = AnalyticsView::where('view_date', '<', $cutoffDate)
            ->select('view_date', 'scope', 'visitor_hash', 'duration_sec', 'max_scroll_pct', 'is_bounce')
            ->get();

        $grouped = [];
        foreach ($oldRows as $row) {
            $key = $row->view_date . '|' . $row->scope;
            if (!isset($grouped[$key])) {
                $grouped[$key] = [
                    'date'       => $row->view_date,
                    'scope'      => $row->scope,
                    'views'      => 0,
                    'visitors'   => [],
                    'dur_sum'    => 0,
                    'scroll_sum' => 0,
                    'bounces'    => 0,
                ];
            }
            $grouped[$key]['views']++;
            $grouped[$key]['visitors'][$row->visitor_hash] = true;
            $grouped[$key]['dur_sum'] += (int) $row->duration_sec;
            $grouped[$key]['scroll_sum'] += (int) $row->max_scroll_pct;
            if ($row->is_bounce) {
                $grouped[$key]['bounces']++;
            }
        }

        $summarized = 0;
        foreach ($grouped as $g) {
            $views = max(1, $g['views']);
            DB::table('analytics_daily_summaries')->updateOrInsert(
                ['summary_date' => $g['date'], 'scope' => $g['scope']],
                [
                    'page_views'       => $g['views'],
                    'unique_visitors'  => count($g['visitors']),
                    'avg_duration_sec' => (int) round($g['dur_sum'] / $views),
                    'avg_scroll_pct'   => (int) round($g['scroll_sum'] / $views),
                    'bounce_rate_pct'  => (int) round(($g['bounces'] / $views) * 100),
                    'updated_at'       => now(),
                    'created_at'       => now(),
                ]
            );
            $summarized++;
        }

        $deletedViews = AnalyticsView::where('view_date', '<', $cutoffDate)->delete();
        $deletedEvents = Schema::hasTable('analytics_events')
            ? AnalyticsEvent::where('event_date', '<', $cutoffDate)->delete()
            : 0;

        return [
            'summarized_days' => $summarized,
            'deleted_views'   => $deletedViews,
            'deleted_events'  => $deletedEvents,
            'retention_days'  => $retentionDays,
        ];
    }

    public function buildDashboardData(string $range = '7d', string $scope = 'public'): array
    {
        $scope = in_array($scope, self::VALID_SCOPES, true) ? $scope : 'public';
        $rangeDays = match ($range) {
            'today' => 1,
            '30d'   => 30,
            '90d'   => 90,
            default => 7,
        };
        $rangeKey = match ($rangeDays) {
            1  => 'today',
            30 => '30d',
            90 => '90d',
            default => '7d',
        };

        $tz = config('analytics.timezone', 'Asia/Tehran');
        $endDate = now()->setTimezone($tz)->toDateString();
        $startCarbon = now()->setTimezone($tz)->subDays($rangeDays - 1)->startOfDay();
        $startDate = $startCarbon->toDateString();

        $viewsQuery = AnalyticsView::where('scope', $scope)
            ->whereBetween('view_date', [$startDate, $endDate]);

        $totalViews = (clone $viewsQuery)->count();
        $uniqueVisitors = (clone $viewsQuery)->distinct('visitor_hash')->count('visitor_hash');
        $avgDuration = (int) round((float) ((clone $viewsQuery)->avg('duration_sec') ?? 0));
        $avgScroll = (int) round((float) ((clone $viewsQuery)->avg('max_scroll_pct') ?? 0));
        $bounceCount = (clone $viewsQuery)->where('is_bounce', true)->count();
        $bounceRate = $totalViews > 0 ? (int) round(($bounceCount / $totalViews) * 100) : 0;

        // امروز (برای کارت مقایسه سریع)
        $todayViews = AnalyticsView::where('scope', $scope)->where('view_date', $endDate)->count();
        $todayUniques = AnalyticsView::where('scope', $scope)->where('view_date', $endDate)->distinct('visitor_hash')->count('visitor_hash');

        // روند روزانه (بدون توابع اختصاصی MySQL تا روی SQLite هم یکسان کار کند)
        $dailyMap = [];
        for ($i = 0; $i < $rangeDays; $i++) {
            $d = $startCarbon->copy()->addDays($i)->toDateString();
            $dailyMap[$d] = ['date' => $d, 'views' => 0, 'uniques' => 0];
        }

        // ادغام خلاصه‌های قدیمی‌تر اگر در بازه ۹۰ روزه داده‌ها آرشیو شده باشند
        if (Schema::hasTable('analytics_daily_summaries')) {
            $summaries = DB::table('analytics_daily_summaries')
                ->where('scope', $scope)
                ->whereBetween('summary_date', [$startDate, $endDate])
                ->get();
            foreach ($summaries as $s) {
                if (isset($dailyMap[$s->summary_date])) {
                    $dailyMap[$s->summary_date]['views'] = (int) $s->page_views;
                    $dailyMap[$s->summary_date]['uniques'] = (int) $s->unique_visitors;
                }
            }
        }

        $rawDaily = AnalyticsView::where('scope', $scope)
            ->whereBetween('view_date', [$startDate, $endDate])
            ->selectRaw('view_date, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as uniques')
            ->groupBy('view_date')
            ->get();
        foreach ($rawDaily as $row) {
            if (isset($dailyMap[$row->view_date])) {
                $dailyMap[$row->view_date]['views'] += (int) $row->views;
                $dailyMap[$row->view_date]['uniques'] += (int) $row->uniques;
            }
        }

        // پربازدیدترین صفحات
        $topPages = AnalyticsView::where('scope', $scope)
            ->whereBetween('view_date', [$startDate, $endDate])
            ->selectRaw('path, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as uniques, AVG(duration_sec) as avg_dur, AVG(max_scroll_pct) as avg_scroll, SUM(CASE WHEN is_bounce = 1 THEN 1 ELSE 0 END) as bounces')
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(20)
            ->get()
            ->map(function ($r) {
                $v = max(1, (int) $r->views);
                return [
                    'path'       => $r->path,
                    'views'      => (int) $r->views,
                    'uniques'    => (int) $r->uniques,
                    'avg_dur'    => (int) round((float) $r->avg_dur),
                    'avg_scroll' => (int) round((float) $r->avg_scroll),
                    'bounce_pct' => (int) round(((int) $r->bounces / $v) * 100),
                ];
            })
            ->values()
            ->all();

        // منابع ورودی
        $topReferrers = AnalyticsView::where('scope', $scope)
            ->whereBetween('view_date', [$startDate, $endDate])
            ->whereNotNull('referrer_host')
            ->selectRaw('referrer_host, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as uniques')
            ->groupBy('referrer_host')
            ->orderByDesc('views')
            ->limit(10)
            ->get()
            ->map(fn ($r) => [
                'host'    => $r->referrer_host,
                'views'   => (int) $r->views,
                'uniques' => (int) $r->uniques,
            ])
            ->all();

        // کمپین‌های UTM
        $topUtm = AnalyticsView::where('scope', $scope)
            ->whereBetween('view_date', [$startDate, $endDate])
            ->whereNotNull('utm_source')
            ->selectRaw('utm_source, utm_campaign, COUNT(*) as views')
            ->groupBy('utm_source', 'utm_campaign')
            ->orderByDesc('views')
            ->limit(10)
            ->get()
            ->map(fn ($r) => [
                'source'   => $r->utm_source,
                'campaign' => $r->utm_campaign ?: 'بدون کمپین',
                'views'    => (int) $r->views,
            ])
            ->all();

        // توزیع دستگاه‌ها و مرورگرها
        $deviceCounts = AnalyticsView::where('scope', $scope)
            ->whereBetween('view_date', [$startDate, $endDate])
            ->selectRaw('device_type, COUNT(*) as views')
            ->groupBy('device_type')
            ->orderByDesc('views')
            ->get()
            ->map(fn ($r) => ['type' => $r->device_type, 'views' => (int) $r->views])
            ->all();

        $browserCounts = AnalyticsView::where('scope', $scope)
            ->whereBetween('view_date', [$startDate, $endDate])
            ->whereNotNull('browser')
            ->selectRaw('browser, COUNT(*) as views')
            ->groupBy('browser')
            ->orderByDesc('views')
            ->limit(6)
            ->get()
            ->map(fn ($r) => ['name' => $r->browser, 'views' => (int) $r->views])
            ->all();

        // پربازدیدترین تابلوهای مغازه‌ها (در تب board)
        $topBoards = [];
        if ($scope === 'board') {
            $boardRows = AnalyticsView::where('scope', 'board')
                ->whereBetween('view_date', [$startDate, $endDate])
                ->whereNotNull('board_user_id')
                ->selectRaw('board_user_id, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as uniques, AVG(duration_sec) as avg_dur')
                ->groupBy('board_user_id')
                ->orderByDesc('views')
                ->limit(15)
                ->get();
            $usersById = User::whereIn('id', $boardRows->pluck('board_user_id')->all())->get(['id', 'name', 'username'])->keyBy('id');
            foreach ($boardRows as $br) {
                $u = $usersById->get($br->board_user_id);
                $topBoards[] = [
                    'name'     => $u ? $u->name : ('کاربر #' . $br->board_user_id),
                    'username' => $u ? $u->username : '---',
                    'views'    => (int) $br->views,
                    'uniques'  => (int) $br->uniques,
                    'avg_dur'  => (int) round((float) $br->avg_dur),
                ];
            }
        }

        // رویدادهای کلیدی
        $topEvents = Schema::hasTable('analytics_events')
            ? AnalyticsEvent::where('scope', $scope)
                ->whereBetween('event_date', [$startDate, $endDate])
                ->selectRaw('event_name, label, COUNT(*) as cnt')
                ->groupBy('event_name', 'label')
                ->orderByDesc('cnt')
                ->limit(15)
                ->get()
                ->map(fn ($r) => [
                    'name'  => $r->event_name,
                    'label' => $r->label ?: 'بدون برچسب',
                    'count' => (int) $r->cnt,
                ])
                ->all()
            : [];

        // قیف تبدیل واقعی طلالایو (بر مبنای داده‌های واقعی دیتابیس در همین بازه زمانی)
        $funnelStartUtc = Carbon::parse($startDate, $tz)->startOfDay()->utc();
        $funnelEndUtc = Carbon::parse($endDate, $tz)->endOfDay()->utc();

        $publicUniques = AnalyticsView::where('scope', 'public')
            ->whereBetween('view_date', [$startDate, $endDate])
            ->distinct('visitor_hash')->count('visitor_hash');
        $registerUniques = AnalyticsView::where('scope', 'public')
            ->whereBetween('view_date', [$startDate, $endDate])
            ->where('path', '/admin/register')
            ->distinct('visitor_hash')->count('visitor_hash');
        $otpCount = Schema::hasTable('otp_verifications')
            ? DB::table('otp_verifications')->whereBetween('created_at', [$funnelStartUtc, $funnelEndUtc])->count()
            : 0;
        $registeredCount = User::where('is_super_admin', false)
            ->whereBetween('created_at', [$funnelStartUtc, $funnelEndUtc])->count();
        $connectedTvCount = Schema::hasTable('tv_devices')
            ? TvDevice::whereBetween('created_at', [$funnelStartUtc, $funnelEndUtc])->distinct('user_id')->count('user_id')
            : 0;
        $paidCount = Schema::hasTable('payments')
            ? Payment::where('status', 'paid')->whereBetween('created_at', [$funnelStartUtc, $funnelEndUtc])->count()
            : 0;

        $funnel = [
            ['label' => 'بازدیدکننده یکتا (صفحات عمومی)', 'value' => $publicUniques],
            ['label' => 'مشاهده صفحه ثبت‌نام', 'value' => $registerUniques],
            ['label' => 'درخواست کد تایید (OTP)', 'value' => $otpCount],
            ['label' => 'ثبت‌نام گالری جدید', 'value' => $registeredCount],
            ['label' => 'اتصال تلویزیون (کاربر یکتا)', 'value' => $connectedTvCount],
            ['label' => 'پرداخت موفق اشتراک', 'value' => $paidCount],
        ];

        $totalRawRows = AnalyticsView::count();

        return [
            'range'          => $rangeKey,
            'range_days'     => $rangeDays,
            'scope'          => $scope,
            'start_date'     => $startDate,
            'end_date'       => $endDate,
            'total_views'    => $totalViews,
            'unique_visitors'=> $uniqueVisitors,
            'avg_duration'   => $avgDuration,
            'avg_scroll'     => $avgScroll,
            'bounce_rate'    => $bounceRate,
            'today_views'    => $todayViews,
            'today_uniques'  => $todayUniques,
            'daily_series'   => array_values($dailyMap),
            'top_pages'      => $topPages,
            'top_referrers'  => $topReferrers,
            'top_utm'        => $topUtm,
            'devices'        => $deviceCounts,
            'browsers'       => $browserCounts,
            'top_boards'     => $topBoards,
            'events'         => $topEvents,
            'funnel'         => $funnel,
            'total_raw_rows' => $totalRawRows,
        ];
    }

    public static function formatDuration(int $seconds): string
    {
        if ($seconds < 60) {
            return $seconds . ' ثانیه';
        }
        $mins = intdiv($seconds, 60);
        $secs = $seconds % 60;
        return $secs > 0 ? "{$mins} دقیقه و {$secs} ثانیه" : "{$mins} دقیقه";
    }
}
