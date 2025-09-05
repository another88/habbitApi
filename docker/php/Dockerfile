# syntax=docker/dockerfile:1

FROM php:8.3-fpm-bookworm

ARG UID=1000
ARG GID=1000

# System dependencies and PHP extensions needed for a typical Symfony + PostgreSQL stack
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libicu-dev \
        libpq-dev \
        libzip-dev \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
        libonig-dev \
        locales \
        bash \
        curl \
    && docker-php-ext-configure intl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" intl pdo pdo_pgsql zip gd opcache \
    && rm -rf /var/lib/apt/lists/*

# PHP configuration
COPY php.ini /usr/local/etc/php/conf.d/symfony.ini

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Create a non-root user matching host UID/GID to avoid permission issues when mounting volumes
RUN groupadd -g ${GID} app || true \
    && useradd -m -u ${UID} -g ${GID} app || true \
    && chown -R ${UID}:${GID} /var/www/html

USER ${UID}:${GID}
