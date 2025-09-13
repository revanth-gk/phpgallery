<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trust proxies for HTTPS URL generation
        $middleware->trustProxies(at: '*');
        
        // Add middleware to set correct asset URLs
        $middleware->web(\App\Http\Middleware\SetCorrectAssetUrls::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle Vite manifest exceptions gracefully
        $exceptions->render(function (\Illuminate\Foundation\ViteManifestNotFoundException $e) {
            // Log the error but don't crash the application
            if (config('app.env') === 'production') {
                Log::warning('Vite manifest not found, using fallback assets', ['error' => $e->getMessage()]);
                
                // Create a basic response that loads minimal CSS/JS
                return response()->view('errors.vite-fallback', [], 200);
            }
            return null; // Let Laravel handle it normally in non-production
        });
    })->create();
