<?php
/**
 * Template Name: Products Catalog Page
 */
get_header();
$pid = get_queried_object_id();

$hero_title = vx_meta($pid, '_vx_hero_title', vx_t('Our Products', 'منتجاتنا وماكيناتنا'));
$hero_sub   = vx_meta($pid, '_vx_hero_sub', vx_t('Innovative Solutions for Pharmaceutical Production', 'حلول متكاملة لخطوط الإنتاج الدوائي'));
$hero_img   = vx_meta($pid, '_vx_hero_img', vx_asset_url('images/hero-pharma.jpg'));

$cta_title  = vx_meta($pid, '_vx_cta_title', vx_t('Need a Customized Solution?', 'هل تحتاج إلى حل مخصص لخط إنتاجك؟'));
$cta_sub    = vx_meta($pid, '_vx_cta_sub', vx_t('Our team is ready to source and configure the ideal machinery for your facility.', 'فريقنا جاهز لتوريد وتجهيز الماكينات الأنسب لمصنعك.'));
$cta_btn    = vx_meta($pid, '_vx_cta_btn', vx_t('Contact Us', 'تواصل معنا'));
$all_lbl    = vx_meta($pid, '_vx_sec1_btn', vx_t('All Machinery', 'جميع الماكينات'));
$search_ph  = vx_meta($pid, '_vx_sec1_kicker', vx_t('Search model, category, or supplier...', 'ابحث بالموديل أو الفئة أو المورد...'));

$active_cat = isset($_GET['cat']) ? sanitize_text_field($_GET['cat']) : 'all';

vx_render_subpage_banner($hero_title, $hero_sub, $hero_img);
?>

<section class="vx-section vx-catalog-section">
    <div class="vx-container">
        <div class="vx-filter-bar" role="region" aria-label="<?php echo esc_attr(vx_t('Filter products', 'تصفية المنتجات')); ?>">
            <div class="vx-filter-pills" id="vx-cat-filters">
                <button type="button" class="vx-filter-pill<?php echo $active_cat === 'all' ? ' is-active' : ''; ?>" data-filter="all">
                    <?php echo esc_html($all_lbl); ?>
                </button>
                <?php
                $cats = get_terms(['taxonomy' => 'vantix_category', 'hide_empty' => false, 'lang' => vx_lang()]);
                if ($cats && !is_wp_error($cats)) :
                    foreach ($cats as $cat) :
                        $is_a = ($active_cat === $cat->slug) ? ' is-active' : '';
                ?>
                    <button type="button" class="vx-filter-pill<?php echo $is_a; ?>" data-filter="<?php echo esc_attr($cat->slug); ?>">
                        <?php echo esc_html($cat->name); ?>
                    </button>
                <?php endforeach; endif; ?>
            </div>
            <div class="vx-filter-search">
                <label class="vx-visually-hidden" for="vx-prod-search"><?php echo esc_html(vx_t('Search machinery', 'ابحث في الماكينات')); ?></label>
                <?php echo vantix_icon('search', 'vx-ico vx-ico-sm'); ?>
                <input type="search" id="vx-prod-search" placeholder="<?php echo esc_attr($search_ph); ?>">
            </div>
        </div>

        <div class="vx-products-grid" id="vx-products-grid" data-stagger="cards">
            <?php
            $pq = new WP_Query([
                'post_type'      => 'vantix_product',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
                'lang'           => vx_lang(),
            ]);
            while ($pq->have_posts()) : $pq->the_post();
                get_template_part('template-parts/product-card', null, ['post_id' => get_the_ID(), 'compact' => false]);
            endwhile;
            wp_reset_postdata();
            ?>
        </div>
        <p class="vx-empty-state" id="vx-prod-empty" hidden><?php echo esc_html(vx_t('No machinery matched your filter. Try clearing your search.', 'لا توجد ماكينات مطابقة للبحث. جرّب مسح التصفية.')); ?></p>
    </div>
</section>

<!-- Customized Solution Dark Diagonal CTA -->
<section class="vx-cta-band">
    <div class="vx-cta-bg" aria-hidden="true">
        <img src="<?php echo esc_url($hero_img); ?>" alt="" loading="lazy">
    </div>
    <div class="vx-cta-slash" aria-hidden="true"></div>
    <div class="vx-container vx-cta-inner" data-reveal="block">
        <div>
            <h2 class="vx-h2 vx-text-white"><?php echo esc_html($cta_title); ?></h2>
            <p class="vx-text-white-muted"><?php echo esc_html($cta_sub); ?></p>
        </div>
        <a class="vx-btn vx-btn-orange" href="<?php echo esc_url(vx_page_url('contact-us')); ?>#contact-form-box">
            <span><?php echo esc_html($cta_btn); ?></span>
            <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
        </a>
    </div>
</section>

<?php get_footer(); ?>
