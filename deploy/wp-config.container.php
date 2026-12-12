<?php
/**
 * Secret-free container runtime wp-config.php for VANTIX Machinery.
 *
 * Generates unique cryptographic salts at runtime (stored in vantix-wp-data/.wp-salts.php,
 * never committed to Git), supports SQLite by default or external MySQL/MariaDB via env vars,
 * handles reverse-proxy HTTPS headers (Coolify Traefik/Caddy), and auto-initializes the local
 * SQLite WordPress database on first boot.
 */

$vantix_data_dir = getenv( 'VANTIX_DATA_DIR' ) ?: ( dirname( __DIR__ ) . '/vantix-wp-data' );
if ( ! is_dir( $vantix_data_dir ) ) {
	@mkdir( $vantix_data_dir, 0775, true );
}

$vantix_deploy_dir = is_dir( dirname( __DIR__ ) . '/deploy' )
	? dirname( __DIR__ ) . '/deploy'
	: dirname( __DIR__, 2 ) . '/deploy';

// Database configuration: SQLite by default, or MySQL/MariaDB if DB_ENGINE=mysql.
define( 'DB_ENGINE', getenv( 'DB_ENGINE' ) ?: 'sqlite' );
define( 'DB_PATH', getenv( 'DB_PATH' ) ?: ( $vantix_data_dir . '/vantix.sqlite' ) );
define( 'DB_NAME', getenv( 'DB_NAME' ) ?: 'vantix_local' );
define( 'DB_USER', getenv( 'DB_USER' ) ?: 'vantix' );
define( 'DB_PASSWORD', getenv( 'DB_PASSWORD' ) ?: '' );
define( 'DB_HOST', getenv( 'DB_HOST' ) ?: 'localhost' );
define( 'DB_CHARSET', getenv( 'DB_CHARSET' ) ?: 'utf8mb4' );
define( 'DB_COLLATE', getenv( 'DB_COLLATE' ) ?: '' );

// Ensure VANTIX Machinery is the default theme on fresh installs.
if ( ! defined( 'WP_DEFAULT_THEME' ) ) {
	define( 'WP_DEFAULT_THEME', 'vantix-machinery' );
}

// Respect reverse-proxy TLS termination (Coolify Traefik/Caddy).
if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && false !== stripos( $_SERVER['HTTP_X_FORWARDED_PROTO'], 'https' ) ) {
	$_SERVER['HTTPS'] = 'on';
}

$vantix_env_home    = getenv( 'WP_HOME' );
$vantix_env_siteurl = getenv( 'WP_SITEURL' );
if ( $vantix_env_home ) {
	define( 'WP_HOME', rtrim( $vantix_env_home, '/' ) );
}
if ( $vantix_env_siteurl ) {
	define( 'WP_SITEURL', rtrim( $vantix_env_siteurl, '/' ) );
} elseif ( PHP_SAPI !== 'cli' && ( ! defined( 'WP_HOME' ) || ! defined( 'WP_SITEURL' ) ) ) {
	$vantix_scheme   = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
	$vantix_raw_host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? 'localhost';
	$vantix_raw_host = trim( explode( ',', (string) $vantix_raw_host )[0] );
	$vantix_host     = preg_replace( '/[^A-Za-z0-9.\-:]/', '', $vantix_raw_host );
	if ( '' === $vantix_host ) {
		$vantix_host = 'localhost';
	}
	if ( ! empty( $_SERVER['HTTP_X_FORWARDED_HOST'] ) ) {
		$_SERVER['HTTP_HOST'] = $vantix_host;
	}
	$vantix_origin = $vantix_scheme . '://' . $vantix_host;
	if ( ! defined( 'WP_HOME' ) ) {
		define( 'WP_HOME', $vantix_origin );
	}
	if ( ! defined( 'WP_SITEURL' ) ) {
		define( 'WP_SITEURL', $vantix_origin );
	}
}

define( 'WP_ENVIRONMENT_TYPE', getenv( 'WP_ENVIRONMENT_TYPE' ) ?: 'production' );

// Runtime-generated salts persisted outside Git in vantix-wp-data/.wp-salts.php.
$vantix_salts_file = $vantix_data_dir . '/.wp-salts.php';
if ( ! is_file( $vantix_salts_file ) ) {
	$vantix_salt_names = array(
		'AUTH_KEY',
		'SECURE_AUTH_KEY',
		'LOGGED_IN_KEY',
		'NONCE_KEY',
		'AUTH_SALT',
		'SECURE_AUTH_SALT',
		'LOGGED_IN_SALT',
		'NONCE_SALT',
	);
	$vantix_salts_code = "<?php\n";
	foreach ( $vantix_salt_names as $vantix_key ) {
		$vantix_env_val = getenv( 'WP_' . $vantix_key ) ?: getenv( $vantix_key );
		$vantix_val     = $vantix_env_val ?: bin2hex( random_bytes( 32 ) );
		$vantix_salts_code .= "if ( ! defined( '" . $vantix_key . "' ) ) { define( '" . $vantix_key . "', " . var_export( $vantix_val, true ) . " ); }\n";
	}
	$vantix_tmp_salts = $vantix_salts_file . '.' . getmypid() . '.tmp';
	if ( false !== @file_put_contents( $vantix_tmp_salts, $vantix_salts_code, LOCK_EX ) ) {
		@chmod( $vantix_tmp_salts, 0640 );
		@rename( $vantix_tmp_salts, $vantix_salts_file );
	}
}
if ( is_file( $vantix_salts_file ) ) {
	require_once $vantix_salts_file;
} else {
	foreach ( array( 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ) as $vantix_key ) {
		if ( ! defined( $vantix_key ) ) {
			define( $vantix_key, getenv( 'WP_' . $vantix_key ) ?: bin2hex( random_bytes( 32 ) ) );
		}
	}
}

$table_prefix = getenv( 'WP_TABLE_PREFIX' ) ?: 'wp_';

if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', filter_var( getenv( 'WP_DEBUG' ) ?: 'false', FILTER_VALIDATE_BOOLEAN ) );
}

// Auto-bootstrap SQLite database once if not yet initialized (e.g. Nixpacks first HTTP request).
if (
	'sqlite' === DB_ENGINE
	&& ! defined( 'WP_INSTALLING' )
	&& ! defined( 'VANTIX_BOOTSTRAPPING' )
	&& is_file( $vantix_deploy_dir . '/bootstrap-wp.php' )
	&& class_exists( 'PDO' )
) {
	$vantix_has_options = function ( $db_path, $prefix ) {
		if ( ! is_file( $db_path ) || 0 === filesize( $db_path ) ) {
			return false;
		}
		try {
			$pdo = new PDO( 'sqlite:' . $db_path );
			$tbl = $pdo->query( "SELECT name FROM sqlite_master WHERE type='table' AND name=" . $pdo->quote( $prefix . 'options' ) );
			$ok  = ( $tbl && false !== $tbl->fetchColumn() );
			$pdo = null;
			return $ok;
		} catch ( Throwable $e ) {
			return false;
		}
	};

	$vantix_env_pass  = getenv( 'WP_ADMIN_PASSWORD' );
	$vantix_sync_file = $vantix_data_dir . '/.wp-admin-sync';
	$vantix_sync_hash = ( false !== $vantix_env_pass && '' !== $vantix_env_pass )
		? hash( 'sha256', ( getenv( 'WP_ADMIN_USER' ) ?: 'vantix_admin' ) . '|' . ( getenv( 'WP_ADMIN_EMAIL' ) ?: 'admin@vantixmachinery.local' ) . '|' . $vantix_env_pass )
		: '';
	$vantix_needs_sync = ( '' !== $vantix_sync_hash ) && ( ! is_file( $vantix_sync_file ) || trim( (string) @file_get_contents( $vantix_sync_file ) ) !== $vantix_sync_hash );

	if ( ! $vantix_has_options( DB_PATH, $table_prefix ) || $vantix_needs_sync ) {
		$vantix_lock = @fopen( $vantix_data_dir . '/.bootstrap.lock', 'c+' );
		if ( $vantix_lock ) {
			@flock( $vantix_lock, LOCK_EX );
			$vantix_still_needs_sync = ( '' !== $vantix_sync_hash ) && ( ! is_file( $vantix_sync_file ) || trim( (string) @file_get_contents( $vantix_sync_file ) ) !== $vantix_sync_hash );
			if ( ! $vantix_has_options( DB_PATH, $table_prefix ) || $vantix_still_needs_sync ) {
				$php_bin_name   = ( PHP_OS_FAMILY === 'Windows' ) ? 'php.exe' : 'php';
				$candidates     = array(
					dirname( PHP_BINARY ) . DIRECTORY_SEPARATOR . $php_bin_name,
					PHP_BINDIR . DIRECTORY_SEPARATOR . $php_bin_name,
				);
				$vantix_php_cli = '';
				foreach ( $candidates as $cand ) {
					if ( is_file( $cand ) ) {
						$vantix_php_cli = $cand;
						break;
					}
				}
				if ( '' === $vantix_php_cli ) {
					$probe_cmd      = ( PHP_OS_FAMILY === 'Windows' ) ? 'where php 2>NUL' : 'command -v php 2>/dev/null';
					$probe_out      = trim( (string) @shell_exec( $probe_cmd ) );
					$vantix_php_cli = trim( strtok( $probe_out, "\r\n" ) ?: '' );
				}
				if ( '' !== $vantix_php_cli ) {
					@set_time_limit( 120 );
					$vantix_cmd = escapeshellarg( $vantix_php_cli )
						. ' ' . escapeshellarg( $vantix_deploy_dir . DIRECTORY_SEPARATOR . 'bootstrap-wp.php' )
						. ' ' . escapeshellarg( __DIR__ )
						. ' ' . escapeshellarg( $vantix_data_dir );
					$vantix_rc  = 1;
					@exec( $vantix_cmd, $vantix_unused, $vantix_rc );
					if ( 0 === $vantix_rc && '' !== $vantix_sync_hash ) {
						@file_put_contents( $vantix_sync_file, $vantix_sync_hash, LOCK_EX );
					}
				}
			}
			@flock( $vantix_lock, LOCK_UN );
			@fclose( $vantix_lock );
		}
	}
}

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';
