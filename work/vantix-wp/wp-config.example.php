<?php
/**
 * Secret-free local WordPress configuration template for VANTIX Machinery.
 *
 * Copy this file to `wp-config.php` in the same folder (`work/vantix-wp/wp-config.php`),
 * then replace the placeholder keys/salts and credentials before starting WordPress.
 * Never commit `wp-config.php` or real credentials to Git.
 *
 * @package WordPress
 */

// ** Database settings (local SQLite setup by default) ** //
define( 'DB_NAME', 'vantix_local' );
define( 'DB_USER', 'replace_with_local_db_user' );
define( 'DB_PASSWORD', 'replace_with_local_db_password' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );

// SQLite Database Integration constants (used with wp-content/db.php)
define( 'DB_ENGINE', 'sqlite' );
define( 'DB_PATH', dirname( __DIR__ ) . '/vantix-wp-data/vantix.sqlite' );

// Local development URLs (update if serving on a different host or port)
define( 'WP_HOME', 'http://127.0.0.1:8765' );
define( 'WP_SITEURL', 'http://127.0.0.1:8765' );
define( 'WP_ENVIRONMENT_TYPE', 'local' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Replace these placeholders with unique values generated from:
 * https://api.wordpress.org/secret-key/1.1/salt/
 */
define( 'AUTH_KEY',         'put your unique phrase here' );
define( 'SECURE_AUTH_KEY',  'put your unique phrase here' );
define( 'LOGGED_IN_KEY',    'put your unique phrase here' );
define( 'NONCE_KEY',        'put your unique phrase here' );
define( 'AUTH_SALT',        'put your unique phrase here' );
define( 'SECURE_AUTH_SALT', 'put your unique phrase here' );
define( 'LOGGED_IN_SALT',   'put your unique phrase here' );
define( 'NONCE_SALT',       'put your unique phrase here' );
/**#@-*/

$table_prefix = 'wp_';

define( 'WP_DEBUG', false );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
