<?php

use App\Http\Controllers\Api\V1\AuthorizeController;
use App\Http\Controllers\Api\V1\TokenController;
use App\Http\Controllers\Api\V1\UserInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::get('/', function () {
    return view('welcome');
});

// OIDC Discovery 端点
Route::get('/.well-known/openid-configuration', function () {
    $url = config('app.url');

    return response()->json([
        'issuer' => $url,
        'authorization_endpoint' => $url.'/oauth/authorize',
        'token_endpoint' => $url.'/oauth/token',
        'userinfo_endpoint' => $url.'/oauth/userinfo',
        'introspection_endpoint' => $url.'/oauth/introspect',
        'jwks_uri' => $url.'/.well-known/jwks.json',
        'response_types_supported' => ['code'],
        'grant_types_supported' => ['authorization_code', 'refresh_token'],
        'subject_types_supported' => ['public'],
        'id_token_signing_alg_values_supported' => ['RS256'],
        'token_endpoint_auth_methods_supported' => ['client_secret_post'],
        'claims_supported' => ['sub', 'name', 'email'],
    ]);
})->name('oidc.discovery');

// JWKS 端点
Route::get('/.well-known/jwks.json', function () {
    $publicKey = file_get_contents(storage_path('oauth-public.key'));
    $keyResource = openssl_pkey_get_public($publicKey);
    $keyDetails = openssl_pkey_get_details($keyResource);

    $n = rtrim(str_replace(['+', '/'], ['-', '_'], base64_encode($keyDetails['rsa']['n'])), '=');
    $e = rtrim(str_replace(['+', '/'], ['-', '_'], base64_encode($keyDetails['rsa']['e'])), '=');

    return response()->json([
        'keys' => [
            [
                'kty' => 'RSA',
                'alg' => 'RS256',
                'use' => 'sig',
                'kid' => 'sso-main-key',
                'n' => $n,
                'e' => $e,
            ],
        ],
    ]);
})->name('oidc.jwks');

// OIDC 端点
Route::prefix('oauth')->group(function () {
    Route::get('/authorize', [AuthorizeController::class, 'authorize'])
        ->middleware('auth')
        ->name('oauth.authorize');

    Route::post('/authorize', [AuthorizeController::class, 'approve'])
        ->middleware('auth')
        ->name('oauth.approve');

    Route::post('/token', [TokenController::class, 'issue'])
        ->name('oauth.token');

    Route::get('/userinfo', [UserInfoController::class, 'show'])
        ->middleware('auth:api')
        ->name('oauth.userinfo');

    Route::post('/introspect', [TokenController::class, 'introspect'])
        ->name('oauth.introspect');

    Route::post('/revoke', [TokenController::class, 'revoke'])
        ->name('oauth.revoke');
});
