# Use the official PHP image with Apache
FROM php:8.2-apache

# Install system dependencies required for Laravel
RUN apt-get update && \
    apt-get install -y libpq-dev libzip-dev zip && \
    rm -rf /var/lib/apt/lists/*

# Install the PHP extensions needed for Laravel (PostgreSQL, Zip, etc.)
RUN docker-php-ext-install pdo pdo_pgsql zip bcmath

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy the application files from your repository into the container
COPY . .

# Install Composer (PHP package manager)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install application dependencies (no dev packages)
RUN composer install --optimize-autoloader --no-dev --no-interaction

# Set the correct permissions for Laravel's storage and cache folders
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Configure Apache to point to Laravel's public directory
RUN a2enmod rewrite
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# EXCLUDE clear config/cache/artisan commands from build.
# Instead, set Render's "Start Command" or Post Deploy Command to:
# php artisan config:clear && php artisan cache:clear

# Set default Apache port
EXPOSE 80
