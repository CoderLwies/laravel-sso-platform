<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class TokenBlacklistService
{
    private const CACHE_PREFIX = 'token_blacklist:';

    public function revoke(string $jti, int $expiresAt): void
    {
        $ttl = max($expiresAt - now()->timestamp, 60);
        Cache::put(self::CACHE_PREFIX . $jti, true, $ttl);
    }

    public function revokeAllForUser(int $userId): void
    {
        $key = self::CACHE_PREFIX . 'user:' . $userId;
        Cache::put($key, now()->timestamp, now()->addHours(24));
    }

    public function isRevoked(?string $jti, ?int $userId = null): bool
    {
        if (Cache::has(self::CACHE_PREFIX . $jti)) {
            return true;
        }

        if ($userId) {
            $userRevokeTime = Cache::get(self::CACHE_PREFIX . 'user:' . $userId);
            return $userRevokeTime !== null;
        }

        return false;
    }

    public function getUserRevokeTime(int $userId): ?int
    {
        return Cache::get(self::CACHE_PREFIX . 'user:' . $userId);
    }
}
