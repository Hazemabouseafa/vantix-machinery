#!/bin/sh
set -eu

WP_ROOT="/var/www/html"
DATA_DIR="${VANTIX_DATA_DIR:-/var/www/vantix-wp-data}"
DEPLOY_DIR="/var/www/deploy"

mkdir -p "${DATA_DIR}" "${WP_ROOT}/wp-content/uploads"

if [ ! -f "${DATA_DIR}/.htaccess" ]; then
  printf "DENY FROM ALL\n" > "${DATA_DIR}/.htaccess"
fi

if [ ! -f "${DATA_DIR}/index.php" ]; then
  printf "<?php // Silence is golden.\n" > "${DATA_DIR}/index.php"
fi

if [ ! -f "${WP_ROOT}/wp-config.php" ]; then
  cp "${DEPLOY_DIR}/wp-config.container.php" "${WP_ROOT}/wp-config.php"
  chmod 0640 "${WP_ROOT}/wp-config.php"
fi

chown -R www-data:www-data "${DATA_DIR}" "${WP_ROOT}/wp-content/uploads" "${WP_ROOT}/wp-config.php"

su -s /bin/sh www-data -c "VANTIX_WP_ROOT='${WP_ROOT}' VANTIX_DATA_DIR='${DATA_DIR}' php '${DEPLOY_DIR}/bootstrap-wp.php'"

APP_PORT="${PORT:-80}"
sed -ri "s/^Listen [0-9]+/Listen ${APP_PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${APP_PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
