<?php
/**
 * Template Name: Spare Parts Page
 */
get_header();
$pid = get_queried_object_id();

$hero_title = vx_meta($pid, '_vx_hero_title', vx_t('Spare Parts', 'قطع الغيار والمستلزمات'));
$hero_sub   = vx_meta($pid, '_vx_hero_sub', vx_t('Keep Your Operations Running Smoothly', 'حافظ على استمرارية خطوط الإنتاج بأعلى كفاءة'));
$hero_img   = vx_meta($pid, '_vx_hero_img', vx_asset_url('images/hero-pharma.jpg'));

$s1_kicker  = vx_meta($pid, '_vx_sec1_kicker', vx_t('GENUINE COMPONENTS', 'مكونات أصلية مضمونة'));
$s1_title   = vx_meta($pid, '_vx_sec1_title', vx_t('Original Spare Parts', 'قطع غيار أصلية ومعتمدة'));
$s1_body    = vx_meta($pid, '_vx_sec1_body', '');
$s1_img     = vx_meta($pid, '_vx_sec1_img', vx_asset_url('images/spare-parts-studio.jpg'));
$bullets    = array_filter(array_map('trim', explode("\n", vx_meta($pid, '_vx_extra_bullets', ''))));
$cta_btn    = vx_meta($pid, '_vx_cta_btn', vx_t('Request a Quote', 'اطلب عرض سعر'));
$s2_title   = vx_meta($pid, '_vx_sec2_title', vx_t('Key Spare Parts & Consumable Categories', 'أبرز فئات قطع الغيار والمستلزمات'));

vx_render_subpage_banner($hero_title, $hero_sub, $hero_img);
?>

<section class="vx-section">
    <div class="vx-container vx-split-2">
        <div class="vx-split-media" data-reveal="media">
            <img src="<?php echo esc_url($s1_img); ?>" alt="<?php echo esc_attr($s1_title); ?>" loading="lazy">
        </div>
        <div class="vx-split-copy" data-reveal="block">
            <span class="vx-kicker"><?php echo esc_html($s1_kicker); ?></span>
            <h2 class="vx-h2"><?php echo esc_html($s1_title); ?></h2>
            <p class="vx-lead"><?php echo esc_html($s1_body); ?></p>
            <?php if (!empty($bullets)) : ?>
                <ul class="vx-check-list">
                    <?php foreach ($bullets as $b) : ?>
                        <li><?php echo vantix_icon('check', 'vx-ico vx-ico-orange'); ?><span><?php echo esc_html($b); ?></span></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            <a class="vx-btn vx-btn-orange" href="<?php echo esc_url(vx_page_url('contact-us')); ?>#contact-form-box">
                <span><?php echo esc_html($cta_btn); ?></span>
                <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
            </a>
        </div>
    </div>
</section>

<section class="vx-section vx-surface-band">
    <div class="vx-container">
        <div class="vx-section-head vx-center">
            <h2 class="vx-h2"><?php echo esc_html($s2_title); ?></h2>
        </div>
        <div class="vx-parts-grid-4" data-stagger="cards">
            <?php
            $pq = new WP_Query([
                'post_type'      => 'vantix_part',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
                'lang'           => vx_lang(),
            ]);
            while ($pq->have_posts()) : $pq->the_post();
                $ico = vx_meta(get_the_ID(), '_vx_icon', 'gears');
            ?>
                <article class="vx-svc-card">
                    <div class="vx-ico-badge"><?php echo vantix_icon($ico, 'vx-ico vx-ico-lg'); ?></div>
                    <h3><?php echo esc_html(get_the_title()); ?></h3>
                    <p><?php echo esc_html(wp_strip_all_tags(get_the_content())); ?></p>
                </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
