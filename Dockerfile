# One-service Railway staging image. Mount /var/www/html/storage/app at runtime.
FROM node:24-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci --ignore-scripts --no-audit --no-fund
COPY vite.config.js ./
COPY resources/ resources/
COPY public/ public/
RUN npm run build

FROM php:8.3-apache-bookworm
ENV APP_ENV=staging APP_DEBUG=false LOG_CHANNEL=stderr LOG_LEVEL=warning \
    DB_CONNECTION=sqlite DB_DATABASE=/var/www/html/storage/app/staging.sqlite \
    DB_TRANSACTION_MODE=IMMEDIATE DB_BUSY_TIMEOUT=5000 \
    SESSION_DRIVER=database SESSION_SECURE_COOKIE=true CACHE_STORE=file \
    QUEUE_CONNECTION=sync MAIL_MAILER=log PORT=8080
WORKDIR /var/www/html
RUN apt-get update && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite headers \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize=6M\npost_max_size=32M\nexpose_php=Off\n' > "$PHP_INI_DIR/conf.d/staging.ini"
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader
COPY . .
COPY --from=assets /app/public/build public/build
RUN mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app \
    && composer dump-autoload --no-dev --optimize --no-scripts \
    && chown -R www-data:www-data storage bootstrap/cache
COPY deploy/staging.conf /etc/apache2/sites-available/000-default.conf
EXPOSE 8080
CMD ["sh", "deploy/start-staging.sh"]
