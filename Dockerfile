FROM php:8.3-apache

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libzip-dev \
        libicu-dev \
        libsqlite3-dev \
        libonig-dev \
        libxml2-dev; \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp; \
    docker-php-ext-install -j"$(nproc)" gd mysqli pdo_mysql zip intl opcache exif; \
    if ! php -m | grep -qi '^pdo_sqlite$'; then \
        docker-php-ext-install -j"$(nproc)" pdo_sqlite sqlite3; \
    fi; \
    a2enmod rewrite headers expires; \
    rm -rf /var/lib/apt/lists/*

COPY deploy/apache-vantix.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY work/vantix-wp/ /var/www/html/
COPY work/vantix-wp-data/ /var/www/vantix-wp-data/
COPY deploy/ /var/www/deploy/

RUN cp /var/www/deploy/wp-config.container.php /var/www/html/wp-config.php \
    && mkdir -p /var/www/vantix-wp-data /var/www/html/wp-content/uploads \
    && chown -R www-data:www-data /var/www/html /var/www/vantix-wp-data \
    && chmod +x /var/www/deploy/wp-entrypoint.sh

EXPOSE 80

ENTRYPOINT ["/var/www/deploy/wp-entrypoint.sh"]
