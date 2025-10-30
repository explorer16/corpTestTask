FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git curl zip unzip libonig-dev libzip-dev \
    && docker-php-ext-install  mbstring zip sockets \
    && chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN chown -R www-data:www-data /var/www
