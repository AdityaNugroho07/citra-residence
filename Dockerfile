
# Build frontend assets
FROM node:22 AS frontend

WORKDIR /app

COPY package.json ./
RUN npm install

COPY . .
RUN npm run build

# Laravel application
FROM dunglas/frankenphp:1-php8.3

RUN install-php-extensions \
    mbstring \
    gd \
    intl \
    zip \
    opcache \
    pdo_sqlite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction

COPY --from=frontend /app/public/build ./public/build

RUN mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

COPY Caddyfile /etc/caddy/Caddyfile

ENV APP_ENV=production
ENV APP_DEBUG=false

EXPOSE 10000
