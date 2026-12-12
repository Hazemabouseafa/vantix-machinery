<?php
define( 'DB_NAME', 'vantix_local' );
define( 'DB_USER', 'local' );
define( 'DB_PASSWORD', 'local' );
define( 'DB_HOST', 'localhost' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
define( 'DB_ENGINE', 'sqlite' );
define( 'DB_PATH', 'C:/Users/w.i/Documents/Codex/2026-12-09/uhd/work/vantix-wp-data/vantix.sqlite' );
define( 'WP_HOME', 'http://127.0.0.1:8765' );
define( 'WP_SITEURL', 'http://127.0.0.1:8765' );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
define( 'AUTH_KEY', 'vantix-local-auth-key-82e6c1d9' );
define( 'SECURE_AUTH_KEY', 'vantix-local-secure-key-34cb84ef' );
define( 'LOGGED_IN_KEY', 'vantix-local-login-key-67a3c151' );
define( 'NONCE_KEY', 'vantix-local-nonce-key-2a79c8e3' );
define( 'AUTH_SALT', 'vantix-local-auth-salt-94e31c20' );
define( 'SECURE_AUTH_SALT', 'vantix-local-secure-salt-61ac8b54' );
define( 'LOGGED_IN_SALT', 'vantix-local-login-salt-73d512af' );
define( 'NONCE_SALT', 'vantix-local-nonce-salt-2d5f840b' );
$table_prefix = 'wp_';
if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', __DIR__ . '/' ); }
require_once ABSPATH . 'wp-settings.php';
