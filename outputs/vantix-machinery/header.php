<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?><!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#071c38"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'vantix-machinery' ); ?></a>
<header class="site-header"><div class="container header-inner">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="VANTIX Machinery home">
		<svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true"><path d="M3 8h7l8 19 8-19h7L20 36h-4L3 8Z" fill="#fff"/><path d="M8 8h24" stroke="#ff7a1a" stroke-width="3"/><path d="m25 8 7 0-8 17-3-7 4-10Z" fill="#ff7a1a"/></svg>
		<span class="brand-name">VANTIX<small>MACHINERY</small></span>
	</a>
	<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation">☰</button>
	<nav class="primary-nav" id="primary-navigation" aria-label="Primary navigation">
	<?php if ( has_nav_menu( 'primary' ) ) { wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'items_wrap' => '<ul class="%2$s">%3$s</ul>' ) ); } else { ?>
		<a href="#solutions">Solutions</a><a href="#approach">Our approach</a><a href="#about">About VANTIX</a><a class="nav-cta" href="#contact">Talk to our team</a>
	<?php } ?>
	</nav>
</div></header>
