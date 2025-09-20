FROM php:7.4-fpm AS base
RUN apt-get update && apt-get install -y git curl libxml2-dev libonig-dev libpng-dev zip unzip libzip-dev
RUN apt-get clean && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip
RUN apt-get update -y
RUN apt-get install git default-mysql-client -y
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
WORKDIR /var/www/html
COPY composer.json ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --ignore-platform-req=ext-oci8 --no-scripts --no-autoloader
COPY . .
RUN composer dump-autoload --optimize && composer run-script post-install-cmd || true
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 777 /var/www/html/

FROM base AS php-fpm
EXPOSE 9000
CMD ["php-fpm"]