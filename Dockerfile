FROM php:8.4-apache

WORKDIR /var/www/html

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libpq-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zlib1g-dev \
    curl \
    && docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath zip \
    && printf 'upload_max_filesize=12M\npost_max_size=14M\n' > /usr/local/etc/php/conf.d/uploads.ini \
    && a2enmod rewrite headers expires \
    && rm -rf /var/www/html/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY . /var/www/html

RUN composer install --no-interaction --no-plugins --no-scripts --prefer-dist --no-progress \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && a2enmod rewrite \
    && sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf \
    && sed -ri -e 's!/var/www/html!/var/www/html/public!g' /etc/apache2/apache2.conf

EXPOSE 80

CMD ["bash", "-lc", "test -n \"$APP_KEY\" || { echo 'APP_KEY is required' >&2; exit 1; }; php artisan migrate --force --no-interaction && { [ -L public/storage ] || php artisan storage:link; } && apache2-foreground"]