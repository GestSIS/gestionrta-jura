<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        Password::defaults(fn () => Password::min(12));

        ResetPassword::createUrlUsing(function (User $user, string $token) {
            return config('app.frontend_url', '') . '/#/reset-mdp?' . http_build_query([
                'token' => $token,
                'email' => $user->email,
            ]);
        });
    }
}
