<?php

namespace App\Console\Commands;

use App\Services\AnalyticsService;
use Illuminate\Console\Command;

class PruneAnalytics extends Command
{
    protected $signature = 'analytics:prune {--days= : بازه نگهداری دلخواه به روز (۱۴ تا ۱۸۰)}';

    protected $description = 'خلاصه‌سازی روزانه و پاکسازی داده‌های خام قدیمی آمارگیر طلالایو';

    public function handle(AnalyticsService $analytics): int
    {
        $daysOpt = $this->option('days');
        $override = $daysOpt !== null && is_numeric($daysOpt) ? (int) $daysOpt : null;
        $stats = $analytics->rollupAndPrune($override);

        $this->line(json_encode(['success' => true, 'stats' => $stats], JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
