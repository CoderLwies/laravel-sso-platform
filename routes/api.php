<?php

use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Laravel\Passport\Http\Controllers\AuthorizationController;
use Laravel\Passport\Http\Controllers\ClientController;

Route::post('/oauth/token', [AccessTokenController::class, 'issueToken'])
    ->middleware(['throttle:60,1'])
    ->name('passport.token');

Route::get('/oauth/authorize', [AuthorizationController::class, 'authorize'])
    ->middleware(['auth', 'throttle:60,1'])
    ->name('passport.authorizations.authorize');
