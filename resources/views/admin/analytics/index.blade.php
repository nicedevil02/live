@extends('admin.layouts.app')

@section('title', 'آمار و بازدید سایت')

@section('content')
@php
    $scope = $data['scope'];
    $range = $data['range'];
    $scopeLabels = [
        'public' => 'صفحات عمومی و فروش',
        'admin'  => 'پنل کاربران',
        'board'  => 'تابلوهای مغازه‌ها',
    ];
    $rangeLabels = [
        'today' => 'امروز',
        '7d'    => '۷ روز',
        '30d'   => '۳۰ روز',
        '90d'   => '۹۰ روز',
    ];
    $deviceLabels = [
        'mobile'  => 'موبایل',
        'desktop' => 'دسکتاپ',
        'tablet'  => 'تبلت',
        'tv'      => 'تلویزیون هوشمند',
    ];
    $eventLabels = [
        'cta_click'         => 'کلیک دکمه ثبت‌نام',
        'plan_click'        => 'کلیک تعرفه‌ها',
        'contact_click'     => 'کلیک تماس / پیام‌رسان',
        'apk_download'      => 'دانلود اپلیکیشن APK',
        'tool_used'         => 'استفاده از ابزارها',
        'register_otp_sent' => 'درخواست OTP ثبت‌نام',
        'login_otp_sent'    => 'درخواست OTP ورود',
        'tv_connect_click'  => 'کلیک اتصال تلویزیون',
    ];

    $series = $data['daily_series'] ?? [];
    $maxViews = 1;
    foreach ($series as $pt) {
        if ($pt['views'] > $maxViews) $maxViews = $pt['views'];
    }
    $chartW = 760;
    $chartH = 190;
    $padX = 24;
    $padY = 18;
    $innerW = $chartW - ($padX * 2);
    $innerH = $chartH - ($padY * 2);
    $cnt = max(1, count($series));
    $barW = max(4, min(28, (int) floor(($innerW / $cnt) * 0.62)));
    $totalDeviceViews = max(1, array_sum(array_column($data['devices'], 'views')));
    $clarityActive = $setting && $setting->activeClarityId();
@endphp

<div class="space-y-6">
    @if(session('success'))
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 border border-emerald-200 dark:border-emerald-800/50 text-emerald-800 dark:text-emerald-300 text-sm font-bold">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="px-5 py-4 rounded-2xl bg-rose-50 dark:bg-rose-900/30 border border-rose-200 dark:border-rose-800/50 text-rose-700 dark:text-rose-300 text-xs font-bold space-y-1">
            @foreach($errors->all() as $err)
                <p>{{ $err }}</p>
            @endforeach
        </div>
    @endif

    {{-- هدر + تب‌های بخش و فیلتر بازه زمانی --}}
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white">آمار و تحلیل بازدید طلالایو</h1>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $clarityActive ? 'bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/40' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300' }}">
                        {{ $clarityActive ? 'Clarity فعال' : 'Clarity منتظر شناسه' }}
                    </span>
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    ردیابی بدون IP خام و بدون شمارش ربات‌ها و بازدیدهای سوپرادمین &middot; بازه:
                    <span class="font-mono font-bold" dir="ltr">{{ $data['start_date'] }}</span> تا <span class="font-mono font-bold" dir="ltr">{{ $data['end_date'] }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @foreach($rangeLabels as $rKey => $rLabel)
                    <a href="{{ route('admin.analytics.index', ['scope' => $scope, 'range' => $rKey]) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition-colors {{ $range === $rKey ? 'bg-amber-500 text-slate-950' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}">
                        {{ $rLabel }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
            @foreach($scopeLabels as $sKey => $sLabel)
                <a href="{{ route('admin.analytics.index', ['scope' => $sKey, 'range' => $range]) }}"
                   class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border transition-colors {{ $scope === $sKey ? 'bg-slate-900 dark:bg-slate-100 text-amber-400 dark:text-slate-950 border-slate-900 dark:border-slate-100' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800' }}">
                    {{ $sLabel }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- کارت‌های کلیدی KPI --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 sm:gap-4">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block mb-1.5">بازدید صفحه</span>
            <div class="text-2xl font-black text-slate-900 dark:text-white font-mono tabular-nums">{{ number_format($data['total_views']) }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">امروز: {{ number_format($data['today_views']) }}</span>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block mb-1.5">بازدیدکننده یکتا</span>
            <div class="text-2xl font-black text-amber-600 dark:text-amber-400 font-mono tabular-nums">{{ number_format($data['unique_visitors']) }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">امروز: {{ number_format($data['today_uniques']) }}</span>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block mb-1.5">میانگین ماندگاری فعال</span>
            <div class="text-base sm:text-lg font-black text-slate-900 dark:text-white leading-snug">{{ \App\Services\AnalyticsService::formatDuration($data['avg_duration']) }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">فقط زمان دیده‌شدن تب</span>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-sm">
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block mb-1.5">میانگین عمق اسکرول</span>
            <div class="text-2xl font-black text-emerald-600 dark:text-emerald-400 font-mono tabular-nums">{{ $data['avg_scroll'] }}%</div>
            <span class="text-[11px] text-slate-400 mt-1 block">میزان پایین‌آمدن در صفحه</span>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 sm:p-5 shadow-sm col-span-2 lg:col-span-1">
            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block mb-1.5">نرخ پرش (Bounce)</span>
            <div class="text-2xl font-black text-slate-900 dark:text-white font-mono tabular-nums">{{ $data['bounce_rate'] }}%</div>
            <span class="text-[11px] text-slate-400 mt-1 block">خروج سریع زیر ۱۰ ثانیه</span>
        </div>
    </div>

    {{-- نمودار روند روزانه (SVG داخلی، بدون وابستگی خارجی) --}}
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-sm font-black text-slate-900 dark:text-white">روند بازدید روزانه ({{ $scopeLabels[$scope] }})</h2>
            <div class="flex items-center gap-4 text-[11px] font-bold text-slate-500 dark:text-slate-400">
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-amber-500"></span>بازدید کل</span>
                <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span>کاربر یکتا</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <svg viewBox="0 0 {{ $chartW }} {{ $chartH + 22 }}" class="w-full h-52" style="min-width: 420px;" role="img" aria-label="نمودار روند بازدید روزانه">
                <line x1="{{ $padX }}" y1="{{ $chartH - $padY }}" x2="{{ $chartW - $padX }}" y2="{{ $chartH - $padY }}" stroke="currentColor" class="text-slate-200 dark:text-slate-800" stroke-width="1"/>
                <line x1="{{ $padX }}" y1="{{ $padY }}" x2="{{ $chartW - $padX }}" y2="{{ $padY }}" stroke="currentColor" class="text-slate-100 dark:text-slate-800/60" stroke-width="1" stroke-dasharray="4 4"/>
                @foreach($series as $idx => $pt)
                    @php
                        $step = $innerW / $cnt;
                        $cx = $padX + ($idx * $step) + ($step / 2);
                        $hV = $pt['views'] > 0 ? max(4, (int) round(($pt['views'] / $maxViews) * $innerH)) : 0;
                        $hU = $pt['uniques'] > 0 ? max(3, (int) round(($pt['uniques'] / $maxViews) * $innerH)) : 0;
                        $yV = ($chartH - $padY) - $hV;
                        $yU = ($chartH - $padY) - $hU;
                        $showTick = ($cnt <= 14) || ($idx === 0) || ($idx === $cnt - 1) || ($idx % max(2, (int) floor($cnt / 7)) === 0);
                    @endphp
                    <g>
                        <title>{{ $pt['date'] }} | بازدید: {{ $pt['views'] }} | یکتا: {{ $pt['uniques'] }}</title>
                        @if($hV > 0)
                            <rect x="{{ round($cx - ($barW / 2), 1) }}" y="{{ $yV }}" width="{{ $barW }}" height="{{ $hV }}" rx="4" fill="#f59e0b" opacity="0.85"/>
                        @endif
                        @if($hU > 0)
                            <rect x="{{ round($cx - ($barW / 2), 1) }}" y="{{ $yU }}" width="{{ $barW }}" height="{{ $hU }}" rx="4" fill="#10b981"/>
                        @endif
                        @if($showTick)
                            <text x="{{ round($cx, 1) }}" y="{{ $chartH + 12 }}" text-anchor="middle" font-size="10" fill="currentColor" class="text-slate-500 dark:text-slate-400">{{ substr($pt['date'], 5) }}</text>
                        @endif
                    </g>
                @endforeach
            </svg>
        </div>
    </div>

    {{-- قیف تبدیل طلالایو (فقط در تب صفحات عمومی) --}}
    @if($scope === 'public')
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-black text-slate-900 dark:text-white">قیف تبدیل طلالایو (از بازدید تا خرید اشتراک)</h2>
            @php $funnelMax = max(1, (int) ($data['funnel'][0]['value'] ?? 1)); @endphp
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($data['funnel'] as $i => $step)
                    @php
                        $prevVal = $i > 0 ? (int) ($data['funnel'][$i - 1]['value'] ?? 0) : 0;
                        $convPct = ($i > 0 && $prevVal > 0) ? (int) round(($step['value'] / $prevVal) * 100) : null;
                        $barPct = min(100, (int) round(($step['value'] / max(1, $funnelMax)) * 100));
                    @endphp
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/70 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $step['label'] }}</span>
                            @if($convPct !== null)
                                <span class="text-[10px] font-black px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-800 dark:text-amber-300">{{ $convPct }}%</span>
                            @endif
                        </div>
                        <div class="text-xl font-black font-mono text-slate-900 dark:text-white">{{ number_format($step['value']) }}</div>
                        <div class="h-1.5 w-full rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
                            <div class="h-full rounded-full bg-amber-500" style="width: {{ max($step['value'] > 0 ? 4 : 0, $barPct) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- پربازدیدترین صفحات + (یا تابلوهای مغازه‌ها در تب board) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-2 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-black text-slate-900 dark:text-white">
                {{ $scope === 'board' ? 'پربازدیدترین تابلوهای مغازه‌ها' : 'پربازدیدترین صفحات' }}
            </h2>

            @if($scope === 'board' && !empty($data['top_boards']))
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-right">
                        <thead>
                            <tr class="text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800">
                                <th class="pb-2.5 font-bold">گالری</th>
                                <th class="pb-2.5 font-bold">آدرس</th>
                                <th class="pb-2.5 font-bold">بازدید</th>
                                <th class="pb-2.5 font-bold">یکتا</th>
                                <th class="pb-2.5 font-bold">ماندگاری</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($data['top_boards'] as $tb)
                                <tr>
                                    <td class="py-2.5 font-bold text-slate-900 dark:text-white">{{ $tb['name'] }}</td>
                                    <td class="py-2.5 font-mono text-amber-700 dark:text-amber-300" dir="ltr">/{{ $tb['username'] }}</td>
                                    <td class="py-2.5 font-mono font-bold">{{ number_format($tb['views']) }}</td>
                                    <td class="py-2.5 font-mono">{{ number_format($tb['uniques']) }}</td>
                                    <td class="py-2.5">{{ \App\Services\AnalyticsService::formatDuration($tb['avg_dur']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if(empty($data['top_pages']))
                <p class="text-xs text-slate-500 dark:text-slate-400 py-8 text-center">هنوز بازدیدی در این بازه زمانی ثبت نشده است.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-right">
                        <thead>
                            <tr class="text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800">
                                <th class="pb-2.5 font-bold">مسیر صفحه</th>
                                <th class="pb-2.5 font-bold">بازدید</th>
                                <th class="pb-2.5 font-bold">یکتا</th>
                                <th class="pb-2.5 font-bold">میانگین ماندگاری</th>
                                <th class="pb-2.5 font-bold">اسکرول</th>
                                <th class="pb-2.5 font-bold">پرش</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                            @foreach($data['top_pages'] as $pg)
                                <tr>
                                    <td class="py-2.5 font-mono font-semibold text-slate-800 dark:text-slate-200 truncate" style="max-width: 240px;" dir="ltr" title="{{ $pg['path'] }}">{{ $pg['path'] }}</td>
                                    <td class="py-2.5 font-mono font-bold">{{ number_format($pg['views']) }}</td>
                                    <td class="py-2.5 font-mono">{{ number_format($pg['uniques']) }}</td>
                                    <td class="py-2.5 whitespace-nowrap">{{ \App\Services\AnalyticsService::formatDuration($pg['avg_dur']) }}</td>
                                    <td class="py-2.5 font-mono">{{ $pg['avg_scroll'] }}%</td>
                                    <td class="py-2.5 font-mono">{{ $pg['bounce_pct'] }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- ستون کناری: دستگاه‌ها، مرورگرها، منابع ورودی و رویدادها --}}
        <div class="space-y-5">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-3">
                <h2 class="text-sm font-black text-slate-900 dark:text-white">دستگاه‌ها و مرورگرها</h2>
                @if(empty($data['devices']))
                    <p class="text-xs text-slate-400">داده‌ای ثبت نشده است.</p>
                @else
                    <div class="space-y-2.5">
                        @foreach($data['devices'] as $dv)
                            @php $pct = (int) round(($dv['views'] / $totalDeviceViews) * 100); @endphp
                            <div class="space-y-1 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-700 dark:text-slate-200">{{ $deviceLabels[$dv['type']] ?? $dv['type'] }}</span>
                                    <span class="font-mono text-slate-500">{{ number_format($dv['views']) }} ({{ $pct }}%)</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ max(3, $pct) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if(!empty($data['browsers']))
                    <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap gap-2">
                        @foreach($data['browsers'] as $br)
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-[11px] font-bold text-slate-700 dark:text-slate-300">
                                {{ $br['name'] }}: {{ number_format($br['views']) }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-3">
                <h2 class="text-sm font-black text-slate-900 dark:text-white">منابع ورودی و کمپین‌ها</h2>
                @if(empty($data['top_referrers']) && empty($data['top_utm']))
                    <p class="text-xs text-slate-400">ورودی‌های خارجی یا UTM هنوز ثبت نشده‌اند.</p>
                @else
                    <div class="space-y-2 text-xs">
                        @foreach($data['top_referrers'] as $rf)
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-slate-700 dark:text-slate-200 truncate" dir="ltr">{{ $rf['host'] }}</span>
                                <span class="font-mono font-bold">{{ number_format($rf['views']) }}</span>
                            </div>
                        @endforeach
                        @foreach($data['top_utm'] as $u)
                            <div class="flex items-center justify-between pt-1 border-t border-slate-100 dark:border-slate-800">
                                <span class="text-slate-700 dark:text-slate-200 truncate">{{ $u['source'] }} / {{ $u['campaign'] }}</span>
                                <span class="font-mono font-bold text-amber-600">{{ number_format($u['views']) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-3">
                <h2 class="text-sm font-black text-slate-900 dark:text-white">رویدادهای کلیدی</h2>
                @if(empty($data['events']))
                    <p class="text-xs text-slate-400">هنوز رویدادی ثبت نشده است.</p>
                @else
                    <div class="space-y-2 text-xs">
                        @foreach($data['events'] as $ev)
                            <div class="flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="font-bold text-slate-800 dark:text-slate-200 block truncate">{{ $eventLabels[$ev['name']] ?? $ev['name'] }}</span>
                                    <span class="text-[11px] text-slate-400 truncate block" dir="ltr">{{ $ev['label'] }}</span>
                                </div>
                                <span class="font-mono font-bold text-amber-600 dark:text-amber-400 shrink-0">{{ number_format($ev['count']) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- تنظیمات Microsoft Clarity و نگهداری دیتابیس --}}
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-black text-slate-900 dark:text-white">تنظیمات Microsoft Clarity و نگهداری دیتابیس</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                    برای فعال‌سازی نقشه حرارتی و ضبط ویدئوی رفتار کاربر، شناسه پروژه (Project ID) خود را از سایت Microsoft Clarity اینجا وارد کنید.
                    رکوردهای خام فعلی: <strong class="font-mono">{{ number_format($data['total_raw_rows']) }}</strong>
                </p>
            </div>
            <form method="POST" action="{{ route('admin.analytics.prune') }}" onsubmit="return confirm('رکوردهای قدیمی‌تر از بازه نگهداری خلاصه‌سازی و حذف شوند؟')">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300 cursor-pointer whitespace-nowrap">
                    خلاصه‌سازی و پاکسازی دستی
                </button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.analytics.settings') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <input type="hidden" name="range" value="{{ $range }}">
            <input type="hidden" name="scope" value="{{ $scope }}">

            <div>
                <label for="clarityProjectId" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">شناسه پروژه Clarity</label>
                <input type="text" id="clarityProjectId" name="clarity_project_id"
                       value="{{ old('clarity_project_id', $setting?->clarity_project_id) }}"
                       placeholder="مثال: ab12cd34ef"
                       dir="ltr"
                       class="w-full h-11 px-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-sm font-mono text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
            </div>

            <div>
                <label for="retentionDays" class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">نگهداری جزئیات خام (روز)</label>
                <input type="number" id="retentionDays" name="retention_days" min="14" max="180"
                       value="{{ old('retention_days', $setting?->retention_days ?? 60) }}"
                       class="w-full h-11 px-3.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 text-sm font-mono text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
            </div>

            <div class="space-y-2 text-xs font-bold text-slate-700 dark:text-slate-300">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="clarity_enabled" value="1" {{ old('clarity_enabled', $setting?->clarity_enabled) ? 'checked' : '' }} class="rounded">
                    <span>فعال‌سازی Microsoft Clarity</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="clarity_on_boards" value="1" {{ old('clarity_on_boards', $setting?->clarity_on_boards) ? 'checked' : '' }} class="rounded">
                    <span>اجرا روی تابلوهای تلویزیون</span>
                </label>
            </div>

            <div>
                <button type="submit" class="w-full h-11 px-5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs sm:text-sm cursor-pointer transition-colors">
                    ذخیره تنظیمات
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
