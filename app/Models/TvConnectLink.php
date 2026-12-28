<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TvConnectLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'code_hash',
        'source',
        'expires_at',
        'used_at',
        'used_device_id',
        'used_ip',
        'used_user_agent',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at'    => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function usedDevice()
    {
        return $this->belongsTo(TvDevice::class, 'used_device_id');
    }

    public function scopeActive($query)
    {
        return $query->whereNull('used_at')->where('expires_at', '>', now());
    }

    public function isActive(): bool
    {
        return $this->used_at === null && $this->expires_at !== null && $this->expires_at->isFuture();
    }

    public static function normalizeCode(string $raw): string
    {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $english = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $clean = str_replace($persian, $english, trim(rawurldecode($raw)));

        return preg_replace('/\D+/', '', $clean) ?? '';
    }

    public static function hashCode(string $code): string
    {
        return hash('sha256', $code);
    }

    public static function findByCode(string $raw): ?self
    {
        $code = self::normalizeCode($raw);
        if (!preg_match('/^\d{6}$/', $code)) {
            return null;
        }

        return self::where('code_hash', self::hashCode($code))->first();
    }

    /**
     * صدور لینک کوتاه یکبار مصرف ۶ رقمی اتصال تلویزیون (اعتبار پیش‌فرض ۷۲ ساعت)
     *
     * @return array{link: self, code: string, path: string, url: string}
     */
    public static function issueForUser(User $user, string $source = 'panel', int $ttlHours = 72): array
    {
        $hours = max(1, min(168, $ttlHours));

        // پاکسازی تنبل لینک‌های خیلی قدیمی منقضی‌شده جهت سبک ماندن جدول
        try {
            if (Schema::hasTable('tv_connect_links')) {
                self::where('expires_at', '<', now()->subDays(30))->delete();
            }
        } catch (\Throwable $e) {
            // نادیده گرفتن خطای پاکسازی غیربحرانی
        }

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $code = (string) random_int(100000, 999999);
            $hash = self::hashCode($code);

            if (self::where('code_hash', $hash)->exists()) {
                continue;
            }

            $link = self::create([
                'user_id'    => $user->id,
                'code_hash'  => $hash,
                'source'     => mb_substr(trim($source) ?: 'panel', 0, 32, 'UTF-8'),
                'expires_at' => now()->addHours($hours),
            ]);

            $path = 't/' . $code;

            return [
                'link' => $link,
                'code' => $code,
                'path' => $path,
                'url'  => 'https://talalive.ir/' . $path,
            ];
        }

        throw new \RuntimeException('امکان تولید کد یکبار مصرف یکتا برای اتصال تلویزیون وجود ندارد.');
    }
}
