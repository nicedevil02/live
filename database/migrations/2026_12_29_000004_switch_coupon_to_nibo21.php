<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('coupons')) {
            return;
        }

        // غیرفعال یا حذف کد قبلی TALA3680
        $oldUsed = DB::table('coupons')->where('code', 'TALA3680')->value('used_count');
        if ($oldUsed !== null) {
            if ((int) $oldUsed === 0) {
                DB::table('coupons')->where('code', 'TALA3680')->delete();
            } else {
                DB::table('coupons')->where('code', 'TALA3680')->update([
                    'is_active'  => false,
                    'updated_at' => now(),
                ]);
            }
        }

        $expiresAt = '2026-12-29 23:59:59';

        if (DB::table('coupons')->where('code', 'NIBO21')->exists()) {
            return;
        }

        DB::table('coupons')->insert([
            'code'         => 'NIBO21',
            'title'        => 'پیشنهاد ویژه ۲۱ درصدی اشتراک یکساله (تا ساعت ۲۴ امشب)',
            'type'         => 'percent',
            'value'        => 21,
            'min_amount'   => 4700000,
            'max_discount' => null,
            'usage_limit'  => null,
            'used_count'   => 0,
            'expires_at'   => $expiresAt,
            'is_active'    => true,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }

    public function down(): void
    {
        if (Schema::hasTable('coupons')) {
            DB::table('coupons')->where('code', 'NIBO21')->where('used_count', 0)->delete();
        }
    }
};
