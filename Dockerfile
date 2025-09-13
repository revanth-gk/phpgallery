FROM php:8.2-apache

# Install OS dependencies, Node.js, and PHP extensions
RUN apt-get update && \
    apt-get install -y libpq-dev libzip-dev zip curl gnupg git \
                       libfreetype6-dev libjpeg62-turbo-dev libpng-dev \
                       libwebp-dev libxpm-dev && \
    curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && \
    apt-get install -y nodejs && \
    rm -rf /var/lib/apt/lists/*

# Configure and install GD extension with support for JPEG, PNG, WebP, XPM, and FreeType
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-xpm
RUN docker-php-ext-install pdo pdo_pgsql zip bcmath pcntl gd exif

RUN a2enmod rewrite

WORKDIR /var/www/html

# Copy composer files first for better caching
COPY composer.json composer.lock ./

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install PHP dependencies without dev packages
RUN composer install --optimize-autoloader --no-dev --no-interaction

# Copy package files for Node.js dependencies
COPY package.json package-lock.json ./

# Install Node.js dependencies
RUN npm ci --production=false

# Copy app code (after dependencies to leverage Docker layer caching)
COPY . .

# Build Vite assets for production
RUN npm run build

# Ensure build directory exists and has correct permissions
RUN mkdir -p /var/www/html/public/build && \
    chown -R www-data:www-data /var/www/html/public/build

# Create directories for AI-generated images and thumbnails
RUN mkdir -p /var/www/html/public/images /var/www/html/public/thumbnails

# Fix permissions for writes
RUN chown -R www-data:www-data /var/www/html/storage \
                                /var/www/html/bootstrap/cache \
                                /var/www/html/public/images \
                                /var/www/html/public/thumbnails \
                                /var/www/html/public/build

RUN chmod -R 775 /var/www/html/storage \
                 /var/www/html/bootstrap/cache \
                 /var/www/html/public/images \
                 /var/www/html/public/thumbnails \
                 /var/www/html/public/build

# Configure Apache for Laravel public directory
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Startup script: clear config/cache, run session migration, migrate db, start Apache
RUN echo '#!/bin/sh\n\
mkdir -p /var/www/html/public/images /var/www/html/public/thumbnails /var/www/html/public/build /var/www/html/public/build/.vite /var/www/html/public/build/assets\n\
chown -R www-data:www-data /var/www/html/public/images /var/www/html/public/thumbnails /var/www/html/public/build\n\
chmod -R 775 /var/www/html/public/images /var/www/html/public/thumbnails /var/www/html/public/build\n\
php artisan config:clear\n\
php artisan cache:clear\n\
php artisan view:clear\n\
php artisan route:clear\n\
php artisan storage:link || true\n\
php artisan session:table || true\n\
php artisan migrate --force\n\
apache2-foreground\n' > /usr/local/bin/startup.sh

RUN chmod +x /usr/local/bin/startup.sh

EXPOSE 80

CMD ["sh", "/usr/local/bin/startup.sh"]
