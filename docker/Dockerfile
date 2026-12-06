FROM php:8.2-fpm
RUN docker-php-ext-install pdo_mysql
COPY --from=composer/composer:2-bin /composer /usr/bin/composer
WORKDIR /var/www