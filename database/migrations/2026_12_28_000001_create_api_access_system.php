<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'api_tier')) {
                    $table->string('api_tier', 24)->nullable()->after('expires_at');
                }
                if (!Schema::hasColumn('users', 'api_expires_at')) {
                    $table->timestamp('api_expires_at')->nullable()->after('api_tier');
                }
            });
        }

        if (Schema::hasTable('subscription_plans')) {
            Schema::table('subscription_plans', function (Blueprint $table) {
                if (!Schema::hasColumn('subscription_plans', 'product_type')) {
                    $table->string('product_type', 20)->default('board')->index()->after('slug');
                }
                if (!Schema::hasColumn('subscription_plans', 'api_tier')) {
                    $table->string('api_tier', 24)->nullable()->after('product_type');
                }
                if (!Schema::hasColumn('subscription_plans', 'api_max_keys')) {
                    $table->unsignedTinyInteger('api_max_keys')->nullable()->after('api_tier');
                }
                if (!Schema::hasColumn('subscription_plans', 'api_rate_limit_per_min')) {
                    $table->unsignedSmallInteger('api_rate_limit_per_min')->nullable()->after('api_max_keys');
                }
                if (!Schema::hasColumn('subscription_plans', 'api_daily_limit')) {
                    $table->unsignedInteger('api_daily_limit')->nullable()->after('api_rate_limit_per_min');
                }
            });

            $seedPlans = config('api_access.plans_seed', []);
            foreach ($seedPlans as $plan) {
                DB::table('subscription_plans')->updateOrInsert(
                    ['slug' => $plan['slug']],
                    [
                        'name'                   => $plan['name'],
                        'duration_days'          => $plan['duration_days'],
                        'price'                  => $plan['price'],
                        'original_price'         => $plan['original_price'],
                        'badge_text'             => $plan['badge_text'],
                        'features'               => json_encode($plan['features'], JSON_UNESCAPED_UNICODE),
                        'is_popular'             => $plan['is_popular'],
                        'is_active'              => true,
                        'sort_order'             => $plan['sort_order'],
                        'product_type'           => $plan['product_type'],
                        'api_tier'               => $plan['api_tier'],
                        'api_max_keys'           => $plan['api_max_keys'],
                        'api_rate_limit_per_min' => $plan['api_rate_limit_per_min'],
                        'api_daily_limit'        => $plan['api_daily_limit'],
                        'updated_at'             => now(),
                        'created_at'             => now(),
                    ]
                );
            }
        }

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'product_type')) {
                    $table->string('product_type', 20)->default('board')->index()->after('plan_duration_days');
                }
                if (!Schema::hasColumn('payments', 'api_tier')) {
                    $table->string('api_tier', 24)->nullable()->after('product_type');
                }
            });
        }

        if (!Schema::hasTable('api_keys')) {
            Schema::create('api_keys', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('name', 80);
                $table->string('key_prefix', 24);
                $table->string('key_hash', 64)->unique();
                $table->text('allowed_ips')->nullable();
                $table->text('allowed_domains')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('revoked_at')->nullable();
                $table->unsignedBigInteger('total_requests')->default(0);
                $table->timestamps();

                $table->index(['user_id', 'revoked_at']);
            });
        }

        if (!Schema::hasTable('api_usage_daily')) {
            Schema::create('api_usage_daily', function (Blueprint $table) {
                $table->id();
                $table->foreignId('api_key_id')->constrained('api_keys')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->date('usage_date');
                $table->unsignedInteger('request_count')->default(0);
                $table->timestamps();

                $table->unique(['api_key_id', 'usage_date']);
                $table->index(['user_id', 'usage_date']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('api_usage_daily');
        Schema::dropIfExists('api_keys');

        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                foreach (['api_tier', 'product_type'] as $col) {
                    if (Schema::hasColumn('payments', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('subscription_plans')) {
            Schema::table('subscription_plans', function (Blueprint $table) {
                foreach (['api_daily_limit', 'api_rate_limit_per_min', 'api_max_keys', 'api_tier', 'product_type'] as $col) {
                    if (Schema::hasColumn('subscription_plans', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                foreach (['api_expires_at', 'api_tier'] as $col) {
                    if (Schema::hasColumn('users', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
