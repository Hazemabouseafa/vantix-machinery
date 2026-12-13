<?php
/**
 * Single Product / Machinery Page
 */
get_header();
while (have_posts()) : the_post();
    $pid       = get_the_ID();
    $title     = get_the_title();
    $code      = vx_meta($pid, '_vx_model_code');
    $short     = vx_meta($pid, '_vx_short_desc');
    $specs_raw = vx_meta($pid, '_vx_specs');
    $docs_raw  = vx_meta($pid, '_vx_docs');
    $vid_url   = vx_meta($pid, '_vx_video_url');
    $img_url   = get_the_post_thumbnail_url($pid, 'full') ?: vx_asset_url('images/hero-pharma.jpg');
    $cats      = get_the_terms($pid, 'vantix_category');
    $sups      = get_the_terms($pid, 'vantix_supplier');

    vx_render_subpage_banner($title, $code ?: ($cats[0]->name ?? ''), vx_asset_url('images/hero-pharma.jpg'));
?>
<section class="vx-section">
    <div class="vx-container vx-single-prod-grid">
        <div class="vx-single-prod-media">
            <div class="vx-studio-box">
                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
            </div>
            <?php if ($vid_url) : ?>
                <div class="vx-video-wrap">
                    <h3><?php echo esc_html(vx_t('Operation Video', 'فيديو التشغيل')); ?></h3>
                    <video controls preload="metadata" poster="<?php echo esc_url($img_url); ?>">
                        <source src="<?php echo esc_url($vid_url); ?>" type="video/mp4">
                    </video>
                </div>
            <?php endif; ?>
        </div>

        <div class="vx-single-prod-info">
            <div class="vx-meta-tags">
                <?php if ($cats && !is_wp_error($cats)) : ?><span class="vx-tag"><?php echo esc_html($cats[0]->name); ?></span><?php endif; ?>
                <?php if ($sups && !is_wp_error($sups)) : ?><span class="vx-tag vx-tag-orange"><?php echo esc_html($sups[0]->name); ?></span><?php endif; ?>
            </div>
            <h2 class="vx-h2"><?php echo esc_html($title); ?></h2>
            <p class="vx-lead"><?php echo esc_html($short); ?></p>
            <div class="vx-prose"><?php the_content(); ?></div>

            <?php
            $specs = array_filter(array_map('trim', explode("\n", $specs_raw)));
            if (!empty($specs)) : ?>
                <h3 class="vx-h3 vx-mt"><?php echo esc_html(vx_t('Technical Specifications', 'المواصفات الفنية')); ?></h3>
                <table class="vx-spec-table">
                    <tbody>
                        <?php foreach ($specs as $line) :
                            $parts = array_map('trim', explode('|', $line, 2));
                            if (count($parts) === 2) : ?>
                            <tr>
                                <th scope="row"><?php echo esc_html($parts[0]); ?></th>
                                <td class="vx-num"><?php echo esc_html($parts[1]); ?></td>
                            </tr>
                        <?php endif; endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

            <?php
            $docs = array_filter(array_map('trim', explode("\n", $docs_raw)));
            if (!empty($docs)) : ?>
                <div class="vx-docs-list">
                    <h3><?php echo esc_html(vx_t('Datasheets & Certificates', 'الكتالوجات والشهادات المعتمدة')); ?></h3>
                    <?php foreach ($docs as $line) :
                        $parts = array_map('trim', explode('|', $line, 2));
                        if (count($parts) === 2) :
                            $doc_u = (strpos($parts[1], '/wp-content/') === 0) ? home_url($parts[1]) : $parts[1]; ?>
                        <a class="vx-doc-btn" href="<?php echo esc_url($doc_u); ?>" target="_blank" rel="noopener">
                            <?php echo vantix_icon('download', 'vx-ico vx-ico-sm'); ?>
                            <span><?php echo esc_html($parts[0]); ?></span>
                        </a>
                    <?php endif; endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="vx-single-actions">
                <a class="vx-btn vx-btn-orange" href="<?php echo esc_url(add_query_arg('machine', rawurlencode($title), vx_page_url('contact-us'))); ?>#contact-form-box">
                    <span><?php echo esc_html(vx_t('Request a Quote for This Machine', 'اطلب عرض سعر لهذه الماكينة')); ?></span>
                    <?php echo vantix_icon('chevron-right', 'vx-ico vx-ico-sm'); ?>
                </a>
                <a class="vx-btn vx-btn-outline-dark" href="<?php echo esc_url(vx_page_url('products')); ?>">
                    <span><?php echo esc_html(vx_t('Back to Products', 'العودة للمنتجات')); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>
<?php endwhile; get_footer(); ?>
