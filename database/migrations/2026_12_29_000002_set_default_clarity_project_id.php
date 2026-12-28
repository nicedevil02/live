<?php

use App\Models\AnalyticsSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('analytics_settings')) {
            return;
        }

        $projectId = trim((string) config('analytics.clarity_project_id', '100ca4pd4wj'));
        if ($projectId === '') {
            return;
        }

        $existing = DB::table('analytics_settings')->first();
        if (!$existing) {
            DB::table('analytics_settings')->insert([
                'clarity_project_id' => $projectId,
                'clarity_enabled'    => true,
                'clarity_on_boards'  => false,
                'retention_days'     => (int) config('analytics.retention_days', 60),
                'created_at'         => now(),
                'updated_at'         => now(),
            ]);
        } elseif (empty($existing->clarity_project_id)) {
            DB::table('analytics_settings')
                ->where('id', $existing->id)
                ->update([
                    'clarity_project_id' => $projectId,
                    'clarity_enabled'    => true,
                    'updated_at'         => now(),
                ]);
        }

        AnalyticsSetting::clearCache();
    }

    public function down(): void
    {
        // عدم حذف تنظیمات کاربر در rollback
    }
};
