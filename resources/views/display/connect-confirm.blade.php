<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#09090b">
    <meta name="robots" content="noindex, nofollow">
    <title>اتصال تلویزیون به تابلوی زنده | طلالایو</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=2">
    <style>
        :root {
            --bg: #09090b;
            --card: #141417;
            --card-border: rgba(245, 158, 11, 0.28);
            --text: #fafaf9;
            --muted: #a8a29e;
            --gold: #f59e0b;
            --gold-bright: #fbbf24;
            --gold-ink: #0c0a09;
            --danger: #f87171;
            --ok: #34d399;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Vazirmatn, Tahoma, Arial, sans-serif;
            background:
                radial-gradient(circle at 20% 15%, rgba(245, 158, 11, 0.14), transparent 42%),
                radial-gradient(circle at 80% 85%, rgba(217, 119, 6, 0.10), transparent 45%),
                var(--bg);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            width: 100%;
            max-width: 560px;
            background: var(--card);
            border: 1px solid var(--card-border);
            border-radius: 28px;
            padding: 40px 32px;
            text-align: center;
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.55);
        }
        .icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 22px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.35);
            color: var(--gold-bright);
        }
        .icon-wrap.is-error {
            background: rgba(248, 113, 113, 0.12);
            border-color: rgba(248, 113, 113, 0.35);
            color: var(--danger);
        }
        .brand {
            font-size: 13px;
            font-weight: 700;
            color: var(--gold-bright);
            letter-spacing: 0.02em;
            margin-bottom: 10px;
        }
        h1 {
            margin: 0 0 14px;
            font-size: clamp(22px, 3vw, 28px);
            font-weight: 800;
            line-height: 1.45;
            color: var(--text);
        }
        .shop-badge {
            display: inline-block;
            margin: 6px 0 18px;
            padding: 10px 22px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.12);
            font-size: clamp(18px, 2.4vw, 22px);
            font-weight: 800;
            color: var(--gold-bright);
        }
        p {
            margin: 0 0 24px;
            font-size: 15px;
            line-height: 1.9;
            color: var(--muted);
        }
        .meta {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px 20px;
            margin-bottom: 26px;
            padding: 12px 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 13px;
            color: #d6d3d1;
        }
        .btn-primary {
            width: 100%;
            min-height: 58px;
            padding: 14px 24px;
            border: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: var(--gold-ink);
            font-family: inherit;
            font-size: 17px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 28px rgba(245, 158, 11, 0.35);
        }
        .btn-primary:focus-visible {
            outline: 4px solid #fef3c7;
            outline-offset: 4px;
        }
        .btn-primary:disabled {
            opacity: 0.7;
            cursor: wait;
            transform: none;
        }
        .btn-secondary {
            width: 100%;
            min-height: 48px;
            margin-top: 12px;
            padding: 12px 20px;
            border-radius: 14px;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #e7e5e4;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-secondary:focus-visible {
            outline: 3px solid var(--gold-bright);
            outline-offset: 3px;
        }
        .hint {
            margin-top: 18px;
            margin-bottom: 0;
            font-size: 12px;
            color: #78716c;
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">طلالایو | تابلوی زنده نرخ طلا</div>

        @if($state === 'ready')
            <div class="icon-wrap" aria-hidden="true">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="13" rx="2"/>
                    <path d="M8 21h8"/>
                    <path d="M12 17v4"/>
                </svg>
            </div>

            <h1>تایید اتصال این نمایشگر</h1>
            <div class="shop-badge">{{ $shopName }}</div>
            <p>
                این لینک یکبار مصرف است. با زدن دکمه زیر، همین تلویزیون یا مرورگر به تابلوی زنده گالری شما متصل می‌شود و نرخ‌های لحظه‌ای باز خواهند شد.
            </p>

            <div class="meta">
                <span>اعتبار لینک تا: <strong dir="ltr">{{ $expiresJalali }}</strong></span>
                @if(!empty($cityName))
                    <span>شهر: <strong>{{ $cityName }}</strong></span>
                @endif
                <span>سقف هم‌زمان: <strong>{{ $maxDevices }} نمایشگر</strong></span>
            </div>

            <form method="POST" action="{{ route('tv.connect.confirm', ['code' => $code]) }}" id="connectConfirmForm">
                @csrf
                <button type="submit" class="btn-primary" id="confirmConnectBtn" autofocus>
                    <span>تایید و باز کردن تابلوی زنده</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 12H5"/>
                        <path d="m12 19-7-7 7-7"/>
                    </svg>
                </button>
            </form>

            <p class="hint">برای تایید با ریموت تلویزیون، کلید OK را فشار دهید.</p>
        @else
            <div class="icon-wrap is-error" aria-hidden="true">
                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m10.3 3.9-8.5 14.7A2 2 0 0 0 3.5 21h17a2 2 0 0 0 1.7-2.4L13.7 3.9a2 2 0 0 0-3.4 0z"/>
                    <path d="M12 9v4"/>
                    <path d="M12 17h.01"/>
                </svg>
            </div>

            @if($state === 'used')
                <h1>این لینک قبلاً استفاده شده است</h1>
                <p>هر لینک اتصال فقط یک بار معتبر است. برای اتصال نمایشگر جدید، از بخش «تلویزیون‌های من» در پنل مدیریت یک لینک یکبار مصرف جدید بسازید یا از کد صفحه تلویزیون استفاده کنید.</p>
            @elseif($state === 'expired')
                <h1>مهلت این لینک به پایان رسیده است</h1>
                <p>اعتبار لینک یکبار مصرف ۷۲ ساعته منقضی شده است. لطفاً از پنل مدیریت خود (بخش تلویزیون‌های من) یک لینک جدید ایجاد نمایید.</p>
            @elseif($state === 'unapproved')
                <h1>حساب در انتظار تایید مدیریت</h1>
                <p>حساب کاربری این گالری هنوز تایید نشده است. پس از تایید، می‌توانید مجدداً این لینک را تایید کنید.</p>
            @elseif($state === 'subscription_expired')
                <h1>پایان اعتبار اشتراک گالری</h1>
                <p>اعتبار اشتراک تابلوی این گالری به پایان رسیده است. پس از تمدید اشتراک در پنل مدیریت، اتصال تلویزیون مجدداً برقرار می‌شود.</p>
            @else
                <h1>کد اتصال معتبر نیست</h1>
                <p>لینک واردشده یافت نشد. لطفاً کد ۶ رقمی پیامک‌شده را مجدداً بررسی کنید یا از پنل مدیریت یک لینک اتصال جدید بسازید.</p>
            @endif

            <a href="{{ url('/tv') }}" class="btn-primary">دریافت کد اتصال روی تلویزیون</a>
            <a href="{{ route('admin.devices.index') }}" class="btn-secondary">ورود به بخش تلویزیون‌های من</a>
        @endif
    </main>

    <script>
        (function () {
            var form = document.getElementById('connectConfirmForm');
            var btn = document.getElementById('confirmConnectBtn');
            if (!form || !btn) return;
            form.addEventListener('submit', function () {
                btn.disabled = true;
                var label = btn.querySelector('span');
                if (label) label.textContent = 'در حال اتصال و باز کردن تابلو...';
            });
        })();
    </script>
</body>
</html>
