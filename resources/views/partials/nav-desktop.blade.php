@php
    $featuresActive = request()->routeIs(
        'public.smart-gold-board',
        'public.digital-rate-board',
        'public.gold-board-without-device',
        'public.online-gold-price-board',
        'public.silver-bullion-board',
        'public.led-vs-smart-board',
        'public.compare.*',
        'public.demo',
        'public.app'
    );
@endphp

<a href="{{ route('public.smart-gold-board') }}"
   class="px-4 py-2 rounded-xl whitespace-nowrap transition-all {{ $featuresActive ? 'tl-neu-pill-active text-amber-800 dark:text-amber-300 font-bold' : 'hover:text-amber-800 dark:hover:text-amber-300 hover:bg-white/60 dark:hover:bg-white/5' }}"{!! $featuresActive ? ' aria-current="page"' : '' !!}>
    امکانات و مقایسه
</a>

<a href="{{ route('public.pricing') }}"
   class="px-4 py-2 rounded-xl whitespace-nowrap transition-all {{ request()->routeIs('public.pricing') ? 'tl-neu-pill-active text-amber-800 dark:text-amber-300 font-bold' : 'hover:text-amber-800 dark:hover:text-amber-300 hover:bg-white/60 dark:hover:bg-white/5' }}"{!! request()->routeIs('public.pricing') ? ' aria-current="page"' : '' !!}>
    تعرفه‌ها
</a>
