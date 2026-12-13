<?php
/**
 * Template Name: Services Page
 */
get_header();
$pid = get_queried_object_id();

$hero_title = vx_meta($pid, '_vx_hero_title', vx_t('Our Services', 'خدماتنا الهندسية'));
$hero_sub   = vx_meta($pid, '_vx_hero_sub', vx_t('Comprehensive Support for Your Success', 'دعم متكامل لنجاح واستمرارية مصنعك'));
$hero_img   = vx_meta($pid, '_vx_hero_img', vx_asset_url('images/hero-pharma.jpg'));
$tech_img   = vx_meta($pid, '_vx_sec1_img', vx_asset_url('images/services-technician.jpg'));
$cta_title  = vx_meta($pid, '_vx_cta_title', vx_t('Partner with VANTIX for reliable support at every step of your journey.', 'شارك VANTIX للحصول على دعم فني موثوق في كل خطوة.'));
$cta_btn    = vx_meta($pid, '_vx_cta_btn', vx_t('Get in Touch', 'تواصل معنا'));

vx_render_subpage_banner($hero_title, $hero_sub, $hero_img);
?>

<section class="vx-section vx-surface-band">
    <div class="vx-container vx-services-page-grid">
        <div class="vx-services-cards-6" data-stagger="cards">
            <?php
            $sq = new WP_Query([
                'post_type'      => 'vantix_service',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
                'lang'           => vx_lang(),
            ]);
            while ($sq->have_posts()) : $sq->the_post();
                $ico = vx_meta(get_the_ID(), '_vx_icon', 'tools');
            ?>
                <article class="vx-svc-card">
                    <div class="vx-ico-badge"><?php echo vantix_icon($ico, 'vx-ico vx-ico-lg'); ?></div>
                    <h3><?php echo esc_html(get_the_title()); ?></h3>
                    <p><?php echo esc_html(wp_strip_all_tags(get_the_content())); ?></p>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <div class="vx-services-page-photo" data-reveal="media">
            <img src="<?php echo esc_url($tech_img); ?>" alt="<?php echo esc_attr(vx_t('VANTIX Engineer Service', 'الدعم الهندسي من فانتيكس')); ?>" loading="lazy">
        </div>
    </div>
</section>

<section class="vx-why-band vx-why-compact">
    <div class="vx-container vx-cta-inner" data-reveal="block">
        <h2 class="vx-h2 vx-text-white"><?php echo esc_html($cta_title); ?></h2>
        <a class="vx-btn vx-btn-orange" href="<?php echo esc_url(vx_page_url('contact-us')); ?>#contact-form-box">
            <span><?php echo esc_html($cta_btn); ?></span>
            <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>
