<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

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
        //
    })->create();
