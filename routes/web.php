<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
});

// OIDC Discovery 端点
Route::get('/.well-known/openid-configuration', function () {
    $url = config('app.url');
    return response()->json([
        'issuer' => $url,
        'authorization_endpoint' => $url . '/oauth/authorize',
        'token_endpoint' => $url . '/oauth/token',
        'userinfo_endpoint' => $url . '/oauth/userinfo',
        'introspection_endpoint' => $url . '/oauth/introspect',
        'jwks_uri' => $url . '/.well-known/jwks.json',
        'response_types_supported' => ['code'],
        'grant_types_supported' => ['authorization_code'],
        'subject_types_supported' => ['public'],
        'id_token_signing_alg_values_supported' => ['RS256'],
        'token_endpoint_auth_methods_supported' => ['client_secret_post'],
        'claims_supported' => ['sub', 'name', 'email'],
    ]);
})->name('oidc.discovery');

// OIDC 端点
Route::prefix('oauth')->group(function () {
    Route::get('/authorize', [App\Http\Controllers\Api\V1\AuthorizeController::class, 'authorize'])
        ->middleware('auth')
        ->name('oauth.authorize');

    Route::post('/token', [App\Http\Controllers\Api\V1\TokenController::class, 'issue'])
        ->name('oauth.token');

    Route::get('/userinfo', [App\Http\Controllers\Api\V1\UserInfoController::class, 'show'])
        ->middleware('auth:api')
        ->name('oauth.userinfo');

    Route::post('/introspect', [App\Http\Controllers\Api\V1\TokenController::class, 'introspect'])
        ->name('oauth.introspect');

    Route::post('/revoke', [App\Http\Controllers\Api\V1\TokenController::class, 'revoke'])
        ->name('oauth.revoke');
});
