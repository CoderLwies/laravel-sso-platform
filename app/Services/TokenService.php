<?php

namespace App\Services;

use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Signer\Rsa\Sha256;
use Lcobucci\JWT\Token\Plain;
use Illuminate\Support\Str;

class TokenService
{
    private Configuration $config;

    public function __construct()
    {
        $privateKeyPath = storage_path('oauth-private.key');
        $publicKeyPath = storage_path('oauth-public.key');

        if (!file_exists($privateKeyPath) || !file_exists($publicKeyPath)) {
            throw new \RuntimeException('OAuth 密钥文件不存在。请运行 php artisan passport:keys');
        }

        $this->config = Configuration::forAsymmetricSigner(
            new Sha256(),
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
            if (!in_array($key, $reserved)) {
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

            $now = new \DateTimeImmutable();
            if ($token->isExpired($now)) {
                return null;
            }

            $allClaims = $token->claims()->all();
            $jti = $token->claims()->get('jti', null);
            $sub = $token->claims()->get('sub', null);

            $blacklist = app(\App\Services\TokenBlacklistService::class);
            if ($blacklist->isRevoked($jti, $sub ? (int) $sub : null)) {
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
}
