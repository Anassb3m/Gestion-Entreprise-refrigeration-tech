<?php

namespace App\Providers;

use App\Support\CurrentOrganization;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(CurrentOrganization::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Auth\Notifications\ResetPassword::createUrlUsing(
            fn ($user, $token) => rtrim(config('app.url'), '/').'/reset-password/'.$token.'?'.http_build_query(['email' => $user->getEmailForPasswordReset()])
        );
    }
}
