FROM php:8.1-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        bash \
        git \
        libonig-dev \
        libzip-dev \
        unzip \
    && docker-php-ext-install mbstring zip \
    && rm -rf /var/lib/apt/lists/*

RUN mkdir -p /tmp/composer/cache \
    && chmod -R 0777 /tmp/composer

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /app
