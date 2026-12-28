<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'phone',
        'phone_verified_at',
        'password',
        'display_token',
        'city_slug',
        'city_name',
        'is_admin',
        'is_super_admin',
        'is_approved',
        'expires_at',
        'api_tier',
        'api_expires_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_super_admin' => 'boolean',
            'is_approved' => 'boolean',
            'expires_at' => 'datetime',
            'api_expires_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    public function isLifetime(): bool
    {
        return !$this->is_super_admin && $this->expires_at === null;
    }

    public function isExpired(): bool
    {
        return !$this->is_super_admin && $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isSubscribed(): bool
    {
        if ($this->is_super_admin) {
            return false;
        }

        // اشتراک دائمی (expires_at = null)
        if ($this->expires_at === null) {
            return true;
        }

        // ۱. اگر پرداخت موفق ثبت شده باشد
        if ($this->relationLoaded('payments')) {
            if ($this->payments->contains(fn ($p) => ($p->status ?? null) === 'paid')) {
                return true;
            }
        } else {
            try {
                if ($this->payments()->where('status', 'paid')->exists()) {
                    return true;
                }
            } catch (\Throwable $e) {
                // اگر جدول payments هنوز آماده نبود از بررسی زمانی استفاده می‌شود
            }
        }

        // ۲. اگر فاصله تاریخ ثبت‌نام تا تاریخ انقضا بیش از ۱۵ روز باشد (مثل تمدید دستی)
        if ($this->created_at && $this->created_at->diffInDays($this->expires_at, false) > 15) {
            return true;
        }

        // ۳. اگر روزهای باقی‌مانده بیش از ۱۴ روز باشد
        if ($this->trialDaysRemaining() > 14) {
            return true;
        }

        return false;
    }

    public function isTrial(): bool
    {
        if ($this->is_super_admin || !$this->expires_at) {
            return false;
        }

        return !$this->isSubscribed();
    }

    public function trialDaysRemaining(): int
    {
        if (!$this->expires_at) {
            return 0;
        }
        $seconds = now()->diffInSeconds($this->expires_at, false);
        if ($seconds <= 0) {
            return 0;
        }
        return (int) ceil($seconds / 86400);
    }

    /**
     * بررسی واجد شرایط بودن کاربر برای تخفیف افتتاحیه ۷۲ ساعت اول ثبت‌نام
     */
    public function isEligibleForWelcomeOffer(): bool
    {
        if ($this->is_super_admin || !$this->created_at || $this->isSubscribed()) {
            return false;
        }

        $welcomeDeadline = $this->created_at->copy()->addHours(72);
        return now()->lessThan($welcomeDeadline);
    }

    /**
     * ساعات باقیمانده از مهلت ۷۲ ساعته افتتاحیه
     */
    public function welcomeOfferHoursLeft(): int
    {
        if (!$this->isEligibleForWelcomeOffer()) {
            return 0;
        }

        $welcomeDeadline = $this->created_at->copy()->addHours(72);
        return max(1, (int) ceil(now()->diffInMinutes($welcomeDeadline) / 60));
    }

    /**
     * تبدیل تاریخ به فرمت شمسی (جلالی)
     */
    public static function toJalali(?\DateTimeInterface $date, bool $withTime = true): string
    {
        if (!$date) return 'نامحدود';

        $gy = (int) $date->format('Y');
        $gm = (int) $date->format('m');
        $gd = (int) $date->format('d');

        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
        $days = 355666 + (365 * $gy) + ((int)(($gy2 + 3) / 4)) - ((int)(($gy2 + 99) / 100)) + ((int)(($gy2 + 399) / 400)) + $gd + $g_d_m[$gm - 1];
        $jy = -1595 + (33 * ((int)($days / 12053)));
        $days %= 12053;
        $jy += 4 * ((int)($days / 1461));
        $days %= 1461;
        if ($days > 365) {
            $jy += (int)(($days - 1) / 365);
            $days = ($days - 1) % 365;
        }
        if ($days < 186) {
            $jm = 1 + (int)($days / 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + (int)(($days - 186) / 30);
            $jd = 1 + (($days - 186) % 30);
        }

        $formatted = sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
        if ($withTime) {
            $formatted .= ' ' . $date->format('H:i');
        }

        return $formatted;
    }

    /**
     * سال شمسی (جلالی) پویا بر اساس تاریخ یا زمان جاری
     */
    public static function jalaliYear(?\DateTimeInterface $date = null, bool $toPersianDigits = true): string
    {
        $date = $date ?: new \DateTime();
        $formatted = self::toJalali($date, false);
        $year = substr($formatted, 0, 4);
        if ($toPersianDigits) {
            $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
            $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
            return str_replace($en, $fa, $year);
        }
        return $year;
    }

    public function getShamsiExpiresAtAttribute(): string
    {
        return self::toJalali($this->expires_at);
    }

    public function displaySetting()
    {
        return $this->hasOne(DisplaySetting::class, 'user_id');
    }

    public function formulaConfig()
    {
        return $this->hasOne(FormulaConfig::class, 'user_id');
    }

    public function displayItems()
    {
        return $this->hasMany(DisplayItem::class, 'user_id');
    }

    public function productSlides()
    {
        return $this->hasMany(ProductSlide::class, 'user_id');
    }

    public function products()
    {
        return $this->productSlides();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'user_id')->latest();
    }

    public function hasAnnualBoardSubscription(): bool
    {
        if ($this->is_super_admin) {
            return false;
        }

        if ($this->isExpired()) {
            return false;
        }

        if ($this->expires_at === null) {
            return true;
        }

        try {
            $paidAnnual = $this->payments()
                ->where('status', 'paid')
                ->where(function ($q) {
                    $q->where('product_type', 'board')
                      ->orWhereNull('product_type');
                })
                ->with('plan')
                ->get()
                ->contains(function ($p) {
                    $days = (int) ($p->plan_duration_days ?: ($p->plan?->duration_days ?? 0));
                    if ($days < 360) {
                        return false;
                    }
                    if ($p->expires_at_after) {
                        return $p->expires_at_after->isFuture();
                    }
                    return $p->paid_at && $p->paid_at->greaterThanOrEqualTo(now()->subDays(370));
                });

            if ($paidAnnual) {
                return true;
            }
        } catch (\Throwable $e) {
            return false;
        }

        return false;
    }

    public function hasPaidActiveApiSubscription(): bool
    {
        return !empty($this->api_tier)
            && in_array($this->api_tier, ['basic', 'pro'], true)
            && $this->api_expires_at !== null
            && $this->api_expires_at->isFuture();
    }

    public function apiDaysRemaining(): int
    {
        if (!$this->api_expires_at || !$this->api_expires_at->isFuture()) {
            return 0;
        }
        $seconds = now()->diffInSeconds($this->api_expires_at, false);
        return $seconds > 0 ? (int) ceil($seconds / 86400) : 0;
    }

    public function tvDevices()
    {
        return $this->hasMany(TvDevice::class, 'user_id');
    }

    public function apiKeys()
    {
        return $this->hasMany(ApiKey::class, 'user_id');
    }

    public function apiDailyUsages()
    {
        return $this->hasMany(ApiUsageDaily::class, 'user_id');
    }
}

