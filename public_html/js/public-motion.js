(function() {
    var reduceMotion = false;
    try {
        reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch (e) {}

    function prepareAutoStagger() {
        var grids = document.querySelectorAll('main .grid');
        for (var g = 0; g < grids.length; g++) {
            var grid = grids[g];
            if (grid.closest && grid.closest('.tl-wc-home, .tl-vela-hero')) continue;
            var items = grid.querySelectorAll(':scope > a, :scope > article, :scope > div.tl-neu-card, :scope > div.tl-wc-card, :scope > div.tl-wc-card-featured, :scope > div.bg-white');
            if (items.length < 2 || items.length > 24) continue;
            var insideUnrevealed = false;
            if (grid.closest) {
                var revParent = grid.closest('.tl-reveal, .tl-reveal-scale');
                if (revParent) insideUnrevealed = true;
            }
            if (insideUnrevealed) continue;
            for (var k = 0; k < items.length; k++) {
                var item = items[k];
                if (item.classList.contains('tl-reveal') || item.classList.contains('tl-reveal-scale')) continue;
                if (item.querySelector('input, select, textarea')) continue;
                item.classList.add('tl-reveal');
                item.classList.add('tl-stagger-' + ((k % 4) + 1));
            }
        }
    }

    function initScrollReveal() {
        prepareAutoStagger();
        var nodes = document.querySelectorAll('.tl-reveal, .tl-reveal-scale');
        if (reduceMotion || !('IntersectionObserver' in window)) {
            for (var j = 0; j < nodes.length; j++) {
                nodes[j].classList.add('is-revealed');
            }
            return;
        }
        var observer = new IntersectionObserver(function(entries, obs) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    obs.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.02,
            rootMargin: '0px 0px -16px 0px'
        });

        var vh = window.innerHeight || document.documentElement.clientHeight || 900;
        for (var i = 0; i < nodes.length; i++) {
            var r = nodes[i].getBoundingClientRect();
            if (r.top < vh * 0.96 && r.bottom > 0) {
                nodes[i].classList.add('is-revealed');
            } else {
                observer.observe(nodes[i]);
            }
        }
    }

    function initGlobalTilt() {
        if (reduceMotion) return;
        var canHover = false;
        try {
            canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        } catch (e) {}
        var isTv = /SmartTV|SMART-TV|Tizen|Web0S|webOS|NetCast|Android TV|S905|rk3[0-9]{3}|Allwinner/i.test(navigator.userAgent || '');
        if (!canHover || isTv) return;

        var cards = document.querySelectorAll('[data-tl-tilt], a.tl-neu-card-interactive, a.tl-wc-card-link, .tl-wc-card-featured, main article.rounded-3xl');
        var maxDeg = 4.2;

        for (var i = 0; i < cards.length; i++) {
            (function(card) {
                if (card.dataset && card.dataset.tlTiltBound === '1') return;
                if (card.querySelector('input, select, textarea')) return;
                if (card.dataset) card.dataset.tlTiltBound = '1';
                card.classList.add('tl-tilt-card');

                var rect = null;
                var raf = 0;
                var nextRx = 0, nextRy = 0, gx = 50, gy = 50;

                function flush() {
                    raf = 0;
                    card.style.setProperty('--tilt-gx', gx.toFixed(1) + '%');
                    card.style.setProperty('--tilt-gy', gy.toFixed(1) + '%');
                    card.style.transform = 'perspective(920px) rotateX(' + nextRx.toFixed(2) + 'deg) rotateY(' + nextRy.toFixed(2) + 'deg) translateY(-2px)';
                }

                card.addEventListener('pointerenter', function() {
                    rect = card.getBoundingClientRect();
                    card.style.transitionDelay = '0ms';
                    card.classList.add('is-tilting');
                });

                card.addEventListener('pointermove', function(ev) {
                    if (!rect) rect = card.getBoundingClientRect();
                    if (!rect || rect.width <= 0 || rect.height <= 0) return;
                    var px = (ev.clientX - rect.left) / rect.width;
                    var py = (ev.clientY - rect.top) / rect.height;
                    if (px < 0) px = 0; else if (px > 1) px = 1;
                    if (py < 0) py = 0; else if (py > 1) py = 1;
                    gx = px * 100;
                    gy = py * 100;
                    nextRy = (px - 0.5) * 2 * maxDeg;
                    nextRx = (0.5 - py) * 2 * maxDeg;
                    if (!raf) raf = window.requestAnimationFrame(flush);
                });

                card.addEventListener('pointerleave', function() {
                    rect = null;
                    if (raf) {
                        window.cancelAnimationFrame(raf);
                        raf = 0;
                    }
                    card.classList.remove('is-tilting');
                    card.style.transform = '';
                });
            })(cards[i]);
        }
    }

    function bootMotion() {
        initScrollReveal();
        initGlobalTilt();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootMotion);
    } else {
        bootMotion();
    }
})();
