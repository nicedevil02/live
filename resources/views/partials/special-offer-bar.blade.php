@php
    $barOffer = $activeOffer ?? \App\Models\SpecialOffer::active();
    $barContext = $offerContext ?? 'public';
    $barUser = auth()->user();
    $showBar = $barOffer
        && $barOffer->show_bar
        && !($barUser && $barUser->is_super_admin)
        && $barOffer->isAvailableForUser($barUser);
@endphp

@if($showBar)
@php
    $barCode = $barOffer->normalizedCouponCode();
    $barEndsIso = $barOffer->endsAtIso();
    $barKey = $barOffer->campaignKey();
    $barIsPricing = request()->routeIs('public.pricing');
    $barCtaUrl = $barOffer->publicCtaUrl(auth()->check(), $barIsPricing);
    $barTargetFormatted = $barOffer->formattedTargetPrice();
    $barOriginalFormatted = $barOffer->formattedOriginalPrice();
@endphp
<style>
    .tl-offer-bar {
        background: linear-gradient(90deg, #151310 0%, #1f1b14 50%, #151310 100%);
        color: #faf8f4;
        border-bottom: 1px solid rgba(212, 162, 58, 0.35);
        font-family: 'Vazirmatn', system-ui, sans-serif;
        direction: rtl;
        width: 100%;
        box-sizing: border-box;
    }
    html.dark .tl-offer-bar {
        background: linear-gradient(90deg, #211c14 0%, #2a2317 50%, #211c14 100%);
        border-bottom-color: rgba(245, 199, 103, 0.4);
    }
    .tl-offer-bar--public {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 55;
    }
    .tl-offer-bar--admin {
        position: relative;
        z-index: 35;
        flex-shrink: 0;
    }
    .tl-offer-bar__inner {
        max-width: 1280px;
        margin: 0 auto;
        padding: 7px 12px;
        min-height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px 14px;
        box-sizing: border-box;
        font-size: 12px;
        line-height: 1.4;
    }
    .tl-offer-bar__main {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .tl-offer-bar__badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        background: #d4a23a;
        color: #141312;
        font-weight: 800;
        font-size: 11px;
        white-space: nowrap;
    }
    .tl-offer-bar__title {
        font-weight: 700;
        color: #faf8f4;
    }
    .tl-offer-bar__price {
        display: none;
        align-items: baseline;
        gap: 6px;
        color: #d6d0c4;
        font-size: 11.5px;
        font-variant-numeric: tabular-nums;
    }
    .tl-offer-bar__price s {
        opacity: 0.7;
    }
    .tl-offer-bar__price strong {
        color: #f5c767;
        font-weight: 800;
    }
    .tl-offer-bar__actions {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .tl-offer-bar__timer {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        border-radius: 7px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(245, 199, 103, 0.28);
        color: #f5c767;
        font-weight: 700;
        font-size: 11.5px;
        font-variant-numeric: tabular-nums;
        direction: ltr;
        white-space: nowrap;
    }
    .tl-offer-bar__copy {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 7px;
        background: rgba(212, 162, 58, 0.14);
        border: 1px dashed rgba(245, 199, 103, 0.55);
        color: #faf8f4;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-weight: 700;
        font-size: 11.5px;
        cursor: pointer;
        transition: background-color 150ms ease, border-color 150ms ease;
        white-space: nowrap;
    }
    .tl-offer-bar__copy:hover {
        background: rgba(212, 162, 58, 0.25);
        border-color: #f5c767;
    }
    .tl-offer-bar__copy-hint {
        font-family: 'Vazirmatn', system-ui, sans-serif;
        font-size: 10.5px;
        color: #f5c767;
        font-weight: 700;
    }
    .tl-offer-bar__cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 12px;
        border-radius: 8px;
        background: #f5c767;
        color: #141312;
        font-weight: 800;
        font-size: 11.5px;
        text-decoration: none;
        white-space: nowrap;
        transition: opacity 150ms ease;
    }
    .tl-offer-bar__cta:hover {
        opacity: 0.9;
    }
    .tl-offer-bar__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 7px;
        background: transparent;
        border: 1px solid transparent;
        color: #a8a29e;
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        transition: color 150ms ease, background-color 150ms ease;
    }
    .tl-offer-bar__close:hover {
        color: #faf8f4;
        background: rgba(255, 255, 255, 0.08);
    }
    @media (min-width: 900px) {
        .tl-offer-bar__price {
            display: inline-flex;
        }
    }
    @media (max-width: 639px) {
        .tl-offer-bar__inner {
            padding: 6px 10px;
            gap: 5px 8px;
            font-size: 11px;
        }
        .tl-offer-bar__title {
            font-size: 11px;
        }
        .tl-offer-bar__cta {
            padding: 3px 9px;
            font-size: 11px;
        }
        .tl-offer-bar__close {
            width: 24px;
            height: 24px;
        }
    }
</style>

<div id="tl-offer-bar"
     class="tl-offer-bar tl-offer-bar--{{ $barContext }}"
     data-offer-key="{{ $barKey }}"
     data-offer-context="{{ $barContext }}"
     data-offer-ends="{{ $barEndsIso ?? '' }}"
     role="region"
     aria-label="پیشنهاد ویژه طلالایو">
    <div class="tl-offer-bar__inner">
        <div class="tl-offer-bar__main">
            <span class="tl-offer-bar__badge">{{ $barOffer->badge_text }}</span>
            <span class="tl-offer-bar__title">{{ $barOffer->title }}</span>
            @if($barOriginalFormatted && $barTargetFormatted)
                <span class="tl-offer-bar__price">
                    <s>{{ $barOriginalFormatted }}</s>
                    <strong>{{ $barTargetFormatted }} تومان</strong>
                </span>
            @endif
        </div>
        <div class="tl-offer-bar__actions">
            @if($barEndsIso)
                <span class="tl-offer-bar__timer" data-tl-countdown="{{ $barEndsIso }}" aria-live="off">--:--:--</span>
            @endif
            @if($barCode !== '')
                <button type="button"
                        class="tl-offer-bar__copy"
                        data-tl-copy="{{ $barCode }}"
                        aria-label="کپی کد تخفیف {{ $barCode }}">
                    <span dir="ltr">{{ $barCode }}</span>
                    <span class="tl-offer-bar__copy-hint" data-tl-copy-label>کپی</span>
                </button>
            @endif
            <a href="{{ $barCtaUrl }}" class="tl-offer-bar__cta">{{ $barOffer->cta_text }}</a>
            <button type="button"
                    class="tl-offer-bar__close"
                    id="tl-offer-bar-close"
                    aria-label="بستن نوار پیشنهاد ویژه">&times;</button>
        </div>
    </div>
</div>

<script>
    (function() {
        var bar = document.getElementById('tl-offer-bar');
        if (!bar) return;

        var key = 'tl_offer_bar_dismissed_' + (bar.getAttribute('data-offer-key') || 'v1');
        var ctx = bar.getAttribute('data-offer-context') || 'public';
        var endsAttr = bar.getAttribute('data-offer-ends') || '';
        var endsMs = endsAttr ? Date.parse(endsAttr) : 0;

        function clearOffset() {
            if (ctx === 'public') {
                document.documentElement.classList.remove('has-tl-offer-bar');
                document.documentElement.style.setProperty('--tl-offer-bar-h', '0px');
            }
        }

        function syncHeight() {
            if (ctx !== 'public') return;
            if (!bar || bar.style.display === 'none') {
                clearOffset();
                return;
            }
            var h = bar.offsetHeight || 40;
            document.documentElement.style.setProperty('--tl-offer-bar-h', h + 'px');
            document.documentElement.classList.add('has-tl-offer-bar');
        }

        var dismissed = false;
        try { dismissed = sessionStorage.getItem(key) === '1'; } catch (e) {}
        if (dismissed || (endsMs && Date.now() >= endsMs)) {
            bar.style.display = 'none';
            clearOffset();
            return;
        }

        syncHeight();
        window.addEventListener('resize', syncHeight);
        if (window.ResizeObserver) {
            try {
                var ro = new ResizeObserver(syncHeight);
                ro.observe(bar);
            } catch (e) {}
        }

        var closeBtn = document.getElementById('tl-offer-bar-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                bar.style.display = 'none';
                clearOffset();
                try { sessionStorage.setItem(key, '1'); } catch (e) {}
            });
        }

        if (!window.__tlOfferHelpersReady) {
            window.__tlOfferHelpersReady = true;

            window.__tlOfferCopyCode = function(btn) {
                var code = btn.getAttribute('data-tl-copy') || '';
                if (!code) return;
                var label = btn.querySelector('[data-tl-copy-label]');
                var origText = label ? label.textContent : '';
                function done() {
                    if (!label) return;
                    label.textContent = 'کپی شد';
                    setTimeout(function() { label.textContent = origText; }, 1800);
                }
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(code).then(done).catch(function() {
                        fallback(code, done);
                    });
                } else {
                    fallback(code, done);
                }
                function fallback(text, cb) {
                    try {
                        var ta = document.createElement('textarea');
                        ta.value = text;
                        ta.style.position = 'fixed';
                        ta.style.opacity = '0';
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                        cb();
                    } catch (err) {}
                }
            };

            document.addEventListener('click', function(ev) {
                var t = ev.target;
                while (t && t !== document) {
                    if (t.getAttribute && t.getAttribute('data-tl-copy')) {
                        window.__tlOfferCopyCode(t);
                        return;
                    }
                    t = t.parentNode;
                }
            });

            function pad2(n) {
                return n < 10 ? '0' + n : String(n);
            }

            function tickAllCountdowns() {
                var nodes = document.querySelectorAll('[data-tl-countdown]');
                var now = Date.now();
                for (var i = 0; i < nodes.length; i++) {
                    var el = nodes[i];
                    var iso = el.getAttribute('data-tl-countdown');
                    var target = iso ? Date.parse(iso) : 0;
                    if (!target) continue;
                    var diff = Math.floor((target - now) / 1000);
                    if (diff <= 0) {
                        el.textContent = '00:00:00';
                        var barEl = document.getElementById('tl-offer-bar');
                        if (barEl && barEl.contains(el)) {
                            barEl.style.display = 'none';
                            document.documentElement.classList.remove('has-tl-offer-bar');
                            document.documentElement.style.setProperty('--tl-offer-bar-h', '0px');
                        }
                        var modalEl = document.getElementById('tl-offer-modal');
                        if (modalEl && modalEl.contains(el)) {
                            modalEl.style.display = 'none';
                        }
                        continue;
                    }
                    var days = Math.floor(diff / 86400);
                    var hrs = Math.floor((diff % 86400) / 3600);
                    var mins = Math.floor((diff % 3600) / 60);
                    var secs = diff % 60;
                    if (el.getAttribute('data-tl-countdown-mode') === 'split') {
                        var hNode = el.querySelector('[data-cd="h"]');
                        var mNode = el.querySelector('[data-cd="m"]');
                        var sNode = el.querySelector('[data-cd="s"]');
                        var totalHrs = days * 24 + hrs;
                        if (hNode) hNode.textContent = pad2(totalHrs);
                        if (mNode) mNode.textContent = pad2(mins);
                        if (sNode) sNode.textContent = pad2(secs);
                    } else {
                        var totalH = days > 0 ? (days + 'd ' + pad2(hrs)) : pad2(hrs);
                        el.textContent = totalH + ':' + pad2(mins) + ':' + pad2(secs);
                    }
                }
            }

            tickAllCountdowns();
            setInterval(tickAllCountdowns, 1000);
        }
    })();
</script>
@endif
