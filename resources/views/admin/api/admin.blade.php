@extends('admin.layouts.app')

@section('title', 'مدیریت وب‌سرویس (API) و کلیدهای کاربران - طلالایو')

@section('content')
<div class="max-w-6xl mx-auto space-y-5 pb-12">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white flex items-center gap-2.5">
                <i data-lucide="key" class="w-6 h-6 text-amber-500"></i>
                <span>مدیریت وب‌سرویس (API)</span>
            </h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                پایش مصرف کلیدهای کاربران، فعال‌سازی یا تمدید دستی سطح API و مسدودسازی کلیدها در صورت سوءاستفاده.
            </p>
        </div>
        <a href="{{ route('admin.api.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold shrink-0 text-center">
            پنل API خودم
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl bg-emerald-500/15 border border-emerald-500/35 p-3.5 text-emerald-800 dark:text-emerald-200 text-xs font-bold flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-xl bg-rose-500/15 border border-rose-500/35 p-3.5 text-rose-800 dark:text-rose-200 text-xs font-bold flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 text-rose-500 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- کارت‌های آمار --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
        <div class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400">کلیدهای فعال</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1 tabular-nums">{{ number_format((int) ($stats['active_keys'] ?? 0)) }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400">مشترکین پولی API</div>
            <div class="text-2xl font-black text-amber-500 mt-1 tabular-nums">{{ number_format((int) ($stats['paid_api_users'] ?? 0)) }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400">درخواست‌های امروز</div>
            <div class="text-2xl font-black text-emerald-500 mt-1 tabular-nums">{{ number_format((int) ($stats['requests_today'] ?? 0)) }}</div>
        </div>
        <div class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 shadow-sm">
            <div class="text-[11px] font-bold text-slate-500 dark:text-slate-400">درخواست‌های ۷ روز اخیر</div>
            <div class="text-2xl font-black text-slate-900 dark:text-white mt-1 tabular-nums">{{ number_format((int) ($stats['requests_7_days'] ?? 0)) }}</div>
        </div>
    </div>

    {{-- اعطا یا تمدید دستی اشتراک API --}}
    <form action="{{ route('admin.api.admin.grant') }}" method="POST" class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 shadow-sm space-y-3">
        @csrf
        <h2 class="text-sm font-black text-slate-900 dark:text-white">فعال‌سازی یا تمدید دستی اشتراک API</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">کاربر</label>
                <select name="user_id" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white">
                    <option value="">-- انتخاب کاربر --</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->phone }}){{ $u->api_tier ? ' [' . $u->api_tier . ']' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">سطح اشتراک</label>
                <select name="tier" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white">
                    <option value="basic">پایه (۱ کلید، ۱۰/دقیقه)</option>
                    <option value="pro">حرفه‌ای (۳ کلید، ۲۰/دقیقه)</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-400 mb-1">تعداد روز</label>
                <input type="number" name="days" min="1" max="730" value="30" required class="w-full font-mono px-3 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs cursor-pointer">
                ثبت و تمدید API
            </button>
        </div>
        <p class="text-[11px] text-slate-500 dark:text-slate-400">
            این عملیات فقط تاریخ انقضای API کاربر را تغییر می‌دهد و هیچ تاثیری روی اشتراک یا تلویزیون تابلو ندارد.
        </p>
    </form>

    {{-- جستجو و جدول کلیدها --}}
    <div class="bg-white dark:bg-slate-900/90 rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5 shadow-sm space-y-4">
        <form method="GET" action="{{ route('admin.api.admin') }}" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="جستجو بر اساس نام کلید، پیشوند، نام کاربر یا موبایل..."
                   class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-xs text-slate-900 dark:text-white">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 dark:bg-amber-500 text-white dark:text-slate-950 font-black text-xs cursor-pointer shrink-0">جستجو</button>
            @if(request('search'))
                <a href="{{ route('admin.api.admin') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 font-bold text-xs text-center shrink-0">پاک کردن</a>
            @endif
        </form>

        @if($keys->isEmpty())
            <div class="py-8 text-center text-xs text-slate-500 dark:text-slate-400">کلیدی مطابق جستجو یافت نشد.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400 text-[11px]">
                            <th class="py-2.5 px-2">کاربر</th>
                            <th class="py-2.5 px-2">کلید</th>
                            <th class="py-2.5 px-2">سطح / انقضای API</th>
                            <th class="py-2.5 px-2">مصرف امروز / کل</th>
                            <th class="py-2.5 px-2">آخرین مصرف</th>
                            <th class="py-2.5 px-2 text-center">وضعیت</th>
                            <th class="py-2.5 px-2 text-center">عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800/70">
                        @foreach($keys as $k)
                            @php
                                $u = $k->user;
                                $todayCnt = (int) ($todayUsageByKey[$k->id] ?? 0);
                                $isRevoked = $k->revoked_at !== null;
                            @endphp
                            <tr>
                                <td class="py-3 px-2">
                                    <div class="font-bold text-slate-900 dark:text-white">{{ $u?->name ?? '---' }}</div>
                                    <div class="text-[10px] font-mono text-slate-400" dir="ltr">{{ $u?->phone ?? '---' }}</div>
                                </td>
                                <td class="py-3 px-2">
                                    <div class="font-bold text-slate-800 dark:text-slate-200">{{ $k->name }}</div>
                                    <code class="text-[10px] font-mono text-amber-600 dark:text-amber-400" dir="ltr">{{ $k->key_prefix }}</code>
                                </td>
                                <td class="py-3 px-2 text-[11px]">
                                    <div class="font-bold">{{ $u?->api_tier ? strtoupper($u->api_tier) : ($u?->hasAnnualBoardSubscription() ? 'ANNUAL GIFT' : 'NONE') }}</div>
                                    <div class="text-slate-400 text-[10px]">{{ $u?->api_expires_at ? \App\Models\User::toJalali($u->api_expires_at, false) : '---' }}</div>
                                </td>
                                <td class="py-3 px-2 tabular-nums text-[11px]">
                                    <strong>{{ number_format($todayCnt) }}</strong> / <span class="text-slate-400">{{ number_format((int) $k->total_requests) }}</span>
                                </td>
                                <td class="py-3 px-2 text-[10px] text-slate-400 font-mono">
                                    {{ $k->last_used_at ? \App\Models\User::toJalali($k->last_used_at) : '---' }}
                                </td>
                                <td class="py-3 px-2 text-center">
                                    @if($isRevoked)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-slate-200 dark:bg-slate-800 text-slate-600 dark:text-slate-400">لغوشده</span>
                                    @elseif($k->is_active)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-500/30">فعال</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500/15 text-rose-700 dark:text-rose-300 border border-rose-500/30">مسدود</span>
                                    @endif
                                </td>
                                <td class="py-3 px-2 text-center">
                                    @if(!$isRevoked)
                                        <form action="{{ route('admin.api.admin.toggle', $k->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded-lg text-[11px] font-bold cursor-pointer {{ $k->is_active ? 'bg-rose-500/15 text-rose-700 dark:text-rose-300 hover:bg-rose-500/25' : 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-500/25' }}">
                                                {{ $k->is_active ? 'مسدودسازی' : 'فعال‌سازی' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 text-[10px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                {{ $keys->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
