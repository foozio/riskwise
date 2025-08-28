FROM php:8.2-fpm as composer

# Install system dependencies for composer
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /app

# Copy composer files
COPY composer.json ./

# Configure composer to handle missing lock file
ENV COMPOSER_MEMORY_LIMIT=-1

# Install dependencies with optimized settings
RUN composer update \
    --ignore-platform-reqs \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --prefer-dist \
    --no-progress \
    --optimize-autoloader \
    --classmap-authoritative

# Main stage
FROM php:8.3-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libicu-dev \
    libzip-dev \
    zip \
    unzip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd intl zip

# Set working directory
WORKDIR /var/www

# Copy existing application directory contents first
COPY . /var/www

# Copy composer files and vendor directory from composer stage
COPY --from=composer /app/composer.json /app/composer.lock ./
COPY --from=composer /app/vendor ./vendor

# Copy .env.example as .env since .env is excluded by .dockerignore
COPY .env.example /var/www/.env

# Set APP_KEY in .env file and fix malformed VITE variables
RUN sed -i 's/APP_KEY=/APP_KEY=base64:dGhpcyBpcyBhIDMyIGJ5dGUga2V5IGZvciBsYXJhdmVs/' /var/www/.env && \
    sed -i 's/VITE_PUSHER_APP_KEY=base64:dGhpcyBpcyBhIDMyIGJ5dGUga2V5IGZvciBsYXJhdmVs"${PUSHER_APP_KEY}"/VITE_PUSHER_APP_KEY="${PUSHER_APP_KEY}"/' /var/www/.env

# Run post-install scripts
RUN composer dump-autoload \
    --optimize \
    --classmap-authoritative \
    --no-scripts

# Backup public directory for shared volume initialization
RUN cp -r /var/www/public /var/www/public-backup

# Copy entrypoint script
COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Set permissions
RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www

EXPOSE 8000

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]