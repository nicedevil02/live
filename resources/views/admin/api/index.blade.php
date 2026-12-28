@extends('admin.layouts.app')

@section('title', 'وب‌سرویس نرخ خام بازار (API) - طلالایو')

@section('content')
@php
    $isApiActive = !empty($planInfo['active']);
    $isProActivePaid = $user->hasPaidActiveApiSubscription() && $user->api_tier === 'pro';
    $defaultTier = $isProActivePaid ? 'pro' : 'basic';
    $basicPlansData = $basicPlans->map(fn ($p) => [
        'id' => (int) $p->id,
        'slug' => (string) $p->slug,
        'name' => (string) $p->name,
        'duration_days' => (int) $p->duration_days,
        'price' => (int) $p->price,
        'original_price' => (int) ($p->original_price ?? $p->price),
        'badge_text' => $p->badge_text,
        'is_popular' => (bool) $p->is_popular,
        'tier' => 'basic',
        'max_keys' => (int) ($p->api_max_keys ?? 1),
        'rate_limit_per_min' => (int) ($p->api_rate_limit_per_min ?? 10),
        'daily_limit' => (int) ($p->api_daily_limit ?? 10000),
        'features' => is_array($p->features) ? $p->features : [],
    ])->values();
    $proPlansData = $proPlans->map(fn ($p) => [
        'id' => (int) $p->id,
        'slug' => (string) $p->slug,
        'name' => (string) $p->name,
        'duration_days' => (int) $p->duration_days,
        'price' => (int) $p->price,
        'original_price' => (int) ($p->original_price ?? $p->price),
        'badge_text' => $p->badge_text,
        'is_popular' => (bool) $p->is_popular,
        'tier' => 'pro',
        'max_keys' => (int) ($p->api_max_keys ?? 3),
        'rate_limit_per_min' => (int) ($p->api_rate_limit_per_min ?? 20),
        'daily_limit' => (int) ($p->api_daily_limit ?? 50000),
        'features' => is_array($p->features) ? $p->features : [],
    ])->values();
    $defaultPlanObj = ($defaultTier === 'pro' ? $proPlansData : $basicPlansData)->firstWhere('is_popular', true)
        ?? ($defaultTier === 'pro' ? $proPlansData : $basicPlansData)->first();
    $bankName = $bankInfo['bank_name'] ?? 'بانک ملی ایران';
    $bankOwner = $bankInfo['account_owner'] ?? 'بهمن شاکری';
    $bankCardRaw = preg_replace('/\D+/', '', (string) ($bankInfo['card_number'] ?? '6037997205693782'));
    $bankCardFormatted = $bankInfo['card_number_formatted'] ?? trim(chunk_split($bankCardRaw, 4, ' - '), ' -');
    $usageSeries = $usageStats['series'] ?? [];
    $maxDailyCount = max(1, (int) collect($usageSeries)->max('count'));
    $newlyCreatedKey = session('newly_created_api_key');
    $newlyCreatedKeyName = session('newly_created_api_key_name');
    $oldPlanId = (int) old('plan_id', 0);
    $restoreCardTab = !$onlineGatewaysEnabled
        || $errors->has('receipt_image')
        || $errors->has('accept_terms')
        || $errors->has('card_pan')
        || $errors->has('reference_id')
        || old('reference_id') !== null
        || old('card_pan') !== null;
@endphp

<div x-data="apiAccessPage()" class="max-w-5xl mx-auto space-y-5 pb-12">

    {{-- هدر وضعیت اشتراک وب‌سرویس --}}
    <div style="background: linear-gradient(135deg, #0f172a, #1e293b, #020617);" class="relative overflow-hidden rounded-2xl border border-slate-800/80 p-4 sm:p-5 shadow-xl">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-xl {{ $isApiActive ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border border-amber-500/30' }} flex items-center justify-center shrink-0">
                    <i data-lucide="code" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h1 class="text-base sm:text-lg font-black text-white">وب‌سرویس نرخ خام بازار (API)</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black {{ $isApiActive ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/20 text-rose-300 border border-rose-500/30' }}">
                            {{ $planInfo['label'] }}
                        </span>
                        @if($annualDiscountPercent > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-amber-500 text-slate-950">
                                {{ $annualDiscountPercent }}٪ تخفیف ویژه مشترکین سالانه تابلو
                            </span>
                        @endif
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">
                        @if($isApiActive)
                            اعتبار: <strong class="text-slate-200">{{ $planInfo['expires_jalali'] }}</strong>
                            @if($planInfo['days_remaining'] !== null)
                                <span class="mx-1 text-slate-600">•</span>
                                <span class="text-emerald-400 font-bold">{{ $planInfo['days_remaining'] }} روز باقی‌مانده</span>
                            @endif
                            <span class="mx-1 text-slate-600">•</span>
                        @endif
                        <span class="text-amber-300/90">کلیدهای API کاملاً مستقل از تلویزیون‌های متصل مغازه هستند.</span>
                    </p>
                </div>
            </div>

            <a href="#api-plans"
               class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs transition-colors shrink-0 text-center">
                {{ $isApiActive ? 'تمدید یا ارتقای پلن' : 'انتخاب پلن و فعال‌سازی' }}
            </a>
        </div>

        {{-- شاخص‌های خلاصه مصرف و سهمیه --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 mt-4 pt-4 border-t border-slate-800/80 text-xs">
            <div class="rounded-xl bg-slate-900/70 border border-slate-800 p-3">
                <div class="text-[10px] text-slate-400">کلیدهای فعال</div>
                <div class="text-base font-black text-white mt-0.5 tabular-nums" dir="ltr">
                    {{ $activeKeys->count() }} / {{ (int) ($planInfo['max_active_keys'] ?? 0) }}
                </div>
            </div>
            <div class="rounded-xl bg-slate-900/70 border border-slate-800 p-3">
                <div class="text-[10px] text-slate-400">سقف سرعت</div>
                <div class="text-base font-black text-amber-400 mt-0.5 tabular-nums">
                    {{ (int) ($planInfo['rate_limit_per_min'] ?? 0) }} <span class="text-[10px] font-bold text-slate-400">در دقیقه</span>
                </div>
            </div>
            <div class="rounded-xl bg-slate-900/70 border border-slate-800 p-3">
                <div class="text-[10px] text-slate-400">مصرف امروز</div>
                <div class="text-base font-black text-emerald-400 mt-0.5 tabular-nums">
                    {{ number_format((int) ($usageStats['today'] ?? 0)) }}
                    <span class="text-[10px] font-bold text-slate-400">از {{ number_format((int) ($planInfo['daily_limit'] ?? 0)) }}</span>
                </div>
            </div>
            <div class="rounded-xl bg-slate-900/70 border border-slate-800 p-3">
                <div class="text-[10px] text-slate-400">مصرف ۷ روز اخیر</div>
                <div class="text-base font-black text-slate-100 mt-0.5 tabular-nums">
                    {{ number_format((int) ($usageStats['last_7_days'] ?? 0)) }} <span class="text-[10px] font-bold text-slate-400">درخواست</span>
                </div>
            </div>
        </div>
    </div>

    {{-- اعلان‌های سیستم --}}
    @if(session('success'))
        <div class="rounded-xl bg-emerald-500/15 border border-emerald-500/35 p-3.5 text-emerald-800 dark:text-emerald-200 text-xs font-bold flex items-center gap-2.5">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-rose-500/15 border border-rose-500/35 p-3.5 text-rose-800 dark:text-rose-200 text-xs font-bold flex items-center gap-2.5">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if($errors->any())
        <div class="rounded-xl bg-rose-500/15 border border-rose-500/35 p-3.5 text-rose-800 dark:text-rose-200 text-xs space-y-1">
            @foreach($errors->all() as $err)
                <div class="flex items-center gap-2 font-bold">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 shrink-0"></i>
                    <span>{{ $err }}</span>
                </div>
            @endforeach
        </div>
    @endif

    {{-- نمایش یک‌باره کلید جدید ساخته‌شده --}}
    @if($newlyCreatedKey)
        <div class="rounded-2xl border-2 border-emerald-500/60 bg-emerald-500/10 p-4 sm:p-5 space-y-3">
            <div class="flex items-center gap-2 text-emerald-800 dark:text-emerald-300 font-black text-sm">
                <i data-lucide="key" class="w-5 h-5 shrink-0"></i>
                <span>کلید دسترسی جدید «{{ $newlyCreatedKeyName }}» (فقط یک‌بار نمایش داده می‌شود)</span>
            </div>
            <p class="text-xs text-slate-700 dark:text-slate-300 leading-relaxed">
                این کلید به صورت هش‌شده ذخیره می‌شود و پس از بستن یا رفرش صفحه دیگر قابل مشاهده نخواهد بود. همین الان آن را کپی کرده و در جای امن نگهداری کنید.
            </p>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <input type="text"
                       readonly
                       value="{{ $newlyCreatedKey }}"
                       dir="ltr"
                       id="newly-created-api-key"
                       class="flex-1 font-mono text-xs sm:text-sm font-bold px-3.5 py-2.5 rounded-xl bg-white dark:bg-slate-950 border border-emerald-500/40 text-slate-900 dark:text-emerald-300 select-all">
                <button type="button"
                        @click="copyText(@js($newlyCreatedKey), 'key')"
                        class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer shrink-0">
                    <i data-lucide="copy" class="w-4 h-4"></i>
                    <span x-text="copiedTag === 'key' ? 'کپی شد ✓' : 'کپی کلید'"></span>
                </button>
            </div>
        </div>
    @endif

    {{-- مدیریت کلیدهای دسترسی --}}
    <section class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h2 class="text-sm font-black text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="key" class="w-4 h-4 text-amber-500"></i>
                    <span>مدیریت کلیدهای دسترسی (API Keys)</span>
                </h2>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                    کلیدها با پیشوند <code class="font-mono text-amber-600 dark:text-amber-400">tl_live_</code> صادر می‌شوند و از نمایشگر تلویزیون مغازه جدا هستند.
                </p>
            </div>
            @if($isApiActive)
                <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400 tabular-nums">
                    ظرفیت استفاده‌شده: {{ $activeKeys->count() }} از {{ (int) $planInfo['max_active_keys'] }} کلید
                </span>
            @endif
        </div>

        @if(!$isApiActive)
            <div class="rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-dashed border-slate-300 dark:border-slate-700 p-5 text-center space-y-2.5">
                <div class="w-10 h-10 rounded-xl bg-amber-500/15 text-amber-500 flex items-center justify-center mx-auto">
                    <i data-lucide="lock" class="w-5 h-5"></i>
                </div>
                <div class="text-xs font-black text-slate-800 dark:text-slate-100">
                    {{ $planInfo['reason'] ?? 'برای ساخت کلید API ابتدا یکی از پلن‌های پایه یا حرفه‌ای را فعال کنید.' }}
                </div>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 max-w-md mx-auto leading-relaxed">
                    کاربرانی که اشتراک سالانه فعال تابلوی تلویزیون دارند، علاوه بر دسترسی محدود هدیه (۵ درخواست در دقیقه)، از ۲۰٪ تخفیف خودکار روی تمام پلن‌های API بهره‌مند می‌شوند.
                </p>
                <a href="#api-plans" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs transition-colors">
                    <span>مشاهده پلن‌ها و قیمت</span>
                    <span>&larr;</span>
                </a>
            </div>
        @else
            {{-- فرم ساخت کلید جدید --}}
            @if($activeKeys->count() < (int) $planInfo['max_active_keys'])
                <form action="{{ route('admin.api.keys.store') }}" method="POST" class="rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/70 p-4 space-y-3">
                    @csrf
                    <div class="text-xs font-black text-slate-800 dark:text-slate-100">ساخت کلید جدید</div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div class="{{ !empty($planInfo['allow_whitelist']) ? '' : 'md:col-span-2' }}">
                            <label for="newKeyName" class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">نام کلید (الزامی):</label>
                            <input id="newKeyName"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   maxlength="80"
                                   placeholder="مثلاً: سایت اصلی فروشگاه"
                                   class="w-full px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
                        </div>

                        @if(!empty($planInfo['allow_whitelist']))
                            <div>
                                <label for="newKeyIps" class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">محدودیت IP / CIDR (اختیاری):</label>
                                <input id="newKeyIps"
                                       type="text"
                                       name="allowed_ips"
                                       value="{{ old('allowed_ips') }}"
                                       dir="ltr"
                                       placeholder="185.10.20.30, 10.0.0.0/24"
                                       class="w-full font-mono px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
                            </div>
                            <div>
                                <label for="newKeyDomains" class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">محدودیت دامنه Origin/Referer (اختیاری):</label>
                                <input id="newKeyDomains"
                                       type="text"
                                       name="allowed_domains"
                                       value="{{ old('allowed_domains') }}"
                                       dir="ltr"
                                       placeholder="example.ir, shop.example.ir"
                                       class="w-full font-mono px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
                            </div>
                        @else
                            <div class="flex items-end">
                                <button type="submit" class="w-full px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs transition-colors cursor-pointer">
                                    ایجاد کلید دسترسی
                                </button>
                            </div>
                        @endif
                    </div>

                    @if(!empty($planInfo['allow_whitelist']))
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-1">
                            <span class="text-[10px] text-slate-500 dark:text-slate-400">
                                خالی گذاشتن IP و دامنه به معنی مجاز بودن همه مبدأها است. محدودیت دامنه برای مرورگرها اعمال می‌شود؛ برای اتصال سروربه‌سرور حتماً IP ثابت سرور را ثبت کنید.
                            </span>
                            <button type="submit" class="px-5 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs transition-colors cursor-pointer shrink-0">
                                ایجاد کلید دسترسی
                            </button>
                        </div>
                    @endif
                </form>
            @else
                <div class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-3 text-xs text-amber-800 dark:text-amber-300 font-bold">
                    سقف کلیدهای فعال پلن فعلی ({{ (int) $planInfo['max_active_keys'] }} کلید) تکمیل است. برای ساخت کلید جدید، یکی از کلیدهای قبلی را لغو کنید یا پلن خود را به حرفه‌ای ارتقا دهید.
                </div>
            @endif

            {{-- فهرست کلیدهای فعال --}}
            @if($activeKeys->isEmpty())
                <div class="py-4 text-center text-xs text-slate-500 dark:text-slate-400">
                    هنوز کلیدی نساخته‌اید؛ از فرم بالا اولین کلید خود را ایجاد کنید.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($activeKeys as $k)
                        @php
                            $todayCnt = (int) ($todayUsageByKey[$k->id] ?? 0);
                        @endphp
                        <div class="rounded-xl border border-slate-200 dark:border-slate-700/80 bg-white dark:bg-slate-900 p-4 space-y-3">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                                <div class="space-y-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-xs font-black text-slate-900 dark:text-white">{{ $k->name }}</span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $k->is_active ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30' }}">
                                            {{ $k->is_active ? 'فعال' : 'مسدودشده توسط مدیریت' }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-3 flex-wrap text-[11px] text-slate-500 dark:text-slate-400">
                                        <code dir="ltr" class="font-mono font-bold text-amber-600 dark:text-amber-400">{{ $k->key_prefix }}</code>
                                        <span>امروز: <strong class="text-slate-800 dark:text-slate-200 tabular-nums">{{ number_format($todayCnt) }}</strong></span>
                                        <span>کل: <strong class="text-slate-800 dark:text-slate-200 tabular-nums">{{ number_format((int) $k->total_requests) }}</strong></span>
                                        <span>آخرین مصرف: <strong class="text-slate-700 dark:text-slate-300">{{ $k->last_used_at ? \App\Models\User::toJalali($k->last_used_at) : 'هنوز مصرف نشده' }}</strong></span>
                                    </div>
                                    @if(!empty($k->allowed_ip_list) || !empty($k->allowed_domain_list))
                                        <div class="flex items-center gap-2 flex-wrap pt-1 text-[10px]">
                                            @if(!empty($k->allowed_ip_list))
                                                <span dir="ltr" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono text-slate-600 dark:text-slate-300">IP: {{ implode(', ', $k->allowed_ip_list) }}</span>
                                            @endif
                                            @if(!empty($k->allowed_domain_list))
                                                <span dir="ltr" class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-mono text-slate-600 dark:text-slate-300">Domain: {{ implode(', ', $k->allowed_domain_list) }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 flex-wrap shrink-0">
                                    <button type="button"
                                            @click="editingKeyId = (editingKeyId === {{ $k->id }} ? null : {{ $k->id }})"
                                            class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 font-bold text-[11px] cursor-pointer">
                                        ویرایش
                                    </button>
                                    <form action="{{ route('admin.api.keys.regenerate', $k->id) }}" method="POST" @submit="if (!confirm('کلید قبلی بلافاصله از کار می‌افتد و کلید جدید صادر می‌شود. ادامه می‌دهید؟')) $event.preventDefault()">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-500/15 hover:bg-amber-500/25 text-amber-700 dark:text-amber-300 font-bold text-[11px] cursor-pointer">
                                            بازسازی کلید
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.api.keys.revoke', $k->id) }}" method="POST" @submit="if (!confirm('آیا از لغو دائمی این کلید اطمینان دارید؟ تلویزیون‌های متصل بدون تغییر باقی می‌مانند.')) $event.preventDefault()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-700 dark:text-rose-300 font-bold text-[11px] cursor-pointer">
                                            لغو
                                        </button>
                                    </form>
                                </div>
                            </div>

                            {{-- پنل ویرایش نام و لیست مجاز --}}
                            <form x-show="editingKeyId === {{ $k->id }}" x-cloak action="{{ route('admin.api.keys.update', $k->id) }}" method="POST" class="pt-3 border-t border-slate-100 dark:border-slate-800 grid grid-cols-1 md:grid-cols-3 gap-3">
                                @csrf
                                @method('PUT')
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-500 mb-1">نام کلید</label>
                                    <input type="text" name="name" value="{{ $k->name }}" required maxlength="80" class="w-full px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white">
                                </div>
                                @if(!empty($planInfo['allow_whitelist']))
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1">لیست IP / CIDR مجاز</label>
                                        <input type="text" name="allowed_ips" value="{{ implode(', ', $k->allowed_ip_list) }}" dir="ltr" class="w-full font-mono px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-500 mb-1">لیست دامنه‌های مجاز</label>
                                        <input type="text" name="allowed_domains" value="{{ implode(', ', $k->allowed_domain_list) }}" dir="ltr" class="w-full font-mono px-3 py-2 rounded-lg bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white">
                                    </div>
                                @endif
                                <div class="md:col-span-3 flex items-center justify-end gap-2">
                                    <button type="button" @click="editingKeyId = null" class="px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-bold cursor-pointer">انصراف</button>
                                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-black cursor-pointer">ذخیره تغییرات</button>
                                </div>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif

        {{-- نمودار ساده مصرف ۷ روز اخیر --}}
        @if(!empty($usageSeries))
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 space-y-2">
                <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400">نمودار درخواست‌های ۷ روز اخیر</div>
                <div class="grid grid-cols-7 gap-2 items-end h-20 pt-2">
                    @foreach($usageSeries as $pt)
                        @php
                            $pct = $pt['count'] > 0 ? max(10, (int) round(($pt['count'] / $maxDailyCount) * 100)) : 4;
                        @endphp
                        <div class="flex flex-col items-center gap-1 h-full justify-end">
                            <div class="text-[9px] font-bold text-slate-500 dark:text-slate-400 tabular-nums">{{ number_format($pt['count']) }}</div>
                            <div class="w-full max-w-[36px] rounded-t-md {{ $pt['count'] > 0 ? 'bg-amber-500' : 'bg-slate-200 dark:bg-slate-800' }}" style="height: {{ $pct }}%;" title="{{ $pt['date'] }}: {{ number_format($pt['count']) }} درخواست"></div>
                            <div class="text-[9px] text-slate-400 truncate max-w-full">{{ \Illuminate\Support\Str::afterLast($pt['date'], '/') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    {{-- بخش انتخاب و خرید پلن‌های وب‌سرویس --}}
    <section id="api-plans" class="space-y-4 scroll-mt-6">
        <div class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-black text-slate-900 dark:text-white flex items-center gap-2">
                        <span class="w-5 h-5 rounded-lg bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-[11px] font-black">۱</span>
                        <span>انتخاب سطح و دوره اشتراک وب‌سرویس (API)</span>
                    </h2>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                        فقط نرخ‌های خام بازار (طلا، سکه، مثقال، انس جهانی و تتر). بدون فرمول سود اختصاصی مغازه.
                    </p>
                </div>

                <div class="grid grid-cols-2 p-1 rounded-xl bg-slate-100 dark:bg-slate-800/80 gap-1 shrink-0">
                    <button type="button"
                            @click="switchTier('basic')"
                            :class="selectedTier === 'basic' ? 'bg-amber-500 text-slate-950 font-black shadow-sm' : 'text-slate-600 dark:text-slate-300 font-bold hover:text-slate-900 dark:hover:text-white'"
                            class="px-4 py-2 rounded-lg text-xs transition-all cursor-pointer">
                        API پایه (۱۰/دقیقه)
                    </button>
                    <button type="button"
                            @click="switchTier('pro')"
                            :class="selectedTier === 'pro' ? 'bg-amber-500 text-slate-950 font-black shadow-sm' : 'text-slate-600 dark:text-slate-300 font-bold hover:text-slate-900 dark:hover:text-white'"
                            class="px-4 py-2 rounded-lg text-xs transition-all cursor-pointer">
                        API حرفه‌ای (۲۰/دقیقه)
                    </button>
                </div>
            </div>

            @if($isProActivePaid)
                <div x-show="selectedTier === 'basic'" x-cloak class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-3 text-xs text-amber-800 dark:text-amber-300 font-bold">
                    اشتراک حرفه‌ای (Pro) شما هم‌اکنون فعال است؛ در صورت خرید پلن پایه، مدت جدید بدون کاهش سطح روی اعتبار حرفه‌ای فعلی تمدید می‌شود.
                </div>
            @endif

            @if($annualDiscountPercent > 0)
                <div class="rounded-xl bg-emerald-500/10 border border-emerald-500/30 p-3 text-xs text-emerald-800 dark:text-emerald-300 font-bold flex items-center gap-2">
                    <i data-lucide="badge-percent" class="w-4 h-4 shrink-0"></i>
                    <span>چون اشتراک سالانه تابلو شما فعال است، {{ $annualDiscountPercent }}٪ تخفیف خودکار روی تمام پلن‌های زیر محاسبه می‌شود.</span>
                </div>
            @endif

            {{-- کارت‌های دوره‌ای --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                <template x-for="plan in currentTierPlans" :key="plan.id">
                    <button type="button"
                            @click="selectPlan(plan)"
                            class="relative text-right p-3.5 rounded-xl border transition-all cursor-pointer flex flex-col gap-1"
                            :class="selectedPlan && selectedPlan.id === plan.id
                                ? 'bg-amber-500 text-slate-950 border-amber-500 shadow-md shadow-amber-500/20'
                                : 'bg-slate-50 dark:bg-slate-800/50 border-slate-200 dark:border-slate-700 hover:border-amber-500/50 text-slate-900 dark:text-white'">
                        <template x-if="plan.badge_text">
                            <span class="absolute -top-2.5 left-2 px-1.5 py-0.5 rounded-full text-[9px] font-black"
                                  :class="plan.is_popular ? 'bg-rose-500 text-white' : 'bg-slate-900 text-amber-400'"
                                  x-text="plan.badge_text"></span>
                        </template>
                        <div class="text-xs font-black" x-text="periodLabel(plan.duration_days)"></div>
                        <template x-if="annualDiscountPercent > 0">
                            <div class="text-[10px] line-through opacity-65 tabular-nums" x-text="formatNumber(plan.price) + ' ت'"></div>
                        </template>
                        <template x-if="annualDiscountPercent === 0 && plan.original_price > plan.price">
                            <div class="text-[10px] line-through opacity-65 tabular-nums" x-text="formatNumber(plan.original_price) + ' ت'"></div>
                        </template>
                        <div class="text-sm sm:text-base font-black tabular-nums" x-text="formatNumber(discountedPlanPrice(plan.price)) + ' تومان'"></div>
                        <div class="text-[10px] opacity-80 tabular-nums" x-text="'معادل ماهانه ' + formatNumber(Math.round(discountedPlanPrice(plan.price) / (plan.duration_days / 30))) + ' ت'"></div>
                    </button>
                </template>
            </div>

            {{-- خلاصه امکانات پلن انتخابی --}}
            <div x-show="selectedPlan" class="rounded-xl bg-slate-50 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-5 gap-y-1.5">
                    <template x-for="feat in (selectedPlan ? selectedPlan.features : [])" :key="feat">
                        <li class="flex items-center gap-1.5 text-slate-700 dark:text-slate-200">
                            <i data-lucide="check" class="w-3.5 h-3.5 text-emerald-500 shrink-0"></i>
                            <span x-text="feat"></span>
                        </li>
                    </template>
                </ul>
                <div class="text-left shrink-0 text-[11px] text-slate-500 dark:text-slate-400">
                    <div>انقضای جدید API پس از خرید:</div>
                    <div class="font-black text-emerald-600 dark:text-emerald-400 mt-0.5 tabular-nums" x-text="selectedPlanNewExpiry"></div>
                </div>
            </div>

            {{-- انتخاب روش پرداخت --}}
            <div class="pt-2 space-y-3 border-t border-slate-100 dark:border-slate-800">
                <div class="text-xs font-black text-slate-800 dark:text-slate-200 flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded-lg bg-amber-500/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-[11px] font-black">۲</span>
                    <span>روش پرداخت</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <button type="button"
                            @click="switchPaymentMethod('online')"
                            :class="paymentMethod === 'online' ? 'bg-amber-500 text-slate-950 border-amber-500 font-black ring-2 ring-amber-500/25' : 'bg-slate-50 dark:bg-slate-800/70 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 font-bold'"
                            class="p-3 rounded-xl border text-right flex items-center justify-between gap-2 cursor-pointer transition-all text-xs">
                        <span>پرداخت آنلاین شتاب (زیبال)</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full {{ $onlineGatewaysEnabled ? 'bg-emerald-600 text-white' : 'bg-slate-900 text-amber-400' }}">
                            {{ $onlineGatewaysEnabled ? 'فعال' : 'غیرفعال' }}
                        </span>
                    </button>
                    <button type="button"
                            @click="switchPaymentMethod('card')"
                            :class="paymentMethod === 'card' ? 'bg-amber-500 text-slate-950 border-amber-500 font-black ring-2 ring-amber-500/25' : 'bg-slate-50 dark:bg-slate-800/70 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700 font-bold'"
                            class="p-3 rounded-xl border text-right flex items-center justify-between gap-2 cursor-pointer transition-all text-xs">
                        <span>واریز کارت به کارت ({{ $bankName }})</span>
                        <span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-900 text-amber-400">{{ $bankOwner }}</span>
                    </button>
                </div>
            </div>

            {{-- کادر کد تخفیف مشترک --}}
            <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3 border border-slate-200 dark:border-slate-700/60 space-y-2">
                <label for="apiCouponInput" class="flex items-center gap-1.5 text-xs font-bold text-slate-800 dark:text-slate-100">
                    <i data-lucide="ticket-percent" class="w-3.5 h-3.5 text-amber-500"></i>
                    <span>کد تخفیف (اختیاری)</span>
                </label>
                <div class="flex gap-2">
                    <input id="apiCouponInput"
                           type="text"
                           x-model="inputCouponCode"
                           :disabled="couponApplied"
                           placeholder="مثلاً TALALIVE10"
                           dir="ltr"
                           class="flex-1 uppercase font-mono text-xs px-3 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-amber-500">
                    <button type="button"
                            @click="applyCoupon()"
                            :disabled="couponLoading || couponApplied || !inputCouponCode.trim()"
                            class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs disabled:opacity-50 cursor-pointer shrink-0">
                        <span x-show="!couponLoading && !couponApplied">اعمال</span>
                        <span x-show="couponLoading">بررسی...</span>
                        <span x-show="couponApplied">اعمال شد</span>
                    </button>
                    <button type="button"
                            x-show="couponApplied"
                            @click="removeCoupon()"
                            class="px-3 py-2 rounded-xl bg-rose-500/15 text-rose-600 dark:text-rose-300 text-xs font-bold cursor-pointer shrink-0">
                        حذف
                    </button>
                </div>
                <div x-show="couponMessage" class="text-[11px] font-bold" :class="couponSuccess ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'" x-text="couponMessage"></div>
            </div>

            {{-- خلاصه فاکتور --}}
            <div x-show="selectedPlan" class="rounded-xl bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700/60 p-3.5 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500 dark:text-slate-400">مبلغ پایه پلن (<span x-text="selectedPlan ? selectedPlan.name : ''"></span>):</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100 tabular-nums" x-text="formatNumber(basePrice) + ' تومان'"></span>
                </div>
                <div x-show="annualDiscountAmount > 0" class="flex items-center justify-between text-emerald-600 dark:text-emerald-400 font-bold">
                    <span>تخفیف خودکار {{ $annualDiscountPercent }}٪ مشترکین سالانه تابلو:</span>
                    <span class="tabular-nums">- <span x-text="formatNumber(annualDiscountAmount)"></span> تومان</span>
                </div>
                <div x-show="couponDiscountAmount > 0" class="flex items-center justify-between text-emerald-600 dark:text-emerald-400 font-bold">
                    <span>کد تخفیف (<span class="font-mono" x-text="appliedCouponCode"></span>):</span>
                    <span class="tabular-nums">- <span x-text="formatNumber(couponDiscountAmount)"></span> تومان</span>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-200 dark:border-slate-700">
                    <span class="font-black text-slate-900 dark:text-white">مبلغ نهایی قابل پرداخت:</span>
                    <span class="text-lg font-black text-amber-600 dark:text-amber-400 tabular-nums">
                        <span x-text="formatNumber(paymentMethod === 'online' ? onlineFinalPrice : finalPrice)"></span>
                        <span class="text-[11px] font-bold text-slate-500">تومان</span>
                    </span>
                </div>
            </div>

            {{-- فرم آنلاین زیبال --}}
            <div x-show="paymentMethod === 'online'" x-cloak>
                @if($onlineGatewaysEnabled)
                    <form action="{{ route('admin.subscription.review') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <input type="hidden" name="plan_id" :value="selectedPlan ? selectedPlan.id : ''">
                        <input type="hidden" name="coupon_code" :value="appliedCouponCode || inputCouponCode.trim()">
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">
                            در صفحه بعد پیش‌فاکتور نهایی و قوانین را بررسی کرده و به درگاه امن زیبال منتقل می‌شوید.
                        </p>
                        <button type="submit"
                                :disabled="!selectedPlan || couponLoading"
                                class="w-full sm:w-auto px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs shadow-md shadow-amber-500/20 cursor-pointer disabled:opacity-50 shrink-0">
                            مشاهده پیش‌فاکتور و پرداخت &larr;
                        </button>
                    </form>
                @else
                    <div class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-3.5 text-xs text-amber-800 dark:text-amber-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span>درگاه آنلاین زیبال در حال حاضر غیرفعال است. لطفاً از روش کارت‌به‌کارت استفاده کنید.</span>
                        <button type="button" @click="switchPaymentMethod('card')" class="px-4 py-2 rounded-lg bg-amber-500 text-slate-950 font-black text-xs cursor-pointer shrink-0">کارت‌به‌کارت</button>
                    </div>
                @endif
            </div>

            {{-- فرم کارت به کارت --}}
            <div x-show="paymentMethod === 'card'" x-cloak class="space-y-4">
                <div class="rounded-2xl bg-gradient-to-r from-amber-500 via-amber-500 to-yellow-500 text-slate-950 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-black">{{ $bankName }} ({{ $bankOwner }})</div>
                        <div dir="ltr" class="font-mono font-black text-base sm:text-lg tracking-widest mt-0.5">{{ $bankCardFormatted }}</div>
                    </div>
                    <button type="button"
                            @click="copyText(@js($bankCardRaw), 'card')"
                            class="px-4 py-2.5 rounded-xl bg-slate-950 text-amber-400 font-black text-xs cursor-pointer shrink-0">
                        <span x-text="copiedTag === 'card' ? 'شماره کارت کپی شد ✓' : 'کپی شماره کارت'"></span>
                    </button>
                </div>

                <form action="{{ route('admin.subscription.submit-receipt') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      @submit="handleCardSubmit($event)"
                      class="space-y-3">
                    @csrf
                    <input type="hidden" name="plan_id" :value="selectedPlan ? selectedPlan.id : ''">
                    <input type="hidden" name="coupon_code" :value="appliedCouponCode || inputCouponCode.trim()">

                    <div>
                        <input type="file" name="receipt_image" id="api_receipt_file_input" accept="image/*,application/pdf" @change="handleFileChange($event)" class="hidden">
                        <div @click="document.getElementById('api_receipt_file_input').click()"
                             class="border border-dashed border-slate-300 dark:border-slate-700 hover:border-amber-500 rounded-xl p-4 text-center cursor-pointer transition-colors bg-slate-50 dark:bg-slate-800/40">
                            <div class="text-xs font-black text-slate-800 dark:text-slate-200" x-text="receiptFileName ? ('فایل انتخاب‌شده: ' + receiptFileName) : 'کلیک برای انتخاب تصویر یا PDF فیش واریزی'"></div>
                            <div class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">JPG، PNG، WEBP یا PDF (حداکثر ۵ مگابایت)</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">شماره پیگیری (اختیاری)</label>
                            <input type="text" name="reference_id" value="{{ old('reference_id') }}" dir="ltr" placeholder="123456" class="w-full font-mono text-xs px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">۴ رقم آخر کارت شما (اختیاری)</label>
                            <input type="text" name="card_pan" value="{{ old('card_pan') }}" maxlength="4" dir="ltr" placeholder="6037" class="w-full font-mono text-xs px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div class="rounded-xl bg-amber-500/10 border border-amber-500/30 p-3 text-[11px] text-amber-900 dark:text-amber-200 leading-relaxed">
                        <strong>شرایط اختصاصی وب‌سرویس (API):</strong> خروجی فقط نرخ خام بازار است و هرگونه بازفروش، اشتراک‌گذاری کلید یا بازنشر عمومی نرخ‌ها بدون مجوز کتبی ممنوع است.
                    </div>

                    <div style="max-height: 160px;" class="overflow-y-auto rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60 p-3">
                        @include('partials.terms-content', ['compact' => true])
                    </div>

                    <label for="apiAcceptCardTerms" class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer">
                        <input id="apiAcceptCardTerms" type="checkbox" name="accept_terms" value="1" x-model="acceptedCardTerms" required class="mt-0.5 w-4 h-4 accent-amber-500 shrink-0 cursor-pointer">
                        <span class="text-xs font-bold text-slate-800 dark:text-slate-100">قوانین و شرایط بالا را مطالعه کرده و می‌پذیرم.</span>
                    </label>

                    <div x-show="cardFormError" x-cloak class="rounded-xl bg-rose-500/15 border border-rose-500/30 p-2.5 text-rose-700 dark:text-rose-300 text-xs font-bold" x-text="cardFormError"></div>

                    <button type="submit"
                            :disabled="!hasReceiptFile || !acceptedCardTerms || isSubmitting"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-text="isSubmitting ? 'در حال ثبت فیش...' : 'ثبت فیش کارت‌به‌کارت برای فعال‌سازی API'"></span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- مستندات فنی و تست زنده --}}
    <section class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100 dark:border-slate-800">
            <div>
                <h2 class="text-sm font-black text-slate-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="terminal" class="w-4 h-4 text-amber-500"></i>
                    <span>مستندات فنی و تست زنده</span>
                </h2>
                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                    ارسال کلید فقط از طریق هدر <code class="font-mono">Authorization: Bearer</code> یا <code class="font-mono">X-API-Key</code> مجاز است (پارامتر URL پذیرفته نمی‌شود).
                </p>
            </div>
            <button type="button"
                    @click="runLiveTest()"
                    :disabled="testing"
                    class="px-4 py-2 rounded-xl bg-slate-900 dark:bg-amber-500 hover:opacity-90 text-white dark:text-slate-950 font-black text-xs cursor-pointer disabled:opacity-50 shrink-0">
                <span x-text="testing ? 'در حال دریافت نرخ...' : 'تست زنده API'"></span>
            </button>
        </div>

        <div class="rounded-xl bg-slate-950 text-slate-100 p-3.5 text-xs font-mono flex flex-col sm:flex-row sm:items-center justify-between gap-2" dir="ltr">
            <div class="flex items-center gap-2 overflow-x-auto">
                <span class="px-2 py-0.5 rounded bg-emerald-600 text-white font-black text-[10px]">GET</span>
                <span class="text-amber-300">https://talalive.ir/api/v1/rates</span>
            </div>
            <button type="button" @click="copyText('https://talalive.ir/api/v1/rates', 'endpoint')" class="px-3 py-1 rounded bg-slate-800 hover:bg-slate-700 text-[11px] font-sans cursor-pointer shrink-0">
                <span x-text="copiedTag === 'endpoint' ? 'کپی شد' : 'کپی آدرس'"></span>
            </button>
        </div>

        {{-- نتیجه تست زنده --}}
        <div x-show="testResult !== null" x-cloak class="space-y-1.5">
            <div class="text-[11px] font-bold" :class="testOk ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'" x-text="testStatusText"></div>
            <pre dir="ltr" class="rounded-xl bg-slate-950 text-emerald-300 p-4 text-[11px] font-mono overflow-x-auto max-h-72 leading-relaxed" x-text="testResult"></pre>
        </div>

        {{-- تب‌های نمونه کد --}}
        <div class="space-y-2">
            <div class="flex items-center gap-1.5 flex-wrap">
                <template x-for="lang in ['curl', 'php', 'js', 'python']" :key="lang">
                    <button type="button"
                            @click="codeTab = lang"
                            :class="codeTab === lang ? 'bg-amber-500 text-slate-950 font-black' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold'"
                            class="px-3 py-1.5 rounded-lg text-[11px] uppercase cursor-pointer"
                            x-text="lang === 'js' ? 'JavaScript' : lang"></button>
                </template>
                <button type="button"
                        @click="copyText(currentSnippet, 'snippet')"
                        class="mr-auto px-3 py-1.5 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 text-[11px] font-bold cursor-pointer">
                    <span x-text="copiedTag === 'snippet' ? 'کد کپی شد ✓' : 'کپی کد'"></span>
                </button>
            </div>
            <pre dir="ltr" class="rounded-xl bg-slate-950 text-slate-200 p-4 text-[11px] font-mono overflow-x-auto leading-relaxed" x-text="currentSnippet"></pre>
        </div>

        {{-- جدول فیلدهای خروجی خام --}}
        <div class="overflow-x-auto pt-2">
            <table class="w-full text-right text-xs">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 text-[11px]">
                        <th class="py-2 px-2">مسیر فیلد</th>
                        <th class="py-2 px-2">عنوان</th>
                        <th class="py-2 px-2">واحد</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/70 text-[11px]">
                    <tr><td class="py-2 px-2 font-mono" dir="ltr">data.gold.gram_18k</td><td class="py-2 px-2">طلای ۱۸ عیار (گرم)</td><td class="py-2 px-2">تومان</td></tr>
                    <tr><td class="py-2 px-2 font-mono" dir="ltr">data.gold.gram_24k</td><td class="py-2 px-2">طلای ۲۴ عیار (گرم)</td><td class="py-2 px-2">تومان</td></tr>
                    <tr><td class="py-2 px-2 font-mono" dir="ltr">data.gold.mesghal_17k</td><td class="py-2 px-2">مظنه مثقال ۱۷ عیار</td><td class="py-2 px-2">تومان</td></tr>
                    <tr><td class="py-2 px-2 font-mono" dir="ltr">data.gold.ounce_global</td><td class="py-2 px-2">انس جهانی طلا</td><td class="py-2 px-2">دلار</td></tr>
                    <tr><td class="py-2 px-2 font-mono" dir="ltr">data.coins.emami / bahar / half / quarter / gerami</td><td class="py-2 px-2">انواع سکه تمام، بهار، نیم، ربع و گرمی</td><td class="py-2 px-2">تومان</td></tr>
                    <tr><td class="py-2 px-2 font-mono" dir="ltr">data.commodities.usdt</td><td class="py-2 px-2">تتر (دلار دیجیتال)</td><td class="py-2 px-2">تومان</td></tr>
                    <tr><td class="py-2 px-2 font-mono" dir="ltr">data.commodities.oil_brent / silver_ounce / global_mesghal</td><td class="py-2 px-2">نفت برنت، انس نقره و مظنه جهانی طلا</td><td class="py-2 px-2">دلار / تومان</td></tr>
                </tbody>
            </table>
        </div>
        <div class="text-[11px] text-slate-500 dark:text-slate-400">
            هدرهای کنترلی پاسخ: <code class="font-mono" dir="ltr">X-RateLimit-Limit</code>، <code class="font-mono" dir="ltr">X-RateLimit-Remaining</code>، <code class="font-mono" dir="ltr">X-RateLimit-Daily-Limit</code>، <code class="font-mono" dir="ltr">X-RateLimit-Daily-Remaining</code> و در خطای <code class="font-mono">429</code> هدر <code class="font-mono" dir="ltr">Retry-After</code>.
        </div>
    </section>

    {{-- سوابق پرداخت‌های API --}}
    <section class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 shadow-sm space-y-3">
        <h2 class="text-sm font-black text-slate-900 dark:text-white flex items-center gap-2">
            <i data-lucide="history" class="w-4 h-4 text-amber-500"></i>
            <span>سوابق فاکتورهای وب‌سرویس (API)</span>
        </h2>

        @if($apiPayments->isEmpty())
            <div class="py-4 text-center text-xs text-slate-500 dark:text-slate-400">
                هنوز فاکتوری برای خرید وب‌سرویس ثبت نشده است.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 text-[11px]">
                            <th class="py-2 px-2">فاکتور</th>
                            <th class="py-2 px-2">بسته</th>
                            <th class="py-2 px-2">مبلغ</th>
                            <th class="py-2 px-2">تاریخ</th>
                            <th class="py-2 px-2 text-center">وضعیت</th>
                            <th class="py-2 px-2 text-center">مشاهده</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/70">
                        @foreach($apiPayments as $p)
                            <tr>
                                <td class="py-2.5 px-2 font-mono font-bold" dir="ltr">{{ $p->invoice_no }}</td>
                                <td class="py-2.5 px-2 font-bold">{{ $p->plan_name ?: ($p->plan?->name ?? 'وب‌سرویس API') }}</td>
                                <td class="py-2.5 px-2 font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ number_format((int) $p->amount) }} ت</td>
                                <td class="py-2.5 px-2 text-slate-500 font-mono text-[11px]">{{ $p->created_at ? \App\Models\User::toJalali($p->created_at) : '---' }}</td>
                                <td class="py-2.5 px-2 text-center">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black border {{ $p->status_badge_class }}">{{ $p->status_label }}</span>
                                </td>
                                <td class="py-2.5 px-2 text-center">
                                    <a href="{{ route('admin.subscription.invoice', $p->id) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-[11px]">فاکتور</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>

<script>
function apiAccessPage() {
    return {
        basicPlans: @json($basicPlansData),
        proPlans: @json($proPlansData),
        planNewExpiries: @json($planNewExpiries ?? []),
        annualDiscountPercent: {{ (int) $annualDiscountPercent }},
        selectedTier: @js($defaultTier),
        selectedPlan: @json($defaultPlanObj),
        oldPlanId: {{ (int) $oldPlanId }},
        paymentMethod: '{{ $restoreCardTab ? "card" : "online" }}',
        editingKeyId: null,
        copiedTag: '',

        inputCouponCode: @js((string) old('coupon_code', '')),
        appliedCouponCode: '',
        couponDiscountAmount: 0,
        couponApplied: false,
        couponLoading: false,
        couponSuccess: false,
        couponMessage: '',

        receiptFileName: '',
        hasReceiptFile: false,
        acceptedCardTerms: false,
        cardFormError: '',
        isSubmitting: false,

        codeTab: 'curl',
        testing: false,
        testResult: null,
        testOk: false,
        testStatusText: '',

        init() {
            if (this.oldPlanId > 0) {
                const basicMatch = this.basicPlans.find(p => p.id === this.oldPlanId);
                const proMatch = this.proPlans.find(p => p.id === this.oldPlanId);
                if (proMatch) {
                    this.selectedTier = 'pro';
                    this.selectedPlan = proMatch;
                } else if (basicMatch) {
                    this.selectedTier = 'basic';
                    this.selectedPlan = basicMatch;
                }
            }
            if (this.inputCouponCode && this.inputCouponCode.trim() !== '') {
                this.applyCoupon(true);
            }
            this.$nextTick(() => {
                if (window.lucide) { window.lucide.createIcons(); }
            });
        },

        get currentTierPlans() {
            return this.selectedTier === 'pro' ? this.proPlans : this.basicPlans;
        },

        get basePrice() {
            return this.selectedPlan ? Number(this.selectedPlan.price) : 0;
        },

        get annualDiscountAmount() {
            if (!this.selectedPlan || this.annualDiscountPercent <= 0) return 0;
            return Math.round((this.basePrice * this.annualDiscountPercent) / 100);
        },

        get finalPrice() {
            return Math.max(0, this.basePrice - this.annualDiscountAmount - this.couponDiscountAmount);
        },

        get onlineFinalPrice() {
            if (this.basePrice <= 0) return 0;
            return Math.max(1000, this.finalPrice);
        },

        get selectedPlanNewExpiry() {
            if (!this.selectedPlan) return '---';
            return this.planNewExpiries[this.selectedPlan.id] || 'محاسبه پس از تایید';
        },

        get currentSnippet() {
            const url = 'https://talalive.ir/api/v1/rates';
            if (this.codeTab === 'php') {
                return `<?php\n$ch = curl_init('${url}');\ncurl_setopt_array($ch, [\n    CURLOPT_RETURNTRANSFER => true,\n    CURLOPT_HTTPHEADER => ['Authorization: Bearer YOUR_API_KEY'],\n    CURLOPT_TIMEOUT => 10,\n]);\n$data = json_decode(curl_exec($ch), true);\ncurl_close($ch);\nprint_r($data['data']['gold']['gram_18k']);`;
            }
            if (this.codeTab === 'js') {
                return `const res = await fetch('${url}', {\n  headers: { 'X-API-Key': 'YOUR_API_KEY' }\n});\nconst payload = await res.json();\nconsole.log(payload.data.gold.gram_18k);`;
            }
            if (this.codeTab === 'python') {
                return `import requests\n\nres = requests.get(\n    '${url}',\n    headers={'Authorization': 'Bearer YOUR_API_KEY'},\n    timeout=10,\n)\nprint(res.json()['data']['gold']['gram_18k'])`;
            }
            return `curl -sS "${url}" \\\n  -H "Authorization: Bearer YOUR_API_KEY"`;
        },

        periodLabel(days) {
            if (days >= 360) return '۱۲ ماهه';
            if (days >= 170) return '۶ ماهه';
            if (days >= 85) return '۳ ماهه';
            return '۱ ماهه';
        },

        discountedPlanPrice(price) {
            if (this.annualDiscountPercent <= 0) return price;
            return Math.max(0, price - Math.round((price * this.annualDiscountPercent) / 100));
        },

        switchTier(tier) {
            this.selectedTier = tier;
            const list = this.currentTierPlans;
            const currentDays = this.selectedPlan ? this.selectedPlan.duration_days : 30;
            this.selectedPlan = list.find(p => p.duration_days === currentDays) || list[0] || null;
            if (this.couponApplied && this.appliedCouponCode) {
                this.applyCoupon(true);
            }
            this.$nextTick(() => {
                if (window.lucide) { window.lucide.createIcons(); }
            });
        },

        selectPlan(plan) {
            this.selectedPlan = plan;
            if (this.couponApplied && this.appliedCouponCode) {
                this.applyCoupon(true);
            }
        },

        switchPaymentMethod(method) {
            this.paymentMethod = method;
            if (this.couponApplied && this.appliedCouponCode) {
                this.applyCoupon(true);
            }
        },

        handleFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.receiptFileName = file.name;
            this.hasReceiptFile = true;
        },

        handleCardSubmit(event) {
            this.cardFormError = '';
            if (!this.selectedPlan) {
                event.preventDefault();
                this.cardFormError = 'لطفاً ابتدا یک پلن API انتخاب کنید.';
                return;
            }
            if (!this.hasReceiptFile) {
                event.preventDefault();
                this.cardFormError = 'لطفاً تصویر یا فایل PDF فیش واریزی را انتخاب کنید.';
                return;
            }
            if (!this.acceptedCardTerms) {
                event.preventDefault();
                this.cardFormError = 'مطالعه و پذیرش قوانین استفاده الزامی است.';
                return;
            }
            setTimeout(() => { this.isSubmitting = true; }, 0);
        },

        async applyCoupon(silent = false) {
            const code = this.inputCouponCode.trim();
            if (!code || !this.selectedPlan) return;
            if (!silent) {
                this.couponLoading = true;
                this.couponMessage = '';
            }
            try {
                const res = await fetch('{{ route("admin.subscription.apply-coupon") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        code: code,
                        plan_id: this.selectedPlan.id,
                        method: this.paymentMethod === 'online' ? 'online' : 'card'
                    })
                });
                if (res.status === 419) {
                    this.couponSuccess = false;
                    this.couponMessage = 'نشست صفحه منقضی شده است؛ لطفاً صفحه را یک بار رفرش کنید.';
                    return;
                }
                if (res.status === 429) {
                    this.couponSuccess = false;
                    this.couponMessage = 'تعداد بررسی کد تخفیف زیاد است؛ لحظه‌ای دیگر تلاش کنید.';
                    return;
                }
                const ct = res.headers.get('content-type') || '';
                if (!ct.includes('application/json')) {
                    this.couponSuccess = false;
                    this.couponMessage = 'پاسخ نامعتبر از سرور دریافت شد. لطفاً صفحه را رفرش کنید.';
                    return;
                }
                const data = await res.json();
                if (data.success) {
                    const annualDisc = Number(data.annual_discount_amount || 0);
                    this.couponDiscountAmount = Math.max(0, Number(data.discount_amount || 0) - annualDisc);
                    this.appliedCouponCode = (data.code || code).toUpperCase().trim();
                    this.couponApplied = true;
                    this.couponSuccess = true;
                    this.couponMessage = data.message || 'کد تخفیف اعمال شد.';
                } else {
                    this.couponDiscountAmount = 0;
                    this.appliedCouponCode = '';
                    this.couponApplied = false;
                    this.couponSuccess = false;
                    this.couponMessage = data.message || 'کد تخفیف معتبر نیست.';
                }
            } catch (e) {
                this.couponSuccess = false;
                this.couponMessage = 'خطا در بررسی کد تخفیف.';
            } finally {
                this.couponLoading = false;
            }
        },

        removeCoupon() {
            this.inputCouponCode = '';
            this.appliedCouponCode = '';
            this.couponDiscountAmount = 0;
            this.couponApplied = false;
            this.couponSuccess = false;
            this.couponMessage = '';
        },

        async runLiveTest() {
            this.testing = true;
            this.testResult = null;
            try {
                const res = await fetch('{{ route("admin.api.test") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                if (res.status === 419) {
                    this.testOk = false;
                    this.testStatusText = 'نشست صفحه منقضی شده است؛ لطفاً صفحه را رفرش کنید.';
                    this.testResult = '';
                    return;
                }
                const ct = res.headers.get('content-type') || '';
                if (!ct.includes('application/json')) {
                    this.testOk = false;
                    this.testStatusText = `پاسخ غیرمنتظره از سرور (HTTP ${res.status})`;
                    this.testResult = '';
                    return;
                }
                const data = await res.json();
                this.testOk = res.ok;
                if (res.status === 429) {
                    this.testStatusText = `محدودیت سرعت (HTTP 429): ${data.message || 'تعداد تست بیش از حد مجاز است.'}`;
                } else {
                    this.testStatusText = res.ok
                        ? `پاسخ موفق (HTTP ${res.status})`
                        : `عدم دسترسی (HTTP ${res.status}): ${data.message || 'خطا'}`;
                }
                this.testResult = JSON.stringify(data, null, 2);
            } catch (e) {
                this.testOk = false;
                this.testStatusText = 'خطا در ارتباط با سرور.';
                this.testResult = String(e);
            } finally {
                this.testing = false;
            }
        },

        copyText(text, tag) {
            const done = () => {
                this.copiedTag = tag;
                setTimeout(() => { if (this.copiedTag === tag) this.copiedTag = ''; }, 2500);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done).catch(() => this.fallbackCopy(text, done));
            } else {
                this.fallbackCopy(text, done);
            }
        },

        fallbackCopy(text, cb) {
            const el = document.createElement('textarea');
            el.value = text;
            document.body.appendChild(el);
            el.select();
            document.execCommand('copy');
            document.body.removeChild(el);
            cb();
        },

        formatNumber(num) {
            return new Intl.NumberFormat('fa-IR').format(num || 0);
        }
    };
}
</script>
@endsection
