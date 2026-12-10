<?php
/** VANTIX Machinery theme setup. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function vantix_theme_setup() {
	load_theme_textdomain( 'vantix-machinery', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 360, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'vantix-machinery' ) ) );
}
add_action( 'after_setup_theme', 'vantix_theme_setup' );

function vantix_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'vantix-style', get_stylesheet_uri(), array(), $version );
	wp_enqueue_style( 'vantix-lenis', 'https://unpkg.com/lenis@1.3.30/dist/lenis.css', array(), '1.3.30' );
	wp_enqueue_script( 'vantix-gsap', 'https://cdn.jsdelivr.net/npm/gsap@3.15/dist/gsap.min.js', array(), '3.15', true );
	wp_enqueue_script( 'vantix-scrolltrigger', 'https://cdn.jsdelivr.net/npm/gsap@3.15/dist/ScrollTrigger.min.js', array( 'vantix-gsap' ), '3.15', true );
	wp_enqueue_script( 'vantix-lenis', 'https://unpkg.com/lenis@1.3.30/dist/lenis.min.js', array(), '1.3.30', true );
	wp_enqueue_script( 'vantix-motion', get_template_directory_uri() . '/assets/js/motion.js', array( 'vantix-gsap', 'vantix-scrolltrigger', 'vantix-lenis' ), $version, true );
}
add_action( 'wp_enqueue_scripts', 'vantix_enqueue_assets' );

function vantix_excerpt_length() { return 24; }
add_filter( 'excerpt_length', 'vantix_excerpt_length' );
