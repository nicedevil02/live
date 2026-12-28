<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AnalyticsSetting extends Model
{
    protected $fillable = [
        'clarity_project_id',
        'clarity_enabled',
        'clarity_on_boards',
        'retention_days',
    ];

    protected $casts = [
        'clarity_enabled'   => 'boolean',
        'clarity_on_boards' => 'boolean',
        'retention_days'    => 'integer',
    ];

    public const CACHE_KEY = 'analytics_settings_current';

    public static function current(): ?self
    {
        try {
            return Cache::remember(self::CACHE_KEY, 300, function () {
                if (!Schema::hasTable('analytics_settings')) {
                    return null;
                }
                return self::query()->first() ?: self::create([
                    'clarity_project_id' => config('analytics.clarity_project_id') ?: null,
                    'clarity_enabled'    => !empty(config('analytics.clarity_project_id')),
                    'clarity_on_boards'  => false,
                    'retention_days'     => (int) config('analytics.retention_days', 60),
                ]);
            });
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function activeClarityId(): ?string
    {
        if (!$this->clarity_enabled) {
            return null;
        }
        $id = trim((string) ($this->clarity_project_id ?? ''));
        if ($id === '' || !preg_match('/^[a-zA-Z0-9]{6,20}$/', $id)) {
            return null;
        }
        return $id;
    }
}
