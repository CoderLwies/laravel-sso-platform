<?php

namespace App\Providers;

use Laravel\Passport\Passport;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Passport::loadKeysFrom(storage_path());
        Passport::tokensExpireIn(now()->addHours(config('passport.token_expire_in')));
        Passport::refreshTokensExpireIn(now()->addHours(config('passport.refresh_token_expire_in')));
        Passport::personalAccessTokensExpireIn(now()->addHours(config('passport.personal_access_token_expire_in')));
    }
}
