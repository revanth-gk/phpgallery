<?php

if (!function_exists('secure_asset')) {
    /**
     * Generate an asset path for the application, ensuring it uses the correct domain.
     *
     * @param  string  $path
     * @param  bool|null  $secure
     * @return string
     */
    function secure_asset($path, $secure = null)
    {
        // Force HTTPS in production
        if (config('app.env') === 'production') {
            $secure = true;
        }
        
        // Get the current host from request
        $host = request()->getHost();
        $scheme = $secure ? 'https' : (request()->getScheme() ?? 'http');
        
        // Build the full URL with correct domain
        $baseUrl = $scheme . '://' . $host;
        
        return $baseUrl . '/' . ltrim($path, '/');
    }
}

if (!function_exists('correct_asset')) {
    /**
     * Generate a corrected asset URL that uses the current domain.
     *
     * @param  string  $path
     * @return string
     */
    function correct_asset($path)
    {
        // Check if we're in production and need to fix domain issues
        if (config('app.env') === 'production' && request()) {
            $currentDomain = request()->getScheme() . '://' . request()->getHost();
            return $currentDomain . '/' . ltrim($path, '/');
        }
        
        return asset($path);
    }
}