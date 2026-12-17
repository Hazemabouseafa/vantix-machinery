FROM php:8.3-apache

RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        curl \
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

COPY . /var/www/html/

# Keep a pristine seed copy of database + uploads so mounted Coolify persistent volumes auto-hydrate on first boot
RUN mkdir -p /var/www/seed/database /var/www/seed/uploads /var/www/html/wp-content/database /var/www/html/wp-content/uploads \
    && if [ -f /var/www/html/wp-content/database/.ht.sqlite ]; then cp /var/www/html/wp-content/database/.ht.sqlite /var/www/seed/database/.ht.sqlite; fi \
    && cp -a /var/www/html/wp-content/uploads/. /var/www/seed/uploads/ \
    && cp /var/www/html/deploy/wp-config.container.php /var/www/html/wp-config.php \
    && chmod +x /var/www/html/deploy/wp-entrypoint.sh \
    && chown -R www-data:www-data /var/www/html /var/www/seed

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD curl -fsS -o /dev/null "http://127.0.0.1:${PORT:-80}/healthz.php" || exit 1

ENTRYPOINT ["/var/www/html/deploy/wp-entrypoint.sh"]
