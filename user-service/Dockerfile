FROM php:8.2

WORKDIR /var/www

# install dependency OS + PHP extension
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    && docker-php-ext-install \
    pdo \
    pdo_mysql \
    zip \
    sockets

# Redis extension (WAJIB)
RUN pecl install redis \
    && docker-php-ext-enable redis

# install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# COPY PROJECT dulu (INI PENTING)
COPY . .

# baru install dependency
RUN composer install --no-interaction --prefer-dist

EXPOSE 8001

CMD php artisan serve --host=0.0.0.0 --port=8000