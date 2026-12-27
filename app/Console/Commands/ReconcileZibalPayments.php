<?php

namespace App\Console\Commands;

use App\Models\Payment;
use App\Services\Payment\PaymentSettlementService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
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

        $lock = Cache::lock('reconcile_zibal_lock', 240);
        if (!$lock->get()) {
            $this->line(json_encode(['success' => true, 'skipped' => 'already_running'], JSON_UNESCAPED_UNICODE));
            return self::SUCCESS;
        }

        try {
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

            $pendingQuery = Payment::with(['user', 'plan', 'coupon'])
                ->where('gateway', 'zibal')
                ->where('status', 'pending')
                ->whereNotNull('transaction_id')
                ->where('created_at', '>=', now()->subHours($pendingHours))
                ->where('created_at', '<=', now()->subMinutes($minAge));

            // اگر فاکتوری قبلاً ناهنجاری ثبت کرده، تا ۶۰ دقیقه دوباره به زیبال فشار نیاید (مگر با --force)
            if (!$force) {
                $pendingQuery->where(function ($q) {
                    $q->whereNull('last_inquiry_at')
                      ->orWhere('last_inquiry_at', '<=', now()->subMinutes(5));
                });
            }

            $pendingPayments = $pendingQuery
                ->orderByRaw('COALESCE(last_inquiry_at, created_at) ASC, id ASC')
                ->limit($limit)
                ->get();

            foreach ($pendingPayments as $payment) {
                if (!ctype_digit(trim((string) $payment->transaction_id))) {
                    continue;
                }
                if (!$force && !empty(data_get($payment->metadata, 'inquiry_anomaly')) && $payment->last_inquiry_at && $payment->last_inquiry_at->gt(now()->subMinutes(60))) {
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

            // فیلتر ۶ ساعته در سطح دیتابیس قبل از limit تا با بیش از ۵۰ فاکتور هیچ فاکتوری starvation نشود
            $paidQuery = Payment::with(['user', 'plan'])
                ->where('gateway', 'zibal')
                ->where('status', 'paid')
                ->whereNotNull('transaction_id')
                ->where('paid_at', '>=', now()->subDays($paidDays));

            if (!$force) {
                $paidQuery->where(function ($q) {
                    $q->whereNull('last_inquiry_at')
                      ->orWhere('last_inquiry_at', '<=', now()->subHours(6));
                });
            }

            $paidPayments = $paidQuery
                ->orderByRaw('CASE WHEN last_inquiry_at IS NULL THEN 0 ELSE 1 END ASC, last_inquiry_at ASC, id ASC')
                ->limit($limit)
                ->get();

            foreach ($paidPayments as $payment) {
                if (!ctype_digit(trim((string) $payment->transaction_id))) {
                    continue;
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
        } finally {
            $lock->release();
        }
    }
}
