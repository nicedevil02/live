<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('analytics_views')) {
            Schema::create('analytics_views', function (Blueprint $table) {
                $table->id();
                $table->string('view_token', 36)->unique();
                $table->string('scope', 16)->index(); // public | admin | board
                $table->string('path', 255)->index();
                $table->string('title', 160)->nullable();
                $table->string('visitor_hash', 64)->index();
                $table->string('session_hash', 64)->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->unsignedBigInteger('board_user_id')->nullable()->index();
                $table->string('referrer_host', 120)->nullable()->index();
                $table->string('utm_source', 64)->nullable();
                $table->string('utm_medium', 64)->nullable();
                $table->string('utm_campaign', 64)->nullable();
                $table->string('device_type', 16)->default('desktop')->index(); // mobile | desktop | tablet | tv
                $table->string('browser', 32)->nullable();
                $table->string('os', 32)->nullable();
                $table->unsignedSmallInteger('duration_sec')->default(0);
                $table->unsignedTinyInteger('max_scroll_pct')->default(0);
                $table->boolean('is_bounce')->default(true);
                $table->date('view_date')->index();
                $table->timestamp('created_at')->nullable()->index();
            });
        }

        if (!Schema::hasTable('analytics_events')) {
            Schema::create('analytics_events', function (Blueprint $table) {
                $table->id();
                $table->string('scope', 16)->index();
                $table->string('event_name', 48)->index();
                $table->string('path', 255);
                $table->string('label', 120)->nullable();
                $table->string('visitor_hash', 64)->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->date('event_date')->index();
                $table->timestamp('created_at')->nullable()->index();
            });
        }

        if (!Schema::hasTable('analytics_daily_summaries')) {
            Schema::create('analytics_daily_summaries', function (Blueprint $table) {
                $table->id();
                $table->date('summary_date');
                $table->string('scope', 16);
                $table->unsignedInteger('page_views')->default(0);
                $table->unsignedInteger('unique_visitors')->default(0);
                $table->unsignedSmallInteger('avg_duration_sec')->default(0);
                $table->unsignedTinyInteger('avg_scroll_pct')->default(0);
                $table->unsignedTinyInteger('bounce_rate_pct')->default(0);
                $table->timestamps();
                $table->unique(['summary_date', 'scope']);
            });
        }

        if (!Schema::hasTable('analytics_settings')) {
            Schema::create('analytics_settings', function (Blueprint $table) {
                $table->id();
                $table->string('clarity_project_id', 32)->nullable();
                $table->boolean('clarity_enabled')->default(false);
                $table->boolean('clarity_on_boards')->default(false);
                $table->unsignedSmallInteger('retention_days')->default(60);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics_settings');
        Schema::dropIfExists('analytics_daily_summaries');
        Schema::dropIfExists('analytics_events');
        Schema::dropIfExists('analytics_views');
    }
};
