<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SSO 平台配置
    |--------------------------------------------------------------------------
    */

    // Token 过期时间（分钟）
    'token_ttl' => env('SSO_TOKEN_TTL', 60),

    // Refresh Token 过期时间（分钟）
    'refresh_token_ttl' => env('SSO_REFRESH_TOKEN_TTL', 1440),

    // JWT 签发者
    'issuer' => env('APP_URL', 'http://localhost:8000'),
];
