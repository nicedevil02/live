<?php

namespace App\Services\Payment;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * ایجاد درخواست تراکنش و دریافت لینک هدایت به درگاه
     */
    public function requestPayment(Payment $payment, string $gateway, string $callbackUrl): array
    {
        return match($gateway) {
            'zibal'    => $this->requestZibal($payment, $callbackUrl),
            default    => $this->requestZarinpal($payment, $callbackUrl),
        };
    }

    /**
     * استعلام و تأیید نهایی تراکنش از وب‌سرویس درگاه
     */
    public function verifyPayment(Payment $payment, Request $request): array
    {
        return match($payment->gateway) {
            'zibal'    => $this->verifyZibal($payment, $request),
            default    => $this->verifyZarinpal($payment, $request),
        };
    }

    /* -------------------------------------------------------------------------- */
    /*                                 زرین‌پال (ZarinPal)                         */
    /* -------------------------------------------------------------------------- */

    protected function requestZarinpal(Payment $payment, string $callbackUrl): array
    {
        $merchantId = (string) config('services.zarinpal.merchant_id', 'sandbox');
        $isSandbox  = filter_var(config('services.zarinpal.sandbox', true), FILTER_VALIDATE_BOOL) || $merchantId === 'sandbox';

        if (app()->environment('production') && ($merchantId === 'sandbox' || empty($merchantId) || $isSandbox)) {
            Log::critical('Zarinpal payment blocked in production: gateway is unconfigured or in sandbox mode.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return [
                'success' => false,
                'message' => 'درگاه پرداخت زرین‌پال در محیط عملیاتی پیکربندی نشده است. لطفاً با پشتیبانی تماس بگیرید.',
            ];
        }

        // شبیه‌ساز محلی فقط خارج از محیط عملیاتی (production)
        if ($merchantId === 'sandbox' || empty($merchantId)) {
            $mockAuthority = 'A00000000000000000000000000' . strtoupper(bin2hex(random_bytes(5)));
            $payment->update([
                'transaction_id' => $mockAuthority,
                'gateway'        => 'zarinpal',
            ]);

            $testUrl = route('admin.subscription.callback', [
                'gateway'   => 'zarinpal',
                'Authority' => $mockAuthority,
                'Status'    => 'OK',
            ]);

            return [
                'success'      => true,
                'redirect_url' => $testUrl,
                'authority'    => $mockAuthority,
                'is_mock'      => true,
            ];
        }

        $apiUrl = $isSandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/request.json'
            : 'https://api.zarinpal.com/pg/v4/payment/request.json';

        try {
            $response = Http::timeout(15)->post($apiUrl, [
                'merchant_id'  => $merchantId,
                'amount'       => (int) ($payment->amount * 10), // تبدیل تومان به ریال
                'callback_url' => $callbackUrl,
                'description'  => "خرید اشتراک طلالایو - فاکتور {$payment->invoice_no}",
                'metadata'     => [
                    'mobile' => $payment->user?->phone ?? '',
                    'email'  => $payment->user?->email ?? '',
                ],
            ]);

            $result = $response->json();

            if ($response->successful() && isset($result['data']['code']) && $result['data']['code'] == 100) {
                $authority = $result['data']['authority'];
                $payment->update([
                    'transaction_id' => $authority,
                    'gateway'        => 'zarinpal',
                    'metadata'       => $result,
                ]);

                $zaringate = config('services.zarinpal.zaringate', false) ? '/ZarinGate' : '';
                $startPayUrl = ($isSandbox
                    ? "https://sandbox.zarinpal.com/pg/StartPay/{$authority}"
                    : "https://www.zarinpal.com/pg/StartPay/{$authority}") . $zaringate;

                return [
                    'success'      => true,
                    'redirect_url' => $startPayUrl,
                    'authority'    => $authority,
                ];
            }

            $errorMsg = $result['errors']['message'] ?? 'خطا در ارتباط با درگاه زرین‌پال.';
            Log::error('Zarinpal Request Error: ', $result ?? ['body' => $response->body()]);
            return ['success' => false, 'message' => $errorMsg];
        } catch (\Exception $e) {
            Log::error('Zarinpal Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'عدم دسترسی به درگاه زرین‌پال. لطفاً مجدداً تلاش فرمایید.'];
        }
    }

    protected function verifyZarinpal(Payment $payment, Request $request): array
    {
        $status    = $request->input('Status');
        $authority = (string) $request->input('Authority', '');

        if ($status !== 'OK' || $authority === '') {
            return ['success' => false, 'message' => 'پرداخت توسط کاربر لغو شد یا با خطا مواجه گردید.'];
        }

        if (!empty($payment->transaction_id) && !hash_equals((string) $payment->transaction_id, $authority)) {
            Log::warning('Zarinpal authority mismatch during verify.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return ['success' => false, 'message' => 'شناسه تراکنش با فاکتور ثبت‌شده مطابقت ندارد.'];
        }

        $merchantId = (string) config('services.zarinpal.merchant_id', 'sandbox');
        $isSandbox  = filter_var(config('services.zarinpal.sandbox', true), FILTER_VALIDATE_BOOL) || $merchantId === 'sandbox';

        if (app()->environment('production') && ($merchantId === 'sandbox' || empty($merchantId) || $isSandbox)) {
            Log::critical('Zarinpal verify blocked in production: gateway is unconfigured or in sandbox mode.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return ['success' => false, 'message' => 'تأیید تراکنش تستی یا سندباکس در محیط عملیاتی مجاز نیست.'];
        }

        // بررسی حالت تست / شبیه‌ساز فقط خارج از محیط عملیاتی
        if (!app()->environment('production') && ($merchantId === 'sandbox' || empty($merchantId))) {
            return [
                'success'      => true,
                'reference_id' => 'ZP-MOCK-' . strtoupper(bin2hex(random_bytes(4))),
                'card_pan'     => '603799******1234',
                'message'      => 'تراکنش تستی با موفقیت تأیید گردید.',
            ];
        }

        $apiUrl = $isSandbox
            ? 'https://sandbox.zarinpal.com/pg/v4/payment/verify.json'
            : 'https://api.zarinpal.com/pg/v4/payment/verify.json';

        try {
            $response = Http::timeout(15)->post($apiUrl, [
                'merchant_id' => $merchantId,
                'amount'      => (int) ($payment->amount * 10), // ریال
                'authority'   => $authority,
            ]);

            $result = $response->json();

            if ($response->successful() && isset($result['data']['code']) && in_array($result['data']['code'], [100, 101])) {
                $refId = $result['data']['ref_id'] ?? null;
                if (empty($refId)) {
                    Log::error('Zarinpal verify response missing ref_id.', ['payment_id' => $payment->id, 'result' => $result]);
                    return ['success' => false, 'message' => 'کد رهگیری معتبر از زرین‌پال دریافت نشد.'];
                }

                return [
                    'success'      => true,
                    'reference_id' => (string) $refId,
                    'card_pan'     => $result['data']['card_pan'] ?? null,
                    'message'      => 'پرداخت با موفقیت انجام شد.',
                    'raw'          => $result,
                ];
            }

            $errorMsg = $result['errors']['message'] ?? 'تأیید تراکنش در زرین‌پال ناموفق بود.';
            return ['success' => false, 'message' => $errorMsg];
        } catch (\Exception $e) {
            Log::error('Zarinpal Verify Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'خطا در ارتباط با وب‌سرویس تأیید پرداخت زرین‌پال.'];
        }
    }

    /* -------------------------------------------------------------------------- */
    /*                                   زیبال (Zibal)                            */
    /* -------------------------------------------------------------------------- */

    protected function requestZibal(Payment $payment, string $callbackUrl): array
    {
        $merchant = (string) config('services.zibal.merchant_id', 'zibal');

        if (app()->environment('production') && ($merchant === 'zibal' || empty($merchant))) {
            Log::critical('Zibal payment blocked in production: gateway is unconfigured or in sandbox mode.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return [
                'success' => false,
                'message' => 'درگاه پرداخت زیبال در محیط عملیاتی پیکربندی نشده است. لطفاً با پشتیبانی تماس بگیرید.',
            ];
        }

        // زیبال به شکل پیش‌فرض با مرچنت zibal محیط سندباکس را مهیا می‌کند
        try {
            $response = Http::timeout(15)->post('https://gateway.zibal.ir/v1/request', [
                'merchant'    => $merchant,
                'amount'      => (int) ($payment->amount * 10), // ریال
                'callbackUrl' => $callbackUrl,
                'description' => "خرید اشتراک طلالایو - فاکتور {$payment->invoice_no}",
                'orderId'     => $payment->invoice_no,
                'mobile'      => $payment->user?->phone ?? '',
            ]);

            $result = $response->json();

            if ($response->successful() && isset($result['result']) && $result['result'] == 100) {
                $trackId = (string) $result['trackId'];
                $payment->update([
                    'transaction_id' => $trackId,
                    'gateway'        => 'zibal',
                    'metadata'       => $result,
                ]);

                return [
                    'success'      => true,
                    'redirect_url' => "https://gateway.zibal.ir/start/{$trackId}",
                    'track_id'     => $trackId,
                ];
            }

            $errorMsg = $result['message'] ?? 'خطا در اتصال به درگاه زیبال.';
            Log::error('Zibal Request Error: ', $result ?? ['body' => $response->body()]);
            return ['success' => false, 'message' => $errorMsg];
        } catch (\Exception $e) {
            Log::error('Zibal Exception: ' . $e->getMessage());

            if (!app()->environment('production') && $merchant === 'zibal') {
                // حالت فال‌بک تست فقط خارج از محیط عملیاتی
                $mockTrack = 'ZB-' . strtoupper(bin2hex(random_bytes(5)));
                $payment->update([
                    'transaction_id' => $mockTrack,
                    'gateway'        => 'zibal',
                ]);

                $testUrl = route('admin.subscription.callback', [
                    'gateway' => 'zibal',
                    'trackId' => $mockTrack,
                    'success' => 1,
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

    protected function verifyZibal(Payment $payment, Request $request): array
    {
        $success = (string) $request->input('success', '');
        $trackId = (string) $request->input('trackId', '');

        if ($success !== '1' || $trackId === '') {
            return ['success' => false, 'message' => 'تراکنش زیبال توسط کاربر لغو شد یا با خطا مواجه شد.'];
        }

        if (!empty($payment->transaction_id) && !hash_equals((string) $payment->transaction_id, $trackId)) {
            Log::warning('Zibal trackId mismatch during verify.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return ['success' => false, 'message' => 'شناسه تراکنش زیبال با فاکتور ثبت‌شده مطابقت ندارد.'];
        }

        $merchant = (string) config('services.zibal.merchant_id', 'zibal');

        if (app()->environment('production') && ($merchant === 'zibal' || empty($merchant))) {
            Log::critical('Zibal verify blocked in production: gateway is unconfigured or in sandbox mode.', [
                'payment_id' => $payment->id,
                'invoice_no' => $payment->invoice_no,
            ]);
            return ['success' => false, 'message' => 'تأیید تراکنش تستی یا سندباکس در محیط عملیاتی مجاز نیست.'];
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

        try {
            $response = Http::timeout(15)->post('https://gateway.zibal.ir/v1/verify', [
                'merchant' => $merchant,
                'trackId'  => $trackId,
            ]);

            $result = $response->json();

            if ($response->successful() && isset($result['result']) && in_array($result['result'], [100, 201])) {
                $refNumber = $result['refNumber'] ?? null;
                if (empty($refNumber)) {
                    Log::error('Zibal verify response missing refNumber.', ['payment_id' => $payment->id, 'result' => $result]);
                    return ['success' => false, 'message' => 'کد رهگیری معتبر از زیبال دریافت نشد.'];
                }

                return [
                    'success'      => true,
                    'reference_id' => (string) $refNumber,
                    'card_pan'     => $result['cardNumber'] ?? null,
                    'message'      => 'تراکنش زیبال با موفقیت تایید شد.',
                    'raw'          => $result,
                ];
            }

            $errorMsg = $result['message'] ?? 'تأیید تراکنش در درگاه زیبال با خطا روبرو شد.';
            return ['success' => false, 'message' => $errorMsg];
        } catch (\Exception $e) {
            Log::error('Zibal Verify Exception: ' . $e->getMessage());
            return ['success' => false, 'message' => 'خطا در ارتباط با وب‌سرویس تأیید پرداخت زیبال.'];
        }
    }
}
