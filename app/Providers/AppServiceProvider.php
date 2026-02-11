<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Facades\URL;   
use Illuminate\Support\Facades\Config;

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
        $nonce = Str::random(32);
        View::share('cspNonce', $nonce);
        app()->singleton('csp-nonce', fn() => $nonce);

        Vite::useCspNonce($nonce);

        // if($this->app->environment('production') || $this->app->environment('local')) {
        //     URL::forceScheme('https');
        // }

        if (Config::get('app.env') === 'production') {
            URL::forceRootUrl(Config::get('app.url'));
        }
    }
}
