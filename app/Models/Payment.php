<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'invoice_no',
        'user_id',
        'plan_id',
        'plan_name',
        'plan_price',
        'plan_duration_days',
        'product_type',
        'api_tier',
        'coupon_id',
        'amount',
        'discount_amount',
        'gateway',
        'transaction_id',
        'reference_id',
        'card_pan',
        'receipt_path',
        'status',
        'paid_at',
        'last_inquiry_at',
        'expires_at_after',
        'ip_address',
        'description',
        'metadata',
    ];

    protected $casts = [
        'amount'             => 'integer',
        'discount_amount'    => 'integer',
        'plan_price'         => 'integer',
        'plan_duration_days' => 'integer',
        'paid_at'            => 'datetime',
        'last_inquiry_at'    => 'datetime',
        'expires_at_after'   => 'datetime',
        'metadata'           => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class, 'coupon_id');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isApiPayment(): bool
    {
        return ($this->product_type ?? 'board') === 'api' || ($this->plan?->isApiPlan() ?? false);
    }

    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount);
    }

    public function getFormattedDiscountAttribute(): string
    {
        return number_format($this->discount_amount);
    }

    public function getStatusLabelAttribute(): string
    {
        if ($this->status === 'pending') {
            return in_array($this->gateway, ['card_to_card', 'manual']) ? 'در انتظار تایید فیش' : 'در انتظار پرداخت';
        }

        return match($this->status) {
            'paid'     => 'پرداخت و فعال‌سازی موفق',
            'failed'   => 'رد شده / ناموفق',
            'canceled' => 'انصراف کاربر',
            default    => $this->status,
        };
    }

    public function getStatusNameAttribute(): string
    {
        return $this->status_label;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'paid'     => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-300 dark:border-emerald-800',
            'pending'  => 'bg-amber-100 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-300 dark:border-amber-800',
            'failed'   => 'bg-rose-100 text-rose-800 dark:bg-rose-950/40 dark:text-rose-300 border border-rose-300 dark:border-rose-800',
            'canceled' => 'bg-slate-100 text-slate-800 dark:bg-slate-800 dark:text-slate-300 border border-slate-300 dark:border-slate-700',
            default    => 'bg-slate-100 text-slate-800',
        };
    }

    public function getGatewayNameAttribute(): string
    {
        return match($this->gateway) {
            'card_to_card' => 'کارت به کارت (بانک ملی)',
            'zarinpal'     => 'زرین‌پال',
            'zibal'        => 'زیبال',
            'manual'       => 'واریز به کارت / دستی',
            default        => $this->gateway,
        };
    }

    public function getReceiptUrlAttribute(): ?string
    {
        if (!$this->receipt_path) {
            return null;
        }

        if (str_starts_with($this->receipt_path, 'http://') || str_starts_with($this->receipt_path, 'https://')) {
            return $this->receipt_path;
        }

        return route('admin.subscription.receipt', $this->id);
    }

    public function getReceiptIsPdfAttribute(): bool
    {
        return $this->receipt_path !== null && str_ends_with(strtolower($this->receipt_path), '.pdf');
    }

    public function getAuthorityAttribute(): ?string
    {
        return $this->transaction_id;
    }

    /**
     * تولید شماره فاکتور یکتای استاندارد
     */
    public static function generateInvoiceNo(): string
    {
        $prefix = 'TL';
        $datePart = date('ymd');
        $candidate = "{$prefix}-{$datePart}-" . strtoupper(bin2hex(random_bytes(4)));

        while (self::where('invoice_no', $candidate)->exists()) {
            $candidate = "{$prefix}-{$datePart}-" . strtoupper(bin2hex(random_bytes(4)));
        }

        return $candidate;
    }
}
