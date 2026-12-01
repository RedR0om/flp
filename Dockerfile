FROM php:8.4-cli-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpq-dev \
        libzip-dev \
        libicu-dev \
    && docker-php-ext-install pdo_pgsql zip intl bcmath opcache \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY --from=node:24-bookworm /usr/local/bin/node /usr/local/bin/node
COPY --from=node:24-bookworm /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -sf /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -sf /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx \
    && npm install -g npm@11.6.2

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

COPY package.json package-lock.json ./
RUN npm ci

COPY . .

ARG APP_KEY
ARG APP_NAME="FLP Monitoring"
ENV APP_KEY=${APP_KEY} \
    APP_NAME=${APP_NAME} \
    APP_ENV=production \
    COMPOSER_ALLOW_SUPERUSER=1

RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && if [ -z "$APP_KEY" ]; then export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"; fi \
    && printf 'APP_NAME="%s"\nAPP_ENV=production\nAPP_KEY=%s\nDB_CONNECTION=sqlite\nDB_DATABASE=:memory:\n' "$APP_NAME" "$APP_KEY" > .env \
    && php artisan package:discover --ansi \
    && php artisan wayfinder:generate --with-form --skip-database --no-interaction \
    && npm run build \
    && rm -rf node_modules .env \
    && chmod +x docker/start.sh \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 10000

CMD ["/var/www/html/docker/start.sh"]
