<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiKey extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'key_prefix',
        'key_hash',
        'allowed_ips',
        'allowed_domains',
        'is_active',
        'last_used_at',
        'revoked_at',
        'total_requests',
    ];

    protected $hidden = [
        'key_hash',
    ];

    protected function casts(): array
    {
        return [
            'is_active'      => 'boolean',
            'last_used_at'   => 'datetime',
            'revoked_at'     => 'datetime',
            'total_requests' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dailyUsages(): HasMany
    {
        return $this->hasMany(ApiUsageDaily::class, 'api_key_id');
    }

    public function scopeActive($query)
    {
        return $query->whereNull('revoked_at')->where('is_active', true);
    }

    public function isUsable(): bool
    {
        return $this->is_active && $this->revoked_at === null;
    }

    public function getAllowedIpListAttribute(): array
    {
        return self::parseList($this->allowed_ips);
    }

    public function getAllowedDomainListAttribute(): array
    {
        return self::parseList($this->allowed_domains);
    }

    public static function parseList(?string $raw): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        $parts = preg_split('/[\s,;]+/', trim($raw)) ?: [];
        $clean = [];
        foreach ($parts as $part) {
            $item = trim($part);
            if ($item !== '' && !in_array($item, $clean, true)) {
                $clean[] = $item;
            }
        }

        return $clean;
    }
}
