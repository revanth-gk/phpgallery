# Use the official PHP image with Apache
FROM php:8.2-apache

# Install system dependencies required for Laravel
RUN apt-get update && \
    apt-get install -y libpq-dev libzip-dev zip && \
    rm -rf /var/lib/apt/lists/*

# Install the PHP extensions needed for Laravel (PostgreSQL, Zip, etc.)
RUN docker-php-ext-install pdo pdo_pgsql zip bcmath

# Set working directory inside container
WORKDIR /var/www/html

# Copy application files
COPY . .

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install application dependencies without dev packages
RUN composer install --optimize-autoloader --no-dev --no-interaction

# Set permissions for storage and cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
RUN chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Enable Apache rewrite and set web root to Laravel public
RUN a2enmod rewrite
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Add a startup script to run migrations etc.
RUN echo '#!/bin/sh\n\
php artisan config:clear\n\
php artisan cache:clear\n\
php artisan session:table\n\
php artisan migrate --force\n\
apache2-foreground\n' > /usr/local/bin/startup.sh

RUN chmod +x /usr/local/bin/startup.sh

# Expose port 80
EXPOSE 80

# Use the startup script as the container entrypoint
CMD ["sh", "/usr/local/bin/startup.sh"]
