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
    protected int $template;
    protected string $adminPhone;

    protected string $smsirBaseUrl;
    protected string $smsirApiKey;
    protected string $smsirLineNumber;
    protected int $smsirTemplateOtp;
    protected int $smsirTemplatePayment;
    protected int $smsirTemplateWelcome;
    protected int $smsirTemplateExpiry;
    protected bool $smsirBulkFallback;

    public function __construct()
    {
        $this->token      = (string) config('services.s_api.token', 'YHXBYFzp8RGLVUgspjKKtwrm/h4WkEKr2zRHnmv2t3auZQKdvKmz4hdD6H8WwQoYYg6ONc9bEO6pMf5rnLoo4y1d5G3uFr1FmOUs+kzq0Os=');
        $this->endpoint   = (string) config('services.s_api.endpoint', 'https://s.api.ir/api/sw1/SmsOTP');
        $this->template   = (int) config('services.s_api.template', 1);
        $this->adminPhone = (string) config('services.s_api.admin_phone', '09001114025');

        $this->smsirBaseUrl         = rtrim(trim((string) config('services.smsir.base_url', 'https://api.sms.ir/v1')), '/');
        $this->smsirApiKey          = trim((string) config('services.smsir.api_key', ''));
        $this->smsirLineNumber      = preg_replace('/\D+/', '', (string) config('services.smsir.line_number', '30002108022346')) ?? '';
        $this->smsirTemplateOtp     = (int) (config('services.smsir.template_otp') ?: config('services.smsir.template_id') ?: 0);
        $this->smsirTemplatePayment = (int) config('services.smsir.template_payment', 0);
        $this->smsirTemplateWelcome = (int) config('services.smsir.template_welcome', 0);
        $this->smsirTemplateExpiry  = (int) config('services.smsir.template_expiry', 0);
        $this->smsirBulkFallback    = (bool) config('services.smsir.bulk_fallback', true);
    }

    public function isSmsirConfigured(): bool
    {
        return $this->smsirApiKey !== '';
    }

    public function canSendSmsirText(): bool
    {
        return $this->isSmsirConfigured() && $this->smsirLineNumber !== '' && $this->smsirBulkFallback;
    }

    /**
     * ارسال پیامک قالبی (Verify / خدماتی) از طریق SMS.ir v1
     */
    public function sendSmsirVerify(string $mobile, int $templateId, array $parameters, string $logAction = 'smsir_verify_sms'): array
    {
        $normalized = self::normalizeMobile($mobile);

        if (!$this->isSmsirConfigured() || $templateId <= 0) {
            return [
                'success'  => false,
                'skipped'  => true,
                'provider' => 'smsir',
                'message'  => 'کلید API یا شناسه قالب SMS.ir تنظیم نشده است.',
            ];
        }

        if (!preg_match('/^09\d{9}$/', $normalized)) {
            return [
                'success'  => false,
                'provider' => 'smsir',
                'message'  => 'شماره موبایل گیرنده معتبر نیست.',
            ];
        }

        $formattedParams = [];
        foreach ($parameters as $name => $value) {
            $formattedParams[] = [
                'name'  => (string) $name,
                'value' => mb_substr(trim((string) $value), 0, 25, 'UTF-8'),
            ];
        }

        try {
            $response = Http::withHeaders([
                'x-api-key'    => $this->smsirApiKey,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->timeout(12)->post($this->smsirBaseUrl . '/send/verify', [
                'mobile'     => $normalized,
                'templateId' => $templateId,
                'parameters' => $formattedParams,
            ]);

            $result = $response->json();
            $isSuccess = $response->successful() && is_array($result) && (int) ($result['status'] ?? 0) === 1;
            $messageId = is_array($result) ? data_get($result, 'data.messageId') : null;

            $this->logSms($logAction, $normalized, [
                'provider'    => 'smsir',
                'mode'        => 'verify',
                'status'      => $isSuccess ? 'success' : 'failed',
                'template_id' => $templateId,
                'message_id'  => $messageId,
                'http_status' => $response->status(),
                'message'     => is_array($result) ? ($result['message'] ?? null) : null,
            ]);

            if ($isSuccess) {
                return [
                    'success'    => true,
                    'provider'   => 'smsir',
                    'mode'       => 'verify',
                    'message_id' => $messageId,
                    'message'    => 'پیامک با موفقیت ارسال شد.',
                    'raw'        => $result,
                ];
            }

            $errMsg = is_array($result) ? (string) ($result['message'] ?? 'خطای نامشخص SMS.ir') : ('HTTP ' . $response->status());
            Log::warning("SMS.ir verify failed ({$logAction}) for {$normalized}: {$errMsg}", [
                'template_id' => $templateId,
                'http_status' => $response->status(),
            ]);

            return [
                'success'  => false,
                'provider' => 'smsir',
                'mode'     => 'verify',
                'message'  => 'خطای SMS.ir: ' . $errMsg,
                'raw'      => $result,
            ];
        } catch (\Throwable $e) {
            Log::error("SMS.ir verify exception ({$logAction}): " . $e->getMessage());
            $this->logSms($logAction, $normalized, [
                'provider'    => 'smsir',
                'mode'        => 'verify',
                'status'      => 'exception',
                'template_id' => $templateId,
                'error'       => $e->getMessage(),
            ]);

            return [
                'success'  => false,
                'provider' => 'smsir',
                'mode'     => 'verify',
                'message'  => 'خطا در ارتباط با سرور پیامک SMS.ir.',
            ];
        }
    }

    /**
     * ارسال پیامک متنی از خط اختصاصی SMS.ir v1 (فقط وقتی قالب خدماتی هنوز ثبت نشده باشد)
     */
    public function sendSmsirBulk(string $mobile, string $messageText, string $logAction = 'smsir_bulk_sms'): array
    {
        $normalized = self::normalizeMobile($mobile);

        if (!$this->canSendSmsirText()) {
            return [
                'success'  => false,
                'skipped'  => true,
                'provider' => 'smsir',
                'message'  => 'خط ارسال SMS.ir یا ارسال متنی فعال نیست.',
            ];
        }

        if (!preg_match('/^09\d{9}$/', $normalized)) {
            return [
                'success'  => false,
                'provider' => 'smsir',
                'message'  => 'شماره موبایل گیرنده معتبر نیست.',
            ];
        }

        try {
            $lineNumberPayload = PHP_INT_SIZE >= 8 ? (int) $this->smsirLineNumber : $this->smsirLineNumber;
            $response = Http::withHeaders([
                'x-api-key'    => $this->smsirApiKey,
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->timeout(12)->post($this->smsirBaseUrl . '/send/bulk', [
                'lineNumber'  => $lineNumberPayload,
                'messageText' => $messageText,
                'mobiles'     => [$normalized],
            ]);

            $result = $response->json();
            $isSuccess = $response->successful() && is_array($result) && (int) ($result['status'] ?? 0) === 1;
            $packId = is_array($result) ? data_get($result, 'data.packId') : null;
            $messageIds = is_array($result) ? (data_get($result, 'data.messageIds') ?? []) : [];

            $this->logSms($logAction, $normalized, [
                'provider'    => 'smsir',
                'mode'        => 'bulk',
                'status'      => $isSuccess ? 'success' : 'failed',
                'line_number' => $this->smsirLineNumber,
                'pack_id'     => $packId,
                'message_ids' => $messageIds,
                'http_status' => $response->status(),
                'message'     => is_array($result) ? ($result['message'] ?? null) : null,
            ]);

            if ($isSuccess) {
                return [
                    'success'     => true,
                    'provider'    => 'smsir',
                    'mode'        => 'bulk',
                    'pack_id'     => $packId,
                    'message_ids' => $messageIds,
                    'message'     => 'پیامک با موفقیت ارسال شد.',
                    'raw'         => $result,
                ];
            }

            $errMsg = is_array($result) ? (string) ($result['message'] ?? 'خطای نامشخص SMS.ir') : ('HTTP ' . $response->status());
            Log::warning("SMS.ir bulk failed ({$logAction}) for {$normalized}: {$errMsg}", [
                'http_status' => $response->status(),
            ]);

            return [
                'success'  => false,
                'provider' => 'smsir',
                'mode'     => 'bulk',
                'message'  => 'خطای SMS.ir: ' . $errMsg,
                'raw'      => $result,
            ];
        } catch (\Throwable $e) {
            Log::error("SMS.ir bulk exception ({$logAction}): " . $e->getMessage());
            $this->logSms($logAction, $normalized, [
                'provider' => 'smsir',
                'mode'     => 'bulk',
                'status'   => 'exception',
                'error'    => $e->getMessage(),
            ]);

            return [
                'success'  => false,
                'provider' => 'smsir',
                'mode'     => 'bulk',
                'message'  => 'خطا در ارتباط با سرور پیامک SMS.ir.',
            ];
        }
    }

    /**
     * دریافت موجودی اعتبار حساب SMS.ir (کش ۶۰ ثانیه‌ای برای صفحه تشخیصی ادمین)
     */
    public function getSmsirCredit(): ?float
    {
        if (!$this->isSmsirConfigured()) {
            return null;
        }

        return Cache::remember('smsir_credit_mine', 60, function () {
            try {
                $response = Http::withHeaders([
                    'x-api-key' => $this->smsirApiKey,
                    'Accept'    => 'application/json',
                ])->timeout(8)->get($this->smsirBaseUrl . '/credit');

                $result = $response->json();
                if ($response->successful() && is_array($result) && (int) ($result['status'] ?? 0) === 1) {
                    $credit = $result['data'] ?? null;
                    return is_numeric($credit) ? (float) $credit : null;
                }
            } catch (\Throwable $e) {
                Log::warning('SMS.ir credit check failed: ' . $e->getMessage());
            }

            return null;
        });
    }

    /**
     * استانداردسازی شماره موبایل به فرمت 09xxxxxxxxx
     */
    public static function normalizeMobile(string $input): string
    {
        // تبدیل اعداد فارسی و عربی به انگلیسی
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $clean   = str_replace($persian, $english, trim($input));

        // حذف هر کاراکتر غیر عددی به جز مثبت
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
     * ارسال کد یکبار مصرف (OTP): اولویت با قالب Verify در SMS.ir و فال‌بک خودکار به s.api.ir
     */
    public function sendOtp(string $mobile, string $code): array
    {
        $mobile = self::normalizeMobile($mobile);

        if ($this->isSmsirConfigured() && $this->smsirTemplateOtp > 0) {
            $smsirRes = $this->sendSmsirVerify(
                $mobile,
                $this->smsirTemplateOtp,
                ['CODE' => (string) $code],
                'otp_smsir'
            );
            if (!empty($smsirRes['success'])) {
                return [
                    'success'    => true,
                    'provider'   => 'smsir',
                    'message_id' => $smsirRes['message_id'] ?? null,
                    'message'    => 'کد تایید با موفقیت پیامک شد.',
                ];
            }

            Log::warning("OTP via SMS.ir failed for {$mobile}; falling back to s.api.ir: " . ($smsirRes['message'] ?? 'unknown'));
        }

        if (empty($this->token)) {
            Log::warning("SmsService: API Token is empty. OTP for {$mobile} is {$code}");
            return ['success' => false, 'message' => 'توکن وب‌سرویس پیامک تنظیم نشده است.'];
        }

        try {
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Bearer ' . $this->token,
                    'Accept'        => 'application/json',
                ])->timeout(12)->post($this->endpoint, [
                    'code'     => (string) $code,
                    'mobile'   => $mobile,
                    'template' => $this->template,
                ]);

            $result = $response->json();
            $isSuccess = $response->successful() && !empty($result['success']);

            $this->logSms('otp_s_api_ir', $mobile, [
                'status'   => $isSuccess ? 'success' : 'failed',
                'code'     => $code,
                'response' => $result,
            ]);

            if ($isSuccess) {
                return ['success' => true, 'message' => 'کد تایید با موفقیت پیامک شد.'];
            }

            $errorMessage = $result['message'] ?? 'خطا در ارسال پیامک از طریق درگاه s.api.ir.';
            Log::error("SmsService OTP failed for {$mobile}: " . json_encode($result, JSON_UNESCAPED_UNICODE));

            return ['success' => false, 'message' => 'پیام درگاه پیامک: ' . $errorMessage, 'raw' => $result];

        } catch (\Throwable $e) {
            Log::error("SmsService Exception: " . $e->getMessage());
            return ['success' => false, 'message' => 'خطا در ارتباط با سرور پیامک: ' . $e->getMessage()];
        }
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
     * ارسال پیامک خوش‌آمد و لینک اختصاصی تابلو به طلافروش از طریق SMS.ir
     */
    public function sendWelcomeSms(string $mobile, string $shopName, string $slug): bool
    {
        $mobile = self::normalizeMobile($mobile);
        if (empty($mobile)) {
            return false;
        }

        if ($this->isSmsirConfigured() && $this->smsirTemplateWelcome > 0) {
            try {
                $res = $this->sendSmsirVerify(
                    $mobile,
                    $this->smsirTemplateWelcome,
                    [
                        'SHOP' => $shopName,
                        'SLUG' => $slug,
                    ],
                    'customer_welcome_smsir'
                );
                return !empty($res['success']);
            } catch (\Throwable $e) {
                Log::warning('Welcome SMS via SMS.ir verify failed: ' . $e->getMessage());
                return false;
            }
        }

        if ($this->canSendSmsirText()) {
            try {
                $text = "به طلالایو خوش آمدید! تست ۱۴ روزه {$shopName} فعال شد.\nتابلوی شما: https://talalive.ir/{$slug}";
                $res = $this->sendSmsirBulk($mobile, $text, 'customer_welcome_smsir');
                return !empty($res['success']);
            } catch (\Throwable $e) {
                Log::warning('Welcome SMS via SMS.ir bulk failed: ' . $e->getMessage());
                return false;
            }
        }

        $this->logSms('customer_welcome_event', $mobile, [
            'shop' => $shopName,
            'slug' => $slug,
            'url'  => 'https://talalive.ir/' . $slug,
            'note' => 'لینک تابلوی اختصاصی ثبت شد (SMS.ir پیکربندی نشده است).',
        ]);

        return true;
    }

    /**
     * دریافت وضعیت جامع اتصال به SMS.ir و پشتیبان s.api.ir
     */
    public function getDiagnostics(): array
    {
        $smsirPreview = $this->smsirApiKey !== ''
            ? substr($this->smsirApiKey, 0, 6) . '...' . substr($this->smsirApiKey, -6)
            : 'تنظیم نشده';

        return [
            'provider'      => $this->isSmsirConfigured() ? 'SMS.ir v1 (اصلی) + s.api.ir (پشتیبان OTP)' : 's.api.ir (SmsOTP)',
            'endpoint'      => $this->endpoint,
            'token_active'  => !empty($this->token),
            'template'      => $this->template,
            'admin_phone'   => $this->adminPhone,
            'token_preview' => $this->token !== '' ? (substr($this->token, 0, 15) . '...' . substr($this->token, -8)) : 'تنظیم نشده',
            'smsir'         => [
                'configured'      => $this->isSmsirConfigured(),
                'base_url'        => $this->smsirBaseUrl,
                'line_number'     => $this->smsirLineNumber,
                'api_key_preview' => $smsirPreview,
                'bulk_fallback'   => $this->smsirBulkFallback,
                'credit'          => $this->getSmsirCredit(),
                'templates'       => [
                    'otp'     => $this->smsirTemplateOtp ?: null,
                    'payment' => $this->smsirTemplatePayment ?: null,
                    'welcome' => $this->smsirTemplateWelcome ?: null,
                    'expiry'  => $this->smsirTemplateExpiry ?: null,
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
     * ارسال پیامک تأیید پرداخت و تمدید اشتراک به طلافروش از طریق SMS.ir
     */
    public function sendPaymentSuccess(string $mobile, string $planName, int $amount, string $refId, string $expiryDate): bool
    {
        $mobile = self::normalizeMobile($mobile);
        if (empty($mobile)) {
            return false;
        }

        $amountFormatted = number_format($amount);

        if ($this->isSmsirConfigured() && $this->smsirTemplatePayment > 0) {
            try {
                $res = $this->sendSmsirVerify(
                    $mobile,
                    $this->smsirTemplatePayment,
                    [
                        'AMOUNT' => $amountFormatted,
                        'PLAN'   => $planName,
                        'REF'    => $refId,
                        'EXPIRY' => $expiryDate,
                    ],
                    'payment_success_sms'
                );
                return !empty($res['success']);
            } catch (\Throwable $e) {
                Log::warning('Payment success SMS via SMS.ir verify failed: ' . $e->getMessage());
                return false;
            }
        }

        if ($this->canSendSmsirText()) {
            try {
                $text = "طلافروش گرامی، پرداخت {$amountFormatted} تومان بابت {$planName} با پیگیری {$refId} انجام شد. اعتبار تابلوی شما تا {$expiryDate} فعال است. طلالایو";
                $res = $this->sendSmsirBulk($mobile, $text, 'payment_success_sms');
                return !empty($res['success']);
            } catch (\Throwable $e) {
                Log::warning('Payment success SMS via SMS.ir bulk failed: ' . $e->getMessage());
                return false;
            }
        }

        $this->logSms('payment_success_sms', $mobile, [
            'plan'        => $planName,
            'amount'      => $amountFormatted,
            'ref_id'      => $refId,
            'expiry_date' => $expiryDate,
            'note'        => 'SMS.ir پیکربندی نشده است؛ فقط لاگ ثبت شد.',
        ]);

        return true;
    }

    /**
     * ارسال پیامک یادآوری نزدیک شدن پایان اعتبار اشتراک به طلافروش از طریق SMS.ir
     */
    public function sendExpiryReminder(string $mobile, string $shopName, int $daysRemaining): array
    {
        $days = max(1, $daysRemaining);

        if ($this->isSmsirConfigured() && $this->smsirTemplateExpiry > 0) {
            return $this->sendSmsirVerify(
                $mobile,
                $this->smsirTemplateExpiry,
                [
                    'SHOP' => $shopName,
                    'DAYS' => (string) $days,
                ],
                'expiry_reminder_sms'
            );
        }

        $text = "اعتبار تابلوی {$shopName} در طلالایو تا {$days} روز دیگر به پایان می‌رسد. تمدید: https://talalive.ir/admin/subscription";
        return $this->sendSmsirBulk($mobile, $text, 'expiry_reminder_sms');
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
