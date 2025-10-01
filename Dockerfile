# Use official PHP-FPM image
FROM php:8.2-fpm

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    git curl libpng-dev libjpeg-dev libfreetype6-dev zip unzip \
    libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# -----------------------------------------
# Copy only composer files first (layer caching)
COPY composer.json composer.lock ./

# Install PHP dependencies as www-data
RUN chown -R www-data:www-data /var/www
USER www-data
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# Switch back to root to copy the rest of the app
USER root

# Copy rest of the application
COPY . .

# Give permissions again after copy
RUN chown -R www-data:www-data /var/www

# Switch back to non-root
USER www-data

# Run autoload dump (lightweight) after code is copied
RUN composer dump-autoload -o

# Expose PHP-FPM port
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]