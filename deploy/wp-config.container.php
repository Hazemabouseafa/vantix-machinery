<?php
/**
 * Container-ready wp-config.php for Coolify & WordPress (SQLite default or MySQL via env vars).
 */
$vantix_data_dir = getenv( 'VANTIX_DATA_DIR' ) ?: ( __DIR__ . '/wp-content/database' );
if ( ! is_dir( $vantix_data_dir ) ) {
    @mkdir( $vantix_data_dir, 0775, true );
}

define( 'DB_ENGINE', getenv( 'DB_ENGINE' ) ?: 'sqlite' );
define( 'DB_DIR', rtrim( $vantix_data_dir, '/' ) . '/' );
define( 'DB_FILE', getenv( 'DB_FILE' ) ?: '.ht.sqlite' );

define( 'DB_NAME', getenv( 'DB_NAME' ) ?: 'vantix_machinery' );
define( 'DB_USER', getenv( 'DB_USER' ) ?: 'root' );
define( 'DB_PASSWORD', getenv( 'DB_PASSWORD' ) ?: '' );
define( 'DB_HOST', getenv( 'DB_HOST' ) ?: '127.0.0.1' );
define( 'DB_CHARSET', getenv( 'DB_CHARSET' ) ?: 'utf8mb4' );
define( 'DB_COLLATE', getenv( 'DB_COLLATE' ) ?: '' );

if ( ! defined( 'WP_DEFAULT_THEME' ) ) {
    define( 'WP_DEFAULT_THEME', 'vantix-machinery' );
}

// Handle Coolify Traefik / Caddy / Nginx / Cloudflare TLS termination
if (
    ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && false !== stripos( $_SERVER['HTTP_X_FORWARDED_PROTO'], 'https' ) ) ||
    ( isset( $_SERVER['HTTP_X_FORWARDED_SSL'] ) && 'on' === strtolower( (string) $_SERVER['HTTP_X_FORWARDED_SSL'] ) ) ||
    ( isset( $_SERVER['HTTP_CF_VISITOR'] ) && false !== stripos( $_SERVER['HTTP_CF_VISITOR'], 'https' ) )
) {
    $_SERVER['HTTPS'] = 'on';
}

// Never cache host-bound language URLs in Polylang across domains or container healthchecks
if ( ! defined( 'PLL_CACHE_HOME_URL' ) ) {
    define( 'PLL_CACHE_HOME_URL', false );
}

$env_home    = getenv( 'WP_HOME' );
$env_siteurl = getenv( 'WP_SITEURL' );
if ( $env_home ) {
    define( 'WP_HOME', rtrim( trim( explode( ',', $env_home )[0] ), '/' ) );
}
if ( $env_siteurl ) {
    define( 'WP_SITEURL', rtrim( trim( explode( ',', $env_siteurl )[0] ), '/' ) );
}
if ( PHP_SAPI !== 'cli' && ( ! defined( 'WP_HOME' ) || ! defined( 'WP_SITEURL' ) ) ) {
    $scheme   = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
    $raw_host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'localhost';
    $raw_host = trim( explode( ',', (string) $raw_host )[0] );
    $host     = preg_replace( '/[^A-Za-z0-9.\-:]/', '', $raw_host ) ?: 'localhost';

    // If an internal Docker healthcheck or local proxy hits 127.0.0.1/localhost on Coolify, prefer COOLIFY_URL
    $host_only = strtolower( (string) preg_replace( '/:\d+$/', '', $host ) );
    $coolify_url = getenv( 'COOLIFY_URL' ) ?: getenv( 'SERVICE_URL_WORDPRESS' ) ?: '';
    if ( in_array( $host_only, array( 'localhost', '127.0.0.1' ), true ) && $coolify_url ) {
        $first_coolify = rtrim( trim( explode( ',', $coolify_url )[0] ), '/' );
        $parsed_c      = parse_url( $first_coolify );
        if ( ! empty( $parsed_c['host'] ) ) {
            $scheme = $parsed_c['scheme'] ?? $scheme;
            $host   = $parsed_c['host'] . ( ! empty( $parsed_c['port'] ) ? ':' . $parsed_c['port'] : '' );
        }
    }

    $_SERVER['HTTP_HOST'] = $host;
    $origin = $scheme . '://' . $host;
    if ( ! defined( 'WP_HOME' ) ) {
        define( 'WP_HOME', $origin );
    }
    if ( ! defined( 'WP_SITEURL' ) ) {
        define( 'WP_SITEURL', $origin );
    }
}

define( 'WP_ENVIRONMENT_TYPE', getenv( 'WP_ENVIRONMENT_TYPE' ) ?: 'production' );

// Generate salts at runtime outside Git
$salts_file = $vantix_data_dir . '/.wp-salts.php';
if ( ! is_file( $salts_file ) ) {
    $keys = ['AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT'];
    $code = "<?php\n";
    foreach ( $keys as $k ) {
        $v = getenv( 'WP_' . $k ) ?: getenv( $k ) ?: bin2hex( random_bytes( 32 ) );
        $code .= "if ( ! defined( '{$k}' ) ) { define( '{$k}', " . var_export( $v, true ) . " ); }\n";
    }
    @file_put_contents( $salts_file, $code, LOCK_EX );
}
if ( is_file( $salts_file ) ) {
    require_once $salts_file;
}

$table_prefix = getenv( 'WP_TABLE_PREFIX' ) ?: 'wp_';
if ( ! defined( 'WP_DEBUG' ) ) {
    define( 'WP_DEBUG', filter_var( getenv( 'WP_DEBUG' ) ?: 'false', FILTER_VALIDATE_BOOLEAN ) );
}

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}
require_once ABSPATH . 'wp-settings.php';
