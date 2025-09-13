<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"utf-8\">
    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1\">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <style>
        body { font-family: ui-sans-serif, system-ui, sans-serif; margin: 0; padding: 2rem; background: #f3f4f6; }
        .container { max-width: 1200px; margin: 0 auto; }
        .alert { background: #fef3cd; border: 1px solid #ffeaa7; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1rem; }
        .btn { background: #3b82f6; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 0.375rem; }
    </style>
</head>
<body>
    <div class=\"container\">
        <div class=\"alert\">
            <strong>Asset Loading Issue:</strong> The application is running in fallback mode. Please rebuild the frontend assets.
        </div>
        <h1>{{ config('app.name', 'Laravel') }}</h1>
        <p>The application is running but frontend assets need to be rebuilt.</p>
        <a href=\"{{ route('gallery.index') }}\" class=\"btn\">Continue to Gallery</a>
    </div>
</body>
</html>