<?php

namespace App\Services\Payment;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    private const ZIBAL_REQUEST_URL = 'https://gateway.zibal.ir/v1/request';
    private const ZIBAL_START_URL   = 'https://gateway.zibal.ir/start/';
    private const ZIBAL_VERIFY_URL  = 'https://gateway.zibal.ir/v1/verify';
    private const ZIBAL_INQUIRY_URL = 'https://gateway.zibal.ir/v1/inquiry';

    private const MIN_AMOUNT_RIALS = 1000;
    private const MAX_AMOUNT_RIALS = 4000000000;

    /**
     * ایجاد درخواست تراکنش در درگاه پرداخت زیبال و دریافت لینک انتقال
     */
    public function requestPayment(Payment $payment, string $gateway, string $callbackUrl): array
    {
        if ($gateway !== 'zibal') {
            return [
                'success' => false,
                'message' => 'درگاه پرداخت فعال سامانه فقط زیبال است.',
            ];
        }

        return $this->requestZibal($payment, $callbackUrl);
    }

    /**
     * تأیید نهایی تراکنش از وب‌سرویس زیبال
     */
    public function verifyPayment(Payment $payment, Request $request): array
    {
        if ($payment->gateway !== 'zibal') {
            return [
                'success'          => false,
                'skip_fail_update' => true,
                'message'          => 'درگاه پرداخت این فاکتور توسط سامانه پشتیبانی نمی‌شود.',
            ];
        }

        return $this->verifyZibal($payment, $request);
    }

    /**
     * تأیید تراکنش با استفاده از trackId ذخیره‌شده روی فاکتور (برای استعلام خودکار و دستی)
     */
    public function verifyStoredTrackId(Payment $payment): array
    {
        $trackId = trim((string) $payment->transaction_id);
        if ($trackId === '' || !ctype_digit($trackId)) {
            return [
                'success' => false,
                'message' => 'شناسه پیگیری (trackId) معتبری روی این فاکتور ثبت نشده است.',
            ];
        }

        $syntheticRequest = Request::create('/payment/callback/zibal', 'GET', [
            'success' => '1',
            'trackId' => $trackId,
            'orderId' => (string) $payment->invoice_no,
            'status'  => '2',
        ]);

        return $this->verifyZibal($payment, $syntheticRequest);
    }

    /**
     * استعلام وضعیت کامل تراکنش از سرویس Inquiry زیبال
     */
    public function inquiryZibal(Payment $payment): array
    {
        $trackId = trim((string) $payment->transaction_id);
        if ($trackId === '' || !ctype_digit($trackId)) {
            return [
                'success' => false,
                'message' => 'شناسه پیگیری (trackId) معتبری برای استعلام وجود ندارد.',
            ];
        }

        $merchant = $this->resolveZibalMerchant();
        if ($this->isUnconfiguredInProduction($merchant)) {
            Log::critical('Zibal inquiry blocked in production: gateway is unconfigured or in sandbox mode.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return [
                'success' => false,
                'message' => 'درگاه پرداخت زیبال در محیط عملیاتی پیکربندی نشده است.',
            ];
        }

        try {
            $response = Http::timeout(15)->post(self::ZIBAL_INQUIRY_URL, [
                'merchant' => $merchant,
                'trackId'  => (int) $trackId,
            ]);

            $result = $response->json();
            $resultCode = isset($result['result']) ? (int) $result['result'] : 0;

            if ($response->successful() && $resultCode === 100) {
                return [
                    'success'      => true,
                    'status'       => isset($result['status']) ? (int) $result['status'] : null,
                    'status_label' => $this->zibalStatusMessage(isset($result['status']) ? (int) $result['status'] : null),
                    'amount_rials' => isset($result['amount']) ? (int) $result['amount'] : null,
                    'ref_number'   => isset($result['refNumber']) ? (string) $result['refNumber'] : null,
                    'card_pan'     => $result['cardNumber'] ?? null,
                    'order_id'     => $result['orderId'] ?? null,
                    'paid_at'      => $result['paidAt'] ?? null,
                    'verified_at'  => $result['verifiedAt'] ?? null,
                    'wage'         => isset($result['wage']) ? (int) $result['wage'] : null,
                    'raw'          => $result,
                ];
            }

            $errorMsg = $this->zibalResultMessage($resultCode, $result['message'] ?? null);
            Log::warning('Zibal Inquiry Error', [
                'payment_id' => $payment->id,
                'result'     => $resultCode,
                'response'   => $result ?? ['body' => $response->body()],
            ]);

            return ['success' => false, 'result_code' => $resultCode, 'message' => $errorMsg];
        } catch (\Throwable $e) {
            Log::error('Zibal Inquiry Exception: ' . $e->getMessage(), ['payment_id' => $payment->id]);
            return ['success' => false, 'message' => 'خطا در ارتباط با وب‌سرویس استعلام پرداخت زیبال.'];
        }
    }

    /**
     * ارسال درخواست پرداخت به POST /v1/request زیبال
     */
    protected function requestZibal(Payment $payment, string $callbackUrl): array
    {
        $merchant = $this->resolveZibalMerchant();

        if ($this->isUnconfiguredInProduction($merchant)) {
            Log::critical('Zibal payment blocked in production: gateway is unconfigured or in sandbox mode.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return [
                'success' => false,
                'message' => 'درگاه پرداخت زیبال در محیط عملیاتی پیکربندی نشده است. لطفاً با پشتیبانی تماس بگیرید.',
            ];
        }

        $amountRials = (int) round(((int) $payment->amount) * 10);
        if ($amountRials < self::MIN_AMOUNT_RIALS) {
            return [
                'success' => false,
                'message' => 'مبلغ تراکنش باید حداقل ۱۰۰ تومان (۱,۰۰۰ ریال) باشد.',
            ];
        }
        if ($amountRials > self::MAX_AMOUNT_RIALS) {
            return [
                'success' => false,
                'message' => 'مبلغ تراکنش از سقف مجاز درگاه پرداخت زیبال بیشتر است.',
            ];
        }

        $payload = [
            'merchant'    => $merchant,
            'amount'      => $amountRials,
            'callbackUrl' => $callbackUrl,
            'description' => "خرید اشتراک طلالایو - فاکتور {$payment->invoice_no}",
            'orderId'     => (string) $payment->invoice_no,
        ];

        $mobile = $this->normalizeMobile((string) ($payment->user?->phone ?? ''));
        if ($mobile !== null) {
            $payload['mobile'] = $mobile;
        }

        try {
            $response = Http::timeout(15)->post(self::ZIBAL_REQUEST_URL, $payload);
            $result = $response->json();
            $resultCode = isset($result['result']) ? (int) $result['result'] : 0;

            if ($response->successful() && $resultCode === 100 && isset($result['trackId']) && is_scalar($result['trackId'])) {
                $trackId = trim((string) $result['trackId']);
                if ($trackId !== '') {
                    $payment->update([
                        'transaction_id' => $trackId,
                        'gateway'        => 'zibal',
                        'metadata'       => array_merge(is_array($payment->metadata) ? $payment->metadata : [], ['zibal_request' => $result]),
                    ]);

                    return [
                        'success'      => true,
                        'redirect_url' => self::ZIBAL_START_URL . $trackId,
                        'track_id'     => $trackId,
                    ];
                }
            }

            $errorMsg = $this->zibalResultMessage($resultCode, $result['message'] ?? null);
            Log::error('Zibal Request Error', [
                'payment_id' => $payment->id,
                'result'     => $resultCode,
                'response'   => $result ?? ['body' => $response->body()],
            ]);
            return ['success' => false, 'result_code' => $resultCode, 'message' => $errorMsg];
        } catch (\Throwable $e) {
            Log::error('Zibal Request Exception: ' . $e->getMessage(), ['payment_id' => $payment->id]);

            // حالت فال‌بک تست فقط خارج از محیط عملیاتی
            if (!app()->environment('production') && $merchant === 'zibal') {
                $mockTrack = 'ZB-' . strtoupper(bin2hex(random_bytes(5)));
                $payment->update([
                    'transaction_id' => $mockTrack,
                    'gateway'        => 'zibal',
                ]);

                $testUrl = route('admin.subscription.callback', [
                    'gateway' => 'zibal',
                    'trackId' => $mockTrack,
                    'orderId' => $payment->invoice_no,
                    'success' => 1,
                    'status'  => 2,
                ]);

                return [
                    'success'      => true,
                    'redirect_url' => $testUrl,
                    'track_id'     => $mockTrack,
                    'is_mock'      => true,
                ];
            }

            return ['success' => false, 'message' => 'عدم دسترسی به درگاه زیبال. لطفاً مجدداً تلاش فرمایید.'];
        }
    }

    /**
     * تأیید تراکنش از طریق POST /v1/verify زیبال همراه با تطابق مبلغ، سفارش و وضعیت
     */
    protected function verifyZibal(Payment $payment, Request $request): array
    {
        $success = (string) $request->input('success', '');
        $trackId = trim((string) $request->input('trackId', ''));
        $statusParam = $request->has('status') && is_numeric($request->input('status'))
            ? (int) $request->input('status')
            : null;

        // باید شناسه پیگیری ذخیره‌شده روی فاکتور وجود داشته باشد تا از لغو/جعل فاکتور با درخواست عمومی جلوگیری شود
        if (empty($payment->transaction_id)) {
            Log::warning('Zibal callback received for invoice without stored trackId.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return [
                'success'          => false,
                'skip_fail_update' => true,
                'message'          => 'شناسه پیگیری درگاه برای این فاکتور ثبت نشده است.',
            ];
        }

        if ($trackId !== '' && !hash_equals((string) $payment->transaction_id, $trackId)) {
            Log::warning('Zibal trackId mismatch during verify.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return [
                'success'          => false,
                'skip_fail_update' => true,
                'message'          => 'شناسه تراکنش زیبال با فاکتور ثبت‌شده مطابقت ندارد.',
            ];
        }

        if ($success !== '1' || $trackId === '') {
            $reason = $statusParam !== null
                ? $this->zibalStatusMessage($statusParam)
                : 'تراکنش زیبال توسط کاربر لغو شد یا با خطا مواجه شد.';

            // فقط در صورتی که trackId منطبق و وضعیت خطای قطعی بانکی ارسال شده باشد وضعیت failed ثبت می‌شود
            $isAuthenticTerminalCancel = $trackId !== ''
                && hash_equals((string) $payment->transaction_id, $trackId)
                && $statusParam !== null
                && in_array($statusParam, PaymentSettlementService::TERMINAL_FAIL_STATUSES, true);

            return [
                'success'          => false,
                'skip_fail_update' => !$isAuthenticTerminalCancel,
                'message'          => $reason,
            ];
        }

        $merchant = $this->resolveZibalMerchant();

        if ($this->isUnconfiguredInProduction($merchant)) {
            Log::critical('Zibal verify blocked in production: gateway is unconfigured or in sandbox mode.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return [
                'success'          => false,
                'skip_fail_update' => true,
                'message'          => 'تأیید تراکنش تستی یا سندباکس در محیط عملیاتی مجاز نیست.',
            ];
        }

        // فال‌بک تست فقط خارج از محیط عملیاتی
        if (!app()->environment('production') && $merchant === 'zibal' && str_starts_with($trackId, 'ZB-')) {
            return [
                'success'      => true,
                'reference_id' => 'ZIBAL-REF-' . strtoupper(bin2hex(random_bytes(4))),
                'card_pan'     => '502229******4321',
                'message'      => 'تراکنش تستی زیبال با موفقیت تایید شد.',
            ];
        }

        if (!ctype_digit($trackId)) {
            return ['success' => false, 'message' => 'شناسه پیگیری (trackId) دریافتی از زیبال نامعتبر است.'];
        }

        $expectedAmountRials = (int) round(((int) $payment->amount) * 10);

        try {
            $response = Http::timeout(15)->post(self::ZIBAL_VERIFY_URL, [
                'merchant' => $merchant,
                'trackId'  => (int) $trackId,
            ]);

            $result = $response->json();
            $resultCode = is_array($result) && isset($result['result']) ? (int) $result['result'] : 0;

            if ($response->successful() && in_array($resultCode, [100, 201], true)) {
                $verifiedStatus = isset($result['status']) ? (int) $result['status'] : null;
                if ($resultCode === 100 && $verifiedStatus !== 1) {
                    Log::error('Zibal verify status mismatch.', [
                        'payment_id' => $payment->id,
                        'status'     => $verifiedStatus,
                        'result'     => $result,
                    ]);
                    return [
                        'success'          => false,
                        'skip_fail_update' => true,
                        'message'          => $this->zibalStatusMessage($verifiedStatus),
                    ];
                }
                if ($resultCode === 201 && $verifiedStatus !== null && $verifiedStatus !== 1) {
                    Log::error('Zibal already-verified status mismatch.', [
                        'payment_id' => $payment->id,
                        'status'     => $verifiedStatus,
                        'result'     => $result,
                    ]);
                    return [
                        'success'          => false,
                        'skip_fail_update' => true,
                        'message'          => $this->zibalStatusMessage($verifiedStatus),
                    ];
                }

                $hasAmount = isset($result['amount']) && is_numeric($result['amount']);
                if ($resultCode === 100 && !$hasAmount) {
                    Log::error('Zibal verify response missing amount.', ['payment_id' => $payment->id, 'result' => $result]);
                    return [
                        'success'          => false,
                        'skip_fail_update' => true,
                        'message'          => 'مبلغ تأییدشده از درگاه زیبال دریافت نشد.',
                    ];
                }
                if ($hasAmount && (int) $result['amount'] !== $expectedAmountRials) {
                    Log::critical('Zibal verify amount mismatch.', [
                        'payment_id' => $payment->id,
                        'expected'   => $expectedAmountRials,
                        'received'   => (int) $result['amount'],
                    ]);
                    return [
                        'success'          => false,
                        'skip_fail_update' => true,
                        'message'          => 'مبلغ پرداخت‌شده با مبلغ فاکتور مطابقت ندارد.',
                    ];
                }

                if (!empty($result['orderId']) && !hash_equals((string) $payment->invoice_no, (string) $result['orderId'])) {
                    Log::critical('Zibal verify orderId mismatch.', [
                        'payment_id' => $payment->id,
                        'expected'   => (string) $payment->invoice_no,
                        'received'   => (string) $result['orderId'],
                    ]);
                    return [
                        'success'          => false,
                        'skip_fail_update' => true,
                        'message'          => 'شماره سفارش برگشتی از زیبال با فاکتور مطابقت ندارد.',
                    ];
                }

                $refNumber = isset($result['refNumber']) ? trim((string) $result['refNumber']) : '';
                if ($refNumber === '') {
                    Log::error('Zibal verify response missing refNumber.', ['payment_id' => $payment->id, 'result' => $result]);
                    return [
                        'success'          => false,
                        'skip_fail_update' => true,
                        'message'          => 'کد رهگیری معتبر از زیبال دریافت نشد.',
                    ];
                }

                return [
                    'success'      => true,
                    'reference_id' => $refNumber,
                    'card_pan'     => $result['cardNumber'] ?? null,
                    'message'      => 'تراکنش زیبال با موفقیت تایید شد.',
                    'raw'          => $result,
                ];
            }

            $errorMsg = $this->zibalResultMessage($resultCode, is_array($result) ? ($result['message'] ?? null) : null);
            Log::warning('Zibal Verify Failed', [
                'payment_id' => $payment->id,
                'result'     => $resultCode,
                'response'   => $result ?? ['body' => $response->body()],
            ]);
            // فقط کد قطعی 202 (سفارش پرداخت نشده/ناموفق) فاکتور را failed می‌کند؛ خطاهای شبکه/تنظیمات/سرور در pending می‌مانند تا کرون دوباره استعلام بگیرد
            $isDefinitiveUnpaid = $response->successful() && $resultCode === 202;
            return [
                'success'          => false,
                'result_code'      => $resultCode,
                'skip_fail_update' => !$isDefinitiveUnpaid,
                'message'          => $errorMsg,
            ];
        } catch (\Throwable $e) {
            Log::error('Zibal Verify Exception: ' . $e->getMessage(), ['payment_id' => $payment->id]);
            return [
                'success'          => false,
                'skip_fail_update' => true,
                'message'          => 'خطا در ارتباط با وب‌سرویس تأیید پرداخت زیبال.',
            ];
        }
    }

    protected function resolveZibalMerchant(): string
    {
        return trim((string) config('services.zibal.merchant_id', 'zibal'));
    }

    protected function isUnconfiguredInProduction(string $merchant): bool
    {
        return app()->environment('production') && ($merchant === '' || $merchant === 'zibal');
    }

    protected function normalizeMobile(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (str_starts_with($digits, '98') && strlen($digits) === 12) {
            $digits = '0' . substr($digits, 2);
        }
        return preg_match('/^09\d{9}$/', $digits) ? $digits : null;
    }

    protected function zibalResultMessage(int $code, ?string $fallback = null): string
    {
        return match ($code) {
            102     => 'پذیرنده (merchant) درگاه زیبال یافت نشد.',
            103     => 'درگاه پرداخت زیبال غیرفعال است یا قرارداد آن تکمیل نشده است.',
            104     => 'شناسه پذیرنده (merchant) درگاه زیبال نامعتبر است.',
            105     => 'مبلغ تراکنش باید حداقل ۱۰۰ تومان (۱,۰۰۰ ریال) باشد.',
            106     => 'آدرس بازگشت (callbackUrl) درگاه پرداخت نامعتبر است.',
            113     => 'مبلغ تراکنش از سقف مجاز درگاه پرداخت بیشتر است.',
            114     => 'کد ملی ارسالی نامعتبر است.',
            115     => 'نشانی IP سرور در پنل زیبال ثبت نشده است. لطفاً با پشتیبانی تماس بگیرید.',
            117     => 'طول آدرس بازگشت بیش از حد مجاز است.',
            140     => 'آدرس بازگشت درگاه پرداخت ارسال نشده است.',
            201     => 'این تراکنش قبلاً تأیید شده است.',
            202     => 'سفارش پرداخت نشده یا تراکنش ناموفق بوده است.',
            203     => 'شناسه پیگیری (trackId) تراکنش نامعتبر است.',
            default => $fallback && trim($fallback) !== ''
                ? $fallback
                : 'خطا در ارتباط با درگاه پرداخت زیبال.',
        };
    }

    protected function zibalStatusMessage(?int $status): string
    {
        return match ($status) {
            -1      => 'تراکنش در انتظار پرداخت است.',
            -2      => 'خطای داخلی در درگاه پرداخت رخ داده است.',
            1       => 'پرداخت شده و تأییدشده است.',
            2       => 'پرداخت انجام شده اما هنوز تأیید نهایی نشده است.',
            3       => 'پرداخت توسط کاربر لغو شد.',
            4       => 'شماره کارت واردشده نامعتبر است.',
            5       => 'موجودی حساب کافی نیست.',
            6       => 'رمز دوم واردشده اشتباه است.',
            7       => 'تعداد درخواست‌ها بیش از حد مجاز است.',
            8       => 'تعداد پرداخت اینترنتی روزانه بیش از حد مجاز است.',
            9       => 'مبلغ پرداخت اینترنتی روزانه بیش از حد مجاز است.',
            10      => 'صادرکننده کارت نامعتبر است.',
            11      => 'خطای سوییچ بانکی رخ داده است.',
            12      => 'کارت بانکی در دسترس نیست.',
            15      => 'تراکنش استرداد شده است.',
            16      => 'تراکنش در حال استرداد است.',
            18      => 'تراکنش برگشت خورده (ریورس شده) است.',
            21      => 'پذیرنده در شبکه بانکی نامعتبر است.',
            default => 'پرداخت انجام نشد یا توسط کاربر لغو شد.',
        };
    }
}
