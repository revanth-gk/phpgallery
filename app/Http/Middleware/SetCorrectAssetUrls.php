<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Config;

class SetCorrectAssetUrls
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Only apply in production
        if (config('app.env') === 'production') {
            $host = $request->getHost();
            $scheme = $request->getScheme();
            $currentDomain = $scheme . '://' . $host;
            
            // Set correct URLs for asset generation
            URL::forceRootUrl($currentDomain);
            URL::forceScheme($scheme);
            
            // Override config values
            Config::set('app.url', $currentDomain);
            Config::set('app.asset_url', $currentDomain);
        }
        
        return $next($request);
    }
}