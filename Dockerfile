# Stage 1: Build asset frontend (Vite / Tailwind)
FROM node:20-alpine AS frontend
WORKDIR /app

COPY package.json package-lock.json* ./
RUN npm install

COPY . .
RUN npm run build

# Stage 2: Base PHP & Composer
FROM php:8.3-cli AS base

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Salin hasil build frontend (public/build) dari stage 1
COPY --from=frontend /app/public/build ./public/build

RUN git config --global --add safe.directory /var/www/html \
    && composer install --no-interaction --prefer-dist --optimize-autoloader

# Stage final aplikasi
FROM base AS app
EXPOSE 8000

# Healthcheck langsung di level image/container
HEALTHCHECK --interval=15s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -f http://localhost:8000/health || exit 1

CMD ["sh", "-c", "rm -f .env && php artisan config:clear && php artisan serve --host=0.0.0.0 --port=8000"]
