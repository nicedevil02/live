@php
    $modalOffer = $activeOffer ?? \App\Models\SpecialOffer::active();
    $modalUser = auth()->user();
    $modalSkipRoute = request()->routeIs(
        'admin.login',
        'admin.register',
        'admin.subscription.*',
        'admin.logout',
        'display.*'
    );
    $showModal = $modalOffer
        && $modalOffer->show_modal
        && !$modalSkipRoute
        && !($modalUser && $modalUser->is_super_admin)
        && $modalOffer->isAvailableForUser($modalUser);
@endphp

@if($showModal)
@php
    $modalCode = $modalOffer->normalizedCouponCode();
    $modalEndsIso = $modalOffer->endsAtIso();
    $modalKey = $modalOffer->campaignKey();
    $modalIsPricing = request()->routeIs('public.pricing');
    $modalCtaUrl = $modalOffer->publicCtaUrl(auth()->check(), $modalIsPricing);
    $modalOriginal = $modalOffer->formattedOriginalPrice();
    $modalTarget = $modalOffer->formattedTargetPrice();
@endphp
<style>
    .tl-offer-modal {
        position: fixed;
        inset: 0;
        z-index: 90;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(12, 10, 9, 0.68);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        font-family: 'Vazirmatn', system-ui, sans-serif;
        direction: rtl;
        box-sizing: border-box;
    }
    .tl-offer-modal.is-open {
        display: flex;
    }
    .tl-offer-modal__card {
        position: relative;
        width: 100%;
        max-width: 440px;
        border-radius: 24px;
        background: #fffdf9;
        color: #141312;
        border: 1px solid #e7dfd0;
        box-shadow: 0 28px 60px rgba(0, 0, 0, 0.32);
        overflow: hidden;
        padding: 26px 24px 22px;
        box-sizing: border-box;
        animation: tlOfferModalIn 260ms cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    html.dark .tl-offer-modal__card {
        background: #171512;
        color: #f6f3ed;
        border-color: rgba(245, 199, 103, 0.25);
        box-shadow: 0 28px 70px rgba(0, 0, 0, 0.6);
    }
    .tl-offer-modal__accent {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #b8861d 0%, #f5c767 50%, #b8861d 100%);
    }
    .tl-offer-modal__close {
        position: absolute;
        top: 14px;
        left: 14px;
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid rgba(20, 19, 18, 0.1);
        background: rgba(20, 19, 18, 0.04);
        color: #57534e;
        font-size: 20px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 150ms ease, color 150ms ease;
    }
    .tl-offer-modal__close:hover {
        background: rgba(20, 19, 18, 0.1);
        color: #141312;
    }
    html.dark .tl-offer-modal__close {
        border-color: rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.06);
        color: #d6d3d1;
    }
    html.dark .tl-offer-modal__close:hover {
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
    }
    .tl-offer-modal__badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        background: #141312;
        color: #f5c767;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 12px;
    }
    html.dark .tl-offer-modal__badge {
        background: #f5c767;
        color: #141312;
    }
    .tl-offer-modal__title {
        font-size: 20px;
        font-weight: 800;
        line-height: 1.45;
        margin: 0 0 8px;
        padding-left: 36px;
        color: #141312;
    }
    html.dark .tl-offer-modal__title {
        color: #faf8f4;
    }
    .tl-offer-modal__subtitle {
        font-size: 13px;
        line-height: 1.75;
        color: #57534e;
        margin: 0 0 18px;
    }
    html.dark .tl-offer-modal__subtitle {
        color: #b8b2a6;
    }
    .tl-offer-modal__price-box {
        border-radius: 16px;
        background: #f6f1e6;
        border: 1px solid #e6dbc5;
        padding: 14px 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        font-variant-numeric: tabular-nums;
    }
    html.dark .tl-offer-modal__price-box {
        background: rgba(245, 199, 103, 0.08);
        border-color: rgba(245, 199, 103, 0.24);
    }
    .tl-offer-modal__price-old {
        font-size: 12.5px;
        color: #78716c;
        text-decoration: line-through;
    }
    html.dark .tl-offer-modal__price-old {
        color: #a8a29e;
    }
    .tl-offer-modal__price-new {
        font-size: 22px;
        font-weight: 900;
        color: #141312;
        display: flex;
        align-items: baseline;
        gap: 5px;
    }
    html.dark .tl-offer-modal__price-new {
        color: #f5c767;
    }
    .tl-offer-modal__price-unit {
        font-size: 12px;
        font-weight: 700;
        color: #57534e;
    }
    html.dark .tl-offer-modal__price-unit {
        color: #d6d0c4;
    }
    .tl-offer-modal__cd {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        direction: ltr;
        margin-bottom: 16px;
        font-variant-numeric: tabular-nums;
    }
    .tl-offer-modal__cd-cell {
        border-radius: 12px;
        background: #141312;
        color: #faf8f4;
        padding: 9px 6px;
        text-align: center;
    }
    html.dark .tl-offer-modal__cd-cell {
        background: #0d0c0a;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .tl-offer-modal__cd-num {
        display: block;
        font-size: 19px;
        font-weight: 800;
        color: #f5c767;
        line-height: 1.2;
    }
    .tl-offer-modal__cd-lbl {
        display: block;
        font-size: 10.5px;
        color: #d6d3d1;
        margin-top: 2px;
        font-family: 'Vazirmatn', system-ui, sans-serif;
    }
    .tl-offer-modal__coupon {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 12px;
        border-radius: 12px;
        border: 1.5px dashed #c89b32;
        background: rgba(212, 162, 58, 0.08);
        margin-bottom: 16px;
    }
    .tl-offer-modal__coupon-label {
        font-size: 11.5px;
        font-weight: 700;
        color: #57534e;
    }
    html.dark .tl-offer-modal__coupon-label {
        color: #d6d0c4;
    }
    .tl-offer-modal__copy-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 11px;
        border-radius: 8px;
        border: none;
        background: #141312;
        color: #f5c767;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
    }
    html.dark .tl-offer-modal__copy-btn {
        background: #2b2419;
        color: #f5c767;
    }
    .tl-offer-modal__copy-hint {
        font-family: 'Vazirmatn', system-ui, sans-serif;
        font-size: 11px;
        color: #faf8f4;
        font-weight: 700;
    }
    .tl-offer-modal__cta {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 46px;
        border-radius: 12px;
        background: #141312;
        color: #f5c767;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: opacity 150ms ease, transform 150ms ease;
    }
    html.dark .tl-offer-modal__cta {
        background: #f5c767;
        color: #141312;
    }
    .tl-offer-modal__cta:hover {
        opacity: 0.92;
    }
    .tl-offer-modal__later {
        display: block;
        width: 100%;
        margin-top: 8px;
        padding: 8px;
        border: none;
        background: transparent;
        color: #78716c;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .tl-offer-modal__later:hover {
        color: #141312;
    }
    html.dark .tl-offer-modal__later {
        color: #a8a29e;
    }
    html.dark .tl-offer-modal__later:hover {
        color: #faf8f4;
    }
    @keyframes tlOfferModalIn {
        from { opacity: 0; transform: translateY(12px) scale(0.97); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @media (prefers-reduced-motion: reduce) {
        .tl-offer-modal__card { animation: none; }
    }
</style>

<div id="tl-offer-modal"
     class="tl-offer-modal"
     data-offer-key="{{ $modalKey }}"
     data-offer-ends="{{ $modalEndsIso ?? '' }}"
     role="dialog"
     aria-modal="true"
     aria-labelledby="tl-offer-modal-title">
    <div class="tl-offer-modal__card" id="tl-offer-modal-card">
        <div class="tl-offer-modal__accent" aria-hidden="true"></div>
        <button type="button"
                class="tl-offer-modal__close"
                id="tl-offer-modal-close"
                aria-label="بستن پنجره پیشنهاد ویژه">&times;</button>

        <span class="tl-offer-modal__badge">{{ $modalOffer->badge_text }}</span>
        <h2 id="tl-offer-modal-title" class="tl-offer-modal__title">{{ $modalOffer->title }}</h2>
        @if($modalOffer->subtitle)
            <p class="tl-offer-modal__subtitle">{{ $modalOffer->subtitle }}</p>
        @endif

        @if($modalOriginal && $modalTarget)
            <div class="tl-offer-modal__price-box">
                <div>
                    <div style="font-size:11px;font-weight:700;opacity:0.75;">قیمت عادی اشتراک یکساله:</div>
                    <div class="tl-offer-modal__price-old">{{ $modalOriginal }} تومان</div>
                </div>
                <div class="tl-offer-modal__price-new">
                    <span>{{ $modalTarget }}</span>
                    <span class="tl-offer-modal__price-unit">تومان</span>
                </div>
            </div>
        @endif

        @if($modalEndsIso)
            <div class="tl-offer-modal__cd" data-tl-countdown="{{ $modalEndsIso }}" data-tl-countdown-mode="split" aria-label="زمان باقی‌مانده تا پایان تخفیف">
                <div class="tl-offer-modal__cd-cell">
                    <span class="tl-offer-modal__cd-num" data-cd="h">--</span>
                    <span class="tl-offer-modal__cd-lbl">ساعت</span>
                </div>
                <div class="tl-offer-modal__cd-cell">
                    <span class="tl-offer-modal__cd-num" data-cd="m">--</span>
                    <span class="tl-offer-modal__cd-lbl">دقیقه</span>
                </div>
                <div class="tl-offer-modal__cd-cell">
                    <span class="tl-offer-modal__cd-num" data-cd="s">--</span>
                    <span class="tl-offer-modal__cd-lbl">ثانیه</span>
                </div>
            </div>
        @endif

        @if($modalCode !== '')
            <div class="tl-offer-modal__coupon">
                <span class="tl-offer-modal__coupon-label">کد تخفیف (اعمال خودکار):</span>
                <button type="button"
                        class="tl-offer-modal__copy-btn"
                        data-tl-copy="{{ $modalCode }}"
                        aria-label="کپی کد تخفیف {{ $modalCode }}">
                    <span dir="ltr">{{ $modalCode }}</span>
                    <span class="tl-offer-modal__copy-hint" data-tl-copy-label>کپی</span>
                </button>
            </div>
        @endif

        <a href="{{ $modalCtaUrl }}" class="tl-offer-modal__cta" id="tl-offer-modal-cta">{{ $modalOffer->cta_text }}</a>
        <button type="button" class="tl-offer-modal__later" id="tl-offer-modal-later">فعلاً نه، بعداً بررسی می‌کنم</button>
    </div>
</div>

<script>
    (function() {
        var modal = document.getElementById('tl-offer-modal');
        if (!modal) return;

        var endsAttr = modal.getAttribute('data-offer-ends') || '';
        var endsMs = endsAttr ? Date.parse(endsAttr) : 0;
        if (endsMs && Date.now() >= endsMs) return;

        var nowDate = new Date();
        var today = nowDate.getFullYear() + '-' + (nowDate.getMonth() + 1) + '-' + nowDate.getDate();
        var storageKey = 'tl_offer_modal_seen_' + (modal.getAttribute('data-offer-key') || 'v1');
        var seenDay = '';
        try { seenDay = localStorage.getItem(storageKey) || ''; } catch (e) {}
        if (seenDay === today) return;

        var prevFocus = null;
        function markSeen() {
            try { localStorage.setItem(storageKey, today); } catch (e) {}
        }

        function closeModal() {
            modal.classList.remove('is-open');
            markSeen();
            document.removeEventListener('keydown', onKey);
            if (prevFocus && prevFocus.focus) {
                try { prevFocus.focus(); } catch (e) {}
            }
        }

        function onKey(ev) {
            if (ev.key === 'Escape' || ev.keyCode === 27) {
                closeModal();
            }
        }

        function openModal() {
            if (window.__TALALIVE_SHOW_ONBOARDING || window.__TALALIVE_GUIDE_ACTIVE) return;
            if (endsMs && Date.now() >= endsMs) return;
            prevFocus = document.activeElement;
            modal.classList.add('is-open');
            markSeen();
            document.addEventListener('keydown', onKey);
            var closeBtn = document.getElementById('tl-offer-modal-close');
            if (closeBtn && closeBtn.focus) {
                try { closeBtn.focus(); } catch (e) {}
            }
        }

        var closeBtn = document.getElementById('tl-offer-modal-close');
        var laterBtn = document.getElementById('tl-offer-modal-later');
        var ctaBtn = document.getElementById('tl-offer-modal-cta');
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (laterBtn) laterBtn.addEventListener('click', closeModal);
        if (ctaBtn) ctaBtn.addEventListener('click', markSeen);

        modal.addEventListener('click', function(ev) {
            if (ev.target === modal) closeModal();
        });

        // اجرای شمارش معکوس مستقل حتی اگر نوار بالا بسته/غیرفعال شده باشد
        if (!window.__tlOfferHelpersReady) {
            window.__tlOfferHelpersReady = true;
            document.addEventListener('click', function(ev) {
                var t = ev.target;
                while (t && t !== document) {
                    if (t.getAttribute && t.getAttribute('data-tl-copy')) {
                        var code = t.getAttribute('data-tl-copy') || '';
                        var lbl = t.querySelector('[data-tl-copy-label]');
                        var orig = lbl ? lbl.textContent : '';
                        var done = function() {
                            if (!lbl) return;
                            lbl.textContent = 'کپی شد';
                            setTimeout(function() { lbl.textContent = orig; }, 1800);
                        };
                        if (navigator.clipboard && navigator.clipboard.writeText) {
                            navigator.clipboard.writeText(code).then(done).catch(done);
                        } else {
                            try {
                                var ta = document.createElement('textarea');
                                ta.value = code;
                                ta.style.position = 'fixed';
                                ta.style.opacity = '0';
                                document.body.appendChild(ta);
                                ta.select();
                                document.execCommand('copy');
                                document.body.removeChild(ta);
                                done();
                            } catch (err) {}
                        }
                        return;
                    }
                    t = t.parentNode;
                }
            });
            var pad2 = function(n) { return n < 10 ? '0' + n : String(n); };
            var tick = function() {
                var nodes = document.querySelectorAll('[data-tl-countdown]');
                var now = Date.now();
                for (var i = 0; i < nodes.length; i++) {
                    var el = nodes[i];
                    var target = Date.parse(el.getAttribute('data-tl-countdown') || '');
                    if (!target) continue;
                    var diff = Math.floor((target - now) / 1000);
                    if (diff <= 0) {
                        el.textContent = '00:00:00';
                        if (modal.contains(el)) modal.classList.remove('is-open');
                        continue;
                    }
                    var hrs = Math.floor(diff / 3600);
                    var mins = Math.floor((diff % 3600) / 60);
                    var secs = diff % 60;
                    if (el.getAttribute('data-tl-countdown-mode') === 'split') {
                        var hNode = el.querySelector('[data-cd="h"]');
                        var mNode = el.querySelector('[data-cd="m"]');
                        var sNode = el.querySelector('[data-cd="s"]');
                        if (hNode) hNode.textContent = pad2(hrs);
                        if (mNode) mNode.textContent = pad2(mins);
                        if (sNode) sNode.textContent = pad2(secs);
                    } else {
                        el.textContent = pad2(hrs) + ':' + pad2(mins) + ':' + pad2(secs);
                    }
                }
            };
            tick();
            setInterval(tick, 1000);
        }

        setTimeout(openModal, 1400);
    })();
</script>
@endif
