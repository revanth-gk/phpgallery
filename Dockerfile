# Use the official PHP 8.2 Apache image
FROM php:8.2-apache

# Install system dependencies, Node.js for Vite, and PHP extensions
RUN apt-get update && \
    apt-get install -y libpq-dev libzip-dev zip curl gnupg unzip git && \
    curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && \
    apt-get install -y nodejs && \
    rm -rf /var/lib/apt/lists/*

# Install required PHP extensions including pcntl for Symfony error handling
RUN docker-php-ext-install pdo pdo_pgsql zip bcmath pcntl

# Enable Apache rewrite module
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy application files (including all Laravel + Vite files)
COPY . .

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install PHP dependencies (no dev packages)
RUN composer install --optimize-autoloader --no-dev --no-interaction

# Install Node.js dependencies and build frontend assets with Vite
RUN npm ci --omit=dev || npm install --omit=dev
RUN npm run build

# Fix permissions for storage and cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Configure Apache to serve Laravel's public directory
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Create startup script to handle Laravel cache clearing, migrations, and start Apache
RUN echo '#!/bin/sh\n\
php artisan config:clear\n\
php artisan cache:clear\n\
php artisan session:table || true\n\
php artisan migrate --force\n\
apache2-foreground\n' > /usr/local/bin/startup.sh

RUN chmod +x /usr/local/bin/startup.sh

# Expose Apache port
EXPOSE 80

# Use startup script as container entrypoint
CMD ["sh", "/usr/local/bin/startup.sh"]
