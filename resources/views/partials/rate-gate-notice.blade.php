@php
    $isCompact = !empty($compact);
    $showRegister = array_key_exists('showRegister', get_defined_vars()) ? (bool) $showRegister : true;
    $noteText = $note ?? 'می‌توانید نرخ دلخواه را به‌صورت دستی وارد کنید یا پس از ورود، نرخ لحظه‌ای را مشاهده نمایید.';
@endphp

@if($isCompact)
    <a href="{{ route('admin.login') }}" rel="nofollow"
       class="min-h-11 inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl tl-wc-card-subtle text-xs sm:text-sm font-semibold text-stone-800 dark:text-stone-100 hover:border-amber-600/50 transition-colors">
        @include('partials.ui-icon', ['name' => 'lock', 'class' => 'w-4 h-4 text-amber-700 dark:text-amber-400 shrink-0'])
        <span>برای نرخ لحظه‌ای وارد شوید</span>
    </a>
@else
    <div class="tl-wc-card-subtle rounded-2xl px-5 py-4 sm:px-6 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-right">
        <div class="flex items-start gap-3 min-w-0">
            <span class="w-9 h-9 rounded-xl border border-stone-300/70 dark:border-white/10 bg-[#fffffe] dark:bg-[#1a1816] flex items-center justify-center shrink-0 text-amber-700 dark:text-amber-400">
                @include('partials.ui-icon', ['name' => 'lock', 'class' => 'w-4 h-4'])
            </span>
            <div class="min-w-0 space-y-0.5">
                <div class="text-sm font-bold text-stone-900 dark:text-stone-50">برای نرخ لحظه‌ای وارد شوید</div>
                <p class="text-xs text-stone-600 dark:text-stone-400 leading-relaxed">{{ $noteText }}</p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('admin.login') }}" rel="nofollow" class="min-h-11 inline-flex items-center justify-center px-5 py-2 tl-wc-btn-primary text-xs font-bold whitespace-nowrap">
                ورود به حساب
            </a>
            @if($showRegister)
                <a href="{{ route('admin.register') }}" class="min-h-11 inline-flex items-center justify-center px-4 py-2 tl-wc-btn-ghost text-xs font-semibold whitespace-nowrap">
                    ثبت‌نام (۱۴ روز رایگان)
                </a>
            @endif
        </div>
    </div>
@endif
