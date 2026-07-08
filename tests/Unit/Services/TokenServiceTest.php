<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\TokenService;

class TokenServiceTest extends TestCase
{
    public function test_can_issue_jwt(): void
    {
        $tokenService = app(TokenService::class);
        $token = $tokenService->issueAccessToken([
            'sub' => '1',
            'name' => '测试用户',
            'roles' => ['admin'],
            'permissions' => ['read'],
        ]);

        $this->assertNotNull($token);
        $this->assertStringStartsWith('eyJ', $token);
    }

    public function test_validate_own_token(): void
    {
        $tokenService = app(TokenService::class);
        $token = $tokenService->issueAccessToken([
            'sub' => '42',
            'name' => '验证测试',
        ]);

        $claims = $tokenService->validateToken($token);
        $this->assertNotNull($claims);
    }

    public function test_rejects_invalid_jwt(): void
    {
        $tokenService = app(TokenService::class);
        $result = $tokenService->validateToken('invalid.jwt.token');
        $this->assertNull($result);
    }
}
