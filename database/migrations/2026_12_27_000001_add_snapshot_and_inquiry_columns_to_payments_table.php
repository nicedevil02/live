<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'plan_name')) {
                    $table->string('plan_name')->nullable()->after('plan_id');
                }
                if (!Schema::hasColumn('payments', 'plan_price')) {
                    $table->unsignedBigInteger('plan_price')->nullable()->after('plan_name');
                }
                if (!Schema::hasColumn('payments', 'plan_duration_days')) {
                    $table->integer('plan_duration_days')->nullable()->after('plan_price');
                }
                if (!Schema::hasColumn('payments', 'last_inquiry_at')) {
                    $table->timestamp('last_inquiry_at')->nullable()->index()->after('paid_at');
                }
                if (!Schema::hasColumn('payments', 'expires_at_after')) {
                    $table->timestamp('expires_at_after')->nullable()->after('last_inquiry_at');
                }
            });

            // پر کردن اسنپ‌شات پلن برای فاکتورهای قدیمی‌تر از جدول subscription_plans در صورت وجود
            if (Schema::hasTable('subscription_plans')) {
                $plans = DB::table('subscription_plans')->get()->keyBy('id');
                $paymentsToBackfill = DB::table('payments')
                    ->whereNotNull('plan_id')
                    ->whereNull('plan_name')
                    ->get(['id', 'plan_id', 'amount', 'discount_amount']);

                foreach ($paymentsToBackfill as $row) {
                    $plan = $plans->get($row->plan_id);
                    if (!$plan) {
                        continue;
                    }
                    DB::table('payments')->where('id', $row->id)->update([
                        'plan_name'          => $plan->name,
                        'plan_price'         => (int) $row->amount + (int) $row->discount_amount,
                        'plan_duration_days' => (int) $plan->duration_days,
                    ]);
                }
            }
        }

        // اعمال یک‌باره سقف ۲ نمایشگر فعال برای کاربران فعلی (نگهداری آخرین ۲ نمایشگر)
        if (Schema::hasTable('tv_devices') && Schema::hasTable('users')) {
            $maxDevices = 2;
            $superAdminIds = DB::table('users')
                ->where('is_super_admin', true)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $userIds = DB::table('tv_devices')
                ->whereNull('revoked_at')
                ->select('user_id')
                ->groupBy('user_id')
                ->havingRaw('COUNT(*) > ?', [$maxDevices])
                ->pluck('user_id');

            foreach ($userIds as $userId) {
                if (in_array((int) $userId, $superAdminIds, true)) {
                    continue;
                }

                $toRevoke = DB::table('tv_devices')
                    ->where('user_id', $userId)
                    ->whereNull('revoked_at')
                    ->orderByRaw('COALESCE(last_seen_at, created_at) DESC, id DESC')
                    ->pluck('id')
                    ->slice($maxDevices)
                    ->values()
                    ->all();

                if (!empty($toRevoke)) {
                    DB::table('tv_devices')
                        ->whereIn('id', $toRevoke)
                        ->update(['revoked_at' => now()]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                foreach (['expires_at_after', 'last_inquiry_at', 'plan_duration_days', 'plan_price', 'plan_name'] as $col) {
                    if (Schema::hasColumn('payments', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
