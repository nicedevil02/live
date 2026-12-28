<?php

namespace App\Http\Controllers;

use App\Models\MarketCache;
use App\Services\MarketService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PublicPageController extends Controller
{
    protected MarketService $marketService;

    public function __construct(MarketService $marketService)
    {
        $this->marketService = $marketService;
    }

    /**
     * صفحه اصلی و لندینگ‌پیج تجاری طلالایو ویژه معرفی و جذب طلافروشان
     */
    public function home()
    {
        return view('pages.home');
    }

    /**
     * صفحه فرود اختصاصی تابلوی هوشمند طلافروشی (ستون تجاری B2B)
     */
    public function smartGoldBoard()
    {
        return view('pages.smart-gold-board');
    }

    /**
     * صفحه فرود تخصصی مقایسه تابلو LED و تلویزیون هوشمند (تسخیر بازار LED)
     */
    public function ledVsSmartBoard()
    {
        return view('pages.led-vs-smart-board');
    }

    /**
     * صفحه تعرفه‌ها و شفافیت قیمت اشتراک طلالایو
     */
    public function pricing()
    {
        return view('pages.pricing');
    }

    /**
     * راهنمای جامع اتصال تلویزیون به تابلوی طلا بدون کیس و کابل
     */
    public function tvSetupGuide()
    {
        return view('pages.tv-setup-guide');
    }

    /**
     * لندینگ تجاری نرخ‌نامه دیجیتال طلافروشی جایگزین تابلوهای ۷ رقمه
     */
    public function digitalRateBoard()
    {
        return view('pages.digital-rate-board');
    }

    /**
     * لندینگ تجاری تابلو طلا بدون دستگاه ویژه اجرای تمام‌ابری روی تلویزیون
     */
    public function goldBoardWithoutDevice()
    {
        return view('pages.gold-board-without-device');
    }

    /**
     * صفحه مقایسه تابان گوهر با طلالایو
     */
    public function compareTabangohar()
    {
        return view('pages.compare.tabangohar');
    }

    /**
     * صفحه مقایسه تابلوی TGJU با طلالایو
     */
    public function compareTgjuTv()
    {
        return view('pages.compare.tgju-tv');
    }

    /**
     * صفحه مقایسه اپلیکیشن تابلو طلا با طلالایو
     */
    public function compareTablotala()
    {
        return view('pages.compare.tablotala');
    }

    /**
     * لندینگ تجاری تابلو آنلاین قیمت طلا و مسکوکات با نرخ لحظه‌ای
     */
    public function onlineGoldPriceBoard()
    {
        return view('pages.online-gold-price-board');
    }

    /**
     * لندینگ تجاری سیستم و دستگاه اعلام نرخ طلا و ارز (جایگزین ابری)
     */
    public function goldRateDisplaySystem()
    {
        return view('pages.gold-rate-display-system');
    }

    /**
     * لندینگ تجاری تابلو صرافی و نرخ ارز برای تلویزیون هوشمند
     */
    public function currencyExchangeBoard()
    {
        return redirect()->route('public.smart-gold-board', [], 301);
    }

    /**
     * لندینگ تجاری تابلو نرخ نقره و شمش برای تلویزیون
     */
    public function silverBullionBoard()
    {
        return view('pages.silver-bullion-board');
    }

    /**
     * راهنمای فنی راه‌اندازی تابلو طلا روی اندروید تی‌وی و باکس اندروید
     */
    public function androidTvGoldBoard()
    {
        return view('pages.android-tv-gold-board');
    }

    /**
     * درباره طلالایو (سیگنال E-E-A-T و هویت برند)
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * تماس با ما و پشتیبانی اختصاصی طلالایو
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * شرایط و قوانین استفاده از خدمات
     */
    public function terms()
    {
        return view('pages.terms');
    }

    /**
     * حریم خصوصی و امنیت اطلاعات کاربران
     */
    public function privacy()
    {
        return view('pages.privacy');
    }

    /**
     * ماشین‌حساب آنلاین جامع طلا و مسکوکات
     */
    public function goldCalculator()
    {
        $data = $this->getGatedRatesData();
        return view('pages.gold-calculator', $data);
    }

    /**
     * ابزار تخصصی ۱: ماشین‌حساب محاسبه قیمت طلا با اجرت، سود و مالیات
     */
    public function toolGoldPrice()
    {
        $data = $this->getGatedRatesData();
        return view('pages.tools.gold-price-calculator', $data);
    }

    /**
     * ابزار تخصصی ۲: محاسبه‌گر آنلاین حباب انواع سکه با فرمول بانک مرکزی
     */
    public function toolCoinBubble()
    {
        $data = $this->getGatedRatesData();
        return view('pages.tools.coin-bubble', $data);
    }

    /**
     * ابزار تخصصی ۳: تبدیل مظنه مثقال ۱۷ به گرم طلای ۱۸ عیار
     */
    public function toolMesghal()
    {
        $data = $this->getGatedRatesData();
        return view('pages.tools.mesghal', $data);
    }

    /**
     * ابزار تخصصی ۴: محاسبه‌گر تخصصی طلای آبشده، شرطی و انگ
     */
    public function toolMeltedGold()
    {
        $data = $this->getGatedRatesData();
        return view('pages.tools.melted-gold', $data);
    }

    /**
     * ابزار تخصصی ۵: تبدیل عیار طلا (۷۵۰، ۷۰۵، ۹۹۹ و...)
     */
    public function toolKaratConverter()
    {
        $data = $this->getGatedRatesData();
        return view('pages.tools.karat-converter', $data);
    }

    /**
     * ابزار تخصصی ۶: ماشین‌حساب آنلاین محاسبه اجرت ساخت طلا
     */
    public function toolWageCalculator()
    {
        $data = $this->getGatedRatesData();
        return view('pages.tools.wage-calculator', $data);
    }

    /**
     * ابزار تخصصی ۷: محاسبه‌گر آنلاین قیمت‌گذاری طلای دست دوم و مستعمل
     */
    public function toolSecondHandGold()
    {
        $data = $this->getGatedRatesData();
        return view('pages.tools.second-hand-gold', $data);
    }

    /**
     * ابزار تخصصی ۸: عکس‌ساز رایگان استوری و پست نرخ روز طلا با نام و لوگوی گالری
     */
    public function toolStoryMaker()
    {
        $data = $this->getGatedRatesData();
        $tehranNow = now('Asia/Tehran');
        $data['jalaliToday'] = \App\Models\User::toJalali($tehranNow, false);
        $data['tehranTime'] = $tehranNow->format('H:i');
        return view('pages.tools.story-maker', $data);
    }

    /**
     * هاب مقالات، پایگاه دانش و راهنماهای صنف طلا و جواهر
     */
    public function guidesIndex()
    {
        return view('pages.guides-index');
    }

    /**
     * نمایش تک مقاله پایگاه دانش
     */
    public function guideShow(string $slug)
    {
        $guides = [
            'gold-price-formula-18k' => [
                'title' => 'فرمول دقیق محاسبه قیمت طلا ۱۸ عیار با اجرت، طلای دست دوم و سود در طلا فروشی',
                'description' => 'آموزش گام‌به‌گام نحوه محاسبه فاکتور طلا، طلای دست دوم، طلای کم‌اجرت، سود ۷ درصد مغازه طلا فروشی و قانون جدید مالیات در سال ۱۴۰۵.',
                'date' => '۱۴۰۴/۰۶/۲۰',
                'image' => 'images/guides/gold-price-formula-18k.webp',
                'view' => 'pages.guides.gold-price-formula',
            ],
            'gold-tax-regulations' => [
                'title' => 'قانون جدید مالیات طلا و اجرت در سامانه مودیان صنف طلا و مغازه طلا فروشی',
                'description' => 'بررسی کامل تکالیف مالیاتی طلافروشان و مغازه‌های طلا فروشی، نحوه محاسبه مالیات ۹ درصدی روی اجرت و سود، و ثبت در پایانه فروشگاهی.',
                'date' => '۱۴۰۴/۰۶/۱۸',
                'image' => 'images/guides/gold-tax-regulations.webp',
                'view' => 'pages.guides.gold-tax-regulations',
            ],
            'best-tv-for-jewelry-shop' => [
                'title' => 'راهنمای انتخاب بهترین تلویزیون برای تابلو طلا فروشی و مغازه طلافروشی',
                'description' => 'مقایسه تلویزیون‌های مناسب تابلو طلا فروشی و تابلوی طلافروشی (سامسونگ، ال‌جی، سونی و اسنوا) از نظر زاویه دید، طول عمر پنل و روشنایی در ویترین.',
                'date' => '۱۴۰۴/۰۶/۱۵',
                'image' => 'images/guides/best-tv-gold-shop.webp',
                'view' => 'pages.guides.best-tv-for-jewelry-shop',
            ],
            'how-to-calculate-coin-bubble' => [
                'title' => 'فرمول محاسبه حباب سکه امامی، بهار آزادی، نیم سکه و ربع سکه با انس جهانی',
                'description' => 'نحوه محاسبه ارزش ذاتی و حباب سکه امامی، تمام بهار آزادی، نیم سکه و ربع سکه بر اساس وزن، عیار ۹۰۰ و نرخ لحظه ای طلا و تتر دیجیتال.',
                'date' => '۱۴۰۴/۰۶/۱۲',
                'image' => 'images/guides/coin-bubble-calculation.webp',
                'view' => 'pages.guides.coin-bubble-calculation',
            ],
            'mazaneh-fardaei' => [
                'title' => 'مظنه فردایی چیست و چه فرقی با مظنه نقدی دارد؟',
                'description' => 'بررسی تفاوت مظنه فردایی و مظنه نقدی در بازار طلا، فرمول تبدیل مثقال ۱۷ به ۱۸ عیار با مثال عددی ۱ و نحوه نمایش در تابلوی طلالایو.',
                'date' => '۱۴۰۵/۰۱/۱۵',
                'image' => 'images/guides/mazaneh-fardaei.webp',
                'view' => 'pages.guides.mazaneh-fardaei',
            ],
            'motefareghe-18' => [
                'title' => 'تعویض و خرید متفرقه ۱۸ چیست؟ راهنمای طلافروش',
                'description' => 'تعویض و خرید متفرقه ۱۸ چیست؟ تفاوت ۲ نرخ طلای متفرقه، نمونه فاکتور تعویض با برچسب مثال و نحوه نمایش در تابلوی طلالایو. مطالعه کنید.',
                'date' => '۱۴۰۵/۰۱/۱۶',
                'image' => 'images/guides/motefareghe-18.webp',
                'view' => 'pages.guides.motefareghe-18',
            ],
            'goldsmith-legal-profit' => [
                'title' => 'سود قانونی طلافروشی چند درصد است؟ (۱۴۰۵)',
                'description' => 'سود قانونی طلافروشی چند درصد است؟ تفکیک ۳ جزء فاکتور طلا (سود ۷٪، اجرت و مالیات)، فرمول محاسبه قانونی و بررسی مصوبه اتحادیه طلا. مطالعه کنید.',
                'date' => '۱۴۰۵/۰۱/۱۸',
                'image' => 'images/guides/goldsmith-legal-profit.webp',
                'view' => 'pages.guides.goldsmith-legal-profit',
            ],
            'led-board-price-1405' => [
                'title' => 'قیمت تابلو ال ای دی طلافروشی در ۱۴۰۵ (راهنمای کامل)',
                'description' => 'لیست قیمت تابلو ال ای دی طلافروشی در ۱۴۰۵: بررسی قیمت متری انواع ماژول P10، هزینه‌های پنهان ساخت و مقایسه اقتصادی با تلویزیون. همین حالا مطالعه کنید.',
                'date' => '۱۴۰۵/۰۱/۲۰',
                'image' => 'images/guides/led-board-price-1405.webp',
                'view' => 'pages.guides.led-board-price-1405',
            ],
            'gold-hallmark-inquiry' => [
                'title' => 'استعلام انگ طلا و ری‌گیری: راهنمای کامل',
                'description' => 'راهنمای استعلام انگ طلا و آزمایشگاه‌های ری‌گیری: روش خواندن شماره پاکت و عیار ۷۵۰ آبشده به همراه نکات رهگیری در سال ۱۴۰۵. همین حالا روش استعلام را بخوانید.',
                'date' => '۱۴۰۵/۰۱/۲۲',
                'image' => 'images/guides/gold-hallmark-inquiry.webp',
                'view' => 'pages.guides.gold-hallmark-inquiry',
            ],
            'samsung-tizen-gold-board' => [
                'title' => 'تابلو قیمت طلا روی تلویزیون سامسونگ (Tizen) | طلالایو',
                'description' => 'راهنمای گام‌به‌گام اتصال مرورگر تایزن تلویزیون‌های سامسونگ به سامانه تابلوی طلالایو بدون نیاز به دانگل در سال ۱۴۰۵. همین حالا تابلوی مغازه را رایگان فعال کنید.',
                'date' => '۱۴۰۵/۰۱/۲۳',
                'image' => 'images/guides/samsung-tizen-gold-board.webp',
                'view' => 'pages.guides.samsung-tizen-gold-board',
            ],
            'lg-webos-gold-board' => [
                'title' => 'تابلو قیمت طلا روی تلویزیون ال‌جی (webOS) | طلالایو',
                'description' => 'آموزش تنظیمات اتصال مرورگر webOS تلویزیون‌های ال‌جی به تابلوی طلا و فعال‌سازی حالت تمام‌صفحه در سال ۱۴۰۵. همین حالا ۵ دقیقه‌ای تابلوی مغازه را فعال کنید.',
                'date' => '۱۴۰۵/۰۱/۲۴',
                'image' => 'images/guides/lg-webos-gold-board.webp',
                'view' => 'pages.guides.lg-webos-gold-board',
            ],
        ];

        if (!isset($guides[$slug])) {
            abort(404, 'مقاله مورد نظر در پایگاه دانش طلالایو یافت نشد.');
        }

        $guide = $guides[$slug];
        return view($guide['view'], ['guide' => $guide, 'slug' => $slug]);
    }

    /**
     * نمایه و فهرست شهرهای فعال بازار طلا (Local SEO Index)
     */
    public function citiesIndex()
    {
        $allCities = config('cities', []);
        $featuredCities = array_filter($allCities, function (array $info): bool {
            return !empty($info['union_text']) && !empty($info['bazaar_text']);
        });

        uasort($featuredCities, function (array $a, array $b): int {
            return (int) !empty($b['is_capital']) <=> (int) !empty($a['is_capital']);
        });

        return view('pages.cities.index', [
            'cities' => $featuredCities,
            'totalCityCount' => count($allCities),
        ]);
    }

    /**
     * لندینگ‌های محلی و شهرهای قطب بازار طلا (Local SEO Hub)
     */
    public function cityHub(string $city)
    {
        $cityData = config('cities', []);

        if (!isset($cityData[$city])) {
            abort(404, 'شهر مورد نظر یافت نشد.');
        }

        $ratesData = $this->getGatedRatesData();

        return view('pages.cities.hub', array_merge($ratesData, [
            'city' => $city,
            'info' => $cityData[$city],
        ]));
    }

    protected function hasLiveRateAccess(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }
        if ($user->is_super_admin) {
            return true;
        }
        return (bool) $user->is_approved && !$user->isExpired();
    }

    protected function hasValidRateApiToken(Request $request): bool
    {
        $rawCron = $request->query('token') ?? $request->header('X-Cron-Token');
        $cronToken = is_string($rawCron) ? $rawCron : '';
        $expectedCron = (string) (config('services.cron.token') ?? '');
        if ($expectedCron !== '' && $cronToken !== '' && hash_equals($expectedCron, $cronToken)) {
            return true;
        }

        if ($this->hasLiveRateAccess()) {
            return true;
        }

        $candidates = [
            $request->query('key'),
            $request->query('device_token'),
            $request->cookie('display_token'),
            $request->header('X-Display-Token'),
            $request->header('X-Device-Token'),
        ];

        $tokens = [];
        foreach ($candidates as $raw) {
            if (is_string($raw)) {
                $trimmed = trim($raw);
                if ($trimmed !== '' && !in_array($trimmed, $tokens, true)) {
                    $tokens[] = $trimmed;
                }
            }
        }

        if (empty($tokens)) {
            return false;
        }

        $activeUser = \App\Models\User::whereIn('display_token', $tokens)->first();
        if ($activeUser && ($activeUser->is_super_admin || ($activeUser->is_approved && !$activeUser->isExpired()))) {
            return true;
        }

        try {
            if (Schema::hasTable('tv_devices')) {
                $userIds = \App\Models\TvDevice::whereNull('revoked_at')
                    ->whereIn('device_token', $tokens)
                    ->pluck('user_id')
                    ->unique()
                    ->all();
                if (!empty($userIds)) {
                    $users = \App\Models\User::whereIn('id', $userIds)->get();
                    foreach ($users as $u) {
                        if ($u->is_super_admin || ($u->is_approved && !$u->isExpired())) {
                            return true;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Public rate API token check error: ' . $e->getMessage());
        }

        return false;
    }

    protected function getEmptyRatesData(): array
    {
        return [
            'hasRealRates' => false,
            'isRateGated'  => true,
            'rates'        => [
                'gold18'         => 0.0,
                'gold24'         => 0.0,
                'mesghal'        => 0.0,
                'ons'            => 0.0,
                'usdt'           => 0.0,
                'oil_brent'      => 0.0,
                'silver_ounce'   => 0.0,
                'global_mesghal' => 0.0,
                'coin_emami'     => 0.0,
                'coin_bahar'     => 0.0,
                'coin_nim'       => 0.0,
                'coin_half'      => 0.0,
                'coin_rob'       => 0.0,
                'coin_quarter'   => 0.0,
                'coin_gerami'    => 0.0,
            ],
            'lastUpdated' => '',
            'apiTime'     => '',
        ];
    }

    protected function getGatedRatesData(): array
    {
        if (!$this->hasLiveRateAccess()) {
            return $this->getEmptyRatesData();
        }

        $data = $this->getRatesData();
        $data['isRateGated'] = false;
        return $data;
    }

    /**
     * استخراج مستقیم نرخ‌های تابلوی طلالایو برای ماشین‌حساب‌ها و ابزارها
     */
    protected function getRatesData(): array
    {
        $cached = Cache::get('public_rates_data_v1');
        if (is_array($cached) && isset($cached['rates'])) {
            $lastFetch = $cached['lastFetch'] ?? null;
            return [
                'hasRealRates' => $cached['hasRealRates'],
                'rates'        => $cached['rates'],
                'lastUpdated'  => $lastFetch ? Carbon::parse($lastFetch)->diffForHumans() : 'لحظه‌ای',
                'apiTime'      => $cached['apiTime'] ?? '---',
            ];
        }

        $fetchFailed = false;
        try {
            $rawRates = MarketCache::all()->keyBy('symbol');
            $lastFetch = MarketCache::max('fetched_at');
            $apiTime = Cache::get('market_api_last_time', '---');
        } catch (\Throwable $e) {
            $fetchFailed = true;
            $rawRates = collect();
            $lastFetch = null;
            $apiTime = '---';
        }

        // استخراج مستقیم نرخ طلای ۱۸ و ۲۴ عیار و مثقال از تابلوی خودمان
        $gold18 = (float)($rawRates->get('gold18')?->value ?? $rawRates->get('raw_gold18')?->value ?? 0);
        $gold24 = (float)($rawRates->get('gold24')?->value ?? $rawRates->get('raw_gold24')?->value ?? 0);
        $mesghal = (float)($rawRates->get('mesghal17')?->value ?? 0);

        // استخراج انس جهانی، تتر، نفت برنت، نقره و مظنه جهانی
        $ons = (float)($rawRates->get('ounce')?->value ?? $rawRates->get('ons_gold')?->value ?? 0);
        $usdt = (float)($rawRates->get('usdt')?->value ?? $rawRates->get('usd')?->value ?? $rawRates->get('usd_sell')?->value ?? 0);
        $oilBrent = (float)($rawRates->get('oil_brent')?->value ?? 0);
        $silverOunce = (float)($rawRates->get('silver_ounce')?->value ?? 0);
        $globalMesghal = (float)($rawRates->get('global_mesghal')?->value ?? ($ons > 0 && $usdt > 0 ? round(($ons * $usdt) / 9.5742) : 0));

        // استخراج مستقیم قیمت مسکوکات دقیقاً از تابلوی خودمان (coin_emami, coin_bahar, coin_nim, coin_rob, coin_gerami)
        $coinEmami = (float)($rawRates->get('coin_emami')?->value ?? 0);
        $coinBahar = (float)($rawRates->get('coin_bahar')?->value ?? 0);
        $coinNim = (float)($rawRates->get('coin_nim')?->value ?? $rawRates->get('coin_half')?->value ?? 0);
        $coinRob = (float)($rawRates->get('coin_rob')?->value ?? $rawRates->get('coin_quarter')?->value ?? 0);
        $coinGerami = (float)($rawRates->get('coin_gerami')?->value ?? 0);

        // در صورت خالی بودن اولیه دیتابیس محلی
        if ($gold18 <= 0 && $mesghal > 0) {
            $gold18 = round($mesghal / MarketService::MESGHAL_TO_GRAM_18K);
        }

        $rates = [
            'gold18'         => $gold18,
            'gold24'         => $gold24 > 0 ? $gold24 : round($gold18 * (24 / 18)),
            'mesghal'        => $mesghal > 0 ? $mesghal : round($gold18 * MarketService::MESGHAL_TO_GRAM_18K),
            'ons'            => $ons,
            'usdt'           => $usdt,
            'oil_brent'      => $oilBrent,
            'silver_ounce'   => $silverOunce,
            'global_mesghal' => $globalMesghal,
            'coin_emami'     => $coinEmami,
            'coin_bahar'     => $coinBahar,
            'coin_nim'       => $coinNim,
            'coin_half'      => $coinNim,
            'coin_rob'       => $coinRob,
            'coin_quarter'   => $coinRob,
            'coin_gerami'    => $coinGerami,
        ];

        $hasRealRates = ($gold18 > 0);
        if (!$fetchFailed && $hasRealRates) {
            Cache::put('public_rates_data_v1', [
                'hasRealRates' => $hasRealRates,
                'rates'        => $rates,
                'lastFetch'    => $lastFetch ? Carbon::parse($lastFetch)->toIso8601String() : null,
                'apiTime'      => $apiTime,
            ], 5);
        }

        return [
            'hasRealRates' => $hasRealRates,
            'rates'        => $rates,
            'lastUpdated'  => $lastFetch ? Carbon::parse($lastFetch)->diffForHumans() : 'لحظه‌ای',
            'apiTime'      => $apiTime,
        ];
    }

    /**
     * مسیرهای مسدودشده دموی عمومی، ویجت امبد و مستندات API
     */
    public function demo()
    {
        return redirect()->route('admin.register', [], 301);
    }

    public function widgetGuide()
    {
        return redirect()->route('public.pricing', [], 301);
    }

    public function widgetEmbed(Request $request)
    {
        $loginUrl = e(route('admin.login'));
        $html = "<!DOCTYPE html><html lang='fa' dir='rtl'><head><meta charset='UTF-8'><meta name='viewport' content='width=device-width,initial-scale=1'><meta name='robots' content='noindex,nofollow'><title>برای نرخ لحظه‌ای وارد شوید | طلالایو</title><style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px;background:#fffffe;color:#0d0d0c;font-family:Vazirmatn,Tahoma,sans-serif;text-align:center}.box{max-width:340px;width:100%;padding:20px;border:1px solid #e7e2d9;border-radius:16px;background:#faf9f6}h1{margin:0 0 8px;font-size:15px;font-weight:700}p{margin:0 0 14px;font-size:12px;color:#57534e;line-height:1.7}a{display:inline-block;padding:8px 18px;border-radius:10px;background:#0d0d0c;color:#fffffe;text-decoration:none;font-size:12px;font-weight:700}</style></head><body><div class='box'><h1>برای نرخ لحظه‌ای وارد شوید</h1><p>نمایش نرخ‌های زنده طلا و سکه ویژه کاربران عضو طلالایو است.</p><a href='{$loginUrl}' target='_top'>ورود به حساب</a></div></body></html>";

        return response($html, 403, [
            'Content-Type'  => 'text/html; charset=utf-8',
            'X-Robots-Tag'  => 'noindex, nofollow',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    /**
     * وب‌سرویس RESTful نرخ لحظه‌ای طلا، سکه و ارز (محافظت‌شده با احراز هویت)
     */
    public function apiRates(Request $request)
    {
        if (!$this->hasValidRateApiToken($request)) {
            return response()->json([
                'status'    => 'error',
                'message'   => 'برای نرخ لحظه‌ای وارد شوید',
                'login_url' => url('/admin/login'),
            ], 401, [
                'Content-Type'  => 'application/json; charset=utf-8',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            ], JSON_UNESCAPED_UNICODE);
        }

        $ratesData = $this->getRatesData();
        $rates = $ratesData['rates'];

        return response()->json([
            'status' => 'success',
            'attribution' => [
                'provider' => 'سامانه تابلوی طلای آنلاین طلالایو',
                'website' => 'https://talalive.ir',
                'terms' => 'استفاده از این وب‌سرویس صرفاً با دسترسی معتبر مجاز است.'
            ],
            'rate_limits' => [
                'allowed_requests_per_minute' => 60,
                'throttle_policy' => 'IP-based sliding window'
            ],
            'timestamp' => now()->toIso8601String(),
            'api_time' => $ratesData['apiTime'] ?? 'لحظه‌ای',
            'currency' => 'IRR (Toman)',
            'data' => [
                'gold' => [
                    'gram_18k' => [
                        'name' => 'طلای ۱۸ عیار (گرم)',
                        'price' => (float)$rates['gold18'],
                        'unit' => 'تومان'
                    ],
                    'gram_24k' => [
                        'name' => 'طلای ۲۴ عیار (گرم)',
                        'price' => (float)$rates['gold24'],
                        'unit' => 'تومان'
                    ],
                    'mesghal_17k' => [
                        'name' => 'آبشده',
                        'price' => (float)$rates['mesghal'],
                        'unit' => 'تومان'
                    ],
                    'ounce_global' => [
                        'name' => 'انس جهانی طلا',
                        'price' => (float)$rates['ons'],
                        'unit' => 'دلار'
                    ],
                ],
                'coins' => [
                    'emami' => [
                        'name' => 'سکه تمام طرح جدید (امامی)',
                        'price' => (float)$rates['coin_emami'],
                        'unit' => 'تومان'
                    ],
                    'bahar' => [
                        'name' => 'سکه تمام بهار آزادی (طرح قدیم)',
                        'price' => (float)$rates['coin_bahar'],
                        'unit' => 'تومان'
                    ],
                    'half' => [
                        'name' => 'نیم سکه بهار آزادی',
                        'price' => (float)$rates['coin_nim'],
                        'unit' => 'تومان'
                    ],
                    'quarter' => [
                        'name' => 'ربع سکه بهار آزادی',
                        'price' => (float)$rates['coin_rob'],
                        'unit' => 'تومان'
                    ],
                    'gerami' => [
                        'name' => 'سکه گرمی',
                        'price' => (float)$rates['coin_gerami'],
                        'unit' => 'تومان'
                    ],
                ],
                'commodities' => [
                    'usdt' => [
                        'name' => 'تتر (دلار دیجیتال)',
                        'price' => (float)($rates['usdt'] ?? 0),
                        'unit' => 'تومان'
                    ],
                    'oil_brent' => [
                        'name' => 'نفت برنت',
                        'price' => (float)($rates['oil_brent'] ?? 0),
                        'unit' => 'دلار'
                    ],
                    'silver_ounce' => [
                        'name' => 'انس جهانی نقره',
                        'price' => (float)($rates['silver_ounce'] ?? 0),
                        'unit' => 'دلار'
                    ],
                    'global_mesghal' => [
                        'name' => 'مظنه جهانی طلا',
                        'price' => (float)($rates['global_mesghal'] ?? 0),
                        'unit' => 'تومان'
                    ],
                ]
            ]
        ], 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function apiDocs()
    {
        return redirect()->route('public.pricing', [], 301);
    }

    /**
     * صفحه فرود معرفی و دانلود اپلیکیشن موبایل و تلویزیون طلالایو
     */
    public function appLanding()
    {
        return view('pages.app');
    }
}
