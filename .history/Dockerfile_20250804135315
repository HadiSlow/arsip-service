FROM php:8.2-fpm-alpine

WORKDIR /var/www/html

#install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    zip \
    unzip \
    mysql-dev 

#install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd xml

#install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

#copy application files
COPY . .

#install application dependencies
RUN composer install --no-interaction --no-plugins --no-scripts

# Set permissions for the application
RUN chown -R www-data:www-data /var/www/html

# Expose port 9000 for PHP-FPM-
EXPOSE 9000

# Start PHP-FPM server
CMD ["php-fpm"]
