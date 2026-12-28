@php
    $tlAnalyticsScope = $analyticsScope ?? 'public';
    $tlSkipAnalytics = !config('analytics.enabled', true) || (auth()->check() && (bool) (auth()->user()->is_super_admin ?? false));
    $tlAnalyticsSetting = $tlSkipAnalytics ? null : \App\Models\AnalyticsSetting::current();
    $tlClarityId = ($tlAnalyticsSetting && ($tlAnalyticsScope !== 'board' || $tlAnalyticsSetting->clarity_on_boards))
        ? $tlAnalyticsSetting->activeClarityId()
        : null;
    $tlBoardUserId = $boardUserId ?? null;
    $tlBoardUsername = $boardUsername ?? null;
@endphp
@if(!$tlSkipAnalytics)
    @if($tlClarityId)
    <script type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", @json($tlClarityId));
    </script>
    @endif
    <script>
        (function () {
            if (window.__TL_ANALYTICS_BOOTED) return;
            window.__TL_ANALYTICS_BOOTED = true;

            var scope = @json($tlAnalyticsScope);
            var boardUserId = @json($tlBoardUserId);
            var boardUsername = @json($tlBoardUsername);
            var viewId = null;
            var activeMs = 0;
            var lastTick = (document.visibilityState !== 'hidden') ? Date.now() : 0;
            var maxScroll = 0;
            var lastSentDur = -1;
            var lastSentScroll = -1;
            var maxDurationSec = 1800;
            var pingIntervalMs = scope === 'board' ? 60000 : 25000;

            function postJson(url, payload, useBeacon) {
                var body = JSON.stringify(payload);
                if (useBeacon && navigator.sendBeacon) {
                    try {
                        var blob = new Blob([body], { type: 'application/json' });
                        if (navigator.sendBeacon(url, blob)) return;
                    } catch (e) {}
                }
                if (window.fetch) {
                    try {
                        fetch(url, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: body,
                            keepalive: true,
                            credentials: 'same-origin'
                        }).catch(function () {});
                    } catch (e2) {}
                }
            }

            function getQueryParam(name) {
                var q = window.location.search || '';
                if (!q || q.length < 2) return null;
                var parts = q.substring(1).split('&');
                for (var i = 0; i < parts.length; i++) {
                    var kv = parts[i].split('=');
                    if (decodeURIComponent(kv[0] || '') === name) {
                        return decodeURIComponent((kv[1] || '').replace(/\+/g, ' ')).substring(0, 64);
                    }
                }
                return null;
            }

            function updateScroll() {
                var docEl = document.documentElement;
                var body = document.body;
                var scrollTop = window.pageYOffset || docEl.scrollTop || (body ? body.scrollTop : 0) || 0;
                var winH = window.innerHeight || docEl.clientHeight || 0;
                var fullH = Math.max(
                    body ? body.scrollHeight : 0,
                    docEl ? docEl.scrollHeight : 0,
                    1
                );
                var pct = Math.min(100, Math.max(0, Math.round(((scrollTop + winH) / fullH) * 100)));
                if (pct > maxScroll) maxScroll = pct;
            }

            function flushTick() {
                if (lastTick > 0) {
                    activeMs += Math.max(0, Date.now() - lastTick);
                    lastTick = (document.visibilityState !== 'hidden') ? Date.now() : 0;
                }
            }

            function sendPing(useBeacon) {
                if (!viewId) return;
                flushTick();
                updateScroll();
                var dur = Math.min(maxDurationSec, Math.floor(activeMs / 1000));
                if (dur === lastSentDur && maxScroll === lastSentScroll) return;
                lastSentDur = dur;
                lastSentScroll = maxScroll;
                postJson('/_t/ping', {
                    id: viewId,
                    duration: dur,
                    scroll: maxScroll
                }, useBeacon);
            }

            window.tlTrack = function (eventName, label) {
                if (!eventName) return;
                postJson('/_t/event', {
                    scope: scope,
                    event: String(eventName),
                    path: window.location.pathname,
                    label: label ? String(label).substring(0, 120) : null
                }, true);
            };

            function sendHit() {
                updateScroll();
                var payload = {
                    scope: scope,
                    path: window.location.pathname,
                    title: (document.title || '').substring(0, 160),
                    referrer: document.referrer || null,
                    utm_source: getQueryParam('utm_source'),
                    utm_medium: getQueryParam('utm_medium'),
                    utm_campaign: getQueryParam('utm_campaign'),
                    board_user_id: boardUserId,
                    board_username: boardUsername
                };
                if (!window.fetch) return;
                fetch('/_t/hit', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                    credentials: 'same-origin'
                }).then(function (res) {
                    if (res && res.ok && res.status === 200) return res.json();
                    return null;
                }).then(function (data) {
                    if (data && data.id) {
                        viewId = data.id;
                    }
                }).catch(function () {});
            }

            window.addEventListener('scroll', updateScroll, { passive: true });
            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'hidden') {
                    sendPing(true);
                    lastTick = 0;
                } else {
                    lastTick = Date.now();
                }
            });
            window.addEventListener('pagehide', function () { sendPing(true); });
            window.addEventListener('beforeunload', function () { sendPing(true); });

            var timer = setInterval(function () {
                if (document.visibilityState === 'hidden') return;
                var sec = Math.floor(activeMs / 1000);
                if (scope === 'board' && sec >= maxDurationSec) {
                    clearInterval(timer);
                    return;
                }
                sendPing(false);
            }, pingIntervalMs);

            if (scope === 'public') {
                document.addEventListener('click', function (e) {
                    var el = e.target;
                    while (el && el !== document && el.tagName !== 'A' && el.tagName !== 'BUTTON') {
                        el = el.parentNode;
                    }
                    if (!el || el === document) return;
                    var customEvent = el.getAttribute('data-track-event');
                    if (customEvent) {
                        window.tlTrack(customEvent, el.getAttribute('data-track-label') || (el.textContent || '').trim().substring(0, 60));
                        return;
                    }
                    var href = (el.getAttribute('href') || '').toLowerCase();
                    if (href.indexOf('tel:') === 0 || href.indexOf('rubika.ir') !== -1 || href.indexOf('t.me/') !== -1 || href.indexOf('ble.ir/') !== -1) {
                        window.tlTrack('contact_click', href.substring(0, 80));
                    } else if (href.indexOf('/downloads/') !== -1 || href.indexOf('.apk') !== -1) {
                        window.tlTrack('apk_download', href.substring(0, 80));
                    } else if (href.indexOf('/admin/register') !== -1) {
                        window.tlTrack('cta_click', (el.textContent || 'register').trim().substring(0, 60));
                    } else if (href.indexOf('/pricing') !== -1) {
                        window.tlTrack('plan_click', (el.textContent || 'pricing').trim().substring(0, 60));
                    }
                }, true);
            }

            if (document.readyState === 'complete') {
                sendHit();
            } else {
                window.addEventListener('load', sendHit);
            }
        })();
    </script>
@endif
