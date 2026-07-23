# Test/dev image: PHP 8.3 CLI + the real goaccess binary + Composer.
# Runs the package's Pest suite (including the managed-mode integration test
# that shells out to a real `goaccess`) without any host install.
FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        goaccess \
        git \
        unzip \
        libzip-dev \
    && docker-php-ext-install zip \
    && goaccess --version | head -1 \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_CACHE_DIR=/composer-cache

WORKDIR /app

# Source is bind-mounted at runtime (see docker-compose.yml), so install deps
# then run the suite on each invocation. Cache lives in a named volume.
CMD ["sh", "-lc", "composer install --no-interaction --prefer-dist && vendor/bin/pest"]
