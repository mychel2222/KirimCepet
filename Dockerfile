FROM php:8.3-cli AS base

# Install dependencies sistem, curl (untuk healthcheck), dan ekstensi MySQL
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libpng-dev \
    && docker-php-ext-install pdo pdo_mysql zip gd \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin seluruh kode proyek
COPY . .

# Hindari peringatan dubious ownership Git & install dependencies Laravel
RUN git config --global --add safe.directory /var/www/html \
    && composer install --no-interaction --optimize-autoloader \
    && chmod -R 775 storage bootstrap/cache

# Stage khusus untuk menjalankan automated test (PHPUnit)
FROM base AS test
ENV APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=
CMD ["vendor/bin/phpunit"]

# Stage final aplikasi
FROM base AS app
EXPOSE 8000

# Healthcheck langsung di level image/container
HEALTHCHECK --interval=15s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -f http://localhost:8000/health || exit 1

CMD sh -c "[ -f .env ] || cp .env.example .env && php artisan key:generate --force && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"
