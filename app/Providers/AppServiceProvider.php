<?php

namespace App\Providers;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Auth\DossierUserProvider;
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
        //
        Schema::defaultStringLength(191);
        //variable public

        //CONFIG MDP OUBLIER
        Auth::provider('dossier', function ($app, array $config) {
    return new DossierUserProvider(
        $app['hash'],
        $config['model']
    );
});
ResetPassword::createUrlUsing(function ($notifiable, $token) {
    return route('client.password.reset', [
        'token' => $token,
        'email' => $notifiable->Mail,
    ]);
});
    }
}
