<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('display_settings') && !Schema::hasColumn('display_settings', 'highlight_style')) {
            Schema::table('display_settings', function (Blueprint $table) {
                $table->string('highlight_style', 32)->default('gold_beam');
            });
        }

        if (Schema::hasTable('display_items') && !Schema::hasColumn('display_items', 'is_highlighted')) {
            Schema::table('display_items', function (Blueprint $table) {
                $table->boolean('is_highlighted')->default(false);
            });

            // حفظ ظاهر فعلی برای گالری‌های موجود: طلای ۱۸ عیار به‌صورت پیش‌فرض برجسته است
            DB::table('display_items')
                ->where('key', 'gold18')
                ->update(['is_highlighted' => true]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('display_settings') && Schema::hasColumn('display_settings', 'highlight_style')) {
            Schema::table('display_settings', function (Blueprint $table) {
                $table->dropColumn('highlight_style');
            });
        }

        if (Schema::hasTable('display_items') && Schema::hasColumn('display_items', 'is_highlighted')) {
            Schema::table('display_items', function (Blueprint $table) {
                $table->dropColumn('is_highlighted');
            });
        }
    }
};
