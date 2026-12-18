@php
    $activeExpr = $activeExpr ?? 'true';
    $styleExpr = $styleExpr ?? "'gold_beam'";
    $small = (bool) ($small ?? false);
@endphp

{{-- ۱. طلای سلطنتی: پرتو آینه‌ای مایع + ذرات درخشش ستاره‌ای نامتقارن --}}
<template x-if="({{ $activeExpr }}) && ({{ $styleExpr }}) === 'gold_beam'">
    <div class="tl-hl-fx tl-hl-beam-layer" aria-hidden="true">
        <div class="tl-hl-beam-streak"></div>
        <span class="tl-hl-glint tl-hl-glint-1"></span>
        <span class="tl-hl-glint tl-hl-glint-2"></span>
        <span class="tl-hl-glint tl-hl-glint-3"></span>
    </div>
</template>

{{-- ۲. آینه کریستالی شیشه‌ای: دو هاله نور منشوری چرخان + انعکاس متقابل لبه‌های بالا و پایین --}}
<template x-if="({{ $activeExpr }}) && ({{ $styleExpr }}) === 'gold_glass'">
    <div class="tl-hl-fx tl-hl-prism-layer" aria-hidden="true">
        <div class="tl-hl-prism-orb tl-hl-prism-a"></div>
        <div class="tl-hl-prism-orb tl-hl-prism-b"></div>
        <span class="tl-hl-edge-glint tl-hl-edge-top"></span>
        <span class="tl-hl-edge-glint tl-hl-edge-bot"></span>
    </div>
</template>

{{-- ۳. مسیر لیزری دور کادر: دو دنباله‌دار طلای مذاب چرخان روی لبه کاشی --}}
<template x-if="({{ $activeExpr }}) && ({{ $styleExpr }}) === 'border_glow'">
    <div class="tl-hl-fx tl-hl-border-layer" aria-hidden="true">
        <div class="tl-hl-border-spinner"></div>
        <div class="tl-hl-border-fill {{ $small ? 'tl-hl-border-fill-sm' : '' }}"></div>
        <div class="tl-hl-border-top-aura"></div>
    </div>
</template>

{{-- ۴. نوار کناری ادیتوریال: موج نوری افقی راداری + گوی نور مذاب عمودی --}}
<template x-if="({{ $activeExpr }}) && ({{ $styleExpr }}) === 'side_ribbon'">
    <div class="tl-hl-fx tl-hl-ribbon-layer" aria-hidden="true">
        <div class="tl-hl-ribbon-wave"></div>
        <div class="tl-hl-ribbon-wave tl-hl-ribbon-wave-2"></div>
        <span class="tl-hl-ribbon-beacon"></span>
    </div>
</template>

{{-- ۵. کنتراست پیانویی: ۴ براکت طلایی زاویه‌ای ساعت‌گرد + نورافکن چرخان گالری --}}
<template x-if="({{ $activeExpr }}) && ({{ $styleExpr }}) === 'contrast_luxe'">
    <div class="tl-hl-fx tl-hl-vault-layer" aria-hidden="true">
        <div class="tl-hl-spotlight"></div>
        <span class="tl-hl-bracket tl-hl-bracket-tr {{ $small ? 'tl-hl-bracket-sm' : '' }}"></span>
        <span class="tl-hl-bracket tl-hl-bracket-tl {{ $small ? 'tl-hl-bracket-sm' : '' }}"></span>
        <span class="tl-hl-bracket tl-hl-bracket-bl {{ $small ? 'tl-hl-bracket-sm' : '' }}"></span>
        <span class="tl-hl-bracket tl-hl-bracket-br {{ $small ? 'tl-hl-bracket-sm' : '' }}"></span>
    </div>
</template>

{{-- ۶. شفق زمردی زنده: امواج ابریشمی متقابل زمردی-طلایی + جرقه‌های تراش الماس --}}
<template x-if="({{ $activeExpr }}) && ({{ $styleExpr }}) === 'emerald_luxe'">
    <div class="tl-hl-fx tl-hl-aurora-layer" aria-hidden="true">
        <div class="tl-hl-aurora tl-hl-aurora-a"></div>
        <div class="tl-hl-aurora tl-hl-aurora-b"></div>
        <span class="tl-hl-diamond tl-hl-diamond-1"></span>
        <span class="tl-hl-diamond tl-hl-diamond-2"></span>
        <span class="tl-hl-diamond tl-hl-diamond-3"></span>
    </div>
</template>
