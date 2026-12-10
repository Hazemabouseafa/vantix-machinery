$preview = Join-Path (Resolve-Path 'work').Path 'vantix-preview'
$front = Get-Content 'outputs/vantix-machinery/front-page.php' -Raw
$front = $front.Replace('<?php get_header(); ?>', '')
$front = $front.Replace("<?php echo esc_url( get_template_directory_uri() . '/assets/plant-line.svg' ); ?>", 'assets/plant-line.svg')
$front = $front.Replace('<?php get_footer(); ?>', '')
$footer = Get-Content 'outputs/vantix-machinery/footer.php' -Raw
$footer = $footer.Replace("<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>", '')
$footer = $footer.Replace("<?php echo esc_url( home_url( '/' ) ); ?>", '/')
$footer = $footer.Replace("<?php echo esc_html( gmdate( 'Y' ) ); ?>", '2026')
$footer = $footer.Replace('<?php wp_footer(); ?></body></html>', '')
$header = @'
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#071c38"><title>VANTIX Machinery | Industrial Supply</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="https://unpkg.com/lenis@1.3.30/dist/lenis.css"></head><body><a class="skip-link" href="#main-content">Skip to content</a><header class="site-header"><div class="container header-inner"><a class="brand" href="/" aria-label="VANTIX Machinery home"><svg class="brand-mark" viewBox="0 0 40 40" aria-hidden="true"><path d="M3 8h7l8 19 8-19h7L20 36h-4L3 8Z" fill="#fff"/><path d="M8 8h24" stroke="#ff7a1a" stroke-width="3"/><path d="m25 8 7 0-8 17-3-7 4-10Z" fill="#ff7a1a"/></svg><span class="brand-name">VANTIX<small>MACHINERY</small></span></a><button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation">☰</button><nav class="primary-nav" id="primary-navigation" aria-label="Primary navigation"><a href="#solutions">Solutions</a><a href="#approach">Our approach</a><a href="#about">About VANTIX</a><a class="nav-cta" href="#contact">Talk to our team</a></nav></div></header>
'@
$tail = @'
<script src="https://cdn.jsdelivr.net/npm/gsap@3.15/dist/gsap.min.js"></script><script src="https://cdn.jsdelivr.net/npm/gsap@3.15/dist/ScrollTrigger.min.js"></script><script src="https://unpkg.com/lenis@1.3.30/dist/lenis.min.js"></script><script src="assets/js/motion.js"></script></body></html>
'@
Set-Content -LiteralPath (Join-Path $preview 'index.html') -Value ($header + $front + $footer + $tail) -Encoding utf8
Get-Item (Join-Path $preview 'index.html') | Select-Object FullName, Length
