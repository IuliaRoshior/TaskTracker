FROM php:8.3-apache

RUN apt-get update && apt-get install -y \
    libsqlite3-dev \
    libonig-dev \
    unzip \
    git \
    && docker-php-ext-install pdo_sqlite mbstring \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --optimize-autoloader

RUN mkdir -p data \
    && php init_db.php \
    && php migrate_db.php \
    && chown -R www-data:www-data data

RUN sed -i 's|/var/www/html|/var/www/html/public|g' \
    /etc/apache2/sites-available/000-default.conf

RUN a2enmod rewrite

RUN printf '%s\n' \
    '<Directory /var/www/html/public>' \
    '    RewriteEngine On' \
    '    RewriteRule ^api(/.*)?$ router.php [L,QSA]' \
    '</Directory>' \
    > /etc/apache2/conf-available/tasktracker.conf \
    && a2enconf tasktracker

EXPOSE 80

CMD ["apache2-foreground"]