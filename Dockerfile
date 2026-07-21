# Stage 1: Build Frontend Assets with Node
FROM node:20-alpine AS node-builder
WORKDIR /app
COPY package*.json ./
RUN npm ci || npm install
COPY . .
RUN npm run build

# Stage 2: PHP Apache Production Environment
FROM php:8.3-apache

# Install System Dependencies & PHP Extensions
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libpq-dev \
    libzip-dev \
    sqlite3 \
    libsqlite3-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql pdo_sqlite mbstring exif pcntl bcmath gd zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy project files
COPY . /var/www/html

# Copy compiled frontend assets from node-builder
COPY --from=node-builder /app/public/build /var/www/html/public/build

# Configure Apache VirtualHost
COPY apache-laravel.conf /etc/apache2/sites-available/000-default.conf

# Configure Composer timeouts & options to prevent HTTP 504 timeouts
ENV COMPOSER_HTTP_TIMEOUT=600
ENV COMPOSER_MEMORY_LIMIT=-1

# Install Composer Dependencies for Production
RUN composer config -g process-timeout 600 && \
    composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

# Fix permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Make entrypoint script executable
RUN chmod +x /var/www/html/docker-entrypoint.sh

ENV PORT=80
EXPOSE 80

ENTRYPOINT ["/var/www/html/docker-entrypoint.sh"]
