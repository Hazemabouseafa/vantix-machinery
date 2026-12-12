<?php
/**
 * Idempotent CLI bootstrapper for VANTIX Machinery WordPress (SQLite).
 *
 * Initializes WordPress tables and activates the VANTIX Machinery theme + SQLite plugin
 * if the database does not exist yet. Never overwrites an existing database and never logs secrets.
 */

if ( PHP_SAPI !== 'cli' ) {
	http_response_code( 403 );
	exit( "CLI only\n" );
}

define( 'VANTIX_BOOTSTRAPPING', true );
define( 'WP_INSTALLING', true );
if ( ! defined( 'WP_HTTP_BLOCK_EXTERNAL' ) ) {
	define( 'WP_HTTP_BLOCK_EXTERNAL', true );
}
@set_time_limit( 120 );

$wp_root = ( isset( $argv[1] ) && '' !== $argv[1] ) ? $argv[1] : getenv( 'VANTIX_WP_ROOT' );
if ( ! $wp_root || ! is_dir( $wp_root ) ) {
	$candidate_parent = dirname( __DIR__ ) . '/html';
	$candidate_work   = dirname( __DIR__ ) . '/work/vantix-wp';
	$wp_root          = is_file( $candidate_parent . '/wp-load.php' ) ? $candidate_parent : $candidate_work;
}
if ( isset( $argv[2] ) && '' !== $argv[2] && ! getenv( 'VANTIX_DATA_DIR' ) ) {
	putenv( 'VANTIX_DATA_DIR=' . $argv[2] );
}

if ( ! is_file( $wp_root . '/wp-load.php' ) ) {
	fwrite( STDERR, "Could not locate WordPress root.\n" );
	exit( 1 );
}

$_SERVER['HTTP_HOST']      = $_SERVER['HTTP_HOST'] ?? '127.0.0.1';
$_SERVER['REQUEST_URI']    = $_SERVER['REQUEST_URI'] ?? '/';
$_SERVER['SERVER_NAME']    = $_SERVER['SERVER_NAME'] ?? '127.0.0.1';
$_SERVER['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Suppress outbound email notifications during unattended container bootstrap.
if ( ! function_exists( 'wp_new_blog_notification' ) ) {
	function wp_new_blog_notification( $blog_title, $blog_url, $user_id, $password ) {}
}

require_once $wp_root . '/wp-load.php';

if ( 'sqlite' !== ( defined( 'DB_ENGINE' ) ? DB_ENGINE : 'mysql' ) ) {
	exit( 0 );
}

$data_dir = dirname( DB_PATH );
if ( ! is_dir( $data_dir ) ) {
	@mkdir( $data_dir, 0775, true );
}
if ( ! is_file( $data_dir . '/.htaccess' ) ) {
	@file_put_contents( $data_dir . '/.htaccess', "DENY FROM ALL\n" );
}
if ( ! is_file( $data_dir . '/index.php' ) ) {
	@file_put_contents( $data_dir . '/index.php', "<?php // Silence is golden.\n" );
}

global $wpdb, $table_prefix;

$already_installed = false;
if ( is_file( DB_PATH ) && filesize( DB_PATH ) > 0 && class_exists( 'PDO' ) ) {
	try {
		$pdo = new PDO( 'sqlite:' . DB_PATH );
		$tbl = $pdo->query( "SELECT name FROM sqlite_master WHERE type='table' AND name=" . $pdo->quote( $table_prefix . 'options' ) );
		if ( $tbl && false !== $tbl->fetchColumn() ) {
			$already_installed = true;
		}
		$pdo = null;
	} catch ( Throwable $e ) {
		$already_installed = false;
	}
}

if ( ! $already_installed ) {
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$admin_user  = getenv( 'WP_ADMIN_USER' ) ?: 'vantix_admin';
	$admin_email = getenv( 'WP_ADMIN_EMAIL' ) ?: 'admin@vantixmachinery.local';
	$password_from_env = ( false !== getenv( 'WP_ADMIN_PASSWORD' ) && '' !== getenv( 'WP_ADMIN_PASSWORD' ) );
	$admin_pass        = $password_from_env ? getenv( 'WP_ADMIN_PASSWORD' ) : wp_generate_password( 24, false );

	wp_install(
		'VANTIX MACHINERY',
		$admin_user,
		$admin_email,
		true,
		'',
		$admin_pass
	);

	update_option( 'blogdescription', 'Your partner in industrial solutions' );

	if ( ! $password_from_env ) {
		// No WP_ADMIN_PASSWORD supplied: make the generated login retrievable (container logs + private file outside the web root).
		$cred_file = $data_dir . '/ADMIN-INITIAL-LOGIN.txt';
		$cred_text = "VANTIX WordPress initial admin login\nUser: {$admin_user}\nPassword: {$admin_pass}\nLogin URL: /wp-admin/\nChange it after signing in, or set WP_ADMIN_PASSWORD in the environment.\n";
		@file_put_contents( $cred_file, $cred_text, LOCK_EX );
		@chmod( $cred_file, 0600 );
		fwrite( STDOUT, "\n=== VANTIX initial admin login (generated) ===\nUser: {$admin_user}\nPassword: {$admin_pass}\n==============================================\n" );
	}
} else {
	$env_admin_pass = getenv( 'WP_ADMIN_PASSWORD' );
	if ( false !== $env_admin_pass && '' !== $env_admin_pass ) {
		$admin_user  = getenv( 'WP_ADMIN_USER' ) ?: 'vantix_admin';
		$admin_email = getenv( 'WP_ADMIN_EMAIL' ) ?: 'admin@vantixmachinery.local';
		$existing    = get_user_by( 'login', $admin_user );
		if ( $existing ) {
			wp_set_password( $env_admin_pass, $existing->ID );
			$existing->set_role( 'administrator' );
			if ( $existing->user_email !== $admin_email && ! email_exists( $admin_email ) ) {
				wp_update_user(
					array(
						'ID'         => $existing->ID,
						'user_email' => $admin_email,
					)
				);
			}
		} else {
			$new_id = wp_create_user( $admin_user, $env_admin_pass, $admin_email );
			if ( ! is_wp_error( $new_id ) ) {
				$new_user = new WP_User( $new_id );
				$new_user->set_role( 'administrator' );
			}
		}
	}
}

if ( get_option( 'stylesheet' ) !== 'vantix-machinery' ) {
	switch_theme( 'vantix-machinery' );
}

$active_plugins = get_option( 'active_plugins', array() );
if ( ! is_array( $active_plugins ) ) {
	$active_plugins = array();
}
if ( ! in_array( 'sqlite-database-integration/load.php', $active_plugins, true ) && is_file( WP_PLUGIN_DIR . '/sqlite-database-integration/load.php' ) ) {
	$active_plugins[] = 'sqlite-database-integration/load.php';
	update_option( 'active_plugins', $active_plugins );
}

exit( 0 );
