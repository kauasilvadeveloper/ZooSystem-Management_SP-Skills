# Parte da imagem oficial PHP 8.4 FPM compatível com Laravel 13.
# Instala extensões PostgreSQL, Redis, PCov, OPcache e Composer para máxima performance no Docker.
# Configura usuário não-root, safe.directory do Git e permissões dos volumes internos.

FROM php:8.4-fpm

ARG user=laravel
ARG uid=1000

RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    libpq-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_pgsql pgsql pdo_mysql mbstring exif pcntl bcmath gd zip intl opcache \
    && pecl install redis pcov \
    && docker-php-ext-enable redis pcov \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.memory_consumption=256'; \
    echo 'opcache.interned_strings_buffer=16'; \
    echo 'opcache.max_accelerated_files=20000'; \
    echo 'opcache.validate_timestamps=1'; \
    echo 'opcache.revalidate_freq=1'; \
} > /usr/local/etc/php/conf.d/opcache-dev.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN useradd -G www-data,root -u $uid -d /home/$user $user \
    && mkdir -p /home/$user/.composer /var/www/vendor /var/www/node_modules \
    && chown -R $user:$user /home/$user /var/www

WORKDIR /var/www

USER $user

RUN git config --global --add safe.directory /var/www
