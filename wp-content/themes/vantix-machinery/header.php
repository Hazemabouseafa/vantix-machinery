<?php
if (!defined('ABSPATH')) exit;
$is_rtl = vx_is_rtl();
$email  = vx_clean_email(vx_opt('contact_email', 'sales@vantixmachinery.com'));
$phone  = vx_opt('contact_phone', '+20 100 123 4567');
$quote_label = vx_opt('quote_btn', vx_t('Request a Quote', 'اطلب عرض سعر'));
?>
<!doctype html>
<html <?php language_attributes(); ?> dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class($is_rtl ? 'vx-rtl' : 'vx-ltr'); ?>>
<?php wp_body_open(); ?>
<a class="vx-skip-link" href="#vx-main"><?php echo esc_html(vx_t('Skip to content', 'تخطى إلى المحتوى')); ?></a>

<div class="vx-topbar">
    <div class="vx-container vx-topbar-inner">
        <div class="vx-topbar-tag"><?php echo esc_html(vx_opt('tagline', vx_t('Your Partner in Industrial Solutions', 'شريكك في الحلول الصناعية'))); ?></div>
        <div class="vx-topbar-right">
            <!--email_off-->
            <a class="vx-topbar-link vx-mailto" <?php echo vx_mailto_attrs($email); ?>>
                <?php echo vantix_icon('envelope', 'vx-ico vx-ico-sm'); ?>
                <span class="vx-mailto-text"><?php echo esc_html($email); ?></span>
            </a>
            <!--/email_off-->
            <span class="vx-topbar-sep" aria-hidden="true">|</span>
            <a class="vx-topbar-link vx-num" href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>" dir="ltr">
                <?php echo vantix_icon('phone', 'vx-ico vx-ico-sm'); ?>
                <span><?php echo esc_html($phone); ?></span>
            </a>
            <span class="vx-topbar-sep" aria-hidden="true">|</span>
            <?php echo vx_lang_switcher(); ?>
        </div>
    </div>
</div>

<header class="vx-header" id="vx-header">
    <div class="vx-container vx-header-inner">
        <a class="vx-logo-link" href="<?php echo esc_url(vx_page_url('home')); ?>" aria-label="VANTIX MACHINERY">
            <?php echo vantix_logo_markup('dark', 'vx-header-logo'); ?>
        </a>

        <nav class="vx-nav" aria-label="<?php echo esc_attr(vx_t('Primary Navigation', 'القائمة الرئيسية')); ?>">
            <ul class="vx-nav-list">
                <?php
                $menu_name = vx_is_rtl() ? 'Primary AR' : 'Primary EN';
                if (wp_get_nav_menu_object($menu_name)) {
                    wp_nav_menu([
                        'menu'        => $menu_name,
                        'container'   => false,
                        'items_wrap'  => '%3$s',
                        'depth'       => 1,
                        'fallback_cb' => 'vx_menu_fallback',
                    ]);
                } elseif (has_nav_menu('primary')) {
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'depth'          => 1,
                        'fallback_cb'    => 'vx_menu_fallback',
                    ]);
                } else {
                    vx_menu_fallback();
                }
                ?>
            </ul>
        </nav>

        <div class="vx-header-actions">
            <a class="vx-btn vx-btn-orange vx-btn-sm" href="<?php echo esc_url(vx_page_url('contact-us')); ?>#contact-form-box">
                <span><?php echo esc_html($quote_label); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
            <button type="button" class="vx-menu-btn" id="vx-drawer-open" aria-label="<?php echo esc_attr(vx_t('Open menu', 'فتح القائمة')); ?>" aria-controls="vx-mobile-drawer" aria-expanded="false">
                <?php echo vantix_icon('menu', 'vx-ico'); ?>
            </button>
        </div>
    </div>
</header>

<dialog class="vx-drawer" id="vx-mobile-drawer" aria-label="<?php echo esc_attr(vx_t('Mobile Navigation', 'قائمة الجوال')); ?>">
    <div class="vx-drawer-sheet">
        <div class="vx-drawer-top">
            <a href="<?php echo esc_url(vx_page_url('home')); ?>" class="vx-logo-link"><?php echo vantix_logo_markup('dark', 'vx-drawer-logo'); ?></a>
            <button type="button" class="vx-drawer-close" id="vx-drawer-close" aria-label="<?php echo esc_attr(vx_t('Close menu', 'إغلاق القائمة')); ?>" autofocus>
                <?php echo vantix_icon('close', 'vx-ico'); ?>
            </button>
        </div>
        <nav class="vx-drawer-nav" aria-label="<?php echo esc_attr(vx_t('Mobile Menu', 'قائمة الجوال')); ?>">
            <ul class="vx-drawer-list">
                <?php
                if (wp_get_nav_menu_object($menu_name)) {
                    wp_nav_menu([
                        'menu'        => $menu_name,
                        'container'   => false,
                        'items_wrap'  => '%3$s',
                        'depth'       => 1,
                        'fallback_cb' => 'vx_menu_fallback',
                    ]);
                } elseif (has_nav_menu('primary')) {
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'depth'          => 1,
                        'fallback_cb'    => 'vx_menu_fallback',
                    ]);
                } else {
                    vx_menu_fallback();
                }
                ?>
            </ul>
        </nav>
        <div class="vx-drawer-foot">
            <?php echo vx_lang_switcher(); ?>
            <a class="vx-btn vx-btn-orange vx-btn-full" href="<?php echo esc_url(vx_page_url('contact-us')); ?>#contact-form-box">
                <span><?php echo esc_html($quote_label); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
        </div>
    </div>
</dialog>

<main id="vx-main" class="vx-main">
