# Asset URL Fix for Render Deployment

## Environment Variables to Set on Render

To completely fix the CORS issue, set these environment variables in your Render dashboard:

### Required Variables:
- `APP_URL` = `https://phpgallery.onrender.com`
- `ASSET_URL` = `https://phpgallery.onrender.com`
- `APP_ENV` = `production`
- `VITE_APP_NAME` = `${APP_NAME}`

### Optional (if not already set):
- `APP_NAME` = `CloneFest Gallery`
- `APP_DEBUG` = `false`

## How to Update on Render:

1. Go to https://dashboard.render.com/
2. Select your web service (phpgallery)
3. Go to "Environment" tab
4. Update/Add the variables above
5. Save changes (will trigger auto-deploy)

## What the Code Changes Do:

1. **AppServiceProvider**: Automatically detects current domain and forces all URLs to use it
2. **Custom Middleware**: Ensures asset URLs are set correctly on every request
3. **Helper Functions**: Provides secure asset URL generation
4. **Vite Configuration**: Optimized for production builds
5. **Middleware Registration**: Automatically applies fixes to all web requests

The code changes provide a fallback solution that should work even if environment variables aren't updated, but setting the environment variables is the most reliable fix.