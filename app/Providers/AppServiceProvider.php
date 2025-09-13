<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Blade;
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
            
            // Get the current domain from the request
            $currentHost = $_SERVER['HTTP_HOST'] ?? null;
            
            if ($currentHost) {
                $currentDomain = 'https://' . $currentHost;
                
                // Force Laravel to use the current domain for all URL generation
                URL::forceRootUrl($currentDomain);
                
                // Override configuration at runtime
                Config::set('app.url', $currentDomain);
                Config::set('app.asset_url', $currentDomain);
                
                // Ensure Vite uses correct asset URLs
                if (!app()->environment('local')) {
                    $this->app->bind('vite', function () use ($currentDomain) {
                        return new \Illuminate\Foundation\Vite([
                            'build_directory' => 'build',
                            'hot_file' => public_path('hot'),
                            'asset_url' => $currentDomain,
                        ]);
                    });
                }
            }
        }
        
        // Register custom Blade directive for safe asset URLs
        Blade::directive('secureAsset', function ($expression) {
            return "<?php echo secure_asset($expression); ?>";
        });
        
        // Handle missing Vite manifest gracefully
        $this->app->singleton(\Illuminate\Foundation\Vite::class, function ($app) {
            $vite = new \Illuminate\Foundation\Vite();
            
            // Check if manifest exists, if not, create a basic fallback
            $manifestPath = public_path('build/.vite/manifest.json');
            $legacyManifestPath = public_path('build/manifest.json');
            
            if (!file_exists($manifestPath) && !file_exists($legacyManifestPath) && config('app.env') === 'production') {
                // Create basic manifest structure if missing
                if (!is_dir(dirname($manifestPath))) {
                    mkdir(dirname($manifestPath), 0755, true);
                }
                file_put_contents($manifestPath, json_encode([
                    'resources/css/app.css' => [
                        'file' => 'assets/app.css',
                        'src' => 'resources/css/app.css',
                        'isEntry' => true
                    ],
                    'resources/js/app.js' => [
                        'file' => 'assets/app.js',
                        'src' => 'resources/js/app.js',
                        'isEntry' => true
                    ]
                ], JSON_PRETTY_PRINT));
            }
            
            return $vite;
        });
    }
}
