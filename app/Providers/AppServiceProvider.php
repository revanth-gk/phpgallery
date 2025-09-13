<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use App\Services\ImageService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ImageService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS URLs in production environment
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
            
            // Force root URL to match the current domain
            if (!empty($_SERVER['HTTP_HOST'])) {
                $currentDomain = 'https://' . $_SERVER['HTTP_HOST'];
                URL::forceRootUrl($currentDomain);
                
                // Also update the asset URL configuration dynamically
                config(['app.url' => $currentDomain]);
                config(['app.asset_url' => $currentDomain]);
            }
        }
    }
}
