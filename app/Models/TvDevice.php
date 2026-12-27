<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TvDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'device_token',
        'user_id',
        'username',
        'label',
        'app_version',
        'android_release',
        'webview_version',
        'render_mode',
        'fallback_reason',
        'last_seen_at',
        'revoked_at',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
        'revoked_at'   => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('revoked_at');
    }

    /**
     * اعمال سقف هم‌زمانی نمایشگرها (نگهداری آخرین maxDevices نمایشگر فعال و لغو قدیمی‌ترها)
     */
    public static function enforceDeviceLimit(int $userId, ?int $maxDevices = null): int
    {
        $limit = max(1, (int) ($maxDevices ?? config('tv.max_active_devices', 2)));

        $isSuperAdmin = (bool) User::where('id', $userId)->value('is_super_admin');
        if ($isSuperAdmin) {
            return 0;
        }

        return DB::transaction(function () use ($userId, $limit) {
            $activeIds = self::where('user_id', $userId)
                ->whereNull('revoked_at')
                ->orderByRaw('COALESCE(last_seen_at, created_at) DESC, id DESC')
                ->lockForUpdate()
                ->pluck('id');

            if ($activeIds->count() <= $limit) {
                return 0;
            }

            $toRevoke = $activeIds->slice($limit)->values()->all();
            if (empty($toRevoke)) {
                return 0;
            }

            return self::whereIn('id', $toRevoke)->update(['revoked_at' => now()]);
        });
    }
}
