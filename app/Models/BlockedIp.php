<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

#[Fillable([
    'ip_address',
    'ip_subnet',
    'reason',
    'blocked_hits',
    'is_active',
    'expires_at',
])]
class BlockedIp extends Model
{
    public const CACHE_KEY = 'ad_shield.active_ips';

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Return cached list of active blocked IP addresses.
     *
     * @return list<string>
     */
    public static function cachedActiveIps(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            try {
                if (! Schema::hasTable('blocked_ips')) {
                    return [];
                }

                return self::query()
                    ->where('is_active', true)
                    ->where(function ($query) {
                        $query->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    })
                    ->pluck('ip_address')
                    ->all();
            } catch (\Throwable) {
                return [];
            }
        });
    }

    public static function isBlocked(string $ip): bool
    {
        return in_array($ip, self::cachedActiveIps(), true);
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
