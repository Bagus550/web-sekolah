# --- [HAPUS STAGE INI jika tidak pakai Vite/Tailwind/JS build] ---
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
ENV NODE_OPTIONS=--max-old-space-size=1024
RUN npm run build

# --- [WAJIB untuk PHP/Composer] ---
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader \
    --no-scripts \
    --ignore-platform-reqs

# --- [RUNTIME: Ubah versi PHP sesuai composer.json (8.2 / 8.3 / 8.4)] ---
FROM php:8.4-fpm-alpine
RUN apk add --no-cache nginx supervisor bash curl \
    libpng-dev libjpeg-turbo-dev freetype-dev libzip-dev icu-dev oniguruma-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql mbstring intl zip gd bcmath opcache

WORKDIR /var/www/html
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN php artisan vendor:publish --tag=livewire:assets --force \
    && php artisan filament:assets || true


# --- [HAPUS BARIS INI jika tidak memakai Stage frontend di atas] ---
COPY --from=frontend /app/public/build ./public/build

COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/supervisord.conf /etc/supervisord.conf
COPY docker/start.sh /usr/local/bin/start.sh

RUN sed -i 's/\r$//' /usr/local/bin/start.sh \
    && chmod +x /usr/local/bin/start.sh \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Port container yang dipakai di Dokploy
EXPOSE 80
CMD ["/usr/local/bin/start.sh"]
