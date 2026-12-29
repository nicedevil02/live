<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('special_offers')) {
            Schema::create('special_offers', function (Blueprint $table) {
                $table->id();
                $table->boolean('is_enabled')->default(false);
                $table->string('badge_text', 60)->default('پیشنهاد ویژه');
                $table->string('title', 160);
                $table->string('subtitle', 255)->nullable();
                $table->string('coupon_code', 50)->nullable();
                $table->string('target_plan_slug', 40)->default('12-months');
                $table->unsignedBigInteger('original_price')->nullable();
                $table->unsignedBigInteger('target_price')->nullable();
                $table->string('cta_text', 60)->default('دریافت تخفیف');
                $table->string('cta_url', 255)->default('/admin/subscription');
                $table->timestamp('ends_at')->nullable();
                $table->boolean('show_bar')->default(true);
                $table->boolean('show_pricing')->default(true);
                $table->boolean('show_modal')->default(true);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('special_offers') && DB::table('special_offers')->count() === 0) {
            $endsAt = Carbon::create(2026, 12, 29, 23, 59, 59, 'Asia/Tehran');
            DB::table('special_offers')->insert([
                'is_enabled'       => true,
                'badge_text'       => '۲۱٪ تخفیف',
                'title'            => 'پیشنهاد ویژه فقط تا ساعت ۲۴ امشب',
                'subtitle'         => 'اشتراک یکساله تابلوی هوشمند طلالایو به جای ۴,۷۰۰,۰۰۰ فقط ۳,۷۱۳,۰۰۰ تومان',
                'coupon_code'      => 'NIBO21',
                'target_plan_slug' => '12-months',
                'original_price'   => 4700000,
                'target_price'     => 3713000,
                'cta_text'         => 'دریافت تخفیف ۲۱٪',
                'cta_url'          => '/admin/subscription?coupon=NIBO21',
                'ends_at'          => $endsAt->format('Y-m-d H:i:s'),
                'show_bar'         => true,
                'show_pricing'     => true,
                'show_modal'       => true,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('special_offers');
    }
};
