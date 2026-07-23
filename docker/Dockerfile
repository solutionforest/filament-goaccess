# Test/dev image: PHP 8.3 CLI + the real goaccess binary + Composer.
# Lets managed-mode tests run against a real goaccess without host installs.
FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        goaccess \
        git \
        unzip \
        libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /app

# Warm the dependency cache; source is bind-mounted at runtime.
COPY composer.json ./
RUN composer install --no-interaction --no-scripts --prefer-dist || true

CMD ["vendor/bin/pest"]
