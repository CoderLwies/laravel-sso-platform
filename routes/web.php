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
});
