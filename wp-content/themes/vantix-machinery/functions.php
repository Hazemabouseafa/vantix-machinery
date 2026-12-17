<?php
/**
 * VANTIX MACHINERY - Theme Bootstrap & Assets
 */
if (!defined('ABSPATH')) exit;

define('VANTIX_VER', '1.0.2');

require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/cpt-taxonomies.php';
require_once get_template_directory() . '/inc/polylang-helpers.php';
require_once get_template_directory() . '/inc/forms-handler.php';
require_once get_template_directory() . '/inc/admin-settings.php';
require_once get_template_directory() . '/inc/admin-dashboard.php';
require_once get_template_directory() . '/inc/seed-vantix.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus([
        'primary' => __('Primary Header Navigation', 'vantix-machinery'),
        'footer'  => __('Footer Quick Links', 'vantix-machinery'),
    ]);
});

// Enqueue self-hosted fonts, CSS, and local GSAP 3.13 + ScrollTrigger + SplitText
add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri();
    wp_enqueue_style('vantix-fonts', $uri . '/assets/css/fonts.css', [], VANTIX_VER);
    wp_enqueue_style('vantix-main', $uri . '/assets/css/main.css', ['vantix-fonts'], VANTIX_VER);
    if (vx_is_rtl()) {
        wp_enqueue_style('vantix-cairo', $uri . '/assets/fonts/cairo.css', ['vantix-fonts'], VANTIX_VER);
        wp_enqueue_style('vantix-rtl', $uri . '/assets/css/rtl.css', ['vantix-main'], VANTIX_VER);
    }

    wp_enqueue_script('gsap-core', $uri . '/assets/vendor/gsap.min.js', [], '3.13.0', true);
    wp_enqueue_script('gsap-scrolltrigger', $uri . '/assets/vendor/ScrollTrigger.min.js', ['gsap-core'], '3.13.0', true);
    wp_enqueue_script('gsap-splittext', $uri . '/assets/vendor/SplitText.min.js', ['gsap-core'], '3.13.0', true);
    wp_enqueue_script('vantix-app', $uri . '/assets/js/main.js', ['gsap-core', 'gsap-scrolltrigger', 'gsap-splittext'], VANTIX_VER, true);

    wp_localize_script('vantix-app', 'VANTIX_CFG', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'isRtl'   => vx_is_rtl(),
        'i18n'    => [
            'sending'   => vx_t('Sending...', 'جاري الإرسال...'),
            'reqErr'    => vx_t('Please complete all required fields.', 'يرجى استكمال الحقول المطلوبة.'),
            'emailErr'  => vx_t('Please enter a valid email address.', 'يرجى إدخال بريد إلكتروني صحيح.'),
            'quoteSent' => vx_t('Your quote request has been received.', 'تم استلام طلب عرض السعر بنجاح.'),
        ],
    ]);
});

// Output dynamic brand color overrides from VANTIX Settings & early motion-ok flag
add_action('wp_head', function () {
    $o = get_option('vantix_settings', []);
    $navy      = sanitize_hex_color($o['color_navy'] ?? '') ?: '#0B2545';
    $navy_dark = sanitize_hex_color($o['color_navy_dark'] ?? '') ?: '#071A33';
    $orange    = sanitize_hex_color($o['color_orange'] ?? '') ?: '#EC6E1D';
    $surface   = sanitize_hex_color($o['color_surface'] ?? '') ?: '#F4F7FA';
    ?>
    <script>
      (function(r){try{if(!matchMedia('(prefers-reduced-motion: reduce)').matches)r.classList.add('motion-ok');}catch(e){}})(document.documentElement);
    </script>
    <style id="vantix-tokens">
      :root {
        --vx-navy: <?php echo esc_html($navy); ?>;
        --vx-navy-dark: <?php echo esc_html($navy_dark); ?>;
        --vx-orange: <?php echo esc_html($orange); ?>;
        --vx-surface: <?php echo esc_html($surface); ?>;
      }
    </style>
    <?php
}, 5);

// Helper to parse highlight word in *asterisks* safely
function vx_format_title_html($raw) {
    $escaped = esc_html($raw);
    return preg_replace('/\*([^*]+)\*/', '<span class="vx-accent-word">$1</span>', $escaped);
}

// Helper to render page-banner safely
function vx_render_subpage_banner($title, $subtitle, $bg_url) {
    ?>
    <section class="vx-subhero">
        <div class="vx-subhero-bg">
            <img src="<?php echo esc_url($bg_url); ?>" alt="<?php echo esc_attr($title); ?>" loading="eager" fetchpriority="high">
        </div>
        <div class="vx-subhero-scrim" aria-hidden="true"></div>
        <div class="vx-subhero-slash" aria-hidden="true"></div>
        <div class="vx-container vx-subhero-inner" data-intro>
            <h1 class="vx-subhero-title" data-split-hero><?php echo wp_kses_post(vx_format_title_html($title)); ?></h1>
            <?php if ($subtitle) : ?>
                <p class="vx-subhero-sub" data-intro-meta><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>
        </div>
    </section>
    <?php
}
