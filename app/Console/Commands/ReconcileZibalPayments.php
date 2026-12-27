<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\Payment\PaymentSettlementService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ReconcileZibalPayments extends Command
{
    protected $signature = 'payments:reconcile-zibal
        {--pending-hours=24 : بازه زمانی فاکتورهای در انتظار (ساعت)}
        {--paid-days=7 : بازه زمانی پایش برگشت وجه برای فاکتورهای پرداخت‌شده (روز)}
        {--min-age=2 : حداقل سن فاکتور در انتظار قبل از استعلام (دقیقه)}
        {--limit=50 : حداکثر تعداد بررسی در هر اجرا}
        {--force : نادیده گرفتن فاصله ۶ ساعته بررسی مجدد فاکتورهای paid}';

    protected $description = 'استعلام خودکار فاکتورهای pending زیبال و پایش هشدار استرداد/ریورس برای پرداخت‌های اخیر';

    public function handle(PaymentSettlementService $settlement): int
    {
        $merchant = trim((string) config('services.zibal.merchant_id', ''));
        if (app()->environment('production') && ($merchant === '' || $merchant === 'zibal')) {
            $this->info('Zibal merchant not configured in production; skipping reconciliation.');
            return self::SUCCESS;
        }

        $pendingHours = max(1, (int) $this->option('pending-hours'));
        $paidDays = max(1, (int) $this->option('paid-days'));
        $minAge = max(0, (int) $this->option('min-age'));
        $limit = max(1, min(200, (int) $this->option('limit')));
        $force = (bool) $this->option('force');

        $stats = [
            'pending_checked' => 0,
            'settled'         => 0,
            'failed'          => 0,
            'expired'         => 0,
            'still_pending'   => 0,
            'paid_checked'    => 0,
            'reversal_alerts' => 0,
            'errors'          => 0,
        ];

        $pendingPayments = Payment::with(['user', 'plan', 'coupon'])
            ->where('gateway', 'zibal')
            ->where('status', 'pending')
            ->whereNotNull('transaction_id')
            ->where('created_at', '>=', now()->subHours($pendingHours))
            ->where('created_at', '<=', now()->subMinutes($minAge))
            ->orderBy('id')
            ->limit($limit)
            ->get();

        foreach ($pendingPayments as $payment) {
            if (!ctype_digit(trim((string) $payment->transaction_id))) {
                continue;
            }
            $stats['pending_checked']++;
            $res = $settlement->reconcilePayment($payment, true, 'zibal_reconcile');
            match ($res['outcome'] ?? '') {
                'settled'       => $stats['settled']++,
                'failed'        => $stats['failed']++,
                'expired'       => $stats['expired']++,
                'still_pending' => $stats['still_pending']++,
                'error', 'verify_failed', 'mismatch' => $stats['errors']++,
                default         => null,
            };
        }

        $paidPayments = Payment::with(['user', 'plan'])
            ->where('gateway', 'zibal')
            ->where('status', 'paid')
            ->whereNotNull('transaction_id')
            ->where('paid_at', '>=', now()->subDays($paidDays))
            ->orderBy('id')
            ->limit($limit)
            ->get();

        foreach ($paidPayments as $payment) {
            if (!ctype_digit(trim((string) $payment->transaction_id))) {
                continue;
            }

            if (!$force) {
                $lastInquiry = data_get($payment->metadata, 'last_inquiry_at');
                if (is_string($lastInquiry) && $lastInquiry !== '') {
                    try {
                        if (Carbon::parse($lastInquiry)->gt(now()->subHours(6))) {
                            continue;
                        }
                    } catch (\Throwable $e) {
                        // ادامه با استعلام جدید در صورت نامعتبر بودن تاریخ قبلی
                    }
                }
            }

            $stats['paid_checked']++;
            $res = $settlement->reconcilePayment($payment, false, 'zibal_reconcile');
            match ($res['outcome'] ?? '') {
                'reversal_alert' => $stats['reversal_alerts']++,
                'error'          => $stats['errors']++,
                default          => null,
            };
        }

        Log::info('Zibal reconciliation completed', $stats);
        $this->line(json_encode(['success' => true, 'stats' => $stats], JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
