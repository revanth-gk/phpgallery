FROM php:8.2-apache

# Install only essential dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev libzip-dev zip unzip git \
    && docker-php-ext-install zip pdo pdo_pgsql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer and install PHP deps only
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --ignore-platform-reqs --no-scripts

# Copy all files
COPY . .

# Set permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && mkdir -p public/images public/thumbnails storage/logs \
    && chmod -R 775 storage public/images public/thumbnails

# Configure Apache
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Simple startup
RUN echo '#!/bin/bash\nphp artisan migrate --force || true\nexec apache2-foreground' > /start.sh && chmod +x /start.sh

EXPOSE 80
CMD ["/start.sh"]
