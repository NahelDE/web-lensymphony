<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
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
    use Laravel\Fortify\Fortify;

    public function boot(): void
    {
        // Indique à Fortify d'utiliser ta vue pour le login
        Fortify::loginView(function () {
            return view('auth.login');
        });

        // Indique à Fortify d'utiliser ta vue pour l'inscription
        Fortify::registerView(function () {
            return view('auth.register');
        });

        // Active la création de compte par défaut
        Fortify::createUsersUsing(CreateNewUser::class);
    }
}
