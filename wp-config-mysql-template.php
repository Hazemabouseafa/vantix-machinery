<?php
/**
 * VANTIX MACHINERY - Production MySQL wp-config Template
 * Rename this file to wp-config.php after importing vantix-database.sql into MySQL
 * and removing wp-content/db.php (only needed for local SQLite).
 */
define( 'DB_NAME',     'YOUR_MYSQL_DATABASE_NAME' );
define( 'DB_USER',     'YOUR_MYSQL_USERNAME' );
define( 'DB_PASSWORD', 'YOUR_MYSQL_PASSWORD' );
define( 'DB_HOST',     'localhost' );
define( 'DB_CHARSET',  'utf8mb4' );
define( 'DB_COLLATE',  '' );

// Unique salts — feel free to regenerate at https://api.wordpress.org/secret-key/1.1/salt/
define( 'AUTH_KEY',         'vantix-prod-auth-key-change-me-1' );
define( 'SECURE_AUTH_KEY',  'vantix-prod-secure-key-change-me-2' );
define( 'LOGGED_IN_KEY',    'vantix-prod-logged-key-change-me-3' );
define( 'NONCE_KEY',        'vantix-prod-nonce-key-change-me-4' );
define( 'AUTH_SALT',        'vantix-prod-auth-salt-change-me-5' );
define( 'SECURE_AUTH_SALT', 'vantix-prod-secure-salt-change-me-6' );
define( 'LOGGED_IN_SALT',   'vantix-prod-logged-salt-change-me-7' );
define( 'NONCE_SALT',       'vantix-prod-nonce-salt-change-me-8' );

$table_prefix = 'wp_';
define( 'WP_DEBUG', false );

if ( isset( $_SERVER['HTTP_HOST'] ) ) {
    $scheme = ( ! empty( $_SERVER['HTTPS'] ) && $_SERVER['HTTPS'] !== 'off' ) ? 'https' : 'http';
    define( 'WP_HOME', $scheme . '://' . $_SERVER['HTTP_HOST'] );
    define( 'WP_SITEURL', $scheme . '://' . $_SERVER['HTTP_HOST'] );
}

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
