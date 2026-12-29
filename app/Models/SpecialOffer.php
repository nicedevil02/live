<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SpecialOffer extends Model
{
    public const CACHE_KEY = 'special_offer_row_v1';

    protected $fillable = [
        'is_enabled',
        'badge_text',
        'title',
        'subtitle',
        'coupon_code',
        'target_plan_slug',
        'original_price',
        'target_price',
        'cta_text',
        'cta_url',
        'ends_at',
        'show_bar',
        'show_pricing',
        'show_modal',
    ];

    protected $casts = [
        'is_enabled'     => 'boolean',
        'original_price' => 'integer',
        'target_price'   => 'integer',
        'ends_at'        => 'datetime',
        'show_bar'       => 'boolean',
        'show_pricing'   => 'boolean',
        'show_modal'     => 'boolean',
    ];

    protected static bool $memoLoaded = false;
    protected static ?self $memoOffer = null;

    protected static function booted(): void
    {
        static::saved(function () {
            static::flushCache();
        });
        static::deleted(function () {
            static::flushCache();
        });
    }

    public static function flushCache(): void
    {
        static::$memoLoaded = false;
        static::$memoOffer = null;
        try {
            Cache::forget(self::CACHE_KEY);
        } catch (\Throwable $e) {
            // نادیده گرفتن خطای موقت کش در محیط‌های بدون درایور فعال
        }
    }

    public static function current(): ?self
    {
        if (static::$memoLoaded) {
            return static::$memoOffer;
        }

        try {
            if (!Schema::hasTable('special_offers')) {
                static::$memoLoaded = true;
                static::$memoOffer = null;
                return null;
            }

            $cached = Cache::remember(self::CACHE_KEY, 300, function () {
                $row = static::query()->orderBy('id')->first();
                return $row ? $row->getAttributes() : false;
            });

            if (is_array($cached) && !empty($cached)) {
                $model = new static();
                $model->setRawAttributes($cached, true);
                $model->exists = true;
                static::$memoOffer = $model;
            } else {
                static::$memoOffer = null;
            }
        } catch (\Throwable $e) {
            static::$memoOffer = null;
        }

        static::$memoLoaded = true;
        return static::$memoOffer;
    }

    public static function active(): ?self
    {
        $offer = static::current();
        if (!$offer || !$offer->isCurrentlyActive()) {
            return null;
        }

        return $offer;
    }

    public function normalizedCouponCode(): string
    {
        return strtoupper(trim((string) ($this->coupon_code ?? '')));
    }

    public function linkedCoupon(): ?Coupon
    {
        $code = $this->normalizedCouponCode();
        if ($code === '') {
            return null;
        }

        try {
            if (!Schema::hasTable('coupons')) {
                return null;
            }
            return Coupon::where('code', $code)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function isCurrentlyActive(): bool
    {
        if (!$this->is_enabled) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        $code = $this->normalizedCouponCode();
        if ($code !== '') {
            $coupon = $this->linkedCoupon();
            if (!$coupon || !$coupon->is_active) {
                return false;
            }
            if ($coupon->expires_at && $coupon->expires_at->isPast()) {
                return false;
            }
            if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
                return false;
            }
        }

        return true;
    }

    public function isAvailableForUser(?User $user): bool
    {
        if (!$this->isCurrentlyActive()) {
            return false;
        }

        if (!$user) {
            return true;
        }

        $coupon = $this->linkedCoupon();
        if (!$coupon) {
            return true;
        }

        try {
            return !Payment::where('user_id', $user->id)
                ->where('coupon_id', $coupon->id)
                ->where('status', 'paid')
                ->exists();
        } catch (\Throwable $e) {
            return true;
        }
    }

    public function effectiveEndsAt(): ?Carbon
    {
        $offerEnd = $this->ends_at ? $this->ends_at->copy()->setTimezone('Asia/Tehran') : null;
        $coupon = $this->linkedCoupon();
        $couponEnd = ($coupon && $coupon->expires_at) ? $coupon->expires_at->copy()->setTimezone('Asia/Tehran') : null;

        if ($offerEnd && $couponEnd) {
            return $offerEnd->lessThan($couponEnd) ? $offerEnd : $couponEnd;
        }

        return $offerEnd ?? $couponEnd;
    }

    public function endsAtIso(): ?string
    {
        return $this->effectiveEndsAt()?->toIso8601String();
    }

    public function discountPercent(): int
    {
        if ($this->original_price && $this->target_price && $this->original_price > $this->target_price) {
            return (int) round((($this->original_price - $this->target_price) / $this->original_price) * 100);
        }

        $coupon = $this->linkedCoupon();
        if ($coupon && $coupon->type === 'percent') {
            return (int) $coupon->value;
        }

        return 0;
    }

    public function safeCtaUrl(): string
    {
        $url = trim((string) ($this->cta_url ?? ''));
        if ($url === '') {
            return '/admin/subscription';
        }
        if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
            return $url;
        }
        if (preg_match('#^https://(www\.)?talalive\.ir(/|$)#i', $url)) {
            return $url;
        }

        return '/admin/subscription';
    }

    public function publicCtaUrl(bool $isAuthenticated, bool $onPricingPage = false): string
    {
        $safe = $this->safeCtaUrl();
        $code = $this->normalizedCouponCode();

        if ($isAuthenticated) {
            return $safe;
        }

        if (str_starts_with($safe, '/admin/subscription') || str_starts_with($safe, '/admin/')) {
            if ($onPricingPage) {
                return route('admin.register');
            }
            return route('public.pricing');
        }

        return $code !== '' ? $safe : route('public.pricing');
    }

    public function campaignKey(): string
    {
        return 'tl_offer_v1_' . $this->id . '_' . ($this->updated_at?->timestamp ?? 0);
    }

    public function monthlyTargetPrice(int $months = 12): ?int
    {
        if (!$this->target_price || $months <= 0) {
            return null;
        }

        return (int) round($this->target_price / $months);
    }

    public static function faDigits(string|int|float $value): string
    {
        return str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'],
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'],
            (string) $value
        );
    }

    public function formattedOriginalPrice(): ?string
    {
        return $this->original_price ? static::faDigits(number_format($this->original_price)) : null;
    }

    public function formattedTargetPrice(): ?string
    {
        return $this->target_price ? static::faDigits(number_format($this->target_price)) : null;
    }
}
