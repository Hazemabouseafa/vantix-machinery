#!/bin/sh
set -eu

WP_ROOT="/var/www/html"
DB_DIR="${VANTIX_DATA_DIR:-${WP_ROOT}/wp-content/database}"
UPLOADS_DIR="${WP_ROOT}/wp-content/uploads"
SEED_DIR="/var/www/seed"

mkdir -p "${DB_DIR}" "${UPLOADS_DIR}"

if [ ! -f "${DB_DIR}/.htaccess" ]; then
    printf "Deny from all\n" > "${DB_DIR}/.htaccess"
fi

# Hydrate persistent uploads volume if empty or missing seed files
if [ -d "${SEED_DIR}/uploads" ] && [ ! -d "${UPLOADS_DIR}/vantix-assets" ]; then
    cp -a "${SEED_DIR}/uploads/." "${UPLOADS_DIR}/"
fi

# Database mode: SQLite (zero-config default) or external MySQL/MariaDB via DB_ENGINE=mysql
ENGINE="${DB_ENGINE:-sqlite}"
if [ "${ENGINE}" = "mysql" ]; then
    if [ -f "${WP_ROOT}/wp-content/db.php" ]; then
        rm -f "${WP_ROOT}/wp-content/db.php"
    fi
else
    if [ ! -f "${DB_DIR}/.ht.sqlite" ] && [ -f "${SEED_DIR}/database/.ht.sqlite" ]; then
        cp "${SEED_DIR}/database/.ht.sqlite" "${DB_DIR}/.ht.sqlite"
    fi
fi

# Ensure container wp-config is active
cp "${WP_ROOT}/deploy/wp-config.container.php" "${WP_ROOT}/wp-config.php"
chmod 0640 "${WP_ROOT}/wp-config.php"

chown -R www-data:www-data "${DB_DIR}" "${UPLOADS_DIR}" "${WP_ROOT}/wp-config.php"

# Bind Apache to Coolify's dynamic PORT (defaults to 80)
APP_PORT="${PORT:-80}"
sed -ri "s/^Listen [0-9]+/Listen ${APP_PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${APP_PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
