FROM php:8.2-apache

RUN apt-get update && apt-get install -y libpq-dev libzip-dev unzip \
    && docker-php-ext-install pdo_pgsql zip \
    && a2enmod rewrite

RUN printf "upload_max_filesize=200M\npost_max_size=210M\nmemory_limit=512M\nmax_execution_time=300\n" > /usr/local/etc/php/conf.d/sparklab.ini

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf
RUN sed -ri 's!Listen 80!Listen ${PORT}!' /etc/apache2/ports.conf \
    && sed -ri 's!:80>!:${PORT}>!' /etc/apache2/sites-available/000-default.conf
ENV PORT=10000

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction
RUN chown -R www-data:www-data storage bootstrap/cache

CMD php artisan migrate --force && apache2-foreground