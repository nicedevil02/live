<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SendExpiryReminders extends Command
{
    protected $signature = 'subscriptions:send-expiry-reminders
        {--dry-run : فقط شمارش کاربران مشمول بدون ارسال واقعی پیامک}
        {--limit=100 : حداکثر تعداد بررسی در هر اجرا}';

    protected $description = 'ارسال پیامک یادآوری پایان اعتبار اشتراک طلالایو (۳ روز و ۱ روز مانده) از طریق SMS.ir';

    public function handle(SmsService $smsService): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $limit = max(1, min(500, (int) $this->option('limit')));
        $templateExpiry = (int) config('services.smsir.template_expiry', 0);

        if (!$dryRun && (!$smsService->isSmsirConfigured() || ($templateExpiry <= 0 && !$smsService->canSendSmsirText()))) {
            $this->line(json_encode([
                'success' => true,
                'skipped' => 'smsir_not_configured',
            ], JSON_UNESCAPED_UNICODE));
            return self::SUCCESS;
        }

        $lock = Cache::lock('expiry_reminders_lock', 240);
        if (!$lock->get()) {
            $this->line(json_encode(['success' => true, 'skipped' => 'already_running'], JSON_UNESCAPED_UNICODE));
            return self::SUCCESS;
        }

        try {
            $stats = [
                'checked' => 0,
                'sent'    => 0,
                'skipped' => 0,
                'failed'  => 0,
                'dry_run' => $dryRun,
            ];

            $users = User::query()
                ->where('is_super_admin', false)
                ->where('is_approved', true)
                ->whereNotNull('phone')
                ->where('phone', '!=', '')
                ->whereNotNull('expires_at')
                ->where('expires_at', '>', now())
                ->where('expires_at', '<=', now()->addDays(3))
                ->orderBy('expires_at')
                ->limit($limit)
                ->get();

            foreach ($users as $user) {
                $stats['checked']++;
                $daysLeft = $user->trialDaysRemaining();

                // فقط در دو نقطه مشخص یادآوری ارسال می‌شود: ۳ روز مانده و ۱ روز مانده
                $bucket = match ($daysLeft) {
                    3       => '3d',
                    1       => '1d',
                    default => null,
                };

                if ($bucket === null) {
                    $stats['skipped']++;
                    continue;
                }

                $expiryKey = $user->expires_at->format('Y-m-d');
                $alreadySent = AuditLog::where('action', 'expiry_reminder_sent')
                    ->where('entity_type', 'user')
                    ->where('entity_id', (string) $user->id)
                    ->where('created_at', '>=', now()->subDays(7))
                    ->get(['payload'])
                    ->contains(function ($log) use ($bucket, $expiryKey) {
                        $pl = is_array($log->payload) ? $log->payload : json_decode((string) $log->payload, true);
                        return is_array($pl)
                            && ($pl['bucket'] ?? null) === $bucket
                            && ($pl['expiry_date'] ?? null) === $expiryKey;
                    });

                if ($alreadySent) {
                    $stats['skipped']++;
                    continue;
                }

                if ($dryRun) {
                    $stats['sent']++;
                    continue;
                }

                $res = $smsService->sendExpiryReminder((string) $user->phone, (string) ($user->name ?: 'گالری طلا'), $daysLeft);
                if (!empty($res['success'])) {
                    AuditLog::create([
                        'id'          => 'exp-' . now()->timestamp . '-' . bin2hex(random_bytes(4)),
                        'actor'       => 'سیستم یادآوری انقضا',
                        'action'      => 'expiry_reminder_sent',
                        'entity_type' => 'user',
                        'entity_id'   => (string) $user->id,
                        'payload'     => [
                            'bucket'      => $bucket,
                            'expiry_date' => $expiryKey,
                            'days_left'   => $daysLeft,
                            'message_id'  => $res['message_id'] ?? ($res['pack_id'] ?? null),
                            'mode'        => $res['mode'] ?? null,
                        ],
                        'created_at'  => now(),
                    ]);
                    $stats['sent']++;
                } else {
                    $stats['failed']++;
                }
            }

            Log::info('Expiry reminders job completed', $stats);
            $this->line(json_encode(['success' => true, 'stats' => $stats], JSON_UNESCAPED_UNICODE));

            return self::SUCCESS;
        } finally {
            $lock->release();
        }
    }
}
