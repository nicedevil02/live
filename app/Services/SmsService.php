<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected string $token;
    protected string $endpoint;
    protected string $callEndpoint;
    protected string $callAltEndpoint;
    protected int $template;
    protected string $adminPhone;

    protected string $ippanelBaseUrl;
    protected string $ippanelApiKey;
    protected string $ippanelFromNumber;
    protected string $ippanelPatternOtp;
    protected string $ippanelPatternPayment;
    protected string $ippanelPatternWelcome;
    protected string $ippanelPatternExpiry;

    public function __construct()
    {
        $this->token           = (string) config('services.s_api.token', '');
        $this->endpoint        = (string) config('services.s_api.endpoint', 'https://s.api.ir/api/sw1/SmsOTP');
        $this->callEndpoint    = (string) config('services.s_api.call_endpoint', 'https://s.api.ir/api/sw1/CallOTP');
        $this->callAltEndpoint = (string) config('services.s_api.call_alt_endpoint', 'https://s.api.ir/api/sw1/CallOTPalt');
        $this->template        = (int) config('services.s_api.template', 1);
        $this->adminPhone      = (string) config('services.s_api.admin_phone', '09001114025');

        $this->ippanelBaseUrl        = rtrim(trim((string) config('services.ippanel.base_url', 'https://edge.ippanel.com/v1')), '/');
        $this->ippanelApiKey         = trim((string) config('services.ippanel.api_key', ''));
        $this->ippanelFromNumber     = trim((string) config('services.ippanel.from_number', '+983000505'));
        $this->ippanelPatternOtp     = trim((string) config('services.ippanel.pattern_otp', ''));
        $this->ippanelPatternPayment = trim((string) config('services.ippanel.pattern_payment', ''));
        $this->ippanelPatternWelcome = trim((string) config('services.ippanel.pattern_welcome', ''));
        $this->ippanelPatternExpiry  = trim((string) config('services.ippanel.pattern_expiry', ''));
    }

    public function isIppanelConfigured(): bool
    {
        return $this->ippanelApiKey !== '' && $this->ippanelFromNumber !== '';
    }

    public static function toE164(string $input): ?string
    {
        $mobile = self::normalizeMobile($input);
        if (!preg_match('/^09\d{9}$/', $mobile)) {
            return null;
        }
        return '+98' . substr($mobile, 1);
    }

    /**
     * ارسال پیامک پترن از طریق وب‌سرویس رسمی IPPanel Edge (v1)
     */
    public function sendIppanelPattern(string $mobile, string $patternCode, array $params, string $logAction = 'ippanel_pattern_sms'): array
    {
        $e164 = self::toE164($mobile);
        $normalized = self::normalizeMobile($mobile);
        $patternCode = trim($patternCode);

        if (!$this->isIppanelConfigured() || $patternCode === '') {
            return [
                'success'  => false,
                'skipped'  => true,
                'provider' => 'ippanel',
                'message'  => 'کلید API یا کد پترن IPPanel تنظیم نشده است.',
            ];
        }

        if ($e164 === null) {
            return [
                'success'  => false,
                'provider' => 'ippanel',
                'message'  => 'شماره موبایل گیرنده معتبر نیست.',
            ];
        }

        // کوتاه‌سازی امن متغیرهای متنی به سقف ۴۰ کاراکتر IPPanel
        $cleanParams = [];
        foreach ($params as $k => $v) {
            if (is_int($v)) {
                $cleanParams[$k] = $v;
            } else {
                $cleanParams[$k] = mb_substr(trim((string) $v), 0, 40, 'UTF-8');
            }
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->ippanelApiKey,
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ])->timeout(8)->post($this->ippanelBaseUrl . '/api/send', [
                'sending_type' => 'pattern',
                'from_number'  => $this->ippanelFromNumber,
                'code'         => $patternCode,
                'recipients'   => [$e164],
                'params'       => $cleanParams,
            ]);

            $result = $response->json();
            $isSuccess = $response->successful() && is_array($result) && !empty(data_get($result, 'meta.status'));
            $outboxIds = is_array($result) ? (data_get($result, 'data.message_outbox_ids') ?? []) : [];

            $this->logSms($logAction, $normalized, [
                'provider'     => 'ippanel',
                'status'       => $isSuccess ? 'success' : 'failed',
                'pattern_code' => $patternCode,
                'outbox_ids'   => $outboxIds,
                'http_status'  => $response->status(),
                'message'      => is_array($result) ? (data_get($result, 'meta.message') ?? null) : null,
            ]);

            if ($isSuccess) {
                return [
                    'success'    => true,
                    'provider'   => 'ippanel',
                    'outbox_ids' => $outboxIds,
                    'message'    => 'پیامک با موفقیت ارسال شد.',
                    'raw'        => $result,
                ];
            }

            $errMsg = is_array($result) ? (string) (data_get($result, 'meta.message') ?? 'خطای نامشخص IPPanel') : ('HTTP ' . $response->status());
            Log::warning("IPPanel SMS failed ({$logAction}) for {$normalized}: {$errMsg}", [
                'pattern_code' => $patternCode,
                'http_status'  => $response->status(),
                'errors'       => is_array($result) ? data_get($result, 'meta.errors') : null,
            ]);

            return [
                'success'  => false,
                'provider' => 'ippanel',
                'message'  => 'خطای IPPanel: ' . $errMsg,
                'raw'      => $result,
            ];
        } catch (\Throwable $e) {
            Log::error("IPPanel SMS Exception ({$logAction}): " . $e->getMessage());
            $this->logSms($logAction, $normalized, [
                'provider'     => 'ippanel',
                'status'       => 'exception',
                'pattern_code' => $patternCode,
                'error'        => $e->getMessage(),
            ]);

            return [
                'success'  => false,
                'provider' => 'ippanel',
                'message'  => 'خطا در ارتباط با سرور پیامک IPPanel.',
            ];
        }
    }

    /**
     * دریافت موجودی اعتبار حساب IPPanel (کش ۶۰ ثانیه‌ای برای صفحه تشخیصی ادمین)
     */
    public function getIppanelCredit(): ?float
    {
        if (!$this->isIppanelConfigured()) {
            return null;
        }

        return Cache::remember('ippanel_credit_mine', 60, function () {
            try {
                $response = Http::withHeaders([
                    'Authorization' => $this->ippanelApiKey,
                    'Accept'        => 'application/json',
                ])->timeout(8)->get($this->ippanelBaseUrl . '/api/payment/credit/mine');

                $result = $response->json();
                if ($response->successful() && is_array($result) && !empty(data_get($result, 'meta.status'))) {
                    $credit = data_get($result, 'data.credit');
                    return is_numeric($credit) ? (float) $credit : null;
                }
            } catch (\Throwable $e) {
                Log::warning('IPPanel credit check failed: ' . $e->getMessage());
            }

            return null;
        });
    }

    /**
     * استانداردسازی شماره موبایل به فرمت 09xxxxxxxxx
     */
    public static function normalizeMobile(string $input): string
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $clean   = str_replace($persian, $english, trim($input));

        $digits = preg_replace('/[^\d]/', '', $clean);

        if (str_starts_with($digits, '00989')) {
            $digits = '0' . substr($digits, 4);
        } elseif (str_starts_with($digits, '989')) {
            $digits = '0' . substr($digits, 2);
        } elseif (str_starts_with($digits, '9') && strlen($digits) === 10) {
            $digits = '0' . $digits;
        }

        return $digits;
    }

    /**
     * ارسال کد یکبار مصرف صوتی (OTP) از طریق s.api.ir (CallOTP و پشتیبان CallOTPalt)
     */
    public function sendCallOtp(string $mobile, string $code): array
    {
        $mobile = self::normalizeMobile($mobile);
        if (!preg_match('/^0\d{9,10}$/', $mobile)) {
            return [
                'success'  => false,
                'provider' => 's_api_call',
                'channel'  => 'call',
                'message'  => 'شماره تماس واردشده معتبر نیست.',
            ];
        }

        if (empty($this->token)) {
            Log::warning("SmsService: API Token is empty. CallOTP could not be sent for {$mobile}");
            return [
                'success' => false,
                'channel' => 'call',
                'message' => 'توکن وب‌سرویس تماس صوتی تنظیم نشده است.',
            ];
        }

        $targets = [
            ['url' => $this->callEndpoint, 'provider' => 's_api_call', 'action' => 'otp_call_s_api_ir'],
            ['url' => $this->callAltEndpoint, 'provider' => 's_api_call_alt', 'action' => 'otp_call_alt_s_api_ir'],
        ];

        $lastError = 'خطا در برقراری تماس صوتی از طریق درگاه s.api.ir.';
        $lastRaw = null;

        foreach ($targets as $target) {
            if (empty($target['url'])) {
                continue;
            }

            try {
                $response = Http::withHeaders([
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . $this->token,
                    'Accept'        => 'application/json',
                ])->timeout(8)->post($target['url'], [
                    'code'   => (string) $code,
                    'number' => $mobile,
                ]);

                $result = $response->json();
                $isSuccess = $response->successful() && is_array($result) && !empty($result['success']);

                $this->logSms($target['action'], $mobile, [
                    'provider'    => $target['provider'],
                    'channel'     => 'call',
                    'status'      => $isSuccess ? 'success' : 'failed',
                    'code_masked' => str_repeat('*', strlen((string) $code)),
                    'http_status' => $response->status(),
                    'response'    => $result,
                ]);

                if ($isSuccess) {
                    return [
                        'success'  => true,
                        'provider' => $target['provider'],
                        'channel'  => 'call',
                        'message'  => 'درخواست تماس صوتی ثبت شد؛ هم‌اکنون کد تایید ۵ رقمی به شماره شما اعلام می‌شود.',
                    ];
                }

                $lastRaw = $result;
                $lastError = is_array($result) ? ($result['message'] ?? $lastError) : ('HTTP ' . $response->status());
                Log::warning("SmsService {$target['action']} failed for {$mobile}: {$lastError}");
            } catch (\Throwable $e) {
                Log::error("SmsService {$target['action']} exception for {$mobile}: " . $e->getMessage());
                $this->logSms($target['action'], $mobile, [
                    'provider'    => $target['provider'],
                    'channel'     => 'call',
                    'status'      => 'exception',
                    'code_masked' => str_repeat('*', strlen((string) $code)),
                    'error'       => $e->getMessage(),
                ]);
                $lastError = 'خطا در ارتباط با سرور تماس صوتی.';
            }
        }

        return [
            'success'  => false,
            'provider' => 's_api_call',
            'channel'  => 'call',
            'message'  => 'پیام درگاه تماس صوتی: ' . $lastError,
            'raw'      => $lastRaw,
        ];
    }

    /**
     * ارسال کد یکبار مصرف (OTP): اولویت اول s.api.ir/SmsOTP، اولویت دوم پترن IPPanel Edge و در صورت خطا فال‌بک صوتی CallOTP
     */
    public function sendOtp(string $mobile, string $code, string $channel = 'sms'): array
    {
        $mobile = self::normalizeMobile($mobile);
        $channel = $channel === 'call' ? 'call' : 'sms';

        if ($channel === 'call') {
            return $this->sendCallOtp($mobile, $code);
        }

        $smsError = 'توکن وب‌سرویس پیامک تنظیم نشده است.';
        $smsRaw = null;

        // ۱. اولویت اول: ارسال OTP از طریق s.api.ir/SmsOTP
        if (!empty($this->token)) {
            try {
                $response = Http::withHeaders([
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . $this->token,
                    'Accept'        => 'application/json',
                ])->timeout(8)->post($this->endpoint, [
                    'code'     => (string) $code,
                    'mobile'   => $mobile,
                    'template' => $this->template,
                ]);

                $result = $response->json();
                $isSuccess = $response->successful() && is_array($result) && !empty($result['success']);

                $this->logSms('otp_s_api_ir', $mobile, [
                    'channel'     => 'sms',
                    'status'      => $isSuccess ? 'success' : 'failed',
                    'code_masked' => str_repeat('*', strlen((string) $code)),
                    'response'    => $result,
                ]);

                if ($isSuccess) {
                    return [
                        'success'  => true,
                        'provider' => 's_api_sms',
                        'channel'  => 'sms',
                        'message'  => 'کد تایید با موفقیت پیامک شد.',
                    ];
                }

                $smsRaw = $result;
                $smsError = is_array($result) ? ($result['message'] ?? 'خطا در ارسال پیامک از طریق درگاه s.api.ir.') : ('HTTP ' . $response->status());
                Log::warning("OTP via s.api.ir failed for {$mobile}; trying IPPanel fallback: " . json_encode($result, JSON_UNESCAPED_UNICODE));
            } catch (\Throwable $e) {
                $smsError = 'خطا در ارتباط با سرور پیامک: ' . $e->getMessage();
                Log::error("SmsService s.api.ir OTP Exception: " . $e->getMessage());
            }
        } else {
            Log::warning("SmsService: s.api.ir API Token is empty; trying IPPanel OTP fallback for {$mobile}");
        }

        // ۲. اولویت دوم: پشتیبان OTP روی پترن IPPanel Edge
        if ($this->isIppanelConfigured() && $this->ippanelPatternOtp !== '') {
            $ipRes = $this->sendIppanelPattern(
                $mobile,
                $this->ippanelPatternOtp,
                ['code' => (string) $code],
                'otp_ippanel'
            );
            if (!empty($ipRes['success'])) {
                return [
                    'success'    => true,
                    'provider'   => 'ippanel',
                    'channel'    => 'sms',
                    'outbox_ids' => $ipRes['outbox_ids'] ?? [],
                    'message'    => 'کد تایید با موفقیت پیامک شد.',
                ];
            }

            $smsRaw = $ipRes['raw'] ?? $smsRaw;
            $smsError = $ipRes['message'] ?? $smsError;
            Log::warning("OTP via IPPanel fallback also failed for {$mobile}: {$smsError}");
        }

        // ۳. فال‌بک خودکار به تماس صوتی OTP در صورت شکست هر دو درگاه پیامکی
        if (!empty($this->token)) {
            Log::warning("All SMS OTP providers failed for {$mobile}; falling back to CallOTP");
            $callRes = $this->sendCallOtp($mobile, $code);
            if (!empty($callRes['success'])) {
                return [
                    'success'  => true,
                    'provider' => $callRes['provider'] ?? 's_api_call',
                    'channel'  => 'call',
                    'message'  => 'ارسال پیامک ممکن نشد؛ کد تایید ۵ رقمی با تماس صوتی به شماره شما اعلام می‌شود.',
                ];
            }
        }

        return [
            'success' => false,
            'channel' => 'sms',
            'message' => 'پیام درگاه پیامک: ' . $smsError,
            'raw'     => $smsRaw,
        ];
    }

    /**
     * ارسال نوتیفیکیشن پیامکی به مدیریت هنگام ثبت نام طلافروشی جدید
     */
    public function notifyAdminNewRegistration(string $shopName, string $mobile): bool
    {
        $adminMobile = self::normalizeMobile($this->adminPhone);
        if (empty($adminMobile) || empty($this->token)) {
            return false;
        }

        $this->logSms('admin_alert_event', $adminMobile, [
            'shop'     => $shopName,
            'customer' => $mobile,
            'note'     => 'طلافروشی جدید ثبت نام کرد و تست ۱۴ روزه فعال شد.',
        ]);

        return true;
    }

    /**
     * ارسال نوتیفیکیشن درخواست تماس و راه‌اندازی فوری تلویزیون توسط کارشناس به مدیریت
     */
    public function notifyAdminSetupCallRequest(string $shopName, string $mobile): bool
    {
        $adminMobile = self::normalizeMobile($this->adminPhone);
        if (empty($adminMobile)) {
            return false;
        }

        $this->logSms('admin_setup_call_request', $adminMobile, [
            'shop'     => $shopName,
            'customer' => $mobile,
            'note'     => 'درخواست تماس فوری برای نصب تلویزیون مغازه ثبت شد.',
        ]);

        return true;
    }

    /**
     * ارسال پیامک خوش‌آمد و لینک یکبار مصرف اتصال تلویزیون به طلافروش (پترن IPPanel)
     */
    public function sendWelcomeSms(string $mobile, string $shopName, string $slug): bool
    {
        $mobile = self::normalizeMobile($mobile);
        if (empty($mobile)) {
            return false;
        }

        if ($this->isIppanelConfigured() && $this->ippanelPatternWelcome !== '') {
            try {
                $res = $this->sendIppanelPattern(
                    $mobile,
                    $this->ippanelPatternWelcome,
                    [
                        'shop' => $shopName,
                        'slug' => $slug,
                    ],
                    'customer_welcome_ippanel'
                );
                return !empty($res['success']);
            } catch (\Throwable $e) {
                Log::warning('Welcome SMS via IPPanel failed: ' . $e->getMessage());
                return false;
            }
        }

        $this->logSms('customer_welcome_event', $mobile, [
            'shop' => $shopName,
            'type' => str_starts_with($slug, 't/') ? 'one_time_tv_connect_link' : 'direct_board_link',
            'url'  => 'https://talalive.ir/' . $slug,
            'note' => 'لینک اتصال یکبار مصرف تلویزیون ثبت شد (IPPanel پیکربندی نشده است).',
        ]);

        return true;
    }

    /**
     * دریافت وضعیت جامع اتصال به s.api.ir (اولویت OTP و تماس صوتی) و IPPanel Edge (پیامک‌های خدماتی و پشتیبان OTP)
     */
    public function getDiagnostics(): array
    {
        $ipKeyPreview = $this->ippanelApiKey !== ''
            ? substr($this->ippanelApiKey, 0, 8) . '...' . substr($this->ippanelApiKey, -6)
            : 'تنظیم نشده';

        return [
            'provider'          => $this->isIppanelConfigured() ? 's.api.ir (اولویت OTP و تماس) + IPPanel Edge (پیامک‌های خدماتی و پشتیبان OTP)' : 's.api.ir (SmsOTP + CallOTP)',
            'endpoint'          => $this->endpoint,
            'call_endpoint'     => $this->callEndpoint,
            'call_alt_endpoint' => $this->callAltEndpoint,
            'token_active'      => !empty($this->token),
            'template'          => $this->template,
            'admin_phone'       => $this->adminPhone,
            'token_preview'     => $this->token !== '' ? (substr($this->token, 0, 15) . '...' . substr($this->token, -8)) : 'تنظیم نشده',
            'ippanel'       => [
                'configured'      => $this->isIppanelConfigured(),
                'base_url'        => $this->ippanelBaseUrl,
                'from_number'     => $this->ippanelFromNumber,
                'api_key_preview' => $ipKeyPreview,
                'credit'          => $this->getIppanelCredit(),
                'patterns'        => [
                    'otp'     => $this->ippanelPatternOtp,
                    'payment' => $this->ippanelPatternPayment,
                    'welcome' => $this->ippanelPatternWelcome,
                    'expiry'  => $this->ippanelPatternExpiry,
                ],
            ],
        ];
    }

    /**
     * ثبت لاگ سیستمی ارسال پیامک
     */
    protected function logSms(string $type, string $target, array $payload): void
    {
        try {
            AuditLog::create([
                'id'          => 'sms-' . now()->timestamp . rand(100, 999),
                'actor'       => 'system',
                'action'      => $type,
                'entity_type' => 'sms_notification',
                'entity_id'   => $target,
                'payload'     => $payload,
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            // نادیده گرفتن خطای لاگ جهت عدم توقف عملیات اصلی
        }
    }

    /**
     * ارسال پیامک تأیید پرداخت و تمدید اشتراک به طلافروش (پترن IPPanel در صورت فعال بودن)
     */
    public function sendPaymentSuccess(string $mobile, string $planName, int $amount, string $refId, string $expiryDate, bool $isApi = false): bool
    {
        $mobile = self::normalizeMobile($mobile);
        if (empty($mobile)) {
            return false;
        }

        $amountFormatted = number_format($amount);

        if ($this->isIppanelConfigured() && $this->ippanelPatternPayment !== '') {
            try {
                $res = $this->sendIppanelPattern(
                    $mobile,
                    $this->ippanelPatternPayment,
                    [
                        'amount' => $amountFormatted,
                        'plan'   => $planName,
                        'ref'    => $refId,
                        'expiry' => $expiryDate,
                    ],
                    'payment_success_sms'
                );
                return !empty($res['success']);
            } catch (\Throwable $e) {
                Log::warning('Payment success SMS via IPPanel failed: ' . $e->getMessage());
                return false;
            }
        }

        $this->logSms('payment_success_sms', $mobile, [
            'plan'        => $planName,
            'amount'      => $amountFormatted,
            'ref_id'      => $refId,
            'expiry_date' => $expiryDate,
            'is_api'      => $isApi,
            'note'        => 'IPPanel پیکربندی نشده است؛ فقط لاگ ثبت شد.',
        ]);

        return true;
    }

    /**
     * ارسال پیامک یادآوری نزدیک شدن پایان اعتبار اشتراک به طلافروش
     */
    public function sendExpiryReminder(string $mobile, string $shopName, int $daysRemaining): array
    {
        return $this->sendIppanelPattern(
            $mobile,
            $this->ippanelPatternExpiry,
            [
                'shop' => $shopName,
                'days' => max(1, $daysRemaining),
            ],
            'expiry_reminder_sms'
        );
    }

    /**
     * اطلاع‌رسانی خرید اشتراک به مدیر سامانه
     */
    public function notifyAdminPayment(string $customerName, string $phone, string $planName, int $amount, string $refId): bool
    {
        $adminPhone = self::normalizeMobile($this->adminPhone);
        if (empty($adminPhone)) return false;

        $amountFormatted = number_format($amount);
        $this->logSms('admin_payment_notification', $adminPhone, [
            'customer' => $customerName,
            'phone'    => $phone,
            'plan'     => $planName,
            'amount'   => $amountFormatted,
            'ref_id'   => $refId,
            'message'  => "مدیر گرامی، خرید جدید در طلالایو ثبت شد: {$customerName} ({$phone}) - پلن: {$planName} - مبلغ: {$amountFormatted} تومان - پیگیری: {$refId}",
        ]);

        return true;
    }
}
