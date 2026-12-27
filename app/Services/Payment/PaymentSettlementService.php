<?php

namespace App\Services\Payment;

use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\User;
use App\Services\AdminBotNotificationService;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentSettlementService
{
    public const REVERSAL_STATUSES = [15, 16, 18];
    public const TERMINAL_FAIL_STATUSES = [3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 15, 16, 18, 21];

    public function __construct(
        protected PaymentService $paymentService,
        protected SmsService $smsService,
        protected AdminBotNotificationService $botNotificationService,
    ) {}

    /**
     * ثبت نهایی و اتمیک پرداخت موفق، تمدید اشتراک و ارسال اعلان‌ها (Idempotent)
     */
    public function settlePaidPayment(Payment $payment, array $verifyResult, string $source = 'online'): array
    {
        $outcome = DB::transaction(function () use ($payment, $verifyResult, $source) {
            $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->first();

            if (!$lockedPayment) {
                return [
                    'already_paid' => false,
                    'missing'      => true,
                    'payment_id'   => $payment->id,
                    'user_id'      => $payment->user_id,
                    'notify'       => null,
                ];
            }

            if ($lockedPayment->status === 'paid') {
                return [
                    'already_paid' => true,
                    'payment_id'   => $lockedPayment->id,
                    'user_id'      => $lockedPayment->user_id,
                    'notify'       => null,
                ];
            }

            $existingMeta = is_array($lockedPayment->metadata) ? $lockedPayment->metadata : [];
            $lockedPayment->update([
                'status'       => 'paid',
                'reference_id' => $verifyResult['reference_id'] ?? null,
                'card_pan'     => $verifyResult['card_pan'] ?? null,
                'paid_at'      => now(),
                'metadata'     => array_merge($existingMeta, [
                    'verify'          => $verifyResult,
                    'settled_source'  => $source,
                    'last_inquiry_at' => now()->toIso8601String(),
                ]),
            ]);

            $user = User::where('id', $lockedPayment->user_id)->lockForUpdate()->first();
            $planDays = $lockedPayment->plan ? (int) $lockedPayment->plan->duration_days : 30;
            $shamsiExpiry = '---';

            if ($user) {
                if ($user->expires_at && $user->expires_at->isFuture()) {
                    $user->expires_at = $user->expires_at->copy()->addDays($planDays);
                } else {
                    $user->expires_at = now()->addDays($planDays);
                }
                $user->is_approved = true;
                $user->save();
                $shamsiExpiry = User::toJalali($user->expires_at, false);
            }

            if ($lockedPayment->coupon) {
                $lockedPayment->coupon->increment('used_count');
            }

            AuditLog::create([
                'id'          => 'pay-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                'actor'       => $source === 'zibal_reconcile' ? 'سیستم استعلام خودکار زیبال' : ($user?->name ?? $user?->phone ?? 'کاربر'),
                'action'      => $source === 'zibal_reconcile' ? 'subscription_reconciled_online' : 'subscription_purchased_online',
                'entity_type' => 'payment',
                'entity_id'   => (string) $lockedPayment->id,
                'payload'     => json_encode([
                    'plan'         => $lockedPayment->plan?->name,
                    'amount'       => $lockedPayment->amount,
                    'reference_id' => $lockedPayment->reference_id,
                    'gateway'      => $lockedPayment->gateway,
                    'source'       => $source,
                    'new_expiry'   => $user?->expires_at?->toDateTimeString(),
                ], JSON_UNESCAPED_UNICODE),
                'created_at'  => now(),
            ]);

            return [
                'already_paid' => false,
                'payment_id'   => $lockedPayment->id,
                'user_id'      => $lockedPayment->user_id,
                'notify'       => [
                    'invoice_no'   => $lockedPayment->invoice_no,
                    'user_phone'   => $user?->phone ?? '',
                    'user_name'    => $user?->name ?? 'طلافروشی',
                    'plan_name'    => $lockedPayment->plan?->name ?? 'اشتراک طلالایو',
                    'amount'       => (int) $lockedPayment->amount,
                    'reference_id' => (string) ($lockedPayment->reference_id ?? '---'),
                    'shamsi_expiry'=> $shamsiExpiry,
                    'source'       => $source,
                ],
            ];
        });

        if (!$outcome['already_paid'] && empty($outcome['missing']) && !empty($outcome['notify'])) {
            $n = $outcome['notify'];
            try {
                $this->smsService->sendPaymentSuccess(
                    $n['user_phone'],
                    $n['plan_name'],
                    $n['amount'],
                    $n['reference_id'],
                    $n['shamsi_expiry']
                );
                $this->smsService->notifyAdminPayment(
                    $n['user_name'],
                    $n['user_phone'],
                    $n['plan_name'],
                    $n['amount'],
                    $n['reference_id']
                );
            } catch (\Throwable $e) {
                Log::warning('Payment success SMS dispatch failed: ' . $e->getMessage());
            }

            try {
                $title = $n['source'] === 'zibal_reconcile'
                    ? '✅ پرداخت زیبال با استعلام خودکار بازیابی و فعال شد'
                    : '💳 پرداخت آنلاین جدید در طلالایو (زیبال)';
                $msg = implode("\n", [
                    $title,
                    "فاکتور: {$n['invoice_no']}",
                    "مشتری: {$n['user_name']} ({$n['user_phone']})",
                    "بسته: {$n['plan_name']}",
                    'مبلغ: ' . number_format($n['amount']) . ' تومان',
                    "پیگیری: {$n['reference_id']}",
                    "انقضای جدید: {$n['shamsi_expiry']}",
                ]);
                $this->botNotificationService->sendToActivePlatforms($msg);
            } catch (\Throwable $e) {
                Log::warning('Payment bot notification failed: ' . $e->getMessage());
            }
        }

        return $outcome;
    }

    /**
     * استعلام یک فاکتور زیبال، بازیابی پرداخت تاییدنشده یا ثبت هشدار برگشت وجه بدون بستن خودکار حساب
     */
    public function reconcilePayment(Payment $payment, bool $expireOldPending = true, string $source = 'zibal_reconcile'): array
    {
        if ($payment->gateway !== 'zibal') {
            return ['outcome' => 'skipped', 'message' => 'این فاکتور مربوط به درگاه زیبال نیست.'];
        }

        $trackId = trim((string) $payment->transaction_id);
        if ($trackId === '' || !ctype_digit($trackId)) {
            return ['outcome' => 'skipped', 'message' => 'این فاکتور شناسه پیگیری عددی زیبال ندارد.'];
        }

        $inquiry = $this->paymentService->inquiryZibal($payment);
        if (empty($inquiry['success'])) {
            return [
                'outcome' => 'error',
                'message' => $inquiry['message'] ?? 'خطا در استعلام وضعیت از زیبال.',
            ];
        }

        $zibalStatus = $inquiry['status'] ?? null;
        $statusLabel = $inquiry['status_label'] ?? 'نامشخص';

        // ۱. بررسی فاکتور در انتظار (pending)
        if ($payment->status === 'pending') {
            if ($zibalStatus === 2) {
                $verify = $this->paymentService->verifyStoredTrackId($payment);
                if (!empty($verify['success'])) {
                    $settled = $this->settlePaidPayment($payment, $verify, $source);
                    return [
                        'outcome' => !empty($settled['already_paid']) ? 'already_paid' : 'settled',
                        'status'  => 1,
                        'message' => 'پرداخت تاییدنشده با موفقیت در زیبال تایید و اشتراک فعال شد.',
                    ];
                }

                return [
                    'outcome' => 'verify_failed',
                    'status'  => $zibalStatus,
                    'message' => $verify['message'] ?? 'تایید نهایی تراکنش در زیبال ناموفق بود.',
                ];
            }

            if ($zibalStatus === 1) {
                $expectedRials = (int) round(((int) $payment->amount) * 10);
                if (($inquiry['amount_rials'] ?? null) !== $expectedRials) {
                    Log::critical('Zibal inquiry amount mismatch on pending invoice.', [
                        'payment_id' => $payment->id,
                        'expected'   => $expectedRials,
                        'received'   => $inquiry['amount_rials'] ?? null,
                    ]);
                    return ['outcome' => 'mismatch', 'status' => 1, 'message' => 'مبلغ استعلام‌شده از زیبال با فاکتور مطابقت ندارد.'];
                }

                if (!empty($inquiry['order_id']) && !hash_equals((string) $payment->invoice_no, (string) $inquiry['order_id'])) {
                    Log::critical('Zibal inquiry orderId mismatch on pending invoice.', [
                        'payment_id' => $payment->id,
                        'expected'   => (string) $payment->invoice_no,
                        'received'   => (string) $inquiry['order_id'],
                    ]);
                    return ['outcome' => 'mismatch', 'status' => 1, 'message' => 'شماره سفارش استعلام‌شده با فاکتور مطابقت ندارد.'];
                }

                $refNumber = trim((string) ($inquiry['ref_number'] ?? ''));
                if ($refNumber === '') {
                    return ['outcome' => 'error', 'status' => 1, 'message' => 'کد مرجع (refNumber) در پاسخ استعلام زیبال وجود ندارد.'];
                }

                $settled = $this->settlePaidPayment($payment, [
                    'success'      => true,
                    'reference_id' => $refNumber,
                    'card_pan'     => $inquiry['card_pan'] ?? null,
                    'message'      => 'تراکنش زیبال از طریق استعلام تایید و بازیابی شد.',
                    'raw'          => $inquiry['raw'] ?? [],
                ], $source);

                return [
                    'outcome' => !empty($settled['already_paid']) ? 'already_paid' : 'settled',
                    'status'  => 1,
                    'message' => 'پرداخت تاییدشده در زیبال بازیابی و اشتراک فعال شد.',
                ];
            }

            if ($zibalStatus !== null && in_array($zibalStatus, self::TERMINAL_FAIL_STATUSES, true)) {
                DB::transaction(function () use ($payment, $inquiry, $zibalStatus, $statusLabel) {
                    $locked = Payment::where('id', $payment->id)->lockForUpdate()->first();
                    if (!$locked || $locked->status !== 'pending') {
                        return;
                    }
                    $meta = is_array($locked->metadata) ? $locked->metadata : [];
                    $meta['last_inquiry_at'] = now()->toIso8601String();
                    $meta['zibal_inquiry'] = $inquiry['raw'] ?? ['status' => $zibalStatus];
                    $locked->update([
                        'status'      => 'failed',
                        'description' => "استعلام زیبال: {$statusLabel}",
                        'metadata'    => $meta,
                    ]);
                });

                return ['outcome' => 'failed', 'status' => $zibalStatus, 'message' => "فاکتور ناموفق بسته شد: {$statusLabel}"];
            }

            // هنوز در انتظار پرداخت (-1 / -2)
            $isExpired = $expireOldPending && $payment->created_at && $payment->created_at->lt(now()->subMinutes(60));
            if ($isExpired) {
                DB::transaction(function () use ($payment, $inquiry, $zibalStatus) {
                    $locked = Payment::where('id', $payment->id)->lockForUpdate()->first();
                    if (!$locked || $locked->status !== 'pending') {
                        return;
                    }
                    $meta = is_array($locked->metadata) ? $locked->metadata : [];
                    $meta['last_inquiry_at'] = now()->toIso8601String();
                    $meta['zibal_inquiry'] = $inquiry['raw'] ?? ['status' => $zibalStatus];
                    $locked->update([
                        'status'      => 'failed',
                        'description' => 'زمان پرداخت در درگاه زیبال منقضی شد.',
                        'metadata'    => $meta,
                    ]);
                });

                return ['outcome' => 'expired', 'status' => $zibalStatus, 'message' => 'مهلت پرداخت این فاکتور منقضی شد.'];
            }

            $this->touchLastInquiry($payment, $inquiry);
            return ['outcome' => 'still_pending', 'status' => $zibalStatus, 'message' => "وضعیت فعلی در زیبال: {$statusLabel}"];
        }

        // ۲. پایش برگشت وجه / استرداد برای فاکتورهای paid (بدون بستن خودکار حساب)
        if ($payment->status === 'paid') {
            if ($zibalStatus !== null && in_array($zibalStatus, self::REVERSAL_STATUSES, true)) {
                $shouldNotify = false;

                DB::transaction(function () use ($payment, $inquiry, $zibalStatus, $statusLabel, &$shouldNotify) {
                    $locked = Payment::where('id', $payment->id)->lockForUpdate()->first();
                    if (!$locked) {
                        return;
                    }
                    $meta = is_array($locked->metadata) ? $locked->metadata : [];
                    $prevAlertStatus = $meta['reversal_alert']['status'] ?? null;

                    if ($prevAlertStatus !== $zibalStatus) {
                        $shouldNotify = true;
                        $meta['reversal_alert'] = [
                            'status'      => $zibalStatus,
                            'label'       => $statusLabel,
                            'detected_at' => now()->toIso8601String(),
                        ];
                    }

                    $meta['last_inquiry_at'] = now()->toIso8601String();
                    $meta['zibal_inquiry'] = $inquiry['raw'] ?? ['status' => $zibalStatus];
                    $locked->update(['metadata' => $meta]);
                });

                if ($shouldNotify) {
                    Log::critical('Zibal paid invoice shows refund/reversal status; manual review required.', [
                        'payment_id'   => $payment->id,
                        'invoice_no'   => $payment->invoice_no,
                        'zibal_status' => $zibalStatus,
                        'label'        => $statusLabel,
                    ]);

                    AuditLog::create([
                        'id'          => 'rev-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                        'actor'       => 'سیستم پایش زیبال',
                        'action'      => 'payment_reversal_alert',
                        'entity_type' => 'payment',
                        'entity_id'   => (string) $payment->id,
                        'payload'     => json_encode([
                            'invoice_no'   => $payment->invoice_no,
                            'zibal_status' => $zibalStatus,
                            'label'        => $statusLabel,
                            'amount'       => $payment->amount,
                        ], JSON_UNESCAPED_UNICODE),
                        'created_at'  => now(),
                    ]);

                    try {
                        $msg = implode("\n", [
                            '🚨 هشدار استرداد/ریورس پرداخت زیبال',
                            'حساب کاربر به‌صورت خودکار بسته نشد؛ لطفاً پنل زیبال را بررسی کنید.',
                            '',
                            "فاکتور: {$payment->invoice_no}",
                            'مشتری: ' . ($payment->user?->name ?? 'نامشخص') . ' (' . ($payment->user?->phone ?? '---') . ')',
                            'مبلغ: ' . number_format((int) $payment->amount) . ' تومان',
                            'پیگیری: ' . ($payment->reference_id ?? '---'),
                            "وضعیت زیبال: {$statusLabel} (کد {$zibalStatus})",
                        ]);
                        $this->botNotificationService->sendToActivePlatforms($msg);
                    } catch (\Throwable $e) {
                        Log::warning('Zibal reversal alert bot notification failed: ' . $e->getMessage());
                    }
                }

                return [
                    'outcome' => 'reversal_alert',
                    'status'  => $zibalStatus,
                    'message' => "هشدار بررسی دستی: وضعیت در زیبال «{$statusLabel}» است. اشتراک خودکار قطع نشد.",
                ];
            }

            $this->touchLastInquiry($payment, $inquiry);
            return ['outcome' => 'ok', 'status' => $zibalStatus, 'message' => "وضعیت در زیبال: {$statusLabel}"];
        }

        $this->touchLastInquiry($payment, $inquiry);
        return ['outcome' => 'unchanged', 'status' => $zibalStatus, 'message' => "وضعیت در زیبال: {$statusLabel}"];
    }

    protected function touchLastInquiry(Payment $payment, array $inquiry): void
    {
        $meta = is_array($payment->metadata) ? $payment->metadata : [];
        $meta['last_inquiry_at'] = now()->toIso8601String();
        if (!empty($inquiry['raw'])) {
            $meta['zibal_inquiry'] = $inquiry['raw'];
        }
        $payment->update(['metadata' => $meta]);
    }
}
