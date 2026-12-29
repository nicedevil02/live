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

        if (DB::table('coupons')->where('code', 'TALA3680')->exists()) {
            return;
        }

        DB::table('coupons')->insert([
            'code'         => 'TALA3680',
            'title'        => 'تخفیف ویژه اشتراک یکساله (قیمت نهایی ۳,۶۸۰,۰۰۰ تومان)',
            'type'         => 'fixed',
            'value'        => 1020000,
            'min_amount'   => 4700000,
            'max_discount' => null,
            'usage_limit'  => null,
            'used_count'   => 0,
            'expires_at'   => null,
            'is_active'    => true,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);
    }

    public function down(): void
    {
        if (Schema::hasTable('coupons')) {
            DB::table('coupons')->where('code', 'TALA3680')->where('used_count', 0)->delete();
        }
    }
};
