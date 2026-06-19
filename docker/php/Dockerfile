# ===========================
# Stage 1 - Composer Builder
# ===========================
FROM composer:2 AS builder

# Changed to match standard conventions, but crucially matches Stage 2's COPY
WORKDIR /var/www/html

COPY . .

RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction

# ===========================
# Stage 2 - Production Image
# ===========================
FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    supervisor \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg

RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    bcmath \
    exif \
    gd \
    intl \
    zip \
    opcache

# Set up the production working directory BEFORE copying files
WORKDIR /var/www/html

# Redundant since Stage 1 already built everything, but kept if you need runtime composer:
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# FIXED: Copies from Stage 1's correct directory (/var/www/html) into Stage 2's WORKDIR
COPY --from=builder --chown=www-data:www-data /var/www/html ./

COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Permissions optimized to use the preferred Laravel production setup
RUN chmod -R 775 storage bootstrap/cache

EXPOSE 9000

CMD ["/usr/bin/supervisord", "-n"]