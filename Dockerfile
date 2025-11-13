FROM php:8.3-fpm

# Install dependency sistem
RUN apt-get update && apt-get install -y \
    zip unzip git curl libpng-dev libonig-dev libxml2-dev libzip-dev && \
    docker-php-ext-install pdo pdo_mysql && \
    pecl install redis && docker-php-ext-enable redis

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy semua file ke container
COPY . .

# Install dependency Laravel
RUN composer install

EXPOSE 8000

CMD php artisan serve --host=0.0.0.0 --port=8000
