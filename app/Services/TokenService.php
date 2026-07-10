<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Rsa\Sha256;
use Lcobucci\JWT\Token\Plain;

class TokenService
{
    private Configuration $config;

    public function __construct()
    {
        $privateKeyPath = storage_path('oauth-private.key');
        $publicKeyPath = storage_path('oauth-public.key');

        if (! file_exists($privateKeyPath) || ! file_exists($publicKeyPath)) {
            throw new \RuntimeException('OAuth 密钥文件不存在。请运行 php artisan passport:keys');
        }

        $this->config = Configuration::forAsymmetricSigner(
            new Sha256,
            InMemory::file($privateKeyPath),
            InMemory::file($publicKeyPath)
        );
    }

    public function issueAccessToken(array $claims): string
    {
        $tokenBuilder = $this->config->builder();

        $tokenBuilder->issuedBy(config('app.url'))
            ->identifiedBy(Str::uuid()->toString())
            ->issuedAt(now()->toDateTimeImmutable())
            ->canOnlyBeUsedAfter(now()->toDateTimeImmutable())
            ->expiresAt(now()->addHour()->toDateTimeImmutable());

        $reserved = ['iss', 'sub', 'aud', 'exp', 'nbf', 'iat', 'jti'];
        foreach ($claims as $key => $value) {
            if (! in_array($key, $reserved)) {
                $tokenBuilder->withClaim($key, $value);
            }
        }

        $token = $tokenBuilder->getToken($this->config->signer(), $this->config->signingKey());

        return $token->toString();
    }

    public function validateToken(string $jwt): ?array
    {
        try {
            $token = $this->config->parser()->parse($jwt);
            assert($token instanceof Plain);

            $now = new \DateTimeImmutable;
            if ($token->isExpired($now)) {
                return null;
            }

            $allClaims = $token->claims()->all();
            $jti = $token->claims()->get('jti', null);
            $sub = $token->claims()->get('sub', null);
            $iat = $token->claims()->get('iat', null);

            $blacklist = app(TokenBlacklistService::class);
            if ($blacklist->isRevoked($jti, $sub ? (int) $sub : null, $iat ? $iat->getTimestamp() : null)) {
                return null;
            }

            // Merge standard claims with custom claims for complete picture
            $standardClaims = [
                'iss' => $token->claims()->get('iss', null),
                'sub' => $token->claims()->get('sub', null),
                'aud' => $token->claims()->get('aud', null),
                'exp' => $token->claims()->get('exp', null),
                'nbf' => $token->claims()->get('nbf', null),
                'iat' => $token->claims()->get('iat', null),
                'jti' => $token->claims()->get('jti', null),
            ];

            return array_merge($standardClaims, $allClaims);
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getJtiFromToken(string $jwt): ?string
    {
        try {
            $token = $this->config->parser()->parse($jwt);
            assert($token instanceof Plain);

            return $token->claims()->get('jti');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getPublicKey(): string
    {
        return file_get_contents(storage_path('oauth-public.key'));
    }

    // === Refresh Token 管理 ===

    public function storeRefreshToken(string $token, int $userId, string $clientId, array $scopes): void
    {
        Cache::put("refresh_token:{$token}", [
            'user_id' => $userId,
            'client_id' => $clientId,
            'scopes' => $scopes,
        ], now()->addDays(7));
    }

    public function validateRefreshToken(string $token): ?array
    {
        return Cache::get("refresh_token:{$token}");
    }

    public function revokeRefreshToken(string $token): void
    {
        Cache::forget("refresh_token:{$token}");
    }
}
