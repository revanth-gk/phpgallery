FROM php:8.2-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libzip-dev \
    zip \
    unzip \
    curl \
    gnupg \
    git \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libwebp-dev \
    libxpm-dev \
    && rm -rf /var/lib/apt/lists/*

# Install Node.js 20.x
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Configure and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-xpm \
    && docker-php-ext-install -j$(nproc) pdo pdo_pgsql zip bcmath pcntl gd exif

# Enable Apache rewrite module
RUN a2enmod rewrite

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Create required directories early
RUN mkdir -p storage/app/public \
             storage/framework/cache \
             storage/framework/sessions \
             storage/framework/views \
             storage/logs \
             bootstrap/cache \
             public/build \
             public/images \
             public/thumbnails

# Copy composer files and install PHP dependencies
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-cache

# Copy package files and install Node.js dependencies
COPY package.json package-lock.json ./
RUN npm ci --only=production=false

# Copy application code
COPY . .

# Set proper ownership for www-data
RUN chown -R www-data:www-data /var/www/html

# Build frontend assets
RUN npm run build

# Set final permissions
RUN chown -R www-data:www-data /var/www/html/storage \
                                /var/www/html/bootstrap/cache \
                                /var/www/html/public \
    && chmod -R 775 /var/www/html/storage \
                    /var/www/html/bootstrap/cache \
                    /var/www/html/public/build \
                    /var/www/html/public/images \
                    /var/www/html/public/thumbnails

# Configure Apache DocumentRoot
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Create startup script
RUN echo '#!/bin/bash' > /usr/local/bin/startup.sh && \
    echo 'set -e' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Ensure directories exist' >> /usr/local/bin/startup.sh && \
    echo 'mkdir -p /var/www/html/public/images /var/www/html/public/thumbnails /var/www/html/public/build /var/www/html/storage/logs' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Set permissions' >> /usr/local/bin/startup.sh && \
    echo 'chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/images /var/www/html/public/thumbnails /var/www/html/public/build' >> /usr/local/bin/startup.sh && \
    echo 'chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/public/images /var/www/html/public/thumbnails /var/www/html/public/build' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Clear Laravel caches' >> /usr/local/bin/startup.sh && \
    echo 'php artisan config:clear || true' >> /usr/local/bin/startup.sh && \
    echo 'php artisan cache:clear || true' >> /usr/local/bin/startup.sh && \
    echo 'php artisan view:clear || true' >> /usr/local/bin/startup.sh && \
    echo 'php artisan route:clear || true' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Create storage link if it does not exist' >> /usr/local/bin/startup.sh && \
    echo 'php artisan storage:link || true' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Run migrations' >> /usr/local/bin/startup.sh && \
    echo 'php artisan migrate --force || echo "Migration failed, continuing..."' >> /usr/local/bin/startup.sh && \
    echo '' >> /usr/local/bin/startup.sh && \
    echo '# Start Apache' >> /usr/local/bin/startup.sh && \
    echo 'exec apache2-foreground' >> /usr/local/bin/startup.sh

RUN chmod +x /usr/local/bin/startup.sh

EXPOSE 80

CMD ["/usr/local/bin/startup.sh"]
