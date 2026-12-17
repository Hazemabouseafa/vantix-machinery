<?php
/**
 * Plugin Name: VANTIX Domain & Polylang URL Sync
 * Description: Prevents stale localhost/127.0.0.1 URLs across VPS, Coolify, reverse proxies, and Polylang caches.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'PLL_CACHE_HOME_URL' ) ) {
    define( 'PLL_CACHE_HOME_URL', false );
}

/**
 * Resolve the active canonical origin (scheme://host[:port]) for this request.
 */
function vantix_active_origin(): string {
    if ( defined( 'WP_HOME' ) && WP_HOME ) {
        return rtrim( (string) WP_HOME, '/' );
    }
    return rtrim( (string) get_option( 'home' ), '/' );
}

/**
 * Check whether a host string is a loopback/local development host.
 */
function vantix_is_local_host( string $host ): bool {
    $clean = strtolower( (string) preg_replace( '/:\d+$/', '', trim( $host ) ) );
    return in_array( $clean, array( 'localhost', '127.0.0.1', '::1', '[::1]' ), true );
}

/**
 * Rewrite any URL pointing to localhost / 127.0.0.1 (or mismatched local port) to the active domain origin.
 */
function vantix_normalize_url_origin( $url ) {
    if ( ! is_string( $url ) || '' === $url || false === strpos( $url, '://' ) ) {
        return $url;
    }

    $origin = vantix_active_origin();
    if ( '' === $origin ) {
        return $url;
    }

    $curr = wp_parse_url( $origin );
    $tgt  = wp_parse_url( $url );
    if ( empty( $curr['host'] ) || empty( $tgt['host'] ) ) {
        return $url;
    }

    $curr_host_port = strtolower( $curr['host'] . ( ! empty( $curr['port'] ) ? ':' . $curr['port'] : '' ) );
    $tgt_host_port  = strtolower( $tgt['host'] . ( ! empty( $tgt['port'] ) ? ':' . $tgt['port'] : '' ) );

    if ( $curr_host_port === $tgt_host_port ) {
        // Also upgrade http -> https on same host when active origin is https
        if ( ( $curr['scheme'] ?? 'http' ) === 'https' && ( $tgt['scheme'] ?? 'http' ) === 'http' ) {
            return 'https://' . substr( $url, 7 );
        }
        return $url;
    }

    // Rewrite any residual localhost / 127.0.0.1 URLs to the active origin
    if ( vantix_is_local_host( $tgt['host'] ) ) {
        $path  = $tgt['path'] ?? '/';
        $query = ! empty( $tgt['query'] ) ? '?' . $tgt['query'] : '';
        $frag  = ! empty( $tgt['fragment'] ) ? '#' . $tgt['fragment'] : '';
        return $origin . $path . $query . $frag;
    }

    return $url;
}

/**
 * Auto-heal stored DB options & Polylang language cache BEFORE Polylang initializes.
 */
add_action(
    'muplugins_loaded',
    function () {
        global $wpdb;
        if ( empty( $wpdb ) ) {
            return;
        }

        $origin = vantix_active_origin();
        if ( '' === $origin ) {
            return;
        }

        $parsed      = wp_parse_url( $origin );
        $active_host = $parsed['host'] ?? '';
        if ( '' === $active_host ) {
            return;
        }

        $active_is_local = vantix_is_local_host( $active_host );

        // 1. Inspect Polylang's persistent language transient directly in wp_options
        $pll_raw = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s LIMIT 1",
                '_transient_pll_languages_list'
            )
        );

        if ( is_string( $pll_raw ) && '' !== $pll_raw ) {
            $has_stale_local = ( ! $active_is_local ) && ( false !== strpos( $pll_raw, 'localhost' ) || false !== strpos( $pll_raw, '127.0.0.1' ) );
            $missing_origin  = ( false === strpos( $pll_raw, $origin ) );
            if ( $has_stale_local || $missing_origin ) {
                $wpdb->delete( $wpdb->options, array( 'option_name' => '_transient_pll_languages_list' ) );
                wp_cache_delete( 'pll_languages_list', 'transient' );
                wp_cache_delete( 'alloptions', 'options' );
            }
        }

        // 2. When accessed via a real public domain (VPS / Coolify), keep DB home & siteurl synced to that domain
        if ( ! $active_is_local ) {
            $db_home = (string) $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s LIMIT 1",
                    'home'
                )
            );
            if ( $db_home !== $origin ) {
                $site_origin = defined( 'WP_SITEURL' ) && WP_SITEURL ? rtrim( (string) WP_SITEURL, '/' ) : $origin;
                $wpdb->update( $wpdb->options, array( 'option_value' => $origin ), array( 'option_name' => 'home' ) );
                $wpdb->update( $wpdb->options, array( 'option_value' => $site_origin ), array( 'option_name' => 'siteurl' ) );
                $wpdb->delete( $wpdb->options, array( 'option_name' => '_transient_pll_languages_list' ) );
                wp_cache_delete( 'alloptions', 'options' );
            }
        }
    },
    1
);

// Prevent internal container healthchecks (127.0.0.1 / localhost) from writing loopback URLs into Polylang's DB transient
add_filter(
    'pre_set_transient_pll_languages_list',
    function ( $value ) {
        global $wpdb;
        $origin = vantix_active_origin();
        $parsed = wp_parse_url( $origin );
        if ( ! empty( $parsed['host'] ) && vantix_is_local_host( $parsed['host'] ) ) {
            if ( getenv( 'COOLIFY_URL' ) ) {
                return array();
            }
            if ( ! empty( $wpdb ) ) {
                $db_home     = (string) $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'home' LIMIT 1" );
                $db_home_url = wp_parse_url( $db_home );
                if ( ! empty( $db_home_url['host'] ) && ! vantix_is_local_host( $db_home_url['host'] ) ) {
                    return array();
                }
            }
        }
        return $value;
    }
);

// Runtime defense-in-depth URL filters across WordPress & Polylang
foreach (
    array(
        'home_url',
        'site_url',
        'page_link',
        'post_link',
        'post_type_link',
        'term_link',
        'wp_get_attachment_url',
        'pll_the_language_link',
        'pll_language_home_url',
        'pll_language_search_url',
        'wp_redirect',
    ) as $vantix_url_hook
) {
    add_filter( $vantix_url_hook, 'vantix_normalize_url_origin', 99 );
}

add_filter(
    'nav_menu_link_attributes',
    function ( $atts ) {
        if ( ! empty( $atts['href'] ) ) {
            $atts['href'] = vantix_normalize_url_origin( $atts['href'] );
        }
        return $atts;
    },
    99
);

add_filter(
    'the_content',
    function ( $content ) {
        if ( ! is_string( $content ) || '' === $content ) {
            return $content;
        }
        $origin = vantix_active_origin();
        if ( '' === $origin ) {
            return $content;
        }
        return preg_replace(
            '#https?://(?:localhost|127\.0\.0\.1)(?::\d+)?(?=/|["\'\s<>]|$)#i',
            $origin,
            $content
        );
    },
    99
);
